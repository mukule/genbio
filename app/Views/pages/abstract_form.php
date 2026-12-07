<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<?php
$banner = !empty($event['banner_url'])
    ? $event['banner_url']
    : base_url('assets/img/default-banner.png');

$fullName = trim(($user['first_name'] ?? '') . ' ' . ($user['last_name'] ?? ''));
$email    = $user['email'] ?? '';

// EXISTING ABSTRACT (if any)
$title     = $abstract['title'] ?? '';
$content   = $abstract['abstract'] ?? '';
$keywords  = $abstract['keywords'] ?? '';
$topic     = $abstract['topic'] ?? '';
$filePath  = $abstract['file_path'] ?? null;
?>

<!-- EVENT BANNER -->
<div class="hero-banner position-relative mb-4">
    <img src="<?= esc($banner) ?>"
         alt="<?= esc($event['title']) ?>"
         style="width:100%;height:320px;object-fit:cover;">
</div>

<!-- FORM -->
<div class="container py-4">

    <div class="row justify-content-center">
        <div class="col-md-8">

            <div class="card border-0 shadow-sm p-4">

                <h4 class="fw-bold mb-4 text-center">
                    Submit Your Abstract
                </h4>

                <form method="post"
                      action="<?= base_url('abstracts/submit') ?>"
                      enctype="multipart/form-data"
                      id="abstractForm">

                    <?= csrf_field() ?>
                    <input type="hidden" name="event_id" value="<?= esc($event['id']) ?>">

                    <!-- USER INFO -->
                    <div class="mb-3">
                        <label class="form-label">Name</label>
                        <input type="text" class="form-control"
                               value="<?= esc($fullName) ?>" readonly>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-control"
                               value="<?= esc($email) ?>" readonly>
                    </div>

                    <hr>

                    <!-- TITLE -->
                    <div class="mb-3">
                        <label class="form-label">
                            Abstract Title <span class="text-danger">*</span>
                        </label>
                        <input type="text"
                               name="title"
                               class="form-control"
                               value="<?= esc($title) ?>"
                               required>
                    </div>

                    <!-- ABSTRACT -->
                    <div class="mb-3">
                        <label class="form-label">Abstract</label>
                        <textarea name="abstract"
                                  rows="6"
                                  class="form-control"><?= esc($content) ?></textarea>
                    </div>

                    <!-- KEYWORDS + TOPIC -->
                    <div class="row">

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Keywords</label>
                            <input type="text"
                                   name="keywords"
                                   class="form-control"
                                   value="<?= esc($keywords) ?>"
                                   placeholder="AI, Health, Data">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Topic</label>
                            <input type="text"
                                   name="topic"
                                   class="form-control"
                                   value="<?= esc($topic) ?>">
                        </div>

                    </div>

                    <!-- EXISTING FILE -->
                    <?php if (!empty($filePath)): ?>
                        <div class="mb-3">
                            <label class="form-label">Current File</label><br>
                            <a href="<?= base_url('uploads/abstracts/' . $filePath) ?>"
                               target="_blank">
                                View Uploaded PDF
                            </a>
                        </div>
                    <?php endif; ?>

                    <!-- FILE UPLOAD -->
                    <div class="mb-3">
                        <label class="form-label">
                            <?= !empty($filePath) ? 'Replace File (PDF only, max 2MB)' : 'Upload File (PDF only, max 2MB)' ?>
                        </label>

                        <input type="file"
                               name="file"
                               id="fileInput"
                               class="form-control"
                               accept="application/pdf">

                        <small class="text-muted">
                            Only PDF files allowed. Max size 2MB.
                        </small>
                    </div>

                    <!-- SUBMIT -->
                    <button type="submit" class="btn btn-primary w-100">
                        <?= !empty($abstract) ? 'Update Abstract' : 'Submit Abstract' ?>
                    </button>

                </form>

            </div>

        </div>
    </div>

</div>

<!-- FRONTEND VALIDATION -->
<script>
document.getElementById('abstractForm').addEventListener('submit', function (e) {

    const fileInput = document.getElementById('fileInput');
    const file = fileInput.files[0];

    if (file) {

        if (file.type !== 'application/pdf') {
            alert('Only PDF files are allowed.');
            e.preventDefault();
            return;
        }

        const maxSize = 2 * 1024 * 1024;

        if (file.size > maxSize) {
            alert('File must not exceed 2MB.');
            e.preventDefault();
            return;
        }
    }

});
</script>

<?= $this->endSection() ?>