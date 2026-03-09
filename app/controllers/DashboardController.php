<?php
class DashboardController extends Controller {
    public function __construct() {
        Auth::requireLogin();
        $this->loanModel = $this->model('Loan');
        $this->userModel = $this->model('User');
        $this->borrowerModel = $this->model('Borrower');
        $this->repaymentModel = $this->model('Repayment');
    }

    public function index() {
        $role = Session::get('user_role');
        
        $data = [
            'role' => $role
        ];

        // Load different dashboards based on role
        if ($role == 'super_admin') {
            // Get global stats
            $data['total_loans'] = count($this->loanModel->getLoans());
            $data['total_borrowers'] = count($this->borrowerModel->getBorrowers());
            $data['total_agents'] = count($this->userModel->getUsers()); // Filter logic needed usually
            $data['total_repaid_today'] = $this->repaymentModel->getTotalRepaymentsToday();
            $data['total_repaid_all_time'] = $this->repaymentModel->getTotalRepayments();
            
            $this->view('dashboard/super_admin', $data);
        } elseif ($role == 'admin') {
            $data['total_loans'] = count($this->loanModel->getLoans());
            $this->view('dashboard/admin', $data);
        } elseif ($role == 'agent') {
            $data['my_loans'] = count($this->loanModel->getLoansByAgent(Session::get('user_id')));
            $this->view('dashboard/agent', $data);
        } else {
            // Borrower or unknown
            $this->view('dashboard/index', $data);
        }
    }
}
