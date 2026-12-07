<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<?php
$banner = !empty($event['banner_url'])
    ? $event['banner_url']
    : base_url('assets/img/default-banner.png');

$currency = $currency ?? 'KES';
?>

<!-- HERO -->
<div class="hero-banner position-relative">
    <img src="<?= esc($banner) ?>"
         style="width:100%;height:260px;object-fit:cover;">
</div>

<!-- CHECKOUT -->
<div class="container py-5">

    <div class="row g-4">

        <!-- LEFT: PAYMENT (8 COL) -->
        <div class="col-md-8">

            <?php if (empty($redirectUrl)): ?>

                <!-- INIT STATE -->
                <div class="card border-0 shadow-sm p-4 text-center">

                    <h4 class="fw-bold mb-3">Complete Your Payment</h4>

                    <p class="text-muted">
                        Click below to load secure payment form
                    </p>

                    <h2 class="fw-bold mb-3">
                        <?= esc($currency) ?> <?= number_format($amount, 2) ?>
                    </h2>

                    <a href="<?= base_url('membership/pay/' . $invoice) ?>"
                       class="btn btn-primary btn-lg w-100">
                        Load Payment Form
                    </a>

                </div>

            <?php else: ?>

                <!-- PAYMENT IFRAME -->
                <div class="card border-0 shadow-sm">

                    <div class="d-flex justify-content-between align-items-center p-3 border-bottom">
                        <h5 class="mb-0 fw-bold">Secure Payment</h5>

                        <a href="<?= base_url('membership/pay/' . $invoice) ?>"
                           class="btn btn-sm btn-outline-secondary">
                            Reload
                        </a>
                    </div>

                    <iframe
                        src="<?= esc($redirectUrl) ?>"
                        style="width:100%;height:450px;border:none;">
                    </iframe>

                </div>

            <?php endif; ?>

        </div>

        <!-- RIGHT: EVENT SUMMARY (4 COL) -->
     <div class="col-md-4">

    <div class="card border-0 shadow-sm p-3">

        <!-- EVENT IMAGE -->
        <img src="<?= esc($event['flyer_url'] ?? $event['banner_url'] ?? base_url('assets/img/default-banner.png')) ?>"
             class="img-fluid rounded mb-3"
             style="height:100px;object-fit:contain;">


        <!-- LOCATION + VENUE -->
        <p class="text-muted small mb-2">
            <?= esc(trim(($event['location'] ?? '') . ' ' . ($event['venue'] ?? ''))) ?>
        </p>

        <!-- PERIOD -->
        <p class="text-muted small mb-2">
            <?php
                $start = !empty($event['event_date'])
                    ? date('d M Y', strtotime($event['event_date']))
                    : '';

                $end = !empty($event['end_date'])
                    ? date('d M Y', strtotime($event['end_date']))
                    : '';
            ?>
            Period: <?= esc($start) ?> <?= $end ? '- ' . esc($end) : '' ?>
        </p>

        <hr>

        <!-- TICKET TYPE -->
        <div class="d-flex justify-content-between mb-2">
            <span>Ticket Type</span>
            <strong>
                <?= esc($ticket['name'] ?? 'N/A') ?>
            </strong>
        </div>

        <!-- TOPIC (nullable) -->
        <div class="d-flex justify-content-between mb-2">
            <span>Course </span>
            <strong>
                <?= esc($topic['title'] ?? 'General') ?>
            </strong>
        </div>

        <!-- QUANTITY -->
        <div class="d-flex justify-content-between mb-2">
            <span>Quantity</span>
            <strong>
                <?= esc($membership['quantity'] ?? 1) ?>
            </strong>
        </div>

        <hr>

        <!-- PAYMENT SUMMARY -->
        <div class="d-flex justify-content-between mb-2">
            <span>Amount</span>
            <strong>
                <?= esc($currency) ?> <?= number_format($amount, 2) ?>
            </strong>
        </div>

        <div class="d-flex justify-content-between mb-2">
            <span>Invoice</span>
            <strong><?= esc($invoice) ?></strong>
        </div>

        <div class="d-flex justify-content-between">
            <span>Status</span>
            <span class="badge bg-secondary text-white">Pending</span>
        </div>

        <hr>

        <!-- SECURITY NOTE -->
        <div class="small text-muted">
             Payments are processed securely via Pesapal.
        </div>

    </div>

</div>

    </div>

</div>

<?= $this->endSection() ?>