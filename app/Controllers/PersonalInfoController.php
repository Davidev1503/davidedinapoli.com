<?php

namespace App\Controllers;

use App\Core\View;

class PersonalInfoController
{

    public function index(): string
    {
        return View::render('personal-info'); // 'main' è il nome del file in views/layouts/
    }
}