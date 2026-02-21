<?php
/**
 * Authentication Controller for Sombhabona NGO Accounting System
 */

class AuthController extends Controller {
    
    /**
     * Login page
     */
    public function login() {
        if ($this->isLoggedIn()) {
            $this->redirect(BASE_URL . '/dashboard');
        }
        
        $this->view('auth/login');
    }
    
    /**
     * Process login
     */
    public function doLogin() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect(BASE_URL . '/auth/login');
        }
        
        $username = $this->input('username');
        $password = $this->input('password');
        
        if (empty($username) || empty($password)) {
            $this->setFlash('error', 'Please enter username and password');
            $this->redirect(BASE_URL . '/auth/login');
        }
        
        $userModel = $this->model('User');
        
        try {
            if ($userModel->login($username, $password)) {
                $this->logAudit('login', 'users', $_SESSION['user_id'], null, ['username' => $username], 'User logged in');
                $this->setFlash('success', 'Welcome back, ' . $_SESSION['user']['full_name']);
                $this->redirect(BASE_URL . '/dashboard');
            } else {
                $this->setFlash('error', 'Invalid username or password');
                $this->redirect(BASE_URL . '/auth/login');
            }
        } catch (Exception $e) {
            $this->setFlash('error', $e->getMessage());
            $this->redirect(BASE_URL . '/auth/login');
        }
    }
    
    /**
     * Logout
     */
    public function logout() {
        if ($this->isLoggedIn()) {
            $this->logAudit('logout', 'users', $_SESSION['user_id'], null, null, 'User logged out');
        }
        
        $userModel = $this->model('User');
        $userModel->logout();
        
        $this->setFlash('success', 'You have been logged out');
        $this->redirect(BASE_URL . '/auth/login');
    }
    
    /**
     * Register page
     */
    public function register() {
        if ($this->isLoggedIn()) {
            $this->redirect(BASE_URL . '/dashboard');
        }
        
        $this->view('auth/register');
    }
    
    /**
     * Process registration
     */
    public function doRegister() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect(BASE_URL . '/auth/register');
        }
        
        $data = [
            'username' => $this->input('username'),
            'password' => $this->input('password'),
            'email' => $this->input('email'),
            'full_name' => $this->input('full_name'),
            'role' => 'donor', // Default role for self-registration
            'phone' => $this->input('phone')
        ];
        
        // Validate input
        $errors = $this->validate($data, [
            'username' => 'required|min:3|max:50',
            'password' => 'required|min:8',
            'email' => 'required|email',
            'full_name' => 'required|max:100'
        ]);
        
        if (!empty($errors)) {
            $this->setFlash('error', implode('<br>', array_values($errors)));
            $this->redirect(BASE_URL . '/auth/register');
        }
        
        $userModel = $this->model('User');
        
        try {
            $userId = $userModel->register($data);
            $this->setFlash('success', 'Registration successful. Please login.');
            $this->redirect(BASE_URL . '/auth/login');
        } catch (Exception $e) {
            $this->setFlash('error', $e->getMessage());
            $this->redirect(BASE_URL . '/auth/register');
        }
    }
    
    /**
     * Forgot password page
     */
    public function forgotPassword() {
        $this->view('auth/forgot-password');
    }
    
    /**
     * Process forgot password
     */
    public function doForgotPassword() {
        $email = $this->input('email');
        
        if (empty($email)) {
            $this->setFlash('error', 'Please enter your email address');
            $this->redirect(BASE_URL . '/auth/forgot-password');
        }
        
        $userModel = $this->model('User');
        $user = $userModel->getByEmail($email);
        
        if (!$user) {
            $this->setFlash('error', 'Email address not found');
            $this->redirect(BASE_URL . '/auth/forgot-password');
        }
        
        // Generate reset token (implement email sending)
        $this->setFlash('success', 'Password reset instructions sent to your email');
        $this->redirect(BASE_URL . '/auth/login');
    }
    
    /**
     * Reset password page
     */
    public function resetPassword($token = null) {
        // Verify token and show reset form
        $this->view('auth/reset-password', ['token' => $token]);
    }
}
