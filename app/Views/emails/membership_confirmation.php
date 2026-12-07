<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Event Registration Confirmation</title>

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
            font-size: 18px;
            font-weight: bold;
            color: #203d8d;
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

    <h2>Hello <?= esc($first_name ?? 'Participant') ?>,</h2>

    <p>
        Your event registration has been received successfully.
        Below are your registration details.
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
            Pending Payment
        </div>

    </div>

    <!-- PAYMENT INFO -->
    <div class="box">

        <div class="row">
            <span class="label">Total Amount:</span>
        </div>

        <div class="amount">
            <?= esc($currency ?? 'KES') ?> <?= number_format($total ?? 0, 2) ?>
        </div>

        <p style="margin-top:10px;">
            Please complete your payment to confirm your spot.
        </p>

    </div>

    <!-- ACTION -->
    <a href="<?= base_url('/') ?>" class="button">
        View My Registration
    </a>

    <p style="margin-top:20px;">
        If you did not make this request, please ignore this email.
    </p>

    <div class="footer">
        &copy; <?= date('Y') ?> <?= esc($appName ?? getenv('APP_NAME') ?? 'App') ?>. All rights reserved.
    </div>

</div>

</body>
</html>