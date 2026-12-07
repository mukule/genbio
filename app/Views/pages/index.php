<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<!-- HERO BANNER / EVENTS SLIDER -->
<?php if (!empty($events)): ?>

    <div id="eventCarousel" class="carousel slide"
         data-bs-ride="carousel"
         data-bs-interval="4000">

        <div class="carousel-inner">

            <?php foreach ($events as $index => $event): ?>
                <div class="carousel-item <?= $index === 0 ? 'active' : '' ?>">

                    <img 
                        src="<?= esc($event['banner_url'] ?? base_url('assets/img/default-banner.png')) ?>" 
                        class="d-block w-100"
                        alt="<?= esc($event['title']) ?>"
                    >

                </div>
            <?php endforeach; ?>

        </div>

    </div>

<?php else: ?>

    <div class="hero-banner">
        <img src="<?= base_url('assets/img/default-banner.png') ?>" alt="Banner">
    </div>

<?php endif; ?>


<!-- EVENTS SECTION -->
<section class="py-5">
    <div class="container">

        <?php if (!empty($events)): ?>

            <?php foreach ($events as $event): ?>

                <!-- CARD WRAP LINK -->
                <a href="<?= base_url('events/' . $event['slug']) ?>" class="text-decoration-none text-dark">

                    <div class="card event-card shadow-sm border-0 mb-3">

                        <div class="row g-0 align-items-center">

                            <!-- FLYER -->
                            <div class="col-md-3 text-center p-2">

                                <div class="event-flyer-square">
                                    <img 
                                        src="<?= esc($event['flyer_url'] ?? $event['banner_url'] ?? base_url('assets/img/default-banner.png')) ?>"
                                        alt="<?= esc($event['title']) ?>"
                                    >
                                </div>

                            </div>

                            <!-- DETAILS -->
                            <div class="col-md-9">

                                <div class="card-body">

                                    <div class="d-flex justify-content-between align-items-start">

                                        <!-- LEFT INFO -->
                                        <div class="me-3">

                                            <h5 class="fw-bold mb-1 text-truncate">
                                                <?= esc($event['title']) ?>
                                            </h5>

                                            <p class="text-muted mb-2 d-flex align-items-center gap-2">

                                                <span class="icon-badge bg-primary text-white">
                                                    <i class="fas fa-map-marker-alt"></i>
                                                </span>

                                                <span>
                                                    <?= esc($event['location']) ?>
                                                    <?php if (!empty($event['venue'])): ?>
                                                        - <?= esc($event['venue']) ?>
                                                    <?php endif; ?>
                                                </span>

                                            </p>

                                            <p class="text-muted mb-0 d-flex align-items-center gap-2">

                                                <span class="icon-badge bg-primary text-white">
                                                    <i class="fas fa-calendar"></i>
                                                </span>

                                                <span>
                                                    <?= date('d M Y', strtotime($event['event_date'])) ?>
                                                    →
                                                    <?= date('d M Y', strtotime($event['end_date'])) ?>
                                                </span>

                                            </p>

                                        </div>

                                        <!-- RIGHT CTA -->
                                        <div class="text-end">

                                            <span class="btn btn-sm btn-primary px-3">
                                                Get Ticket
                                            </span>

                                        </div>

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>

                </a>

            <?php endforeach; ?>

        <?php else: ?>

            <p class="text-center text-muted">No events available at the moment.</p>

        <?php endif; ?>

    </div>
</section>

<?= $this->endSection() ?>