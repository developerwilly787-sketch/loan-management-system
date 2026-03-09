<?php require APPROOT . '/views/layouts/header.php'; ?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">New Loan Application</h1>
    <a href="<?php echo URLROOT; ?>/loan" class="btn btn-sm btn-secondary shadow-sm">
        <i class="fas fa-arrow-left fa-sm text-white-50"></i> Back to List
    </a>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Application Details</h6>
            </div>
            <div class="card-body">
                <form action="<?php echo URLROOT; ?>/loan/add" method="post" id="loanForm">
                    
                    <div class="form-group mb-4">
                        <label class="small mb-1 font-weight-bold text-gray-700">Select Borrower</label>
                        <select name="borrower_id" class="form-select <?php echo (!empty($data['err'])) ? 'is-invalid' : ''; ?>">
                            <option value="">-- Choose a Borrower --</option>
                            <?php foreach($data['borrowers'] as $borrower) : ?>
                                <option value="<?php echo $borrower->id; ?>"><?php echo $borrower->full_name; ?> (ID: <?php echo $borrower->national_id; ?>)</option>
                            <?php endforeach; ?>
                        </select>
                        <div class="invalid-feedback"><?php echo $data['err']; ?></div>
                    </div>

                    <div class="form-group mb-4">
                        <label class="small mb-1 font-weight-bold text-gray-700">Loan Amount (TZS)</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-0">TZS</span>
                            <input type="number" name="amount" id="amount" class="form-control <?php echo (!empty($data['amount_err'])) ? 'is-invalid' : ''; ?>" value="<?php echo $data['amount']; ?>" placeholder="e.g. 50000" min="1000">
                        </div>
                        <div class="invalid-feedback d-block"><?php echo $data['amount_err']; ?></div>
                        <small class="form-text text-muted">Minimum amount is TZS 1,000.</small>
                    </div>

                    <div class="alert alert-warning border-left-warning" role="alert">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-exclamation-triangle fa-2x text-warning mr-3"></i>
                            <div>
                                <strong>Important:</strong> Ensure the borrower has no active loans before proceeding. The system will auto-reject if an active loan exists.
                            </div>
                        </div>
                    </div>

                    <hr>
                    <button type="submit" class="btn btn-primary btn-block">
                        <i class="fas fa-paper-plane me-2"></i> Submit Application
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-success">Loan Calculator Preview</h6>
            </div>
            <div class="card-body bg-light">
                <div class="mb-3">
                    <label class="small text-uppercase text-gray-600 font-weight-bold">Duration</label>
                    <div class="h5 font-weight-bold text-gray-800">30 Days</div>
                </div>
                <div class="mb-3">
                    <label class="small text-uppercase text-gray-600 font-weight-bold">Interest Rate</label>
                    <div class="h5 font-weight-bold text-gray-800">20% (Flat)</div>
                </div>
                <hr>
                <div class="mb-3">
                    <label class="small text-uppercase text-gray-600 font-weight-bold">Principal Amount</label>
                    <div class="h5 font-weight-bold text-primary" id="previewPrincipal">0 TZS</div>
                </div>
                <div class="mb-3">
                    <label class="small text-uppercase text-gray-600 font-weight-bold">Interest Amount</label>
                    <div class="h5 font-weight-bold text-warning" id="previewInterest">0 TZS</div>
                </div>
                <div class="mb-3">
                    <label class="small text-uppercase text-gray-600 font-weight-bold">Total Payable</label>
                    <div class="h4 font-weight-bold text-success" id="previewTotal">0 TZS</div>
                </div>
                <div class="p-3 bg-white rounded border border-left-info">
                    <label class="small text-uppercase text-info font-weight-bold mb-1">Daily Installment</label>
                    <div class="h3 font-weight-bold text-gray-800 mb-0" id="previewDaily">0 TZS</div>
                    <small class="text-muted">For 30 days</small>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const amountInput = document.getElementById('amount');
        const previewPrincipal = document.getElementById('previewPrincipal');
        const previewInterest = document.getElementById('previewInterest');
        const previewTotal = document.getElementById('previewTotal');
        const previewDaily = document.getElementById('previewDaily');

        function formatCurrency(num) {
            return new Intl.NumberFormat('en-US', { style: 'currency', currency: 'TZS' }).format(num).replace('TZS', '').trim() + ' TZS';
        }

        function calculate() {
            let amount = parseFloat(amountInput.value) || 0;
            let interest = amount * 0.20;
            let total = amount + interest;
            let daily = total / 30;

            previewPrincipal.textContent = formatCurrency(amount);
            previewInterest.textContent = formatCurrency(interest);
            previewTotal.textContent = formatCurrency(total);
            previewDaily.textContent = formatCurrency(daily);
        }

        amountInput.addEventListener('input', calculate);
        
        // Run once on load in case of edit/error return
        if(amountInput.value) calculate();
    });
</script>

<?php require APPROOT . '/views/layouts/footer.php'; ?>
