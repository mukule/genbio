<?php

namespace App\Controllers;
use App\Models\PaymentModel;
use App\Models\UserModel;



class Home extends BaseController
{
    protected $userModel;



    public function __construct()
    {
        $this->userModel = new UserModel();

    }

   
    public function index()
{
    $role = strtolower(session()->get('role'));

    if ($role === 'admin') {
        return redirect()->to('/admin');
    }

    if ($role === 'user') {
        return redirect()->to('/'); 
    }

    return redirect()->to('/login')->with('error', 'Access denied.');
}


public function home()
{
    $eventModel = new \App\Models\EventModel();

    return view('pages/index', [
        'title'        => $this->data['app_name'],
        'events' => $eventModel->getActiveEvents(12), 
    ]);
}


public function eventDetail($slug)
{
    $eventModel      = new \App\Models\EventModel();
    $membershipModel = new \App\Models\EventMembershipModel();
    $userModel       = new \App\Models\UserModel();
    $paymentModel    = new \App\Models\PaymentModel();

    $event = $eventModel->getBySlug($slug);

    if (!$event) {
        return redirect()->back()->with('error', 'Event not found');
    }

    $userId = session()->get('user_id');

    $membership = null;
    $payment    = null;

    $selectedTicket = null;
    $selectedTopic  = null;

    $isRegistered   = false;
    $isLocked       = false;

    $termsAccepted   = false;
    $termsAcceptedAt = null;

    // =========================
    // DEFAULT ABSTRACT STATE
    // =========================
    $abstractStatus = [
        'status'  => false,
        'message' => 'Login required'
    ];

    // =========================
    // ALWAYS CHECK ABSTRACT WINDOW (EVEN FOR GUESTS)
    // =========================
    $abstractStatus = $eventModel->canSubmitAbstract($event);

    if ($userId) {

        $membership = $membershipModel
            ->where('event_id', $event['id'])
            ->where('user_id', $userId)
            ->first();

        if ($membership) {

            $isRegistered = true;

            $selectedTicket = $membership['ticket_type_id'];
            $selectedTopic  = $membership['topic_id'];

            $isLocked = ($membership['status'] !== 'pending');

            $termsAccepted   = (bool) ($membership['terms_accepted'] ?? false);
            $termsAcceptedAt = $membership['terms_accepted_at'] ?? null;

            // =========================
            // PAYMENT (LATEST)
            // =========================
            $payment = $paymentModel
                ->where('membership_id', $membership['id'])
                ->orderBy('id', 'DESC')
                ->first();
        }
    }

    $ticketModel = new \App\Models\EventTicketTypeModel();
    $topicModel  = new \App\Models\EventTopicModel();
    $termsModel  = new \App\Models\EventTermsModel();

    $user = $userId ? $userModel->find($userId) : null;

    return view('pages/event_detail', [
        'title'          => $event['title'],
        'event'          => $event,

        'tickets'        => $ticketModel->getByEvent($event['id']),
        'topics'         => $topicModel->getByEvent($event['id']),
        'terms'          => $termsModel->getByEvent($event['id']),

        'user'           => $user,

        'membership'     => $membership,
        'payment'        => $payment,

        'isRegistered'   => $isRegistered,
        'isLocked'       => $isLocked,

        'selectedTicket' => $selectedTicket,
        'selectedTopic'  => $selectedTopic,

        'termsAccepted'   => $termsAccepted,
        'termsAcceptedAt' => $termsAcceptedAt,

        'abstractStatus'  => $abstractStatus,
    ]);
}



public function adminDashboard()
{
    $userModel  = new \App\Models\UserModel();
    $eventModel = new \App\Models\EventModel();

    $filters = [
        'search'    => $this->request->getGet('search'),
        'role'      => $this->request->getGet('role'),
        'is_active' => $this->request->getGet('is_active'),
    ];

    $result = $userModel->getUsersPaginated($filters, 15);

    return view('dashboard/admin', [
        'title'        => 'Admin Dashboard',
        'users'        => $result['users'],
        'pager'        => $result['pager'],
        'filters'      => $filters,

        // USERS
        'totalUsers'   => $userModel->countAll(),

        // EVENTS
        'totalEvents'  => $eventModel->countAllEvents(),
        'activeEvents' => $eventModel->countActiveEvents(),
    ]);
}



public function toggleUserRole(int $userId)
{
    // MUST be admin
    if (!$this->isAdmin()) {
        return redirect()->back()->with('error', 'Unauthorized action.');
    }

    $currentUserId = session()->get('user_id');

    // prevent self role change
    if ($userId === $currentUserId) {
        return redirect()->back()->with('error', 'You cannot change your own role.');
    }

    $user = $this->userModel->find($userId);

    if (!$user) {
        return redirect()->back()->with('error', 'User not found.');
    }

    // prevent removing last admin (IMPORTANT SAFETY)
    if ($user['role'] === 'admin') {
        $adminCount = $this->userModel->where('role', 'admin')->countAllResults();

        if ($adminCount <= 1) {
            return redirect()->back()->with('error', 'You cannot remove the last admin.');
        }
    }

    $newRole = $user['role'] === 'admin' ? 'user' : 'admin';

    $success = $this->userModel->setRole($userId, $newRole);

    return $success
        ? redirect()->back()->with('success', "User role updated successfully.")
        : redirect()->back()->with('error', 'Failed to update user role.');
}


public function toggleUserStatus(int $userId)
{
    // MUST be admin
    if (!$this->isAdmin()) {
        return redirect()->back()->with('error', 'Unauthorized action.');
    }

    $currentUserId = session()->get('user_id');

    // prevent self deactivation
    if ($userId === $currentUserId) {
        return redirect()->back()->with('error', 'You cannot deactivate your own account.');
    }

    $user = $this->userModel->find($userId);

    if (!$user) {
        return redirect()->back()->with('error', 'User not found.');
    }

    // prevent deactivating last active admin
    if ($user['role'] === 'admin' && $user['is_active']) {
        $activeAdminCount = $this->userModel
            ->where('role', 'admin')
            ->where('is_active', 1)
            ->countAllResults();

        if ($activeAdminCount <= 1) {
            return redirect()->back()->with('error', 'You cannot deactivate the last active admin.');
        }
    }

    $success = $this->userModel->toggleStatus($userId);

    return $success
        ? redirect()->back()->with('success', 'User status updated successfully.')
        : redirect()->back()->with('error', 'Update failed.');
}



   
    private function currentUser(): array
    {
        return [
            'id'           => session()->get('user_id'),
            'first_name'   => session()->get('first_name'),
            'role'         => session()->get('role'),
            'access_level' => session()->get('access_level'),
        ];
    }

   
    private function isAdmin(): bool
    {
        return strtolower(session()->get('role')) === 'admin';
    }





}
