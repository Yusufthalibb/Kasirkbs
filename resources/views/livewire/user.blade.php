<div class="container py-4">

    {{-- HALAMAN HEADER --}}
    <div class="mb-4">
        <h3 class="fw-bold text-dark">
            <i class="bi bi-people-fill text-danger me-2"></i> Manajemen User
        </h3>
        <p class="text-muted mb-0">
            Kelola akun pengguna, role, dan akses sistem POS dengan mudah dan aman.
        </p>
    </div>

    {{-- STATISTIK MINI --}}
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card shadow-sm border-0 rounded-4 p-3 animate__animated animate__fadeIn">
                <div class="d-flex align-items-center">
                    <div class="bg-danger bg-opacity-10 p-3 rounded-3 me-3">
                        <i class="bi bi-people text-danger fs-4"></i>
                    </div>
                    <div>
                        <h6 class="text-muted mb-0">Total User</h6>
                        <h4 class="fw-bold">{{ $totalUser }}</h4>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm border-0 rounded-4 p-3 animate__animated animate__fadeIn">
                <div class="d-flex align-items-center">
                    <div class="bg-danger bg-opacity-10 p-3 rounded-3 me-3">
                        <i class="bi bi-person-check text-danger fs-4"></i>
                    </div>
                    <div>
                        <h6 class="text-muted mb-0">Admin</h6>
                        <h4 class="fw-bold">{{ $jumlahAdmin }}</h4>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm border-0 rounded-4 p-3 animate__animated animate__fadeIn">
                <div class="d-flex align-items-center">
                    <div class="bg-danger bg-opacity-10 p-3 rounded-3 me-3">
                        <i class="bi bi-person-badge text-danger fs-4"></i>
                    </div>
                    <div>
                        <h6 class="text-muted mb-0">Kasir</h6>
                        <h4 class="fw-bold">{{ $jumlahKasir }}</h4>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- MENU BUTTONS --}}
    <div class="d-flex gap-2 mb-4 flex-wrap">
        <button wire:click="pilihMenu('lihat')"
            class="btn {{ $pilihanMenu=='lihat' ? 'btn-danger' : 'btn-outline-danger' }} rounded-3 fw-semibold px-4">
            <i class="bi bi-table me-1"></i> Semua User
        </button>

        <button wire:click="pilihMenu('tambah')"
            class="btn {{ $pilihanMenu=='tambah' ? 'btn-danger' : 'btn-outline-danger' }} rounded-3 fw-semibold px-4">
            <i class="bi bi-person-plus me-1"></i> Tambah User
        </button>
    </div>

    {{-- ===================== MODE LIHAT ===================== --}}
    @if ($pilihanMenu == 'lihat')
        <div class="card shadow-sm border-0 rounded-4">
            <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center flex-wrap">
                <h5 class="fw-bold mb-2 mb-md-0">
                    <i class="bi bi-list-check text-info me-2"></i> Daftar User
                </h5>

                <input type="text" class="form-control form-control-sm w-100 w-md-25 rounded-pill"
                       placeholder="Cari user..." wire:model.live="search">
            </div>

            <div class="card-body p-0">
                <table class="table table-hover table-striped align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($semuaUser as $u)
                            <tr class="animate__animated animate__fadeIn">
                                <td>{{ $loop->iteration }}</td>
                                <td class="fw-semibold">{{ $u->name }}</td>
                                <td>{{ $u->email }}</td>
                                <td>
                                    <span class="badge bg-danger rounded-pill px-3 py-2 text-uppercase">
                                        {{ $u->peran }}
                                    </span>
                                </td>
                                <td class="text-center">
                                    <button class="btn btn-sm btn-danger rounded-pill px-3 me-1"
                                            wire:click="pilihEdit({{ $u->id }})">
                                        <i class="bi bi-pencil"></i> Edit
                                    </button>

                                    <button class="btn btn-sm btn-secondary rounded-pill px-3"
                                            wire:click="pilihHapus({{ $u->id }})">
                                        <i class="bi bi-trash"></i> Hapus
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-3">
                                    <i class="bi bi-inboxes"></i> Tidak ada data user
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    {{-- ===================== MODE TAMBAH ===================== --}}
    @if ($pilihanMenu == 'tambah')
        <div class="card shadow-sm border-0 rounded-4 animate__animated animate__fadeIn">
            <div class="card-header bg-white border-0 py-3">
                <h5 class="fw-bold mb-0">
                    <i class="bi bi-person-plus text-danger me-2"></i> Tambah User Baru
                </h5>
                <small class="text-muted">Isi data berikut untuk menambahkan user baru ke sistem.</small>
            </div>

            <div class="card-body">
                <form wire:submit.prevent="simpan">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Nama</label>
                            <input type="text" class="form-control form-control-lg rounded-3" wire:model="nama">
                            @error('nama') <small class="text-secondary fw-semibold">{{ $message }}</small> @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Email</label>
                            <input type="email" class="form-control form-control-lg rounded-3" wire:model="email">
                            @error('email') <small class="text-secondary fw-semibold">{{ $message }}</small> @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Password</label>
                        <input type="password" class="form-control form-control-lg rounded-3" wire:model="password">
                        @error('password') <small class="text-secondary fw-semibold">{{ $message }}</small> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Role</label>
                        <select class="form-control form-control-lg rounded-3" wire:model="peran">
                            <option value="">-- Pilih Role --</option>
                            <option value="admin">ADMIN</option>
                            <option value="KBS Mart">KASIR</option>
                        </select>
                        @error('peran') <small class="text-secondary fw-semibold">{{ $message }}</small> @enderror
                    </div>

                    <div class="d-flex gap-2 mt-3 flex-wrap">
                        <button class="btn btn-danger btn-lg rounded-3 px-4">
                            <i class="bi bi-save me-1"></i> Simpan
                        </button>
                        <button type="button" class="btn btn-secondary btn-lg rounded-3 px-4" wire:click="batal">
                            <i class="bi bi-x-circle me-1"></i> Batal
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    {{-- ===================== MODE EDIT ===================== --}}
    @if ($pilihanMenu == 'edit')
        <div class="card shadow-sm border-danger rounded-4 animate__animated animate__zoomIn">
            <div class="card-header bg-white border-0 py-3">
                <h5 class="fw-bold mb-0">
                    <i class="bi bi-pencil text-danger me-2"></i> Edit User
                </h5>
                <small class="text-muted">Perbarui data user sesuai kebutuhan.</small>
            </div>

            <div class="card-body">
                <form wire:submit.prevent="simpanEdit">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama</label>
                        <input type="text" class="form-control form-control-lg rounded-3" wire:model="nama">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Email</label>
                        <input type="email" class="form-control form-control-lg rounded-3" wire:model="email">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Password (Opsional)</label>
                        <input type="password" class="form-control form-control-lg rounded-3" wire:model="password">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Role</label>
                        <select class="form-control form-control-lg rounded-3" wire:model="peran">
                            <option value="admin">ADMIN</option>
                            <option value="KBS Mart">KASIR</option>
                        </select>
                    </div>

                    <div class="d-flex gap-2 mt-4 flex-wrap">
                        <button class="btn btn-danger btn-lg rounded-3 px-4">
                            <i class="bi bi-save me-1"></i> Update
                        </button>
                        <button type="button" class="btn btn-secondary btn-lg rounded-3 px-4" wire:click="batal">
                            <i class="bi bi-x-circle me-1"></i> Batal
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    {{-- ===================== MODE HAPUS ===================== --}}
    @if ($pilihanMenu == 'hapus')
        <div class="card shadow-sm border-secondary rounded-4 animate__animated animate__fadeIn">
            <div class="card-header bg-white border-0 py-3">
                <h5 class="fw-bold mb-0 text-secondary">
                    <i class="bi bi-trash me-2"></i> Hapus User?
                </h5>
                <small class="text-muted">Tindakan ini tidak dapat dibatalkan.</small>
            </div>

            <div class="card-body">
                <p class="text-dark">Yakin ingin menghapus user <strong>{{ $penggunaTerpilih->name }}</strong>?</p>

                <div class="d-flex gap-2 mt-4 flex-wrap">
                    <button class="btn btn-secondary btn-lg rounded-3 px-4" wire:click="hapus">
                        <i class="bi bi-trash me-1"></i> Hapus
                    </button>
                    <button type="button" class="btn btn-secondary btn-lg rounded-3 px-4" wire:click="batal">
                        <i class="bi bi-x-circle me-1"></i> Batal
                    </button>
                </div>
            </div>
        </div>
    @endif

</div>
