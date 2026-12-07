<?php

namespace App\Controllers;

use App\Controllers\BaseController;

class TicketController extends BaseController
{
   
public function download($membershipId)
{
    $membershipModel = new \App\Models\EventMembershipModel();
    $userModel       = new \App\Models\UserModel();
    $eventModel      = new \App\Models\EventModel();
    $ticketModel     = new \App\Models\EventTicketTypeModel();
    $topicModel      = new \App\Models\EventTopicModel();
    $paymentModel    = new \App\Models\PaymentModel();

    $ticketService = new \App\Libraries\TicketService();

    $membership = $membershipModel->find($membershipId);

    if (!$membership || $membership['status'] !== 'paid') {
        return redirect()->back()->with('error', 'Invalid or unpaid ticket.');
    }

    $user    = $userModel->find($membership['user_id']);
    $event   = $eventModel->find($membership['event_id']);
    $ticket  = $ticketModel->find($membership['ticket_type_id']);
    $payment = $paymentModel->getLatestForMembership($membershipId);

    $topic = !empty($membership['topic_id'])
        ? $topicModel->find($membership['topic_id'])
        : null;

    $data = [
        'user'       => $user,
        'event'      => $event,
        'ticket'     => $ticket,
        'topic'      => $topic,
        'membership' => $membership,
        'payment'    => $payment,
    ];

    $pdf = $ticketService->generatePdfRaw($data);

    $filename = preg_replace('/[^a-zA-Z0-9-_]/', '_', $event['title'] ?? 'ticket') . '-ticket.pdf';

    return $this->response
        ->setHeader('Content-Type', 'application/pdf')
        ->setHeader('Content-Disposition', 'attachment; filename="' . $filename . '"')
        ->setBody($pdf);
}


    public function invoice($membershipId)
{
    $membershipModel = new \App\Models\EventMembershipModel();
    $userModel       = new \App\Models\UserModel();
    $eventModel      = new \App\Models\EventModel();
    $ticketModel     = new \App\Models\EventTicketTypeModel();
    $topicModel      = new \App\Models\EventTopicModel();
    $paymentModel    = new \App\Models\PaymentModel();

    $invoiceService  = new \App\Libraries\InvoiceService();

    $membership = $membershipModel->find($membershipId);

    if (!$membership) {
        return redirect()->back()->with('error', 'Invalid membership.');
    }

    $user    = $userModel->find($membership['user_id']);
    $event   = $eventModel->find($membership['event_id']);
    $ticket  = $ticketModel->find($membership['ticket_type_id']);

    $payment = $paymentModel->getLatestForMembership($membershipId);

    $topic = !empty($membership['topic_id'])
        ? $topicModel->find($membership['topic_id'])
        : null;

    // IMPORTANT: invoice does NOT require payment
    $data = [
        'membership_id'        => $membershipId,
        'checkout_request_id'  => $payment['checkout_request_id'] ?? null,

        'user'       => $user,
        'event'      => $event,
        'ticket'     => $ticket,
        'topic'      => $topic,
        'membership' => $membership,
        'payment'    => $payment,
    ];

    $pdf = $invoiceService->generatePdfRaw($data);

    if (empty($pdf)) {
        return redirect()->back()->with('error', 'Unable to generate invoice.');
    }

    $filename = preg_replace('/[^a-zA-Z0-9-_]/', '_', $event['title'] ?? 'invoice') . '-invoice.pdf';

    return $this->response
        ->setHeader('Content-Type', 'application/pdf')
        ->setHeader('Content-Disposition', 'attachment; filename="' . $filename . '"')
        ->setBody($pdf);
}


}