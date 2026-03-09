<?php require APPROOT . '/views/layouts/header.php'; ?>

<div class="row mb-4">
    <div class="col-md-6">
        <h1><i class="fas fa-database me-2"></i>Database Backup</h1>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card shadow">
            <div class="card-body text-center p-5">
                <i class="fas fa-cloud-download-alt fa-4x text-primary mb-3"></i>
                <h3 class="card-title">Download Database Backup</h3>
                <p class="card-text text-muted mb-4">
                    Create and download a full backup of your system database. 
                    This includes all loans, borrowers, repayments, and settings.
                </p>
                <form action="<?php echo URLROOT; ?>/backup/create" method="post">
                    <button type="submit" class="btn btn-primary btn-lg">
                        <i class="fas fa-download me-2"></i> Download SQL File
                    </button>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="card shadow">
            <div class="card-body">
                <h4 class="card-title"><i class="fas fa-info-circle me-2"></i>Important Note</h4>
                <div class="alert alert-info mt-3">
                    <strong>Why Backup?</strong>
                    <p class="mb-0">Regular backups ensure that your data is safe in case of system failure or accidental data loss.</p>
                </div>
                <ul class="list-group list-group-flush mt-3">
                    <li class="list-group-item"><i class="fas fa-check text-success me-2"></i> Save the .sql file in a secure location.</li>
                    <li class="list-group-item"><i class="fas fa-check text-success me-2"></i> Perform backups weekly or daily.</li>
                    <li class="list-group-item"><i class="fas fa-check text-success me-2"></i> Use this file to restore data if needed.</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<?php require APPROOT . '/views/layouts/footer.php'; ?>
