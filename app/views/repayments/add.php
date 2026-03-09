<?php require APPROOT . '/views/layouts/header.php'; ?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Record Repayment</h1>
    <a href="<?php echo URLROOT; ?>/loan/show/<?php echo $data['loan']->id; ?>" class="btn btn-sm btn-secondary shadow-sm">
        <i class="fas fa-arrow-left fa-sm text-white-50"></i> Back to Loan Details
    </a>
</div>

<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Payment Details</h6>
            </div>
            <div class="card-body">
                <div class="alert alert-info border-left-info" role="alert">
                    <div class="row align-items-center">
                        <div class="col-auto">
                            <i class="fas fa-info-circle fa-2x text-info"></i>
                        </div>
                        <div class="col">
                            <div class="small font-weight-bold">Loan Reference: #<?php echo $data['loan']->loan_reference; ?></div>
                            <div class="h6 mb-0 font-weight-bold">Balance: <?php echo number_format($data['loan']->balance); ?> TZS</div>
                        </div>
                    </div>
                </div>
                
                <?php Session::flash('repayment_message'); ?>
                
                <form action="<?php echo URLROOT; ?>/repayment/add/<?php echo $data['loan']->id; ?>" method="post">
                    
                    <div class="form-group mb-3">
                        <label class="small mb-1 font-weight-bold text-gray-700">Payment Date</label>
                        <input type="date" name="date" class="form-control" value="<?php echo date('Y-m-d'); ?>" max="<?php echo date('Y-m-d'); ?>">
                        <small class="form-text text-muted">Date when the payment was collected.</small>
                    </div>

                    <div class="form-group mb-4">
                        <label class="small mb-1 font-weight-bold text-gray-700">Amount Collected (TZS)</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-0">TZS</span>
                            <input type="number" name="amount" class="form-control font-weight-bold text-success" max="<?php echo $data['loan']->balance; ?>" placeholder="Enter amount" required autofocus>
                        </div>
                        <small class="form-text text-muted">Daily expectation: <?php echo number_format($data['loan']->daily_payable); ?> TZS</small>
                    </div>
                    
                    <hr>
                    <button type="submit" class="btn btn-success btn-block w-100">
                        <i class="fas fa-save me-2"></i> Confirm Payment
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
<?php require APPROOT . '/views/layouts/footer.php'; ?>
