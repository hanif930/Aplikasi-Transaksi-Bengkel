<?php
class WorkOrderModel {
    private $db;

    public function __construct() {
        $this->db = new Database();
    }

    public function getAll($status = null) {
        $sql = "SELECT w.*, c.name as customer_name, c.phone as customer_phone, 
                       v.license_plate, v.brand, v.model, u.name as mechanic_name, t.invoice_number, t.payment_status
                FROM work_orders w
                JOIN customers c ON w.customer_id = c.id
                JOIN vehicles v ON w.vehicle_id = v.id
                LEFT JOIN users u ON w.mechanic_id = u.id
                LEFT JOIN transactions t ON t.work_order_id = w.id";
        
        if ($status) {
            $sql .= " WHERE w.status = :status";
        }
        $sql .= " ORDER BY w.id DESC";

        $this->db->query($sql);
        if ($status) $this->db->bind(':status', $status);
        return $this->db->resultSet();
    }

    public function getById($id) {
        $this->db->query("SELECT w.*, c.name as customer_name, c.phone as customer_phone, c.address as customer_address,
                                 v.license_plate, v.brand, v.model, v.color, v.year,
                                 u.name as mechanic_name, u.phone as mechanic_phone,
                                 b.booking_code, b.complaint as booking_complaint
                          FROM work_orders w
                          JOIN customers c ON w.customer_id = c.id
                          JOIN vehicles v ON w.vehicle_id = v.id
                          LEFT JOIN users u ON w.mechanic_id = u.id
                          LEFT JOIN bookings b ON w.booking_id = b.id
                          WHERE w.id = :id");
        $this->db->bind(':id', $id);
        return $this->db->single();
    }

    public function getByMechanic($mechanicId) {
        $this->db->query("SELECT w.*, c.name as customer_name, v.license_plate, v.brand, v.model 
                          FROM work_orders w
                          JOIN customers c ON w.customer_id = c.id
                          JOIN vehicles v ON w.vehicle_id = v.id
                          WHERE w.mechanic_id = :mid AND w.status IN ('queued', 'in_progress', 'testing')
                          ORDER BY w.id ASC");
        $this->db->bind(':mid', $mechanicId);
        return $this->db->resultSet();
    }

    public function createFromBooking($booking, $mechanicId = null) {
        $customerModel = new CustomerModel();
        $custId = $customerModel->findOrCreate($booking['customer_name'], $booking['customer_phone']);
        $vehId = $customerModel->findOrCreateVehicle($custId, $booking['license_plate'], $booking['vehicle_brand_model']);

        $woNumber = 'WO-' . date('Ymd') . '-' . sprintf("%04d", rand(100, 9999));

        $this->db->query("INSERT INTO work_orders (wo_number, booking_id, customer_id, vehicle_id, mechanic_id, status, progress_notes)
                          VALUES (:wo_no, :b_id, :c_id, :v_id, :m_id, 'queued', :notes)");
        $this->db->bind(':wo_no', $woNumber);
        $this->db->bind(':b_id', $booking['id']);
        $this->db->bind(':c_id', $custId);
        $this->db->bind(':v_id', $vehId);
        $this->db->bind(':m_id', $mechanicId);
        $this->db->bind(':notes', 'Keluhan: ' . ($booking['complaint'] ?? '-'));
        
        if ($this->db->execute()) {
            $woId = $this->db->lastInsertId();

            // Tambahkan service bawaan jika ada
            if (!empty($booking['service_id'])) {
                $serviceModel = new ServiceModel();
                $svc = $serviceModel->getById($booking['service_id']);
                if ($svc) {
                    $this->addServiceItem($woId, $svc['id'], $svc['name'], $svc['price']);
                }
            }

            // Update status booking menjadi checked_in
            $bookingModel = new BookingModel();
            $bookingModel->updateStatus($booking['id'], 'checked_in');

            return $woId;
        }
        return false;
    }

    public function createDirect($data) {
        $customerModel = new CustomerModel();
        $custId = $customerModel->findOrCreate($data['customer_name'], $data['customer_phone'], $data['customer_email'] ?? '', $data['customer_address'] ?? '');
        $vehId = $customerModel->findOrCreateVehicle($custId, $data['license_plate'], $data['brand'] . ' ' . $data['model']);

        $woNumber = 'WO-' . date('Ymd') . '-' . sprintf("%04d", rand(100, 9999));

        $this->db->query("INSERT INTO work_orders (wo_number, customer_id, vehicle_id, mechanic_id, odometer, progress_notes, status)
                          VALUES (:wo_no, :c_id, :v_id, :m_id, :odometer, :notes, 'in_progress')");
        $this->db->bind(':wo_no', $woNumber);
        $this->db->bind(':c_id', $custId);
        $this->db->bind(':v_id', $vehId);
        $this->db->bind(':m_id', $data['mechanic_id'] ?? null);
        $this->db->bind(':odometer', $data['odometer'] ?? 0);
        $this->db->bind(':notes', $data['progress_notes'] ?? 'Check-in langsung');

        if ($this->db->execute()) {
            return $this->db->lastInsertId();
        }
        return false;
    }

    public function getServices($woId) {
        $this->db->query("SELECT * FROM work_order_services WHERE work_order_id = :wo_id");
        $this->db->bind(':wo_id', $woId);
        return $this->db->resultSet();
    }

    public function getSpareparts($woId) {
        $this->db->query("SELECT wos.*, s.code as sparepart_code, s.unit 
                          FROM work_order_spareparts wos 
                          JOIN spareparts s ON wos.sparepart_id = s.id 
                          WHERE wos.work_order_id = :wo_id");
        $this->db->bind(':wo_id', $woId);
        return $this->db->resultSet();
    }

    public function addServiceItem($woId, $serviceId, $serviceName, $price) {
        $this->db->query("INSERT INTO work_order_services (work_order_id, service_id, service_name, price) 
                          VALUES (:wo_id, :s_id, :name, :price)");
        $this->db->bind(':wo_id', $woId);
        $this->db->bind(':s_id', $serviceId);
        $this->db->bind(':name', $serviceName);
        $this->db->bind(':price', $price);
        $this->db->execute();
        $this->recalculateTotals($woId);
    }

    public function removeServiceItem($itemId) {
        $this->db->query("SELECT work_order_id FROM work_order_services WHERE id = :id");
        $this->db->bind(':id', $itemId);
        $row = $this->db->single();
        if ($row) {
            $woId = $row['work_order_id'];
            $this->db->query("DELETE FROM work_order_services WHERE id = :id");
            $this->db->bind(':id', $itemId);
            $this->db->execute();
            $this->recalculateTotals($woId);
        }
    }

    public function addSparepartItem($woId, $sparepartId, $qty, $userId = null) {
        $sparepartModel = new SparepartModel();
        $part = $sparepartModel->getById($sparepartId);
        if (!$part || $part['stock'] < $qty) {
            return false;
        }

        $subtotal = $part['sell_price'] * $qty;
        $this->db->query("INSERT INTO work_order_spareparts (work_order_id, sparepart_id, sparepart_name, qty, price, subtotal)
                          VALUES (:wo_id, :sp_id, :name, :qty, :price, :subtotal)");
        $this->db->bind(':wo_id', $woId);
        $this->db->bind(':sp_id', $sparepartId);
        $this->db->bind(':name', $part['name']);
        $this->db->bind(':qty', $qty);
        $this->db->bind(':price', $part['sell_price']);
        $this->db->bind(':subtotal', $subtotal);
        $this->db->execute();

        // Catat pengeluaran barang (mutasi keluar)
        $mutationModel = new InventoryMutationModel();
        $mutationModel->recordMutation($sparepartId, 'out', $qty, "Digunakan pada Work Order #{$woId}", "WO-{$woId}", $userId);

        $this->recalculateTotals($woId);
        return true;
    }

    public function removeSparepartItem($itemId, $userId = null) {
        $this->db->query("SELECT * FROM work_order_spareparts WHERE id = :id");
        $this->db->bind(':id', $itemId);
        $item = $this->db->single();
        if ($item) {
            $woId = $item['work_order_id'];
            // Kembalikan stok (mutasi masuk kembali)
            $mutationModel = new InventoryMutationModel();
            $mutationModel->recordMutation($item['sparepart_id'], 'in', $item['qty'], "Batal pakai WO #{$woId}", "RET-WO-{$woId}", $userId);

            $this->db->query("DELETE FROM work_order_spareparts WHERE id = :id");
            $this->db->bind(':id', $itemId);
            $this->db->execute();
            $this->recalculateTotals($woId);
        }
    }

    public function updateStatus($woId, $status, $notes = null, $mechanicId = null) {
        $sql = "UPDATE work_orders SET status = :status";
        if ($notes !== null) {
            $sql .= ", progress_notes = :notes";
        }
        if ($mechanicId !== null) {
            $sql .= ", mechanic_id = :mid";
        }
        $sql .= " WHERE id = :id";

        $this->db->query($sql);
        $this->db->bind(':status', $status);
        $this->db->bind(':id', $woId);
        if ($notes !== null) $this->db->bind(':notes', $notes);
        if ($mechanicId !== null) $this->db->bind(':mid', $mechanicId);
        
        $res = $this->db->execute();

        // Update status booking jika terhubung
        $wo = $this->getById($woId);
        if ($wo && $wo['booking_id']) {
            $bookingModel = new BookingModel();
            $bStatus = $status;
            if ($status === 'invoiced') $bStatus = 'completed';
            $bookingModel->updateStatus($wo['booking_id'], $bStatus);
        }

        return $res;
    }

    public function recalculateTotals($woId) {
        $this->db->query("SELECT COALESCE(SUM(price), 0) as total_svc FROM work_order_services WHERE work_order_id = :wo_id");
        $this->db->bind(':wo_id', $woId);
        $totSvc = $this->db->single()['total_svc'];

        $this->db->query("SELECT COALESCE(SUM(subtotal), 0) as total_parts FROM work_order_spareparts WHERE work_order_id = :wo_id");
        $this->db->bind(':wo_id', $woId);
        $totParts = $this->db->single()['total_parts'];

        $grandTotal = $totSvc + $totParts;

        $this->db->query("UPDATE work_orders SET total_services = :svc, total_spareparts = :parts, grand_total = :gt WHERE id = :id");
        $this->db->bind(':svc', $totSvc);
        $this->db->bind(':parts', $totParts);
        $this->db->bind(':gt', $grandTotal);
        $this->db->bind(':id', $woId);
        return $this->db->execute();
    }
}
