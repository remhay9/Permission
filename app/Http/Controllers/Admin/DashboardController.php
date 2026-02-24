<?php

namespace App\Http\Controllers\Admin; // This matches the folder path

use App\Http\Controllers\Controller;
use App\Models\User; // Import your User model to get data
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // 1. Get data from the database
        $users = User::all(); 
        
        // 2. Define stats for the UI cards
       $stats = [
        'total' => \App\Models\User::count(), 
        'active_admins' => 42,
        'pending' => 15,
        'restricted' => 8,
    ];

        // 3. RETURN the view
        // 'admin.dashboard' tells Laravel to look in: resources/views/admin/dashboard.blade.php
        return view('admin.dashboard', compact('users', 'stats'));
    }
}