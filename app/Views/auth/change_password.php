<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title); ?></title>

    <link rel="shortcut icon" href="<?= base_url('logo.png'); ?>" type="image/x-icon">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('css/auth.css'); ?>">

    <style>
        body {
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f8f9fa;
        }

        .auth-card {
            width: 100%;
            max-width: 420px;
            padding: 2rem;
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 8px 24px rgba(0,0,0,0.08);
        }
    </style>
</head>

<body>

<div class="auth-card">

    <div class="text-center mb-3">
        <img src="<?= base_url('logo.png'); ?>" style="max-width:120px;">
    </div>

    <h3 class="text-center mb-3">Reset Password</h3>

    <?= $this->include('partials/messages'); ?>

    <form action="<?= base_url('/reset-password') ?>" method="post">
        <?= csrf_field() ?>

        <!-- TOKEN -->
        <input type="hidden" name="token" value="<?= esc($token) ?>">

        <!-- NEW PASSWORD -->
        <div class="mb-3">
            <input type="password"
                   name="password"
                   class="form-control"
                   placeholder="New Password"
                   required
                   minlength="6">
        </div>

        <!-- CONFIRM PASSWORD -->
        <div class="mb-3">
            <input type="password"
                   name="confirm_password"
                   class="form-control"
                   placeholder="Confirm Password"
                   required
                   minlength="6">
        </div>

        <button class="btn btn-primary w-100">
            Update Password
        </button>

        <hr>

        <p class="text-center mb-0">
            <a href="<?= base_url('/login') ?>" class="btn btn-link d-block mt-2">
                Back to login
            </a>
        </p>
    </form>

</div>

</body>
</html>