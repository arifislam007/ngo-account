<?php
/**
 * Base Model Class for Sombhabona NGO Accounting System
 */

require_once CONFIG_PATH . '/database.php';

class Model {
    protected $db;
    protected $table;
    protected $primaryKey = 'id';
    protected $fillable = [];
    protected $hidden = [];
    
    public function __construct() {
        $this->db = Database::getInstance();
    }
    
    /**
     * Get all records from table
     */
    public function all($orderBy = null, $limit = null) {
        $sql = "SELECT * FROM {$this->table}";
        
        if ($orderBy) {
            $sql .= " ORDER BY {$orderBy}";
        }
        
        if ($limit) {
            $sql .= " LIMIT {$limit}";
        }
        
        return $this->db->fetchAll($sql);
    }
    
    /**
     * Find record by primary key
     */
    public function find($id) {
        $sql = "SELECT * FROM {$this->table} WHERE {$this->primaryKey} = ?";
        return $this->db->fetchOne($sql, [$id]);
    }
    
    /**
     * Find record by condition
     */
    public function findBy($field, $value) {
        $sql = "SELECT * FROM {$this->table} WHERE {$field} = ?";
        return $this->db->fetchOne($sql, [$value]);
    }
    
    /**
     * Get all records by condition
     */
    public function getAllBy($field, $value, $orderBy = null) {
        $sql = "SELECT * FROM {$this->table} WHERE {$field} = ?";
        
        if ($orderBy) {
            $sql .= " ORDER BY {$orderBy}";
        }
        
        return $this->db->fetchAll($sql, [$value]);
    }
    
    /**
     * Create new record
     */
    public function create($data) {
        $fields = [];
        $placeholders = [];
        $values = [];
        
        foreach ($data as $key => $value) {
            if (in_array($key, $this->fillable)) {
                $fields[] = $key;
                $placeholders[] = '?';
                $values[] = $value;
            }
        }
        
        $sql = "INSERT INTO {$this->table} (" . implode(', ', $fields) . ") VALUES (" . implode(', ', $placeholders) . ")";
        $this->db->query($sql, $values);
        
        return $this->db->lastInsertId();
    }
    
    /**
     * Update record
     */
    public function update($id, $data) {
        $updates = [];
        $values = [];
        
        foreach ($data as $key => $value) {
            if (in_array($key, $this->fillable)) {
                $updates[] = "{$key} = ?";
                $values[] = $value;
            }
        }
        
        $values[] = $id;
        $sql = "UPDATE {$this->table} SET " . implode(', ', $updates) . " WHERE {$this->primaryKey} = ?";
        return $this->db->query($sql, $values);
    }
    
    /**
     * Delete record
     */
    public function delete($id) {
        $sql = "DELETE FROM {$this->table} WHERE {$this->primaryKey} = ?";
        return $this->db->query($sql, [$id]);
    }
    
    /**
     * Soft delete record (if applicable)
     */
    public function softDelete($id) {
        return $this->update($id, ['is_active' => 0]);
    }
    
    /**
     * Count records
     */
    public function count($condition = null, $params = []) {
        $sql = "SELECT COUNT(*) as total FROM {$this->table}";
        
        if ($condition) {
            $sql .= " WHERE {$condition}";
        }
        
        $result = $this->db->fetchOne($sql, $params);
        return $result ? (int)$result['total'] : 0;
    }
    
    /**
     * Sum a column
     */
    public function sum($column, $condition = null, $params = []) {
        $sql = "SELECT SUM({$column}) as total FROM {$this->table}";
        
        if ($condition) {
            $sql .= " WHERE {$condition}";
        }
        
        $result = $this->db->fetchOne($sql, $params);
        return $result ? (float)$result['total'] : 0;
    }
    
    /**
     * Paginate results
     */
    public function paginate($page = 1, $perPage = ITEMS_PER_PAGE, $condition = null, $params = [], $orderBy = null) {
        $offset = ($page - 1) * $perPage;
        
        $sql = "SELECT * FROM {$this->table}";
        
        if ($condition) {
            $sql .= " WHERE {$condition}";
        }
        
        if ($orderBy) {
            $sql .= " ORDER BY {$orderBy}";
        }
        
        $sql .= " LIMIT {$offset}, {$perPage}";
        
        $items = $this->db->fetchAll($sql, $params);
        $total = $this->count($condition, $params);
        
        return [
            'items' => $items,
            'total' => $total,
            'page' => $page,
            'perPage' => $perPage,
            'totalPages' => ceil($total / $perPage)
        ];
    }
    
    /**
     * Execute custom query
     */
    public function query($sql, $params = []) {
        return $this->db->fetchAll($sql, $params);
    }
    
    /**
     * Execute custom query and return single result
     */
    public function queryOne($sql, $params = []) {
        return $this->db->fetchOne($sql, $params);
    }
}
