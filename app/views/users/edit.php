<?php require APPROOT . '/views/layouts/header.php'; ?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Edit User</h1>
    <a href="<?php echo URLROOT; ?>/user" class="btn btn-sm btn-secondary shadow-sm">
        <i class="fas fa-arrow-left fa-sm text-white-50"></i> Back to List
    </a>
</div>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">User Information</h6>
            </div>
            <div class="card-body">
                <form action="<?php echo URLROOT; ?>/user/edit/<?php echo $data['id']; ?>" method="post">
                    <div class="mb-3">
                        <label class="form-label font-weight-bold text-gray-700">Full Name</label>
                        <input type="text" name="name" class="form-control <?php echo (!empty($data['name_err'])) ? 'is-invalid' : ''; ?>" value="<?php echo $data['name']; ?>">
                        <div class="invalid-feedback"><?php echo $data['name_err']; ?></div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label font-weight-bold text-gray-700">Email Address</label>
                        <input type="email" name="email" class="form-control <?php echo (!empty($data['email_err'])) ? 'is-invalid' : ''; ?>" value="<?php echo $data['email']; ?>">
                        <div class="invalid-feedback"><?php echo $data['email_err']; ?></div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label font-weight-bold text-gray-700">Role</label>
                        <select name="role" class="form-select <?php echo (!empty($data['role_err'])) ? 'is-invalid' : ''; ?>">
                            <option value="">-- Select Role --</option>
                            <option value="admin" <?php echo ($data['role'] == 'admin') ? 'selected' : ''; ?>>Admin</option>
                            <option value="agent" <?php echo ($data['role'] == 'agent') ? 'selected' : ''; ?>>Agent</option>
                            <option value="super_admin" <?php echo ($data['role'] == 'super_admin') ? 'selected' : ''; ?>>Super Admin</option>
                        </select>
                        <div class="invalid-feedback"><?php echo $data['role_err']; ?></div>
                    </div>
                    
                    <hr>
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i> Update User
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?php require APPROOT . '/views/layouts/footer.php'; ?>
