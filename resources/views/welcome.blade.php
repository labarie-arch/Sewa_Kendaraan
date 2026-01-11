<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vehicle Rental System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
</head>

<body class="bg-light">
    <div class="min-vh-100 d-flex align-items-center">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-8 text-center">
                    <div class="card shadow-lg">
                        <div class="card-body p-5">
                            <h1 class="display-4 mb-4">
                                <i class="bi bi-car-front-fill text-primary"></i>
                                Vehicle Rental System
                            </h1>
                            <p class="lead text-muted mb-5">
                                Sistem manajemen penyewaan kendaraan yang mudah dan efisien
                            </p>

                            <div class="row g-3 mb-4">
                                <div class="col-md-4">
                                    <div class="card border-primary h-100">
                                        <div class="card-body">
                                            <i class="bi bi-speedometer2 text-primary fs-1"></i>
                                            <h5 class="mt-3">Admin Dashboard</h5>
                                            <p class="text-muted small">Kelola kendaraan dan penyewaan</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="card border-success h-100">
                                        <div class="card-body">
                                            <i class="bi bi-grid text-success fs-1"></i>
                                            <h5 class="mt-3">User Catalog</h5>
                                            <p class="text-muted small">Browse dan booking kendaraan</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="card border-info h-100">
                                        <div class="card-body">
                                            <i class="bi bi-clock-history text-info fs-1"></i>
                                            <h5 class="mt-3">Rental History</h5>
                                            <p class="text-muted small">Track penyewaan Anda</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="d-grid gap-3 d-md-flex justify-content-md-center">
                                <a href="/catalog" class="btn btn-primary btn-lg px-5">
                                    <i class="bi bi-eye"></i> Lihat Katalog
                                </a>
                            </div>

                            <hr class="my-5">

                            <div class="alert alert-info">
                                <strong><i class="bi bi-info-circle"></i> Demo Credentials:</strong><br>
                                <div class="mt-3">
                                    <strong>Admin:</strong> admin@rental.com / password<br>
                                    <strong>User:</strong> user@rental.com / password
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>