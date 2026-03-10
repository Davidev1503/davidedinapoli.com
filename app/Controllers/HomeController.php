<?php

namespace App\Controllers;

use App\Core\View;

class HomeController
{
    public function index(): string
    {
        return View::render('home', layout: 'main'); // 'main' è il nome del file in views/layouts/
    }
}