<?php
/**
 * Account Model for Sombhabona NGO Accounting System
 */

class Account extends Model {
    protected $table = 'accounts';
    protected $primaryKey = 'id';
    protected $fillable = [
        'account_code', 'account_name', 'account_type', 'account_subtype',
        'opening_balance', 'current_balance', 'is_active', 'notes'
    ];
    
    /**
     * Get all active accounts
     */
    public function getActiveAccounts() {
        return $this->db->fetchAll("SELECT * FROM {$this->table} WHERE is_active = 1 ORDER BY account_code");
    }
    
    /**
     * Get accounts by type
     */
    public function getByType($type) {
        return $this->db->fetchAll("SELECT * FROM {$this->table} WHERE account_type = ? AND is_active = 1 ORDER BY account_code", [$type]);
    }
    
    /**
     * Get accounts by subtype
     */
    public function getBySubtype($subtype) {
        return $this->db->fetchAll("SELECT * FROM {$this->table} WHERE account_subtype = ? AND is_active = 1 ORDER BY account_name", [$subtype]);
    }
    
    /**
     * Get account with balance
     */
    public function getWithBalance($id) {
        $sql = "SELECT a.*,
                COALESCE((SELECT SUM(debit_amount) FROM general_ledger WHERE account_code = a.account_code), 0) AS total_debit,
                COALESCE((SELECT SUM(credit_amount) FROM general_ledger WHERE account_code = a.account_code), 0) AS total_credit
                FROM {$this->table} a
                WHERE a.id = ?";
        return $this->db->fetchOne($sql, [$id]);
    }
    
    /**
     * Update account balance
     */
    public function updateBalance($accountCode) {
        $sql = "UPDATE {$this->table}
                SET current_balance = opening_balance +
                    COALESCE((SELECT SUM(debit_amount) FROM general_ledger WHERE account_code = ?), 0) -
                    COALESCE((SELECT SUM(credit_amount) FROM general_ledger WHERE account_code = ?), 0)
                WHERE account_code = ?";
        return $this->db->query($sql, [$accountCode, $accountCode, $accountCode]);
    }
}
