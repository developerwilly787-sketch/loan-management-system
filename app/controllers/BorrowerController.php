<?php
class BorrowerController extends Controller {
    public function __construct() {
        Auth::requireLogin();
        $this->borrowerModel = $this->model('Borrower');
        $this->userModel = $this->model('User');
        $this->loanModel = $this->model('Loan');
    }

    public function index() {
        if(Session::get('user_role') == 'agent'){
            $borrowers = $this->borrowerModel->getBorrowersByAgent(Session::get('user_id'));
        } else {
            $borrowers = $this->borrowerModel->getBorrowers();
        }
        
        $data = [
            'borrowers' => $borrowers
        ];

        $this->view('borrowers/index', $data);
    }

    public function add() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            // Sanitize
            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_STRING);

            $data = [
                'name' => trim($_POST['name']),
                'national_id' => trim($_POST['national_id']),
                'phone' => trim($_POST['phone']),
                'address' => trim($_POST['address']),
                'agent_id' => Session::get('user_id'), // Assign to current agent (or admin assigning agent)
                'name_err' => '',
                'national_id_err' => ''
            ];
            
            // If admin is adding, they might select an agent, but for simplicity assume current user or default
            if(Session::get('user_role') != 'agent' && !empty($_POST['agent_id'])){
                $data['agent_id'] = $_POST['agent_id'];
            }

            // Validate
            if (empty($data['name'])) {
                $data['name_err'] = 'Please enter name';
            }
            if (empty($data['national_id'])) {
                $data['national_id_err'] = 'Please enter National ID';
            } else {
                if ($this->borrowerModel->getBorrowerByNationalId($data['national_id'])) {
                    $data['national_id_err'] = 'National ID already exists';
                }
            }

            if (empty($data['name_err']) && empty($data['national_id_err'])) {
                if ($this->borrowerModel->addBorrower($data)) {
                    Session::flash('borrower_message', 'Borrower Added');
                    $this->redirect('borrower');
                } else {
                    die('Something went wrong');
                }
            } else {
                $this->view('borrowers/add', $data);
            }
        } else {
            $data = [
                'name' => '',
                'national_id' => '',
                'phone' => '',
                'address' => ''
            ];
            
            // If admin, pass agents list
            if(Session::get('user_role') != 'agent'){
                $data['agents'] = $this->userModel->getUsers(); // Filter for agents ideally
            }

            $this->view('borrowers/add', $data);
        }
    }

    public function edit($id) {
        // Ensure Admin or Super Admin
        Auth::requireRole(['admin', 'super_admin']);

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_STRING);

            $data = [
                'id' => $id,
                'name' => trim($_POST['name']),
                'national_id' => trim($_POST['national_id']),
                'phone' => trim($_POST['phone']),
                'address' => trim($_POST['address']),
                'name_err' => '',
                'national_id_err' => ''
            ];

            if (empty($data['name'])) {
                $data['name_err'] = 'Please enter name';
            }
            if (empty($data['national_id'])) {
                $data['national_id_err'] = 'Please enter National ID';
            }

            if (empty($data['name_err']) && empty($data['national_id_err'])) {
                if ($this->borrowerModel->updateBorrower($data)) {
                    Session::flash('borrower_message', 'Borrower Updated');
                    $this->redirect('borrower');
                } else {
                    die('Something went wrong');
                }
            } else {
                $this->view('borrowers/edit', $data);
            }
        } else {
            $borrower = $this->borrowerModel->getBorrowerById($id);
            if(!$borrower) redirect('borrower');

            $data = [
                'id' => $id,
                'name' => $borrower->full_name,
                'national_id' => $borrower->national_id,
                'phone' => $borrower->phone,
                'address' => $borrower->address,
                'name_err' => '',
                'national_id_err' => ''
            ];

            $this->view('borrowers/edit', $data);
        }
    }

    public function delete($id) {
        Auth::requireRole(['admin', 'super_admin']);
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            // Check for existing loans
            if($this->loanModel->getLoansByBorrowerCount($id) > 0){
                Session::flash('borrower_message', 'Cannot delete borrower with existing loans. Delete loans first.', 'alert alert-danger');
                $this->redirect('borrower');
                return;
            }

            if ($this->borrowerModel->deleteBorrower($id)) {
                Session::flash('borrower_message', 'Borrower Removed');
                $this->redirect('borrower');
            } else {
                die('Something went wrong');
            }
        } else {
            $this->redirect('borrower');
        }
    }
}
