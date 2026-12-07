<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<?php
$banner = base_url('assets/img/default-banner.png');
?>

<!-- HERO -->
<div class="hero-banner position-relative">
    <img src="<?= esc($banner) ?>"
         style="width:100%;height:260px;object-fit:cover;">
</div>

<!-- CONTENT -->
<div class="container py-5">
    <div class="row g-4">

        <!-- LEFT: ABSTRACT LIST -->
        <div class="col-md-8">

            <div class="card border-0 shadow-sm p-4">

                <h4 class="fw-bold mb-4">My Abstract Submissions</h4>

                <?php if (!empty($abstracts)): ?>

                    <?php foreach ($abstracts as $abstract): ?>

                        <?php
                        $status = $abstract['status'] ?? 'pending';

                        $badge = match ($status) {
                            'accepted' => 'bg-success',
                            'rejected' => 'bg-danger',
                            'reviewed' => 'bg-info',
                            default => 'bg-secondary text-white'
                        };
                        ?>

                        <div class="border rounded p-3 mb-3">

                            <div class="d-flex justify-content-between align-items-start">

                                <div>
                                    <h5 class="mb-1 fw-bold">
                                        <?= esc($abstract['title']) ?>
                                    </h5>

                                    <div class="text-muted small mb-1">
                                        <?= esc($abstract['topic'] ?? 'General') ?>
                                    </div>

                                    <div class="text-muted small">
                                        Event ID: <?= esc($abstract['event_title']) ?>
                                    </div>
                                </div>

                                <span class="badge <?= $badge ?>">
                                    <?= ucfirst($status) ?>
                                </span>

                            </div>

                            <hr>

                            <p class="mb-2 text-muted small">
                                <?= nl2br(esc(substr($abstract['abstract'], 0, 200))) ?>...
                            </p>

                            <div class="d-flex justify-content-between small text-muted">

                                <span>
                                    Submitted:
                                    <?= esc(date('d M Y', strtotime($abstract['submitted_at'] ?? $abstract['created_at']))) ?>
                                </span>

                                <?php if (!empty($abstract['file_path'])): ?>
                                    <a href="<?= base_url($abstract['file_path']) ?>" target="_blank">
                                        Download File
                                    </a>
                                <?php endif; ?>

                            </div>

                        </div>

                    <?php endforeach; ?>

                <?php else: ?>

                    <div class="text-center text-muted py-5">
                        <h5>No abstracts submitted yet</h5>
                        <p class="small">Your submissions will appear here once uploaded.</p>
                    </div>

                <?php endif; ?>

            </div>

        </div>

        <!-- RIGHT: SUMMARY -->
        <div class="col-md-4">

            <div class="card border-0 shadow-sm p-3">

                <h5 class="fw-bold mb-3">Overview</h5>

                <?php
                $total = count($abstracts ?? []);
                $accepted = count(array_filter($abstracts ?? [], fn($a) => ($a['status'] ?? '') === 'accepted'));
                $pending = count(array_filter($abstracts ?? [], fn($a) => ($a['status'] ?? '') === 'pending'));
                ?>

                <div class="d-flex justify-content-between mb-2">
                    <span>Total Submissions</span>
                    <strong><?= $total ?></strong>
                </div>

                <div class="d-flex justify-content-between mb-2">
                    <span>Accepted</span>
                    <strong class="text-primary"><?= $accepted ?></strong>
                </div>

                <div class="d-flex justify-content-between mb-2">
                    <span>Pending</span>
                    <strong class="text-secondary"><?= $pending ?></strong>
                </div>

                <hr>

                

            </div>

        </div>

    </div>
</div>

<?= $this->endSection() ?>