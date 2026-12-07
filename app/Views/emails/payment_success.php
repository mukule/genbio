<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Payment Successful</title>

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
            color: #1e7e34;
        }

        .box {
            background: #f4f6fb;
            padding: 15px;
            border-radius: 6px;
            margin-top: 15px;
        }

        .row {
            margin-bottom: 8px;
        }

        .label {
            font-weight: bold;
        }

        .amount {
            font-size: 20px;
            font-weight: bold;
            color: #1e7e34;
        }

        .status {
            color: #1e7e34;
            font-weight: bold;
        }

        .button {
            display: inline-block;
            background: #1e7e34;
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

        .success-banner {
            background: #e6f4ea;
            border-left: 5px solid #1e7e34;
            padding: 12px;
            border-radius: 6px;
            margin-bottom: 15px;
        }
    </style>
</head>

<body>

<div class="container">

    <div class="success-banner">
        🎉 Payment Successfully Received
    </div>

    <h2>Hello <?= esc($first_name ?? 'Participant') ?>,</h2>

    <p>
        Thank you for your payment. Your registration has been successfully confirmed.
    </p>

    <!-- EVENT INFO -->
    <div class="box">

        <div class="row">
            <span class="label">Event:</span>
            <?= esc($event_title ?? '') ?>
        </div>

        <div class="row">
            <span class="label">Course / Topic:</span>
            <?= esc($topic_title ?? 'N/A') ?>
        </div>

        <div class="row">
            <span class="label">Ticket Type:</span>
            <?= esc($ticket_name ?? '') ?>
        </div>

        <div class="row">
            <span class="label">Quantity:</span>
            <?= esc($quantity ?? 1) ?>
        </div>

        <div class="row">
            <span class="label">Status:</span>
            <span class="status">Paid & Confirmed</span>
        </div>

    </div>

    <!-- PAYMENT INFO -->
    <div class="box">

        <div class="row">
            <span class="label">Total Paid:</span>
        </div>

        <div class="amount">
            <?= esc($currency ?? 'KES') ?> <?= number_format($total ?? 0, 2) ?>
        </div>

        <div class="row" style="margin-top:10px;">
            <span class="label">Transaction Ref:</span>
            <?= esc($payment_ref ?? 'N/A') ?>
        </div>

        <p style="margin-top:10px;">
            Your ticket is now confirmed. You can download or present it at entry.
        </p>

    </div>

    <!-- ACTION -->
    <?php if (!empty($ticket_url)): ?>
        <a href="<?= esc($ticket_url) ?>" class="button">
            Download Ticket
        </a>
    <?php else: ?>
        <a href="<?= base_url('dashboard') ?>" class="button">
            View My Ticket
        </a>
    <?php endif; ?>

    <p style="margin-top:20px;">
        If you did not make this payment, please contact support immediately.
    </p>

    <div class="footer">
        &copy; <?= date('Y') ?> <?= esc($appName ?? getenv('APP_NAME') ?? 'App') ?>. All rights reserved.
    </div>

</div>

</body>
</html>