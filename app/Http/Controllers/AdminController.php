<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Barryvdh\DomPDF\Facade\Pdf;

class AdminController extends Controller
{
    public function showLogin()
    {
        return view('admin.login');
    }

    public function login(Request $request)
    {
        if (Auth::attempt($request->only('email', 'password'))) {
            return redirect()->route('admin.dashboard');
        }
        return back()->withErrors(['email' => 'Invalid credentials']);
    }

    public function dashboard()
    {
        $stats = [
            'total' => Booking::count(),
            'new' => Booking::where('status', 'new')->count(),
            'today' => Booking::whereDate('booking_date', today())->count(),
            'upcoming' => Booking::whereDate('booking_date', '>=', today())->count()
        ];

        $recent = Booking::latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'recent'));
    }

    public function bookings(Request $request)
    {
        $query = Booking::latest();
        
        if ($request->status) {
            $query->where('status', $request->status);
        }
        
        if ($request->date) {
            $query->where('booking_date', $request->date);
        }

        $bookings = $query->paginate(20);

        return view('admin.bookings', compact('bookings'));
    }

    public function updateStatus(Request $request, Booking $booking)
    {
        $booking->update(['status' => $request->status]);
        return back()->with('success', 'Status updated!');
    }

    public function update(Request $request, Booking $booking)
    {
        $booking->update($request->all());
        return back()->with('success', 'Booking updated!');
    }

    public function addBooking(Request $request)
    {
        Booking::create($request->all());
        return back()->with('success', 'Booking added!');
    }

    public function reports()
    {
        $statusCounts = Booking::groupBy('status')
            ->selectRaw('status, count(*) as count')
            ->pluck('count', 'status');

        return view('admin.reports', compact('statusCounts'));
    }

    public function showPassword()
    {
        return view('admin.password');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|min:8|confirmed',
        ]);

        if (!Hash::check($request->current_password, Auth::user()->password)) {
            return back()->withErrors(['current_password' => 'Current password is incorrect']);
        }

        Auth::user()->update(['password' => Hash::make($request->new_password)]);

        return back()->with('success', 'Password updated successfully!');
    }

    public function logout()
    {
        Auth::logout();
        return redirect()->route('admin.login');
    }

public function downloadReport(Request $request)
{
    $query = Booking::query();
    
    if ($request->status) {
        $query->where('status', $request->status);
    }
    
    if ($request->date) {
        $query->where('booking_date', $request->date);
    }

    $bookings = $query->latest()->get();
    
    $stats = [
        'total' => $bookings->count(),
        'new' => $bookings->where('status', 'new')->count(),
        'confirmed' => $bookings->where('status', 'confirmed')->count(),
        'completed' => $bookings->where('status', 'completed')->count(),
        'total_revenue' => $this->calculateRevenue($bookings)
    ];

    $pdf = PDF::loadView('admin.pdf', [
        'bookings' => $bookings,
        'stats' => $stats,
        'filters' => $request->all(),
        'generated_at' => now()->format('F j, Y g:i A')
    ]);

    return $pdf->download('jgraphics-bookings-report-' . now()->format('Y-m-d') . '.pdf');
}

private function calculateRevenue($bookings)
{
    $prices = [
        'standard' => 50,
        'premium' => 80,
        'deluxe' => 120
    ];

    return $bookings->sum(function($booking) use ($prices) {
        return $prices[$booking->package] ?? 0;
    });
}
}