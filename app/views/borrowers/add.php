<?php require APPROOT . '/views/layouts/header.php'; ?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Register New Borrower</h1>
    <a href="<?php echo URLROOT; ?>/borrower" class="btn btn-sm btn-secondary shadow-sm">
        <i class="fas fa-arrow-left fa-sm text-white-50"></i> Back to List
    </a>
</div>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Borrower Information</h6>
            </div>
            <div class="card-body">
                <form action="<?php echo URLROOT; ?>/borrower/add" method="post">
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label class="small mb-1 font-weight-bold text-gray-700">Full Name</label>
                                <input type="text" name="name" class="form-control <?php echo (!empty($data['name_err'])) ? 'is-invalid' : ''; ?>" value="<?php echo $data['name']; ?>" placeholder="Enter full name">
                                <div class="invalid-feedback"><?php echo $data['name_err']; ?></div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label class="small mb-1 font-weight-bold text-gray-700">National ID / NIDA</label>
                                <input type="text" name="national_id" class="form-control <?php echo (!empty($data['national_id_err'])) ? 'is-invalid' : ''; ?>" value="<?php echo $data['national_id']; ?>" placeholder="Enter National ID">
                                <div class="invalid-feedback"><?php echo $data['national_id_err']; ?></div>
                            </div>
                        </div>
                    </div>

                    <div class="form-group mb-3">
                        <label class="small mb-1 font-weight-bold text-gray-700">Phone Number</label>
                        <input type="text" name="phone" class="form-control" value="<?php echo $data['phone']; ?>" placeholder="e.g. 0712345678">
                    </div>

                    <div class="form-group mb-3">
                        <label class="small mb-1 font-weight-bold text-gray-700">Residential Address</label>
                        <textarea name="address" class="form-control" rows="3" placeholder="Enter physical address"><?php echo $data['address']; ?></textarea>
                    </div>

                    <?php if(isset($data['agents'])) : ?>
                    <div class="form-group mb-4">
                        <label class="small mb-1 font-weight-bold text-gray-700">Assign Agent</label>
                        <select name="agent_id" class="form-select">
                            <?php foreach($data['agents'] as $agent) : ?>
                                <option value="<?php echo $agent->id; ?>"><?php echo $agent->full_name; ?> (<?php echo $agent->role; ?>)</option>
                            <?php endforeach; ?>
                        </select>
                        <small class="form-text text-muted">Select an agent responsible for this borrower.</small>
                    </div>
                    <?php endif; ?>

                    <hr>
                    <button type="submit" class="btn btn-primary btn-block">
                        <i class="fas fa-save me-2"></i> Register Borrower
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
<?php require APPROOT . '/views/layouts/footer.php'; ?>
