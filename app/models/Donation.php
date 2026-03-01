<?php
/**
 * Donation Model for Sombhabona NGO Accounting System
 */

class Donation extends Model {
    protected $table = 'donations';
    protected $primaryKey = 'id';
    protected $fillable = [
        'donation_code', 'donor_id', 'fund_id', 'donation_date', 'donation_type',
        'amount', 'currency', 'exchange_rate', 'payment_method', 'payment_reference',
        'bank_name', 'branch_name', 'cheque_number', 'receipt_number', 'receipt_issued',
        'receipt_date', 'is_anonymous', 'designation', 'tax_deductible', 'notes', 'created_by'
    ];
    
    /**
     * Get donation with donor and fund details
     */
    public function getWithDetails($id) {
        $sql = "SELECT dn.*, 
                d.donor_name, d.donor_type, d.email, d.phone,
                f.fund_name, f.fund_type, f.fund_code
                FROM {$this->table} dn
                LEFT JOIN donors d ON dn.donor_id = d.id
                LEFT JOIN funds f ON dn.fund_id = f.id
                WHERE dn.id = ?";
        return $this->db->fetchOne($sql, [$id]);
    }
    
    /**
     * Get all donations with details
     */
    public function getAllWithDetails($orderBy = 'dn.donation_date DESC') {
        $sql = "SELECT dn.*, 
                d.donor_name, d.donor_type,
                f.fund_name
                FROM {$this->table} dn
                LEFT JOIN donors d ON dn.donor_id = d.id
                LEFT JOIN funds f ON dn.fund_id = f.id
                ORDER BY {$orderBy}";
        return $this->db->fetchAll($sql);
    }
    
    /**
     * Get donations by date range
     */
    public function getByDateRange($startDate, $endDate) {
        $sql = "SELECT dn.*, 
                d.donor_name, d.donor_type,
                f.fund_name
                FROM {$this->table} dn
                LEFT JOIN donors d ON dn.donor_id = d.id
                LEFT JOIN funds f ON dn.fund_id = f.id
                WHERE dn.donation_date BETWEEN ? AND ?
                ORDER BY dn.donation_date DESC";
        return $this->db->fetchAll($sql, [$startDate, $endDate]);
    }
    
    /**
     * Get donations by fund
     */
    public function getByFund($fundId) {
        return $this->getAllBy('fund_id', $fundId, 'donation_date DESC');
    }
    
    /**
     * Get donations by donor
     */
    public function getByDonor($donorId) {
        return $this->getAllBy('donor_id', $donorId, 'donation_date DESC');
    }
    
    /**
     * Get total donations by date range
     */
    public function getTotalByDateRange($startDate, $endDate, $fundId = null) {
        $sql = "SELECT COALESCE(SUM(amount), 0) as total FROM {$this->table} 
                WHERE donation_date BETWEEN ? AND ?";
        $params = [$startDate, $endDate];
        
        if ($fundId) {
            $sql .= " AND fund_id = ?";
            $params[] = $fundId;
        }
        
        $result = $this->db->fetchOne($sql, $params);
        return (float)$result['total'];
    }
    
    /**
     * Get donation summary by type
     */
    public function getSummaryByType($startDate = null, $endDate = null) {
        $sql = "SELECT donation_type, 
                COUNT(*) as count,
                SUM(amount) as total
                FROM {$this->table}";
        
        $params = [];
        if ($startDate && $endDate) {
            $sql .= " WHERE donation_date BETWEEN ? AND ?";
            $params = [$startDate, $endDate];
        }
        
        $sql .= " GROUP BY donation_type ORDER BY total DESC";
        return $this->db->fetchAll($sql, $params);
    }
    
    /**
     * Custom paginate with joins for donations list
     */
    public function paginateWithDetails($page = 1, $perPage = 20, $condition = null, $params = [], $orderBy = 'dn.donation_date DESC') {
        $offset = ($page - 1) * $perPage;
        
        $sql = "SELECT dn.*, 
                d.donor_name, d.donor_type,
                f.fund_name
                FROM {$this->table} dn
                LEFT JOIN donors d ON dn.donor_id = d.id
                LEFT JOIN funds f ON dn.fund_id = f.id";
        
        if ($condition) {
            $sql .= " WHERE {$condition}";
        }
        
        if ($orderBy) {
            $sql .= " ORDER BY {$orderBy}";
        }
        
        $sql .= " LIMIT {$offset}, {$perPage}";
        
        $items = $this->db->fetchAll($sql, $params);
        
        // Get total count
        $countSql = "SELECT COUNT(*) as total FROM {$this->table} dn
                    LEFT JOIN donors d ON dn.donor_id = d.id
                    LEFT JOIN funds f ON dn.fund_id = f.id";
        
        if ($condition) {
            $countSql .= " WHERE {$condition}";
        }
        
        $countResult = $this->db->fetchOne($countSql, $params);
        $total = $countResult['total'] ?? 0;
        
        return [
            'items' => $items,
            'total' => $total,
            'page' => $page,
            'perPage' => $perPage,
            'totalPages' => ceil($total / $perPage)
        ];
    }
    
    /**
     * Get monthly donation totals
     */
    public function getMonthlyTotals($year = null) {
        $year = $year ?: date('Y');
        
        $sql = "SELECT 
                MONTH(donation_date) as month,
                COUNT(*) as count,
                SUM(amount) as total
                FROM {$this->table}
                WHERE YEAR(donation_date) = ?
                GROUP BY MONTH(donation_date)
                ORDER BY month";
        return $this->db->fetchAll($sql, [$year]);
    }
    
    /**
     * Generate donation code
     */
    public function generateDonationCode() {
        $prefix = 'DON';
        $year = date('Y');
        $month = date('m');
        $sql = "SELECT MAX(CAST(SUBSTRING(donation_code, 10) AS UNSIGNED)) as max_num 
                FROM {$this->table} 
                WHERE donation_code LIKE ?";
        $result = $this->db->fetchOne($sql, ["{$prefix}-{$year}{$month}%"]);
        
        $nextNum = ($result['max_num'] ?? 0) + 1;
        return "{$prefix}-{$year}{$month}-" . str_pad($nextNum, 4, '0', STR_PAD_LEFT);
    }
    
    /**
     * Generate receipt number
     */
    public function generateReceiptNumber($donationId) {
        $prefix = 'RCP';
        $year = date('Y');
        $sql = "SELECT COUNT(*) as total FROM {$this->table} WHERE receipt_number LIKE ?";
        $result = $this->db->fetchOne($sql, ["{$prefix}-{$year}%"]);
        
        $nextNum = ($result['total'] ?? 0) + 1;
        return "{$prefix}-{$year}-" . str_pad($nextNum, 6, '0', STR_PAD_LEFT);
    }
    
    /**
     * Issue receipt
     */
    public function issueReceipt($donationId) {
        $receiptNumber = $this->generateReceiptNumber($donationId);
        return $this->update($donationId, [
            'receipt_number' => $receiptNumber,
            'receipt_issued' => 1,
            'receipt_date' => date(DATE_FORMAT)
        ]);
    }
    
    /**
     * Get unissued receipts
     */
    public function getUnissuedReceipts() {
        $sql = "SELECT dn.*, d.donor_name, d.email, f.fund_name
                FROM {$this->table} dn
                LEFT JOIN donors d ON dn.donor_id = d.id
                LEFT JOIN funds f ON dn.fund_id = f.id
                WHERE dn.receipt_issued = 0
                ORDER BY dn.donation_date DESC";
        return $this->db->fetchAll($sql);
    }
}
