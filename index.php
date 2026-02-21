<?php
/**
 * Sombhabona NGO Accounting System - Main Entry Point
 * 
 * This is the main entry point for the application.
 * All requests are routed through this file.
 */

// Error reporting for development
error_reporting(E_ALL);
ini_set('display_errors', 0);
ini_set('log_errors', 1);

// Start session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Load configuration
require_once __DIR__ . '/config/config.php';

// Load database
require_once __DIR__ . '/config/database.php';

// Load core classes
require_once APP_PATH . '/core/Controller.php';
require_once APP_PATH . '/core/Model.php';

// Auto-load models
$modelsPath = APP_PATH . '/models/';
$modelFiles = glob($modelsPath . '*.php');
foreach ($modelFiles as $modelFile) {
    require_once $modelFile;
}

// Auto-load controllers
$controllersPath = APP_PATH . '/controllers/';
$controllerFiles = glob($controllersPath . '*.php');
foreach ($controllerFiles as $controllerFile) {
    require_once $controllerFile;
}

/**
 * Simple Router
 */
class Router {
    private $routes = [];
    
    public function __construct() {
        // Define routes
        $this->defineRoutes();
    }
    
    private function defineRoutes() {
        // Auth routes
        $this->get('/auth/login', 'AuthController@login');
        $this->post('/auth/doLogin', 'AuthController@doLogin');
        $this->get('/auth/logout', 'AuthController@logout');
        $this->get('/auth/register', 'AuthController@register');
        $this->post('/auth/doRegister', 'AuthController@doRegister');
        $this->get('/auth/forgot-password', 'AuthController@forgotPassword');
        $this->post('/auth/doForgotPassword', 'AuthController@doForgotPassword');
        $this->get('/auth/reset-password/(:any)', 'AuthController@resetPassword');
        
        // Dashboard routes
        $this->get('/dashboard', 'DashboardController@index');
        $this->get('/dashboard/profile', 'DashboardController@profile');
        $this->post('/dashboard/updateProfile', 'DashboardController@updateProfile');
        $this->post('/dashboard/changePassword', 'DashboardController@changePassword');
        $this->get('/dashboard/notifications', 'DashboardController@notifications');
        
        // Fund routes
        $this->get('/funds', 'FundController@index');
        $this->get('/funds/view/(:num)', 'FundController@view');
        $this->get('/funds/create', 'FundController@create');
        $this->post('/funds/store', 'FundController@store');
        $this->get('/funds/edit/(:num)', 'FundController@edit');
        $this->post('/funds/update/(:num)', 'FundController@update');
        $this->get('/funds/delete/(:num)', 'FundController@delete');
        $this->get('/funds/summary', 'FundController@summary');
        
        // Donation routes
        $this->get('/donations', 'DonationController@index');
        $this->get('/donations/create', 'DonationController@create');
        $this->post('/donations/store', 'DonationController@store');
        $this->get('/donations/view/(:num)', 'DonationController@view');
        $this->get('/donations/receipt/(:num)', 'DonationController@receipt');
        $this->get('/donations/printReceipt/(:num)', 'DonationController@printReceipt');
        $this->get('/donations/edit/(:num)', 'DonationController@edit');
        $this->post('/donations/update/(:num)', 'DonationController@update');
        $this->get('/donations/delete/(:num)', 'DonationController@delete');
        
        // Expense routes
        $this->get('/expenses', 'ExpenseController@index');
        $this->get('/expenses/create', 'ExpenseController@create');
        $this->post('/expenses/store', 'ExpenseController@store');
        $this->get('/expenses/view/(:num)', 'ExpenseController@view');
        $this->get('/expenses/approve/(:num)', 'ExpenseController@approve');
        $this->post('/expenses/reject/(:num)', 'ExpenseController@reject');
        $this->get('/expenses/pending', 'ExpenseController@pending');
        $this->get('/expenses/printVoucher/(:num)', 'ExpenseController@printVoucher');
        $this->get('/expenses/delete/(:num)', 'ExpenseController@delete');
        
        // Donor routes
        $this->get('/donors', 'DonorController@index');
        $this->get('/donors/view/(:num)', 'DonorController@view');
        $this->get('/donors/create', 'DonorController@create');
        $this->post('/donors/store', 'DonorController@store');
        $this->get('/donors/edit/(:num)', 'DonorController@edit');
        $this->post('/donors/update/(:num)', 'DonorController@update');
        $this->get('/donors/delete/(:num)', 'DonorController@delete');
        
        // Event routes
        $this->get('/events', 'EventController@index');
        $this->get('/events/view/(:num)', 'EventController@view');
        $this->get('/events/create', 'EventController@create');
        $this->post('/events/store', 'EventController@store');
        $this->get('/events/edit/(:num)', 'EventController@edit');
        $this->post('/events/update/(:num)', 'EventController@update');
        $this->post('/events/allocateFund/(:num)', 'EventController@allocateFund');
        $this->get('/events/delete/(:num)', 'EventController@delete');
        
        // Report routes
        $this->get('/reports/fund-summary', 'ReportController@fundSummary');
        $this->get('/reports/income-expenditure', 'ReportController@incomeExpenditure');
        $this->get('/reports/receipt-payment', 'ReportController@receiptPayment');
        $this->get('/reports/donor', 'ReportController@donor');
        $this->get('/reports/fund-wise', 'ReportController@fundWise');
        $this->get('/reports/cash-book', 'ReportController@cashBook');
        $this->get('/reports/bank-book', 'ReportController@bankBook');
        $this->get('/reports/general-ledger', 'ReportController@generalLedger');
        $this->get('/reports/audit-trail', 'ReportController@auditTrail');
        
        // Home route - redirect to dashboard
        $this->get('/', 'DashboardController@index');
    }
    
    private function get($pattern, $handler) {
        $this->routes['GET'][$pattern] = $handler;
    }
    
    private function post($pattern, $handler) {
        $this->routes['POST'][$pattern] = $handler;
    }
    
    public function dispatch() {
        $method = $_SERVER['REQUEST_METHOD'];
        $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        
        // Remove base path if present
        $basePath = str_replace('/index.php', '', $_SERVER['SCRIPT_NAME']);
        if (strpos($uri, $basePath) === 0) {
            $uri = substr($uri, strlen($basePath));
        }
        
        // Remove trailing slash
        $uri = rtrim($uri, '/');
        
        if (empty($uri)) {
            $uri = '/';
        }
        
        // Check for matching route
        if (isset($this->routes[$method])) {
            foreach ($this->routes[$method] as $pattern => $handler) {
                // Convert pattern to regex
                $regex = preg_replace('/(:num)/', '([0-9]+)', $pattern);
                $regex = preg_replace('/(:any)/', '([^/]+)', $regex);
                $regex = '#^' . $regex . '$#';
                
                if (preg_match($regex, $uri, $matches)) {
                    array_shift($matches);
                    return $this->callHandler($handler, $matches);
                }
            }
        }
        
        // Route not found - show 404
        http_response_code(404);
        echo '<!DOCTYPE html>
        <html>
        <head>
            <title>404 - Page Not Found</title>
            <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
        </head>
        <body>
            <div class="container mt-5">
                <div class="row justify-content-center">
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-body text-center">
                                <h1 class="text-danger">404</h1>
                                <p class="lead">Page Not Found</p>
                                <p>The page you are looking for does not exist.</p>
                                <a href="' . BASE_URL . '" class="btn btn-primary">Go to Home</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </body>
        </html>';
    }
    
    private function callHandler($handler, $params) {
        list($controllerName, $method) = explode('@', $handler);
        
        // Check if controller exists
        if (!class_exists($controllerName)) {
            throw new Exception("Controller not found: {$controllerName}");
        }
        
        $controller = new $controllerName();
        
        // Check if method exists
        if (!method_exists($controller, $method)) {
            throw new Exception("Method not found: {$method} in controller {$controllerName}");
        }
        
        // Call the method with parameters
        call_user_func_array([$controller, $method], $params);
    }
}

// Run the router
$router = new Router();
$router->dispatch();
