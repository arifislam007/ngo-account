<?php
/**
 * Dashboard Controller for Sombhabona NGO Accounting System
 */

class DashboardController extends Controller {
    
    public function __construct() {
        parent::__construct();
        $this->requireAuth();
    }
    
    /**
     * Main dashboard
     */
    public function index() {
        $this->requirePermission('dashboard.view');
        
        $fundModel = $this->model('Fund');
        $donationModel = $this->model('Donation');
        $expenseModel = $this->model('Expense');
        $eventModel = $this->model('Event');
        $donorModel = $this->model('Donor');
        
        // Get summary data
        $today = date(DATE_FORMAT);
        $startOfMonth = date('Y-m-01');
        $endOfMonth = date('Y-m-t');
        $startOfYear = date('Y-01-01');
        $endOfYear = date('Y-12-31');
        
        // Today's statistics
        $todayDonations = $donationModel->getTotalByDateRange($today, $today);
        $todayExpenses = $expenseModel->getTotalByDateRange($today, $today);
        
        // Monthly statistics
        $monthDonations = $donationModel->getTotalByDateRange($startOfMonth, $endOfMonth);
        $monthExpenses = $expenseModel->getTotalByDateRange($startOfMonth, $endOfMonth);
        
        // Yearly statistics
        $yearDonations = $donationModel->getTotalByDateRange($startOfYear, $endOfYear);
        $yearExpenses = $expenseModel->getTotalByDateRange($startOfYear, $endOfYear);
        
        // Fund summary
        $funds = $fundModel->getAllWithBalances();
        $totalFunds = count($funds);
        $totalFundBalance = array_sum(array_column($funds, 'current_balance'));
        
        // Recent activities
        $recentDonations = $donationModel->getAllWithDetails('dn.created_at DESC');
        $recentExpenses = $expenseModel->getAllWithDetails('e.created_at DESC');
        
        // Upcoming events
        $upcomingEvents = $eventModel->getUpcoming(5);
        
        // Top donors
        $topDonors = $donorModel->getTopDonors(5);
        
        // Monthly data for charts
        $monthlyDonations = $donationModel->getMonthlyTotals(date('Y'));
        $monthlyExpenses = $expenseModel->getMonthlyTotals(date('Y'));
        
        // Prepare chart data
        $chartLabels = [];
        $chartDonations = [];
        $chartExpenses = [];
        
        for ($i = 1; $i <= 12; $i++) {
            $chartLabels[] = date('F', mktime(0, 0, 0, $i, 1));
            $donation = 0;
            $expense = 0;
            
            foreach ($monthlyDonations as $md) {
                if ($md['month'] == $i) {
                    $donation = $md['total'];
                    break;
                }
            }
            
            foreach ($monthlyExpenses as $me) {
                if ($me['month'] == $i) {
                    $expense = $me['total'];
                    break;
                }
            }
            
            $chartDonations[] = $donation;
            $chartExpenses[] = $expense;
        }
        
        $data = [
            'todayDonations' => $todayDonations,
            'todayExpenses' => $todayExpenses,
            'monthDonations' => $monthDonations,
            'monthExpenses' => $monthExpenses,
            'yearDonations' => $yearDonations,
            'yearExpenses' => $yearExpenses,
            'totalFunds' => $totalFunds,
            'totalFundBalance' => $totalFundBalance,
            'recentDonations' => array_slice($recentDonations, 0, 5),
            'recentExpenses' => array_slice($recentExpenses, 0, 5),
            'upcomingEvents' => $upcomingEvents,
            'topDonors' => $topDonors,
            'chartLabels' => json_encode($chartLabels),
            'chartDonations' => json_encode($chartDonations),
            'chartExpenses' => json_encode($chartExpenses),
            'pageTitle' => 'Dashboard - ' . APP_NAME
        ];
        
        $this->view('dashboard/index', $data);
    }
    
    /**
     * My profile page
     */
    public function profile() {
        $userId = $_SESSION['user_id'];
        $userModel = $this->model('User');
        
        $user = $userModel->getProfile($userId);
        
        $data = [
            'user' => $user,
            'pageTitle' => 'My Profile - ' . APP_NAME
        ];
        
        $this->view('dashboard/profile', $data);
    }
    
    /**
     * Update profile
     */
    public function updateProfile() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect(BASE_URL . '/dashboard/profile');
        }
        
        $userId = $_SESSION['user_id'];
        $userModel = $this->model('User');
        
        $data = [
            'full_name' => $this->input('full_name'),
            'email' => $this->input('email'),
            'phone' => $this->input('phone'),
            'address' => $this->input('address')
        ];
        
        try {
            $userModel->updateProfile($userId, $data);
            
            // Update session
            $updatedUser = $userModel->getProfile($userId);
            $_SESSION['user'] = array_merge($_SESSION['user'], $updatedUser);
            
            $this->logAudit('update', 'users', $userId, null, $data, 'Profile updated');
            $this->setFlash('success', 'Profile updated successfully');
        } catch (Exception $e) {
            $this->setFlash('error', $e->getMessage());
        }
        
        $this->redirect(BASE_URL . '/dashboard/profile');
    }
    
    /**
     * Change password
     */
    public function changePassword() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect(BASE_URL . '/dashboard/profile');
        }
        
        $userId = $_SESSION['user_id'];
        $userModel = $this->model('User');
        
        $currentPassword = $this->input('current_password');
        $newPassword = $this->input('new_password');
        $confirmPassword = $this->input('confirm_password');
        
        if ($newPassword !== $confirmPassword) {
            $this->setFlash('error', 'New passwords do not match');
            $this->redirect(BASE_URL . '/dashboard/profile');
        }
        
        if (!$userModel->verifyPassword($userId, $currentPassword)) {
            $this->setFlash('error', 'Current password is incorrect');
            $this->redirect(BASE_URL . '/dashboard/profile');
        }
        
        try {
            $userModel->updatePassword($userId, $newPassword);
            $this->logAudit('update', 'users', $userId, null, null, 'Password changed');
            $this->setFlash('success', 'Password changed successfully');
        } catch (Exception $e) {
            $this->setFlash('error', $e->getMessage());
        }
        
        $this->redirect(BASE_URL . '/dashboard/profile');
    }
    
    /**
     * Notifications
     */
    public function notifications() {
        $data = [
            'pageTitle' => 'Notifications - ' . APP_NAME
        ];
        
        $this->view('dashboard/notifications', $data);
    }
}
