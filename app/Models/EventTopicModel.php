<?php

namespace App\Models;

use CodeIgniter\Model;

class EventTopicModel extends Model
{
    protected $table      = 'event_topics';
    protected $primaryKey = 'id';
    protected $returnType = 'array';

    protected $useTimestamps = false;

    protected $allowedFields = [
        'event_id',
        'title',
        'description',
        'is_active'
    ];

    // =========================
    // GET TOPICS BY EVENT
    // =========================
    public function getByEvent(int $eventId): array
    {
        return $this->where('event_id', $eventId)
                    ->where('is_active', 1)
                    ->findAll();
    }

    // =========================
    // TOGGLE STATUS
    // =========================
    public function toggleStatus(int $topicId): bool
    {
        $topic = $this->find($topicId);

        if (!$topic) {
            return false;
        }

        return $this->update($topicId, [
            'is_active' => $topic['is_active'] ? 0 : 1
        ]);
    }

    // =========================
    // GET COUNT PER EVENT
    // =========================
    public function countByEvent(int $eventId): int
    {
        return $this->where('event_id', $eventId)->countAllResults();
    }
}