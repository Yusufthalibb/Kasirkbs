<?php

namespace App\Livewire;
use App\Models\Transaksi;
use App\Models\Produk;
use Livewire\Component;

class Beranda extends Component
{
   public function render()
{
    $today = now()->toDateString();

    return view('livewire.beranda', [
        
        'total_user' => \App\Models\User::count(),
        'total_produk' => \App\Models\Produk::count(),
        'total_transaksi' => \App\Models\Transaksi::count(),
        // Jika ingin stok menipis:
        // 'stok_kritis' => \App\Models\Produk::where('stok', '<', 5)->count()

        // Total transaksi hari ini
        'totalTransaksiHariIni' => \App\Models\Transaksi::whereDate('created_at', $today)->count(),

        // Pendapatan hari ini — pakai 'total'
        'pendapatanHariIni' => \App\Models\Transaksi::whereDate('created_at', $today)->sum('total'),

        // Produk terjual hari ini — kamu belum punya kolom jumlah item, jadi tampilkan jumlah transaksi saja
        'jumlahProdukTerjual' => \App\Models\Transaksi::whereDate('created_at', $today)->count(),

        // Riwayat 5 transaksi terbaru
        'transaksiTerbaru' => \App\Models\Transaksi::latest()->limit(5)->get(),
    ]);
}


}
