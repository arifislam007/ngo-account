<?php
/**
 * Report Controller for Sombhabona NGO Accounting System
 */

class ReportController extends Controller {
    
    public function __construct() {
        parent::__construct();
        $this->requireAuth();
    }
    
    /**
     * Reports index
     */
    public function index() {
        $this->requirePermission('reports.view');
        
        $data = [
            'pageTitle' => 'Reports - ' . APP_NAME
        ];
        
        $this->view('reports/index', $data);
    }
    
    /**
     * Fund Summary Report
     */
    public function fundSummary() {
        $this->requirePermission('reports.view');
        
        $fundModel = $this->model('Fund');
        $funds = $fundModel->getAllWithBalances();
        $summary = $fundModel->getSummary();
        
        $data = [
            'funds' => $funds,
            'summary' => $summary,
            'pageTitle' => 'Fund Summary Report - ' . APP_NAME
        ];
        
        $this->view('reports/fund-summary', $data);
    }
    
    /**
     * Income & Expenditure Statement
     */
    public function incomeExpenditure() {
        $this->requirePermission('reports.view');
        
        $year = $this->input('year', date('Y'));
        $startDate = $year . '-01-01';
        $endDate = $year . '-12-31';
        
        $donationModel = $this->model('Donation');
        $expenseModel = $this->model('Expense');
        
        // Income by type
        $incomeByType = $donationModel->getSummaryByType($startDate, $endDate);
        $totalIncome = $donationModel->getTotalByDateRange($startDate, $endDate);
        
        // Expenses by category
        $expensesByCategory = $expenseModel->getSummaryByCategory($startDate, $endDate);
        $totalExpenses = $expenseModel->getTotalByDateRange($startDate, $endDate);
        
        // Monthly breakdown
        $monthlyDonations = $donationModel->getMonthlyTotals($year);
        $monthlyExpenses = $expenseModel->getMonthlyTotals($year);
        
        $data = [
            'year' => $year,
            'incomeByType' => $incomeByType,
            'totalIncome' => $totalIncome,
            'expensesByCategory' => $expensesByCategory,
            'totalExpenses' => $totalExpenses,
            'monthlyDonations' => $monthlyDonations,
            'monthlyExpenses' => $monthlyExpenses,
            'surplus' => $totalIncome - $totalExpenses,
            'pageTitle' => 'Income & Expenditure Statement - ' . APP_NAME
        ];
        
        $this->view('reports/income-expenditure', $data);
    }
    
    /**
     * Receipt & Payment Statement
     */
    public function receiptPayment() {
        $this->requirePermission('reports.view');
        
        $startDate = $this->input('start_date', date('Y-m-01'));
        $endDate = $this->input('end_date', date('Y-m-t'));
        
        $donationModel = $this->model('Donation');
        $expenseModel = $this->model('Expense');
        
        $donations = $donationModel->getByDateRange($startDate, $endDate);
        $expenses = $expenseModel->getByDateRange($startDate, $endDate, 'approved');
        
        $totalReceipts = $donationModel->getTotalByDateRange($startDate, $endDate);
        $totalPayments = $expenseModel->getTotalByDateRange($startDate, $endDate);
        
        $data = [
            'startDate' => $startDate,
            'endDate' => $endDate,
            'donations' => $donations,
            'expenses' => $expenses,
            'totalReceipts' => $totalReceipts,
            'totalPayments' => $totalPayments,
            'pageTitle' => 'Receipt & Payment Statement - ' . APP_NAME
        ];
        
        $this->view('reports/receipt-payment', $data);
    }
    
    /**
     * Donor Report
     */
    public function donorReport() {
        $this->requirePermission('reports.view');
        
        $donorModel = $this->model('Donor');
        $donors = $donorModel->getAllWithSummaries();
        
        $data = [
            'donors' => $donors,
            'totalDonors' => count($donors),
            'totalDonations' => array_sum(array_column($donors, 'total_donations')),
            'pageTitle' => 'Donor Report - ' . APP_NAME
        ];
        
        $this->view('reports/donor', $data);
    }
    
    /**
     * Fund-wise Report
     */
    public function fundWise() {
        $this->requirePermission('reports.view');
        
        $fundId = $this->input('fund_id');
        $startDate = $this->input('start_date', date('Y-01-01'));
        $endDate = $this->input('end_date', date('Y-m-d'));
        
        $fundModel = $this->model('Fund');
        $donationModel = $this->model('Donation');
        $expenseModel = $this->model('Expense');
        
        $funds = $fundModel->getActiveFunds();
        
        if ($fundId) {
            $fund = $fundModel->getWithBalance($fundId);
            $transactions = $fundModel->getTransactions($fundId, $startDate, $endDate);
            $donations = $donationModel->getByFund($fundId);
            $expenses = $expenseModel->getByFund($fundId);
            
            $totalDonations = $donationModel->getTotalByDateRange($startDate, $endDate, $fundId);
            $totalExpenses = $expenseModel->getTotalByDateRange($startDate, $endDate, $fundId);
        } else {
            $fund = null;
            $transactions = [];
            $donations = [];
            $expenses = [];
            $totalDonations = 0;
            $totalExpenses = 0;
        }
        
        $data = [
            'funds' => $funds,
            'fundId' => $fundId,
            'fund' => $fund,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'transactions' => $transactions,
            'totalDonations' => $totalDonations,
            'totalExpenses' => $totalExpenses,
            'pageTitle' => 'Fund-wise Report - ' . APP_NAME
        ];
        
        $this->view('reports/fund-wise', $data);
    }
    
    /**
     * Event Report
     */
    public function eventReport() {
        $this->requirePermission('reports.view');
        
        $eventId = $this->input('event_id');
        
        $eventModel = $this->model('Event');
        $events = $eventModel->getAllWithSummaries();
        
        if ($eventId) {
            $event = $eventModel->getWithAllocations($eventId);
            $allocations = $eventModel->getFundAllocations($eventId);
            $expenses = $eventModel->getEventExpenses($eventId);
            
            $totalAllocated = array_sum(array_column($allocations, 'allocated_amount'));
            $totalExpenses = array_sum(array_column($expenses, 'amount'));
        } else {
            $event = null;
            $allocations = [];
            $expenses = [];
            $totalAllocated = 0;
            $totalExpenses = 0;
        }
        
        $data = [
            'events' => $events,
            'eventId' => $eventId,
            'event' => $event,
            'allocations' => $allocations,
            'expenses' => $expenses,
            'totalAllocated' => $totalAllocated,
            'totalExpenses' => $totalExpenses,
            'pageTitle' => 'Event Report - ' . APP_NAME
        ];
        
        $this->view('reports/event', $data);
    }
    
    /**
     * Cash Book Report
     */
    public function cashBook() {
        $this->requirePermission('reports.view');
        
        $startDate = $this->input('start_date', date('Y-m-01'));
        $endDate = $this->input('end_date', date('Y-m-t'));
        
        // Get cash transactions from transactions table
        $transactionModel = $this->model('Transaction');
        $cashTransactions = $transactionModel->query(
            "SELECT * FROM transactions 
             WHERE (debit_account = '1001' OR credit_account = '1001')
             AND transaction_date BETWEEN ? AND ?
             ORDER BY transaction_date, id",
            [$startDate, $endDate]
        );
        
        $data = [
            'startDate' => $startDate,
            'endDate' => $endDate,
            'transactions' => $cashTransactions,
            'pageTitle' => 'Cash Book - ' . APP_NAME
        ];
        
        $this->view('reports/cash-book', $data);
    }
    
    /**
     * Bank Book Report
     */
    public function bankBook() {
        $this->requirePermission('reports.view');
        
        $startDate = $this->input('start_date', date('Y-m-01'));
        $endDate = $this->input('end_date', date('Y-m-t'));
        $bankAccount = $this->input('bank_account', '1002'); // Default Dhaka Bank
        
        // Get bank transactions
        $transactionModel = $this->model('Transaction');
        $bankTransactions = $transactionModel->query(
            "SELECT * FROM transactions 
             WHERE (debit_account = ? OR credit_account = ?)
             AND transaction_date BETWEEN ? AND ?
             ORDER BY transaction_date, id",
            [$bankAccount, $bankAccount, $startDate, $endDate]
        );
        
        // Get bank accounts
        $accountModel = $this->model('Account');
        $bankAccounts = $accountModel->query(
            "SELECT * FROM accounts 
             WHERE account_subtype = 'bank' AND is_active = 1
             ORDER BY account_name"
        );
        
        $data = [
            'startDate' => $startDate,
            'endDate' => $endDate,
            'bankAccount' => $bankAccount,
            'bankAccounts' => $bankAccounts,
            'transactions' => $bankTransactions,
            'pageTitle' => 'Bank Book - ' . APP_NAME
        ];
        
        $this->view('reports/bank-book', $data);
    }
    
    /**
     * General Ledger Report
     */
    public function generalLedger() {
        $this->requirePermission('reports.view');
        
        $accountCode = $this->input('account_code');
        $startDate = $this->input('start_date', date('Y-01-01'));
        $endDate = $this->input('end_date', date('Y-m-d'));
        
        $accountModel = $this->model('Account');
        $transactionModel = $this->model('Transaction');
        
        $accounts = $accountModel->getAll("is_active = 1", "account_code");
        
        if ($accountCode) {
            $account = $accountModel->findBy('account_code', $accountCode);
            $transactions = $transactionModel->getForGeneralLedger($accountCode, $startDate, $endDate);
            
            $openingBalance = 0;
            $closingBalance = 0;
            
            foreach ($transactions as $t) {
                if ($t['debit_account'] == $accountCode) {
                    $closingBalance += $t['amount'];
                } else {
                    $closingBalance -= $t['amount'];
                }
            }
        } else {
            $account = null;
            $transactions = [];
            $openingBalance = 0;
            $closingBalance = 0;
        }
        
        $data = [
            'accounts' => $accounts,
            'accountCode' => $accountCode,
            'account' => $account,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'transactions' => $transactions,
            'openingBalance' => $openingBalance,
            'closingBalance' => $closingBalance,
            'pageTitle' => 'General Ledger - ' . APP_NAME
        ];
        
        $this->view('reports/general-ledger', $data);
    }
    
    /**
     * Fund Ledger Report
     */
    public function fundLedger() {
        $this->requirePermission('reports.view');
        
        $fundId = $this->input('fund_id');
        $startDate = $this->input('start_date', date('Y-01-01'));
        $endDate = $this->input('end_date', date('Y-m-d'));
        
        $fundModel = $this->model('Fund');
        $transactionModel = $this->model('Transaction');
        
        $funds = $fundModel->getActiveFunds();
        
        if ($fundId) {
            $fund = $fundModel->find($fundId);
            $transactions = $transactionModel->getForFundLedger($fundId, $startDate, $endDate);
        } else {
            $fund = null;
            $transactions = [];
        }
        
        $data = [
            'funds' => $funds,
            'fundId' => $fundId,
            'fund' => $fund,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'transactions' => $transactions,
            'pageTitle' => 'Fund Ledger - ' . APP_NAME
        ];
        
        $this->view('reports/fund-ledger', $data);
    }
    
    /**
     * Audit Trail Report
     */
    public function auditTrail() {
        $this->requirePermission('reports.view');
        
        $userId = $this->input('user_id');
        $actionType = $this->input('action_type');
        $tableName = $this->input('table_name');
        $startDate = $this->input('start_date');
        $endDate = $this->input('end_date');
        
        $condition = "1=1";
        $params = [];
        
        if ($userId) {
            $condition .= " AND user_id = ?";
            $params[] = $userId;
        }
        
        if ($actionType) {
            $condition .= " AND action_type = ?";
            $params[] = $actionType;
        }
        
        if ($tableName) {
            $condition .= " AND table_name = ?";
            $params[] = $tableName;
        }
        
        if ($startDate && $endDate) {
            $condition .= " AND DATE(created_at) BETWEEN ? AND ?";
            $params[] = $startDate;
            $params[] = $endDate;
        }
        
        $db = Database::getInstance();
        $sql = "SELECT al.*, u.username, u.full_name 
                FROM audit_logs al 
                LEFT JOIN users u ON al.user_id = u.id 
                WHERE {$condition} 
                ORDER BY al.created_at DESC 
                LIMIT 500";
        $logs = $db->fetchAll($sql, $params);
        
        // Get users for filter
        $userModel = $this->model('User');
        $users = $userModel->getActiveUsers();
        
        $data = [
            'logs' => $logs,
            'users' => $users,
            'userId' => $userId,
            'actionType' => $actionType,
            'tableName' => $tableName,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'pageTitle' => 'Audit Trail - ' . APP_NAME
        ];
        
        $this->view('reports/audit-trail', $data);
    }
    
    /**
     * Export to CSV
     */
    public function exportCSV($reportType) {
        $this->requirePermission('reports.export');
        
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="' . $reportType . '_' . date('Y-m-d') . '.csv"');
        
        $output = fopen('php://output', 'w');
        
        switch ($reportType) {
            case 'donations':
                $donationModel = $this->model('Donation');
                $donations = $donationModel->getAllWithDetails();
                
                fputcsv($output, ['Donation Code', 'Date', 'Donor', 'Type', 'Amount', 'Fund', 'Receipt']);
                foreach ($donations as $d) {
                    fputcsv($output, [
                        $d['donation_code'],
                        $d['donation_date'],
                        $d['donor_name'],
                        $d['donation_type'],
                        $d['amount'],
                        $d['fund_name'],
                        $d['receipt_number']
                    ]);
                }
                break;
                
            case 'expenses':
                $expenseModel = $this->model('Expense');
                $expenses = $expenseModel->getAllWithDetails();
                
                fputcsv($output, ['Expense Code', 'Date', 'Description', 'Amount', 'Category', 'Status', 'Voucher']);
                foreach ($expenses as $e) {
                    fputcsv($output, [
                        $d['expense_code'],
                        $d['expense_date'],
                        $d['description'],
                        $d['amount'],
                        $d['category_name'],
                        $d['approval_status'],
                        $d['voucher_number']
                    ]);
                }
                break;
                
            default:
                fputcsv($output, ['Report type not supported']);
        }
        
        fclose($output);
        exit;
    }
}
