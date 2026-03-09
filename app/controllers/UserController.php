<?php
class UserController extends Controller {
    public function __construct() {
        Auth::requireLogin();
        // Only Super Admin can manage users
        Auth::requireRole(['super_admin']);
        
        $this->userModel = $this->model('User');
    }

    public function index() {
        $users = $this->userModel->getUsers();
        
        $data = [
            'users' => $users
        ];

        $this->view('users/index', $data);
    }

    public function add() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_STRING);

            $data = [
                'name' => trim($_POST['name']),
                'email' => trim($_POST['email']),
                'password' => trim($_POST['password']),
                'confirm_password' => trim($_POST['confirm_password']),
                'role' => trim($_POST['role']),
                'name_err' => '',
                'email_err' => '',
                'password_err' => '',
                'confirm_password_err' => '',
                'role_err' => ''
            ];

            // Validate Name
            if (empty($data['name'])) {
                $data['name_err'] = 'Please enter name';
            }

            // Validate Email
            if (empty($data['email'])) {
                $data['email_err'] = 'Please enter email';
            } else {
                if ($this->userModel->findUserByEmail($data['email'])) {
                    $data['email_err'] = 'Email is already taken';
                }
            }

            // Validate Password
            if (empty($data['password'])) {
                $data['password_err'] = 'Please enter password';
            } elseif (strlen($data['password']) < 6) {
                $data['password_err'] = 'Password must be at least 6 characters';
            }

            // Validate Confirm Password
            if (empty($data['confirm_password'])) {
                $data['confirm_password_err'] = 'Please confirm password';
            } else {
                if ($data['password'] != $data['confirm_password']) {
                    $data['confirm_password_err'] = 'Passwords do not match';
                }
            }

            // Validate Role
            if (empty($data['role'])) {
                $data['role_err'] = 'Please select a role';
            }

            // Make sure errors are empty
            if (empty($data['email_err']) && empty($data['name_err']) && empty($data['password_err']) && empty($data['confirm_password_err']) && empty($data['role_err'])) {
                // Hash Password
                $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);

                // Register User
                if ($this->userModel->register($data)) {
                    Session::flash('user_message', 'User Added Successfully');
                    $this->redirect('user');
                } else {
                    die('Something went wrong');
                }
            } else {
                // Load view with errors
                $this->view('users/add', $data);
            }

        } else {
            $data = [
                'name' => '',
                'email' => '',
                'password' => '',
                'confirm_password' => '',
                'role' => '',
                'name_err' => '',
                'email_err' => '',
                'password_err' => '',
                'confirm_password_err' => '',
                'role_err' => ''
            ];

            $this->view('users/add', $data);
        }
    }

    public function edit($id) {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_STRING);

            $data = [
                'id' => $id,
                'name' => trim($_POST['name']),
                'email' => trim($_POST['email']),
                'role' => trim($_POST['role']),
                'name_err' => '',
                'email_err' => '',
                'role_err' => ''
            ];

            // Validate Name
            if (empty($data['name'])) {
                $data['name_err'] = 'Please enter name';
            }

            // Validate Email
            if (empty($data['email'])) {
                $data['email_err'] = 'Please enter email';
            } 

            // Validate Role
            if (empty($data['role'])) {
                $data['role_err'] = 'Please select a role';
            }

            if (empty($data['email_err']) && empty($data['name_err']) && empty($data['role_err'])) {
                if ($this->userModel->updateUser($data)) {
                    Session::flash('user_message', 'User Updated Successfully');
                    $this->redirect('user');
                } else {
                    die('Something went wrong');
                }
            } else {
                $this->view('users/edit', $data);
            }

        } else {
            $user = $this->userModel->getUserById($id);

            // Check if user exists
            if (!$user) {
                redirect('user');
            }

            $data = [
                'id' => $id,
                'name' => $user->full_name,
                'email' => $user->email,
                'role' => $user->role,
                'name_err' => '',
                'email_err' => '',
                'role_err' => ''
            ];

            $this->view('users/edit', $data);
        }
    }

    public function delete($id) {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            if ($this->userModel->deleteUser($id)) {
                Session::flash('user_message', 'User Removed');
                $this->redirect('user');
            } else {
                die('Something went wrong');
            }
        } else {
            redirect('user');
        }
    }
}
