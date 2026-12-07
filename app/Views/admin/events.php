<?= $this->extend('layouts/dashboard') ?>
<?= $this->section('content') ?>

<div class="container-fluid px-4">

    <!-- HEADER -->
    <div class="d-flex justify-content-between align-items-center mt-4 mb-3">
        <h1 class="mb-0"><?= esc($title ?? 'Events') ?></h1>

        <button class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#eventModal"
            onclick="resetModal()">
            <i class="fas fa-plus me-1"></i> Add Event
        </button>
    </div>

    <hr>

    <!-- EVENTS TABLE -->
    <div class="card mb-4">
        <div class="card-body">

            <?php if (!empty($events)): ?>
                <div class="table-responsive">
                    <table class="table table-bordered align-middle">

                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Title</th>
                                <th>Currency</th>
                                <th>Banner</th>
                                <th>Flyer</th>
                                <th>Start</th>
                                <th>End</th>
                                <th>Location</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php foreach ($events as $index => $event): ?>
                                <tr>

                                    <td><?= $index + 1 ?></td>

                                    <!-- TITLE -->
                                    <td style="max-width:180px;">
                                        <a href="<?= base_url('admin/events/' . $event['uuid']) ?>" class="text-decoration-none text-dark">
                                            <?= esc(strlen($event['title']) > 35 ? substr($event['title'], 0, 35) . '...' : $event['title']) ?>
                                        </a>
                                    </td>

                                    <!-- CURRENCY -->
                                    <td>
                                        <?= esc($event['currency'] ?? 'KES') ?>
                                    </td>

                                    <!-- BANNER -->
                                    <td>
                                        <?php if (!empty($event['banner'])): ?>
                                            <img src="<?= base_url('assets/uploads/events/' . $event['banner']) ?>"
                                                 style="width:60px;height:40px;object-fit:cover;border-radius:4px;">
                                        <?php else: ?>
                                            <span class="text-muted">-</span>
                                        <?php endif; ?>
                                    </td>

                                    <!-- FLYER -->
                                    <td>
                                        <?php if (!empty($event['flyer'])): ?>
                                            <img src="<?= base_url('assets/uploads/events/' . $event['flyer']) ?>"
                                                 style="width:40px;height:40px;object-fit:cover;border-radius:4px;">
                                        <?php else: ?>
                                            <span class="text-muted">-</span>
                                        <?php endif; ?>
                                    </td>

                                    <!-- START DATE -->
                                    <td>
                                        <?= !empty($event['event_date'])
                                            ? esc(date('d M Y', strtotime($event['event_date'])))
                                            : '-' ?>
                                    </td>

                                    <!-- END DATE -->
                                    <td>
                                        <?= !empty($event['end_date'])
                                            ? esc(date('d M Y', strtotime($event['end_date'])))
                                            : '-' ?>
                                    </td>

                                    <!-- LOCATION -->
                                    <td style="max-width:150px;">
                                        <?php if (!empty($event['location'])): ?>
                                            <?= esc(strlen($event['location']) > 25 ? substr($event['location'], 0, 25) . '...' : $event['location']) ?>
                                        <?php else: ?>
                                            <span class="text-muted">-</span>
                                        <?php endif; ?>
                                    </td>

                                    <!-- STATUS -->
                                    <td>
                                        <?php if ($event['status'] === 'published'): ?>
                                            <span class="badge bg-success">Published</span>
                                        <?php elseif ($event['status'] === 'draft'): ?>
                                            <span class="badge bg-warning text-dark">Draft</span>
                                        <?php elseif ($event['status'] === 'cancelled'): ?>
                                            <span class="badge bg-danger">Cancelled</span>
                                        <?php elseif ($event['status'] === 'completed'): ?>
                                            <span class="badge bg-info">Completed</span>
                                        <?php else: ?>
                                            <span class="badge bg-secondary"><?= esc($event['status']) ?></span>
                                        <?php endif; ?>
                                    </td>

                                    <!-- ACTION -->
                                    <td class="text-center">
                                        <button class="btn btn-sm btn-outline-primary"
                                            data-bs-toggle="modal"
                                            data-bs-target="#eventModal"
                                            onclick="editEvent(this)"
                                            data-id="<?= esc($event['id']) ?>"
                                            data-title="<?= esc($event['title'] ?? '') ?>"
                                            data-location="<?= esc($event['location'] ?? '') ?>"
                                            data-venue="<?= esc($event['venue'] ?? '') ?>"
                                            data-start="<?= esc($event['event_date'] ?? '') ?>"
                                            data-end="<?= esc($event['end_date'] ?? '') ?>"
                                            data-abstract-start="<?= esc($event['abstract_start_date'] ?? '') ?>"
                                            data-abstract-end="<?= esc($event['abstract_end_date'] ?? '') ?>"
                                            data-status="<?= esc($event['status'] ?? 'draft') ?>"
                                            data-currency="<?= esc($event['currency'] ?? 'KES') ?>">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                    </td>

                                </tr>
                            <?php endforeach; ?>
                        </tbody>

                    </table>
                </div>

                <!-- PAGINATION -->
                <?php if (isset($pager)): ?>
                    <div class="mt-3">
                        <?= $pager->links() ?>
                    </div>
                <?php endif; ?>

            <?php else: ?>
                <p class="text-muted text-center mb-0">No events found.</p>
            <?php endif; ?>

        </div>
    </div>
</div>

<!-- =========================
     EVENT MODAL
========================= -->
<div class="modal fade" id="eventModal" tabindex="-1">

    <div class="modal-dialog modal-lg">
        <div class="modal-content">

            <form id="eventForm" enctype="multipart/form-data">

                <div class="modal-header">
                    <h5 class="modal-title" id="eventModalTitle">Create Event</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <input type="hidden" name="id" id="event_id">

                    <div class="row g-2">

                        <div class="col-md-12">
                            <label class="form-label">Title</label>
                            <input type="text" name="title" id="title" class="form-control" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Location</label>
                            <input type="text" name="location" id="location" class="form-control">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Venue</label>
                            <input type="text" name="venue" id="venue" class="form-control">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Start Date</label>
                            <input type="date" name="event_date" id="event_date" class="form-control">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">End Date</label>
                            <input type="date" name="end_date" id="end_date" class="form-control">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Abstract Start Date</label>
                            <input type="date" name="abstract_start_date" id="abstract_start_date" class="form-control">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Abstract Deadline</label>
                            <input type="date" name="abstract_end_date" id="abstract_end_date" class="form-control">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Currency</label>
                            <select name="currency" id="currency" class="form-control">
                                <option value="KES">KES</option>
                                <option value="USD">USD</option>
                                <option value="EUR">EUR</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Status</label>
                            <select name="status" id="status" class="form-control">
                                <option value="draft">Draft</option>
                                <option value="published">Published</option>
                                <option value="cancelled">Cancelled</option>
                                <option value="completed">Completed</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Banner</label>
                            <input type="file" name="banner" id="banner" class="form-control" accept=".png,.jpg,.jpeg,.svg">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Flyer</label>
                            <input type="file" name="flyer" id="flyer" class="form-control" accept=".png,.jpg,.jpeg,.svg">
                        </div>

                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary" id="saveBtn">
                        <span id="saveBtnText">Save Event</span>
                        <span id="saveBtnSpinner" class="spinner-border spinner-border-sm ms-1 d-none" role="status"></span>
                    </button>
                </div>

            </form>

        </div>
    </div>

</div>

<!-- =========================
     TOAST
========================= -->
<div class="toast-container position-fixed top-0 end-0 p-3" style="z-index:9999;">
    <div id="appToast" class="toast text-white border-0">
        <div class="d-flex">
            <div class="toast-body" id="toastMessage"></div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>
    </div>
</div>

<!-- =========================
     JS
========================= -->
<script>

/**
 * Show a Bootstrap toast notification.
 */
function showToast(message, type = 'success') {
    const toastEl = document.getElementById('appToast');
    const msg     = document.getElementById('toastMessage');

    msg.innerText = message;
    toastEl.className = 'toast text-white border-0 ' +
        (type === 'success' ? 'bg-success' : 'bg-danger');

    new bootstrap.Toast(toastEl, { delay: 2500 }).show();
}

/**
 * Safely extract YYYY-MM-DD from any date/datetime string.
 * Returns '' if the value is empty or invalid.
 */
function formatDate(value) {
    if (!value || value.trim() === '' || value === 'null') return '';
    const trimmed = value.toString().trim().substring(0, 10);
    return /^\d{4}-\d{2}-\d{2}$/.test(trimmed) ? trimmed : '';
}

/**
 * Reset the modal back to "Create" state.
 * Called ONLY by the Add Event button.
 */
function resetModal() {
    document.getElementById('eventForm').reset();
    document.getElementById('event_id').value = '';
    document.getElementById('eventModalTitle').innerText = 'Create Event';
}

/**
 * Populate the modal for editing an existing event.
 * NO form.reset() here — that would wipe the values we are about to set.
 */
function editEvent(btn) {
    document.getElementById('eventModalTitle').innerText = 'Edit Event';

    document.getElementById('event_id').value            = btn.dataset.id       || '';
    document.getElementById('title').value               = btn.dataset.title    || '';
    document.getElementById('location').value            = btn.dataset.location || '';
    document.getElementById('venue').value               = btn.dataset.venue    || '';

    document.getElementById('event_date').value          = formatDate(btn.dataset.start);
    document.getElementById('end_date').value            = formatDate(btn.dataset.end);
    document.getElementById('abstract_start_date').value = formatDate(btn.dataset.abstractStart);
    document.getElementById('abstract_end_date').value   = formatDate(btn.dataset.abstractEnd);

    document.getElementById('status').value              = btn.dataset.status   || 'draft';
    document.getElementById('currency').value            = btn.dataset.currency || 'KES';
}

/**
 * Handle form submission (create + edit).
 */
document.getElementById('eventForm').addEventListener('submit', function (e) {
    e.preventDefault();

    const saveBtn    = document.getElementById('saveBtn');
    const btnText    = document.getElementById('saveBtnText');
    const btnSpinner = document.getElementById('saveBtnSpinner');

    // Show loading state
    saveBtn.disabled  = true;
    btnSpinner.classList.remove('d-none');
    btnText.innerText = 'Saving…';

    fetch("<?= base_url('admin/events/save') ?>", {
        method: 'POST',
        headers: { 'X-Requested-With': 'XMLHttpRequest' },
        body: new FormData(this)
    })
    .then(res => res.json())
    .then(data => {

        if (data.status) {
            showToast(data.message, 'success');

            bootstrap.Modal.getInstance(
                document.getElementById('eventModal')
            ).hide();

            this.reset();
            document.getElementById('event_id').value = '';

            setTimeout(() => location.reload(), 800);

        } else {
            showToast(data.message || 'Something went wrong', 'error');
        }
    })
    .catch(() => {
        showToast('Network error. Please try again.', 'error');
    })
    .finally(() => {
        saveBtn.disabled  = false;
        btnSpinner.classList.add('d-none');
        btnText.innerText = 'Save Event';
    });
});

</script>

<?= $this->endSection() ?>