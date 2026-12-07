<?php

namespace App\Models;

use CodeIgniter\Model;

class EventTicketTypeModel extends Model
{
    protected $table      = 'event_ticket_types';
    protected $primaryKey = 'id';
    protected $returnType = 'array';

    protected $useTimestamps = true;
    protected $createdField   = 'created_at';
    protected $updatedField   = 'updated_at';

    protected $allowedFields = [
        'uuid',
        'event_id',
        'name',
        'price',
        'sale_price',
        'quantity',
        'sold',
        'sale_start',
        'sale_end',
        'is_active'
    ];

    protected $beforeInsert = ['addUuid'];

    // =========================
    // UUID GENERATION
    // =========================
    protected function addUuid(array $data)
    {
        if (empty($data['data']['uuid'])) {
            $data['data']['uuid'] = $this->generateUuid();
        }

        return $data;
    }

    protected function generateUuid(): string
    {
        return sprintf(
            '%04x%04x-%04x-%04x-%04x-%04x%04x%04x',
            mt_rand(0, 0xffff), mt_rand(0, 0xffff),
            mt_rand(0, 0xffff),
            mt_rand(0, 0x0fff) | 0x4000,
            mt_rand(0, 0x3fff) | 0x8000,
            mt_rand(0, 0xffff),
            mt_rand(0, 0xffff),
            mt_rand(0, 0xffff)
        );
    }

    
    public function getByEvent(int $eventId): array
{
    $tickets = $this->where('event_id', $eventId)
        ->where('is_active', 1)
        ->orderBy('price', 'ASC')
        ->findAll();

    $now = date('Y-m-d H:i:s');

    foreach ($tickets as &$ticket) {

        // =========================
        // AVAILABLE
        // =========================
        if ((int)$ticket['quantity'] === 0) {
            $ticket['available'] = 'Unlimited';
            $ticket['is_unlimited'] = true;
        } else {
            $ticket['available'] = max(0, $ticket['quantity'] - $ticket['sold']);
            $ticket['is_unlimited'] = false;
        }

        // =========================
        // SALE WINDOW STATUS
        // =========================
        $ticket['in_sale_window'] =
            (empty($ticket['sale_start']) || $ticket['sale_start'] <= $now) &&
            (empty($ticket['sale_end']) || $ticket['sale_end'] >= $now);

        // =========================
        // FINAL PRICE
        // =========================
        if (!empty($ticket['sale_price']) && $ticket['in_sale_window']) {
            $ticket['final_price'] = (float) $ticket['sale_price'];
            $ticket['normal_price'] = (float) $ticket['price'];
        } else {
            $ticket['final_price'] = (float) $ticket['price'];
            $ticket['normal_price'] = null;
        }

        // =========================
        // LABEL (Early bird vs standard)
        // =========================
        $ticket['price_label'] = $ticket['in_sale_window']
            ? 'Early Bird (Limited Time)'
            : 'Standard';
    }

    return $tickets;
}

    // =========================
    // AVAILABLE TICKETS
    // =========================
    public function getAvailable(int $ticketTypeId): int
    {
        $ticket = $this->find($ticketTypeId);

        if (!$ticket) {
            return 0;
        }

        // Unlimited tickets
        if ((int)$ticket['quantity'] === 0) {
            return PHP_INT_MAX;
        }

        return max(0, $ticket['quantity'] - $ticket['sold']);
    }

    // =========================
    // INCREMENT SOLD
    // =========================
    public function incrementSold(int $ticketTypeId, int $qty = 1): bool
    {
        $ticket = $this->find($ticketTypeId);

        if (!$ticket) {
            return false;
        }

        // Optional: prevent overselling for limited tickets
        if ((int)$ticket['quantity'] !== 0) {
            $available = $ticket['quantity'] - $ticket['sold'];

            if ($qty > $available) {
                return false;
            }
        }

        return $this->update($ticketTypeId, [
            'sold' => $ticket['sold'] + $qty
        ]);
    }

    // =========================
    // CHECK IF SALE ACTIVE
    // =========================
    public function isOnSale(array $ticket): bool
    {
        $now = date('Y-m-d H:i:s');

        if (!empty($ticket['sale_start']) && $now < $ticket['sale_start']) {
            return false;
        }

        if (!empty($ticket['sale_end']) && $now > $ticket['sale_end']) {
            return false;
        }

        return (bool) $ticket['is_active'];
    }

   
    public function getEffectivePrice(array $ticket): float
{
    $now = date('Y-m-d H:i:s');

    $inSaleWindow =
        (empty($ticket['sale_start']) || $ticket['sale_start'] <= $now) &&
        (empty($ticket['sale_end']) || $ticket['sale_end'] >= $now);

    if (!empty($ticket['sale_price']) && $inSaleWindow) {
        return (float) $ticket['sale_price'];
    }

    return (float) $ticket['price'];
}
}