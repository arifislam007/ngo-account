<?php
/**
 * Base Controller Class for Sombhabona NGO Accounting System
 */

class Controller {
    protected $db;
    protected $user;
    protected $currentUser;
    
    public function __construct() {
        $this->db = Database::getInstance();
        $this->currentUser = isset($_SESSION['user']) ? $_SESSION['user'] : null;
    }
    
    /**
     * Check if user is logged in
     */
    public function isLoggedIn() {
        return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
    }
    
    /**
     * Check if user has specific role
     */
    public function hasRole($roles) {
        if (!$this->currentUser) {
            return false;
        }
        
        $roles = is_array($roles) ? $roles : [$roles];
        return in_array($this->currentUser['role'], $roles);
    }
    
    /**
     * Check if user has permission
     */
    public function hasPermission($permission) {
        // Admin has all permissions
        if ($this->currentUser && $this->currentUser['role'] === 'admin') {
            return true;
        }
        
        // Define permissions for each role
        $permissions = [
            'admin' => ['*'],
            'accountant' => ['donations.view', 'donations.create', 'donations.edit',
                            'expenses.view', 'expenses.create', 'expenses.edit', 'expenses.approve',
                            'reports.view', 'reports.create',
                            'funds.view', 'funds.edit',
                            'accounts.view', 'accounts.edit'],
            'treasurer' => ['donations.view', 'donations.create',
                           'expenses.view', 'expenses.approve',
                           'reports.view', 'reports.create', 'reports.export',
                           'funds.view', 'funds.manage',
                           'accounts.view', 'accounts.manage'],
            'project_manager' => ['donations.view', 'funds.view', 'funds.manage',
                                'expenses.view', 'expenses.create',
                                'reports.view', 'reports.create',
                                'events.view', 'events.create', 'events.edit'],
            'donor' => ['donations.view', 'reports.view.own']
        ];
        
        $userPermissions = isset($permissions[$this->currentUser['role']]) 
                          ? $permissions[$this->currentUser['role']] 
                          : [];
        
        return in_array('*', $userPermissions) || in_array($permission, $userPermissions);
    }
    
    /**
     * Require authentication
     */
    public function requireAuth() {
        if (!$this->isLoggedIn()) {
            $this->redirect(BASE_URL . '/auth/login');
        }
    }
    
    /**
     * Require specific role
     */
    public function requireRole($roles) {
        $this->requireAuth();
        if (!$this->hasRole($roles)) {
            $this->redirect(BASE_URL . '/dashboard?error=unauthorized');
        }
    }
    
    /**
     * Require specific permission
     */
    public function requirePermission($permission) {
        $this->requireAuth();
        if (!$this->hasPermission($permission)) {
            $this->redirect(BASE_URL . '/dashboard?error=unauthorized');
        }
    }
    
    /**
     * Load model
     */
    public function model($model) {
        require_once MODELS_PATH . '/' . $model . '.php';
        return new $model();
    }
    
    /**
     * Load helper
     */
    public function helper($helper) {
        require_once APP_PATH . '/helpers/' . $helper . '.php';
    }
    
    /**
     * Render view
     */
    public function view($view, $data = []) {
        extract($data);
        
        $viewFile = VIEWS_PATH . '/' . $view . '.php';
        
        if (file_exists($viewFile)) {
            require_once $viewFile;
        } else {
            throw new Exception("View file not found: {$view}");
        }
    }
    
    /**
     * Render JSON response
     */
    public function json($data, $statusCode = 200) {
        http_response_code($statusCode);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }
    
    /**
     * Redirect to URL
     */
    public function redirect($url) {
        header("Location: {$url}");
        exit;
    }
    
    /**
     * Flash message
     */
    public function setFlash($type, $message) {
        $_SESSION['flash'] = [
            'type' => $type,
            'message' => $message
        ];
    }
    
    /**
     * Get flash message
     */
    public function getFlash() {
        if (isset($_SESSION['flash'])) {
            $flash = $_SESSION['flash'];
            unset($_SESSION['flash']);
            return $flash;
        }
        return null;
    }
    
    /**
     * Validate input data
     */
    public function validate($data, $rules) {
        $errors = [];
        
        foreach ($rules as $field => $rule) {
            $ruleParts = explode('|', $rule);
            
            foreach ($ruleParts as $r) {
                if ($r === 'required' && (empty($data[$field]) || !isset($data[$field]))) {
                    $errors[$field][] = "{$field} is required";
                }
                
                if ($r === 'email' && !empty($data[$field]) && !filter_var($data[$field], FILTER_VALIDATE_EMAIL)) {
                    $errors[$field][] = "{$field} must be a valid email";
                }
                
                if (strpos($r, 'min:') === 0) {
                    $min = substr($r, 4);
                    if (!empty($data[$field]) && strlen($data[$field]) < $min) {
                        $errors[$field][] = "{$field} must be at least {$min} characters";
                    }
                }
                
                if (strpos($r, 'max:') === 0) {
                    $max = substr($r, 4);
                    if (!empty($data[$field]) && strlen($data[$field]) > $max) {
                        $errors[$field][] = "{$field} must not exceed {$max} characters";
                    }
                }
            }
        }
        
        return $errors;
    }
    
    /**
     * Sanitize input
     */
    public function sanitize($input) {
        if (is_array($input)) {
            return array_map([$this, 'sanitize'], $input);
        }
        
        return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
    }
    
    /**
     * Get input from POST or GET
     */
    public function input($key = null, $default = null) {
        if ($key === null) {
            return array_merge($_GET, $_POST);
        }
        
        $value = isset($_POST[$key]) ? $_POST[$key] : (isset($_GET[$key]) ? $_GET[$key] : $default);
        return $this->sanitize($value);
    }
    
    /**
     * Log audit trail
     */
    public function logAudit($actionType, $tableName, $recordId, $oldValues = null, $newValues = null, $description = '') {
        $sql = "INSERT INTO audit_logs (user_id, action_type, table_name, record_id, old_values, new_values, ip_address, user_agent, description) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
        
        $this->db->query($sql, [
            $this->currentUser['id'] ?? null,
            $actionType,
            $tableName,
            $recordId,
            $oldValues ? json_encode($oldValues) : null,
            $newValues ? json_encode($newValues) : null,
            $_SERVER['REMOTE_ADDR'] ?? '',
            $_SERVER['HTTP_USER_AGENT'] ?? '',
            $description
        ]);
    }
}
