<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\MenuCategory;
use App\Models\MenuItem;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
    {
        $stats = [
            'total_bookings' => Booking::count(),
            'pending_bookings' => Booking::where('status', 'pending')->count(),
            'confirmed_bookings' => Booking::where('status', 'confirmed')->count(),
            'total_categories' => MenuCategory::count(),
            'total_items' => MenuItem::count(),
        ];

        $latestBookings = Booking::latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'latestBookings'));
    }

    public function bookings()
    {
        $bookings = Booking::latest()->paginate(10);
        return view('admin.bookings.index', compact('bookings'));
    }

    public function updateBookingStatus(Request $request, Booking $booking)
    {
        $request->validate([
            'status' => 'required|in:pending,confirmed,cancelled,completed',
        ]);

        $booking->update(['status' => $request->status]);

        $message = "";
        if ($request->status == 'confirmed') {
            $message = "Hi {$booking->name}, your booking #{$booking->reference_number} for {$booking->booking_date} at {$booking->booking_time} has been CONFIRMED. See you then!";
        } elseif ($request->status == 'cancelled') {
            $message = "Hi {$booking->name}, we're sorry to inform you that your booking #{$booking->reference_number} has been CANCELLED. Please contact us for details.";
        }

        $whatsappUrl = $message ? "https://wa.me/" . preg_replace('/[^0-9]/', '', $booking->phone) . "?text=" . urlencode($message) : null;

        return back()->with([
            'success' => "Booking #{$booking->reference_number} status updated to {$request->status}.",
            'whatsapp_url' => $whatsappUrl
        ]);
    }
}
