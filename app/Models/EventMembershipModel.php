<?php

namespace App\Models;

use CodeIgniter\Model;

class EventMembershipModel extends Model
{
    protected $table      = 'event_memberships';
    protected $primaryKey = 'id';
    protected $returnType = 'array';

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $allowedFields = [
        'user_id',
        'event_id',
        'ticket_type_id', 
        'topic_id',

        'quantity',
        'amount',
        'total',

        'country',
        'city',
        'occupation',
        'institution',

        'status',

        'payment_ref',
        'payment_method',

        'invoice_number',
        'invoice_downloaded',
        'invoice_downloaded_at',

        
        'terms_accepted',
        'terms_accepted_at'
    ];

    protected $allowedStatuses = ['pending', 'paid', 'rejected', 'cancelled'];

    
    public function apply(array $data): int
    {
        $ticketModel = new \App\Models\EventTicketTypeModel();

        // ✅ Enforce terms acceptance (CRITICAL)
        if (empty($data['terms_accepted'])) {
            return 0;
        }

        // ✅ Validate ticket
        if (empty($data['ticket_type_id'])) {
            return 0;
        }

        $ticket = $ticketModel->find($data['ticket_type_id']);

        if (!$ticket) {
            return 0;
        }

        // ✅ Ensure ticket belongs to event
        if ($ticket['event_id'] != $data['event_id']) {
            return 0;
        }

        // ✅ Check availability
        $quantity  = (int) ($data['quantity'] ?? 1);
        $available = $ticketModel->getAvailable($ticket['id']);

        if ($quantity > $available) {
            return 0;
        }

        // ✅ Get correct price (never trust frontend)
        $amount = $ticketModel->getEffectivePrice($ticket);

        $data['amount']   = $amount;
        $data['total']    = $amount * $quantity;
        $data['quantity'] = $quantity;

        // defaults
        $data['status']              = 'pending';
        $data['invoice_downloaded']  = 0;

        // ✅ Set terms acceptance safely
        $data['terms_accepted']    = 1;
        $data['terms_accepted_at'] = date('Y-m-d H:i:s');

        // ✅ Insert
        $id = $this->insert($data);

        if ($id) {
            // ✅ Generate invoice
            $this->setInvoiceNumber($id);

            // ✅ Update ticket sold count
            $ticketModel->incrementSold($ticket['id'], $quantity);
        }

        return $id;
    }

    // =========================
    // GENERATE / SET INVOICE NUMBER
    // =========================
   
   public function setInvoiceNumber(int $id): bool
{
    $membership = $this->find($id);

    if (!$membership) {
        return false;
    }

    // ✅ DO NOTHING if already set
    if (!empty($membership['invoice_number'])) {
        return true;
    }

    // ✅ Generate unique 6-digit invoice
    do {
        $invoiceNumber = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        $exists = $this->where('invoice_number', $invoiceNumber)->first();

    } while ($exists);

    return $this->update($id, [
        'invoice_number' => $invoiceNumber
    ]);
}



    // =========================
    // MARK INVOICE AS DOWNLOADED
    // =========================
    public function markInvoiceDownloaded(int $id): bool
    {
        return $this->update($id, [
            'invoice_downloaded'    => 1,
            'invoice_downloaded_at' => date('Y-m-d H:i:s')
        ]);
    }

    // =========================
    // MARK AS PAID
    // =========================
    public function markAsPaid(int $id, string $paymentRef, string $method): bool
    {
        return $this->update($id, [
            'status'         => 'paid',
            'payment_ref'    => $paymentRef,
            'payment_method' => $method
        ]);
    }

    // =========================
    // GET BY EVENT
    // =========================
    public function getByEvent(int $eventId): array
    {
        return $this->where('event_id', $eventId)
                    ->orderBy('id', 'DESC')
                    ->findAll();
    }

    // =========================
    // GET BY USER
    // =========================
    public function getByUser(int $userId): array
    {
        return $this->where('user_id', $userId)
                    ->orderBy('id', 'DESC')
                    ->findAll();
    }

    // =========================
    // UPDATE STATUS (SAFE)
    // =========================
    public function updateStatus(int $id, string $status): bool
    {
        if (!in_array($status, $this->allowedStatuses)) {
            return false;
        }

        return $this->update($id, [
            'status' => $status
        ]);
    }


    public function saveMembership(array $data, ?int $existingId = null): int|bool
{
    if ($existingId) {

        $this->update($existingId, $data);

        $this->setInvoiceNumber($existingId);

        return $existingId;
    }

    $id = $this->insert($data);

    if ($id) {
        $this->setInvoiceNumber($id);
    }

    return $id;
}


public function getMembershipDetails(int $id): ?array
{
    $membership = $this->find($id);

    if (!$membership) {
        return null;
    }

    // Models
    $ticketModel = new \App\Models\EventTicketTypeModel();
    $topicModel  = new \App\Models\EventTopicModel(); // adjust if your name differs

    // Ticket
    $ticket = $ticketModel->find($membership['ticket_type_id']);

    // Topic (optional)
    $topic = null;
    if (!empty($membership['topic_id'])) {
        $topic = $topicModel->find($membership['topic_id']);
    }

    // Enriched response
    return array_merge($membership, [
        'ticket' => $ticket ? [
            'id'    => $ticket['id'],
            'name'  => $ticket['name'],
            'price' => $ticketModel->getEffectivePrice($ticket),
        ] : null,

        'topic' => $topic ? [
            'id'    => $topic['id'],
            'title' => $topic['title'],
        ] : null,

        // Ensure consistent numeric values
        'quantity' => (int) $membership['quantity'],
        'amount'   => (float) $membership['amount'],
        'total'    => (float) $membership['total'],
    ]);
}


}