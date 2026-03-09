<?php require APPROOT . '/views/layouts/header.php'; ?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800"><?php echo Lang::get('agent_dashboard'); ?></h1>
    <div class="d-none d-sm-inline-block text-gray-600 small">
        <i class="fas fa-calendar-alt fa-sm"></i> <?php echo date('l, F j, Y'); ?>
    </div>
</div>

<?php Session::flash('login_success'); ?>

<div class="row">
    <!-- My Loans Card Example -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-start-primary shadow h-100 py-2" style="border-left: 5px solid var(--primary-color);">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1"><?php echo Lang::get('my_loans'); ?></div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $data['my_loans']; ?></div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-file-invoice-dollar fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-6 mb-4">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary"><?php echo Lang::get('quick_actions'); ?></h6>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2 d-md-block">
                    <a href="<?php echo URLROOT; ?>/borrower/add" class="btn btn-primary btn-icon-split mb-2">
                        <span class="icon text-white-50">
                            <i class="fas fa-user-plus"></i>
                        </span>
                        <span class="text"><?php echo Lang::get('register_borrower'); ?></span>
                    </a>
                    <a href="<?php echo URLROOT; ?>/loan/add" class="btn btn-success btn-icon-split mb-2">
                        <span class="icon text-white-50">
                            <i class="fas fa-plus-circle"></i>
                        </span>
                        <span class="text"><?php echo Lang::get('new_loan_application'); ?></span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
<?php require APPROOT . '/views/layouts/footer.php'; ?>
