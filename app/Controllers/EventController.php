<?php

namespace App\Controllers;

use App\Models\EventModel;

class EventController extends BaseController
{
    protected $eventModel;

    public function __construct()
    {
        $this->eventModel = new EventModel();
    }

   public function index()
{
    $perPage = 10;

    $events = $this->eventModel
        ->orderBy('event_date', 'DESC')
        ->paginate($perPage);

    // ✅ Use array_walk or a keyed loop — NOT foreach with &reference
    foreach ($events as $key => $event) {

        $events[$key]['event_date'] = !empty($event['event_date'])
            ? date('Y-m-d', strtotime($event['event_date']))
            : '';

        $events[$key]['end_date'] = !empty($event['end_date'])
            ? date('Y-m-d', strtotime($event['end_date']))
            : '';

        $events[$key]['abstract_start_date'] = !empty($event['abstract_start_date'])
            ? date('Y-m-d', strtotime($event['abstract_start_date']))
            : '';

        $events[$key]['abstract_end_date'] = !empty($event['abstract_end_date'])
            ? date('Y-m-d', strtotime($event['abstract_end_date']))
            : '';
    }

    return view('admin/events', [
        'title'  => 'Events',
        'events' => $events,
        'pager'  => $this->eventModel->pager,
    ]);
}


public function save()
{
    if (!$this->request->isAJAX()) {
        return $this->response->setJSON([
            'status'  => false,
            'message' => 'Invalid request'
        ]);
    }

    $id = $this->request->getPost('id');

    $uploadPath = FCPATH . 'assets/uploads/events';

    if (!is_dir($uploadPath)) {
        mkdir($uploadPath, 0777, true);
    }

    $allowedExt = ['png', 'jpg', 'jpeg', 'svg'];

    $banner = $this->request->getFile('banner');
    $flyer  = $this->request->getFile('flyer');

    $bannerName = null;
    $flyerName  = null;

    // existing event
    $existing = !empty($id) ? $this->eventModel->find($id) : null;

    // =========================
    // BANNER
    // =========================
    if ($banner && $banner->isValid() && !$banner->hasMoved()) {

        if (in_array(strtolower($banner->getExtension()), $allowedExt)) {

            if (!empty($existing['banner'])) {
                $oldPath = $uploadPath . '/' . $existing['banner'];
                if (is_file($oldPath)) unlink($oldPath);
            }

            $bannerName = $banner->getRandomName();
            $banner->move($uploadPath, $bannerName);
        }
    }

    // =========================
    // FLYER
    // =========================
    if ($flyer && $flyer->isValid() && !$flyer->hasMoved()) {

        if (in_array(strtolower($flyer->getExtension()), $allowedExt)) {

            if (!empty($existing['flyer'])) {
                $oldPath = $uploadPath . '/' . $existing['flyer'];
                if (is_file($oldPath)) unlink($oldPath);
            }

            $flyerName = $flyer->getRandomName();
            $flyer->move($uploadPath, $flyerName);
        }
    }

    // =========================
    // NORMALIZE EVENT DATES
    // =========================
    $start = $this->request->getPost('event_date');
    $end   = $this->request->getPost('end_date');

    $start = $start ? date('Y-m-d', strtotime($start)) : null;
    $end   = $end   ? date('Y-m-d', strtotime($end))   : null;

    // =========================
    // NORMALIZE ABSTRACT DATES
    // =========================
    $abstractStart = $this->request->getPost('abstract_start_date');
    $abstractEnd   = $this->request->getPost('abstract_end_date');

    $abstractStart = $abstractStart ? date('Y-m-d', strtotime($abstractStart)) : null;
    $abstractEnd   = $abstractEnd   ? date('Y-m-d', strtotime($abstractEnd))   : null;

    // =========================
    // CURRENCY
    // =========================
    $currency = $this->request->getPost('currency') ?? 'KES';

    // =========================
    // PAYLOAD
    // =========================
    $data = [
        'title'               => $this->request->getPost('title'),
        'location'            => $this->request->getPost('location'),
        'venue'               => $this->request->getPost('venue'),

        'event_date'          => $start,
        'end_date'            => $end,

        'abstract_start_date' => $abstractStart,
        'abstract_end_date'   => $abstractEnd,

        'status'              => $this->request->getPost('status') ?? 'draft',
        'is_active'           => 1,
        'created_by'          => session()->get('user_id'),

        'currency'            => $currency,
    ];

    if ($bannerName) $data['banner'] = $bannerName;
    if ($flyerName)  $data['flyer']  = $flyerName;

    // =========================
    // UPDATE
    // =========================
    if (!empty($id)) {

        $updated = $this->eventModel->update($id, $data);

        return $this->response->setJSON([
            'status'  => (bool) $updated,
            'message' => $updated ? 'Event updated successfully' : 'Update failed'
        ]);
    }

    // =========================
    // INSERT
    // =========================
    $saved = $this->eventModel->insert($data);

    return $this->response->setJSON([
        'status'  => (bool) $saved,
        'message' => $saved ? 'Event created successfully' : 'Create failed'
    ]);
}

public function show($uuid)
{
    $event = $this->eventModel->getByUuid($uuid);

    if (!$event) {
        return redirect()
            ->back()
            ->with('error', 'Event not found');
    }

    // =========================
    // TICKETS
    // =========================
    $ticketModel = new \App\Models\EventTicketTypeModel();
    $tickets = $ticketModel->getByEvent($event['id']);

    // =========================
    // TOPICS
    // =========================
    $topicModel = new \App\Models\EventTopicModel();
    $topics = $topicModel->getByEvent($event['id']);

    // =========================
    // TERMS & CONDITIONS
    // =========================
    $termsModel = new \App\Models\EventTermsModel();
    $terms = $termsModel->getByEvent($event['id']);

    return view('admin/event', [
        'title'   => $event['title'],
        'event'   => $event,
        'tickets' => $tickets,
        'topics'  => $topics,
        'terms'   => $terms
    ]);
}

public function ticketSave()
{
    if (!$this->request->isAJAX()) {
        return $this->response->setJSON([
            'status'  => false,
            'message' => 'Invalid request'
        ]);
    }

    $ticketModel = new \App\Models\EventTicketTypeModel();

    $id = $this->request->getPost('id');

    // =========================
    // NORMALIZE DATES (FORCE 00:00:00)
    // =========================
    $saleStart = $this->request->getPost('sale_start');
    $saleEnd   = $this->request->getPost('sale_end');

    $saleStart = $saleStart 
        ? date('Y-m-d 00:00:00', strtotime($saleStart)) 
        : null;

    $saleEnd = $saleEnd 
        ? date('Y-m-d 00:00:00', strtotime($saleEnd)) 
        : null;

    // =========================
    // QUANTITY RULE (0 = unlimited)
    // =========================
    $quantity = (int) $this->request->getPost('quantity');

    $data = [
        'event_id'    => $this->request->getPost('event_id'),
        'name'        => $this->request->getPost('name'),
        'price'       => (float) $this->request->getPost('price'),
        'sale_price'  => $this->request->getPost('sale_price') !== '' 
                            ? (float) $this->request->getPost('sale_price') 
                            : null,
        'quantity'    => $quantity, // 0 = unlimited
        'sale_start'  => $saleStart,
        'sale_end'    => $saleEnd,
        'is_active'   => $this->request->getPost('is_active') ? 1 : 0,
    ];

   
    if (!empty($id)) {

        $updated = $ticketModel->update($id, $data);

        return $this->response->setJSON([
            'status'  => (bool) $updated,
            'message' => $updated ? 'Ticket updated successfully' : 'Update failed'
        ]);
    }

    // =========================
    // INSERT
    // =========================
    $saved = $ticketModel->insert($data);

    return $this->response->setJSON([
        'status'  => (bool) $saved,
        'message' => $saved ? 'Ticket created successfully' : 'Create failed'
    ]);
}


public function saveTopic()
{
    if (!$this->request->isAJAX()) {
        return $this->response->setJSON([
            'status' => false,
            'message' => 'Invalid request'
        ]);
    }

    $id = $this->request->getPost('id');

    $model = new \App\Models\EventTopicModel();

    $data = [
        'event_id' => $this->request->getPost('event_id'),
        'title'    => $this->request->getPost('title'),
        'is_active'=> 1
    ];

    if (!empty($id)) {
        $updated = $model->update($id, $data);

        return $this->response->setJSON([
            'status' => (bool) $updated,
            'message' => $updated ? 'Topic updated' : 'Update failed'
        ]);
    }

    $saved = $model->insert($data);

    return $this->response->setJSON([
        'status' => (bool) $saved,
        'message' => $saved ? 'Topic created' : 'Create failed'
    ]);
}



public function saveTerms()
{
    if (!$this->request->isAJAX()) {
        return $this->response->setJSON([
            'status'  => false,
            'message' => 'Invalid request'
        ]);
    }

    $eventId = (int) $this->request->getPost('event_id');
    $content = (string) $this->request->getPost('content');

    // Basic validation
    if ($eventId <= 0) {
        return $this->response->setJSON([
            'status'  => false,
            'message' => 'Valid event ID required'
        ]);
    }

    // Optional: normalize content
    $content = trim($content);

    try {
        $termsModel = new \App\Models\EventTermsModel();

        $result = $termsModel->saveTerms($eventId, $content);

        if (!$result) {
            return $this->response->setJSON([
                'status'  => false,
                'message' => 'Database operation failed'
            ]);
        }

        return $this->response->setJSON([
            'status'  => true,
            'message' => empty($content)
                ? 'Terms removed successfully'
                : 'Terms saved successfully'
        ]);

    } catch (\Throwable $e) {
        log_message('error', 'Save Terms Error: ' . $e->getMessage());

        return $this->response->setJSON([
            'status'  => false,
            'message' => 'Something went wrong'
        ]);
    }
}


}