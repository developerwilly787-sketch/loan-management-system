<?php require APPROOT . '/views/layouts/header.php'; ?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Borrowers Management</h1>
    <a href="<?php echo URLROOT; ?>/borrower/add" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm">
        <i class="fas fa-user-plus fa-sm text-white-50"></i> Add Borrower
    </a>
</div>

<?php Session::flash('borrower_message'); ?>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Registered Borrowers</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>National ID</th>
                        <th>Phone</th>
                        <th>Address</th>
                        <th>Registered By</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($data['borrowers'] as $borrower) : ?>
                    <tr>
                        <td class="font-weight-bold text-gray-800"><?php echo $borrower->full_name; ?></td>
                        <td>
                            <span class="badge bg-light text-dark border"><?php echo $borrower->national_id; ?></span>
                        </td>
                        <td><?php echo $borrower->phone; ?></td>
                        <td><?php echo $borrower->address; ?></td>
                        <td>
                            <?php if(isset($borrower->agentName)): ?>
                                <span class="badge bg-info text-white"><?php echo $borrower->agentName; ?></span>
                            <?php else: ?>
                                <span class="text-muted">N/A</span>
                            <?php endif; ?>
                        </td>
                        <td><?php echo date('d M Y', strtotime($borrower->created_at)); ?></td>
                        <td>
                            <?php if(Session::get('user_role') == 'super_admin' || Session::get('user_role') == 'admin'): ?>
                                <a href="<?php echo URLROOT; ?>/borrower/edit/<?php echo $borrower->id; ?>" class="btn btn-sm btn-primary" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="<?php echo URLROOT; ?>/borrower/delete/<?php echo $borrower->id; ?>" method="post" class="d-inline">
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?');" title="Delete">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            <?php else: ?>
                                <span class="text-muted"><small>No Actions</small></span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php if(empty($data['borrowers'])): ?>
            <div class="text-center py-4">
                <img src="https://illustrations.popsy.co/gray/surr-list.svg" style="height: 150px; opacity: 0.5;">
                <p class="text-muted mt-3">No borrowers found.</p>
            </div>
        <?php endif; ?>
    </div>
</div>
<?php require APPROOT . '/views/layouts/footer.php'; ?>
