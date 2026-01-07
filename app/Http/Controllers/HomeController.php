<?php

namespace App\Http\Controllers;

use App\Models\Office;
use App\Models\Trip;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Show the application home page.
     */
    public function index()
    {
        // Fetch latest active trips with necessary relationships
        $trips = Trip::query()
            ->with(['office', 'photos', 'inventories.prices'])
            ->where('status', 'active')
            ->latest()
            ->take(6)
            ->get();

        // Fetch latest active offices
        $offices = Office::query()
            ->where('status', 'approved')
            ->latest()
            ->take(4)
            ->get();

        return view('home', compact('trips', 'offices'));
    }
}
