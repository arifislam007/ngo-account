<?php
/**
 * User Model for Sombhabona NGO Accounting System
 */

class User extends Model {
    protected $table = 'users';
    protected $primaryKey = 'id';
    protected $fillable = [
        'username', 'password_hash', 'email', 'full_name', 'role',
        'phone', 'address', 'profile_image', 'is_active'
    ];
    
    /**
     * Login user
     */
    public function login($username, $password) {
        $user = $this->findBy('username', $username);
        
        if (!$user || $user['is_active'] != 1) {
            return false;
        }
        
        if (!password_verify($password, $user['password_hash'])) {
            return false;
        }
        
        // Update last login
        $this->update($user['id'], ['last_login' => date(DATE_TIME_FORMAT)]);
        
        // Set session
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user'] = $user;
        $_SESSION['login_time'] = time();
        
        return true;
    }
    
    /**
     * Logout user
     */
    public function logout() {
        unset($_SESSION['user_id']);
        unset($_SESSION['user']);
        unset($_SESSION['login_time']);
        session_destroy();
    }
    
    /**
     * Register new user
     */
    public function register($data) {
        if ($this->findBy('username', $data['username'])) {
            throw new Exception('Username already exists');
        }
        
        if ($this->findBy('email', $data['email'])) {
            throw new Exception('Email already exists');
        }
        
        $data['password_hash'] = password_hash($data['password'], PASSWORD_DEFAULT);
        unset($data['password']);
        
        return $this->create($data);
    }
    
    /**
     * Update password
     */
    public function updatePassword($userId, $newPassword) {
        $hash = password_hash($newPassword, PASSWORD_DEFAULT);
        return $this->update($userId, ['password_hash' => $hash]);
    }
    
    /**
     * Verify password
     */
    public function verifyPassword($userId, $password) {
        $user = $this->find($userId);
        return $user && password_verify($password, $user['password_hash']);
    }
    
    /**
     * Get user by email
     */
    public function getByEmail($email) {
        return $this->findBy('email', $email);
    }
    
    /**
     * Get all active users
     */
    public function getActiveUsers() {
        return $this->db->fetchAll("SELECT * FROM {$this->table} WHERE is_active = 1 ORDER BY full_name");
    }
    
    /**
     * Get users by role
     */
    public function getByRole($role) {
        return $this->getAllBy('role', $role, 'full_name');
    }
    
    /**
     * Check if username exists
     */
    public function usernameExists($username, $excludeId = null) {
        $sql = "SELECT COUNT(*) as total FROM {$this->table} WHERE username = ?";
        $params = [$username];
        
        if ($excludeId) {
            $sql .= " AND id != ?";
            $params[] = $excludeId;
        }
        
        $result = $this->db->fetchOne($sql, $params);
        return $result['total'] > 0;
    }
    
    /**
     * Check if email exists
     */
    public function emailExists($email, $excludeId = null) {
        $sql = "SELECT COUNT(*) as total FROM {$this->table} WHERE email = ?";
        $params = [$email];
        
        if ($excludeId) {
            $sql .= " AND id != ?";
            $params[] = $excludeId;
        }
        
        $result = $this->db->fetchOne($sql, $params);
        return $result['total'] > 0;
    }
    
    /**
     * Get user profile
     */
    public function getProfile($userId) {
        return $this->find($userId);
    }
    
    /**
     * Update profile
     */
    public function updateProfile($userId, $data) {
        $allowedFields = ['full_name', 'email', 'phone', 'address', 'profile_image'];
        $updateData = [];
        
        foreach ($data as $key => $value) {
            if (in_array($key, $allowedFields)) {
                $updateData[$key] = $value;
            }
        }
        
        if (empty($updateData)) {
            return false;
        }
        
        return $this->update($userId, $updateData);
    }
    
    /**
     * Get user counts by role
     */
    public function getCountByRole() {
        $sql = "SELECT role, COUNT(*) as count FROM {$this->table} WHERE is_active = 1 GROUP BY role";
        return $this->db->fetchAll($sql);
    }
}
