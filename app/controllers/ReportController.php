<?php
class ReportController extends Controller {
    public function __construct() {
        $this->checkAuth(['admin']);
    }

    // Laporan Keuangan & Laba Rugi Bengkel
    public function index() {
        $transModel = $this->model('TransactionModel');

        $startDate = $_GET['start_date'] ?? date('Y-m-01');
        $endDate = $_GET['end_date'] ?? date('Y-m-d');

        $summary = $transModel->getFinancialSummary($startDate, $endDate);
        $cogs = $transModel->getSparepartCOGS($startDate, $endDate);
        $transactions = $transModel->getAllTransactions($startDate, $endDate);

        $grossProfit = ($summary['total_revenue'] ?? 0) - $cogs;

        $data = [
            'title' => 'Laporan Keuangan & Riwayat Transaksi',
            'startDate' => $startDate,
            'endDate' => $endDate,
            'summary' => $summary,
            'cogs' => $cogs,
            'grossProfit' => $grossProfit,
            'transactions' => $transactions
        ];

        $this->view('report/index', $data);
    }

    // Riwayat Seluruh Transaksi
    public function history() {
        $transModel = $this->model('TransactionModel');
        $transactions = $transModel->getAllTransactions();

        $data = [
            'title' => 'Riwayat Transaksi Lengkap',
            'transactions' => $transactions
        ];

        $this->view('report/history', $data);
    }
}
