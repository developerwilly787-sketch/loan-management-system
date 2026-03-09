<?php require APPROOT . '/views/layouts/header.php'; ?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">System Reports</h1>
    <a href="<?php echo URLROOT; ?>/report/performance" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm">
        <i class="fas fa-chart-line fa-sm text-white-50"></i> Agent Performance
    </a>
</div>

<div class="row">
    <!-- Loans Report -->
    <div class="col-xl-4 col-md-6 mb-4">
        <div class="card border-left-primary shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center mb-3">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Loans Report</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">Export Loans</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-file-invoice-dollar fa-2x text-gray-300"></i>
                    </div>
                </div>
                
                <form action="<?php echo URLROOT; ?>/report/export_loans" method="GET">
                    <div class="form-group mb-2">
                        <label class="small text-gray-600">From:</label>
                        <input type="date" name="start_date" class="form-control form-control-sm">
                    </div>
                    <div class="form-group mb-3">
                        <label class="small text-gray-600">To:</label>
                        <input type="date" name="end_date" class="form-control form-control-sm">
                    </div>
                    <button type="submit" class="btn btn-primary btn-sm btn-block shadow-sm">
                        <i class="fas fa-download fa-sm text-white-50"></i> Download CSV
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Repayments Report -->
    <div class="col-xl-4 col-md-6 mb-4">
        <div class="card border-left-success shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center mb-3">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Repayments Report</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">Export Payments</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-hand-holding-usd fa-2x text-gray-300"></i>
                    </div>
                </div>

                <form action="<?php echo URLROOT; ?>/report/export_repayments" method="GET">
                    <div class="form-group mb-2">
                        <label class="small text-gray-600">From:</label>
                        <input type="date" name="start_date" class="form-control form-control-sm">
                    </div>
                    <div class="form-group mb-3">
                        <label class="small text-gray-600">To:</label>
                        <input type="date" name="end_date" class="form-control form-control-sm">
                    </div>
                    <button type="submit" class="btn btn-success btn-sm btn-block shadow-sm">
                        <i class="fas fa-download fa-sm text-white-50"></i> Download CSV
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Borrowers Report -->
    <div class="col-xl-4 col-md-6 mb-4">
        <div class="card border-left-info shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center mb-3">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Borrowers Report</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">Export Borrowers</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-users fa-2x text-gray-300"></i>
                    </div>
                </div>
                
                <form action="<?php echo URLROOT; ?>/report/export_borrowers" method="GET">
                    <div class="form-group mb-2">
                        <label class="small text-gray-600">From:</label>
                        <input type="date" name="start_date" class="form-control form-control-sm">
                    </div>
                    <div class="form-group mb-3">
                        <label class="small text-gray-600">To:</label>
                        <input type="date" name="end_date" class="form-control form-control-sm">
                    </div>
                    <button type="submit" class="btn btn-info btn-sm btn-block shadow-sm text-white">
                        <i class="fas fa-download fa-sm text-white-50"></i> Download CSV
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require APPROOT . '/views/layouts/footer.php'; ?>
