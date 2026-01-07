<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\BookingSeat;
use App\Models\BookingStatus;
use App\Models\Customer;
use App\Models\Setting;
use App\Models\TripInventory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;

class BookingController extends Controller
{
    /**
     * Show the booking form for a specific trip inventory.
     */
    public function create(TripInventory $tripInventory)
    {
        // Load relationships
        $tripInventory->load(['trip.office', 'trip.photos', 'prices']);

        // Check if trip inventory is available
        if ($tripInventory->available_seats <= 0) {
            return redirect()->route('trips.show', $tripInventory->trip)
                ->with('error', 'Sorry, this trip is fully booked.');
        }

        // Clear any existing booking session data
        Session::forget('booking');

        return view('booking.create', compact('tripInventory'));
    }

    /**
     * Store customer information in session (Step 1).
     */
    public function storeCustomerInfo(Request $request)
    {
        $validated = $request->validate([
            'trip_inventory_id' => 'required|exists:trip_inventories,id',
            'number_of_seats' => 'required|integer|min:1',
            'customers' => 'required|array|min:1',
            'customers.*.first_name' => 'required|string|max:255',
            'customers.*.last_name' => 'required|string|max:255',
            'customers.*.phone_number' => 'required|string|max:20',
            'customers.*.email' => 'required|email|max:255',
            'customers.*.national_id' => 'nullable|string|max:50',
            'customers.*.passport_number' => 'nullable|string|max:50',
            'customers.*.passenger_type' => 'required|in:adult,child',
            'customers.*.seat_quality' => 'required|string',
            'customers.*.price' => 'required|numeric|min:0',
        ]);

        // Verify seat availability
        $tripInventory = TripInventory::findOrFail($validated['trip_inventory_id']);
        if ($tripInventory->available_seats < $validated['number_of_seats']) {
            return back()->withErrors(['number_of_seats' => 'Not enough seats available.'])->withInput();
        }

        // Verify number of customers matches number of seats
        if (count($validated['customers']) != (int) $validated['number_of_seats']) {
            return back()->withErrors(['customers' => 'Number of customers must match number of seats.'])->withInput();
        }

        // Calculate total amount
        $totalAmount = collect($validated['customers'])->sum('price');

        // Store in session
        Session::put('booking', [
            'trip_inventory_id' => $validated['trip_inventory_id'],
            'number_of_seats' => $validated['number_of_seats'],
            'customers' => $validated['customers'],
            'total_amount' => $totalAmount,
            'step' => 1,
        ]);

        return redirect()->route('booking.payment.show');
    }

    /**
     * Show payment page with QR code (Step 2).
     */
    public function showPayment()
    {
        // Check if customer info exists in session
        if (!Session::has('booking') || Session::get('booking.step') < 1) {
            return redirect()->route('trips.index')->with('error', 'Please start the booking process again.');
        }

        $bookingData = Session::get('booking');
        $tripInventory = TripInventory::with(['trip.office', 'prices'])->findOrFail($bookingData['trip_inventory_id']);

        // Get wallet QR code from settings
        $walletQrCode = Setting::get('wallet_qr_code');

        return view('booking.payment', compact('tripInventory', 'bookingData', 'walletQrCode'));
    }

    /**
     * Show payment verification page (Step 2.5).
     */
    public function showVerify()
    {
        // Check if customer info exists in session
        if (!Session::has('booking') || Session::get('booking.step') < 1) {
            return redirect()->route('trips.index')->with('error', 'Please start the booking process again.');
        }

        $bookingData = Session::get('booking');
        $tripInventory = TripInventory::with(['trip.office', 'prices'])->findOrFail($bookingData['trip_inventory_id']);

        return view('booking.verify', compact('tripInventory', 'bookingData'));
    }

    /**
     * Store payment information in session (Step 3).
     */
    public function storePaymentInfo(Request $request)
    {
        $validated = $request->validate([
            'transaction_id' => 'required|string|max:255',
            'payment_proof' => 'nullable|image|max:2048|mimes:jpg,jpeg,png',
        ]);

        // Check if booking data exists
        if (!Session::has('booking')) {
            return redirect()->route('trips.index')->with('error', 'Booking session expired. Please start again.');
        }

        // Handle payment proof upload if provided
        $paymentProofPath = null;
        if ($request->hasFile('payment_proof')) {
            $paymentProofPath = $request->file('payment_proof')->store('payment-proofs', 'public');
        }

        // Update session
        $bookingData = Session::get('booking');
        $bookingData['transaction_id'] = $validated['transaction_id'];
        $bookingData['payment_proof_path'] = $paymentProofPath;
        $bookingData['step'] = 2;
        Session::put('booking', $bookingData);

        return redirect()->route('booking.review');
    }

    /**
     * Show review and confirmation page (Step 4).
     */
    public function review()
    {
        // Check if payment info exists in session
        if (!Session::has('booking') || Session::get('booking.step') < 2) {
            return redirect()->route('trips.index')->with('error', 'Please complete all booking steps.');
        }

        $bookingData = Session::get('booking');
        $tripInventory = TripInventory::with(['trip.office', 'trip.photos', 'prices'])->findOrFail($bookingData['trip_inventory_id']);

        return view('booking.review', compact('tripInventory', 'bookingData'));
    }

    /**
     * Create the final booking (Step 4 - Submit).
     */
    public function store(Request $request)
    {
        // Validate terms acceptance
        $request->validate([
            'terms_accepted' => 'required|accepted',
        ]);

        // Check if all booking data exists
        if (!Session::has('booking') || Session::get('booking.step') < 2) {
            return redirect()->route('trips.index')->with('error', 'Booking session expired. Please start again.');
        }

        $bookingData = Session::get('booking');
        $tripInventory = TripInventory::with('trip')->findOrFail($bookingData['trip_inventory_id']);

        // Final seat availability check
        if ($tripInventory->available_seats < $bookingData['number_of_seats']) {
            Session::forget('booking');
            return redirect()->route('trips.show', $tripInventory->trip)
                ->with('error', 'Sorry, not enough seats available anymore.');
        }

        try {
            DB::beginTransaction();

            // Get pending status
            $pendingStatus = BookingStatus::where('name', 'Pending Payment')->first();
            if (!$pendingStatus) {
                throw new \Exception('Pending booking status not found in database.');
            }

            // Create booking
            $booking = Booking::create([
                'trip_inventory_id' => $bookingData['trip_inventory_id'],
                'booking_office_id' => $tripInventory->trip->office_id,
                'booked_by_user_id' => auth()->id(), // Public booking, no user
                'status_id' => $pendingStatus->id,
                'number_of_seats' => $bookingData['number_of_seats'],
                'total_amount' => $bookingData['total_amount'],
                'transaction_id' => $bookingData['transaction_id'],
                'payment_proof_path' => $bookingData['payment_proof_path'] ?? null,
                'notes' => 'Public booking via website',
            ]);

            // Create customers and booking seats
            foreach ($bookingData['customers'] as $customerData) {
                // Create customer
                $customer = Customer::create([
                    'first_name' => $customerData['first_name'],
                    'last_name' => $customerData['last_name'],
                    'phone_number' => $customerData['phone_number'],
                    'email' => $customerData['email'],
                    'national_id' => $customerData['national_id'] ?? null,
                    'passport_number' => $customerData['passport_number'] ?? null,
                    'office_id' => $tripInventory->trip->office_id,
                ]);

                // Create booking seat
                BookingSeat::create([
                    'booking_id' => $booking->id,
                    'customer_id' => $customer->id,
                    'passenger_type' => $customerData['passenger_type'],
                    'seat_quality' => $customerData['seat_quality'],
                    'price_paid' => $customerData['price'],
                ]);
            }

            DB::commit();

            // Clear session
            Session::forget('booking');

            return redirect()->route('booking.success', $booking)->with('success', 'Booking created successfully!');
        } catch (\Exception $e) {
            DB::rollBack();

            return back()->with('error', 'An error occurred while creating your booking. Please try again. Error: ' . $e->getMessage());
        }
    }

    /**
     * Show booking success page.
     */
    public function success(Booking $booking)
    {
        $booking->load(['tripInventory.trip.office', 'bookingSeats.customer', 'status']);

        return view('booking.success', compact('booking'));
    }
}
