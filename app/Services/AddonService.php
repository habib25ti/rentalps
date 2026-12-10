<?php

namespace App\Services;

use App\Models\PesananMenu;
use App\Models\Transaksi;
use Illuminate\Support\Facades\DB;

/**
 * Pembersihan add-on historis. Pesanan menu baru tidak lagi dibuat dari alur
 * booking pelanggan; data lama tetap bisa dibatalkan kasir lewat halaman Pesanan.
 */
class AddonService
{
    /**
     * Batalkan add-on milik transaksi: stok dikembalikan (jika belum selesai) lalu pesanan dihapus.
     */
    public static function hapusUntuk(Transaksi $transaksi): void
    {
        DB::transaction(function () use ($transaksi) {
            $pesananList = PesananMenu::with('detail')->where('transaksi_id', $transaksi->id)->lockForUpdate()->get();
            foreach ($pesananList as $pesanan) {
                if ($pesanan->status !== 'selesai') {
                    foreach ($pesanan->detail as $d) {
                        DB::table('menu')->where('id', $d->menu_id)->increment('stok', $d->jumlah);
                    }
                }
                $pesanan->delete();
            }
            $transaksi->update(['total_addon' => 0]);
        });
    }
}
