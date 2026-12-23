<?php

namespace App\Controllers\Admin;

/** Lets the logged-in admin change their own password */
class AccountController extends AdminBaseController
{
    protected string $activeMenu = 'account';

    public function password()
    {
        return $this->adminView('admin/account/password');
    }

    public function passwordUpdate()
    {
        $current = (string) $this->request->getPost('current_password');
        $new     = (string) $this->request->getPost('new_password');
        $repeat  = (string) $this->request->getPost('repeat_password');

        $users = db_connect()->table('admin_users');
        $user  = $users->where('id', session('admin_id'))->get()->getRowArray();

        $error = match (true) {
            !$user                                  => 'Please log in again.',
            !password_verify($current, $user['password']) => 'Your current password is not correct.',
            strlen($new) < 10                       => 'The new password needs at least 10 characters.',
            $new !== $repeat                        => 'The two new passwords are not the same.',
            password_verify($new, $user['password']) => 'Please choose a password different from the current one.',
            default                                 => null,
        };
        if ($error !== null) {
            return redirect()->to('/admin/account/password')->with('error', $error);
        }

        db_connect()->table('admin_users')->where('id', $user['id'])->update([
            'password'   => password_hash($new, PASSWORD_DEFAULT),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
        session()->regenerate(true);

        return redirect()->to('/admin/account/password')->with('success', 'Password changed. Use the new password next time you log in.');
    }
}
