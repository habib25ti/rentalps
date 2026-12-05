<?php

namespace App\Http\Controllers;

use App\Support\Branding;
use Illuminate\Http\Request;

class PengaturanController extends Controller
{
    public function index()
    {
        return view('pengaturan.index', [
            'logoUrl' => Branding::logoUrl(),
        ]);
    }

    public function simpanLogo(Request $request)
    {
        $request->validate([
            'logo' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [
            'logo.required' => 'Pilih file logo terlebih dahulu.',
            'logo.image' => 'Logo harus berupa gambar.',
            'logo.mimes' => 'Format logo harus JPG, PNG, atau WebP.',
            'logo.max' => 'Ukuran logo maksimal 2 MB.',
        ]);

        Branding::storeLogo($request->file('logo'));

        return back()->with('success', 'Logo brand berhasil diperbarui.');
    }

    public function hapusLogo()
    {
        Branding::deleteLogo();

        return back()->with('success', 'Logo brand berhasil dihapus.');
    }
}
