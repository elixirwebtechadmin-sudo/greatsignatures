<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

/**
 * All admin CRUD controllers extend this. Handles the shared layout data
 * (active menu highlighting, flash messages) so each controller stays short.
 */
class AdminBaseController extends BaseController
{
    protected string $activeMenu = '';

    protected function adminView(string $view, array $data = [])
    {
        $data['activeMenu'] = $this->activeMenu;
        return view($view, $data);
    }
}
