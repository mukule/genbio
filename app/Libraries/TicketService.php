<?php

namespace App\Libraries;

use Dompdf\Dompdf;
use Dompdf\Options;
use Endroid\QrCode\Builder\Builder;
use Endroid\QrCode\Writer\PngWriter;

class TicketService
{
    private const W = 700;
    private const H = 255;

    // =========================
    // QR GENERATOR
    // =========================
    public function generateQr(string $text): string
    {
        $result = (new Builder(
            writer: new PngWriter(),
            data:   $text,
            size:   200,
            margin: 0
        ))->build();

        return $result->getDataUri();
    }

    // =========================
    // PDF GENERATION
    // =========================
    public function generatePdfRaw(array $data): string
    {
        // ─────────────────────────────
        // CORE IDS (IMPORTANT CHANGE: USE UUID)
        // ─────────────────────────────
        $membership = $data['membership'] ?? [];

        $ticketId = $membership['uuid']
            ?? $membership['invoice_number']
            ?? ('TCK-' . $membership['id'] ?? time());

        // QR should ALWAYS point to UUID verification
        $qrUrl = base_url('ticket/verify/' . $ticketId);

        // ─────────────────────────────
        // EVENT DATA
        // ─────────────────────────────
        $eventTitle = $data['event']['title'] ?? 'Event';

        $venue = trim(
            ($data['event']['venue'] ?? '') . ', ' .
            ($data['event']['location'] ?? '')
        );

        $start = !empty($data['event']['event_date'])
            ? date('d M Y', strtotime($data['event']['event_date']))
            : 'TBC';

        $end = !empty($data['event']['end_date'])
            ? date('d M Y', strtotime($data['event']['end_date']))
            : '';

        $date = $end ? ($start . ' - ' . $end) : $start;

        // ─────────────────────────────
        // TICKET DATA
        // ─────────────────────────────
        $ticketType = strtoupper($data['ticket']['name'] ?? 'GENERAL ADMISSION');
        $topicTitle = $data['topic']['title'] ?? 'General';

        // ─────────────────────────────
        // PAYMENT (SOURCE OF TRUTH)
        // ─────────────────────────────
        $payment = $data['payment'] ?? [];

        $total = (float) ($payment['amount'] ?? 0);
        $currency = $payment['currency']
            ?? ($data['event']['currency'] ?? 'USD');

        // ─────────────────────────────
        // QR
        // ─────────────────────────────
        $qr = $this->generateQr($qrUrl);

        $e = fn($s) => htmlspecialchars($s, ENT_QUOTES, 'UTF-8');

        $bg = 'file://' . FCPATH . 'assets/ticket-bg.png';

        // ─────────────────────────────
        // HTML
        // ─────────────────────────────
        $html = '
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">

<style>
@page { margin: 0; }

body {
    margin: 0;
    padding: 0;
    font-family: DejaVu Sans, sans-serif;
}

.ticket {
    position: relative;
    width: ' . self::W . 'px;
    height: ' . self::H . 'px;
    overflow: hidden;
}

/* BACKGROUND */
.bg {
    position: absolute;
    width: 100%;
    height: 100%;
}

/* TITLE */
.title {
    position: absolute;
    top: 28px;
    left: 40px;
    right: 160px;

    color: #fff;
    font-size: 28px;
    font-weight: bold;
    line-height: 1;
}

/* TOPIC */
.topic {
    position: absolute;
    top: 130px;
    left: 40px;
    right: 160px;

    color: #fff;
    font-size: 13px;
}

/* META */
.meta {
    position: absolute;
    bottom: 18px;
    left: 40px;

    color: #fff;
    font-size: 11px;
    line-height: 1.4;
}

/* QR */
.qr-box {
    position: absolute;
    top: 50%;
    right: 30px;
    transform: translateY(-50%);
    background: #fff;
    padding: 10px;
    border-radius: 6px;
}

.qr-box img {
    width: 80px;
    height: 80px;
}
</style>

</head>
<body>

<div class="ticket">

    <img class="bg" src="' . $bg . '">

    <div class="title">' . $e($eventTitle) . '</div>

    <div class="topic">' . $e($topicTitle) . '</div>

    <div class="meta">
        ' . $e($date) . '<br>
        ' . $e($venue) . '<br><br>

        QTY: ' . (int) ($membership['quantity'] ?? 1) . ' |
        TOTAL: ' . $currency . ' ' . number_format($total, 2) . ' |
        ' . $e($ticketType) . '
    </div>

    <div class="qr-box">
        <img src="' . $qr . '">
    </div>

</div>

</body>
</html>';

        // ─────────────────────────────
        // DOMPDF
        // ─────────────────────────────
        $options = new Options();
        $options->set('isRemoteEnabled', true);
        $options->set('chroot', FCPATH);

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper([0, 0, self::W * 0.75, self::H * 0.75]);
        $dompdf->render();

        return $dompdf->output();
    }
}