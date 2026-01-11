@extends('layouts.user')

@section('title', 'Katalog Kendaraan')

@section('content')
    <h4 class="mb-4">Katalog Kendaraan</h4>

    <div class="row">
        @forelse($vehicles as $vehicle)
            <div class="col-md-4 mb-4">
                <div class="card h-100">
                    @if($vehicle->image)
                        <img src="{{ asset('storage/' . $vehicle->image) }}" class="card-img-top" alt="{{ $vehicle->name }}"
                            style="height: 200px; object-fit: cover;">
                    @else
                        <div class="card-img-top bg-label-secondary d-flex align-items-center justify-content-center"
                            style="height: 200px;">
                            <i class='bx bx-car bx-lg'></i>
                        </div>
                    @endif
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title">{{ $vehicle->name }}</h5>
                        <p class="card-text text-muted mb-2">
                            <i class='bx bx-category'></i> {{ $vehicle->vehicleType->name }}
                        </p>
                        <p class="card-text fw-bold text-primary mb-3">
                            Rp {{ number_format($vehicle->daily_price, 0, ',', '.') }} / hari
                        </p>
                        <p class="card-text mb-3">
                            Stok:
                            <span class="badge {{ $vehicle->stock > 0 ? 'bg-label-success' : 'bg-label-danger' }}">
                                {{ $vehicle->stock }} unit
                            </span>
                        </p>
                        <div class="mt-auto">
                            @if($vehicle->stock > 0)
                                <button type="button" class="btn btn-primary w-100"
                                    onclick="showRentModal({{ $vehicle->id }}, '{{ $vehicle->name }}', {{ $vehicle->daily_price }})">
                                    <i class='bx bx-calendar-check'></i> Sewa Sekarang
                                </button>
                            @else
                                <button class="btn btn-secondary w-100" disabled>
                                    Tidak Tersedia
                                </button>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="card">
                    <div class="card-body text-center py-5">
                        <i class='bx bx-car bx-lg text-muted mb-3'></i>
                        <p class="text-muted">Belum ada kendaraan tersedia</p>
                    </div>
                </div>
            </div>
        @endforelse
    </div>

    <!-- Rent Modal -->
    <div class="modal fade" id="rentModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="{{ route('user.rent') }}" method="POST">
                    @csrf
                    <input type="hidden" name="vehicle_id" id="vehicle_id">

                    <div class="modal-header">
                        <h5 class="modal-title">Sewa Kendaraan</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="fw-bold">Kendaraan:</label>
                            <p id="vehicle_name"></p>
                        </div>
                        <div class="mb-3">
                            <label class="fw-bold">Harga per Hari:</label>
                            <p id="daily_rate"></p>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Tanggal Mulai</label>
                            <input type="date" name="start_date" id="start_date" class="form-control" required
                                min="{{ date('Y-m-d') }}" onchange="calculateTotal()">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Tanggal Selesai</label>
                            <input type="date" name="end_date" id="end_date" class="form-control" required
                                min="{{ date('Y-m-d') }}" onchange="calculateTotal()">
                        </div>
                        <div class="alert alert-info" id="price_info" style="display: none;">
                            <strong>Estimasi Total:</strong> <span id="total_price"></span>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Konfirmasi Sewa</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        let currentDailyRate = 0;

        function showRentModal(vehicleId, vehicleName, dailyRate) {
            document.getElementById('vehicle_id').value = vehicleId;
            document.getElementById('vehicle_name').textContent = vehicleName;
            document.getElementById('daily_rate').textContent = 'Rp ' + dailyRate.toLocaleString('id-ID');
            currentDailyRate = dailyRate;

            document.getElementById('start_date').value = '';
            document.getElementById('end_date').value = '';
            document.getElementById('price_info').style.display = 'none';

            new bootstrap.Modal(document.getElementById('rentModal')).show();
        }

        function calculateTotal() {
            const startDate = document.getElementById('start_date').value;
            const endDate = document.getElementById('end_date').value;

            if (startDate && endDate) {
                const start = new Date(startDate);
                const end = new Date(endDate);
                const days = Math.ceil((end - start) / (1000 * 60 * 60 * 24));

                if (days > 0) {
                    const total = days * currentDailyRate;
                    document.getElementById('total_price').textContent =
                        `Rp ${total.toLocaleString('id-ID')} (${days} hari)`;
                    document.getElementById('price_info').style.display = 'block';
                } else {
                    document.getElementById('price_info').style.display = 'none';
                }
            }
        }
    </script>
@endsection