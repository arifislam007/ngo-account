<?php
/**
 * Event Model for Sombhabona NGO Accounting System
 */

class Event extends Model {
    protected $table = 'events';
    protected $primaryKey = 'id';
    protected $fillable = [
        'event_code', 'event_name', 'event_type', 'description', 'start_date',
        'end_date', 'venue', 'budget', 'actual_expense', 'funds_allocated',
        'expected_participants', 'actual_participants', 'status', 'created_by'
    ];
    
    /**
     * Get event with fund allocations
     */
    public function getWithAllocations($id) {
        $sql = "SELECT e.*,
                (SELECT COALESCE(SUM(allocated_amount), 0) 
                 FROM event_fund_allocations WHERE event_id = e.id) AS total_allocated,
                (SELECT COALESCE(SUM(e2.amount), 0)
                 FROM expenses e2 WHERE e2.event_id = e.id AND e2.approval_status = 'approved') AS total_expenses
                FROM {$this->table} e
                WHERE e.id = ?";
        return $this->db->fetchOne($sql, [$id]);
    }
    
    /**
     * Get all events with summaries
     */
    public function getAllWithSummaries() {
        $sql = "SELECT e.*,
                (SELECT COALESCE(SUM(allocated_amount), 0) 
                 FROM event_fund_allocations WHERE event_id = e.id) AS total_allocated,
                (SELECT COUNT(*) FROM event_fund_allocations WHERE event_id = e.id) AS fund_count
                FROM {$this->table} e
                ORDER BY e.start_date DESC";
        return $this->db->fetchAll($sql);
    }
    
    /**
     * Get events by status
     */
    public function getByStatus($status) {
        return $this->getAllBy('status', $status, 'start_date DESC');
    }
    
    /**
     * Get upcoming events
     */
    public function getUpcoming($limit = 5) {
        $sql = "SELECT * FROM {$this->table} 
                WHERE status IN ('planning', 'upcoming') AND start_date >= CURDATE()
                ORDER BY start_date ASC
                LIMIT ?";
        return $this->db->fetchAll($sql, [$limit]);
    }
    
    /**
     * Get recent events
     */
    public function getRecent($limit = 5) {
        $sql = "SELECT * FROM {$this->table} 
                WHERE status = 'completed'
                ORDER BY end_date DESC
                LIMIT ?";
        return $this->db->fetchAll($sql, [$limit]);
    }
    
    /**
     * Get event fund allocations
     */
    public function getFundAllocations($eventId) {
        $sql = "SELECT efa.*, f.fund_name, f.fund_type
                FROM event_fund_allocations efa
                LEFT JOIN funds f ON efa.fund_id = f.id
                WHERE efa.event_id = ?
                ORDER BY efa.allocated_date DESC";
        return $this->db->fetchAll($sql, [$eventId]);
    }
    
    /**
     * Allocate fund to event
     */
    public function allocateFund($eventId, $fundId, $amount, $purpose = '') {
        // Check if allocation already exists
        $sql = "SELECT * FROM event_fund_allocations 
                WHERE event_id = ? AND fund_id = ?";
        $existing = $this->db->fetchOne($sql, [$eventId, $fundId]);
        
        if ($existing) {
            $sql = "UPDATE event_fund_allocations 
                    SET allocated_amount = allocated_amount + ?, purpose = ?, updated_at = NOW()
                    WHERE event_id = ? AND fund_id = ?";
            return $this->db->query($sql, [$amount, $purpose, $eventId, $fundId]);
        } else {
            $sql = "INSERT INTO event_fund_allocations (event_id, fund_id, allocated_amount, allocated_date, purpose, created_by)
                    VALUES (?, ?, ?, NOW(), ?, ?)";
            return $this->db->query($sql, [$eventId, $fundId, $amount, $purpose, $_SESSION['user_id'] ?? null]);
        }
    }
    
    /**
     * Get event expenses
     */
    public function getEventExpenses($eventId) {
        $sql = "SELECT e.*, ec.category_name
                FROM expenses e
                LEFT JOIN expense_categories ec ON e.category_id = ec.id
                WHERE e.event_id = ?
                ORDER BY e.expense_date DESC";
        return $this->db->fetchAll($sql, [$eventId]);
    }
    
    /**
     * Generate event code
     */
    public function generateEventCode() {
        $prefix = 'EVT';
        $year = date('Y');
        $sql = "SELECT MAX(CAST(SUBSTRING(event_code, 7) AS UNSIGNED)) as max_num 
                FROM {$this->table} 
                WHERE event_code LIKE ?";
        $result = $this->db->fetchOne($sql, ["{$prefix}-{$year}%"]);
        
        $nextNum = ($result['max_num'] ?? 0) + 1;
        return "{$prefix}-{$year}-" . str_pad($nextNum, 4, '0', STR_PAD_LEFT);
    }
    
    /**
     * Update event expenses
     */
    public function updateEventExpenses($eventId) {
        $sql = "UPDATE {$this->table} e
                SET e.actual_expense = (
                    SELECT COALESCE(SUM(amount), 0) 
                    FROM expenses e2 
                    WHERE e2.event_id = ? AND e2.approval_status = 'approved'
                )
                WHERE e.id = ?";
        return $this->db->query($sql, [$eventId, $eventId]);
    }
    
    /**
     * Search events
     */
    public function search($keyword) {
        $sql = "SELECT * FROM {$this->table} 
                WHERE event_name LIKE ? OR event_code LIKE ? OR description LIKE ?
                ORDER BY start_date DESC
                LIMIT 20";
        $keyword = "%{$keyword}%";
        return $this->db->fetchAll($sql, [$keyword, $keyword, $keyword]);
    }
}
