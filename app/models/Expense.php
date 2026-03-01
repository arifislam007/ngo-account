<?php
/**
 * Expense Model for Sombhabona NGO Accounting System
 */

class Expense extends Model {
    protected $table = 'expenses';
    protected $primaryKey = 'id';
    protected $fillable = [
        'expense_code', 'expense_date', 'fund_id', 'event_id', 'category_id', 'vendor_name',
        'vendor_phone', 'vendor_address', 'description', 'amount', 'currency',
        'payment_method', 'payment_reference', 'bank_name', 'cheque_number',
        'voucher_number', 'voucher_attached', 'voucher_path', 'approval_status',
        'approved_by', 'approved_date', 'expense_type', 'receipt_number', 'notes', 'created_by'
    ];
    
    /**
     * Get expense with details
     */
    public function getWithDetails($id) {
        $sql = "SELECT e.*, 
                f.fund_name, f.fund_type,
                ec.category_name, ec.category_type,
                u.full_name AS approved_by_name
                FROM {$this->table} e
                LEFT JOIN funds f ON e.fund_id = f.id
                LEFT JOIN expense_categories ec ON e.category_id = ec.id
                LEFT JOIN users u ON e.approved_by = u.id
                WHERE e.id = ?";
        return $this->db->fetchOne($sql, [$id]);
    }
    
    /**
     * Get all expenses with details
     */
    public function getAllWithDetails($orderBy = 'e.expense_date DESC') {
        $sql = "SELECT e.*, 
                f.fund_name,
                ec.category_name
                FROM {$this->table} e
                LEFT JOIN funds f ON e.fund_id = f.id
                LEFT JOIN expense_categories ec ON e.category_id = ec.id
                ORDER BY {$orderBy}";
        return $this->db->fetchAll($sql);
    }
    
    /**
     * Get expenses by date range
     */
    public function getByDateRange($startDate, $endDate, $approvalStatus = null) {
        $sql = "SELECT e.*, 
                f.fund_name,
                ec.category_name
                FROM {$this->table} e
                LEFT JOIN funds f ON e.fund_id = f.id
                LEFT JOIN expense_categories ec ON e.category_id = ec.id
                WHERE e.expense_date BETWEEN ? AND ?";
        $params = [$startDate, $endDate];
        
        if ($approvalStatus) {
            $sql .= " AND e.approval_status = ?";
            $params[] = $approvalStatus;
        }
        
        $sql .= " ORDER BY e.expense_date DESC";
        return $this->db->fetchAll($sql, $params);
    }
    
    /**
     * Get pending approvals
     */
    public function getPendingApprovals() {
        $sql = "SELECT e.*, 
                f.fund_name,
                ec.category_name,
                u.full_name AS created_by_name
                FROM {$this->table} e
                LEFT JOIN funds f ON e.fund_id = f.id
                LEFT JOIN expense_categories ec ON e.category_id = ec.id
                LEFT JOIN users u ON e.created_by = u.id
                WHERE e.approval_status = 'pending'
                ORDER BY e.expense_date DESC";
        return $this->db->fetchAll($sql);
    }
    
    /**
     * Approve expense
     */
    public function approve($expenseId, $approvedBy) {
        return $this->update($expenseId, [
            'approval_status' => 'approved',
            'approved_by' => $approvedBy,
            'approved_date' => date(DATE_FORMAT)
        ]);
    }
    
    /**
     * Reject expense
     */
    public function reject($expenseId, $reason = '') {
        return $this->update($expenseId, [
            'approval_status' => 'rejected',
            'notes' => $reason
        ]);
    }
    
    /**
     * Get total expenses by date range
     */
    public function getTotalByDateRange($startDate, $endDate, $fundId = null) {
        $sql = "SELECT COALESCE(SUM(amount), 0) as total 
                FROM {$this->table} 
                WHERE expense_date BETWEEN ? AND ? 
                AND approval_status = 'approved'";
        $params = [$startDate, $endDate];
        
        if ($fundId) {
            $sql .= " AND fund_id = ?";
            $params[] = $fundId;
        }
        
        $result = $this->db->fetchOne($sql, $params);
        return (float)$result['total'];
    }
    
    /**
     * Get expense summary by category
     */
    public function getSummaryByCategory($startDate = null, $endDate = null) {
        $sql = "SELECT ec.category_name, ec.category_type,
                COUNT(e.id) as count,
                SUM(e.amount) as total
                FROM {$this->table} e
                LEFT JOIN expense_categories ec ON e.category_id = ec.id
                WHERE e.approval_status = 'approved'";
        
        $params = [];
        if ($startDate && $endDate) {
            $sql .= " AND e.expense_date BETWEEN ? AND ?";
            $params = [$startDate, $endDate];
        }
        
        $sql .= " GROUP BY ec.category_name, ec.category_type ORDER BY total DESC";
        return $this->db->fetchAll($sql, $params);
    }
    
    /**
     * Get monthly expense totals
     */
    public function getMonthlyTotals($year = null) {
        $year = $year ?: date('Y');
        
        $sql = "SELECT 
                MONTH(expense_date) as month,
                COUNT(*) as count,
                SUM(amount) as total
                FROM {$this->table}
                WHERE YEAR(expense_date) = ? AND approval_status = 'approved'
                GROUP BY MONTH(expense_date)
                ORDER BY month";
        return $this->db->fetchAll($sql, [$year]);
    }
    
    /**
     * Generate expense code
     */
    public function generateExpenseCode() {
        $prefix = 'EXP';
        $year = date('Y');
        $sql = "SELECT MAX(CAST(SUBSTRING(expense_code, 7) AS UNSIGNED)) as max_num 
                FROM {$this->table} 
                WHERE expense_code LIKE ?";
        $result = $this->db->fetchOne($sql, ["{$prefix}-{$year}%"]);
        
        $nextNum = ($result['max_num'] ?? 0) + 1;
        return "{$prefix}-{$year}-" . str_pad($nextNum, 4, '0', STR_PAD_LEFT);
    }
    
    /**
     * Generate voucher number
     */
    public function generateVoucherNumber($expenseId) {
        $prefix = 'VCH';
        $year = date('Y');
        $sql = "SELECT COUNT(*) as total FROM {$this->table} WHERE voucher_number LIKE ?";
        $result = $this->db->fetchOne($sql, ["{$prefix}-{$year}%"]);
        
        $nextNum = ($result['total'] ?? 0) + 1;
        return "{$prefix}-{$year}-" . str_pad($nextNum, 6, '0', STR_PAD_LEFT);
    }
    
    /**
     * Custom paginate with joins for expenses list
     */
    public function paginateWithDetails($page = 1, $perPage = 20, $condition = null, $params = [], $orderBy = 'e.expense_date DESC') {
        $offset = ($page - 1) * $perPage;
        
        $sql = "SELECT e.*, 
                f.fund_name,
                ec.category_name
                FROM {$this->table} e
                LEFT JOIN funds f ON e.fund_id = f.id
                LEFT JOIN expense_categories ec ON e.category_id = ec.id";
        
        if ($condition) {
            $sql .= " WHERE {$condition}";
        }
        
        if ($orderBy) {
            $sql .= " ORDER BY {$orderBy}";
        }
        
        $sql .= " LIMIT {$offset}, {$perPage}";
        
        $items = $this->db->fetchAll($sql, $params);
        
        // Get total count
        $countSql = "SELECT COUNT(*) as total FROM {$this->table} e
                    LEFT JOIN funds f ON e.fund_id = f.id
                    LEFT JOIN expense_categories ec ON e.category_id = ec.id";
        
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
