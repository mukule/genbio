<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<?php

$banner = !empty($event['banner_url'])
    ? $event['banner_url']
    : base_url('assets/img/default-banner.png');

// USER DATA
$fullName = trim(($user['first_name'] ?? '') . ' ' . ($user['last_name'] ?? ''));
$email    = $user['email'] ?? '';

// MEMBERSHIP STATE
$isRegistered = !empty($membership);
$isLocked     = $isRegistered && ($membership['status'] !== 'pending');

// PREFILL DATA
$selectedTicket = $selectedTicket ?? null;
$selectedTopic  = $selectedTopic ?? null;

$selectedCountry = $membership['country'] ?? '';
$occupation      = $membership['occupation'] ?? '';
$institution     = $membership['institution'] ?? '';
$city            = $membership['city'] ?? '';
$quantity        = $membership['quantity'] ?? 1;

$termsAccepted   = $membership['terms_accepted'] ?? 0;

$currency = $event['currency'] ?? 'KES';

?>

<!-- HERO -->
<div class="hero-banner position-relative">
    <img src="<?= esc($banner) ?>"
         alt="<?= esc($event['title']) ?>"
         style="width:100%;height:300px;object-fit:cover;">
</div>

<!-- FORM -->
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">

            <div class="card border-0 shadow-sm p-4">

                <h4 class="fw-bold mb-4 text-center">
                    Register for <?= esc($event['title']) ?>
                </h4>

                <form method="post" action="<?= base_url('event/register') ?>">
                    <?= csrf_field() ?>
                    <input type="hidden" name="event_id" value="<?= $event['id'] ?>">

                    <!-- PERSONAL INFO -->
                    <div class="row g-3">

                        <div class="col-md-6">
                            <label class="form-label">Full Name</label>
                            <input type="text" name="full_name"
                                   class="form-control"
                                   value="<?= esc($fullName) ?>"
                                   required <?= $isLocked ? 'readonly' : '' ?>>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Email</label>
                            <input type="email" name="email"
                                   class="form-control"
                                   value="<?= esc($email) ?>"
                                   required <?= $isLocked ? 'readonly' : '' ?>>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Occupation</label>
                            <input type="text" name="occupation"
                                   class="form-control"
                                   value="<?= esc($occupation) ?>"
                                   <?= $isLocked ? 'readonly' : '' ?>>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Institution</label>
                            <input type="text" name="institution"
                                   class="form-control"
                                   value="<?= esc($institution) ?>"
                                   <?= $isLocked ? 'readonly' : '' ?>>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Country</label>
                            <select name="country"
                                    class="form-select"
                                    required <?= $isLocked ? 'disabled' : '' ?>>
                                <option value="">-- Select Country --</option>
                                <?php foreach (getCountries() as $code => $name): ?>
                                    <option value="<?= esc($code) ?>"
                                        <?= ($selectedCountry == $code) ? 'selected' : '' ?>>
                                        <?= esc($name) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">City</label>
                            <input type="text" name="city"
                                   class="form-control"
                                   value="<?= esc($city) ?>"
                                   <?= $isLocked ? 'readonly' : '' ?>>
                        </div>

                    </div>

                    <hr class="my-4">

                    <!-- TICKETS -->
                    <h5 class="fw-bold mb-3">Select Membership</h5>

                    <?php if (!empty($tickets)): ?>
                        <div class="row g-3">

                            <?php foreach ($tickets as $ticket): ?>
                                <div class="col-md-6">

                                    <label class="card border p-3 h-100 shadow-sm">

                                        <input type="radio"
                                               name="ticket_type_id"
                                               value="<?= $ticket['id'] ?>"
                                               class="form-check-input float-end"
                                               required
                                               <?= ($selectedTicket == $ticket['id']) ? 'checked' : '' ?>
                                               <?= $isLocked ? 'disabled' : '' ?>>

                                        <div class="fw-bold">
                                            <?= esc($ticket['name']) ?>
                                        </div>

                                        <div class="small text-muted mb-2">
                                            <?= esc($ticket['price_label']) ?>
                                        </div>

                                        <div class="mt-2">

                                            <?php if (!empty($ticket['normal_price']) && $ticket['in_sale_window']): ?>

                                                <div class="fw-bold">
                                                    Now: <?= esc($currency) ?> <?= number_format($ticket['final_price'], 2) ?>
                                                </div>

                                                <div class="text-muted text-decoration-line-through small">
                                                    After <?= date('d M Y', strtotime($ticket['sale_end'])) ?>
                                                    <?= esc($currency) ?> <?= number_format($ticket['normal_price'], 2) ?>
                                                </div>

                                            <?php else: ?>

                                                <div class="fw-bold">
                                                    <?= esc($currency) ?> <?= number_format($ticket['final_price'], 2) ?>
                                                </div>

                                                <div class="small text-muted">Standard price</div>

                                            <?php endif; ?>

                                        </div>

                                    </label>

                                </div>
                            <?php endforeach; ?>

                        </div>

                        <!-- QUANTITY (RESTORED HERE ✅) -->
                        <div class="mt-4">
                            <label class="form-label fw-semibold">Number of Tickets</label>

                            <input type="number"
                                   name="quantity"
                                   class="form-control"
                                   min="1"
                                   value="<?= esc($quantity) ?>"
                                   required
                                   <?= $isLocked ? 'readonly' : '' ?>>
                        </div>

                    <?php else: ?>
                        <p class="text-muted">No tickets available.</p>
                    <?php endif; ?>

                    <hr class="my-4">

                    <!-- TOPICS -->
                    <h5 class="fw-bold mb-3">Select Course</h5>

                    <?php if (!empty($topics)): ?>
                        <select name="topic_id"
                                class="form-select"
                                <?= $isLocked ? 'disabled' : '' ?>>

                            <option value="">-- Select Topic --</option>

                            <?php foreach ($topics as $topic): ?>
                                <option value="<?= $topic['id'] ?>"
                                    <?= ($selectedTopic == $topic['id']) ? 'selected' : '' ?>>
                                    <?= esc($topic['title']) ?>
                                </option>
                            <?php endforeach; ?>

                        </select>
                    <?php endif; ?>

                    <hr class="my-4">

                    <!-- TERMS -->
                    <div class="form-check my-4">

                        <input class="form-check-input"
                               type="checkbox"
                               name="terms_accepted"
                               value="1"
                               required
                               <?= $termsAccepted ? 'checked' : '' ?>
                               <?= $isLocked ? 'disabled' : '' ?>>

                        <label class="form-check-label">
                            I agree to the
                            <a href="#" data-bs-toggle="modal" data-bs-target="#termsModal">
                                Terms & Conditions
                            </a>
                        </label>

                    </div>

                    <!-- SUBMIT -->
                    <?php if (!$isLocked): ?>
                        <button type="submit" class="btn btn-primary w-100">
                            <?= $isRegistered ? 'Update Membership' : 'Submit Now' ?>
                        </button>
                    <?php endif; ?>

                </form>

            </div>

        </div>

        <div class="col-md-4">

            <div class="card border-0 shadow-sm p-3">

                <?php if (!empty($payment)): ?>

                    <?php if ($payment['status'] === 'paid'): ?>

                       

                        <p class="mb-1">
                            <strong>Amount:</strong>
                            <?= esc($payment['currency']) ?>
                            <?= number_format($payment['amount'], 2) ?>
                        </p>

                        <p class="mb-1">
                            <strong>Status:</strong> Paid
                        </p>

                        <p class="mb-1">
                            <strong>Reference:</strong>
                            <?= esc($payment['provider_ref'] ?? 'N/A') ?>
                        </p>

                        <a href="<?= base_url('ticket/download/' . $membership['id']) ?>"
                            class="btn btn-primary w-100 mb-2">
                                 Download Ticket
                            </a>

                           

                    <?php elseif ($payment['status'] === 'pending'): ?>

                       <div class="alert alert-warning alert-dismissible" role="alert">
                            <strong>Pending Payment</strong> <br> Please Pay or Download Invoice to Confirm Membership.
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>

                        <p class="mb-2">
                            Total:
                            <strong>
                                <?= esc($payment['currency']) ?>
                                <?= number_format($payment['amount'], 2) ?>
                            </strong>
                        </p>

                        <a href="<?= base_url('membership/pay/' . $membership['invoice_number']) ?>"
                           class="btn btn-primary w-100 mb-2">
                            Pay Now
                        </a>

                         <a href="<?= base_url('membership/invoice/' . $membership['id']) ?>"
                            class="btn btn-outline-secondary w-100">
                                Download Invoice
                            </a>

                    <?php else: ?>

                        <div class="alert alert-danger">
                            Payment Failed
                        </div>

                        <a href="<?= base_url('membership/pay/' . $membership['invoice_number']) ?>"
                           class="btn btn-danger w-100">
                            Retry Payment
                        </a>

                    <?php endif; ?>

                <?php else: ?>

                    

                    <?php if (!empty($membership)): ?>
                        <a href="<?= base_url('membership/pay/' . $membership['invoice_number']) ?>"
                           class="btn btn-primary w-100 mb-2">
                            Make Payment
                        </a>

                         <a href="<?= base_url('membership/invoice/' . $membership['id']) ?>"
                            class="btn btn-outline-secondary w-100">
                                Download Invoice
                            </a>

       
                    <?php endif; ?>

                <?php endif; ?>

                <?php if ($abstractStatus['status']): ?>
                    <a href="<?= base_url('abstracts/submit/' . $event['uuid']) ?>"
                    class="btn btn-primary w-100 mb-2">
                        Submit Abstract
                    </a>
                <?php else: ?>
                    <div class="alert alert-info">
                        <?= esc($abstractStatus['message']) ?>
                    </div>
                <?php endif; ?>

            </div>

        </div>

        
    </div>
</div>

<!-- TERMS MODAL -->
<div class="modal fade" id="termsModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">Terms & Conditions</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <?= $terms['content'] ?? '<p>No terms available</p>' ?>
            </div>

        </div>
    </div>
</div>

<?= $this->endSection() ?>