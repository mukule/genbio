<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\EventAbstractModel;
use App\Models\EventModel;
use App\Models\UserModel;

class EventAbstractController extends BaseController
{
   

public function create($uuid)
{
    $eventModel    = new \App\Models\EventModel();
    $abstractModel = new \App\Models\EventAbstractModel();

    $event = $eventModel->getByUuid($uuid);

    if (!$event) {
        return redirect()->back()->with('error', 'Event not found');
    }

    $userId = session()->get('user_id');

    if (!$userId) {
        return redirect()->to('/login')->with('error', 'Please login to submit an abstract.');
    }

    // =========================
    // GET EXISTING ABSTRACT
    // =========================
    $abstract = $abstractModel
        ->where('event_id', $event['id'])
        ->where('user_id', $userId)
        ->first();

    return view('pages/abstract_form', [
        'event'    => $event,
        'abstract' => $abstract
    ]);
}


   
    public function submit()
{
    $abstractModel = new \App\Models\EventAbstractModel();

    $data = $this->request->getPost();
    $file = $this->request->getFile('file');

    // =========================
    // VALIDATION
    // =========================
    if (empty($data['event_id']) || empty($data['title'])) {
        return redirect()->back()->with('error', 'Title and Event are required.');
    }

    $userId = session()->get('user_id');

    // =========================
    // CHECK IF ABSTRACT EXISTS
    // (one per user per event)
    // =========================
    $existing = $abstractModel
        ->where('event_id', $data['event_id'])
        ->where('user_id', $userId)
        ->first();

    $filePath = $existing['file_path'] ?? null;

    // =========================
    // HANDLE FILE UPLOAD
    // =========================
    if ($file && $file->isValid() && !$file->hasMoved()) {

        // validate PDF
        if ($file->getClientMimeType() !== 'application/pdf') {
            return redirect()->back()->with('error', 'Only PDF files are allowed.');
        }

        // validate size (2MB)
        if ($file->getSize() > 2 * 1024 * 1024) {
            return redirect()->back()->with('error', 'File must not exceed 2MB.');
        }

        // DELETE OLD FILE IF EXISTS
        if (!empty($filePath) && file_exists(FCPATH . 'uploads/abstracts/' . $filePath)) {
            unlink(FCPATH . 'uploads/abstracts/' . $filePath);
        }

        // UPLOAD NEW FILE
        $filePath = $file->getRandomName();
        $file->move(FCPATH . 'uploads/abstracts', $filePath);
    }

    // =========================
    // DATA PAYLOAD
    // =========================
    $payload = [
        'event_id' => $data['event_id'],
        'user_id'  => $userId,

        'title'    => $data['title'],
        'abstract' => $data['abstract'] ?? null,
        'keywords' => $data['keywords'] ?? null,
        'topic'    => $data['topic'] ?? null,

        'file_path' => $filePath,
    ];

    // =========================
    // INSERT OR UPDATE
    // =========================
    if ($existing) {

        $payload['submitted_at'] = date('Y-m-d H:i:s');

        $abstractModel->update($existing['id'], $payload);

        return redirect()->back()->with('success', 'Abstract updated successfully.');
    }

    $payload['status'] = 'pending';
    $payload['submitted_at'] = date('Y-m-d H:i:s');

    $id = $abstractModel->insert($payload);

    if (!$id) {
        return redirect()->back()->with('error', 'Failed to submit abstract.');
    }

    return redirect()->back()->with('success', 'Abstract submitted successfully.');
}

    // =========================
    // USER ABSTRACTS
    // =========================
   public function myAbstracts()
{
    $abstractModel = new EventAbstractModel();

    $userId = session()->get('user_id');

    $data = [
        'abstracts' => $abstractModel->getByUserWithEvent($userId)
    ];

    return view('pages/my_abstracts', $data);
}

   
public function eventAbstracts($uuid)
{
    $abstractModel = new EventAbstractModel();
    $eventModel    = new EventModel();

    $event = $eventModel->getByUuid($uuid);

    if (!$event) {
        return redirect()->back()->with('error', 'Event not found');
    }

    $data = [
        'event'     => $event,
        'abstracts' => $abstractModel->getAllWithUser($event['id'])
    ];

    return view('admin/event_abstracts', $data);
}


public function view($uuid)
{
    $abstractModel = new EventAbstractModel();
    $eventModel    = new EventModel();

    $abstract = $abstractModel->getByUuid($uuid);

    if (!$abstract) {
        return redirect()->back()->with('error', 'Abstract not found.');
    }

    // fetch event using event_id from abstract
    $event = $eventModel->find($abstract['event_id']);

    return view('admin/abstract_view', [
        'abstract' => $abstract,
        'event'    => $event
    ]);
}


   

    // =========================
    // ACCEPT ABSTRACT
    // =========================
    public function accept($id)
    {
        $abstractModel = new EventAbstractModel();

        $notes = $this->request->getPost('notes');

        $abstractModel->accept($id, $notes);

        return redirect()->back()->with('success', 'Abstract accepted.');
    }

    // =========================
    // REJECT ABSTRACT
    // =========================
    public function reject($id)
    {
        $abstractModel = new EventAbstractModel();

        $notes = $this->request->getPost('notes');

        $abstractModel->reject($id, $notes);

        return redirect()->back()->with('success', 'Abstract rejected.');
    }

    // =========================
    // MARK AS REVIEWED
    // =========================
    public function review($id)
    {
        $abstractModel = new EventAbstractModel();

        $notes = $this->request->getPost('notes');

        $abstractModel->markReviewed($id, $notes);

        return redirect()->back()->with('success', 'Marked as reviewed.');
    }
}