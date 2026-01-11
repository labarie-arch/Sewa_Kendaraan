<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Vehicle;
use App\Models\Rental;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CatalogController extends Controller
{
    public function index()
    {
        $vehicles = Vehicle::with('vehicleType')
            ->where('stock', '>', 0)
            ->get();

        return view('user.catalog', compact('vehicles'));
    }

    public function rent(Request $request)
    {
        $validated = $request->validate([
            'vehicle_id' => 'required|exists:vehicles,id',
            'start_date' => 'required|date|after_or_equal:today',
            'end_date' => 'required|date|after:start_date',
        ]);

        $vehicle = Vehicle::findOrFail($validated['vehicle_id']);

        // Check stock
        if ($vehicle->stock <= 0) {
            return redirect()->route('user.catalog')
                ->with('error', 'Kendaraan tidak tersedia');
        }

        // Calculate total price
        $start = \Carbon\Carbon::parse($validated['start_date']);
        $end = \Carbon\Carbon::parse($validated['end_date']);
        $days = $start->diffInDays($end);
        $totalPrice = $days * $vehicle->daily_price;

        // Create rental
        Rental::create([
            'user_id' => Auth::id(),
            'vehicle_id' => $validated['vehicle_id'],
            'start_date' => $validated['start_date'],
            'end_date' => $validated['end_date'],
            'total_price' => $totalPrice,
            'status' => 'booked',
        ]);

        // Decrease stock
        $vehicle->decrement('stock');

        return redirect()->route('user.my-rentals')
            ->with('success', 'Penyewaan berhasil dibuat');
    }
}
