<?= $this->extend('layouts/dashboard') ?>
<?= $this->section('content') ?>

<div class="container-fluid px-4 mb-4">

    <!-- HEADER -->
    <div class="d-flex justify-content-between align-items-center mt-4 mb-3">
        <h4 class="mb-0">
            Abstract Details
        </h4>

        <a href="<?= base_url('admin/event_abstracts/' . $abstract['event_id']) ?>" 
           class="btn btn-outline-secondary">
            &larr; Back
        </a>
    </div>

    <hr>

    <div class="card border-0 shadow-sm p-4">

        <!-- TITLE -->
        <h5 class="mb-3"><?= esc($abstract['title']) ?></h5>

        <!-- META INFO -->
        <div class="row mb-3">

            <div class="col-md-6">
                <p><strong>Topic:</strong> <?= esc($abstract['topic'] ?? 'General') ?></p>
                <p><strong>Status:</strong> 
                    <span class="badge bg-secondary">
                        <?= ucfirst($abstract['status'] ?? 'pending') ?>
                    </span>
                </p>
            </div>

            <div class="col-md-6">
                <p><strong>Submitted By:</strong> 
                    <?= esc($abstract['first_name'] . ' ' . $abstract['last_name']) ?>
                </p>

                <p><strong>Email:</strong> <?= esc($abstract['user_email'] ?? '-') ?></p>

                <p><strong>Submitted At:</strong>
                    <?= !empty($abstract['submitted_at']) 
                        ? date('d M Y H:i', strtotime($abstract['submitted_at'])) 
                        : '-' ?>
                </p>
            </div>

        </div>

        <hr>

        <!-- ABSTRACT CONTENT -->
        <div class="mb-4">
            <h6>Abstract</h6>
            <p class="text-muted"><?= nl2br(esc($abstract['abstract'])) ?></p>
        </div>

        <!-- FILE -->
        <div class="mb-4">
            <h6>Attached File</h6>

            <?php if (!empty($abstract['file_path'])): ?>
                <a href="<?= base_url('uploads/abstracts/' . $abstract['file_path']) ?>" 
                   target="_blank" 
                   class="btn btn-sm btn-outline-primary">
                    Download File
                </a>
            <?php else: ?>
                <span class="text-muted">No file uploaded</span>
            <?php endif; ?>
        </div>

        <hr>

        <!-- ACTIONS -->
        <div class="d-flex gap-2">

            <form method="post" action="<?= base_url('abstracts/accept/' . $abstract['id']) ?>">
                <?= csrf_field() ?>
                <button class="btn btn-success">
                    Accept
                </button>
            </form>

            <form method="post" action="<?= base_url('abstracts/reject/' . $abstract['id']) ?>">
                <?= csrf_field() ?>
                <button class="btn btn-danger">
                    Reject
                </button>
            </form>

        </div>

    </div>

</div>

<?= $this->endSection() ?>