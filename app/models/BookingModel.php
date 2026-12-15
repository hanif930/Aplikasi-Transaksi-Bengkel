<?php
class BookingModel {
    private $db;

    public function __construct() {
        $this->db = new Database();
    }

    public function create($data) {
        $bookingCode = 'BK-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -4));
        
        // Dapatkan nomor antrean untuk tanggal terkait
        $this->db->query("SELECT MAX(queue_number) as max_queue FROM bookings WHERE booking_date = :bdate");
        $this->db->bind(':bdate', $data['booking_date']);
        $res = $this->db->single();
        $queueNumber = ($res['max_queue'] ?? 0) + 1;

        $this->db->query("INSERT INTO bookings (booking_code, customer_name, customer_phone, license_plate, 
                          vehicle_brand_model, service_id, service_type, booking_date, booking_time, complaint, queue_number, status)
                          VALUES (:code, :name, :phone, :plate, :model, :service_id, :service_type, :bdate, :btime, :complaint, :queue_no, 'booked')");
        
        $this->db->bind(':code', $bookingCode);
        $this->db->bind(':name', $data['customer_name']);
        $this->db->bind(':phone', $data['customer_phone']);
        $this->db->bind(':plate', strtoupper($data['license_plate']));
        $this->db->bind(':model', $data['vehicle_brand_model']);
        $this->db->bind(':service_id', !empty($data['service_id']) ? $data['service_id'] : null);
        $this->db->bind(':service_type', $data['service_type']);
        $this->db->bind(':bdate', $data['booking_date']);
        $this->db->bind(':btime', $data['booking_time']);
        $this->db->bind(':complaint', $data['complaint']);
        $this->db->bind(':queue_no', $queueNumber);

        if ($this->db->execute()) {
            return $bookingCode;
        }
        return false;
    }

    public function getByCode($code) {
        $this->db->query("SELECT b.*, s.name as service_name, s.price as service_price 
                          FROM bookings b 
                          LEFT JOIN services s ON b.service_id = s.id 
                          WHERE b.booking_code = :code");
        $this->db->bind(':code', $code);
        return $this->db->single();
    }

    public function getById($id) {
        $this->db->query("SELECT * FROM bookings WHERE id = :id");
        $this->db->bind(':id', $id);
        return $this->db->single();
    }

    public function getTodayQueue() {
        $this->db->query("SELECT b.*, u.name as mechanic_name 
                          FROM bookings b
                          LEFT JOIN work_orders w ON w.booking_id = b.id
                          LEFT JOIN users u ON w.mechanic_id = u.id
                          WHERE b.booking_date = CURDATE()
                          ORDER BY b.queue_number ASC");
        return $this->db->resultSet();
    }

    public function getAllBookings($date = null, $status = null) {
        $sql = "SELECT b.*, s.name as service_name FROM bookings b LEFT JOIN services s ON b.service_id = s.id WHERE 1=1";
        if ($date) {
            $sql .= " AND b.booking_date = :date";
        }
        if ($status) {
            $sql .= " AND b.status = :status";
        }
        $sql .= " ORDER BY b.booking_date DESC, b.queue_number ASC";
        
        $this->db->query($sql);
        if ($date) $this->db->bind(':date', $date);
        if ($status) $this->db->bind(':status', $status);
        return $this->db->resultSet();
    }

    public function updateStatus($id, $status) {
        $this->db->query("UPDATE bookings SET status = :status WHERE id = :id");
        $this->db->bind(':id', $id);
        $this->db->bind(':status', $status);
        return $this->db->execute();
    }
}
