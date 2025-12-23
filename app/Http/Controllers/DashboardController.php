<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $pesans = \App\Models\Pesan::all();

        return view('dashboard.index', compact('pesans'));
    }
}
