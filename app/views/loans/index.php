<?php require APPROOT . '/views/layouts/header.php'; ?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Loans Management</h1>
    <a href="<?php echo URLROOT; ?>/loan/add" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm">
        <i class="fas fa-plus fa-sm text-white-50"></i> New Application
    </a>
</div>

<?php Session::flash('loan_message'); ?>
<?php Session::flash('repayment_message'); ?>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">All Loans List</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>Ref</th>
                        <th>Borrower</th>
                        <th>Amount</th>
                        <th>Balance</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($data['loans'] as $loan) : ?>
                    <tr>
                        <td>
                            <a href="<?php echo URLROOT; ?>/loan/show/<?php echo $loan->loanId; ?>" class="font-weight-bold text-primary">
                                <?php echo $loan->loan_reference; ?>
                            </a>
                        </td>
                        <td>
                            <div class="text-gray-800 fw-bold"><?php echo $loan->borrowerName; ?></div>
                        </td>
                        <td><?php echo number_format($loan->total_payable); ?> TZS</td>
                        <td class="<?php echo ($loan->balance > 0) ? 'text-danger fw-bold' : 'text-success fw-bold'; ?>">
                            <?php echo number_format($loan->balance); ?> TZS
                        </td>
                        <td>
                            <?php
                            $badgeClass = 'bg-secondary';
                            if($loan->status == 'active') $badgeClass = 'bg-primary';
                            if($loan->status == 'completed') $badgeClass = 'bg-success';
                            if($loan->status == 'overdue') $badgeClass = 'bg-danger';
                            if($loan->status == 'pending') $badgeClass = 'bg-warning text-dark';
                            ?>
                            <span class="badge <?php echo $badgeClass; ?>"><?php echo ucfirst($loan->status); ?></span>
                        </td>
                        <td><?php echo date('d M Y', strtotime($loan->created_at)); ?></td>
                        <td>
                            <div class="btn-group" role="group">
                                <?php if($loan->status == 'pending' && (Session::get('user_role') == 'super_admin' || Session::get('user_role') == 'admin')) : ?>
                                    <a href="<?php echo URLROOT; ?>/loan/approve/<?php echo $loan->loanId; ?>" class="btn btn-sm btn-success" title="Approve">
                                        <i class="fas fa-check"></i>
                                    </a>
                                    <a href="<?php echo URLROOT; ?>/loan/reject/<?php echo $loan->loanId; ?>" class="btn btn-sm btn-danger" title="Reject">
                                        <i class="fas fa-times"></i>
                                    </a>
                                <?php endif; ?>
                                
                                <?php if($loan->status == 'active' || $loan->status == 'overdue') : ?>
                                    <a href="<?php echo URLROOT; ?>/repayment/add/<?php echo $loan->loanId; ?>" class="btn btn-sm btn-info text-white" title="Add Repayment">
                                        <i class="fas fa-hand-holding-usd"></i>
                                    </a>
                                <?php endif; ?>
                                <a href="<?php echo URLROOT; ?>/loan/show/<?php echo $loan->loanId; ?>" class="btn btn-sm btn-light border" title="View Details">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <?php if(Session::get('user_role') == 'super_admin' || Session::get('user_role') == 'admin'): ?>
                                    <a href="<?php echo URLROOT; ?>/loan/edit/<?php echo $loan->loanId; ?>" class="btn btn-sm btn-primary" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="<?php echo URLROOT; ?>/loan/delete/<?php echo $loan->loanId; ?>" method="post" class="d-inline">
                                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure? This will delete the loan and all its repayments.');" title="Delete">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php if(empty($data['loans'])): ?>
            <div class="text-center py-4">
                <img src="https://illustrations.popsy.co/gray/question-mark.svg" style="height: 150px; opacity: 0.5;">
                <p class="text-muted mt-3">No loans found.</p>
            </div>
        <?php endif; ?>
    </div>
</div>
<?php require APPROOT . '/views/layouts/footer.php'; ?>
