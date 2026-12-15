<?php
class UserModel {
    private $db;

    public function __construct() {
        $this->db = new Database();
    }

    public function findByUsername($username) {
        $this->db->query("SELECT * FROM users WHERE username = :username");
        $this->db->bind(':username', $username);
        return $this->db->single();
    }

    public function findById($id) {
        $this->db->query("SELECT id, username, name, role, phone FROM users WHERE id = :id");
        $this->db->bind(':id', $id);
        return $this->db->single();
    }

    public function getMechanics() {
        $this->db->query("SELECT * FROM users WHERE role = 'mechanic' ORDER BY name ASC");
        return $this->db->resultSet();
    }

    public function getAllUsers() {
        $this->db->query("SELECT id, username, name, role, phone, created_at FROM users ORDER BY role ASC, name ASC");
        return $this->db->resultSet();
    }
}
