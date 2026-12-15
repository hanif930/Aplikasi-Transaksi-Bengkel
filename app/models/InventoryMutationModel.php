<?php
class InventoryMutationModel {
    private $db;

    public function __construct() {
        $this->db = new Database();
    }

    public function recordMutation($sparepart_id, $type, $qty, $notes = '', $ref = '', $userId = null) {
        $this->db->query("INSERT INTO inventory_mutations (sparepart_id, type, qty, notes, reference_no, created_by) 
                          VALUES (:sparepart_id, :type, :qty, :notes, :reference_no, :created_by)");
        $this->db->bind(':sparepart_id', $sparepart_id);
        $this->db->bind(':type', $type);
        $this->db->bind(':qty', $qty);
        $this->db->bind(':notes', $notes);
        $this->db->bind(':reference_no', $ref);
        $this->db->bind(':created_by', $userId);
        
        if ($this->db->execute()) {
            // Update stock di tabel spareparts
            $sparepartModel = new SparepartModel();
            return $sparepartModel->adjustStock($sparepart_id, $qty, $type);
        }
        return false;
    }

    public function getAll($limit = 100) {
        $this->db->query("SELECT m.*, s.name as sparepart_name, s.code as sparepart_code, s.unit, u.name as user_name 
                          FROM inventory_mutations m
                          JOIN spareparts s ON m.sparepart_id = s.id
                          LEFT JOIN users u ON m.created_by = u.id
                          ORDER BY m.created_at DESC LIMIT :limit");
        $this->db->bind(':limit', (int)$limit, PDO::PARAM_INT);
        return $this->db->resultSet();
    }
}
