<?php require APPROOT . '/views/layouts/header.php'; ?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Edit Loan</h1>
    <a href="<?php echo URLROOT; ?>/loan" class="btn btn-sm btn-secondary shadow-sm">
        <i class="fas fa-arrow-left fa-sm text-white-50"></i> Back to List
    </a>
</div>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Loan Details</h6>
            </div>
            <div class="card-body">
                <div class="alert alert-warning">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    <strong>Warning:</strong> Changing the loan amount will recalculate the interest and reset the loan balance based on the new total payable (minus any existing repayments).
                </div>

                <form action="<?php echo URLROOT; ?>/loan/edit/<?php echo $data['id']; ?>" method="post">
                    <div class="mb-3">
                        <label class="form-label font-weight-bold text-gray-700">Loan Amount (Principal)</label>
                        <div class="input-group">
                            <span class="input-group-text">TZS</span>
                            <input type="number" name="amount" class="form-control <?php echo (!empty($data['amount_err'])) ? 'is-invalid' : ''; ?>" value="<?php echo $data['amount']; ?>">
                            <div class="invalid-feedback"><?php echo $data['amount_err']; ?></div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label font-weight-bold text-gray-700">Status</label>
                        <select name="status" class="form-select">
                            <option value="pending" <?php echo ($data['status'] == 'pending') ? 'selected' : ''; ?>>Pending</option>
                            <option value="active" <?php echo ($data['status'] == 'active') ? 'selected' : ''; ?>>Active</option>
                            <option value="completed" <?php echo ($data['status'] == 'completed') ? 'selected' : ''; ?>>Completed</option>
                            <option value="overdue" <?php echo ($data['status'] == 'overdue') ? 'selected' : ''; ?>>Overdue</option>
                            <option value="rejected" <?php echo ($data['status'] == 'rejected') ? 'selected' : ''; ?>>Rejected</option>
                        </select>
                    </div>

                    <hr>
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i> Update Loan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?php require APPROOT . '/views/layouts/footer.php'; ?>
