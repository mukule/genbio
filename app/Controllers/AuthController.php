<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\UserModel;
use CodeIgniter\I18n\Time;

class AuthController extends BaseController
{
    protected UserModel $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

   
    public function login()
{
    if (session()->get('logged_in')) {
        return redirect()->to('/logout');
    }

    $appName = $this->data['app_name'] ?? 'App';

    return view('auth/login', [
        'title' => $appName . ' - Login'
    ]);
}


public function store()
{
    // Ensure method is POST
    if ($this->request->getMethod() !== 'POST') {
        return redirect()->back()->withInput()->with('error', 'Invalid request method.');
    }

    $validation = \Config\Services::validation();

    $validation->setRules([
        'email'    => 'required|valid_email',
        'password' => 'required'
    ]);

    if (! $validation->withRequest($this->request)->run()) {
        return redirect()->back()
            ->withInput()
            ->with('error', $validation->getErrors());
    }

    $email    = strtolower(trim($this->request->getPost('email')));
    $password = $this->request->getPost('password');
    $remember = $this->request->getPost('remember');

    
    $user = $this->userModel
        ->where('email', $email)
        ->where('is_active', 1)
        ->first();

    
    if (! $user || ! password_verify($password, $user['password'])) {

        \App\Services\LogService::user(
            null,
            'Failed login: ' . $email
        );

        return redirect()->back()
            ->withInput()
            ->with('error', 'Invalid email or password.');
    }

   
    try {
        $this->userModel->update($user['id'], [
            'last_login' => date('Y-m-d H:i:s')
        ]);
    } catch (\Exception $e) {
        log_message('error', 'Failed to update last_login for user ID ' . $user['id'] . ' — ' . $e->getMessage());
    }

   
    session()->regenerate();

    session()->set([
        'user_id'      => $user['id'],
        'uuid'         => $user['uuid'],
        'first_name'   => $user['first_name'],
        'email'        => $user['email'],
        'role'         => $user['role'],
        'logged_in'    => true
    ]);

  
    if ($remember) {
        helper('cookie');

        set_cookie([
            'name'   => 'remember_email',
            'value'  => $user['email'],
            'expire' => 60 * 60 * 24 * 30, // 30 days
        ]);
    }

    // Log success
    if ($user['role'] === 'admin') {
        \App\Services\LogService::admin($user['id'], 'logged in');
    } else {
        \App\Services\LogService::user($user['id'], 'logged in');
    }

    // Redirect handling
    $redirectTo = session()->get('intended_url');
    session()->remove('intended_url');

    if ($redirectTo && str_starts_with($redirectTo, base_url())) {
        return redirect()->to($redirectTo);
    }

    return redirect()->to('/index');
}


public function logout()
{
    // Get user info from session
    $userId = session()->get('user_id');
    $role   = session()->get('role');

    if ($userId && $role) {
        if ($role === 'admin') {
            \App\Services\LogService::admin($userId, 'logged out');
        } else {
            \App\Services\LogService::user($userId, 'logged out');
        }
    }

    // Destroy session
    session()->destroy();

    return redirect()->to('/');
}
   
   
    public function create_account()
{
      $appName = $this->data['app_name'] ?? 'App';

    return view('auth/create_account', [
        'title' => $appName . ' - Register',
        'action' => base_url('register'),
    ]);
}


public function register()
{
    if ($this->request->getMethod() !== 'POST') {
        return redirect()->back()->withInput()->with('error', 'Invalid request method.');
    }

    $validation = \Config\Services::validation();

    $validation->setRules([
        'first_name'       => 'required|min_length[2]|max_length[100]',
        'last_name'        => 'required|min_length[2]|max_length[100]',
        'email'            => 'required|valid_email|is_unique[users.email]',
        'password'         => 'required|min_length[6]',
        'confirm_password' => 'required|matches[password]',
    ], [
        'email' => [
            'is_unique' => 'This email is already registered.',
        ],
        'confirm_password' => [
            'matches' => 'Passwords do not match.',
        ],
    ]);

    if (!$validation->withRequest($this->request)->run()) {
        return redirect()->back()
            ->withInput()
            ->with('error', $validation->getErrors());
    }

    // Normalize email
    $email = strtolower(trim($this->request->getPost('email')));

    // Create user
    $userData = [
        'first_name' => $this->request->getPost('first_name'),
        'last_name'  => $this->request->getPost('last_name'),
        'email'      => $email,
        'password'   => $this->request->getPost('password'),
        'role'       => 'user',
        'is_active'  => 1,
    ];

    $insertedId = $this->userModel->insert($userData);

    if (!$insertedId) {
        return redirect()->back()
            ->withInput()
            ->with('error', 'Unable to create account. Please try again.');
    }

    // App name
    $appName = getenv('APP_NAME') ?? 'App';

    // Get full name
    $firstName = $this->request->getPost('first_name');
    $lastName  = $this->request->getPost('last_name');
    $fullName  = $firstName . ' ' . $lastName;

    // =========================
    // SEND WELCOME EMAIL
    // =========================
    $message = view('emails/welcome', [
        'first_name' => $firstName,   
        'name'       => $fullName,
        'appName'    => $appName,
        'email'      => $email,
    ]);

    send_email(
        $email,
        "Welcome to {$appName} 🎉",
        $message
    );

    return redirect()->to('/login')->with(
        'success',
        'Account created successfully. Login Now'
    );
}

public function activate($token = null)
{
    if (!$token) {
        return redirect()->to('/login')->with('error', 'Invalid activation link.');
    }

    $activated = $this->userModel->activateByToken($token);

    if ($activated) {
        return redirect()->to('/login')->with('success', 'Your account has been activated. You can now log in.');
    } else {
        return redirect()->to('/login')->with('error', 'Invalid or expired activation link.');
    }
}



/**
 * Generate a random secure password
 */
private function generateRandomPassword(int $length = 10): string
{
    $chars = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789!@#$%^&*()';
    return substr(str_shuffle(str_repeat($chars, ceil($length / strlen($chars)))), 0, $length);
}



    // ===== PASSWORD RESET =====
    public function forgotPassword()
    {
         $appName = $this->data['app_name'] ?? 'App';

        return view('auth/password', [
            
             'title' => $appName . ' - Forgot Password',
        ]);
    }

  

    public function resetPassword()
{
    $email = $this->request->getPost('email');

    $user = $this->userModel->where('email', $email)->first();

    if (!$user) {
        return redirect()->back()->with('error', 'Email not found in our System');
    }

    $token = bin2hex(random_bytes(32));

    $this->userModel->update($user['id'], [
        'reset_token' => $token,
        'reset_token_expiry' => date('Y-m-d H:i:s', strtotime('+1 hour'))
    ]);

    $resetLink = base_url("/reset-password/$token");

    $message = view('emails/reset_password', [
        'name' => $user['first_name'],
        'link' => $resetLink
    ]);

    send_email($email, 'Password Reset Request', $message);

    return redirect()->back()->with('success', 'Reset link sent to your email.');
}


public function showResetPassword($token = null)
{
    if (!$token) {
        return redirect()->to('/login')
            ->with('error', 'Invalid or missing reset token.');
    }

    // Find user with valid token + not expired
    $user = $this->userModel
        ->where('reset_token', $token)
        ->where('reset_token_expiry >=', date('Y-m-d H:i:s'))
        ->first();

    if (!$user) {
        return redirect()->to('/login')
            ->with('error', 'Reset link is invalid or has expired.');
    }

    return view('auth/change_password', [
        'title' => 'Reset Password',
        'token' => $token
    ]);
}


public function updateResetPassword()
{
    if ($this->request->getMethod() !== 'POST') {
        return redirect()->to('/login')
            ->with('error', 'Invalid request method.');
    }

    $token = $this->request->getPost('token');

    if (!$token) {
        return redirect()->to('/login')
            ->with('error', 'Invalid reset token.');
    }

    // Find user by token + expiry check
    $user = $this->userModel
        ->where('reset_token', $token)
        ->where('reset_token_expiry >=', date('Y-m-d H:i:s'))
        ->first();

    if (!$user) {
        return redirect()->to('/login')
            ->with('error', 'Reset link is invalid or has expired.');
    }

    // Validation rules
    $rules = [
        'password'         => 'required|min_length[8]',
        'confirm_password' => 'required|matches[password]'
    ];

    if (!$this->validate($rules)) {
        return redirect()->back()
            ->withInput()
            ->with('error', $this->validator->getErrors());
    }

    // Hash new password
    $newPassword = password_hash(
        $this->request->getPost('password'),
        PASSWORD_DEFAULT
    );

    // Update user
    $updated = $this->userModel->update($user['id'], [
        'password'             => $newPassword,
        'reset_token'         => null,
        'reset_token_expiry'   => null,
        'updated_at'           => date('Y-m-d H:i:s')
    ]);

    if (!$updated) {
        return redirect()->back()
            ->with('error', 'Failed to reset password. Please try again.');
    }

    return redirect()->to('/login')
        ->with('success', 'Password reset successfully. You can now log in.');
}

}
