<div class="container">
    <div class="row mt-4">
        <div class="col-12">

            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-body">

                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h4 class="fw-bold text-danger mb-0">
                            <i class="bi bi-bar-chart-line me-2"></i> Laporan Transaksi
                        </h4>

                        <a href="{{ url('cetak') }}" target="_blank"
                           class="btn btn-danger btn-sm px-3 rounded-3 fw-semibold shadow-sm">
                            <i class="bi bi-printer-fill me-1"></i> CETAK
                        </a>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">

                            <thead class="bg-danger text-white">
                                <tr>
                                    <th><i class="bi bi-hash"></i> No</th>
                                    <th><i class="bi bi-calendar3"></i> Tanggal</th>
                                    <th><i class="bi bi-receipt"></i> No Inv</th>
                                    <th><i class="bi bi-cash-stack"></i> Total</th>
                                </tr>
                            </thead>

                            <tbody style="font-size: 15px;">
                                @foreach ($semuaTransaksi as $transaksi)
                                    <tr class="border-bottom">
                                        <td class="fw-semibold">{{ $loop->iteration }}</td>
                                        <td>{{ $transaksi->created_at }}</td>
                                        <td class="fw-semibold text-danger">{{ $transaksi->kode }}</td>
                                        <td class="fw-bold text-success">
                                            Rp {{ number_format($transaksi->total, 2, ',', '.') }}
                                        </td>
                                    </tr>
                                @endforeach

                                @if ($semuaTransaksi->count() == 0)
                                    <tr>
                                        <td colspan="4" class="text-center py-4 text-muted">
                                            <i class="bi bi-exclamation-circle"></i> Tidak ada transaksi
                                        </td>
                                    </tr>
                                @endif
                            </tbody>

                        </table>
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>
