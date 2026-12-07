<?php

namespace App\Models;

use CodeIgniter\Model;

class EventAbstractModel extends Model
{
    protected $table      = 'event_abstracts';
    protected $primaryKey = 'id';

    protected $returnType = 'array';

    protected $useTimestamps = false;

    protected $allowedFields = [
        'uuid',
        'event_id',
        'user_id',

        'title',
        'abstract',

        'keywords',
        'topic',

        'file_path',

        'status',

        'reviewer_notes',

        'submitted_at',
        'reviewed_at'
    ];

    // =========================
    // AUTO UUID (optional helper)
    // =========================
    protected $beforeInsert = ['generateUuid'];

    protected function generateUuid(array $data)
    {
        if (empty($data['data']['uuid'])) {
            $data['data']['uuid'] = $this->createUuid();
        }

        return $data;
    }

    private function createUuid(): string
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

    public function getByUserWithEvent(int $userId): array
{
    return $this->select('event_abstracts.*, events.title as event_title')
        ->join('events', 'events.id = event_abstracts.event_id', 'left')
        ->where('event_abstracts.user_id', $userId)
        ->orderBy('event_abstracts.id', 'DESC')
        ->findAll();
}
    public function updateStatus(int $id, string $status): bool
    {
        $allowed = ['pending', 'reviewed', 'accepted', 'rejected'];

        if (!in_array($status, $allowed)) {
            return false;
        }

        return $this->update($id, [
            'status' => $status
        ]);
    }

    // =========================
    // MARK AS REVIEWED
    // =========================
    public function markReviewed(int $id, string $notes = null): bool
    {
        return $this->update($id, [
            'status'         => 'reviewed',
            'reviewer_notes' => $notes,
            'reviewed_at'    => date('Y-m-d H:i:s')
        ]);
    }

    // =========================
    // ACCEPT
    // =========================
    public function accept(int $id, string $notes = null): bool
    {
        return $this->update($id, [
            'status'         => 'accepted',
            'reviewer_notes' => $notes,
            'reviewed_at'    => date('Y-m-d H:i:s')
        ]);
    }

    public function reject(int $id, string $notes = null): bool
    {
        return $this->update($id, [
            'status'         => 'rejected',
            'reviewer_notes' => $notes,
            'reviewed_at'    => date('Y-m-d H:i:s')
        ]);
    }


    public function getAllWithUser(?int $eventId = null): array
{
    $builder = $this->select('event_abstracts.id,
                              event_abstracts.uuid,
                              event_abstracts.event_id,
                              event_abstracts.user_id,
                              event_abstracts.title,
                              event_abstracts.abstract,
                              event_abstracts.topic,
                              event_abstracts.keywords,
                              event_abstracts.file_path,
                              event_abstracts.status,
                              event_abstracts.submitted_at,
                              event_abstracts.reviewed_at,
                              CONCAT(users.first_name, " ", users.last_name) AS user_name,
                              users.email AS user_email')
        ->join('users', 'users.id = event_abstracts.user_id', 'left');

    if ($eventId !== null) {
        $builder->where('event_abstracts.event_id', $eventId);
    }

    return $builder->orderBy('event_abstracts.id', 'DESC')
                   ->findAll();
}




public function getByUuid(string $uuid): ?array
{
    return $this->select('event_abstracts.*,
                          users.first_name,
                          users.last_name,
                          users.email AS user_email')
        ->join('users', 'users.id = event_abstracts.user_id', 'left')
        ->where('event_abstracts.uuid', $uuid)
        ->first();
}





}