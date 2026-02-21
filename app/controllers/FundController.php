<?php
/**
 * Fund Controller for Sombhabona NGO Accounting System
 */

class FundController extends Controller {
    
    public function __construct() {
        parent::__construct();
        $this->requireAuth();
    }
    
    /**
     * List all funds
     */
    public function index() {
        $this->requirePermission('funds.view');
        
        $fundModel = $this->model('Fund');
        
        $page = $this->input('page', 1);
        $search = $this->input('search');
        $type = $this->input('type');
        $category = $this->input('category');
        $status = $this->input('status', 'active');
        
        $condition = "1=1";
        $params = [];
        
        if ($status !== 'all') {
            $condition .= " AND status = ?";
            $params[] = $status;
        }
        
        if ($type) {
            $condition .= " AND fund_type = ?";
            $params[] = $type;
        }
        
        if ($category) {
            $condition .= " AND fund_category = ?";
            $params[] = $category;
        }
        
        if ($search) {
            $condition .= " AND (fund_name LIKE ? OR fund_code LIKE ?)";
            $params[] = "%{$search}%";
            $params[] = "%{$search}%";
        }
        
        $funds = $fundModel->paginate($page, ITEMS_PER_PAGE, $condition, $params, 'created_at DESC');
        
        $data = [
            'funds' => $funds['items'],
            'pagination' => $funds,
            'search' => $search,
            'type' => $type,
            'category' => $category,
            'status' => $status,
            'pageTitle' => 'Funds Management - ' . APP_NAME
        ];
        
        $this->view('funds/index', $data);
    }
    
    /**
     * View fund details
     */
    public function view($id) {
        $this->requirePermission('funds.view');
        
        $fundModel = $this->model('Fund');
        $donationModel = $this->model('Donation');
        $expenseModel = $this->model('Expense');
        
        $fund = $fundModel->find($id);
        
        if (!$fund) {
            $this->setFlash('error', 'Fund not found');
            $this->redirect(BASE_URL . '/funds');
        }
        
        $fundBalance = $fundModel->getWithBalance($id);
        $transactions = $fundModel->getTransactions($id);
        $donations = $donationModel->getByFund($id);
        $expenses = $expenseModel->getByFund($id);
        
        $data = [
            'fund' => $fundBalance,
            'transactions' => $transactions,
            'donations' => $donations,
            'expenses' => $expenses,
            'pageTitle' => $fund['fund_name'] . ' - Fund Details - ' . APP_NAME
        ];
        
        $this->view('funds/view', $data);
    }
    
    /**
     * Create new fund form
     */
    public function create() {
        $this->requirePermission('funds.create');
        
        $data = [
            'pageTitle' => 'Create New Fund - ' . APP_NAME
        ];
        
        $this->view('funds/create', $data);
    }
    
    /**
     * Store new fund
     */
    public function store() {
        $this->requirePermission('funds.create');
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect(BASE_URL . '/funds/create');
        }
        
        $fundModel = $this->model('Fund');
        
        $data = [
            'fund_code' => $fundModel->generateFundCode(),
            'fund_name' => $this->input('fund_name'),
            'fund_type' => $this->input('fund_type'),
            'fund_category' => $this->input('fund_category'),
            'description' => $this->input('description'),
            'target_amount' => $this->input('target_amount'),
            'start_date' => $this->input('start_date'),
            'end_date' => $this->input('end_date'),
            'status' => $this->input('status', 'active'),
            'created_by' => $_SESSION['user_id']
        ];
        
        $errors = $this->validate($data, [
            'fund_name' => 'required|max:100',
            'fund_type' => 'required',
            'fund_category' => 'required'
        ]);
        
        if (!empty($errors)) {
            $this->setFlash('error', implode('<br>', array_values($errors)));
            $this->redirect(BASE_URL . '/funds/create');
        }
        
        try {
            $fundId = $fundModel->create($data);
            $this->logAudit('create', 'funds', $fundId, null, $data, 'Fund created');
            $this->setFlash('success', 'Fund created successfully');
            $this->redirect(BASE_URL . '/funds/view/' . $fundId);
        } catch (Exception $e) {
            $this->setFlash('error', $e->getMessage());
            $this->redirect(BASE_URL . '/funds/create');
        }
    }
    
    /**
     * Edit fund form
     */
    public function edit($id) {
        $this->requirePermission('funds.edit');
        
        $fundModel = $this->model('Fund');
        $fund = $fundModel->find($id);
        
        if (!$fund) {
            $this->setFlash('error', 'Fund not found');
            $this->redirect(BASE_URL . '/funds');
        }
        
        $data = [
            'fund' => $fund,
            'pageTitle' => 'Edit Fund - ' . APP_NAME
        ];
        
        $this->view('funds/edit', $data);
    }
    
    /**
     * Update fund
     */
    public function update($id) {
        $this->requirePermission('funds.edit');
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect(BASE_URL . '/funds/edit/' . $id);
        }
        
        $fundModel = $this->model('Fund');
        $oldFund = $fundModel->find($id);
        
        if (!$oldFund) {
            $this->setFlash('error', 'Fund not found');
            $this->redirect(BASE_URL . '/funds');
        }
        
        $data = [
            'fund_name' => $this->input('fund_name'),
            'fund_type' => $this->input('fund_type'),
            'fund_category' => $this->input('fund_category'),
            'description' => $this->input('description'),
            'target_amount' => $this->input('target_amount'),
            'start_date' => $this->input('start_date'),
            'end_date' => $this->input('end_date'),
            'status' => $this->input('status')
        ];
        
        try {
            $fundModel->update($id, $data);
            $this->logAudit('update', 'funds', $id, $oldFund, $data, 'Fund updated');
            $this->setFlash('success', 'Fund updated successfully');
            $this->redirect(BASE_URL . '/funds/view/' . $id);
        } catch (Exception $e) {
            $this->setFlash('error', $e->getMessage());
            $this->redirect(BASE_URL . '/funds/edit/' . $id);
        }
    }
    
    /**
     * Delete fund
     */
    public function delete($id) {
        $this->requirePermission('funds.delete');
        
        $fundModel = $this->model('Fund');
        $fund = $fundModel->find($id);
        
        if (!$fund) {
            $this->setFlash('error', 'Fund not found');
            $this->redirect(BASE_URL . '/funds');
        }
        
        try {
            $fundModel->delete($id);
            $this->logAudit('delete', 'funds', $id, $fund, null, 'Fund deleted');
            $this->setFlash('success', 'Fund deleted successfully');
        } catch (Exception $e) {
            $this->setFlash('error', $e->getMessage());
        }
        
        $this->redirect(BASE_URL . '/funds');
    }
    
    /**
     * Fund summary report
     */
    public function summary() {
        $this->requirePermission('reports.view');
        
        $fundModel = $this->model('Fund');
        $funds = $fundModel->getAllWithBalances();
        $summary = $fundModel->getSummary();
        
        $data = [
            'funds' => $funds,
            'summary' => $summary,
            'pageTitle' => 'Fund Summary Report - ' . APP_NAME
        ];
        
        $this->view('funds/summary', $data);
    }
}
