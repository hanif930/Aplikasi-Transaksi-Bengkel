<?php
class TransactionModel {
    private $db;

    public function __construct() {
        $this->db = new Database();
    }

    public function createPayment($data) {
        $invNumber = 'INV-' . date('Ymd') . '-' . sprintf("%04d", rand(100, 9999));

        $this->db->query("INSERT INTO transactions (invoice_number, work_order_id, customer_name, total_amount, 
                          paid_amount, change_amount, payment_method, payment_status, transaction_date)
                          VALUES (:inv, :wo_id, :cname, :total, :paid, :change, :method, 'paid', NOW())");
        $this->db->bind(':inv', $invNumber);
        $this->db->bind(':wo_id', $data['work_order_id']);
        $this->db->bind(':cname', $data['customer_name']);
        $this->db->bind(':total', $data['total_amount']);
        $this->db->bind(':paid', $data['paid_amount']);
        $this->db->bind(':change', $data['change_amount']);
        $this->db->bind(':method', $data['payment_method']);

        if ($this->db->execute()) {
            $transId = $this->db->lastInsertId();

            // Update status Work Order jadi invoiced
            $woModel = new WorkOrderModel();
            $woModel->updateStatus($data['work_order_id'], 'invoiced');

            return $transId;
        }
        return false;
    }

    public function getByWorkOrderId($woId) {
        $this->db->query("SELECT * FROM transactions WHERE work_order_id = :wo_id LIMIT 1");
        $this->db->bind(':wo_id', $woId);
        return $this->db->single();
    }

    public function getById($id) {
        $this->db->query("SELECT t.*, w.wo_number, w.grand_total, w.odometer, 
                                 c.name as customer_name, c.phone as customer_phone, c.address as customer_address,
                                 v.license_plate, v.brand, v.model, u.name as mechanic_name
                          FROM transactions t
                          JOIN work_orders w ON t.work_order_id = w.id
                          JOIN customers c ON w.customer_id = c.id
                          JOIN vehicles v ON w.vehicle_id = v.id
                          LEFT JOIN users u ON w.mechanic_id = u.id
                          WHERE t.id = :id");
        $this->db->bind(':id', $id);
        return $this->db->single();
    }

    public function getAllTransactions($startDate = null, $endDate = null) {
        $sql = "SELECT t.*, w.wo_number, v.license_plate, v.brand, v.model 
                FROM transactions t
                JOIN work_orders w ON t.work_order_id = w.id
                JOIN vehicles v ON w.vehicle_id = v.id
                WHERE 1=1";
        if ($startDate && $endDate) {
            $sql .= " AND DATE(t.transaction_date) BETWEEN :start AND :end";
        }
        $sql .= " ORDER BY t.transaction_date DESC";

        $this->db->query($sql);
        if ($startDate && $endDate) {
            $this->db->bind(':start', $startDate);
            $this->db->bind(':end', $endDate);
        }
        return $this->db->resultSet();
    }

    public function getFinancialSummary($startDate = null, $endDate = null) {
        $sql = "SELECT 
                    COUNT(t.id) as total_transactions,
                    COALESCE(SUM(t.total_amount), 0) as total_revenue,
                    COALESCE(SUM(w.total_services), 0) as total_service_income,
                    COALESCE(SUM(w.total_spareparts), 0) as total_sparepart_sales
                FROM transactions t
                JOIN work_orders w ON t.work_order_id = w.id
                WHERE t.payment_status = 'paid'";
        
        if ($startDate && $endDate) {
            $sql .= " AND DATE(t.transaction_date) BETWEEN :start AND :end";
        }

        $this->db->query($sql);
        if ($startDate && $endDate) {
            $this->db->bind(':start', $startDate);
            $this->db->bind(':end', $endDate);
        }
        return $this->db->single();
    }

    public function getSparepartCOGS($startDate = null, $endDate = null) {
        // Biaya modal spare part yang terjual (HPP / Cost of Goods Sold)
        $sql = "SELECT COALESCE(SUM(s.buy_price * wos.qty), 0) as total_cogs
                FROM work_order_spareparts wos
                JOIN spareparts s ON wos.sparepart_id = s.id
                JOIN work_orders w ON wos.work_order_id = w.id
                JOIN transactions t ON t.work_order_id = w.id
                WHERE t.payment_status = 'paid'";
        if ($startDate && $endDate) {
            $sql .= " AND DATE(t.transaction_date) BETWEEN :start AND :end";
        }

        $this->db->query($sql);
        if ($startDate && $endDate) {
            $this->db->bind(':start', $startDate);
            $this->db->bind(':end', $endDate);
        }
        $res = $this->db->single();
        return $res['total_cogs'] ?? 0;
    }
}
