<?php

namespace App\Http\Controllers;

use App\Models\Membro;

class DashboardController extends Controller
{
    public function index()
    {
        $totalMembros = Membro::count();

        return view('dashboard', compact(
            'totalMembros'
        ));
    }
}
