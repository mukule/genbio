<div id="layoutSidenav_nav">
    <nav class="sb-sidenav accordion sb-sidenav-light" id="sidenavAccordion">

        <div class="sb-sidenav-menu">
            <div class="nav">

                <?php $role = strtolower(session()->get('role') ?? ''); ?>

                <?php if ($role === 'admin'): ?>

                    <!-- DASHBOARD -->
                    <a class="nav-link <?= (uri_string() === 'admin' ? 'active' : '') ?>"
                       href="<?= base_url('admin') ?>">
                        <div class="sb-nav-link-icon">
                            <i class="fas fa-chart-line"></i>
                        </div>
                        Dashboard
                    </a>


                    <!-- EVENTS -->
                    <a class="nav-link <?= (str_contains(uri_string(), 'events') ? 'active' : '') ?>"
                       href="<?= base_url('admin/events') ?>">
                        <div class="sb-nav-link-icon">
                            <i class="fas fa-calendar-alt"></i>
                        </div>
                        Events
                    </a>

                <?php else: ?>

                    <div class="text-center text-muted mt-4">
                        <i class="fas fa-lock"></i> No Access
                    </div>

                <?php endif; ?>

            </div>
        </div>

        <!-- FOOTER -->
        <div class="sb-sidenav-footer text-start">
            <?php $user = session()->get(); ?>

            <?php if (!empty($user)): ?>
                <strong>
                    <?= esc($user['first_name'] ?? '') ?>
                    <?= esc($user['last_name'] ?? '') ?>
                </strong><br>

                <small class="text-muted">
                    <i class="fas fa-user-shield"></i>
                    <?= esc(ucfirst($user['role'] ?? '')) ?>
                </small>
            <?php else: ?>
                Guest
            <?php endif; ?>
        </div>

    </nav>
</div>