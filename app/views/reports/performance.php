<?php require APPROOT . '/views/layouts/header.php'; ?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Agent Performance</h1>
    <a href="<?php echo URLROOT; ?>/report" class="d-none d-sm-inline-block btn btn-sm btn-secondary shadow-sm">
        <i class="fas fa-arrow-left fa-sm text-white-50"></i> Back to Reports
    </a>
</div>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Agents Performance Overview</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>Agent Name</th>
                        <th>Email</th>
                        <th>Loans Issued (Count)</th>
                        <th>Total Loan Amount</th>
                        <th>Total Collected</th>
                        <th>Performance Ratio</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($data['agents'] as $agent): ?>
                    <tr>
                        <td><?php echo $agent['name']; ?></td>
                        <td><?php echo $agent['email']; ?></td>
                        <td><?php echo $agent['loans_count']; ?></td>
                        <td><?php echo number_format($agent['loans_amount'], 2); ?> TZS</td>
                        <td><?php echo number_format($agent['collected_amount'], 2); ?> TZS</td>
                        <td>
                            <?php 
                                $ratio = 0;
                                if($agent['loans_amount'] > 0) {
                                    $ratio = ($agent['collected_amount'] / $agent['loans_amount']) * 100;
                                }
                                $color = 'danger';
                                if($ratio >= 50) $color = 'warning';
                                if($ratio >= 80) $color = 'success';
                            ?>
                            <div class="progress mb-2">
                                <div class="progress-bar bg-<?php echo $color; ?>" role="progressbar" style="width: <?php echo $ratio; ?>%" aria-valuenow="<?php echo $ratio; ?>" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                            <small class="font-weight-bold text-<?php echo $color; ?>"><?php echo number_format($ratio, 1); ?>%</small>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require APPROOT . '/views/layouts/footer.php'; ?>
