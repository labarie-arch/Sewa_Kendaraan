<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Rental;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MyRentalsController extends Controller
{
    public function index()
    {
        $rentals = Rental::with(['vehicle.vehicleType'])
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('user.my-rentals', compact('rentals'));
    }

    public function cancel(Rental $rental)
    {
        // Check if rental belongs to current user
        if ($rental->user_id !== Auth::id()) {
            abort(403);
        }

        // Can only cancel booked rentals
        if ($rental->status !== 'booked') {
            return redirect()->route('user.my-rentals')
                ->with('error', 'Hanya penyewaan dengan status "booked" yang dapat dibatalkan');
        }

        $rental->update(['status' => 'cancelled']);

        // Increase vehicle stock
        $rental->vehicle->increment('stock');

        return redirect()->route('user.my-rentals')
            ->with('success', 'Penyewaan berhasil dibatalkan');
    }
}
