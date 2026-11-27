<?php

namespace App\Http\Controllers;

class DashboardController extends Controller
{
    public function index()
    {
        return view('dashboard.index', [
            'pendingCount'  => 5,
            'approvedCount' => 10,
            'rejectedCount' => 2,
        ]);
    }
}