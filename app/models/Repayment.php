<?php
class Repayment extends Model {
    public function addRepayment($data) {
        $this->db->query('INSERT INTO loan_repayments (loan_id, amount, collected_by, paid_at) VALUES(:loan_id, :amount, :collected_by, :paid_at)');
        $this->db->bind(':loan_id', $data['loan_id']);
        $this->db->bind(':amount', $data['amount']);
        $this->db->bind(':collected_by', $data['collected_by']);
        $this->db->bind(':paid_at', $data['paid_at']);

        if ($this->db->execute()) {
            return true;
        } else {
            return false;
        }
    }

    public function getRepaymentsByLoanId($loan_id) {
        $this->db->query('SELECT * FROM loan_repayments WHERE loan_id = :loan_id ORDER BY paid_at DESC');
        $this->db->bind(':loan_id', $loan_id);
        return $this->db->resultSet();
    }
    
    public function getAllRepayments() {
        $this->db->query('SELECT *, loan_repayments.created_at as paid_at_date FROM loan_repayments ORDER BY paid_at DESC');
        return $this->db->resultSet();
    }

    public function getTotalRepaymentsToday() {
        $today = date('Y-m-d');
        $this->db->query('SELECT SUM(amount) as total FROM loan_repayments WHERE DATE(paid_at) = :today');
        $this->db->bind(':today', $today);
        $row = $this->db->single();
        return $row->total ?? 0;
    }

    public function getTotalRepayments() {
        $this->db->query('SELECT SUM(amount) as total FROM loan_repayments');
        $row = $this->db->single();
        return $row->total ?? 0;
    }
}
