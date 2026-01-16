<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Event;
use App\Models\Booking;

class UserController extends Controller
{
    /* ================= USER REGISTER ================= */
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|confirmed|min:6',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        return redirect()
            ->route('user.login')
            ->with('success', 'Registration successful. Please login.');
    }

    /* ================= USER LOGIN ================= */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::guard('web')->attempt($credentials)) {
            $request->session()->regenerate();

            return redirect()
                ->route('user.dashboard')
                ->with('success', 'Login successful');
        }

        return back()->with('error', 'Invalid email or password');
    }

    /* ================= USER DASHBOARD ================= */
    public function dashboard()
    {
        $events = Event::all();
        return view('user.dashboard', compact('events'));
    }

    /* ================= EVENT BOOKING ================= */
    public function bookEvent(Event $event)
    {
        Booking::create([
            'user_id' => Auth::id(),
            'event_id' => $event->id,
        ]);

        return back()->with('success', 'Event booked successfully');
    }

    /* ================= USER LOGOUT ================= */
    public function logout(Request $request)
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('user.login')
            ->with('success', 'Logout successful');
    }
}
