<div class="container py-3">

    <!-- ========================= HEADER AREA ========================= -->
    <div class="bg-white p-3 mb-3 rounded-3 shadow-sm d-flex justify-content-between align-items-center">
        <div>
            <h3 class="fw-bold text-danger mb-0">💳 Koperasi Bina Sejahtera</h3>
            <small class="text-muted">Kelola transaksi penjualan dengan mudah dan cepat</small>
        </div>

        <!-- ACTION BUTTON -->
        <div class="d-flex gap-2">
            @if(!$transaksiAktif)
                <button class="btn btn-danger px-4 shadow-sm" wire:click='transaksiBaru'>
                    <i class="bi bi-plus-circle me-1"></i> Transaksi Baru
                </button>
            @else
                <button class="btn btn-danger px-4 shadow-sm" wire:click='batalTransaksi'>
                    <i class="bi bi-x-circle me-1"></i> Batalkan
                </button>
            @endif

            <button class="btn btn-outline-danger disabled" wire:loading>
                <span class="spinner-border spinner-border-sm me-1"></span> Loading...
            </button>
        </div>
    </div>

    <!-- ========================= KONTEN STATIS ========================= -->
    @if(!$transaksiAktif)
        <div class="row mb-4">
            <!-- Card 1 -->
            <div class="col-md-4">
                <div class="card shadow-sm border-0 rounded-4 h-100">
                    <div class="card-body">
                        <h5 class="fw-bold text-primary"><i class="bi bi-info-circle me-1"></i> Informasi POS</h5>
                        <p class="text-muted mb-0">
                            Gunakan menu <strong>Transaksi Baru</strong> untuk memulai penjualan.  
                            Scan barcode atau masukkan kode barang untuk menambah item dengan cepat.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Card 2 -->
            <div class="col-md-4">
                <div class="card shadow-sm border-0 rounded-4 h-100">
                    <div class="card-body">
                        <h5 class="fw-bold text-success"><i class="bi bi-lightning-charge me-1"></i> Tips Penggunaan</h5>
                        <ul class="text-muted small mb-0">
                            <li>Gunakan input kode untuk mempercepat transaksi</li>
                            <li>Tekan Enter setelah memasukkan kode barang</li>
                            <li>Pastikan jumlah bayar ≥ total</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Card 3 -->
            <div class="col-md-4">
                <div class="card shadow-sm border-0 rounded-4 h-100">
                    <div class="card-body">
                        <h5 class="fw-bold text-warning"><i class="bi bi-stars me-1"></i> Fitur Tambahan</h5>
                        <p class="text-muted small mb-0">
                            - Detail riwayat transaksi<br>
                            - Cetak struk otomatis<br>
                            - Perhitungan kembalian otomatis<br>
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Illustrator Placeholder -->
        <div class="text-center py-5 opacity-75">
            <img src="https://cdn-icons-png.flaticon.com/512/3081/3081559.png" width="140" class="mb-3 opacity-75">
            <h5 class="fw-bold text-danger">Belum ada transaksi</h5>
            <p class="text-muted">Klik tombol <strong>Transaksi Baru</strong> untuk memulai penjualan.</p>
        </div>
    @endif
    

    <!-- ========================= TRANSAKSI AKTIF ========================= -->
    @if ($transaksiAktif)
    <div class="row g-3">

        <!-- ================== BAGIAN KIRI ================== -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm animate__animated animate__fadeIn">
                
                <div class="card-header bg-white border-0">
                    <h5 class="m-0 fw-bold text-danger d-flex align-items-center">
                        <i class="bi bi-receipt me-1"></i> Transaksi Aktif
                    </h5>
                    <small class="text-muted">No Invoice: <strong>{{ $transaksiAktif->kode }}</strong></small>
                </div>

                <div class="card-body">

                    <label class="fw-semibold">Input Kode Barang</label>
                    <input type="text" 
                           class="form-control form-control-lg mb-3 shadow-sm"
                           placeholder="Masukkan atau scan kode barang..."
                           wire:model.live="kode">

                    <!-- TABLE -->
                    <div class="table-responsive">
                        <table class="table table-striped table-hover align-middle shadow-sm">
                            <thead class="table-light">
                                <tr>
                                    <th>#</th>
                                    <th>Kode</th>
                                    <th>Nama</th>
                                    <th class="text-end">Harga</th>
                                    <th class="text-center">Qty</th>
                                    <th class="text-end">Subtotal</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>

                                @forelse ($semuaProduk as $produk)
                                <tr class="animate__animated animate__fadeIn">
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $produk->produk->kode }}</td>
                                    <td>{{ $produk->produk->nama }}</td>
                                    <td class="text-end">Rp {{ number_format($produk->produk->harga, 0, ',', '.') }}</td>
                                    <td class="text-center">{{ $produk->jumlah }}</td>
                                    <td class="text-end">Rp {{ number_format($produk->produk->harga * $produk->jumlah, 0, ',', '.') }}</td>
                                    <td class="text-end">
                                        <button class="btn btn-outline-danger btn-sm"
                                            wire:click="hapusProduk({{ $produk->id }})">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" class="text-center text-muted py-3">
                                        <i class="bi bi-archive"></i> Belum ada produk
                                    </td>
                                </tr>
                                @endforelse

                            </tbody>
                        </table>
                    </div>

                </div>
            </div>
        </div>

        <!-- ================== BAGIAN KANAN ================== -->
        <div class="col-lg-4">

            <!-- RINGKASAN -->
            <div class="card shadow-sm border-0 mb-3 animate__animated animate__fadeInRight">
                <div class="card-header bg-white fw-bold text-danger border-0">
                    <i class="bi bi-cash-stack me-1"></i> Ringkasan Pembayaran
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <span class="fw-semibold text-muted">Total Belanja</span>
                        <span class="fw-bold text-dark fs-5">Rp {{ number_format($totalSemuaBelanja, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>

            <!-- BAYAR -->
            <div class="card shadow-sm border-0 mb-3 animate__animated animate__fadeInRight">
                <div class="card-header bg-white fw-bold text-danger border-0">
                    <i class="bi bi-wallet2 me-1"></i> Input Pembayaran
                </div>
                <div class="card-body">
                    <input type="number" class="form-control form-control-lg shadow-sm" 
                           placeholder="Jumlah uang..." wire:model.live="bayar">
                </div>
            </div>

            <!-- KEMBALIAN -->
            <div class="card shadow-sm border-0 animate__animated animate__fadeInRight">
                <div class="card-header bg-white fw-bold text-danger border-0">
                    <i class="bi bi-arrow-return-left me-1"></i> Kembalian
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between fs-5 fw-bold">
                        <span>Rp</span>
                        <span>{{ number_format($kembalian, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>

            <!-- VALIDASI -->
            @if ($bayar)
                @if ($kembalian < 0)
                    <div class="alert alert-danger mt-3 shadow-sm animate__animated animate__shakeX">
                        <i class="bi bi-exclamation-triangle me-1"></i> Uang kurang!
                    </div>
                @else
                    <button class="btn btn-success w-100 btn-lg mt-3 shadow-sm animate__animated animate__pulse"
                            wire:click="transaksiSelesai">
                        <i class="bi bi-check-circle me-1"></i> Bayar Sekarang
                    </button>
                @endif
            @endif

        </div>
    </div>
    @endif
</div>
