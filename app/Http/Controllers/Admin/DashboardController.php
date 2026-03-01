<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Contact; // Import model kontak untuk statistik
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Di sini kamu bisa ambil data statistik
        $totalContacts = Contact::count();

        return view('admin.dashboard', compact('totalContacts'));
    }
}