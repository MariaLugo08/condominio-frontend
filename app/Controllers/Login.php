<?php

namespace App\Controllers;

class Login extends BaseController 
{
    public function index()
    {
        // Recuerda que la movimos a la carpeta 'auth'
        return view('auth/login'); 
    }
}