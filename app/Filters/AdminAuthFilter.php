<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * Guards every /admin/* route.
 *
 * IMPORTANT: This project already has its own auth system (per your setup).
 * Wire the check below to whatever you already use to know an admin is logged in
 * — e.g. session('isAdminLoggedIn'), Shield's auth()->loggedIn(), your own
 * AuthController session key, etc. The check below is a minimal, framework-free
 * placeholder using CI4's native session so the module works out of the box.
 */
class AdminAuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $session = session();

        // TODO: replace this line with your existing auth check, e.g.:
        // if (! auth()->loggedIn()) { ... }
        if (! $session->get('admin_logged_in')) {
            return redirect()->to('/admin/login')->with('error', 'Please log in to continue.');
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // no-op
    }
}
