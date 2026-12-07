<?= $this->extend('layouts/dashboard') ?>
<?= $this->section('content') ?>

<div class="container-fluid px-4 mb-4">

    <!-- HEADER -->
    <div class="d-flex justify-content-between align-items-center mt-4 mb-3">
        <h4 class="mb-0"><?= esc($event['title']) ?></h4>

        <a href="<?= base_url('admin/events') ?>" class="btn btn-outline-secondary">
            &larr; Back
        </a>
    </div>

    <hr>

    <div class="row g-4">

        <!-- LEFT: MEDIA -->
        <div class="col-md-4">

            <div class="card mb-3 border-0 shadow-sm text-center p-2">
                <img
                    src="<?= !empty($event['banner'])
                            ? base_url('assets/uploads/events/' . $event['banner'])
                            : 'https://via.placeholder.com/600x400?text=No+Banner' ?>"
                    class="img-fluid"
                    style="height:220px;object-fit:contain;width:100%;background:#f8f9fa;"
                >
            </div>

            <div class="card border-0 shadow-sm text-center p-2">
                <img
                    src="<?= !empty($event['flyer'])
                            ? base_url('assets/uploads/events/' . $event['flyer'])
                            : 'https://via.placeholder.com/600x400?text=No+Flyer' ?>"
                    class="img-fluid"
                    style="height:220px;object-fit:contain;width:100%;background:#f8f9fa;"
                >
            </div>

            <!-- TERMS PREVIEW -->
            <div class="card border-0 shadow-sm mt-3 p-3">

                <div class="d-flex justify-content-between align-items-center mb-2">
                    <h6 class="fw-bold mb-0">Terms &amp; Conditions</h6>

                    <button
                        class="btn btn-sm btn-primary"
                        data-bs-toggle="modal"
                        data-bs-target="#termsModal"
                    >
                        <?= empty($terms['content'] ?? null) ? 'Add' : 'Edit' ?>
                    </button>
                </div>

                <?php if (!empty($terms['content'])): ?>
                    <div class="text-muted small">
                        <?= nl2br(esc(substr(strip_tags($terms['content']), 0, 180))) ?>...
                    </div>

                    <button class="btn btn-link p-0 mt-2"
                        data-bs-toggle="modal"
                        data-bs-target="#termsModal">
                        View Full Terms
                    </button>
                <?php else: ?>
                    <p class="text-muted small mb-0">No terms added yet.</p>
                <?php endif; ?>

            </div>

            <!-- Abstracts -->

            <div class="card border-0 shadow-sm mt-3 p-3">

              

                <a href="<?= base_url('admin/event_abstracts/' . $event['uuid']) ?>" 
                class="btn btn-outline-primary w-100">
                    Submitted Abstracts
                </a>

            </div>

        </div>

        <!-- RIGHT: DETAILS -->
        <div class="col-md-8">

            <!-- EVENT DETAILS -->
            <div class="card border-0 shadow-sm p-3">
                <h4 class="fw-bold mb-3">Event Details</h4>

                <p><strong>Location:</strong> <?= esc($event['location']) ?></p>

                <?php if (!empty($event['venue'])): ?>
                    <p><strong>Venue:</strong> <?= esc($event['venue']) ?></p>
                <?php endif; ?>

                <p><strong>Start:</strong> <?= date('d M Y', strtotime($event['event_date'])) ?></p>
                <p><strong>End:</strong> <?= date('d M Y', strtotime($event['end_date'])) ?></p>

                <p><strong>Abstract Submission:</strong></p>

                    <?php if (!empty($event['abstract_start_date']) || !empty($event['abstract_end_date'])): ?>
                        <p class="mb-1">
                            Start: <?= !empty($event['abstract_start_date']) ? date('d M Y', strtotime($event['abstract_start_date'])) : 'N/A' ?>
                        </p>

                        <p>
                            Deadline: <?= !empty($event['abstract_end_date']) ? date('d M Y', strtotime($event['abstract_end_date'])) : 'N/A' ?>
                        </p>
                    <?php else: ?>
                        <p class="text-muted">No abstract submission window set.</p>
                    <?php endif; ?>
            </div>

            <!-- TICKETS -->
            <div class="card border-0 shadow-sm mt-4 p-3">

                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold mb-0">Ticket Types</h5>

                    <button
                        class="btn btn-sm btn-primary"
                        data-bs-toggle="modal"
                        data-bs-target="#ticketModal"
                        onclick="resetTicketForm(<?= $event['id'] ?>)"
                    >
                        Add Ticket
                    </button>
                </div>

                <?php if (!empty($tickets)): ?>
                    <table class="table table-sm align-middle">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Price</th>
                                
                                <th>Sale Period</th>
                                <th>Status</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($tickets as $ticket): ?>
                                <tr>
                                    <td><?= esc($ticket['name']) ?></td>

                                    <td>
                                        <?php if (!empty($ticket['on_sale'])): ?>
                                            <span class="text-decoration-line-through text-muted small">
                                                <?= esc($event['currency']) ?> <?= number_format($ticket['price'], 2) ?>
                                            </span><br>
                                            <strong class="text-success">
                                                <?= esc($event['currency']) ?> <?= number_format($ticket['final_price'], 2) ?>
                                            </strong>
                                        <?php else: ?>
                                          <?= esc($event['currency']) ?>   <strong><?= number_format($ticket['price'], 2) ?></strong>
                                        <?php endif; ?>
                                    </td>

                                   

                                    <td>
                                        <?php if (!empty($ticket['sale_start']) || !empty($ticket['sale_end'])): ?>
                                            <div class="small">
                                                <?php if (!empty($ticket['sale_start'])): ?>
                                                    Start: <?= date('d M Y', strtotime($ticket['sale_start'])) ?><br>
                                                <?php endif; ?>
                                                <?php if (!empty($ticket['sale_end'])): ?>
                                                    End: <?= date('d M Y', strtotime($ticket['sale_end'])) ?>
                                                <?php endif; ?>
                                            </div>
                                        <?php else: ?>
                                            <span class="text-muted small">No sale period</span>
                                        <?php endif; ?>
                                    </td>

                                    <td>
                                        <?php if ($ticket['is_active']): ?>
                                            <span class="badge bg-success">Active</span>
                                        <?php else: ?>
                                            <span class="badge bg-danger">Inactive</span>
                                        <?php endif; ?>
                                    </td>

                                    <td>
                                        <button
                                            class="btn btn-sm btn-outline-primary"
                                            data-bs-toggle="modal"
                                            data-bs-target="#ticketModal"
                                            onclick='editTicket(<?= json_encode($ticket) ?>)'>
                                            Edit
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <p class="text-muted">No tickets added yet.</p>
                <?php endif; ?>

            </div>

            <!-- TOPICS -->
            <div class="card border-0 shadow-sm mt-4 p-3">

                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold mb-0">Pre-Conference Courses</h5>

                    <button class="btn btn-sm btn-primary"
                        data-bs-toggle="modal"
                        data-bs-target="#topicModal"
                        onclick="resetTopicForm(<?= $event['id'] ?>)">
                        Add Topic
                    </button>
                </div>

                <?php if (!empty($topics)): ?>
                    <ul class="list-group list-group-flush">
                        <?php foreach ($topics as $topic): ?>
                            <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                                <span><?= esc($topic['title']) ?></span>

                                <button class="btn btn-sm btn-outline-primary"
                                    data-bs-toggle="modal"
                                    data-bs-target="#topicModal"
                                    onclick='editTopic(<?= json_encode($topic) ?>)'>
                                    Edit
                                </button>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php else: ?>
                    <p class="text-muted">No topics added yet.</p>
                <?php endif; ?>

            </div>

        </div>
    </div>
</div>


<!-- ======================================================
     MODAL: TERMS & CONDITIONS
====================================================== -->
<div class="modal fade" id="termsModal" tabindex="-1" aria-labelledby="termsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">

            <form id="termsForm">

                <div class="modal-header">
                    <h5 class="modal-title" id="termsModalLabel">Terms &amp; Conditions</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <input type="hidden" name="event_id" value="<?= $event['id'] ?>">

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Content</label>
                        <textarea
                            id="description"
                            name="content"
                            class="form-control"
                            rows="12"
                        ><?= esc($terms['content'] ?? '') ?></textarea>
                        <div class="invalid-feedback">Please enter the terms content.</div>
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary" id="termsSaveBtn">
                        <span class="spinner-border spinner-border-sm d-none me-1" id="termsSpinner"></span>
                        Save Terms
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>


<!-- ======================================================
     MODAL: TICKET TYPE (Add / Edit)
====================================================== -->
<div class="modal fade" id="ticketModal" tabindex="-1" aria-labelledby="ticketModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">

            <form id="ticketForm">

                <div class="modal-header">
                    <h5 class="modal-title" id="ticketModalLabel">Add Ticket Type</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <input type="hidden" name="id" id="ticket_id">
                    <input type="hidden" name="event_id" id="ticket_event_id">

                    <div class="row g-3">

                        <div class="col-12">
                            <label class="form-label fw-semibold">Ticket Name <span class="text-danger">*</span></label>
                            <input
                                type="text"
                                name="name"
                                id="ticket_name"
                                class="form-control"
                                placeholder="e.g. VIP, Early Bird, General Admission"
                                required
                            >
                            <div class="invalid-feedback">Ticket name is required.</div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Price <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text">KES</span>
                                <input
                                    type="number"
                                    name="price"
                                    id="ticket_price"
                                    class="form-control"
                                    min="0"
                                    step="0.01"
                                    placeholder="0.00"
                                    required
                                >
                            </div>
                            <div class="invalid-feedback">Price is required.</div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">
                                Sale / Discounted Price
                                <span class="text-muted small">(optional)</span>
                            </label>
                            <div class="input-group">
                                <span class="input-group-text">KES</span>
                                <input
                                    type="number"
                                    name="sale_price"
                                    id="ticket_sale_price"
                                    class="form-control"
                                    min="0"
                                    step="0.01"
                                    placeholder="Leave blank if no discount"
                                >
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">
                                Quantity
                                <span class="text-muted small">(0 = unlimited)</span>
                            </label>
                            <input
                                type="number"
                                name="quantity"
                                id="ticket_quantity"
                                class="form-control"
                                min="0"
                                value="0"
                            >
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Status</label>
                            <div class="form-check form-switch mt-2">
                                <input
                                    class="form-check-input"
                                    type="checkbox"
                                    name="is_active"
                                    id="ticket_is_active"
                                    value="1"
                                    checked
                                >
                                <label class="form-check-label" for="ticket_is_active">Active</label>
                            </div>
                        </div>

                        <div class="col-12">
                            <hr class="my-1">
                            <p class="text-muted small mb-2">
                                Sale period — only required if you want to restrict when this ticket can be purchased.
                            </p>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Sale Start</label>
                            <input
                                type="date"
                                name="sale_start"
                                id="ticket_sale_start"
                                class="form-control"
                            >
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Sale End</label>
                            <input
                                type="date"
                                name="sale_end"
                                id="ticket_sale_end"
                                class="form-control"
                            >
                        </div>

                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary" id="ticketSaveBtn">
                        <span class="spinner-border spinner-border-sm d-none me-1" id="ticketSpinner"></span>
                        Save Ticket
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>


<!-- ======================================================
     MODAL: TOPIC (Add / Edit)
====================================================== -->
<div class="modal fade" id="topicModal" tabindex="-1" aria-labelledby="topicModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">

            <form id="topicForm">

                <div class="modal-header">
                    <h5 class="modal-title" id="topicModalLabel">Add Topic</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <input type="hidden" name="id" id="topic_id">
                    <input type="hidden" name="event_id" id="topic_event_id">

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Topic Title <span class="text-danger">*</span></label>
                        <input
                            type="text"
                            name="title"
                            id="topic_title"
                            class="form-control"
                            placeholder="e.g. Introduction to Laravel"
                            required
                        >
                        <div class="invalid-feedback">Topic title is required.</div>
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary" id="topicSaveBtn">
                        <span class="spinner-border spinner-border-sm d-none me-1" id="topicSpinner"></span>
                        Save Topic
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>


<!-- ======================================================
     SCRIPTS
====================================================== -->
<script>

// --------------------------------------------------------
// Helpers
// --------------------------------------------------------

function setLoading(btnId, spinnerId, loading) {
    const btn     = document.getElementById(btnId);
    const spinner = document.getElementById(spinnerId);
    btn.disabled  = loading;
    spinner.classList.toggle('d-none', !loading);
}

function postAjax(url, formData, onSuccess, onError) {
    return fetch(url, {
        method : 'POST',
        headers: { 'X-Requested-With': 'XMLHttpRequest' },
        body   : formData
    })
    .then(r => r.json())
    .then(data => {
        if (data.status) {
            onSuccess(data);
        } else {
            onError(data.message || 'An error occurred.');
        }
    })
    .catch(() => onError('Network error. Please try again.'));
}

// --------------------------------------------------------
// TERMS
// --------------------------------------------------------



document.getElementById('termsForm').addEventListener('submit', function (e) {
    e.preventDefault();

    setLoading('termsSaveBtn', 'termsSpinner', true);

    postAjax(
        '<?= base_url('admin/events/terms/save') ?>',
        new FormData(this),
        function () { location.reload(); },
        function (msg) {
            setLoading('termsSaveBtn', 'termsSpinner', false);
            alert(msg);
        }
    );
});

// --------------------------------------------------------
// TICKETS
// --------------------------------------------------------

function resetTicketForm(eventId) {
    document.getElementById('ticketModalLabel').textContent = 'Add Ticket Type';
    document.getElementById('ticketForm').reset();
    document.getElementById('ticket_id').value       = '';
    document.getElementById('ticket_event_id').value = eventId;
    document.getElementById('ticket_is_active').checked = true;
    document.getElementById('ticket_quantity').value = 0;
}

function editTicket(ticket) {
    document.getElementById('ticketModalLabel').textContent = 'Edit Ticket Type';

    document.getElementById('ticket_id').value         = ticket.id;
    document.getElementById('ticket_event_id').value   = ticket.event_id;
    document.getElementById('ticket_name').value       = ticket.name;
    document.getElementById('ticket_price').value      = ticket.price;
    document.getElementById('ticket_sale_price').value = ticket.sale_price ?? '';
    document.getElementById('ticket_quantity').value   = ticket.quantity;
    document.getElementById('ticket_is_active').checked = ticket.is_active == 1;

    // dates: strip time component if present
    document.getElementById('ticket_sale_start').value = ticket.sale_start
        ? ticket.sale_start.substring(0, 10) : '';
    document.getElementById('ticket_sale_end').value = ticket.sale_end
        ? ticket.sale_end.substring(0, 10) : '';
}

document.getElementById('ticketForm').addEventListener('submit', function (e) {
    e.preventDefault();

    if (!this.checkValidity()) {
        this.classList.add('was-validated');
        return;
    }

    setLoading('ticketSaveBtn', 'ticketSpinner', true);

    postAjax(
        '<?= base_url('admin/tickets/save') ?>',
        new FormData(this),
        function () { location.reload(); },
        function (msg) {
            setLoading('ticketSaveBtn', 'ticketSpinner', false);
            alert(msg);
        }
    );
});

// --------------------------------------------------------
// TOPICS
// --------------------------------------------------------

function resetTopicForm(eventId) {
    document.getElementById('topicModalLabel').textContent = 'Add Topic';
    document.getElementById('topicForm').reset();
    document.getElementById('topic_id').value       = '';
    document.getElementById('topic_event_id').value = eventId;
}

function editTopic(topic) {
    document.getElementById('topicModalLabel').textContent = 'Edit Topic';
    document.getElementById('topic_id').value       = topic.id;
    document.getElementById('topic_event_id').value = topic.event_id;
    document.getElementById('topic_title').value    = topic.title;
}

document.getElementById('topicForm').addEventListener('submit', function (e) {
    e.preventDefault();

    if (!this.checkValidity()) {
        this.classList.add('was-validated');
        return;
    }

    setLoading('topicSaveBtn', 'topicSpinner', true);

    postAjax(
        '<?= base_url('admin/topics/save') ?>',
        new FormData(this),
        function () { location.reload(); },
        function (msg) {
            setLoading('topicSaveBtn', 'topicSpinner', false);
            alert(msg);
        }
    );
});

</script>

<?= $this->endSection() ?>