<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use App\Models\Mapel;

class DashboardController extends Controller
{
    public function index()
    {
        $jumlahGuru = Guru::count();
        $jumlahMapel = Mapel::count();

        return view('dashboard', compact(
            'jumlahGuru',
            'jumlahMapel'
        ));
    }
}
