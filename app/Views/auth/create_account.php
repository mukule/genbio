<!DOCTYPE html>

<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title); ?></title>

<link rel="shortcut icon" href="<?= base_url('assets/images/logo.png'); ?>" type="image/x-icon">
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
        max-width: 520px;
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

<hr>

<h4 class="text-center mb-3">CREATE ACCOUNT</h4>

<hr>

<?= $this->include('partials/messages'); ?>

<form action="<?= site_url('/register') ?>" method="post">
    <?= csrf_field() ?>

    <!-- FIRST + LAST NAME -->
    <div class="row">
        <div class="col-md-6 mb-3">
            <input type="text" name="first_name" value="<?= old('first_name') ?>"
                   class="form-control" placeholder="First Name"
                   required minlength="2" autocomplete="given-name" autofocus>
        </div>

        <div class="col-md-6 mb-3">
            <input type="text" name="last_name" value="<?= old('last_name') ?>"
                   class="form-control" placeholder="Last Name"
                   required minlength="2" autocomplete="family-name">
        </div>
    </div>

    <!-- EMAIL -->
    <div class="mb-3">
        <input type="email" name="email" value="<?= old('email') ?>"
               class="form-control" placeholder="Email"
               required autocomplete="email">
    </div>

    <!-- PASSWORD -->
    <div class="mb-2 position-relative">
        <input type="password" name="password" id="password"
               class="form-control" placeholder="Password"
               required minlength="6" autocomplete="new-password">

        <i class="bi bi-eye-slash toggle-password"
           data-target="#password"></i>
    </div>

    <small class="text-muted d-block mb-3">
        Use at least 6 characters.
    </small>

    <!-- CONFIRM PASSWORD -->
    <div class="mb-3 position-relative">
        <input type="password" name="confirm_password" id="confirm_password"
               class="form-control" placeholder="Confirm Password"
               required autocomplete="new-password">

        <i class="bi bi-eye-slash toggle-password"
           data-target="#confirm_password"></i>

        <small id="passwordHelp" class="form-text text-danger d-none">
            Passwords do not match.
        </small>
    </div>

    <button type="submit" id="registerBtn" class="btn btn-primary w-100">
        Register
    </button>

    <hr>

    <p class="text-center mb-0">
        Already have an account?
        <a href="<?= site_url('/login') ?>">Login</a>
    </p>
</form>


</div>

<!-- SCRIPTS -->

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
$(document).ready(function () {

    // Password match validation
    $('#password, #confirm_password').on('keyup', function () {
        const password = $('#password').val();
        const confirm = $('#confirm_password').val();

        if (password && confirm && password !== confirm) {
            $('#passwordHelp').removeClass('d-none');
            $('#registerBtn').prop('disabled', true);
        } else {
            $('#passwordHelp').addClass('d-none');
            $('#registerBtn').prop('disabled', false);
        }
    });

    // Prevent double submit
    $('form').on('submit', function () {
        $('#registerBtn').prop('disabled', true).text('Creating account...');
    });

    // Toggle password visibility
    $('.toggle-password').click(function () {
        const input = $($(this).data('target'));
        const type = input.attr('type') === 'password' ? 'text' : 'password';
        input.attr('type', type);

        $(this).toggleClass('bi-eye-slash bi-eye');
    });

});
</script>

</body>
</html>
