<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Room;
use App\Models\Booking;
use Illuminate\Support\Facades\Auth;

class RoomController extends Controller
{
    /**
     * Create a new controller instance.
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Display a listing of rooms with filters
     */
    public function index(Request $request)
    {
        $query = Room::active();

        // Apply filters
        if ($request->filled('type')) {
            $query->ofType($request->type);
        }

        if ($request->filled('guests')) {
            $query->withCapacity($request->guests);
        }

        // Check availability if dates provided
        $rooms = $query->get();

        if ($request->filled(['check_in', 'check_out'])) {
            $checkIn = $request->check_in;
            $checkOut = $request->check_out;

            $rooms = $rooms->filter(function ($room) use ($checkIn, $checkOut) {
                return $room->isAvailable($checkIn, $checkOut);
            });
        }

        return view('rooms.index', compact('rooms'));
    }

    /**
     * Show booking form for a specific room
     */
    public function showBookingForm(Request $request, Room $room)
    {
        $request->validate([
            'check_in' => 'required|date|after_or_equal:today',
            'check_out' => 'required|date|after:check_in',
        ]);

        if (!$room->isAvailable($request->check_in, $request->check_out)) {
            return back()->with('error', 'This room is not available for selected dates.');
        }

        $checkIn = new \DateTime($request->check_in);
        $checkOut = new \DateTime($request->check_out);
        $nights = $checkIn->diff($checkOut)->days;
        $total = $room->price * $nights;

        return view('rooms.booking', compact('room', 'nights', 'total'));
    }
}
