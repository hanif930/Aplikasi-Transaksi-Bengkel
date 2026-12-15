<?php
class SparepartModel {
    private $db;

    public function __construct() {
        $this->db = new Database();
    }

    public function getAll($keyword = null) {
        if ($keyword) {
            $this->db->query("SELECT * FROM spareparts WHERE name LIKE :kw OR code LIKE :kw OR category LIKE :kw ORDER BY name ASC");
            $this->db->bind(':kw', "%$keyword%");
        } else {
            $this->db->query("SELECT * FROM spareparts ORDER BY name ASC");
        }
        return $this->db->resultSet();
    }

    public function getLowStock() {
        $this->db->query("SELECT * FROM spareparts WHERE stock <= min_stock ORDER BY stock ASC");
        return $this->db->resultSet();
    }

    public function getById($id) {
        $this->db->query("SELECT * FROM spareparts WHERE id = :id");
        $this->db->bind(':id', $id);
        return $this->db->single();
    }

    public function create($data) {
        $this->db->query("INSERT INTO spareparts (code, name, category, buy_price, sell_price, stock, min_stock, unit) 
                          VALUES (:code, :name, :category, :buy_price, :sell_price, :stock, :min_stock, :unit)");
        $this->db->bind(':code', $data['code']);
        $this->db->bind(':name', $data['name']);
        $this->db->bind(':category', $data['category']);
        $this->db->bind(':buy_price', $data['buy_price']);
        $this->db->bind(':sell_price', $data['sell_price']);
        $this->db->bind(':stock', $data['stock']);
        $this->db->bind(':min_stock', $data['min_stock']);
        $this->db->bind(':unit', $data['unit']);
        return $this->db->execute();
    }

    public function update($id, $data) {
        $this->db->query("UPDATE spareparts SET code = :code, name = :name, category = :category, 
                          buy_price = :buy_price, sell_price = :sell_price, stock = :stock, 
                          min_stock = :min_stock, unit = :unit WHERE id = :id");
        $this->db->bind(':id', $id);
        $this->db->bind(':code', $data['code']);
        $this->db->bind(':name', $data['name']);
        $this->db->bind(':category', $data['category']);
        $this->db->bind(':buy_price', $data['buy_price']);
        $this->db->bind(':sell_price', $data['sell_price']);
        $this->db->bind(':stock', $data['stock']);
        $this->db->bind(':min_stock', $data['min_stock']);
        $this->db->bind(':unit', $data['unit']);
        return $this->db->execute();
    }

    public function delete($id) {
        $this->db->query("DELETE FROM spareparts WHERE id = :id");
        $this->db->bind(':id', $id);
        return $this->db->execute();
    }

    public function adjustStock($id, $qty, $type = 'out') {
        if ($type === 'in') {
            $this->db->query("UPDATE spareparts SET stock = stock + :qty WHERE id = :id");
        } else {
            $this->db->query("UPDATE spareparts SET stock = GREATEST(0, stock - :qty) WHERE id = :id");
        }
        $this->db->bind(':id', $id);
        $this->db->bind(':qty', $qty);
        return $this->db->execute();
    }
}
