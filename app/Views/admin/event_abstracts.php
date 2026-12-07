<?= $this->extend('layouts/dashboard') ?>
<?= $this->section('content') ?>

<div class="container-fluid px-4 mb-4">

    <!-- HEADER -->
    <div class="d-flex justify-content-between align-items-center mt-4 mb-3">
        <h4 class="mb-0">
            Abstracts — <?= esc($event['title']) ?>
        </h4>

        <a href="<?= base_url('admin/events/' . $event['uuid']) ?>" 
           class="btn btn-outline-secondary">
            &larr; Back
        </a>
    </div>

    <hr>

    <div class="card border-0 shadow-sm p-3">

        <?php if (!empty($abstracts)): ?>

            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Title</th>
                            <th>Topic</th>
                            <th>File</th>
                            <th>Status</th>
                            <th>Submitted</th>
                            <th width="180">Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php foreach ($abstracts as $i => $abstract): ?>

                            <?php
                            $status = $abstract['status'] ?? 'pending';

                            $badge = match ($status) {
                                'accepted' => 'bg-success',
                                'rejected' => 'bg-danger',
                                'reviewed' => 'bg-info',
                                default    => 'bg-secondary'
                            };
                            ?>

                            <tr>
                                <td><?= $i + 1 ?></td>

                                <!-- TITLE -->
                                <td>
                                   <a href="<?= base_url('admin/event_abstract/' . $abstract['uuid']) ?>">
                                    <?= esc($abstract['title']) ?>
                                   </a>
                                </td>

                               

                                <!-- TOPIC -->
                                <td>
                                    <?= esc($abstract['topic'] ?? 'General') ?>
                                </td>

                                <!-- FILE (OWN TD) -->
                                <td>
                                    <?php if (!empty($abstract['file_path'])): ?>
                                        <a href="<?= base_url('uploads/abstracts/' . $abstract['file_path']) ?>" target="_blank">
                                            Download File
                                        </a>
                                    <?php else: ?>
                                        <span class="text-muted">No file</span>
                                    <?php endif; ?>
                                </td>

                                <!-- STATUS -->
                                <td>
                                    <span class="badge <?= $badge ?>">
                                        <?= ucfirst($status) ?>
                                    </span>
                                </td>

                                <!-- SUBMITTED -->
                                <td>
                                    <?= !empty($abstract['submitted_at']) 
                                        ? date('d M Y', strtotime($abstract['submitted_at'])) 
                                        : '-' ?>
                                </td>

                                <!-- ACTIONS -->
                                <td class="text-center">
                                    <div class="dropdown">
                                        <button class="btn btn-sm btn-outline-primary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                            <i class="fas fa-cogs me-1"></i> Actions
                                        </button>

                                        <ul class="dropdown-menu dropdown-menu-end shadow-sm">

                                            <li>
                                                <a href="<?= base_url('admin/event_abstracts/' . $abstract['uuid']) ?>" 
                                                class="dropdown-item">
                                                    <i class="fas fa-eye me-2 text-dark"></i> View
                                                </a>
                                            </li>

                                            <li>
                                                <form method="post" action="<?= base_url('abstracts/accept/' . $abstract['id']) ?>">
                                                    <?= csrf_field() ?>
                                                    <button type="submit" class="dropdown-item text-success">
                                                        <i class="fas fa-check me-2"></i> Accept
                                                    </button>
                                                </form>
                                            </li>

                                            <li>
                                                <form method="post" action="<?= base_url('abstracts/reject/' . $abstract['id']) ?>">
                                                    <?= csrf_field() ?>
                                                    <button type="submit" class="dropdown-item text-danger">
                                                        <i class="fas fa-times me-2"></i> Reject
                                                    </button>
                                                </form>
                                            </li>

                                        </ul>
                                    </div>
                                </td>
                            </tr>

                        <?php endforeach; ?>
                    </tbody>

                </table>
            </div>

        <?php else: ?>

            <div class="text-center py-5 text-muted">
                <h5>No abstracts submitted yet</h5>
                <p class="small">Submissions for this event will appear here.</p>
            </div>

        <?php endif; ?>

    </div>

</div>

<?= $this->endSection() ?>