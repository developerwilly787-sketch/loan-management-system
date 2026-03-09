<?php require APPROOT . '/views/layouts/header.php'; ?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Edit Borrower</h1>
    <a href="<?php echo URLROOT; ?>/borrower" class="btn btn-sm btn-secondary shadow-sm">
        <i class="fas fa-arrow-left fa-sm text-white-50"></i> Back to List
    </a>
</div>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Edit Borrower Information</h6>
            </div>
            <div class="card-body">
                <form action="<?php echo URLROOT; ?>/borrower/edit/<?php echo $data['id']; ?>" method="post">
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label font-weight-bold text-gray-700">Full Name</label>
                                <input type="text" name="name" class="form-control <?php echo (!empty($data['name_err'])) ? 'is-invalid' : ''; ?>" value="<?php echo $data['name']; ?>">
                                <div class="invalid-feedback"><?php echo $data['name_err']; ?></div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label font-weight-bold text-gray-700">National ID / NIDA</label>
                                <input type="text" name="national_id" class="form-control <?php echo (!empty($data['national_id_err'])) ? 'is-invalid' : ''; ?>" value="<?php echo $data['national_id']; ?>">
                                <div class="invalid-feedback"><?php echo $data['national_id_err']; ?></div>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label font-weight-bold text-gray-700">Phone Number</label>
                        <input type="text" name="phone" class="form-control <?php echo (!empty($data['phone_err'])) ? 'is-invalid' : ''; ?>" value="<?php echo $data['phone']; ?>">
                         <div class="invalid-feedback"><?php echo $data['phone_err']; ?></div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label font-weight-bold text-gray-700">Residential Address</label>
                        <textarea name="address" class="form-control <?php echo (!empty($data['address_err'])) ? 'is-invalid' : ''; ?>" rows="3"><?php echo $data['address']; ?></textarea>
                         <div class="invalid-feedback"><?php echo $data['address_err']; ?></div>
                    </div>

                    <hr>
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i> Update Borrower
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?php require APPROOT . '/views/layouts/footer.php'; ?>
