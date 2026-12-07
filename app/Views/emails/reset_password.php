<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Password Reset Request</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f6f9;
            margin: 0;
            padding: 0;
        }

        .container {
            max-width: 600px;
            margin: 40px auto;
            background: #ffffff;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
        }

        h2 {
            color: #0d6efd;
        }

        p {
            line-height: 1.6;
            color: #333;
        }

        .btn {
            display: inline-block;
            margin-top: 20px;
            padding: 12px 18px;
            background: #0d6efd;
            color: #ffffff !important;
            text-decoration: none;
            border-radius: 6px;
        }

        .footer {
            margin-top: 30px;
            font-size: 12px;
            color: #888;
            text-align: center;
        }

        .link-box {
            background: #f1f3f5;
            padding: 10px;
            border-radius: 6px;
            word-break: break-all;
            font-size: 13px;
        }
    </style>
</head>
<body>

<div class="container">

    <h2>Password Reset Request</h2>

    <p>Hello <?= esc($name) ?>,</p>

    <p>
        We received a request to reset your password. Click the button below to set a new password:
    </p>

    <p>
        <a class="btn" href="<?= esc($link) ?>">Reset Your Password</a>
    </p>

    <p>If the button doesn’t work, copy and paste this link into your browser:</p>

    <div class="link-box">
        <?= esc($link) ?>
    </div>

    <p style="margin-top: 20px;">
        This link will expire in <strong>1 hour</strong>. If you did not request this, you can ignore this email.
    </p>

    <div class="footer">
        © <?= date('Y') ?> <?= esc($appName ?? 'App') ?>. All rights reserved.
    </div>

</div>

</body>
</html>