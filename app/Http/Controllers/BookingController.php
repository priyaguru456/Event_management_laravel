<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    // Show all bookings (Admin view)
    public function index()
    {
        $bookings = Booking::with('user', 'event')->get();
        return view('admin.bookings', compact('bookings'));
    }

    // Optionally, show user bookings
    public function userBookings()
    {
        $bookings = auth()->user()->bookings()->with('event')->get();
        return view('user.bookings', compact('bookings'));
    }
}
