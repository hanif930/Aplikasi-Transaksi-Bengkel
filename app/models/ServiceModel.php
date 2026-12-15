<?php
class ServiceModel {
    private $db;

    public function __construct() {
        $this->db = new Database();
    }

    public function getAll() {
        $this->db->query("SELECT * FROM services ORDER BY category ASC, name ASC");
        return $this->db->resultSet();
    }

    public function getById($id) {
        $this->db->query("SELECT * FROM services WHERE id = :id");
        $this->db->bind(':id', $id);
        return $this->db->single();
    }

    public function create($data) {
        $this->db->query("INSERT INTO services (name, category, price, estimated_time, description) 
                          VALUES (:name, :category, :price, :estimated_time, :description)");
        $this->db->bind(':name', $data['name']);
        $this->db->bind(':category', $data['category']);
        $this->db->bind(':price', $data['price']);
        $this->db->bind(':estimated_time', $data['estimated_time']);
        $this->db->bind(':description', $data['description']);
        return $this->db->execute();
    }

    public function update($id, $data) {
        $this->db->query("UPDATE services SET name = :name, category = :category, price = :price, 
                          estimated_time = :estimated_time, description = :description WHERE id = :id");
        $this->db->bind(':id', $id);
        $this->db->bind(':name', $data['name']);
        $this->db->bind(':category', $data['category']);
        $this->db->bind(':price', $data['price']);
        $this->db->bind(':estimated_time', $data['estimated_time']);
        $this->db->bind(':description', $data['description']);
        return $this->db->execute();
    }

    public function delete($id) {
        $this->db->query("DELETE FROM services WHERE id = :id");
        $this->db->bind(':id', $id);
        return $this->db->execute();
    }
}
