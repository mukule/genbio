<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\EventMembershipModel;
use App\Models\EventModel;
use App\Models\EventTicketTypeModel;
use App\Models\EventTopicModel;
use App\Models\UserModel;
use App\Models\PaymentModel;
use App\Libraries\Pesapal;

class EventMembershipController extends BaseController
{
    public function apply()
    {
        if ($this->request->getMethod() !== 'POST') {
            return redirect()->back()->with('error', 'Invalid request');
        }

        $userId = session()->get('user_id');

        if (!$userId) {
            return redirect()->back()->with('error', 'Please login first');
        }

        $data = $this->request->getPost();

        $eventId      = (int) ($data['event_id'] ?? 0);
        $ticketTypeId = (int) ($data['ticket_type_id'] ?? 0);
        $quantity     = (int) ($data['quantity'] ?? 1);

        if (!$eventId || !$ticketTypeId) {
            return redirect()->back()->with('error', 'Invalid selection');
        }

        if ($quantity < 1) {
            return redirect()->back()->with('error', 'Invalid quantity');
        }

        if (empty($data['terms_accepted'])) {
            return redirect()->back()->with('error', 'You must accept terms and conditions');
        }

        $membershipModel = new EventMembershipModel();
        $paymentModel    = new PaymentModel();

        $existing = $membershipModel->where([
            'user_id'  => $userId,
            'event_id' => $eventId
        ])->first();

        if ($existing && $existing['status'] !== 'pending') {
            return redirect()->back()
                ->with('error', 'You cannot modify a completed registration');
        }

        // =========================
        // LOAD MODELS
        // =========================
        $userModel   = new UserModel();
        $eventModel  = new EventModel();
        $ticketModel = new EventTicketTypeModel();
        $topicModel  = new EventTopicModel();

        $user   = $userModel->find($userId);
        $event  = $eventModel->find($eventId);
        $ticket = $ticketModel->find($ticketTypeId);
        $topic  = !empty($data['topic_id']) ? $topicModel->find($data['topic_id']) : null;

        $amount = $ticketModel->getEffectivePrice($ticket);
        $total  = $amount * $quantity;
        $currency = $event['currency'] ?? 'KES';

        // =========================
        // SAVE MEMBERSHIP
        // =========================
        $payload = [
            'user_id'        => $userId,
            'event_id'       => $eventId,
            'ticket_type_id' => $ticketTypeId,
            'topic_id'       => $data['topic_id'] ?? null,
            'quantity'       => $quantity,

            'country'        => $data['country'] ?? null,
            'city'           => $data['city'] ?? null,
            'occupation'     => $data['occupation'] ?? null,
            'institution'    => $data['institution'] ?? null,

            'terms_accepted'    => 1,
            'terms_accepted_at' => date('Y-m-d H:i:s'),

            'status' => 'pending'
        ];

        $membershipId = $membershipModel->saveMembership(
            $payload,
            $existing['id'] ?? null
        );

        if (!$membershipId) {
            return redirect()->back()->with('error', 'Failed to save registration');
        }

        // =========================
        // PAYMENT SYNC (🔥 NEW PART)
        // =========================
        $paymentData = [
            'user_id'       => $userId,
            'membership_id' => $membershipId,
            'event_id'      => $eventId,
            'amount'        => $total,
            'currency'      => $currency,
            'status'        => 'pending'
        ];

        if ($existing) {

            // update latest pending payment
            $existingPayment = $paymentModel->where([
                'membership_id' => $membershipId,
                'status'        => 'pending'
            ])->first();

            if ($existingPayment) {
                $paymentModel->update($existingPayment['id'], $paymentData);
            } else {
                $paymentModel->createPayment($paymentData);
            }

        } else {
            $paymentModel->createPayment($paymentData);
        }

        // =========================
        // EMAIL DATA
        // =========================
        $emailData = [
            'first_name'  => $user['first_name'] ?? 'Participant',
            'event_title' => $event['title'] ?? '',
            'ticket_name' => $ticket['name'] ?? '',
            'topic_title' => $topic['title'] ?? 'N/A',
            'quantity'    => $quantity,
            'currency'    => $currency,
            'total'       => $total
        ];

        $subject = $existing
            ? "Membership Updated - {$event['title']}"
            : "Registration Successful - {$event['title']}";

        try {
            $message = view('emails/membership_confirmation', $emailData);

            send_email($user['email'], $subject, $message);
        } catch (\Throwable $e) {
            log_message('error', 'Membership email failed: ' . $e->getMessage());
        }

        return redirect()->back()->with(
            'success',
            $existing ? 'Membership updated successfully' : 'Membership successful'
        );
    }


    public function initiatePayment($invoiceNumber)
{
    $userId = session()->get('user_id');

    if (!$userId) {
        log_message('error', 'User not logged in');
        return redirect()->back()->with('error', 'User not logged in.');
    }

    $membershipModel = new \App\Models\EventMembershipModel();
    $eventModel      = new \App\Models\EventModel();
    $ticketModel     = new \App\Models\EventTicketTypeModel();
    $topicModel      = new \App\Models\EventTopicModel();
    $userModel       = new \App\Models\UserModel();
    $paymentModel    = new PaymentModel();
    $pesapal         = new Pesapal();

    // =========================
    // GET MEMBERSHIP
    // =========================
    $membership = $membershipModel->where('invoice_number', $invoiceNumber)->first();

    if (!$membership) {
        log_message('error', 'Membership not found for invoice: ' . $invoiceNumber);
        return redirect()->back()->with('error', 'Invalid invoice.');
    }

    if ($membership['status'] === 'paid') {
        return redirect()->back()->with('error', 'Already paid.');
    }

    // =========================
    // LOAD DATA
    // =========================
    $user   = $userModel->find($membership['user_id']);
    $event  = $eventModel->getEventWithUrls($membership['event_id']);
    $ticket = $ticketModel->find($membership['ticket_type_id']);

    $topic = null;
    if (!empty($membership['topic_id'])) {
        $topic = $topicModel?->find($membership['topic_id']);
    }

    $quantity = (int) $membership['quantity'];
    $amount   = $ticketModel->getEffectivePrice($ticket);
    $total    = $amount * $quantity;
    $total    = 1;


    // $currency = $event['currency'] ?? 'KES';
    $currency = 'KES'; // hardcoded for now to avoid config issues

    // =========================
    // CHECK EXISTING PAYMENT
    // =========================
    $existingPayment = $paymentModel
        ->where('membership_id', $membership['id'])
        ->where('status', 'pending')
        ->first();

    // =========================
    // IPN CHECK
    // =========================
    $notificationId = $pesapal->getNotificationId();

    if (empty($notificationId)) {
        return redirect()->back()->with('error', 'Payment configuration error.');
    }

    // =========================
    // BILLING DATA
    // =========================
    $billingData = [
        "email_address" => $user['email'],
        "phone_number"  => $user['phone'] ?? '',
        "first_name"    => $user['first_name'] ?? '',
        "last_name"     => $user['last_name'] ?? '',
        "country_code"  => "KE",
        "city"          => "Nairobi"
    ];

    // =========================
    // 🔥 UNIQUE PESAPAL ORDER ID (FIX)
    // =========================
    $pesapalOrderId = 'EVT-' . $membership['invoice_number'] . '-' . uniqid();

    // =========================
    // ORDER DATA
    // =========================
    $orderData = [
        "id"              => $pesapalOrderId,
        "currency"        => $currency,
        "amount"          => $total,

        "description"     => trim(
            "Event: {$event['title']} - Ticket: {$ticket['name']}" .
            ($topic ? " - Topic: {$topic['title']}" : "")
        ),

        "callback_url"    => base_url('payment/complete'),
        "notification_id" => $notificationId,
        "billing_address" => $billingData
    ];

    // =========================
    // SEND TO PESAPAL
    // =========================
    $rawResponse = $pesapal->submitOrderRequest($orderData);

    if (!$rawResponse) {
        return redirect()->back()->with('error', 'Payment service unavailable.');
    }

    $response = json_decode($rawResponse, true);

    if (!isset($response['redirect_url'])) {
        log_message('error', 'Pesapal error: ' . json_encode($response));
        return redirect()->back()->with('error', 'Payment initiation failed.');
    }

    // =========================
    // SAVE PAYMENT
    // =========================
    $payload = [
        'amount'               => $total,
        'currency'             => $currency,
        'status'               => 'pending',
        'provider'             => 'pesapal',

        // IMPORTANT: store OUR reference + Pesapal reference separately
        'checkout_request_id'  => $response['order_tracking_id'] ?? null,
        'provider_ref'         => $pesapalOrderId
    ];

    if ($existingPayment) {
        $paymentModel->update($existingPayment['id'], $payload);
    } else {
        $paymentModel->createPayment(array_merge($payload, [
            'user_id'       => $user['id'],
            'membership_id' => $membership['id'],
            'event_id'      => $event['id'],
        ]));
    }

    // =========================
    // VIEW
    // =========================
    return view('pages/checkout', [
        'redirectUrl' => $response['redirect_url'],
        'amount'      => $total,
        'currency'    => $currency,
        'invoice'     => $invoiceNumber,

        'event'       => $event,
        'ticket'      => $ticket,
        'topic'       => $topic,
        'membership'  => $membership,
        'user'        => $user,
    ]);
}



public function generateIpn()
{
    $pesapal = new \App\Libraries\Pesapal();

    $ipnId = $pesapal->registerIPN();

    log_message('error', 'GENERATED IPN ID: ' . $ipnId);

    dd($ipnId);
}


public function ipn()
{
    log_message('error', '================ IPN TRIGGERED ================');

    $rawBody = $this->request->getBody();
    $payload = json_decode($rawBody, true);

    if (!is_array($payload)) {
        log_message('error', 'IPN ERROR: Invalid payload');
        return;
    }

    $orderTrackingId = $payload['OrderTrackingId'] ?? null;
    $merchantRef     = $payload['OrderMerchantReference'] ?? null;

    if (!$orderTrackingId || !$merchantRef) {
        log_message('error', 'IPN ERROR: Missing fields');
        return;
    }

    $paymentModel    = new \App\Models\PaymentModel();
    $membershipModel = new \App\Models\EventMembershipModel();

    $pesapal = new \App\Libraries\Pesapal();

    $payment = $paymentModel->findByCheckoutId($orderTrackingId);

    if (!$payment) {
        log_message('error', 'IPN ERROR: Payment not found');
        return;
    }

    if (in_array($payment['status'], ['paid', 'failed'])) {
        log_message('error', 'IPN SKIPPED: already processed');
        return;
    }

    // =========================
    // VERIFY PESAPAL
    // =========================
    $url = (env('CI_ENVIRONMENT') === 'development')
        ? "https://cybqa.pesapal.com/pesapalv3/api/Transactions/GetTransactionStatus?orderTrackingId={$orderTrackingId}"
        : "https://pay.pesapal.com/v3/api/Transactions/GetTransactionStatus?orderTrackingId={$orderTrackingId}";

    $headers = [
        "Accept: application/json",
        "Authorization: Bearer " . $pesapal->getAccessTokenValue()
    ];

    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

    $response = curl_exec($ch);
    curl_close($ch);

    $data = json_decode($response, true);

    if (!is_array($data)) {
        log_message('error', 'IPN ERROR: invalid response');
        return;
    }

    $statusCode = $data['status_code'] ?? null;

    // =========================
    // SUCCESS
    // =========================
    if ($statusCode == 1) {

        $paymentModel->update($payment['id'], [
            'status'       => 'paid',
            'provider_ref' => $data['confirmation_code'] ?? null,
            'paid_at'      => date('Y-m-d H:i:s')
        ]);

        $membershipModel->markAsPaid(
            $payment['membership_id'],
            $data['confirmation_code'] ?? null,
            'pesapal'
        );

        // =========================
        // SEND CLEAN EMAIL
        // =========================
        try {

            $membershipModel = new \App\Models\EventMembershipModel();
            $userModel       = new \App\Models\UserModel();
            $eventModel      = new \App\Models\EventModel();
            $ticketModel     = new \App\Models\EventTicketTypeModel();
            $topicModel      = new \App\Models\EventTopicModel();

            $membership = $membershipModel->find($payment['membership_id']);
            $user       = $userModel->find($membership['user_id']);
            $event      = $eventModel->find($membership['event_id']);
            $ticket     = $ticketModel->find($membership['ticket_type_id']);

            $topic = !empty($membership['topic_id'])
                ? $topicModel->find($membership['topic_id'])
                : null;

            $data = [
                'first_name'   => $user['first_name'] ?? 'Participant',
                'event_title'  => $event['title'] ?? '',
                'topic_title'  => $topic['title'] ?? 'N/A',
                'ticket_name'  => $ticket['name'] ?? '',
                'quantity'     => $membership['quantity'] ?? 1,
                'currency'     => 'KES',
                'total'        => $payment['amount'] ?? 0,
                'ref'          => $data['confirmation_code'] ?? $orderTrackingId,
            ];

            $message = view('emails/payment_success', $data);

            send_email(
                $user['email'],
                "Payment Confirmed - {$event['title']}",
                $message
            );

        } catch (\Throwable $e) {
            log_message('error', 'EMAIL ERROR: ' . $e->getMessage());
        }
    }

    // =========================
    // FAILED
    // =========================
    if ($statusCode == 2) {

        $paymentModel->update($payment['id'], [
            'status' => 'failed'
        ]);
    }

    log_message('error', '================ IPN END ================');
}

public function sendTicket($membershipId)
{
    $membershipModel = new \App\Models\EventMembershipModel();
    $userModel       = new \App\Models\UserModel();
    $eventModel      = new \App\Models\EventModel();
    $ticketModel     = new \App\Models\EventTicketTypeModel();

    $ticketService = new \App\Libraries\TicketService();

    $membership = $membershipModel->find($membershipId);

    if (!$membership) {
        log_message('error', 'SEND TICKET: membership not found');
        return;
    }

    $user   = $userModel->find($membership['user_id']);
    $event  = $eventModel->find($membership['event_id']);
    $ticket = $ticketModel->find($membership['ticket_type_id']);

    // =====================================================
    // 🔥 PREVENT DUPLICATES (VERY IMPORTANT)
    // =====================================================
    if (!empty($membership['ticket_sent'])) {
        log_message('error', 'TICKET ALREADY SENT: ' . $membershipId);
        return;
    }

    $ticketId = 'TCK-' . $membershipId . '-' . time();

    $data = [
        'user'       => $user,
        'event'      => $event,
        'ticket'     => $ticket,
        'membership' => $membership,
        'ticketId'   => $ticketId
    ];

    // =====================================================
    // 🔥 GENERATE QR INSIDE SERVICE (FIXED)
    // =====================================================
    $data['qr'] = $ticketService->generateQr(
        base_url("ticket/verify/" . $ticketId)
    );

    // generate PDF
    $filePath = $ticketService->generatePdf($data);

    // email content
    $message = view('emails/ticket_email', $data);

    $sent = send_email(
        $user['email'],
        "🎟 Your Event Ticket - " . $event['title'],
        $message,
        null,
        null,
        [],
        [],
        [$filePath]
    );

    // =====================================================
    // mark ticket as sent (prevents duplicates)
    // =====================================================
    if ($sent) {
        $membershipModel->update($membershipId, [
            'ticket_sent' => 1
        ]);
    }
}

public function paymentComplete()
{
    $orderTrackingId = $this->request->getGet('OrderTrackingId');
    $merchantRef     = $this->request->getGet('OrderMerchantReference');

    if (!$orderTrackingId || !$merchantRef) {
        return redirect()->to('/')->with('error', 'Invalid payment callback.');
    }

    $paymentModel    = new PaymentModel();
    $membershipModel = new \App\Models\EventMembershipModel();
    $eventModel      = new \App\Models\EventModel();

    // ─────────────────────────────
    // PAYMENT
    // ─────────────────────────────
    $payment = $paymentModel
        ->where('checkout_request_id', $orderTrackingId)
        ->orderBy('id', 'DESC')
        ->first();

    if (!$payment) {
        return redirect()->to('/')->with('error', 'Payment not found.');
    }

    $payment = $paymentModel->find($payment['id']);

    // ─────────────────────────────
    // MEMBERSHIP
    // ─────────────────────────────
    $membership = null;
    if (!empty($payment['membership_id'])) {
        $membership = $membershipModel->find($payment['membership_id']);
    }

    // ─────────────────────────────
    // EVENT
    // ─────────────────────────────
    $event = null;
    if (!empty($payment['event_id'])) {
        $event = $eventModel->find($payment['event_id']);
    }

    // ─────────────────────────────
    // VIEW
    // ─────────────────────────────
    return view('pages/payment_confirm', [
        'payment'    => $payment,
        'membership' => $membership,
        'event'      => $event,

        'orderTrackingId' => $orderTrackingId,
        'merchantRef'     => $merchantRef
    ]);
}


public function verify($ticketId)
{
    $membershipModel = new \App\Models\EventMembershipModel();
    $userModel       = new \App\Models\UserModel();
    $eventModel      = new \App\Models\EventModel();
    $ticketModel     = new \App\Models\EventTicketTypeModel();
    $paymentModel    = new \App\Models\PaymentModel();

    // ─────────────────────────────
    // FIND MEMBERSHIP (BY INVOICE NUMBER OR ID)
    // ─────────────────────────────
    $membership = $membershipModel
        ->where('invoice_number', $ticketId)
        ->orWhere('id', $ticketId)
        ->first();

    if (!$membership) {
        return view('pages/index', [
            'message' => 'Invalid ticket'
        ]);
    }

    // ─────────────────────────────
    // LOAD RELATIONS
    // ─────────────────────────────
    $user    = $userModel->find($membership['user_id']);
    $event   = $eventModel->find($membership['event_id']);
    $ticket  = $ticketModel->find($membership['ticket_type_id']);
    $payment = $paymentModel->getLatestForMembership($membership['id']);

    // ─────────────────────────────
    // USER NAME
    // ─────────────────────────────
    $fullName = trim(
        ($user['first_name'] ?? '') . ' ' . ($user['last_name'] ?? '')
    );

    // ─────────────────────────────
    // EVENT DATE FORMAT
    // ─────────────────────────────
    $start = !empty($event['event_date'])
        ? date('d M Y', strtotime($event['event_date']))
        : 'TBC';

    $end = !empty($event['end_date'])
        ? date('d M Y', strtotime($event['end_date']))
        : '';

    $eventDate = $end ? ($start . ' - ' . $end) : $start;

    // ─────────────────────────────
    // TICKET DETAILS
    // ─────────────────────────────
    $ticketName  = $ticket['name'] ?? 'Ticket';
    $ticketPrice = $ticketModel->getEffectivePrice($ticket ?? []);
    $quantity    = (int) ($membership['quantity'] ?? 1);

    // ─────────────────────────────
    // STATUS LOGIC
    // ─────────────────────────────
    $isPaid =
        ($membership['status'] === 'paid')
        || (!empty($payment) && $payment['status'] === 'paid');

    $status = match (true) {
        $isPaid => 'valid',
        !empty($payment) && $payment['status'] === 'pending' => 'pending',
        default => 'invalid'
    };

    // ─────────────────────────────
    // RESPONSE
    // ─────────────────────────────
    return view('pages/ticket_verify', [
        'membership' => $membership,

        'user' => [
            'id'    => $user['id'] ?? null,
            'name'  => $fullName,
            'email' => $user['email'] ?? null,
        ],

        'event' => [
            'title'    => $event['title'] ?? 'Event',
            'venue'    => $event['venue'] ?? '',
            'date'     => $eventDate,
            'location' => $event['location'] ?? '',
        ],

        'ticket' => [
            'type'     => $ticketName,
            'price'    => $ticketPrice,
            'quantity' => $quantity,
            'total'    => $ticketPrice * $quantity,
        ],

        'payment' => $payment,
        'status'  => $status
    ]);
}


}