<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Ini akan memanggil file view di folder resources/views/admin/dashboard.blade.php
        return view('admin.dashboard');
    }
}