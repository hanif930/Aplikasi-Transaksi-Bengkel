<?php
class CustomerModel {
    private $db;

    public function __construct() {
        $this->db = new Database();
    }

    public function getAll() {
        $this->db->query("SELECT c.*, COUNT(v.id) as total_vehicles, COUNT(w.id) as total_services 
                          FROM customers c 
                          LEFT JOIN vehicles v ON v.customer_id = c.id 
                          LEFT JOIN work_orders w ON w.customer_id = c.id 
                          GROUP BY c.id 
                          ORDER BY c.name ASC");
        return $this->db->resultSet();
    }

    public function getById($id) {
        $this->db->query("SELECT * FROM customers WHERE id = :id");
        $this->db->bind(':id', $id);
        return $this->db->single();
    }

    public function findOrCreate($name, $phone, $email = '', $address = '') {
        $this->db->query("SELECT * FROM customers WHERE phone = :phone LIMIT 1");
        $this->db->bind(':phone', $phone);
        $cust = $this->db->single();
        if ($cust) {
            return $cust['id'];
        }

        $this->db->query("INSERT INTO customers (name, phone, email, address) VALUES (:name, :phone, :email, :address)");
        $this->db->bind(':name', $name);
        $this->db->bind(':phone', $phone);
        $this->db->bind(':email', $email);
        $this->db->bind(':address', $address);
        $this->db->execute();
        return $this->db->lastInsertId();
    }

    public function findOrCreateVehicle($customerId, $plate, $brandModel, $color = '') {
        $this->db->query("SELECT * FROM vehicles WHERE license_plate = :plate LIMIT 1");
        $this->db->bind(':plate', strtoupper($plate));
        $vehicle = $this->db->single();
        if ($vehicle) {
            return $vehicle['id'];
        }

        $parts = explode(' ', trim($brandModel), 2);
        $brand = $parts[0] ?? 'Umum';
        $model = $parts[1] ?? $brandModel;

        $this->db->query("INSERT INTO vehicles (customer_id, license_plate, brand, model, color) 
                          VALUES (:customer_id, :plate, :brand, :model, :color)");
        $this->db->bind(':customer_id', $customerId);
        $this->db->bind(':plate', strtoupper($plate));
        $this->db->bind(':brand', $brand);
        $this->db->bind(':model', $model);
        $this->db->bind(':color', $color);
        $this->db->execute();
        return $this->db->lastInsertId();
    }

    public function getCustomerVehicles($customerId) {
        $this->db->query("SELECT * FROM vehicles WHERE customer_id = :cid ORDER BY id DESC");
        $this->db->bind(':cid', $customerId);
        return $this->db->resultSet();
    }

    public function getServiceHistory($customerId = null, $vehicleId = null) {
        $sql = "SELECT w.*, v.license_plate, v.brand, v.model, u.name as mechanic_name, t.invoice_number, t.payment_status 
                FROM work_orders w
                JOIN vehicles v ON w.vehicle_id = v.id
                LEFT JOIN users u ON w.mechanic_id = u.id
                LEFT JOIN transactions t ON t.work_order_id = w.id
                WHERE 1=1";
        if ($customerId) {
            $sql .= " AND w.customer_id = :cid";
        }
        if ($vehicleId) {
            $sql .= " AND w.vehicle_id = :vid";
        }
        $sql .= " ORDER BY w.created_at DESC";

        $this->db->query($sql);
        if ($customerId) $this->db->bind(':cid', $customerId);
        if ($vehicleId) $this->db->bind(':vid', $vehicleId);
        return $this->db->resultSet();
    }
}
