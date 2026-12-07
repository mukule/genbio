<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<?php
$banner = $event['banner_url']
    ?? base_url('assets/img/default-banner.png');

$status = $payment['status'] ?? 'pending';

$currency = $payment['currency'] ?? 'KES';

$amount = $payment['amount'] ?? 0;

$start = !empty($event['event_date'])
    ? date('d M Y', strtotime($event['event_date']))
    : null;

$end = !empty($event['end_date'])
    ? date('d M Y', strtotime($event['end_date']))
    : null;
?>

<!-- HERO -->
<div class="hero-banner position-relative">
    <img src="<?= esc($banner) ?>"
         style="width:100%;height:260px;object-fit:cover;">
</div>

<!-- CONTENT -->
<div class="container py-5">
    <div class="row g-4">

        <!-- LEFT -->
        <div class="col-md-8">

            <div class="card border-0 shadow-sm p-4 text-center">

                <!-- STATUS -->
                <?php if ($status === 'paid'): ?>

                    <h3 class="text-success fw-bold">Payment Successful 🎉</h3>
                    <p class="text-muted">Your registration has been confirmed.</p>

                    <a href="<?= base_url('ticket/download/' . $membership['id']) ?>" class="btn btn-primary mt-3">
                        Get Ticket
                    </a>

                <?php elseif ($status === 'failed'): ?>

                    <h3 class="text-danger fw-bold">Payment Failed</h3>
                    <p class="text-muted">Your transaction was not completed.</p>

                    <a href="<?= base_url('membership/pay/' . ($payment['membership_id'] ?? '')) ?>"
                       class="btn btn-danger mt-3">
                        Try Again
                    </a>

                <?php else: ?>

                    <div class="spinner-border text-primary mb-3"></div>

                    <h4 class="fw-bold">Confirming Payment</h4>

                    <p class="text-muted">
                        Please wait while we verify your transaction.
                    </p>

                    <small class="text-muted d-block">
                        This page will update automatically.
                    </small>

                    <?php if (!empty($payment['checkout_request_id'])): ?>
                        <script>
                            setInterval(() => {
                                fetch("<?= base_url('payment/status?ref=' . $payment['checkout_request_id']) ?>")
                                    .then(res => res.json())
                                    .then(data => {
                                        if (data.status === 'paid' || data.status === 'failed') {
                                            window.location.reload();
                                        }
                                    })
                                    .catch(() => {});
                            }, 5000);
                        </script>
                    <?php endif; ?>

                <?php endif; ?>

            </div>

        </div>

        <!-- RIGHT -->
        <div class="col-md-4">

            <div class="card border-0 shadow-sm p-3">

                <!-- EVENT IMAGE -->
                <img src="<?= esc($event['flyer_url'] ?? $event['banner_url'] ?? base_url('assets/img/default-banner.png')) ?>"
                     class="img-fluid rounded mb-3"
                     style="height:120px;object-fit:cover;">

                <!-- LOCATION -->
                <p class="text-muted small mb-2">
                    <?= esc(trim(($event['location'] ?? '') . ' ' . ($event['venue'] ?? ''))) ?>
                </p>

                <!-- PERIOD -->
                <p class="text-muted small mb-2">
                    Period:
                    <?= esc($start) ?>
                    <?= $end ? ' - ' . esc($end) : '' ?>
                </p>

                <hr>

                <!-- PAYMENT INFO -->
                <div class="d-flex justify-content-between mb-2">
                    <span>Amount</span>
                    <strong><?= esc($currency) ?> <?= number_format($amount, 2) ?></strong>
                </div>

                <div class="d-flex justify-content-between mb-2">
                    <span>Invoice</span>
                    <strong><?= esc($payment['checkout_request_id'] ?? 'N/A') ?></strong>
                </div>

                <div class="d-flex justify-content-between">
                    <span>Status</span>
                    <span class="badge
                        <?= $status === 'paid'
                            ? 'bg-success'
                            : ($status === 'failed'
                                ? 'bg-danger'
                                : 'bg-warning text-dark') ?>">
                        <?= ucfirst($status) ?>
                    </span>
                </div>

                <hr>

                <div class="small text-muted">
                    🔒 Secure payment powered by Pesapal
                </div>

            </div>

        </div>

    </div>
</div>

<?= $this->endSection() ?>