<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<?php
$fullName = $user['name'] ?? 'Unknown User';
$email    = $user['email'] ?? 'N/A';

$status   = $status ?? 'invalid';
$isValid  = $status === 'valid';

$eventTitle = $event['title'] ?? 'Event';
$venue      = $event['venue'] ?? 'N/A';

$ticketType = $ticket['type'] ?? 'Ticket';
$quantity   = $ticket['quantity'] ?? 1;

$paymentStatus = $payment['status'] ?? 'not_paid';

$institution = $membership['institution'] ?? 'N/A';
$country     = $membership['country'] ?? '';
$city        = $membership['city'] ?? '';
?>

<div class="container py-5">

    <!-- STATUS HEADER -->
    <div class="text-center mb-4">

        <?php if ($isValid): ?>
            <h2 class="text-success fw-bold"> VALID TICKET</h2>
            <p class="text-muted">This ticket has been successfully verified</p>
        <?php else: ?>
            <h2 class="text-danger fw-bold">INVALID TICKET</h2>
            <p class="text-muted">This ticket cannot be verified</p>
        <?php endif; ?>

    </div>

    <div class="row justify-content-center">

        <div class="col-md-7">

            <div class="card shadow-sm border-0 p-4">

               

                <p class="mb-1"><strong>Name:</strong> <?= esc($fullName) ?></p>
                <p class="mb-1"><strong>Email:</strong> <?= esc($email) ?></p>
                <p class="mb-1"><strong>Institution:</strong> <?= esc($institution) ?></p>
                <p class="mb-1">
                    <strong>Location:</strong>
                    <?= esc($city) ?>, <?= esc($country) ?>
                </p>

                <hr>

                <!-- EVENT -->
                <h5 class="fw-bold mb-3">Event Details</h5>

                <p class="mb-1"><strong>Event:</strong> <?= esc($eventTitle) ?></p>
                <p class="mb-1"><strong>Venue:</strong> <?= esc($venue) ?></p>

                <hr>

                <!-- TICKET -->
                <h5 class="fw-bold mb-3">Ticket Information</h5>

                <p class="mb-1"><strong>Type:</strong> <?= esc($ticketType) ?></p>
                <p class="mb-1"><strong>Quantity:</strong> <?= esc($quantity) ?></p>

                <hr>

                <!-- PAYMENT -->
                <h5 class="fw-bold mb-3">Payment Status</h5>

                <?php if (!empty($payment)): ?>

                    <p class="mb-1">
                        <strong>Status:</strong>
                        <?= ucfirst($paymentStatus) ?>
                    </p>

                    <p class="mb-1">
                        <strong>Amount:</strong>
                        <?= esc($payment['currency'] ?? '') ?>
                        <?= number_format($payment['amount'] ?? 0, 2) ?>
                    </p>

                    <p class="mb-1">
                        <strong>Reference:</strong>
                        <?= esc($payment['provider_ref'] ?? 'N/A') ?>
                    </p>

                <?php else: ?>

                    <p class="text-warning">No payment record found</p>

                <?php endif; ?>

                <hr>

                <!-- FINAL STATUS -->
                <div class="text-center">

                    <?php if ($isValid): ?>
                        <span class="badge bg-primary fs-6 p-2">
                            ACCESS GRANTED
                        </span>
                    <?php else: ?>
                        <span class="badge bg-danger fs-6 p-2">
                            ACCESS DENIED
                        </span>
                    <?php endif; ?>

                </div>

            </div>

        </div>

    </div>
</div>

<?= $this->endSection() ?>