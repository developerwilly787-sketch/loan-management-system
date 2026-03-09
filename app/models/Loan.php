<?php
class Loan extends Model {
    public function getLoans() {
        $this->db->query('SELECT *, 
                          loans.id as loanId,
                          loans.created_at as loanCreated,
                          borrowers.full_name as borrowerName,
                          users.full_name as agentName
                          FROM loans
                          INNER JOIN borrowers ON loans.borrower_id = borrowers.id
                          INNER JOIN users ON loans.agent_id = users.id
                          ORDER BY loans.created_at DESC');
        return $this->db->resultSet();
    }
    
    public function getLoansByAgent($agent_id) {
        $this->db->query('SELECT *, 
                          loans.id as loanId,
                          loans.created_at as loanCreated,
                          borrowers.full_name as borrowerName
                          FROM loans
                          INNER JOIN borrowers ON loans.borrower_id = borrowers.id
                          WHERE loans.agent_id = :agent_id
                          ORDER BY loans.created_at DESC');
        $this->db->bind(':agent_id', $agent_id);
        return $this->db->resultSet();
    }

    public function addLoan($data) {
        // Business Logic Calculation
        // Rule: Dynamic calculation based on input amount
        // Duration: 30 days fixed (as per requirement)
        // Interest: 20% flat (implied from 10k on 50k and 20k on 100k)
        
        $amount = (float)$data['amount'];
        $duration = 30; // Fixed duration
        $interest_rate = 0.20; // 20%
        
        $interest = $amount * $interest_rate;
        $total_payable = $amount + $interest;
        $daily_payable = $total_payable / $duration;
        
        $balance = $total_payable;
        $loan_ref = 'LN-' . strtoupper(uniqid());

        $this->db->query('INSERT INTO loans (loan_reference, borrower_id, agent_id, amount, interest, total_payable, daily_payable, duration_days, balance, status) VALUES(:ref, :borrower_id, :agent_id, :amount, :interest, :total, :daily, :duration, :balance, "pending")');
        
        $this->db->bind(':ref', $loan_ref);
        $this->db->bind(':borrower_id', $data['borrower_id']);
        $this->db->bind(':agent_id', $data['agent_id']);
        $this->db->bind(':amount', $amount);
        $this->db->bind(':interest', $interest);
        $this->db->bind(':total', $total_payable);
        $this->db->bind(':daily', $daily_payable);
        $this->db->bind(':duration', $duration);
        $this->db->bind(':balance', $balance);

        if ($this->db->execute()) {
            return true;
        } else {
            return false;
        }
    }

    public function getLoanById($id) {
        $this->db->query('SELECT * FROM loans WHERE id = :id');
        $this->db->bind(':id', $id);
        return $this->db->single();
    }
    
    public function updateStatus($id, $status) {
        $this->db->query('UPDATE loans SET status = :status WHERE id = :id');
        $this->db->bind(':status', $status);
        $this->db->bind(':id', $id);
        
        // If active, set start/end date
        if($status == 'active'){
             $this->db->query('UPDATE loans SET status = :status, start_date = CURRENT_DATE, end_date = DATE_ADD(CURRENT_DATE, INTERVAL duration_days DAY) WHERE id = :id');
             $this->db->bind(':status', $status);
             $this->db->bind(':id', $id);
        }

        return $this->db->execute();
    }

    public function updateBalance($id, $amount_paid) {
        // Get current balance
        $loan = $this->getLoanById($id);
        $new_balance = $loan->balance - $amount_paid;
        
        $status = $loan->status;
        if($new_balance <= 0) {
            $new_balance = 0;
            $status = 'completed';
        }

        $this->db->query('UPDATE loans SET balance = :balance, status = :status WHERE id = :id');
        $this->db->bind(':balance', $new_balance);
        $this->db->bind(':status', $status);
        $this->db->bind(':id', $id);
        
        return $this->db->execute();
    }

    // Check if borrower has any active or pending loan
    public function hasActiveLoan($borrower_id) {
        $this->db->query('SELECT * FROM loans WHERE borrower_id = :borrower_id AND status IN ("active", "pending", "overdue")');
        $this->db->bind(':borrower_id', $borrower_id);
        $this->db->single();
        
        return ($this->db->rowCount() > 0);
    }

    public function getLoansByBorrowerCount($borrower_id) {
        $this->db->query('SELECT COUNT(*) as count FROM loans WHERE borrower_id = :borrower_id');
        $this->db->bind(':borrower_id', $borrower_id);
        $row = $this->db->single();
        return $row->count;
    }

    public function getSystemAlerts() {
        $alerts = [];
        
        // 1. Check for Pending Loans (Admin only)
        // In a real app, we would pass the user role/id here, but for header global use, we might fetch general alerts
        // or check session inside if Model allows (not ideal but practical)
        // Let's just fetch "General" alerts that might be filtered in View or here.
        
        // Count Pending Loans
        $this->db->query("SELECT COUNT(*) as count FROM loans WHERE status = 'pending'");
        $pending = $this->db->single();
        if ($pending->count > 0) {
            $alerts[] = [
                'type' => 'warning',
                'icon' => 'fas fa-clipboard-list',
                'message' => $pending->count . ' loans pending approval',
                'date' => date('Y-m-d')
            ];
        }

        // Count Overdue Loans
        $this->db->query("SELECT COUNT(*) as count FROM loans WHERE status = 'overdue'");
        $overdue = $this->db->single();
        if ($overdue->count > 0) {
            $alerts[] = [
                'type' => 'danger',
                'icon' => 'fas fa-exclamation-triangle',
                'message' => $overdue->count . ' loans are overdue',
                'date' => date('Y-m-d')
            ];
        }

        // Count Loans Due Today
        $today = date('Y-m-d');
        $this->db->query("SELECT COUNT(*) as count FROM loans WHERE status = 'active' AND DATE(end_date) <= :today");
        $this->db->bind(':today', $today);
        $due = $this->db->single();
        if ($due->count > 0) {
            $alerts[] = [
                'type' => 'info',
                'icon' => 'fas fa-calendar-check',
                'message' => $due->count . ' loans due for completion',
                'date' => date('Y-m-d')
            ];
        }

        return $alerts;
    }

    public function updateLoan($data) {
        // Get current loan to check if amount changed
        $loan = $this->getLoanById($data['id']);
        
        if($loan->amount != $data['amount']){
            // Recalculate
             $amount = (float)$data['amount'];
             $duration = 30; // Fixed
             $interest_rate = 0.20;
             
             $interest = $amount * $interest_rate;
             $total_payable = $amount + $interest;
             $daily_payable = $total_payable / $duration;
             
             // Get existing repayments sum
             $this->db->query('SELECT SUM(amount) as total_paid FROM loan_repayments WHERE loan_id = :id');
             $this->db->bind(':id', $data['id']);
             $result = $this->db->single();
             $total_paid = $result->total_paid ?? 0;

             $balance = $total_payable - $total_paid;
             if($balance < 0) $balance = 0; // Prevent negative balance

             $this->db->query('UPDATE loans SET amount = :amount, interest = :interest, total_payable = :total, daily_payable = :daily, balance = :balance, status = :status WHERE id = :id');
             $this->db->bind(':amount', $amount);
             $this->db->bind(':interest', $interest);
             $this->db->bind(':total', $total_payable);
             $this->db->bind(':daily', $daily_payable);
             $this->db->bind(':balance', $balance);
             $this->db->bind(':status', $data['status']);
             $this->db->bind(':id', $data['id']);
             
        } else {
            // Just status update
             $this->db->query('UPDATE loans SET status = :status WHERE id = :id');
             $this->db->bind(':status', $data['status']);
             $this->db->bind(':id', $data['id']);
        }

        return $this->db->execute();
    }

    public function deleteLoan($id) {
        // Delete repayments first
        $this->db->query('DELETE FROM loan_repayments WHERE loan_id = :id');
        $this->db->bind(':id', $id);
        $this->db->execute();

        $this->db->query('DELETE FROM loans WHERE id = :id');
        $this->db->bind(':id', $id);
        return $this->db->execute();
    }
}
