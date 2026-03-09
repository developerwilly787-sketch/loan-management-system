<?php
class LoanController extends Controller {
    public function __construct() {
        Auth::requireLogin();
        $this->loanModel = $this->model('Loan');
        $this->borrowerModel = $this->model('Borrower');
        $this->repaymentModel = $this->model('Repayment');
    }

    public function index() {
        if(Session::get('user_role') == 'agent'){
            $loans = $this->loanModel->getLoansByAgent(Session::get('user_id'));
        } else {
            $loans = $this->loanModel->getLoans();
        }
        
        $data = [
            'loans' => $loans
        ];

        $this->view('loans/index', $data);
    }

    public function add() {
        // Only Agent can create loan application usually, but let's allow admins too
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_STRING);
            
            $data = [
                'borrower_id' => trim($_POST['borrower_id']),
                'amount' => trim($_POST['amount']),
                'agent_id' => Session::get('user_id'),
                'err' => '',
                'amount_err' => ''
            ];
            
            if(empty($data['borrower_id'])){
                $data['err'] = 'Please select a borrower';
            } else {
                // Check eligibility
                if($this->loanModel->hasActiveLoan($data['borrower_id'])){
                    $data['err'] = 'This borrower already has an active or pending loan. Please complete the current loan first.';
                }
            }

            if(empty($data['amount'])){
                $data['amount_err'] = 'Please enter loan amount';
            } elseif(!is_numeric($data['amount']) || $data['amount'] <= 0){
                $data['amount_err'] = 'Please enter a valid amount';
            }

            if(empty($data['err']) && empty($data['amount_err'])){
                if($this->loanModel->addLoan($data)){
                    Session::flash('loan_message', 'Loan Application Created');
                    $this->redirect('loan');
                } else {
                    die('Something went wrong');
                }
            } else {
                // Get borrowers again for dropdown
                if(Session::get('user_role') == 'agent'){
                    $data['borrowers'] = $this->borrowerModel->getBorrowersByAgent(Session::get('user_id'));
                } else {
                    $data['borrowers'] = $this->borrowerModel->getBorrowers();
                }
                $this->view('loans/add', $data);
            }

        } else {
            // Get borrowers for dropdown
            if(Session::get('user_role') == 'agent'){
                $borrowers = $this->borrowerModel->getBorrowersByAgent(Session::get('user_id'));
            } else {
                $borrowers = $this->borrowerModel->getBorrowers();
            }

            $data = [
                'borrowers' => $borrowers,
                'amount' => '',
                'amount_err' => '',
                'err' => ''
            ];
            $this->view('loans/add', $data);
        }
    }
    
    // Admin/Manager action
    public function approve($id) {
        Auth::requireRole(['super_admin', 'admin']);
        if($this->loanModel->updateStatus($id, 'active')){ // Directly active for simplicity, or 'approved' then 'active'
             Session::flash('loan_message', 'Loan Approved and Activated');
             $this->redirect('loan');
        }
    }
    
    public function reject($id) {
        Auth::requireRole(['super_admin', 'admin']);
        if($this->loanModel->updateStatus($id, 'rejected')){
             Session::flash('loan_message', 'Loan Rejected');
             $this->redirect('loan');
        }
    }

    public function show($id) {
        $loan = $this->loanModel->getLoanById($id);
        $borrower = $this->borrowerModel->getBorrowerById($loan->borrower_id);
        $repayments = $this->repaymentModel->getRepaymentsByLoanId($id);
        
        // Simple security check: Agents can only view their own loans
        if(Session::get('user_role') == 'agent' && $loan->agent_id != Session::get('user_id')){
            die('Unauthorized');
        }

        $data = [
            'loan' => $loan,
            'borrower' => $borrower,
            'repayments' => $repayments
        ];

        $this->view('loans/show', $data);
    }

    public function edit($id) {
        Auth::requireRole(['super_admin', 'admin']);
        
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_STRING);

            $data = [
                'id' => $id,
                'amount' => trim($_POST['amount']),
                'status' => trim($_POST['status']),
                'amount_err' => ''
            ];

            if (empty($data['amount'])) {
                $data['amount_err'] = 'Please enter amount';
            } elseif(!is_numeric($data['amount']) || $data['amount'] <= 0){
                $data['amount_err'] = 'Please enter a valid amount';
            }

            if (empty($data['amount_err'])) {
                if ($this->loanModel->updateLoan($data)) {
                    Session::flash('loan_message', 'Loan Updated');
                    $this->redirect('loan');
                } else {
                    die('Something went wrong');
                }
            } else {
                $this->view('loans/edit', $data);
            }
        } else {
            $loan = $this->loanModel->getLoanById($id);
            if(!$loan) redirect('loan');

            $data = [
                'id' => $id,
                'amount' => $loan->amount,
                'status' => $loan->status,
                'amount_err' => ''
            ];

            $this->view('loans/edit', $data);
        }
    }

    public function delete($id) {
        Auth::requireRole(['super_admin', 'admin']);
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            if ($this->loanModel->deleteLoan($id)) {
                Session::flash('loan_message', 'Loan Deleted');
                $this->redirect('loan');
            } else {
                die('Something went wrong');
            }
        } else {
            redirect('loan');
        }
    }
}
