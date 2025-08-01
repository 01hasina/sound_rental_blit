<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function accueil()
    {
        return view('accueil'); // appelera la vue resources/views/accueil.blade.php
    }
}
