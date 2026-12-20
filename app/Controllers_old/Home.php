<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index(): string
    {
        return view('Frontend/index');
    }
    
     public function profile(): string
    {
        return view('Frontend/profile');
    }
}
