<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\AdminUserModel;

class AuthController extends BaseController
{
    public function login()
    {
        if (session()->get('admin_logged_in')) {
            return redirect()->to('/admin');
        }
        return view('admin/login');
    }

    public function attemptLogin()
    {
        $email    = $this->request->getPost('email');
        $password = $this->request->getPost('password');
        if (!is_string($email) || !is_string($password)) {
            return redirect()->back()->with('error', 'Invalid email or password.');
        }

        // 5 tries per account and 20 in total from one address, then a wait
        $throttler  = service('throttler');
        $ip         = $this->request->getIPAddress();
        $accountKey = 'login-' . md5($ip . '|' . strtolower(trim($email)));
        if (!$throttler->check('login-' . md5($ip), 20, 15 * MINUTE) || !$throttler->check($accountKey, 5, 15 * MINUTE)) {
            return redirect()->back()->withInput()->with('error', 'Too many login attempts. Please wait a few minutes and try again.');
        }

        $user = (new AdminUserModel())->where('email', $email)->first();

        if (!$user || !password_verify($password, $user['password'])) {
            return redirect()->back()->withInput()->with('error', 'Invalid email or password.');
        }

        $throttler->remove($accountKey);
        session()->regenerate(true); // a session id from before the login must not stay valid
        session()->set([
            'admin_logged_in' => true,
            'admin_id'        => $user['id'],
            'admin_name'      => $user['name'],
        ]);

        return redirect()->to('/admin');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/admin/login');
    }
}
