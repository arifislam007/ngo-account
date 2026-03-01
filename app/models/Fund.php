<?php
/**
 * Fund Model for Sombhabona NGO Accounting System
 */

class Fund extends Model {
    protected $table = 'funds';
    protected $primaryKey = 'id';
    protected $fillable = [
        'fund_code', 'fund_name', 'fund_type', 'fund_category', 'description',
        'target_amount', 'start_date', 'end_date', 'status', 'created_by'
    ];
    
    /**
     * Get all active funds
     */
    public function getActiveFunds() {
        return $this->db->fetchAll("SELECT * FROM {$this->table} WHERE status = 'active' ORDER BY fund_name");
    }
    
    /**
     * Get funds by type
     */
    public function getByType($type) {
        return $this->db->fetchAll("SELECT * FROM {$this->table} WHERE fund_type = ? AND status = 'active' ORDER BY fund_name", [$type]);
    }
    
    /**
     * Get funds by category
     */
    public function getByCategory($category) {
        return $this->db->fetchAll("SELECT * FROM {$this->table} WHERE fund_category = ? AND status = 'active' ORDER BY fund_name", [$category]);
    }
    
    /**
     * Get fund with balance
     */
    public function getWithBalance($id) {
        $sql = "SELECT f.*, 
                COALESCE(SUM(d.amount), 0) AS total_donations,
                COALESCE(SUM(e.amount), 0) AS total_expenses
                FROM {$this->table} f
                LEFT JOIN donations d ON f.id = d.fund_id
                LEFT JOIN expenses e ON f.id = e.fund_id
                WHERE f.id = ?
                GROUP BY f.id";
        return $this->db->fetchOne($sql, [$id]);
    }
    
    /**
     * Get all funds with balances
     */
    public function getAllWithBalances() {
        $sql = "SELECT f.*,
                COALESCE((SELECT SUM(amount) FROM donations WHERE fund_id = f.id), 0) AS total_donations,
                COALESCE((SELECT SUM(amount) FROM expenses WHERE fund_id = f.id AND approval_status = 'approved'), 0) AS total_expenses,
                (SELECT COUNT(*) FROM donations WHERE fund_id = f.id) AS donation_count,
                (SELECT COUNT(*) FROM expenses WHERE fund_id = f.id AND approval_status = 'approved') AS expense_count
                FROM {$this->table} f
                GROUP BY f.id
                ORDER BY f.fund_name";
        return $this->db->fetchAll($sql);
    }
    
    /**
     * Update fund balance
     */
    public function updateBalance($fundId) {
        // Get donations for this fund
        $sql = "SELECT COALESCE(SUM(amount), 0) as total FROM donations WHERE fund_id = ?";
        $donationResult = $this->db->fetchOne($sql, [$fundId]);
        $totalDonations = (float)$donationResult['total'];
        
        // Get approved expenses for this fund
        $sql = "SELECT COALESCE(SUM(amount), 0) as total FROM expenses WHERE fund_id = ? AND approval_status = 'approved'";
        $expenseResult = $this->db->fetchOne($sql, [$fundId]);
        $totalExpenses = (float)$expenseResult['total'];
        
        $balance = $totalDonations - $totalExpenses;
        
        return $this->update($fundId, ['current_balance' => $balance]);
    }
    
    /**
     * Get fund summary
     */
    public function getSummary() {
        $sql = "SELECT 
                fund_type,
                COUNT(*) AS fund_count,
                SUM(target_amount) AS total_target,
                SUM(current_balance) AS total_balance
                FROM {$this->table}
                WHERE status = 'active'
                GROUP BY fund_type";
        return $this->db->fetchAll($sql);
    }
    
    /**
     * Get fund transactions
     */
    public function getTransactions($fundId, $startDate = null, $endDate = null) {
        $sql = "SELECT 
                'donation' AS type,
                d.donation_date AS date,
                d.amount,
                d.description,
                dn.donor_name,
                d.receipt_number
                FROM donations d
                LEFT JOIN donors dn ON d.donor_id = dn.id
                WHERE d.fund_id = ?";
        
        $params = [$fundId];
        
        if ($startDate && $endDate) {
            $sql .= " AND d.donation_date BETWEEN ? AND ?";
            $params[] = $startDate;
            $params[] = $endDate;
        }
        
        $sql .= " UNION ALL
                SELECT 
                'expense' AS type,
                e.expense_date AS date,
                e.amount,
                e.description,
                NULL AS donor_name,
                e.voucher_number
                FROM expenses e
                WHERE e.fund_id = ?
                AND e.approval_status = 'approved'";
        
        $params[] = $fundId;
        
        if ($startDate && $endDate) {
            $sql .= " AND e.expense_date BETWEEN ? AND ?";
            $params[] = $startDate;
            $params[] = $endDate;
        }
        
        $sql .= " ORDER BY date DESC";
        
        return $this->db->fetchAll($sql, $params);
    }
    
    /**
     * Generate fund code
     */
    public function generateFundCode() {
        $prefix = 'FND';
        $year = date('Y');
        $sql = "SELECT MAX(CAST(SUBSTRING(fund_code, 7) AS UNSIGNED)) as max_num 
                FROM {$this->table} 
                WHERE fund_code LIKE ?";
        $result = $this->db->fetchOne($sql, ["{$prefix}-{$year}%"]);
        
        $nextNum = ($result['max_num'] ?? 0) + 1;
        return "{$prefix}-{$year}-" . str_pad($nextNum, 4, '0', STR_PAD_LEFT);
    }
    
    /**
     * Search funds
     */
    public function search($keyword) {
        $sql = "SELECT * FROM {$this->table} 
                WHERE fund_name LIKE ? OR fund_code LIKE ? OR description LIKE ?
                ORDER BY fund_name
                LIMIT 20";
        $keyword = "%{$keyword}%";
        return $this->db->fetchAll($sql, [$keyword, $keyword, $keyword]);
    }
}
