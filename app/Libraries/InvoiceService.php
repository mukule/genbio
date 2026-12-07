<?php

namespace App\Libraries;

use Dompdf\Dompdf;
use Dompdf\Options;

class InvoiceService
{
    public function generatePdfRaw(array $data): string
    {
        $membershipModel = new \App\Models\EventMembershipModel();
        $userModel       = new \App\Models\UserModel();
        $eventModel      = new \App\Models\EventModel();
        $ticketModel     = new \App\Models\EventTicketTypeModel();

        // ─────────────────────────────────────────────
        // LOAD MEMBERSHIP
        // ─────────────────────────────────────────────
        $membership = $membershipModel->find($data['membership_id']);

        if (!$membership) {
            return '';
        }

        $user   = $userModel->find($membership['user_id']);
        $event  = $eventModel->find($membership['event_id']);
        $ticket = $ticketModel->find($membership['ticket_type_id']);

        // ─────────────────────────────────────────────
        // CORE DATA
        // ─────────────────────────────────────────────
        $invoiceNo = $membership['invoice_number'] ?? ('INV-' . time());

        $name = trim(($user['first_name'] ?? '') . ' ' . ($user['last_name'] ?? ''));

        $institution = $membership['institution'] ?? 'N/A';

        $eventTitle = $event['title'] ?? 'Event';

        // ─────────────────────────────────────────────
        // VENUE + LOCATION
        // ─────────────────────────────────────────────
        $venue = trim(($event['venue'] ?? '') . ', ' . ($event['location'] ?? ''));

        // ─────────────────────────────────────────────
        // DATE RANGE
        // ─────────────────────────────────────────────
        $start = !empty($event['event_date'])
            ? date('d M Y', strtotime($event['event_date']))
            : 'TBC';

        $end = !empty($event['end_date'])
            ? date('d M Y', strtotime($event['end_date']))
            : '';

        $eventDate = $end ? ($start . ' - ' . $end) : $start;

        // ─────────────────────────────────────────────
        // TICKET DATA
        // ─────────────────────────────────────────────
        $ticketName = $ticket['name'] ?? 'Ticket Type';

        $quantity = (int) $membership['quantity'];

        $unitPrice = (float) ($ticket['sale_price'] ?: $ticket['price'] ?: 0);

        $total = $unitPrice * $quantity;

        $currency = $event['currency'] ?? 'USD';

        $date = date('d M Y');

        $e = fn($s) => htmlspecialchars($s, ENT_QUOTES, 'UTF-8');

        // ─────────────────────────────────────────────
        // LOGO
        // ─────────────────────────────────────────────
        $logo = 'file://' . FCPATH . 'assets/logo2.png';

        // ─────────────────────────────────────────────
        // HTML
        // ─────────────────────────────────────────────
        $html = '
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">

<style>
@page { margin: 40px; }

body {
    font-family: DejaVu Sans, sans-serif;
    font-size: 12px;
    color: #333;
}

/* =========================
   HEADER
========================= */
.header {
    width: 100%;
    margin-bottom: 25px;
    display: table;
}

.logo {
    display: table-cell;
    width: 50%;
    vertical-align: middle;
}

.logo img {
    height: 60px;
}

.invoice-box {
    display: table-cell;
    width: 50%;
    text-align: right;
    vertical-align: middle;
}

.invoice-title {
    font-size: 22px;
    font-weight: bold;
    color: #218b44;
}

.invoice-no {
    font-size: 13px;
    margin-top: 5px;
}

/* =========================
   BODY
========================= */
.box {
    line-height: 1.6;
}

.table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
}

.table th, .table td {
    border: 1px solid #ddd;
    padding: 10px;
}

.table th {
    background: #f5f5f5;
}

.total {
    text-align: right;
    margin-top: 20px;
    font-size: 14px;
    font-weight: bold;
}

/* =========================
   FOOTER
========================= */
.footer {
    position: fixed;
    bottom: 20px;
    left: 0;
    right: 0;
    text-align: center;
    font-size: 10px;
    color: #777;
}
</style>

</head>
<body>

<!-- HEADER -->
<div class="header">

    <div class="logo">
        <img src="' . $logo . '">
    </div>

    <div class="invoice-box">
        <div class="invoice-title">INVOICE</div>
        <div class="invoice-no"># ' . $e($invoiceNo) . '</div>
    </div>

</div>

<!-- INFO -->
<div class="box">
    <strong>Attendee:</strong> ' . $e($name) . '<br>
    <strong>Institution:</strong> ' . $e($institution) . '<br>
    <strong>Event:</strong> ' . $e($eventTitle) . '<br>
    <strong>Date:</strong> ' . $e($eventDate) . '<br>
    <strong>Venue:</strong> ' . $e($venue) . '
</div>

<!-- TABLE -->
<table class="table">
    <tr>
        <th>Description</th>
        <th>Ticket Type</th>
        <th>Qty</th>
        <th>Unit Price</th>
        <th>Total</th>
    </tr>

    <tr>
        <td>Event Registration</td>
        <td>' . $e($ticketName) . '</td>
        <td>' . $quantity . '</td>
        <td>' . $currency . ' ' . number_format($unitPrice, 2) . '</td>
        <td>' . $currency . ' ' . number_format($total, 2) . '</td>
    </tr>
</table>

<!-- TOTAL -->
<div class="total">
    TOTAL: ' . $currency . ' ' . number_format($total, 2) . '
</div>

<!-- FOOTER -->
<div class="footer">
    System Generated Invoice – GenBio
</div>

</body>
</html>';

        // ─────────────────────────────────────────────
        // DOMPDF
        // ─────────────────────────────────────────────
        $options = new Options();
        $options->set('isRemoteEnabled', true);
        $options->set('chroot', FCPATH);

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        return $dompdf->output();
    }
}