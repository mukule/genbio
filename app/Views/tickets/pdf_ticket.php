<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<style>

* { box-sizing: border-box; margin: 0; padding: 0; }

body {
    font-family: 'DejaVu Sans', Arial, sans-serif;
    background: #f0f0f0;
    padding: 20px;
}

/* ── OUTER WRAPPER ── */
.ticket-wrap {
    width: 700px;
    background: #fff;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 4px 16px rgba(0,0,0,0.12);
}

/* ── HEADER BANNER ── */
.header-banner {
    background: #003366;
    color: #fff;
    padding: 14px 20px;
    font-size: 11px;
    text-transform: uppercase;
    letter-spacing: 1.2px;
}

.header-banner h2 {
    margin: 4px 0 0;
    font-size: 17px;
    letter-spacing: 0.5px;
    line-height: 1.2;
}

/* ── BODY TABLE ── */
.body-table {
    width: 100%;
    border-collapse: collapse;
}

/* MAIN CELL */
.cell-main {
    width: 530px;
    padding: 14px 20px 14px 20px;
    vertical-align: top;
    border-right: 2px dashed #ccc;
}

/* STUB CELL */
.cell-stub {
    width: 170px;
    background: #f9f9f9;
    padding: 14px 16px;
    vertical-align: middle;
    text-align: center;
}

/* ── ATTENDEE ROW ── */
.attendee-table {
    width: 100%;
    border-collapse: collapse;
}

.attendee-name {
    font-size: 19px;
    font-weight: bold;
    color: #003366;
    margin: 2px 0 10px;
}

.pass-label {
    font-size: 10px;
    font-weight: bold;
    color: #888;
    text-transform: uppercase;
    letter-spacing: 1px;
    margin-bottom: 2px;
}

.meta p {
    font-size: 12px;
    color: #555;
    margin: 3px 0;
}

.meta strong {
    color: #222;
}

/* QR */
.qr-cell {
    width: 90px;
    vertical-align: top;
    text-align: center;
    padding-left: 12px;
}

.qr-cell img {
    width: 80px;
    height: 80px;
    border: 1px solid #ddd;
}

.qr-cell p {
    font-size: 9px;
    color: #aaa;
    margin-top: 4px;
    letter-spacing: 0.5px;
    text-transform: uppercase;
}

/* ── FOOTER ── */
.footer-bar {
    border-top: 1px solid #eef0f4;
    margin-top: 12px;
    padding-top: 8px;
    font-size: 10px;
    font-weight: bold;
    color: #003366;
    letter-spacing: 0.4px;
}

/* ── STUB ── */
.stub-label {
    font-size: 9px;
    font-weight: bold;
    color: #888;
    letter-spacing: 2px;
    text-transform: uppercase;
    margin-bottom: 12px;
}

.stub-name {
    font-size: 11px;
    font-weight: bold;
    color: #003366;
    line-height: 1.4;
    margin-bottom: 6px;
}

.stub-id {
    font-size: 9px;
    color: #aaa;
    word-break: break-all;
}

</style>
</head>
<body>

<?php
// ── DATA PREP ──────────────────────────────────────────────────────────────
$name       = trim(($user['first_name'] ?? '') . ' ' . ($user['last_name'] ?? ''));
$ticketId   = $payment['checkout_request_id']
           ?? $membership['id']
           ?? ('TCK-' . time());
$eventTitle = $event['title']      ?? 'Event';
$venue      = trim(($event['venue'] ?? '') . ', ' . ($event['location'] ?? ''));
$date       = !empty($event['event_date'])
                ? date('d M Y', strtotime($event['event_date']))
                : 'TBC';
$topicTitle = $topic['title']      ?? 'General';
$ticketType = $ticket['name']      ?? 'General Admission';
$org        = $user['institution'] ?? 'N/A';
?>

<div class="ticket-wrap">

    <!-- HEADER -->
    <div class="header-banner">
        <?= esc($topicTitle) ?>
        <h2><?= esc($eventTitle) ?></h2>
    </div>

    <!-- BODY -->
    <table class="body-table">
        <tr>

            <!-- MAIN -->
            <td class="cell-main">
                <table class="attendee-table">
                    <tr>
                        <td>
                            <div class="pass-label">Attendee Pass</div>
                            <div class="attendee-name"><?= esc($name) ?></div>
                            <div class="meta">
                                <p><strong>Organization:</strong> <?= esc($org) ?></p>
                                <p><strong>Topic:</strong> <?= esc($topicTitle) ?></p>
                                <p><strong>Date:</strong> <?= esc($date) ?></p>
                                <p><strong>Location:</strong> <?= esc($venue) ?></p>
                            </div>
                        </td>
                        <td class="qr-cell">
                            <img src="<?= esc($qr) ?>" alt="QR Code">
                            <p>Scan to verify</p>
                        </td>
                    </tr>
                </table>

                <div class="footer-bar">
                    TICKET ID: <?= esc($ticketId) ?> &nbsp;|&nbsp; <?= esc(strtoupper($ticketType)) ?>
                </div>
            </td>

            <!-- STUB -->
            <td class="cell-stub">
                <div class="stub-label">Congress Stub<br>Keep This Part</div>
                <div class="stub-name"><?= esc($name) ?></div>
                <div class="stub-id">#<?= esc($ticketId) ?></div>
            </td>

        </tr>
    </table>

</div>

</body>
</html>