<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title); ?></title>

    <link rel="shortcut icon" href="<?= base_url('logo.png'); ?>" type="image/x-icon">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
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

        .toggle-password {
            position: absolute;
            top: 50%;
            right: 15px;
            transform: translateY(-50%);
            cursor: pointer;
        }
    </style>
</head>

<body>

<div class="auth-card">

    <!-- LOGO -->
    <div class="text-center mb-3">
        <img src="<?= base_url('logo.png'); ?>" alt="Logo" style="max-width: 120px;">
    </div>

    <h3 class="text-center mb-3">SIGN IN</h3>

    <?= $this->include('partials/messages'); ?>

    <form action="<?= base_url('/login') ?>" method="post">
        <?= csrf_field() ?>

        <!-- EMAIL -->
        <div class="mb-3">
            <input type="email"
                   name="email"
                   id="email"
                   class="form-control"
                   placeholder="Enter Email"
                   value="<?= old('email') ?>"
                   required>
        </div>

        <!-- PASSWORD -->
        <div class="mb-3 position-relative">
            <input type="password"
                   name="password"
                   id="password"
                   class="form-control"
                   placeholder="Enter Password"
                   required>

            <i class="bi bi-eye-slash toggle-password"></i>
        </div>

        <!-- REMEMBER ME -->
        <div class="form-check mb-3">
            <input class="form-check-input"
                   type="checkbox"
                   name="remember"
                   id="remember"
                   value="1">

            <label class="form-check-label" for="remember">
                Remember me
            </label>
        </div>

        <button type="submit" class="btn btn-primary w-100">
            Login
        </button>

        <a href="<?= base_url('/password') ?>"
           class="btn btn-link d-block mt-2 text-center">
            Forgot Password?
        </a>

        <hr>

        <p class="text-center mb-0">
            New here?
            <a href="<?= base_url('/register') ?>">Create account</a>
        </p>
    </form>

</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
$(document).ready(function () {

    $('.toggle-password').click(function () {
        const input = $('#password');
        const type = input.attr('type') === 'password' ? 'text' : 'password';
        input.attr('type', type);

        $(this).toggleClass('bi-eye bi-eye-slash');
    });

});
</script>

</body>
</html>