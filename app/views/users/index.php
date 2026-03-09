<?php require APPROOT . '/views/layouts/header.php'; ?>
<div class="row mb-3">
    <div class="col-md-6">
        <h1>Users</h1>
    </div>
    <div class="col-md-6 text-end">
        <a href="<?php echo URLROOT; ?>/user/add" class="btn btn-primary"><i class="fas fa-plus"></i> Add User</a>
    </div>
</div>
<?php Session::flash('user_message'); ?>
<div class="card shadow">
    <div class="card-body">
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($data['users'] as $user) : ?>
                <tr>
                    <td><?php echo $user->full_name; ?></td>
                    <td><?php echo $user->email; ?></td>
                    <td><span class="badge bg-secondary"><?php echo $user->role; ?></span></td>
                    <td><?php echo date('Y-m-d', strtotime($user->created_at)); ?></td>
                    <td>
                        <a href="<?php echo URLROOT; ?>/user/edit/<?php echo $user->id; ?>" class="btn btn-sm btn-info"><i class="fas fa-edit"></i></a>
                        <form action="<?php echo URLROOT; ?>/user/delete/<?php echo $user->id; ?>" method="post" class="d-inline">
                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?');"><i class="fas fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require APPROOT . '/views/layouts/footer.php'; ?>