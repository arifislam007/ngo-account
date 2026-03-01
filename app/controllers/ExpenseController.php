<?php
/**
 * Expense Controller for Sombhabona NGO Accounting System
 */

class ExpenseController extends Controller {
    
    public function __construct() {
        parent::__construct();
        $this->requireAuth();
    }
    
    /**
     * List all expenses
     */
    public function index() {
        $this->requirePermission('expenses.view');
        
        $expenseModel = $this->model('Expense');
        
        $page = $this->input('page', 1);
        $search = $this->input('search');
        $fundId = $this->input('fund_id');
        $categoryId = $this->input('category_id');
        $approvalStatus = $this->input('approval_status');
        $startDate = $this->input('start_date');
        $endDate = $this->input('end_date');
        
        $condition = "1=1";
        $params = [];
        
        if ($fundId) {
            $condition .= " AND e.fund_id = ?";
            $params[] = $fundId;
        }
        
        if ($categoryId) {
            $condition .= " AND e.category_id = ?";
            $params[] = $categoryId;
        }
        
        if ($approvalStatus) {
            $condition .= " AND e.approval_status = ?";
            $params[] = $approvalStatus;
        }
        
        if ($startDate && $endDate) {
            $condition .= " AND e.expense_date BETWEEN ? AND ?";
            $params[] = $startDate;
            $params[] = $endDate;
        }
        
        if ($search) {
            $condition .= " AND (e.expense_code LIKE ? OR e.description LIKE ? OR e.vendor_name LIKE ?)";
            $params[] = "%{$search}%";
            $params[] = "%{$search}%";
            $params[] = "%{$search}%";
        }
        
        $expenses = $expenseModel->paginateWithDetails($page, ITEMS_PER_PAGE, $condition, $params, 'e.expense_date DESC');
        
        // Get summary
        $totalAmount = $expenseModel->getTotalByDateRange($startDate ?: '1970-01-01', $endDate ?: date('Y-m-d'), $fundId);
        
        // Get funds for filter
        $fundModel = $this->model('Fund');
        $funds = $fundModel->getActiveFunds();
        
        // Get categories for filter
        $categoryModel = $this->model('ExpenseCategory');
        $categories = $categoryModel->getAllBy('is_active', 1);
        
        $data = [
            'expenses' => $expenses['items'],
            'pagination' => $expenses,
            'funds' => $funds,
            'categories' => $categories,
            'totalAmount' => $totalAmount,
            'search' => $search,
            'fundId' => $fundId,
            'categoryId' => $categoryId,
            'approvalStatus' => $approvalStatus,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'pageTitle' => 'Expenses - ' . APP_NAME
        ];
        
        $this->view('expenses/index', $data);
    }
    
    /**
     * Create new expense form
     */
    public function create() {
        $this->requirePermission('expenses.create');
        
        $fundModel = $this->model('Fund');
        $categoryModel = $this->model('ExpenseCategory');
        
        $funds = $fundModel->getActiveFunds();
        $categories = $categoryModel->getAllBy('is_active', 1);
        
        $data = [
            'funds' => $funds,
            'categories' => $categories,
            'pageTitle' => 'New Expense - ' . APP_NAME
        ];
        
        $this->view('expenses/create', $data);
    }
    
    /**
     * Store new expense
     */
    public function store() {
        $this->requirePermission('expenses.create');
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect(BASE_URL . '/expenses/create');
        }
        
        $expenseModel = $this->model('Expense');
        $fundModel = $this->model('Fund');
        
        $data = [
            'expense_code' => $expenseModel->generateExpenseCode(),
            'expense_date' => $this->input('expense_date'),
            'fund_id' => $this->input('fund_id') ?: null,
            'category_id' => $this->input('category_id'),
            'vendor_name' => $this->input('vendor_name'),
            'vendor_phone' => $this->input('vendor_phone'),
            'vendor_address' => $this->input('vendor_address'),
            'description' => $this->input('description'),
            'amount' => $this->input('amount'),
            'currency' => $this->input('currency', CURRENCY_CODE),
            'payment_method' => $this->input('payment_method'),
            'payment_reference' => $this->input('payment_reference'),
            'bank_name' => $this->input('bank_name'),
            'cheque_number' => $this->input('cheque_number'),
            'expense_type' => $this->input('expense_type'),
            'notes' => $this->input('notes'),
            'approval_status' => 'pending',
            'created_by' => $_SESSION['user_id']
        ];
        
        $errors = $this->validate($data, [
            'expense_date' => 'required',
            'category_id' => 'required',
            'description' => 'required',
            'amount' => 'required'
        ]);
        
        if (!empty($errors)) {
            $this->setFlash('error', implode('<br>', array_values($errors)));
            $this->redirect(BASE_URL . '/expenses/create');
        }
        
        try {
            $db = Database::getInstance();
            $db->beginTransaction();
            
            $expenseId = $expenseModel->create($data);
            
            // Handle file upload for voucher
            if (!empty($_FILES['voucher']['name'])) {
                $uploadDir = UPLOADS_PATH . '/vouchers/';
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0755, true);
                }
                
                $fileName = 'voucher_' . $expenseId . '_' . time() . '.' . pathinfo($_FILES['voucher']['name'], PATHINFO_EXTENSION);
                $uploadFile = $uploadDir . $fileName;
                
                if (move_uploaded_file($_FILES['voucher']['tmp_name'], $uploadFile)) {
                    $expenseModel->update($expenseId, [
                        'voucher_attached' => 1,
                        'voucher_path' => $uploadFile
                    ]);
                }
            }
            
            $db->commit();
            
            $this->logAudit('create', 'expenses', $expenseId, null, $data, 'Expense created');
            $this->setFlash('success', 'Expense recorded successfully. Pending approval.');
            $this->redirect(BASE_URL . '/expenses/view/' . $expenseId);
        } catch (Exception $e) {
            $db->rollback();
            $this->setFlash('error', $e->getMessage());
            $this->redirect(BASE_URL . '/expenses/create');
        }
    }
    
    /**
     * View expense details
     */
    public function view($id) {
        $this->requirePermission('expenses.view');
        
        $expenseModel = $this->model('Expense');
        $expense = $expenseModel->getWithDetails($id);
        
        if (!$expense) {
            $this->setFlash('error', 'Expense not found');
            $this->redirect(BASE_URL . '/expenses');
        }
        
        $data = [
            'expense' => $expense,
            'pageTitle' => 'Expense Details - ' . APP_NAME
        ];
        
        $this->view('expenses/view', $data);
    }
    
    /**
     * Approve expense
     */
    public function approve($id) {
        $this->requirePermission('expenses.approve');
        
        $expenseModel = $this->model('Expense');
        $fundModel = $this->model('Fund');
        
        $expense = $expenseModel->find($id);
        
        if (!$expense) {
            $this->setFlash('error', 'Expense not found');
            $this->redirect(BASE_URL . '/expenses');
        }
        
        if ($expense['approval_status'] !== 'pending') {
            $this->setFlash('error', 'Expense is not pending approval');
            $this->redirect(BASE_URL . '/expenses/view/' . $id);
        }
        
        try {
            $db = Database::getInstance();
            $db->beginTransaction();
            
            $expenseModel->approve($id, $_SESSION['user_id']);
            
            // Generate voucher number
            $voucherNumber = $expenseModel->generateVoucherNumber($id);
            $expenseModel->update($id, ['voucher_number' => $voucherNumber]);
            
            // Update fund balance if assigned to fund
            if ($expense['fund_id']) {
                $fundModel->updateBalance($expense['fund_id']);
            }
            
            $db->commit();
            
            $this->logAudit('update', 'expenses', $id, $expense, ['approval_status' => 'approved'], 'Expense approved');
            $this->setFlash('success', 'Expense approved successfully');
        } catch (Exception $e) {
            $db->rollback();
            $this->setFlash('error', $e->getMessage());
        }
        
        $this->redirect(BASE_URL . '/expenses/view/' . $id);
    }
    
    /**
     * Reject expense
     */
    public function reject($id) {
        $this->requirePermission('expenses.approve');
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect(BASE_URL . '/expenses/view/' . $id);
        }
        
        $expenseModel = $this->model('Expense');
        $expense = $expenseModel->find($id);
        
        if (!$expense) {
            $this->setFlash('error', 'Expense not found');
            $this->redirect(BASE_URL . '/expenses');
        }
        
        $reason = $this->input('reason');
        
        try {
            $expenseModel->reject($id, $reason);
            $this->logAudit('update', 'expenses', $id, $expense, ['approval_status' => 'rejected'], 'Expense rejected: ' . $reason);
            $this->setFlash('success', 'Expense rejected');
        } catch (Exception $e) {
            $this->setFlash('error', $e->getMessage());
        }
        
        $this->redirect(BASE_URL . '/expenses/view/' . $id);
    }
    
    /**
     * Pending approvals list
     */
    public function pending() {
        $this->requirePermission('expenses.approve');
        
        $expenseModel = $this->model('Expense');
        $pendingExpenses = $expenseModel->getPendingApprovals();
        
        $data = [
            'expenses' => $pendingExpenses,
            'pageTitle' => 'Pending Approvals - ' . APP_NAME
        ];
        
        $this->view('expenses/pending', $data);
    }
    
    /**
     * Print voucher (PDF)
     */
    public function printVoucher($id) {
        $this->requirePermission('expenses.view');
        
        $expenseModel = $this->model('Expense');
        $expense = $expenseModel->getWithDetails($id);
        
        if (!$expense) {
            $this->setFlash('error', 'Expense not found');
            $this->redirect(BASE_URL . '/expenses');
        }
        
        if ($expense['approval_status'] !== 'approved') {
            $this->setFlash('error', 'Expense must be approved to print voucher');
            $this->redirect(BASE_URL . '/expenses/view/' . $id);
        }
        
        // Simple HTML output for printing
        header('Content-Type: text/html; charset=utf-8');
        echo '<!DOCTYPE html>
        <html>
        <head>
            <title>Payment Voucher - ' . $expense['voucher_number'] . '</title>
            <style>
                body { font-family: Arial, sans-serif; max-width: 800px; margin: 0 auto; padding: 20px; }
                .voucher { border: 2px solid #333; padding: 30px; }
                .header { text-align: center; margin-bottom: 30px; }
                .voucher-number { background: #f5f5f5; padding: 10px; margin: 20px 0; }
                .amount { font-size: 24px; font-weight: bold; color: #dc3545; }
                .footer { margin-top: 30px; border-top: 1px solid #ccc; padding-top: 20px; }
                .signature { margin-top: 50px; display: flex; justify-content: space-between; }
                @media print { body { margin: 0; } }
            </style>
        </head>
        <body>
            <div class="voucher">
                <div class="header">
                    <div style="font-size: 24px; font-weight: bold;">Sombhabona</div>
                    <p>NGO Accounting System</p>
                    <h2>PAYMENT VOUCHER</h2>
                </div>
                <div class="voucher-number">
                    <strong>Voucher No:</strong> ' . $expense['voucher_number'] . '<br>
                    <strong>Date:</strong> ' . date(DISPLAY_DATE_FORMAT, strtotime($expense['expense_date'])) . '
                </div>
                <table style="width: 100%; margin: 20px 0;">
                    <tr>
                        <td style="padding: 8px;"><strong>Payee:</strong></td>
                        <td style="padding: 8px;">' . $expense['vendor_name'] ?? 'N/A' . '</td>
                    </tr>
                    <tr>
                        <td style="padding: 8px;"><strong>Description:</strong></td>
                        <td style="padding: 8px;">' . $expense['description'] . '</td>
                    </tr>
                    <tr>
                        <td style="padding: 8px;"><strong>Category:</strong></td>
                        <td style="padding: 8px;">' . $expense['category_name'] . '</td>
                    </tr>
                    <tr>
                        <td style="padding: 8px;"><strong>Fund:</strong></td>
                        <td style="padding: 8px;">' . ($expense['fund_name'] ?? 'General') . '</td>
                    </tr>
                    <tr>
                        <td style="padding: 8px;"><strong>Payment Method:</strong></td>
                        <td style="padding: 8px;">' . ucfirst($expense['payment_method']) . '</td>
                    </tr>
                </table>
                <hr>
                <p><strong>Amount Paid:</strong></p>
                <p class="amount">' . CURRENCY_SYMBOL . ' ' . number_format($expense['amount'], 2) . '</p>
                <p><strong>In Words:</strong> ' . $this->numberToWords($expense['amount']) . ' Taka Only</p>
                <div class="signature">
                    <div><p>Prepared By</p><br><br>________________</div>
                    <div><p>Checked By</p><br><br>________________</div>
                    <div><p>Approved By</p><br><br>________________</div>
                    <div><p>Received By</p><br><br>________________</div>
                </div>
            </div>
            <script>window.print();</script>
        </body>
        </html>';
        exit;
    }
    
    /**
     * Convert number to words
     */
    private function numberToWords($amount) {
        $ones = ['', 'One', 'Two', 'Three', 'Four', 'Five', 'Six', 'Seven', 'Eight', 'Nine', 'Ten', 'Eleven', 'Twelve', 'Thirteen', 'Fourteen', 'Fifteen', 'Sixteen', 'Seventeen', 'Eighteen', 'Nineteen'];
        $tens = ['', '', 'Twenty', 'Thirty', 'Forty', 'Fifty', 'Sixty', 'Seventy', 'Eighty', 'Ninety'];
        
        $amount = round($amount);
        if ($amount < 20) {
            return $ones[$amount];
        }
        
        $words = '';
        if ($amount < 100) {
            $words = $tens[intval($amount / 10)];
            if ($amount % 10 > 0) {
                $words .= ' ' . $ones[$amount % 10];
            }
        } elseif ($amount < 1000) {
            $words = $ones[intval($amount / 100)] . ' Hundred';
            if ($amount % 100 > 0) {
                $words .= ' ' . $this->numberToWords($amount % 100);
            }
        } elseif ($amount < 100000) {
            $words = $this->numberToWords(intval($amount / 1000)) . ' Thousand';
            if ($amount % 1000 > 0) {
                $words .= ' ' . $this->numberToWords($amount % 1000);
            }
        } else {
            $words = $this->numberToWords(intval($amount / 100000)) . ' Lakh';
            if ($amount % 100000 > 0) {
                $words .= ' ' . $this->numberToWords($amount % 100000);
            }
        }
        
        return $words;
    }
    
    /**
     * Delete expense
     */
    public function delete($id) {
        $this->requirePermission('expenses.delete');
        
        $expenseModel = $this->model('Expense');
        $fundModel = $this->model('Fund');
        $expense = $expenseModel->find($id);
        
        if (!$expense) {
            $this->setFlash('error', 'Expense not found');
            $this->redirect(BASE_URL . '/expenses');
        }
        
        try {
            $db = Database::getInstance();
            $db->beginTransaction();
            
            $fundId = $expense['fund_id'];
            $expenseModel->delete($id);
            
            if ($fundId) {
                $fundModel->updateBalance($fundId);
            }
            
            $db->commit();
            
            $this->logAudit('delete', 'expenses', $id, $expense, null, 'Expense deleted');
            $this->setFlash('success', 'Expense deleted successfully');
        } catch (Exception $e) {
            $db->rollback();
            $this->setFlash('error', $e->getMessage());
        }
        
        $this->redirect(BASE_URL . '/expenses');
    }
}
