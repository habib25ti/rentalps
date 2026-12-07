<?php

namespace App\Http\Controllers;

use App\Support\Branding;

class PengaturanController extends Controller
{
    public function index()
    {
        return view('pengaturan.index', [
            'logoUrl' => Branding::logoUrl(),
        ]);
    }
}
