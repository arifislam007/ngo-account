<?php
/**
 * Donation Controller for Sombhabona NGO Accounting System
 */

class DonationController extends Controller {
    
    public function __construct() {
        parent::__construct();
        $this->requireAuth();
    }
    
    /**
     * List all donations
     */
    public function index() {
        $this->requirePermission('donations.view');
        
        $donationModel = $this->model('Donation');
        
        $page = $this->input('page', 1);
        $search = $this->input('search');
        $fundId = $this->input('fund_id');
        $donorId = $this->input('donor_id');
        $type = $this->input('type');
        $startDate = $this->input('start_date');
        $endDate = $this->input('end_date');
        
        $condition = "1=1";
        $params = [];
        
        if ($fundId) {
            $condition .= " AND dn.fund_id = ?";
            $params[] = $fundId;
        }
        
        if ($donorId) {
            $condition .= " AND dn.donor_id = ?";
            $params[] = $donorId;
        }
        
        if ($type) {
            $condition .= " AND dn.donation_type = ?";
            $params[] = $type;
        }
        
        if ($startDate && $endDate) {
            $condition .= " AND dn.donation_date BETWEEN ? AND ?";
            $params[] = $startDate;
            $params[] = $endDate;
        }
        
        if ($search) {
            $condition .= " AND (dn.donation_code LIKE ? OR d.donor_name LIKE ? OR dn.receipt_number LIKE ?)";
            $params[] = "%{$search}%";
            $params[] = "%{$search}%";
            $params[] = "%{$search}%";
        }
        
        $donations = $donationModel->paginateWithDetails($page, ITEMS_PER_PAGE, $condition, $params, 'dn.donation_date DESC');
        
        // Get summary
        $totalAmount = $donationModel->getTotalByDateRange($startDate ?: '1970-01-01', $endDate ?: date('Y-m-d'), $fundId);
        
        // Get funds for filter
        $fundModel = $this->model('Fund');
        $funds = $fundModel->getActiveFunds();
        
        // Get donors for filter
        $donorModel = $this->model('Donor');
        $donors = $donorModel->getAllWithSummaries();
        
        $data = [
            'donations' => $donations['items'],
            'pagination' => $donations,
            'funds' => $funds,
            'donors' => $donors,
            'totalAmount' => $totalAmount,
            'search' => $search,
            'fundId' => $fundId,
            'donorId' => $donorId,
            'type' => $type,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'pageTitle' => 'Donations - ' . APP_NAME
        ];
        
        $this->view('donations/index', $data);
    }
    
    /**
     * Create new donation form
     */
    public function create() {
        $this->requirePermission('donations.create');
        
        $donorModel = $this->model('Donor');
        $fundModel = $this->model('Fund');
        
        $donors = $donorModel->getAllWithSummaries();
        $funds = $fundModel->getActiveFunds();
        
        $data = [
            'donors' => $donors,
            'funds' => $funds,
            'pageTitle' => 'New Donation - ' . APP_NAME
        ];
        
        $this->view('donations/create', $data);
    }
    
    /**
     * Store new donation
     */
    public function store() {
        $this->requirePermission('donations.create');
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect(BASE_URL . '/donations/create');
        }
        
        $donationModel = $this->model('Donation');
        $fundModel = $this->model('Fund');
        
        $data = [
            'donation_code' => $donationModel->generateDonationCode(),
            'donor_id' => $this->input('donor_id'),
            'fund_id' => $this->input('fund_id') ?: null,
            'donation_date' => $this->input('donation_date'),
            'donation_type' => $this->input('donation_type'),
            'amount' => $this->input('amount'),
            'currency' => $this->input('currency', CURRENCY_CODE),
            'payment_method' => $this->input('payment_method'),
            'payment_reference' => $this->input('payment_reference'),
            'bank_name' => $this->input('bank_name'),
            'branch_name' => $this->input('branch_name'),
            'cheque_number' => $this->input('cheque_number'),
            'is_anonymous' => $this->input('is_anonymous', 0),
            'designation' => $this->input('designation'),
            'tax_deductible' => $this->input('tax_deductible', 1),
            'notes' => $this->input('notes'),
            'created_by' => $_SESSION['user_id']
        ];
        
        $errors = $this->validate($data, [
            'donor_id' => 'required',
            'donation_date' => 'required',
            'donation_type' => 'required',
            'amount' => 'required'
        ]);
        
        if (!empty($errors)) {
            $this->setFlash('error', implode('<br>', array_values($errors)));
            $this->redirect(BASE_URL . '/donations/create');
        }
        
        try {
            $db = Database::getInstance();
            $db->beginTransaction();
            
            $donationId = $donationModel->create($data);
            
            // Update fund balance if fund is assigned
            if ($data['fund_id']) {
                $fundModel->updateBalance($data['fund_id']);
            }
            
            $db->commit();
            
            $this->logAudit('create', 'donations', $donationId, null, $data, 'Donation created');
            $this->setFlash('success', 'Donation recorded successfully');
            
            // Redirect to view or issue receipt
            if ($this->input('issue_receipt', 0)) {
                $this->redirect(BASE_URL . '/donations/receipt/' . $donationId);
            } else {
                $this->redirect(BASE_URL . '/donations/view/' . $donationId);
            }
        } catch (Exception $e) {
            $db->rollback();
            $this->setFlash('error', $e->getMessage());
            $this->redirect(BASE_URL . '/donations/create');
        }
    }
    
    /**
     * View donation details
     */
    public function view($id) {
        $this->requirePermission('donations.view');
        
        $donationModel = $this->model('Donation');
        $donation = $donationModel->getWithDetails($id);
        
        if (!$donation) {
            $this->setFlash('error', 'Donation not found');
            $this->redirect(BASE_URL . '/donations');
        }
        
        $data = [
            'donation' => $donation,
            'pageTitle' => 'Donation Details - ' . APP_NAME
        ];
        
        $this->view('donations/view', $data);
    }
    
    /**
     * Issue receipt
     */
    public function receipt($id) {
        $this->requirePermission('donations.view');
        
        $donationModel = $this->model('Donation');
        $donation = $donationModel->getWithDetails($id);
        
        if (!$donation) {
            $this->setFlash('error', 'Donation not found');
            $this->redirect(BASE_URL . '/donations');
        }
        
        // Generate receipt if not already issued
        if (!$donation['receipt_issued']) {
            $donationModel->issueReceipt($id);
            $donation = $donationModel->getWithDetails($id);
        }
        
        $data = [
            'donation' => $donation,
            'pageTitle' => 'Donation Receipt - ' . APP_NAME
        ];
        
        $this->view('donations/receipt', $data);
    }
    
    /**
     * Print receipt (PDF)
     */
    public function printReceipt($id) {
        $this->requirePermission('donations.view');
        
        $donationModel = $this->model('Donation');
        $donation = $donationModel->getWithDetails($id);
        
        if (!$donation) {
            $this->setFlash('error', 'Donation not found');
            $this->redirect(BASE_URL . '/donations');
        }
        
        // Generate receipt if not already issued
        if (!$donation['receipt_issued']) {
            $donationModel->issueReceipt($id);
        }
        
        // Simple HTML output for printing (in production, use TCPDF or FPDF)
        header('Content-Type: text/html; charset=utf-8');
        echo '<!DOCTYPE html>
        <html>
        <head>
            <title>Donation Receipt - ' . $donation['receipt_number'] . '</title>
            <style>
                body { font-family: Arial, sans-serif; max-width: 800px; margin: 0 auto; padding: 20px; }
                .receipt { border: 2px solid #333; padding: 30px; }
                .header { text-align: center; margin-bottom: 30px; }
                .logo { font-size: 24px; font-weight: bold; }
                .receipt-number { background: #f5f5f5; padding: 10px; margin: 20px 0; }
                .amount { font-size: 24px; font-weight: bold; color: #28a745; }
                .footer { margin-top: 30px; border-top: 1px solid #ccc; padding-top: 20px; }
                @media print { body { margin: 0; } }
            </style>
        </head>
        <body>
            <div class="receipt">
                <div class="header">
                    <div class="logo">Sombhabona</div>
                    <p>NGO Accounting System</p>
                </div>
                <div class="receipt-number">
                    <strong>Receipt No:</strong> ' . $donation['receipt_number'] . '<br>
                    <strong>Date:</strong> ' . date(DISPLAY_DATE_FORMAT) . '
                </div>
                <p><strong>Donor Name:</strong> ' . ($donation['is_anonymous'] ? 'Anonymous' : $donation['donor_name']) . '</p>
                <p><strong>Address:</strong> ' . ($donation['is_anonymous'] ? 'N/A' : ($donation['address'] ?? 'N/A')) . '</p>
                <p><strong>Donation Date:</strong> ' . date(DISPLAY_DATE_FORMAT, strtotime($donation['donation_date'])) . '</p>
                <p><strong>Donation Type:</strong> ' . ucfirst($donation['donation_type']) . '</p>
                <p><strong>Fund:</strong> ' . ($donation['fund_name'] ?? 'General Fund') . '</p>
                <hr>
                <p><strong>Amount Received:</strong></p>
                <p class="amount">' . CURRENCY_SYMBOL . ' ' . number_format($donation['amount'], 2) . '</p>
                <p><strong>In Words:</strong> ' . $this->numberToWords($donation['amount']) . ' Taka Only</p>
                <div class="footer">
                    <p><strong>Thank you for your donation!</strong></p>
                    <p>Sombhabona is a non-profit organization working for education, skill development, and social welfare in Bangladesh.</p>
                    <p><strong>Authorized Signature</strong></p>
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
     * Edit donation form
     */
    public function edit($id) {
        $this->requirePermission('donations.edit');
        
        $donationModel = $this->model('Donation');
        $donorModel = $this->model('Donor');
        $fundModel = $this->model('Fund');
        
        $donation = $donationModel->find($id);
        
        if (!$donation) {
            $this->setFlash('error', 'Donation not found');
            $this->redirect(BASE_URL . '/donations');
        }
        
        $donors = $donorModel->getAllWithSummaries();
        $funds = $fundModel->getActiveFunds();
        
        $data = [
            'donation' => $donation,
            'donors' => $donors,
            'funds' => $funds,
            'pageTitle' => 'Edit Donation - ' . APP_NAME
        ];
        
        $this->view('donations/edit', $data);
    }
    
    /**
     * Update donation
     */
    public function update($id) {
        $this->requirePermission('donations.edit');
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect(BASE_URL . '/donations/edit/' . $id);
        }
        
        $donationModel = $this->model('Donation');
        $fundModel = $this->model('Fund');
        $oldDonation = $donationModel->find($id);
        
        if (!$oldDonation) {
            $this->setFlash('error', 'Donation not found');
            $this->redirect(BASE_URL . '/donations');
        }
        
        $data = [
            'donor_id' => $this->input('donor_id'),
            'fund_id' => $this->input('fund_id') ?: null,
            'donation_date' => $this->input('donation_date'),
            'donation_type' => $this->input('donation_type'),
            'amount' => $this->input('amount'),
            'payment_method' => $this->input('payment_method'),
            'payment_reference' => $this->input('payment_reference'),
            'is_anonymous' => $this->input('is_anonymous', 0),
            'designation' => $this->input('designation'),
            'tax_deductible' => $this->input('tax_deductible', 1),
            'notes' => $this->input('notes')
        ];
        
        try {
            $db = Database::getInstance();
            $db->beginTransaction();
            
            $donationModel->update($id, $data);
            
            // Update fund balances
            if ($oldDonation['fund_id'] != $data['fund_id']) {
                if ($oldDonation['fund_id']) {
                    $fundModel->updateBalance($oldDonation['fund_id']);
                }
                if ($data['fund_id']) {
                    $fundModel->updateBalance($data['fund_id']);
                }
            }
            
            $db->commit();
            
            $this->logAudit('update', 'donations', $id, $oldDonation, $data, 'Donation updated');
            $this->setFlash('success', 'Donation updated successfully');
            $this->redirect(BASE_URL . '/donations/view/' . $id);
        } catch (Exception $e) {
            $db->rollback();
            $this->setFlash('error', $e->getMessage());
            $this->redirect(BASE_URL . '/donations/edit/' . $id);
        }
    }
    
    /**
     * Delete donation
     */
    public function delete($id) {
        $this->requirePermission('donations.delete');
        
        $donationModel = $this->model('Donation');
        $fundModel = $this->model('Fund');
        $donation = $donationModel->find($id);
        
        if (!$donation) {
            $this->setFlash('error', 'Donation not found');
            $this->redirect(BASE_URL . '/donations');
        }
        
        try {
            $db = Database::getInstance();
            $db->beginTransaction();
            
            $fundId = $donation['fund_id'];
            $donationModel->delete($id);
            
            if ($fundId) {
                $fundModel->updateBalance($fundId);
            }
            
            $db->commit();
            
            $this->logAudit('delete', 'donations', $id, $donation, null, 'Donation deleted');
            $this->setFlash('success', 'Donation deleted successfully');
        } catch (Exception $e) {
            $db->rollback();
            $this->setFlash('error', $e->getMessage());
        }
        
        $this->redirect(BASE_URL . '/donations');
    }
}
