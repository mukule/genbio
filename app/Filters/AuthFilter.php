<?php

namespace App\Filters;

use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Filters\FilterInterface;

class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        // 1. Check login
        if (!session()->get('logged_in')) {

            $currentUrl = current_url();

            return redirect()
                ->to('/login?next=' . urlencode($currentUrl))
                ->with('error', 'Authentication required.');
        }

       
        $userId = session()->get('user_id');
        $userModel = model('App\Models\UserModel');
        $user = $userModel->find($userId);

        if (!$user) {
            session()->destroy();
            return redirect()->to('/login')
                ->with('error', 'User account not found.');
        }

        
        if (isset($user['is_active']) && (int)$user['is_active'] !== 1) {
            session()->destroy();
            return redirect()->to('/login')
                ->with('error', 'Your account is inactive.');
        }

        
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // not needed
    }
}