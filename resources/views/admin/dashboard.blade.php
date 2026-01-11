@extends('layouts.admin')

@section('content')
    <h4 class="py-3 mb-4">
        <span class="text-muted fw-light">Admin /</span> Dashboard
    </h4>

    <!-- Statistics Cards -->
    <div class="row">
        <div class="col-lg-3 col-md-6 col-sm-6 mb-4">
            <div class="card">
                <div class="card-body">
                    <div class="card-title d-flex align-items-start justify-content-between">
                        <div class="avatar flex-shrink-0">
                            <i class='bx bxs-car bx-md text-primary'></i>
                        </div>
                    </div>
                    <span class="fw-medium d-block mb-1">Total Kendaraan</span>
                    <h3 class="card-title mb-2">{{ $stats['total_vehicles'] }}</h3>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 col-sm-6 mb-4">
            <div class="card">
                <div class="card-body">
                    <div class="card-title d-flex align-items-start justify-content-between">
                        <div class="avatar flex-shrink-0">
                            <i class='bx bx-list-check bx-md text-success'></i>
                        </div>
                    </div>
                    <span class="fw-medium d-block mb-1">Total Penyewaan</span>
                    <h3 class="card-title mb-2">{{ $stats['total_rentals'] }}</h3>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 col-sm-6 mb-4">
            <div class="card">
                <div class="card-body">
                    <div class="card-title d-flex align-items-start justify-content-between">
                        <div class="avatar flex-shrink-0">
                            <i class='bx bx-time-five bx-md text-warning'></i>
                        </div>
                    </div>
                    <span class="fw-medium d-block mb-1">Sedang Berlangsung</span>
                    <h3 class="card-title mb-2">{{ $stats['ongoing_rentals'] }}</h3>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 col-sm-6 mb-4">
            <div class="card">
                <div class="card-body">
                    <div class="card-title d-flex align-items-start justify-content-between">
                        <div class="avatar flex-shrink-0">
                            <i class='bx bx-wallet bx-md text-info'></i>
                        </div>
                    </div>
                    <span class="fw-medium d-block mb-1">Total Pendapatan</span>
                    <h3 class="card-title mb-2">Rp {{ number_format($stats['total_revenue'], 0, ',', '.') }}</h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Rentals -->
    <div class="card">
        <h5 class="card-header">Penyewaan Terbaru</h5>
        <div class="table-responsive text-nowrap">
            <table class="table">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Penyewa</th>
                        <th>Kendaraan</th>
                        <th>Tanggal Mulai</th>
                        <th>Tanggal Selesai</th>
                        <th>Total Harga</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody class="table-border-bottom-0">
                    @forelse($recent_rentals as $rental)
                        <tr>
                            <td><strong>{{ $rental->id }}</strong></td>
                            <td>{{ $rental->user->name }}</td>
                            <td>{{ $rental->vehicle->name }}</td>
                            <td>{{ $rental->start_date->format('d/m/Y') }}</td>
                            <td>{{ $rental->end_date->format('d/m/Y') }}</td>
                            <td>Rp {{ number_format($rental->total_price, 0, ',', '.') }}</td>
                            <td>
                                @if($rental->status === 'booked')
                                    <span class="badge bg-label-info">Booked</span>
                                @elseif($rental->status === 'ongoing')
                                    <span class="badge bg-label-warning">Ongoing</span>
                                @elseif($rental->status === 'returned')
                                    <span class="badge bg-label-success">Returned</span>
                                @else
                                    <span class="badge bg-label-danger">Cancelled</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center">Belum ada penyewaan</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection