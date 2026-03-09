<?php require APPROOT . '/views/layouts/header.php'; ?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800"><?php echo Lang::get('admin_dashboard'); ?></h1>
</div>

<?php Session::flash('login_success'); ?>

<div class="row">
    <!-- Total Loans Card Example -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-start-primary shadow h-100 py-2" style="border-left: 5px solid var(--primary-color);">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1"><?php echo Lang::get('total_loans'); ?></div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $data['total_loans']; ?></div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-calendar fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-12 mb-4">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary"><?php echo Lang::get('pending_approvals'); ?></h6>
            </div>
            <div class="card-body">
                <p class="text-muted"><?php echo Lang::get('no_pending_approvals'); ?></p>
                <a href="<?php echo URLROOT; ?>/loan" class="btn btn-primary btn-icon-split">
                    <span class="icon text-white-50">
                        <i class="fas fa-arrow-right"></i>
                    </span>
                    <span class="text"><?php echo Lang::get('view_all_loans'); ?></span>
                </a>
            </div>
        </div>
    </div>
</div>

<?php require APPROOT . '/views/layouts/footer.php'; ?>
