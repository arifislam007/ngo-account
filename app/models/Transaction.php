<?php
/**
 * Transaction Model for Sombhabona NGO Accounting System
 * Handles unified journal entries
 */

class Transaction extends Model {
    protected $table = 'transactions';
    protected $primaryKey = 'id';
    protected $fillable = [
        'transaction_code', 'transaction_date', 'transaction_type', 'fund_id',
        'donor_id', 'expense_id', 'debit_account', 'credit_account',
        'amount', 'currency', 'description', 'reference_type', 'reference_id', 'created_by'
    ];
    
    /**
     * Get transaction with details
     */
    public function getWithDetails($id) {
        $sql = "SELECT t.*,
                f.fund_name,
                d.donor_name,
                e.expense_code,
                u.full_name as created_by_name
                FROM {$this->table} t
                LEFT JOIN funds f ON t.fund_id = f.id
                LEFT JOIN donors d ON t.donor_id = d.id
                LEFT JOIN expenses e ON t.expense_id = e.id
                LEFT JOIN users u ON t.created_by = u.id
                WHERE t.id = ?";
        return $this->db->fetchOne($sql, [$id]);
    }
    
    /**
     * Get transactions by date range
     */
    public function getByDateRange($startDate, $endDate, $type = null) {
        $sql = "SELECT t.*,
                f.fund_name,
                d.donor_name
                FROM {$this->table} t
                LEFT JOIN funds f ON t.fund_id = f.id
                LEFT JOIN donors d ON t.donor_id = d.id
                WHERE t.transaction_date BETWEEN ? AND ?";
        $params = [$startDate, $endDate];
        
        if ($type) {
            $sql .= " AND t.transaction_type = ?";
            $params[] = $type;
        }
        
        $sql .= " ORDER BY t.transaction_date DESC";
        return $this->db->fetchAll($sql, $params);
    }
    
    /**
     * Get transactions by fund
     */
    public function getByFund($fundId) {
        return $this->getAllBy('fund_id', $fundId, 'transaction_date DESC');
    }
    
    /**
     * Generate transaction code
     */
    public function generateTransactionCode() {
        $prefix = 'TRX';
        $year = date('Y');
        $month = date('m');
        $sql = "SELECT MAX(CAST(SUBSTRING(transaction_code, 9) AS UNSIGNED)) as max_num 
                FROM {$this->table} 
                WHERE transaction_code LIKE ?";
        $result = $this->db->fetchOne($sql, ["{$prefix}-{$year}{$month}%"]);
        
        $nextNum = ($result['max_num'] ?? 0) + 1;
        return "{$prefix}-{$year}{$month}-" . str_pad($nextNum, 4, '0', STR_PAD_LEFT);
    }
    
    /**
     * Create donation transaction
     */
    public function createDonationTransaction($donation) {
        $data = [
            'transaction_code' => $this->generateTransactionCode(),
            'transaction_date' => $donation['donation_date'],
            'transaction_type' => 'donation',
            'fund_id' => $donation['fund_id'],
            'donor_id' => $donation['donor_id'],
            'expense_id' => null,
            'debit_account' => '1001', // Cash in Hand
            'credit_account' => '4001', // Donation Income
            'amount' => $donation['amount'],
            'currency' => $donation['currency'] ?? 'BDT',
            'description' => 'Donation received from donor',
            'reference_type' => 'donation',
            'reference_id' => $donation['id'],
            'created_by' => $donation['created_by']
        ];
        
        return $this->create($data);
    }
    
    /**
     * Create expense transaction
     */
    public function createExpenseTransaction($expense) {
        $data = [
            'transaction_code' => $this->generateTransactionCode(),
            'transaction_date' => $expense['expense_date'],
            'transaction_type' => 'expense',
            'fund_id' => $expense['fund_id'],
            'donor_id' => null,
            'expense_id' => $expense['id'],
            'debit_account' => '5001', // Salary Expenses (or other based on category)
            'credit_account' => '1001', // Cash in Hand
            'amount' => $expense['amount'],
            'currency' => $expense['currency'] ?? 'BDT',
            'description' => $expense['description'],
            'reference_type' => 'expense',
            'reference_id' => $expense['id'],
            'created_by' => $expense['created_by']
        ];
        
        return $this->create($data);
    }
    
    /**
     * Get summary by type
     */
    public function getSummaryByType($startDate = null, $endDate = null) {
        $sql = "SELECT transaction_type,
                COUNT(*) as count,
                SUM(amount) as total
                FROM {$this->table}";
        
        $params = [];
        if ($startDate && $endDate) {
            $sql .= " WHERE transaction_date BETWEEN ? AND ?";
            $params = [$startDate, $endDate];
        }
        
        $sql .= " GROUP BY transaction_type ORDER BY total DESC";
        return $this->db->fetchAll($sql, $params);
    }
}
