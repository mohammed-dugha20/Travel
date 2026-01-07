<?php

namespace App\Http\Controllers;

use App\Models\Office;
use Illuminate\Http\Request;

class OfficeController extends Controller
{
    /**
     * Display the specified office profile.
     */
    public function show(Office $office)
    {
        // Load office with all necessary relationships
        $office->load([
            'contacts',
            'trips' => function ($query) {
                $query->where('status', 'active')
                    ->latest()
                    ->take(6)
                    ->with(['photos', 'inventories.prices']);
            },
            'reviewsReceived' => function ($query) {
                $query->latest()
                    ->take(10)
                    ->with('reviewer');
            }
        ]);

        // Calculate average rating
        $averageRating = $office->reviewsReceived->avg('rating');
        $reviewsCount = $office->reviewsReceived->count();

        // Get total trips count (not just loaded ones)
        $totalTripsCount = $office->trips()->where('status', 'active')->count();

        return view('offices.show', compact('office', 'averageRating', 'reviewsCount', 'totalTripsCount'));
    }
}
