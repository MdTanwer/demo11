<?php

namespace App\Controllers\auth;

use App\Controllers\BaseController;
use App\Models\UserModel;

class Auth extends BaseController
{
    protected $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    // Show registration form
    public function index(): string
    {
        return view('auth/register');
    }
    // dnpq nafx pafn ctmw
    // tanw9004167@gmail.com

    // Handle registration
    public function register()
    {
        $data = [
            'name'     => $this->request->getPost('name'),
            'email'    => $this->request->getPost('email'),
            'password' => $this->request->getPost('password'),
            'role'     => 'user' 
        ];

        // Run validation from UserModel
        if (!$this->userModel->save($data)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->userModel->errors());
        }
        $token = bin2hex(random_bytes(32));

       $this->sendVerificationEmail($data['email'], $token);

        return redirect()->to(base_url('formlogin'))
        ->with('success', 'Registration successful! Please login.');

    }

    public function formLogin()
    {
        return view('auth/login');
    }
  // Handle login
public function login()
{
    $email = $this->request->getPost('email');
    $password = $this->request->getPost('password');

    $user = $this->userModel->where('email', $email)->first();

    if (!$user) {
        return redirect()->back()->withInput()->with('error', 'Email not found.');
    }

    if (!password_verify($password, $user['password'])) {
        return redirect()->back()->withInput()->with('error', 'Invalid password.');
    }

    // Set session
    session()->set([
        'user_id' => $user['id'],
        'user_name' => $user['name'],
        'user_email' => $user['email'],
        'user_role' => $user['role'],
        'isLoggedIn' => true,
    ]);

    // Redirect based on role
    if ($user['role'] === 'admin') {
        return redirect()->to(base_url('adminDashboard'));  // admin dashboard
    } else {
        return redirect()->to(base_url('userProfile'));       // normal user page
    }
}

public function logout()
    {
        session()->destroy();
        return redirect()->to(base_url('formlogin'));
    }




    private function sendVerificationEmail($toEmail, $token)
{
    $verificationLink = base_url("verify?token={$token}");

    $email = \Config\Services::email();

    $email->setTo($toEmail);
    $email->setFrom(env('email.fromEmail'), env('email.fromName'));
    $email->setSubject('Verify Your Email Address');

    $message = "
        <h2>Welcome!</h2>
        <p>Thanks for registering. Click the link below to verify your email:</p>
        <p><a href='{$verificationLink}'>Verify Email</a></p>
        <p>If you didn’t request this, ignore this email.</p>
    ";

    $email->setMessage($message);

    if (! $email->send()) {
        log_message('error', 'Verification email failed: ' . $email->printDebugger(['headers']));
        return false;
    }

    return true;
}

}



