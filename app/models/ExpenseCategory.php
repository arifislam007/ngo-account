<?php
/**
 * Expense Category Model for Sombhabona NGO Accounting System
 */

class ExpenseCategory extends Model {
    protected $table = 'expense_categories';
    protected $primaryKey = 'id';
    protected $fillable = [
        'category_code', 'category_name', 'category_type', 'description', 'parent_id', 'is_active'
    ];
    
    /**
     * Get all active categories
     */
    public function getActiveCategories() {
        return $this->db->fetchAll("SELECT * FROM {$this->table} WHERE is_active = 1 ORDER BY category_name");
    }
    
    /**
     * Get categories by type
     */
    public function getByType($type) {
        return $this->db->fetchAll("SELECT * FROM {$this->table} WHERE category_type = ? AND is_active = 1 ORDER BY category_name", [$type]);
    }
    
    /**
     * Generate category code
     */
    public function generateCategoryCode() {
        $prefix = 'EXP';
        $sql = "SELECT MAX(CAST(SUBSTRING(category_code, 4) AS UNSIGNED)) as max_num FROM {$this->table} WHERE category_code LIKE ?";
        $result = $this->db->fetchOne($sql, ["{$prefix}%"]);
        
        $nextNum = ($result['max_num'] ?? 0) + 1;
        return $prefix . str_pad($nextNum, 3, '0', STR_PAD_LEFT);
    }
    
    /**
     * Get category with expense summary
     */
    public function getWithSummary($id) {
        $sql = "SELECT ec.*,
                COALESCE(SUM(e.amount), 0) AS total_expenses,
                COUNT(e.id) AS expense_count
                FROM {$this->table} ec
                LEFT JOIN expenses e ON ec.id = e.category_id
                WHERE ec.id = ?
                GROUP BY ec.id";
        return $this->db->fetchOne($sql, [$id]);
    }
}
