<div>
    <div class="container py-4">

    {{-- HEADER + STATIC INFO --}}
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h3 class="fw-bold text-dark mb-1">
                <i class="bi bi-box-seam text-danger me-2"></i> Kelola Produk
            </h3>
            <p class="text-secondary mb-0">
                Manajemen Produk KBS — tambah, edit, hapus, dan pantau stok dengan mudah.
            </p>
        </div>

        {{-- Static Mini Insight --}}
        <div class="d-none d-md-block">
            <div class="badge bg-light text-dark border shadow-sm rounded-pill px-3 py-2">
                <i class="bi bi-lightbulb text-warning me-1"></i>
                Tip: Pastikan stok selalu ter-update untuk menghindari error transaksi.
            </div>
        </div>
    </div>

    {{-- STATIC SUMMARY CARDS --}}
    <div class="row mb-4">

        <div class="col-md-4 mb-3">
            <div class="card shadow-sm border-0 rounded-4 hover-scale">
                <div class="card-body">
                    <h6 class="text-secondary">Total Produk</h6>
                    <h3 class="fw-bold text-dark">{{ count($semuaProduk) }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="card shadow-sm border-0 rounded-4 hover-scale">
                <div class="card-body">
                    <h6 class="text-secondary">Produk Stok Menipis</h6>
                    <h3 class="fw-bold text-danger">
                        {{ $semuaProduk->where('stok','<',5)->count() }}
                    </h3>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="card shadow-sm border-0 rounded-4 hover-scale">
                <div class="card-body">
                    <h6 class="text-secondary">Produk Terbaru</h6>
                    <h5 class="fw-bold text-danger">
                        {{ $semuaProduk->sortByDesc('created_at')->first()->nama ?? '—' }}
                    </h5>
                </div>
            </div>
        </div>

    </div>

    {{-- MENU BUTTONS --}}
    <div class="d-flex gap-2 mb-4">
        <button wire:click="pilihMenu('lihat')"
            class="btn {{ $pilihanMenu=='lihat' ? 'btn-danger' : 'btn-outline-danger' }} rounded-3 fw-semibold px-4">
            <i class="bi bi-table me-1"></i> Semua Produk
        </button>

        <button wire:click="pilihMenu('tambah')"
            class="btn {{ $pilihanMenu=='tambah' ? 'btn-danger' : 'btn-outline-danger' }} rounded-3 fw-semibold px-4">
            <i class="bi bi-plus-circle me-1"></i> Tambah Produk
        </button>
    </div>


    {{-- =========================
         MODE LIHAT PRODUK
         ========================= --}}
    @if ($pilihanMenu == 'lihat')

    <div class="card shadow-sm border-0 rounded-4">
        <div class="card-header bg-white border-0 py-3 d-flex justify-content-between">
            <h5 class="fw-bold mb-0"><i class="bi bi-list-check text-info me-2"></i> Daftar Produk</h5>

            <span class="badge bg-light text-dark px-3 py-2 border">
                <i class="bi bi-search me-1"></i> Mode tampilan tabel aktif
            </span>
        </div>

        <div class="card-body p-0">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Kode</th>
                        <th>Nama</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($semuaProduk as $produk)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td class="fw-semibold">{{ $produk->kode }}</td>
                        <td>{{ $produk->nama }}</td>
                        <td>Rp {{ number_format($produk->harga,0,',','.') }}</td>
                        <td>
                            <span class="badge bg-danger rounded-pill px-3 py-2">{{ $produk->stok }}</span>
                        </td>
                        <td class="text-center d-flex justify-content-center gap-2">
                            <button class="btn btn-sm btn-warning rounded-pill px-3"
                                wire:click="pilihEdit({{ $produk->id }})">
                                <i class="bi bi-pencil"></i> Edit
                            </button>
                            <button class="btn btn-sm btn-danger rounded-pill px-3"
                                wire:click="pilihHapus({{ $produk->id }})">
                                <i class="bi bi-trash"></i> Hapus
                            </button>
                        </td>
                    </tr>

                    @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">
                            <i class="bi bi-inbox text-secondary fs-3 d-block mb-2"></i>
                            Belum ada produk
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @endif


    {{-- =========================
         MODE TAMBAH PRODUK
         ========================= --}}
    @if ($pilihanMenu == 'tambah')

    <div class="card shadow-sm border-0 rounded-4">
        <div class="card-header bg-white border-0 py-3">
            <h5 class="fw-bold mb-0"><i class="bi bi-plus-circle text-success me-2"></i> Tambah Produk Baru</h5>
        </div>

        <div class="card-body">

            {{-- Static note --}}
            <div class="alert alert-info rounded-3 shadow-sm">
                <i class="bi bi-info-circle me-2"></i>
                Pastikan data yang dimasukkan benar sebelum disimpan.
            </div>

            <form wire:submit.prevent="simpan" class="border border-danger p-4 rounded-4">

    <div class="mb-3">
        <label class="form-label fw-semibold">Nama Produk</label>
        <input type="text" class="form-control form-control-lg rounded-3 border-danger" wire:model="nama">
        @error('nama') <small class="text-danger fw-semibold">{{ $message }}</small> @enderror
    </div>

    <div class="mb-3">
        <label class="form-label fw-semibold">Kode Produk</label>
        <input type="text" class="form-control form-control-lg rounded-3 border-danger" wire:model="kode">
        @error('kode') <small class="text-danger fw-semibold">{{ $message }}</small> @enderror
    </div>

    <div class="row">
        <div class="col-md-6 mb-3">
            <label class="form-label fw-semibold">Harga</label>
            <input type="number" class="form-control form-control-lg rounded-3 border-danger" wire:model="harga">
            @error('harga') <small class="text-danger fw-semibold">{{ $message }}</small> @enderror
        </div>

        <div class="col-md-6 mb-3">
            <label class="form-label fw-semibold">Stok</label>
            <input type="number" class="form-control form-control-lg rounded-3 border-danger" wire:model="stok">
            @error('stok') <small class="text-danger fw-semibold">{{ $message }}</small> @enderror
        </div>
    </div>

    <div class="d-flex gap-2 mt-3">
        <button class="btn btn-danger btn-lg rounded-3 px-4">
            <i class="bi bi-save me-1"></i> Simpan
        </button>
        <button class="btn btn-secondary btn-lg rounded-3 px-4" wire:click="batal">
            <i class="bi bi-x-circle me-1"></i> Batal
        </button>
    </div>

</form>

        </div>
    </div>

    @endif

    {{-- =========================
         MODE EDIT PRODUK
         ========================= --}}
    @if ($pilihanMenu == 'edit')

    <div class="card shadow-sm border-warning rounded-4">
        <div class="card-header bg-white border-0 py-3">
            <h5 class="fw-bold mb-0"><i class="bi bi-pencil text-warning me-2"></i> Edit Produk</h5>
        </div>

        <div class="card-body">

            <form wire:submit.prevent="simpanEdit">

                <div class="mb-3">
                    <label class="form-label fw-semibold">Nama Produk</label>
                    <input type="text" class="form-control form-control-lg rounded-3" wire:model="nama">
                    @error('nama') <small class="text-secondary fw-semibold">{{ $message }}</small> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Kode Produk</label>
                    <input type="text" class="form-control form-control-lg rounded-3" wire:model="kode">
                    @error('kode') <small class="text-secondary fw-semibold">{{ $message }}</small> @enderror
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Harga</label>
                        <input type="number" class="form-control form-control-lg rounded-3" wire:model="harga">
                        @error('harga') <small class="text-secondary fw-semibold">{{ $message }}</small> @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Stok</label>
                        <input type="number" class="form-control form-control-lg rounded-3" wire:model="stok">
                        @error('stok') <small class="text-secondary fw-semibold">{{ $message }}</small> @enderror
                    </div>
                </div>

                <div class="d-flex gap-2 mt-4">
                    <button class="btn btn-warning btn-lg rounded-3 px-4">
                        <i class="bi bi-save me-1"></i> Update
                    </button>

                    <button class="btn btn-secondary btn-lg rounded-3 px-4" wire:click="batal">
                        <i class="bi bi-x-circle me-1"></i> Batal
                    </button>
                </div>

            </form>

        </div>
    </div>

    @endif

    
    {{-- =========================
         MODE HAPUS PRODUK
         ========================= --}}
    @if ($pilihanMenu == 'hapus')

    <div class="card shadow-sm border-secondary rounded-4">
        <div class="card-header bg-white border-0 py-3">
            <h5 class="fw-bold mb-0 text-secondary">
                <i class="bi bi-trash me-2"></i> Konfirmasi Hapus
            </h5>
        </div>

        <div class="card-body">

            <div class="alert alert-warning rounded-3 shadow-sm">
                <i class="bi bi-exclamation-triangle me-2"></i>
                Tindakan ini bersifat permanen. Produk tidak bisa dikembalikan setelah dihapus.
            </div>

            <p class="text-dark">Apakah kamu yakin ingin menghapus produk <strong>{{ $produkTerpilih->nama }}</strong>?</p>

            <div class="d-flex gap-2 mt-4">
                <button class="btn btn-danger btn-lg rounded-3 px-4" wire:click="hapus">
                    <i class="bi bi-trash me-1"></i> Hapus
                </button>

                <button class="btn btn-secondary btn-lg rounded-3 px-4" wire:click="batal">
                    <i class="bi bi-x-circle me-1"></i> Batal
                </button>
            </div>

        </div>
    </div>

    @endif

</div>


<style>
    .hover-scale:hover {
        transform: scale(1.02);
        transition: 0.2s ease-in-out;
    }
</style>

</div>