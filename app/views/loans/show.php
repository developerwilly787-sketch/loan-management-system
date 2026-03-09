<?php require APPROOT . '/views/layouts/header.php'; ?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Loan Details</h1>
    <a href="<?php echo URLROOT; ?>/loan" class="btn btn-sm btn-secondary shadow-sm">
        <i class="fas fa-arrow-left fa-sm text-white-50"></i> Back to Loans
    </a>
</div>

<div class="row">
    <!-- Borrower Info -->
    <div class="col-md-4 mb-4">
        <div class="card shadow h-100">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Borrower Information</h6>
            </div>
            <div class="card-body">
                <div class="text-center mb-4">
                    <img class="img-profile rounded-circle" src="https://ui-avatars.com/api/?name=<?php echo urlencode($data['borrower']->full_name); ?>&background=random&size=100" alt="Profile">
                </div>
                <h4 class="text-center font-weight-bold text-gray-800 mb-3"><?php echo $data['borrower']->full_name; ?></h4>
                
                <div class="border-bottom pb-2 mb-2">
                    <span class="text-xs font-weight-bold text-uppercase text-muted">National ID</span>
                    <div class="h6 font-weight-bold text-gray-800"><?php echo $data['borrower']->national_id; ?></div>
                </div>
                
                <div class="border-bottom pb-2 mb-2">
                    <span class="text-xs font-weight-bold text-uppercase text-muted">Phone</span>
                    <div class="h6 font-weight-bold text-gray-800"><?php echo $data['borrower']->phone; ?></div>
                </div>
                
                <div class="pb-2">
                    <span class="text-xs font-weight-bold text-uppercase text-muted">Address</span>
                    <div class="h6 font-weight-bold text-gray-800"><?php echo $data['borrower']->address; ?></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Loan Info -->
    <div class="col-md-8 mb-4">
        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                <h6 class="m-0 font-weight-bold text-primary">Loan Reference: #<?php echo $data['loan']->loan_reference; ?></h6>
                <span class="badge <?php echo ($data['loan']->status == 'active') ? 'bg-primary' : (($data['loan']->status == 'completed') ? 'bg-success' : 'bg-secondary'); ?>">
                    <?php echo ucfirst($data['loan']->status); ?>
                </span>
            </div>
            <div class="card-body">
                <div class="row mb-4">
                    <div class="col-md-6 mb-3">
                        <div class="card border-left-primary shadow h-100 py-2">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Principal Amount</div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo number_format($data['loan']->amount); ?> TZS</div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-dollar-sign fa-2x text-gray-300"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="card border-left-success shadow h-100 py-2">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Total Payable</div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo number_format($data['loan']->total_payable); ?> TZS</div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-coins fa-2x text-gray-300"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <p><strong>Interest (20%):</strong> <span class="float-end"><?php echo number_format($data['loan']->interest); ?> TZS</span></p>
                        <p><strong>Duration:</strong> <span class="float-end"><?php echo $data['loan']->duration_days; ?> Days</span></p>
                        <p><strong>Daily Payment:</strong> <span class="float-end fw-bold"><?php echo number_format($data['loan']->daily_payable); ?> TZS</span></p>
                        <p><strong>Application Date:</strong> <span class="float-end"><?php echo date('d M Y', strtotime($data['loan']->created_at)); ?></span></p>
                    </div>
                    <div class="col-md-6">
                        <div class="p-3 bg-light rounded border">
                            <h6 class="font-weight-bold text-gray-800">Repayment Status</h6>
                            <hr class="my-2">
                            <div class="d-flex justify-content-between mb-2">
                                <span>Total Paid:</span>
                                <span class="text-success font-weight-bold"><?php echo number_format($data['loan']->total_payable - $data['loan']->balance); ?> TZS</span>
                            </div>
                            <div class="d-flex justify-content-between mb-3">
                                <span>Balance Due:</span>
                                <span class="text-danger font-weight-bold"><?php echo number_format($data['loan']->balance); ?> TZS</span>
                            </div>
                            
                            <?php if($data['loan']->status == 'active' || $data['loan']->status == 'overdue') : ?>
                                <a href="<?php echo URLROOT; ?>/repayment/add/<?php echo $data['loan']->id; ?>" class="btn btn-primary btn-block w-100">
                                    <i class="fas fa-hand-holding-usd me-1"></i> Record Repayment
                                </a>
                            <?php elseif($data['loan']->status == 'completed'): ?>
                                <div class="alert alert-success py-2 text-center mb-0">
                                    <i class="fas fa-check-circle"></i> Loan Fully Paid
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Repayment History -->
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Repayment History</h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>Date Paid</th>
                                <th>Amount Paid</th>
                                <th>Collected By</th>
                                <th>Receipt</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(!empty($data['repayments'])): ?>
                                <?php foreach($data['repayments'] as $payment) : ?>
                                <tr>
                                    <td><?php echo date('d M Y, h:i A', strtotime($payment->paid_at)); ?></td>
                                    <td class="text-success font-weight-bold"><?php echo number_format($payment->amount); ?> TZS</td>
                                    <td>User #<?php echo $payment->collected_by; ?></td>
                                    <td>
                                        <a href="#" class="btn btn-sm btn-circle btn-light" title="Print Receipt">
                                            <i class="fas fa-print"></i>
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="4" class="text-center text-muted">No repayments recorded yet.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
</div>

<?php require APPROOT . '/views/layouts/footer.php'; ?>