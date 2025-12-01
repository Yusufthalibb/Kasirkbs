<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Laporan Transaksi</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f8f9fa;
        }

        .report-header {
            text-align: center;
            margin-bottom: 25px;
        }

        .report-title {
            font-size: 24px;
            font-weight: 700;
        }

        .sub-title {
            color: #6c757d;
            font-size: 14px;
        }

        table th {
            background: #0d6efd !important;
            color: white !important;
            font-weight: 600;
        }

        @media print {
            body {
                background: white;
            }

            .card {
                border: none !important;
            }

            .no-print {
                display: none !important;
            }

            table th {
                -webkit-print-color-adjust: exact !important;
            }
        }
    </style>
</head>

<body onload="print()">
    <div class="container mt-4">

        <!-- Header -->
        <div class="report-header">
            <div class="report-title">Laporan Transaksi</div>
            <div class="sub-title">Cetakan otomatis — Aplikasi KBS Mart</div>
            <hr>
        </div>

        <!-- Tabel -->
        <div class="card shadow-sm">
            <div class="card-body p-0">

                <table class="table table-bordered mb-0">
                    <thead>
                        <tr class="text-center">
                            <th style="width: 50px;">No</th>
                            <th>Tanggal</th>
                            <th>No Invoice</th>
                            <th>Total (Rp)</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($semuaTransaksi as $transaksi)
                        <tr>
                            <td class="text-center">{{ $loop->iteration }}</td>
                            <td>{{ $transaksi->created_at->format('d M Y H:i') }}</td>
                            <td class="fw-semibold">{{ $transaksi->kode }}</td>
                            <td class="text-end">Rp {{ number_format($transaksi->total, 0, ',', '.') }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted py-3">
                                Tidak ada data transaksi
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>

            </div>
        </div>

        <p class="text-muted text-center mt-3">
            Dicetak pada: {{ now()->format('d M Y H:i') }}
        </p>

    </div>
</body>
</html>
