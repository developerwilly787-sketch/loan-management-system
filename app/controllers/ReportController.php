<?php
class ReportController extends Controller {
    private $db;

    public function __construct() {
        if (!Session::isLoggedIn() || Session::get('user_role') != 'super_admin') {
            redirect('auth/login');
        }
        $this->db = new Database;
    }

    public function index() {
        $data = [
            'title' => 'System Reports'
        ];
        $this->view('reports/index', $data);
    }

    public function performance() {
        $data = [
            'title' => 'Agent Performance',
            'agents' => []
        ];
        
        // Get all agents
        $this->db->query("SELECT * FROM users WHERE role = 'agent'");
        $agents = $this->db->resultSet();
        
        foreach($agents as $agent) {
            // Loans Issued
            $this->db->query("SELECT COUNT(*) as count, SUM(amount) as total FROM loans WHERE agent_id = :id");
            $this->db->bind(':id', $agent->id);
            $loans = $this->db->single();
            
            // Repayments Collected
            $this->db->query("SELECT SUM(amount) as total FROM loan_repayments WHERE collected_by = :id");
            $this->db->bind(':id', $agent->id);
            $repayments = $this->db->single();
            
            $data['agents'][] = [
                'name' => $agent->full_name,
                'email' => $agent->email,
                'loans_count' => $loans->count ?? 0,
                'loans_amount' => $loans->total ?? 0,
                'collected_amount' => $repayments->total ?? 0
            ];
        }
        
        $this->view('reports/performance', $data);
    }

    public function export_loans() {
        // Clear any previous output
        if (ob_get_level()) ob_end_clean();

        $start_date = $_GET['start_date'] ?? null;
        $end_date = $_GET['end_date'] ?? null;

        $filename = 'loans_report_' . date('Y-m-d_H-i-s') . '.csv';
        
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Pragma: no-cache');
        header('Expires: 0');
        
        $output = fopen('php://output', 'w');
        
        // Add BOM for Excel compatibility
        fputs($output, "\xEF\xBB\xBF");
        
        // Headers
        fputcsv($output, ['Loan ID', 'Reference', 'Borrower', 'Amount', 'Balance', 'Status', 'Date Created']);
        
        // Query construction
        $sql = "SELECT l.id, l.loan_reference, b.full_name as borrower_name, l.amount, l.balance, l.status, l.created_at 
                FROM loans l 
                JOIN borrowers b ON l.borrower_id = b.id";
        
        if ($start_date && $end_date) {
            $sql .= " WHERE DATE(l.created_at) BETWEEN :start_date AND :end_date";
        }
        
        $sql .= " ORDER BY l.created_at DESC";

        $this->db->query($sql);
        
        if ($start_date && $end_date) {
            $this->db->bind(':start_date', $start_date);
            $this->db->bind(':end_date', $end_date);
        }
        
        // Use execute and fetch for memory efficiency
        $this->db->execute();
        
        while($row = $this->db->fetch()) {
            fputcsv($output, [
                $row->id, 
                $row->loan_reference, 
                $row->borrower_name, 
                number_format($row->amount, 2), 
                number_format($row->balance, 2), 
                $row->status, 
                date('d/m/Y', strtotime($row->created_at))
            ]);
            // Flush buffer to prevent timeout or memory issues
            if (ob_get_level() > 0) ob_flush();
            flush();
        }
        
        fclose($output);
        exit;
    }

    public function export_repayments() {
        if (ob_get_level()) ob_end_clean();

        $start_date = $_GET['start_date'] ?? null;
        $end_date = $_GET['end_date'] ?? null;

        $filename = 'repayments_report_' . date('Y-m-d_H-i-s') . '.csv';
        
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Pragma: no-cache');
        header('Expires: 0');
        
        $output = fopen('php://output', 'w');
        
        // Add BOM for Excel compatibility
        fputs($output, "\xEF\xBB\xBF");
        
        // Headers
        fputcsv($output, ['Repayment ID', 'Loan Ref', 'Borrower', 'Amount', 'Date Paid']);
        
        // Query construction
        $sql = "SELECT r.id, l.loan_reference, b.full_name as borrower_name, r.amount, r.paid_at 
                FROM loan_repayments r 
                JOIN loans l ON r.loan_id = l.id 
                JOIN borrowers b ON l.borrower_id = b.id";

        if ($start_date && $end_date) {
            $sql .= " WHERE DATE(r.paid_at) BETWEEN :start_date AND :end_date";
        }

        $sql .= " ORDER BY r.paid_at DESC";

        $this->db->query($sql);

        if ($start_date && $end_date) {
            $this->db->bind(':start_date', $start_date);
            $this->db->bind(':end_date', $end_date);
        }
        
        // Use execute and fetch for memory efficiency
        $this->db->execute();
        
        while($row = $this->db->fetch()) {
            fputcsv($output, [
                $row->id, 
                $row->loan_reference, 
                $row->borrower_name, 
                number_format($row->amount, 2), 
                date('d/m/Y', strtotime($row->paid_at))
            ]);
            // Flush buffer
            if (ob_get_level() > 0) ob_flush();
            flush();
        }
        
        fclose($output);
        exit;
    }

    public function export_borrowers() {
        if (ob_get_level()) ob_end_clean();

        $start_date = $_GET['start_date'] ?? null;
        $end_date = $_GET['end_date'] ?? null;

        $filename = 'borrowers_report_' . date('Y-m-d_H-i-s') . '.csv';
        
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Pragma: no-cache');
        header('Expires: 0');
        
        $output = fopen('php://output', 'w');
        
        // Add BOM for Excel compatibility
        fputs($output, "\xEF\xBB\xBF");
        
        // Headers
        fputcsv($output, ['ID', 'Full Name', 'National ID', 'Phone', 'Address', 'Registered Date']);
        
        // Query construction
        $sql = "SELECT id, full_name, national_id, phone, address, created_at FROM borrowers";

        if ($start_date && $end_date) {
            $sql .= " WHERE DATE(created_at) BETWEEN :start_date AND :end_date";
        }

        $sql .= " ORDER BY created_at DESC";

        $this->db->query($sql);

        if ($start_date && $end_date) {
            $this->db->bind(':start_date', $start_date);
            $this->db->bind(':end_date', $end_date);
        }
        
        // Use execute and fetch for memory efficiency
        $this->db->execute();
        
        while($row = $this->db->fetch()) {
            fputcsv($output, [
                $row->id, 
                $row->full_name, 
                $row->national_id, 
                $row->phone, 
                $row->address, 
                date('d/m/Y', strtotime($row->created_at))
            ]);
            // Flush buffer
            if (ob_get_level() > 0) ob_flush();
            flush();
        }
        
        fclose($output);
        exit;
    }
}
