<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pengaduan;
use Illuminate\Support\Facades\Auth;

class PengaduanController extends Controller
{

    public function create()
    {
        return view('masyarakat.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'isi_laporan' => 'required'
        ]);

        Pengaduan::create([
            'tgl_pengaduan' => now(),
            'user_id'       => Auth::id(),
            'isi_laporan'   => $request->isi_laporan,
            'status'        => 'pending'
        ]);

        return redirect()->route('masyarakat.dashboard')
            ->with('success', 'Pengaduan berhasil dikirim');
    }
}
