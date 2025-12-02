<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;

class DashboardController extends Controller
{
    public function index()
    {
        // Plus tard : on passera les vraies données
        return view('dashboard');
    }
}
