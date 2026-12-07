<?= $this->extend('layouts/dashboard') ?>
<?= $this->section('content') ?>

<div class="container-fluid px-4 py-4">

    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="mb-0">Dashboard Overview</h4>
        <small class="text-muted"><?= date('d M Y, H:i') ?></small>
    </div>

    <!-- Stats -->
    <div class="row g-4 mb-3">

        <div class="col-xl-3 col-md-6">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <p class="text-muted small mb-1">Total Registrants</p>
                    <h3 class="mb-0"><?= esc($totalUsers ?? 0) ?></h3>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6"><div class="card shadow-sm border-0"><div class="card-body">
            <p class="text-muted small mb-1">Total Events</p><h3><?= esc($totalEvents ?? 0) ?></h3>
        </div></div></div>

        <div class="col-xl-3 col-md-6"><div class="card shadow-sm border-0"><div class="card-body">
            <p class="text-muted small mb-1">Active Events</p><h3><?= esc($activeEvents ?? 0) ?></h3>
        </div></div></div>

        <div class="col-xl-3 col-md-6"><div class="card shadow-sm border-0"><div class="card-body">
            <p class="text-muted small mb-1">Applications</p><h3>87</h3>
        </div></div></div>

    </div>

    <!-- Users Table -->
    <div class="card shadow-sm border-0">

        <div class="card-body">

            <!-- Filters -->
            <form method="get" class="row g-2 mb-3">

                <div class="col-md-4">
                    <input type="text" name="search" class="form-control form-control-sm"
                           placeholder="Search name or email"
                           value="<?= esc($filters['search'] ?? '') ?>">
                </div>

                <div class="col-md-3">
                    <select name="role" class="form-control form-control-sm">
                        <option value="">All Roles</option>
                        <option value="user" <?= ($filters['role'] ?? '') === 'user' ? 'selected' : '' ?>>User</option>
                        <option value="admin" <?= ($filters['role'] ?? '') === 'admin' ? 'selected' : '' ?>>Admin</option>
                    </select>
                </div>

                <div class="col-md-3 d-flex gap-2">
                    <button class="btn btn-primary btn-sm flex-fill">Filter</button>
                    <a href="<?= current_url() ?>" class="btn btn-outline-secondary btn-sm flex-fill">Clear</a>
                </div>

            </form>

            <!-- Table -->
            <?php if (!empty($users)): ?>

                <div class="table-responsive">

                    <table class="table table-sm align-middle">

                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Role</th>
                                <th>Registered</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php
                            $i = 1 + (($pager->getCurrentPage() - 1) * $pager->getPerPage());
                            foreach ($users as $user):
                            ?>
                                <tr>

                                    <td><?= $i++ ?></td>

                                    <td><?= esc($user['first_name'] . ' ' . $user['last_name']) ?></td>

                                    <td><?= esc($user['email']) ?></td>

                                    <td>
                                        <span class="badge bg-primary">
                                            <?= esc($user['role']) ?>
                                        </span>
                                    </td>

                                    <td>
                                        <?= esc(date('d M Y', strtotime($user['created_at']))) ?>
                                    </td>

                                    <td>
                                        <?php if ($user['is_active']): ?>
                                            <span class="badge bg-primary">Active</span>
                                        <?php else: ?>
                                            <span class="badge bg-secondary">Inactive</span>
                                        <?php endif; ?>
                                    </td>

                                    <td class="d-flex gap-2">

                                        <?php if ($user['id'] != session()->get('user_id')): ?>

                                            <!-- ROLE TOGGLE -->
                                            <a href="<?= base_url('admin/user-role/' . $user['id']) ?>"
                                               class="btn btn-sm btn-outline-primary">
                                                Role
                                            </a>

                                            <!-- STATUS TOGGLE -->
                                            <a href="<?= base_url('admin/user-status/' . $user['id']) ?>"
                                               class="btn btn-sm btn-outline-secondary">
                                                Status
                                            </a>

                                        <?php else: ?>
                                            <span class="text-muted small">Self</span>
                                        <?php endif; ?>

                                    </td>

                                </tr>
                            <?php endforeach; ?>
                        </tbody>

                    </table>

                </div>

                <!-- Pagination -->
                <div class="mt-3 d-flex justify-content-center">
                    <?= $pager->links('default', 'default_full') ?>
                </div>

            <?php else: ?>
                <div class="text-center py-4 text-muted">
                    No users found.
                </div>
            <?php endif; ?>

        </div>

    </div>

</div>

<style>
.table td, .table th {
    vertical-align: middle;
    font-size: 0.85rem;
}
</style>

<?= $this->endSection() ?>