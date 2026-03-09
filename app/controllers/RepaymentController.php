<?php
class RepaymentController extends Controller {
    public function __construct() {
        Auth::requireLogin();
        $this->repaymentModel = $this->model('Repayment');
        $this->loanModel = $this->model('Loan');
    }

    public function add($loan_id) {
        $loan = $this->loanModel->getLoanById($loan_id);
        
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_STRING);
            
            $amount = trim($_POST['amount']);
            $date = trim($_POST['date']);
            
            // If date is empty, default to now. If provided, append current time to keep precision if needed, 
            // but usually for manual entry, we might just set time to 00:00:00 or current time.
            // Let's use the provided date with current time or just the date. 
            // Since it's a datetime column likely, we should format it.
            if(empty($date)){
                $paid_at = date('Y-m-d H:i:s');
            } else {
                $paid_at = date('Y-m-d H:i:s', strtotime($date . ' ' . date('H:i:s')));
            }
            
            if($amount > 0 && $amount <= $loan->balance) {
                $data = [
                    'loan_id' => $loan_id,
                    'amount' => $amount,
                    'collected_by' => Session::get('user_id'),
                    'paid_at' => $paid_at
                ];
                
                if($this->repaymentModel->addRepayment($data)){
                    // Update Loan Balance
                    $this->loanModel->updateBalance($loan_id, $amount);
                    Session::flash('repayment_message', 'Repayment Recorded');
                    $this->redirect('loan/show/' . $loan_id); 
                }
            } else {
                // Error
                 Session::flash('repayment_message', 'Invalid Amount', 'alert alert-danger');
                 $this->redirect('repayment/add/'.$loan_id);
            }
        } else {
            $data = [
                'loan' => $loan
            ];
            $this->view('repayments/add', $data);
        }
    }
}
