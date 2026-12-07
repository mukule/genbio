<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Welcome to <?= esc($appName ?? getenv('APP_NAME') ?? 'App') ?></title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f7f9fc;
            color: #333;
            margin: 0;
            padding: 0;
        }

        .container {
            width: 90%;
            max-width: 600px;
            margin: 30px auto;
            background: #fff;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 0 10px rgba(0,0,0,0.05);
        }

        h2 {
            color: #203d8d;
        }

        p {
            line-height: 1.6;
        }

        .button {
            display: inline-block;
            background: #203d8d;
            color: #fff !important;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 5px;
            margin-top: 15px;
        }

        .footer {
            font-size: 12px;
            color: #999;
            margin-top: 30px;
            text-align: center;
        }
    </style>
</head>

<body>

<div class="container">

    <h2>Welcome, <?= esc($first_name) ?>!</h2>

    <p>
        Thank you for registering on <?= esc($appName ?? getenv('APP_NAME') ?? 'App') ?>.
        Your account has been successfully created.
    </p>

    <p>You can now log in, register for events and submit abstracts.</p>

    <a href="<?= base_url('/login') ?>" class="button">Go to Login</a>

    <p style="margin-top:20px;">
        If the button doesn’t work, use this link:<br>
        <a href="<?= base_url('/login') ?>"><?= base_url('/login') ?></a>
    </p>

    <div class="footer">
        &copy; <?= date('Y') ?> <?= esc($appName ?? getenv('APP_NAME') ?? 'App') ?>. All rights reserved.
    </div>

</div>

</body>
</html>