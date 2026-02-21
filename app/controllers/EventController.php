<?php
/**
 * Event Controller for Sombhabona NGO Accounting System
 */

class EventController extends Controller {
    
    public function __construct() {
        parent::__construct();
        $this->requireAuth();
    }
    
    /**
     * List all events
     */
    public function index() {
        $this->requirePermission('events.view');
        
        $eventModel = $this->model('Event');
        
        $page = $this->input('page', 1);
        $status = $this->input('status');
        $type = $this->input('type');
        $search = $this->input('search');
        
        $condition = "1=1";
        $params = [];
        
        if ($status) {
            $condition .= " AND status = ?";
            $params[] = $status;
        }
        
        if ($type) {
            $condition .= " AND event_type = ?";
            $params[] = $type;
        }
        
        if ($search) {
            $condition .= " AND (event_name LIKE ? OR event_code LIKE ?)";
            $params[] = "%{$search}%";
            $params[] = "%{$search}%";
        }
        
        $events = $eventModel->paginate($page, ITEMS_PER_PAGE, $condition, $params, 'start_date DESC');
        
        $data = [
            'events' => $events['items'],
            'pagination' => $events,
            'status' => $status,
            'type' => $type,
            'search' => $search,
            'pageTitle' => 'Events - ' . APP_NAME
        ];
        
        $this->view('events/index', $data);
    }
    
    /**
     * View event details
     */
    public function view($id) {
        $this->requirePermission('events.view');
        
        $eventModel = $this->model('Event');
        $event = $eventModel->getWithAllocations($id);
        
        if (!$event) {
            $this->setFlash('error', 'Event not found');
            $this->redirect(BASE_URL . '/events');
        }
        
        $allocations = $eventModel->getFundAllocations($id);
        $expenses = $eventModel->getEventExpenses($id);
        
        $data = [
            'event' => $event,
            'allocations' => $allocations,
            'expenses' => $expenses,
            'pageTitle' => $event['event_name'] . ' - Event Details - ' . APP_NAME
        ];
        
        $this->view('events/view', $data);
    }
    
    /**
     * Create new event form
     */
    public function create() {
        $this->requirePermission('events.create');
        
        $fundModel = $this->model('Fund');
        $funds = $fundModel->getActiveFunds();
        
        $data = [
            'funds' => $funds,
            'pageTitle' => 'Create New Event - ' . APP_NAME
        ];
        
        $this->view('events/create', $data);
    }
    
    /**
     * Store new event
     */
    public function store() {
        $this->requirePermission('events.create');
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect(BASE_URL . '/events/create');
        }
        
        $eventModel = $this->model('Event');
        
        $data = [
            'event_code' => $eventModel->generateEventCode(),
            'event_name' => $this->input('event_name'),
            'event_type' => $this->input('event_type'),
            'description' => $this->input('description'),
            'start_date' => $this->input('start_date'),
            'end_date' => $this->input('end_date'),
            'venue' => $this->input('venue'),
            'budget' => $this->input('budget'),
            'expected_participants' => $this->input('expected_participants'),
            'status' => $this->input('status', 'planning'),
            'created_by' => $_SESSION['user_id']
        ];
        
        $errors = $this->validate($data, [
            'event_name' => 'required|max:150',
            'event_type' => 'required',
            'start_date' => 'required'
        ]);
        
        if (!empty($errors)) {
            $this->setFlash('error', implode('<br>', array_values($errors)));
            $this->redirect(BASE_URL . '/events/create');
        }
        
        try {
            $eventId = $eventModel->create($data);
            
            // Allocate funds if specified
            if ($this->input('allocate_funds')) {
                $fundIds = $this->input('fund_ids', []);
                $amounts = $this->input('fund_amounts', []);
                
                foreach ($fundIds as $index => $fundId) {
                    if (!empty($amounts[$index]) && $fundId) {
                        $eventModel->allocateFund($eventId, $fundId, $amounts[$index]);
                    }
                }
            }
            
            $this->logAudit('create', 'events', $eventId, null, $data, 'Event created');
            $this->setFlash('success', 'Event created successfully');
            $this->redirect(BASE_URL . '/events/view/' . $eventId);
        } catch (Exception $e) {
            $this->setFlash('error', $e->getMessage());
            $this->redirect(BASE_URL . '/events/create');
        }
    }
    
    /**
     * Edit event form
     */
    public function edit($id) {
        $this->requirePermission('events.edit');
        
        $eventModel = $this->model('Event');
        $fundModel = $this->model('Fund');
        
        $event = $eventModel->find($id);
        
        if (!$event) {
            $this->setFlash('error', 'Event not found');
            $this->redirect(BASE_URL . '/events');
        }
        
        $funds = $fundModel->getActiveFunds();
        $allocations = $eventModel->getFundAllocations($id);
        
        $data = [
            'event' => $event,
            'funds' => $funds,
            'allocations' => $allocations,
            'pageTitle' => 'Edit Event - ' . APP_NAME
        ];
        
        $this->view('events/edit', $data);
    }
    
    /**
     * Update event
     */
    public function update($id) {
        $this->requirePermission('events.edit');
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect(BASE_URL . '/events/edit/' . $id);
        }
        
        $eventModel = $this->model('Event');
        $oldEvent = $eventModel->find($id);
        
        if (!$oldEvent) {
            $this->setFlash('error', 'Event not found');
            $this->redirect(BASE_URL . '/events');
        }
        
        $data = [
            'event_name' => $this->input('event_name'),
            'event_type' => $this->input('event_type'),
            'description' => $this->input('description'),
            'start_date' => $this->input('start_date'),
            'end_date' => $this->input('end_date'),
            'venue' => $this->input('venue'),
            'budget' => $this->input('budget'),
            'expected_participants' => $this->input('expected_participants'),
            'status' => $this->input('status')
        ];
        
        try {
            $eventModel->update($id, $data);
            $this->logAudit('update', 'events', $id, $oldEvent, $data, 'Event updated');
            $this->setFlash('success', 'Event updated successfully');
            $this->redirect(BASE_URL . '/events/view/' . $id);
        } catch (Exception $e) {
            $this->setFlash('error', $e->getMessage());
            $this->redirect(BASE_URL . '/events/edit/' . $id);
        }
    }
    
    /**
     * Allocate fund to event
     */
    public function allocateFund($eventId) {
        $this->requirePermission('events.edit');
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect(BASE_URL . '/events/view/' . $eventId);
        }
        
        $eventModel = $this->model('Event');
        
        $fundId = $this->input('fund_id');
        $amount = $this->input('amount');
        $purpose = $this->input('purpose');
        
        try {
            $eventModel->allocateFund($eventId, $fundId, $amount, $purpose);
            $this->logAudit('create', 'event_fund_allocations', $eventId, null, ['event_id' => $eventId, 'fund_id' => $fundId, 'amount' => $amount], 'Fund allocated to event');
            $this->setFlash('success', 'Fund allocated successfully');
        } catch (Exception $e) {
            $this->setFlash('error', $e->getMessage());
        }
        
        $this->redirect(BASE_URL . '/events/view/' . $eventId);
    }
    
    /**
     * Delete event
     */
    public function delete($id) {
        $this->requirePermission('events.delete');
        
        $eventModel = $this->model('Event');
        $event = $eventModel->find($id);
        
        if (!$event) {
            $this->setFlash('error', 'Event not found');
            $this->redirect(BASE_URL . '/events');
        }
        
        try {
            $eventModel->delete($id);
            $this->logAudit('delete', 'events', $id, $event, null, 'Event deleted');
            $this->setFlash('success', 'Event deleted successfully');
        } catch (Exception $e) {
            $this->setFlash('error', $e->getMessage());
        }
        
        $this->redirect(BASE_URL . '/events');
    }
}
