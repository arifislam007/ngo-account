<?php
/**
 * Donor Controller for Sombhabona NGO Accounting System
 */

class DonorController extends Controller {
    
    public function __construct() {
        parent::__construct();
        $this->requireAuth();
    }
    
    /**
     * List all donors
     */
    public function index() {
        $this->requirePermission('donors.view');
        
        $donorModel = $this->model('Donor');
        
        $page = $this->input('page', 1);
        $search = $this->input('search');
        $type = $this->input('type');
        
        $condition = "1=1";
        $params = [];
        
        if ($type) {
            $condition .= " AND donor_type = ?";
            $params[] = $type;
        }
        
        if ($search) {
            $condition .= " AND (donor_name LIKE ? OR donor_code LIKE ? OR email LIKE ? OR phone LIKE ?)";
            $params[] = "%{$search}%";
            $params[] = "%{$search}%";
            $params[] = "%{$search}%";
            $params[] = "%{$search}%";
        }
        
        $donors = $donorModel->paginateWithSummaries($page, ITEMS_PER_PAGE, $condition, $params, 'total_donations DESC');
        
        $data = [
            'donors' => $donors['items'],
            'pagination' => $donors,
            'search' => $search,
            'type' => $type,
            'pageTitle' => 'Donors - ' . APP_NAME
        ];
        
        $this->view('donors/index', $data);
    }
    
    /**
     * View donor details
     */
    public function view($id) {
        $this->requirePermission('donors.view');
        
        $donorModel = $this->model('Donor');
        $donationModel = $this->model('Donation');
        
        $donor = $donorModel->getWithSummary($id);
        
        if (!$donor) {
            $this->setFlash('error', 'Donor not found');
            $this->redirect(BASE_URL . '/donors');
        }
        
        $donations = $donationModel->getByDonor($id);
        
        $data = [
            'donor' => $donor,
            'donations' => $donations,
            'pageTitle' => $donor['donor_name'] . ' - Donor Details - ' . APP_NAME
        ];
        
        $this->view('donors/view', $data);
    }
    
    /**
     * Create new donor form
     */
    public function create() {
        $this->requirePermission('donors.create');
        
        $data = [
            'pageTitle' => 'Create New Donor - ' . APP_NAME
        ];
        
        $this->view('donors/create', $data);
    }
    
    /**
     * Store new donor
     */
    public function store() {
        $this->requirePermission('donors.create');
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect(BASE_URL . '/donors/create');
        }
        
        $donorModel = $this->model('Donor');
        
        $data = [
            'donor_code' => $donorModel->generateDonorCode(),
            'donor_type' => $this->input('donor_type'),
            'donor_name' => $this->input('donor_name'),
            'email' => $this->input('email'),
            'phone' => $this->input('phone'),
            'address' => $this->input('address'),
            'country' => $this->input('country', 'Bangladesh'),
            'nid_passport' => $this->input('nid_passport'),
            'tax_exempt' => $this->input('tax_exempt', 0),
            'preferred_contact' => $this->input('preferred_contact', 'email'),
            'notes' => $this->input('notes'),
            'created_by' => $_SESSION['user_id']
        ];
        
        $errors = $this->validate($data, [
            'donor_type' => 'required',
            'donor_name' => 'required|max:150'
        ]);
        
        if (!empty($errors)) {
            $this->setFlash('error', implode('<br>', array_values($errors)));
            $this->redirect(BASE_URL . '/donors/create');
        }
        
        try {
            $donorId = $donorModel->create($data);
            $this->logAudit('create', 'donors', $donorId, null, $data, 'Donor created');
            $this->setFlash('success', 'Donor created successfully');
            $this->redirect(BASE_URL . '/donors/view/' . $donorId);
        } catch (Exception $e) {
            $this->setFlash('error', $e->getMessage());
            $this->redirect(BASE_URL . '/donors/create');
        }
    }
    
    /**
     * Edit donor form
     */
    public function edit($id) {
        $this->requirePermission('donors.edit');
        
        $donorModel = $this->model('Donor');
        $donor = $donorModel->find($id);
        
        if (!$donor) {
            $this->setFlash('error', 'Donor not found');
            $this->redirect(BASE_URL . '/donors');
        }
        
        $data = [
            'donor' => $donor,
            'pageTitle' => 'Edit Donor - ' . APP_NAME
        ];
        
        $this->view('donors/edit', $data);
    }
    
    /**
     * Update donor
     */
    public function update($id) {
        $this->requirePermission('donors.edit');
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect(BASE_URL . '/donors/edit/' . $id);
        }
        
        $donorModel = $this->model('Donor');
        $oldDonor = $donorModel->find($id);
        
        if (!$oldDonor) {
            $this->setFlash('error', 'Donor not found');
            $this->redirect(BASE_URL . '/donors');
        }
        
        $data = [
            'donor_type' => $this->input('donor_type'),
            'donor_name' => $this->input('donor_name'),
            'email' => $this->input('email'),
            'phone' => $this->input('phone'),
            'address' => $this->input('address'),
            'country' => $this->input('country'),
            'nid_passport' => $this->input('nid_passport'),
            'tax_exempt' => $this->input('tax_exempt', 0),
            'preferred_contact' => $this->input('preferred_contact'),
            'notes' => $this->input('notes')
        ];
        
        try {
            $donorModel->update($id, $data);
            $this->logAudit('update', 'donors', $id, $oldDonor, $data, 'Donor updated');
            $this->setFlash('success', 'Donor updated successfully');
            $this->redirect(BASE_URL . '/donors/view/' . $id);
        } catch (Exception $e) {
            $this->setFlash('error', $e->getMessage());
            $this->redirect(BASE_URL . '/donors/edit/' . $id);
        }
    }
    
    /**
     * Delete donor
     */
    public function delete($id) {
        $this->requirePermission('donors.delete');
        
        $donorModel = $this->model('Donor');
        $donor = $donorModel->find($id);
        
        if (!$donor) {
            $this->setFlash('error', 'Donor not found');
            $this->redirect(BASE_URL . '/donors');
        }
        
        try {
            $donorModel->delete($id);
            $this->logAudit('delete', 'donors', $id, $donor, null, 'Donor deleted');
            $this->setFlash('success', 'Donor deleted successfully');
        } catch (Exception $e) {
            $this->setFlash('error', $e->getMessage());
        }
        
        $this->redirect(BASE_URL . '/donors');
    }
}
