<?php

namespace App\Http\Controllers;

use App\Models\Playstation;
use App\Models\Transaksi;
use App\Models\User;

class BerandaController extends Controller
{
    public function index()
    {
        if (auth()->user()->role === 'kasir') {
            $data['playstation'] = Playstation::count();
            $data['user'] = User::count();
            $data['transaksi'] = Transaksi::where('status', 'selesai')->sum('Total_harga');

            return view('beranda', $data);
        }

        $query = Transaksi::where('user_id', auth()->id());

        $data['totalRental'] = (clone $query)->where('status', '!=', 'batal')->count();
        $data['bookingAktif'] = (clone $query)->whereIn('status', Transaksi::STATUS_AKTIF)->count();
        $data['rentalSelesai'] = (clone $query)->where('status', 'selesai')->count();
        $data['recentRentals'] = (clone $query)->with('playstation')->latest('id')->limit(5)->get();

        return view('beranda', $data);
    }
}
