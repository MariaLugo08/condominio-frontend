<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index(): string
    {
        // Esto busca en app/Views/landing/landing.php
        return view('landing/landing');
    }
}