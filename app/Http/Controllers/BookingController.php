<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BookingController extends Controller
{
    public function index()
    {
        $categories = \App\Models\MenuCategory::with(['menuItems' => function($query) {
            $query->where('is_active', true);
        }])->orderBy('order_index')->get();

        return view('welcome', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'required|string|max:20',
            'booking_date' => 'required|date|after_or_equal:today',
            'booking_time' => 'required',
            'guests' => 'required|integer|min:1|max:20',
            'message' => 'nullable|string|max:500',
        ]);

        $validated['reference_number'] = strtoupper(Str::random(8));
        $validated['status'] = 'pending';

        $booking = Booking::create($validated);

        return redirect()->route('bookings.success', $booking->reference_number);
    }

    public function success($reference)
    {
        $booking = Booking::where('reference_number', $reference)->firstOrFail();
        
        $whatsappMessage = "Hello, I'd like to confirm my booking!\n\n" .
            "*Name:* {$booking->name}\n" .
            "*Ref:* {$booking->reference_number}\n" .
            "*Date:* {$booking->booking_date}\n" .
            "*Time:* {$booking->booking_time}\n" .
            "*Guests:* {$booking->guests}";

        $whatsappUrl = "https://wa.me/YOUR_PHONE_NUMBER?text=" . urlencode($whatsappMessage);

        return view('bookings.success', compact('booking', 'whatsappUrl'));
    }
}
