<?php

namespace App\Models;

use CodeIgniter\Model;

class PaymentModel extends Model
{
    protected $table      = 'payments';
    protected $primaryKey = 'id';

    protected $returnType = 'array';

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $allowedFields = [
        'user_id',
        'membership_id',
        'event_id',

        'amount',
        'currency',

        'payment_method',
        'provider',

        'provider_ref',
        'status',

        'checkout_request_id',
        'payment_token',

        'callback_payload',

        'paid_at'
    ];

    // =========================
    // CREATE PAYMENT RECORD
    // =========================
    public function createPayment(array $data): int
    {
        $data['status'] = $data['status'] ?? 'pending';
        return $this->insert($data);
    }

    // =========================
    // FIND BY PROVIDER REF
    // =========================
    public function findByProviderRef(string $ref): ?array
    {
        return $this->where('provider_ref', $ref)->first();
    }

    // =========================
    // FIND BY CHECKOUT ID
    // =========================
    public function findByCheckoutId(string $checkoutId): ?array
    {
        return $this->where('checkout_request_id', $checkoutId)->first();
    }

    // =========================
    // MARK AS PAID
    // =========================
    public function markAsPaid(int $id, string $providerRef = null, array $callback = []): bool
    {
        return $this->update($id, [
            'status'           => 'paid',
            'provider_ref'     => $providerRef,
            'callback_payload' => json_encode($callback),
            'paid_at'          => date('Y-m-d H:i:s')
        ]);
    }

    // =========================
    // MARK AS FAILED
    // =========================
    public function markAsFailed(int $id, array $callback = []): bool
    {
        return $this->update($id, [
            'status'           => 'failed',
            'callback_payload' => json_encode($callback)
        ]);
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
    // GET BY MEMBERSHIP
    // =========================
    public function getByMembership(int $membershipId): array
    {
        return $this->where('membership_id', $membershipId)
                    ->orderBy('id', 'DESC')
                    ->findAll();
    }

    // =========================
    // GET LATEST PAYMENT FOR MEMBERSHIP
    // =========================
    public function getLatestForMembership(int $membershipId): ?array
    {
        return $this->where('membership_id', $membershipId)
                    ->orderBy('id', 'DESC')
                    ->first();
    }

    // =========================
    // UPDATE STATUS GENERIC
    // =========================
    public function updateStatus(int $id, string $status): bool
    {
        return $this->update($id, [
            'status' => $status
        ]);
    }

    // =========================
    // ATTACH CHECKOUT ID
    // =========================
    public function setCheckoutId(int $id, string $checkoutId): bool
    {
        return $this->update($id, [
            'checkout_request_id' => $checkoutId
        ]);
    }
}