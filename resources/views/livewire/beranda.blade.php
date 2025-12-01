<div>
    <!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>POS Dashboard - Light Theme</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet" />

    <style>
        body {
            background: #f5f7fa;
            color: #333;
        }

        .dashboard-header {
            background: #ffffff;
            border-radius: 16px;
            padding: 24px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
            animation: fadeIn 0.6s ease;
        }

        .stat-card {
            background: #ffffff;
            border-radius: 18px;
            padding: 24px;
            box-shadow: 0 6px 20px rgba(0,0,0,0.06);
            transition: 0.28s ease;
            animation: fadeInUp 0.6s ease;
        }

        .stat-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 12px 24px rgba(0,0,0,0.12);
        }

        .section-title {
            font-weight: 600;
            font-size: 1.15rem;
            margin-bottom: 12px;
        }

        .table-modern thead th {
            background: #eef1f5;
            border: none;
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .table-modern tbody tr {
            transition: background 0.2s;
        }

        .table-modern tbody tr:hover {
            background: #f4f8ff;
        }

        .info-card {
            background: #ffffff;
            border-radius: 14px;
            box-shadow: 0 6px 20px rgba(0,0,0,0.06);
            transition: 0.25s;
            animation: fadeIn 0.6s ease;
        }

        .info-card:hover {
            transform: translateY(-5px);
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>
    <div class="container py-4">

        <!-- HEADER -->
        <div class="dashboard-header mb-4">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h2 class="mb-1 fw-bold">
                        <i class="bi bi-speedometer2 me-2 text-danger"></i>
                        Dashboard Overview
                    </h2>
                    <p class="text-muted mb-0">
                        <i class="bi bi-calendar3 me-1"></i>{{ now()->format('l, d F Y') }}
                    </p>
                </div>
                <span class="badge bg-success px-3 py-2 shadow-sm">
                    <i class="bi bi-circle-fill me-1" style="font-size: 8px"></i>Online
                </span>
            </div>
        </div>

        <!-- STATISTIK HARI INI -->
        <h5 class="section-title text-danger"><i class="bi bi-graph-up-arrow me-2"></i>Statistik Hari Ini</h5>
        <div class="row g-3 mb-4">

            <div class="col-xl-3 col-md-6">
                <div class="stat-card">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <div>
                            <small class="text-muted">Total Transaksi</small>
                            <h3 class="fw-bold">{{ $totalTransaksiHariIni }}</h3>
                        </div>
                        <div class="bg-danger bg-opacity-10 text-danger p-3 rounded-circle">
                            <i class="bi bi-cart-check fs-3"></i>
                        </div>
                    </div>
                    <small class="text-muted"><i class="bi bi-arrow-up-short"></i> Hari ini</small>
                </div>
            </div>

            <div class="col-xl-3 col-md-6">
                <div class="stat-card">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <div>
                            <small class="text-muted">Pendapatan</small>
                            <h3 class="fw-bold">Rp {{ number_format($pendapatanHariIni, 0, ',', '.') }}</h3>
                        </div>
                        <div class="bg-success bg-opacity-10 text-success p-3 rounded-circle">
                            <i class="bi bi-cash-coin fs-3"></i>
                        </div>
                    </div>
                    <small class="text-muted"><i class="bi bi-arrow-up-short"></i> Revenue</small>
                </div>
            </div>

            <div class="col-xl-3 col-md-6">
                <div class="stat-card">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <div>
                            <small class="text-muted">Produk Terjual</small>
                            <h3 class="fw-bold">{{ $jumlahProdukTerjual }}</h3>
                        </div>
                        <div class="bg-info bg-opacity-10 text-info p-3 rounded-circle">
                            <i class="bi bi-box-seam fs-3"></i>
                        </div>
                    </div>
                    <small class="text-muted"><i class="bi bi-arrow-up-short"></i> Items</small>
                </div>
            </div>

            <div class="col-xl-3 col-md-6">
                <div class="stat-card">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <div>
                            <small class="text-muted">Rata-rata</small>
                            <h3 class="fw-bold">Rp {{ $totalTransaksiHariIni > 0 ? number_format($pendapatanHariIni / $totalTransaksiHariIni, 0, ',', '.') : '0' }}</h3>
                        </div>
                        <div class="bg-warning bg-opacity-10 text-warning p-3 rounded-circle">
                            <i class="bi bi-graph-up fs-3"></i>
                        </div>
                    </div>
                    <small class="text-muted"><i class="bi bi-calculator"></i> Per transaksi</small>
                </div>
            </div>
        </div>

        <!-- STATISTIK KESELURUHAN -->
        <h5 class="section-title text-danger"><i class="bi bi-bar-chart-line me-2"></i>Statistik Keseluruhan</h5>
        <div class="row g-3 mb-4">
            <div class="col-xl-4 col-md-6">
                <div class="info-card p-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <small class="text-muted">Total Pengguna</small>
                            <h3 class="fw-bold">{{ $total_user }}</h3>
                            <small class="text-success"><i class="bi bi-arrow-up"></i> Registered</small>
                        </div>
                        <div class="text-danger fs-1 bg-danger bg-opacity-10 p-3 rounded-circle">
                            <i class="bi bi-people"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-4 col-md-6">
                <div class="info-card p-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <small class="text-muted">Total Produk</small>
                            <h3 class="fw-bold">{{ $total_produk }}</h3>
                            <small class="text-info"><i class="bi bi-boxes"></i> Catalog</small>
                        </div>
                        <div class="text-info fs-1 bg-info bg-opacity-10 p-3 rounded-circle">
                            <i class="bi bi-shop"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-4 col-md-6">
                <div class="info-card p-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <small class="text-muted">Total Transaksi</small>
                            <h3 class="fw-bold">{{ $total_transaksi }}</h3>
                            <small class="text-warning"><i class="bi bi-receipt"></i> All time</small>
                        </div>
                        <div class="text-warning fs-1 bg-warning bg-opacity-10 p-3 rounded-circle">
                            <i class="bi bi-credit-card"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- TRANSAKSI TERBARU & INFO -->
        <div class="row g-4">
            
            <!-- Transaksi Terbaru -->
            <div class="col-xl-8">
                <div class="info-card p-0">
                    <div class="p-4 border-bottom">
                        <div class="d-flex justify-content-between align-items-center">
                            <h5 class="fw-semibold mb-0">
                                <i class="bi bi-clock-history me-2 text-danger"></i>Transaksi Terbaru
                            </h5>
                            <button class="btn btn-sm btn-danger">View All <i class="bi bi-arrow-right ms-1"></i></button>
                        </div>
                    </div>

                    <div class="p-3">
                        <div class="table-responsive">
                            <table class="table table-modern table-hover mb-0">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Tanggal</th>
                                        <th>Total</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($transaksiTerbaru as $transaksi)
                                    <tr>
                                        <td class="fw-semibold">#{{ $transaksi->id }}</td>
                                        <td class="text-muted">{{ $transaksi->created_at->format('d M Y, H:i') }}</td>
                                        <td class="fw-bold">Rp {{ number_format($transaksi->total, 0, ',', '.') }}</td>
                                        <td><span class="badge bg-success"><i class="bi bi-check-circle me-1"></i>Completed</span></td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="4" class="text-center py-4 text-muted">
                                            <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                                            Belum ada transaksi
                                        </td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Info Sistem -->
            <div class="col-xl-4">
                <div class="info-card p-4 mb-4">
                    <h5 class="fw-semibold mb-3"><i class="bi bi-info-circle me-2 text-danger"></i>Status Sistem</h5>

                    <div class="d-flex justify-content-between mb-3 pb-3 border-bottom">
                        <div>
                            <small class="text-muted">Server</small>
                            <p class="fw-semibold mb-0">Operational</p>
                        </div>
                        <span class="badge bg-success"><i class="bi bi-check-circle"></i></span>
                    </div>

                    <div class="d-flex justify-content-between mb-3 pb-3 border-bottom">
                        <div>
                            <small class="text-muted">Database</small>
                            <p class="fw-semibold mb-0">Connected</p>
                        </div>
                        <span class="badge bg-success"><i class="bi bi-check-circle"></i></span>
                    </div>

                    <div class="d-flex justify-content-between">
                        <div>
                            <small class="text-muted">Last Backup</small>
                            <p class="fw-semibold mb-0">2 hours ago</p>
                        </div>
                        <span class="badge bg-info"><i class="bi bi-clock"></i></span>
                    </div>
                </div>

                <!-- Tips -->
                <div class="info-card p-4">
                    <h5 class="fw-semibold mb-3"><i class="bi bi-lightbulb me-2 text-warning"></i>Tips Hari Ini</h5>
                    <p class="text-muted small mb-3">Pantau stok produk secara berkala agar tidak kehabisan barang populer.</p>
                    <small class="text-danger d-flex align-items-center"><i class="bi bi-arrow-right-circle me-1"></i> Lihat menu Produk</small>
                </div>
            </div>
        </div>

        <!-- FOOTER -->
        <div class="row mt-4 text-center g-3">
            <div class="col-md-3 col-6">
                <i class="bi bi-shield-check fs-1 text-success"></i>
                <p class="text-muted mt-2 small">Secure System</p>
            </div>
            <div class="col-md-3 col-6">
                <i class="bi bi-speedometer fs-1 text-danger"></i>
                <p class="text-muted mt-2 small">Fast Performance</p>
            </div>
            <div class="col-md-3 col-6">
                <i class="bi bi-cloud-check fs-1 text-info"></i>
                <p class="text-muted mt-2 small">Auto Backup</p>
            </div>
            <div class="col-md-3 col-6">
                <i class="bi bi-headset fs-1 text-warning"></i>
                <p class="text-muted mt-2 small">24/7 Support</p>
            </div>
        </div>

    </div>
</body>
</html>

</div>