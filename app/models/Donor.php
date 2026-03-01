<?php
/**
 * Donor Model for Sombhabona NGO Accounting System
 */

class Donor extends Model {
    protected $table = 'donors';
    protected $primaryKey = 'id';
    protected $fillable = [
        'donor_code', 'donor_type', 'donor_name', 'email', 'phone',
        'address', 'country', 'nid_passport', 'tax_exempt', 'preferred_contact',
        'notes', 'created_by'
    ];
    
    /**
     * Get donor with donation summary
     */
    public function getWithSummary($id) {
        $sql = "SELECT d.*,
                COALESCE(SUM(dn.amount), 0) AS total_donations,
                COUNT(dn.id) AS donation_count,
                MAX(dn.donation_date) AS last_donation_date,
                AVG(dn.amount) AS avg_donation
                FROM {$this->table} d
                LEFT JOIN donations dn ON d.id = dn.donor_id
                WHERE d.id = ?
                GROUP BY d.id";
        return $this->db->fetchOne($sql, [$id]);
    }
    
    /**
     * Get all donors with summaries
     */
    public function getAllWithSummaries() {
        $sql = "SELECT d.*,
                COALESCE(SUM(dn.amount), 0) AS total_donations,
                COUNT(dn.id) AS donation_count,
                MAX(dn.donation_date) AS last_donation_date
                FROM {$this->table} d
                LEFT JOIN donations dn ON d.id = dn.donor_id
                GROUP BY d.id
                ORDER BY total_donations DESC";
        return $this->db->fetchAll($sql);
    }
    
    /**
     * Get donors by type
     */
    public function getByType($type) {
        return $this->getAllBy('donor_type', $type, 'donor_name');
    }
    
    /**
     * Search donors
     */
    public function search($keyword) {
        $sql = "SELECT * FROM {$this->table} 
                WHERE donor_name LIKE ? OR donor_code LIKE ? OR email LIKE ? OR phone LIKE ?
                ORDER BY donor_name
                LIMIT 20";
        $keyword = "%{$keyword}%";
        return $this->db->fetchAll($sql, [$keyword, $keyword, $keyword, $keyword]);
    }
    
    /**
     * Get top donors
     */
    public function getTopDonors($limit = 10) {
        $sql = "SELECT d.*,
                COALESCE(SUM(dn.amount), 0) AS total_donations,
                COUNT(dn.id) AS donation_count
                FROM {$this->table} d
                LEFT JOIN donations dn ON d.id = dn.donor_id
                GROUP BY d.id
                ORDER BY total_donations DESC
                LIMIT ?";
        return $this->db->fetchAll($sql, [$limit]);
    }
    
    /**
     * Generate donor code
     */
    public function generateDonorCode() {
        $prefix = 'DON';
        $year = date('Y');
        $sql = "SELECT MAX(CAST(SUBSTRING(donor_code, 7) AS UNSIGNED)) as max_num 
                FROM {$this->table} 
                WHERE donor_code LIKE ?";
        $result = $this->db->fetchOne($sql, ["{$prefix}-{$year}%"]);
        
        $nextNum = ($result['max_num'] ?? 0) + 1;
        return "{$prefix}-{$year}-" . str_pad($nextNum, 4, '0', STR_PAD_LEFT);
    }
    
    /**
     * Get donor donation history
     */
    public function getDonationHistory($donorId) {
        $sql = "SELECT dn.*, f.fund_name 
                FROM donations dn
                LEFT JOIN funds f ON dn.fund_id = f.id
                WHERE dn.donor_id = ?
                ORDER BY dn.donation_date DESC";
        return $this->db->fetchAll($sql, [$donorId]);
    }
    
    /**
     * Custom paginate with donation summaries
     */
    public function paginateWithSummaries($page = 1, $perPage = 20, $condition = null, $params = [], $orderBy = 'total_donations DESC') {
        $offset = ($page - 1) * $perPage;
        
        $sql = "SELECT d.*,
                COALESCE(SUM(dn.amount), 0) AS total_donations,
                COUNT(dn.id) AS donation_count,
                MAX(dn.donation_date) AS last_donation_date
                FROM {$this->table} d
                LEFT JOIN donations dn ON d.id = dn.donor_id";
        
        if ($condition) {
            $sql .= " WHERE {$condition}";
        }
        
        $sql .= " GROUP BY d.id";
        
        if ($orderBy) {
            $sql .= " ORDER BY {$orderBy}";
        }
        
        $sql .= " LIMIT {$offset}, {$perPage}";
        
        $items = $this->db->fetchAll($sql, $params);
        
        // Get total count
        $countSql = "SELECT COUNT(DISTINCT d.id) as total FROM {$this->table} d
                    LEFT JOIN donations dn ON d.id = dn.donor_id";
        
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
}
