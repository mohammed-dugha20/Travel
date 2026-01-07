<?php

namespace App\Http\Controllers;

use App\Models\Trip;
use Illuminate\Http\Request;

class TripController extends Controller
{
    /**
     * Display a listing of all trips with filtering and search.
     */
    public function index(Request $request)
    {
        $query = Trip::query()
            ->with(['office', 'photos', 'inventories.prices'])
            ->where('status', 'active');

        // Search by title or destination
        if ($request->filled('search')) {
            $searchTerm = $request->search;
            $query->where(function ($q) use ($searchTerm) {
                $q->where('title', 'like', "%{$searchTerm}%")
                    ->orWhere('destination', 'like', "%{$searchTerm}%")
                    ->orWhere('description', 'like', "%{$searchTerm}%");
            });
        }

        // Filter by destination
        if ($request->filled('destination')) {
            $query->where('destination', 'like', "%{$request->destination}%");
        }

        // Filter by duration
        if ($request->filled('min_duration')) {
            $query->where('duration', '>=', $request->min_duration);
        }
        if ($request->filled('max_duration')) {
            $query->where('duration', '<=', $request->max_duration);
        }

        // Filter by price range (requires checking inventories)
        if ($request->filled('min_price') || $request->filled('max_price')) {
            $query->whereHas('inventories.prices', function ($q) use ($request) {
                if ($request->filled('min_price')) {
                    $q->where('price', '>=', $request->min_price);
                }
                if ($request->filled('max_price')) {
                    $q->where('price', '<=', $request->max_price);
                }
            });
        }

        // Filter by office
        if ($request->filled('office_id')) {
            $query->where('office_id', $request->office_id);
        }

        // Sorting
        $sortBy = $request->get('sort_by', 'latest');
        switch ($sortBy) {
            case 'price_low':
                $query->leftJoin('trip_inventories', 'trips.id', '=', 'trip_inventories.trip_id')
                    ->leftJoin('trip_prices', 'trip_inventories.id', '=', 'trip_prices.trip_inventory_id')
                    ->select('trips.*')
                    ->groupBy('trips.id')
                    ->orderByRaw('MIN(trip_prices.price) ASC');
                break;
            case 'price_high':
                $query->leftJoin('trip_inventories', 'trips.id', '=', 'trip_inventories.trip_id')
                    ->leftJoin('trip_prices', 'trip_inventories.id', '=', 'trip_prices.trip_inventory_id')
                    ->select('trips.*')
                    ->groupBy('trips.id')
                    ->orderByRaw('MAX(trip_prices.price) DESC');
                break;
            case 'duration_short':
                $query->orderBy('duration', 'asc');
                break;
            case 'duration_long':
                $query->orderBy('duration', 'desc');
                break;
            case 'title':
                $query->orderBy('title', 'asc');
                break;
            case 'latest':
            default:
                $query->latest();
                break;
        }

        // Pagination
        $trips = $query->paginate(12)->withQueryString();

        // Get unique destinations for filter dropdown
        $destinations = Trip::where('status', 'active')
            ->distinct()
            ->pluck('destination')
            ->sort()
            ->values();

        return view('trips.index', compact('trips', 'destinations'));
    }

    /**
     * Display the specified trip.
     */
    public function show(Trip $trip)
    {
        $trip->load(['office', 'photos', 'inventories.prices']);

        return view('trips.show', compact('trip'));
    }
}
