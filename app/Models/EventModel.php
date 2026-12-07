<?php

namespace App\Models;

use CodeIgniter\Model;

class EventModel extends Model
{
    protected $table      = 'events';
    protected $primaryKey = 'id';
    protected $returnType = 'array';

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $allowedFields = [
        'uuid',
        'title',
        'slug',
        'description',
        'location',
        'venue',
        'event_date',
        'end_date',
        'abstract_deadline',
        'abstract_start_date',
        'abstract_end_date',

        'status',
        'banner',
        'flyer',
        'created_by',
        'is_active',
        'currency'
    ];

    protected $beforeInsert = ['addUuid', 'generateSlug'];
    protected $beforeUpdate = ['generateSlug'];

    private string $uploadPath = 'assets/uploads/events/';

    // =========================
    // UUID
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

    // =========================
    // SLUG
    // =========================
    protected function generateSlug(array $data)
    {
        if (!isset($data['data']['title'])) {
            return $data;
        }

        $slug = url_title($data['data']['title'], '-', true);
        $data['data']['slug'] = $this->ensureUniqueSlug($slug);

        return $data;
    }

    protected function ensureUniqueSlug(string $slug): string
    {
        $exists = $this->where('slug', $slug)->first();
        return $exists ? $slug . '-' . time() : $slug;
    }

    // =========================
    // ACTIVE EVENTS
    // =========================
    public function getActiveEvents(int $limit = 10)
    {
        $today = date('Y-m-d');

        $events = $this->where('is_active', 1)
            ->where('status', 'published')
            ->where('end_date >=', $today)
            ->orderBy('event_date', 'ASC')
            ->findAll($limit);

        return $this->attachFileUrls($events);
    }

    // =========================
    // GET BY SLUG
    // =========================
    public function getBySlug(string $slug)
    {
        $event = $this->where('slug', $slug)->first();
        return $event ? $this->attachFileUrls([$event])[0] : null;
    }

    // =========================
    // GET BY UUID
    // =========================
    public function getByUuid(string $uuid)
    {
        $event = $this->where('uuid', $uuid)->first();
        return $event ? $this->attachFileUrls([$event])[0] : null;
    }

    // =========================
    // ADMIN EVENTS
    // =========================
    public function getAdminEvents(array $filters = [], int $perPage = 15)
    {
        $builder = $this;

        if (!empty($filters['search'])) {
            $builder = $builder->groupStart()
                ->like('title', $filters['search'])
                ->orLike('location', $filters['search'])
                ->groupEnd();
        }

        if (!empty($filters['status'])) {
            $builder = $builder->where('status', $filters['status']);
        }

        $events = $builder->orderBy('id', 'DESC')->paginate($perPage);

        return [
            'events' => $this->attachFileUrls($events),
            'pager'  => $this->pager
        ];
    }

    // =========================
    // FILE URLS
    // =========================
    public function attachFileUrls(array $events): array
    {
        foreach ($events as &$event) {

            $event['banner_url'] = !empty($event['banner'])
                ? base_url($this->uploadPath . $event['banner'])
                : null;

            $event['flyer_url'] = !empty($event['flyer'])
                ? base_url($this->uploadPath . $event['flyer'])
                : null;

            // default currency
            $event['currency'] = $event['currency'] ?? 'KES';

            // ✅ DEFAULT ABSTRACT DEADLINE (optional safe fallback)
            $event['abstract_deadline'] = $event['abstract_deadline'] ?? null;
        }

        return $events;
    }

    // =========================
    // SINGLE EVENT
    // =========================
    public function getEventWithUrls(int $id): ?array
    {
        $event = $this->find($id);

        if (!$event) {
            return null;
        }

        return $this->attachFileUrls([$event])[0];
    }

    // =========================
    // COUNTERS
    // =========================
    public function countAllEvents(): int
    {
        return $this->countAllResults();
    }

    public function countActiveEvents(): int
    {
        $today = date('Y-m-d');

        return $this->where('is_active', 1)
            ->where('status', 'published')
            ->where('end_date >=', $today)
            ->countAllResults();
    }

    public function findWithUrls($id)
    {
        $event = $this->find($id);
        return $event ? $this->attachFileUrls([$event])[0] : null;
    }


   
public function canSubmitAbstract(array $event): array
{
    $now = date('Y-m-d');

    // Ensure required fields exist
    if (empty($event['abstract_start_date']) || empty($event['abstract_end_date'])) {
        return [
            'status'  => false,
            'message' => 'Abstract submission not configured'
        ];
    }

    // Before opening
    if ($now < $event['abstract_start_date']) {
        return [
            'status'  => false,
            'message' => 'Abstract submission not yet open'
        ];
    }

    // After closing
    if ($now > $event['abstract_end_date']) {
        return [
            'status'  => false,
            'message' => 'Abstract submission closed'
        ];
    }

    return [
        'status'  => true,
        'message' => 'Submit your abstract'
    ];
}


}