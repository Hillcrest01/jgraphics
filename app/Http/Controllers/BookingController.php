<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function create()
    {
        return view('booking');
    }

    public function store(Request $request)
    {
        $request->validate([
            'customer_name' => 'required|max:255',
            'email' => 'required|email',
            'phone' => 'required',
            'booking_date' => 'required|date',
            // 'booking_time' => 'required',
        ]);

        Booking::create($request->all());

        return redirect()->route('confirmation');
    }

    public function confirmation()
    {
        return view('confirmation');
    }
}