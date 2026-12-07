<?php

namespace App\Models;

use CodeIgniter\Model;


class EventTermsModel extends Model
{
    protected $table      = 'event_terms';
    protected $primaryKey = 'id';

    protected $returnType = 'array';

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $allowedFields = [
        'event_id',
        'content'
    ];

    /**
     * Get terms for a specific event
     */
    public function getByEvent(int $eventId): ?array
    {
        return $this->where('event_id', $eventId)->first();
    }

    /**
     * Create or update terms (since 1:1 relationship)
     */
    public function saveTerms(int $eventId, string $content): bool
    {
        $existing = $this->where('event_id', $eventId)->first();

        if ($existing) {
            return $this->update($existing['id'], [
                'content' => $content
            ]);
        }

        return $this->insert([
            'event_id' => $eventId,
            'content'  => $content
        ]) !== false;
    }

    /**
     * Delete terms by event
     */
    public function deleteByEvent(int $eventId): bool
    {
        return $this->where('event_id', $eventId)->delete();
    }
}