<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Tanggapan;
use App\Models\Pengaduan;
use Illuminate\Support\Facades\Auth;

class TanggapanController extends Controller
{
    public function store(Request $request, Pengaduan $pengaduan)
    {
        $request->validate([
            'tanggapan' => 'required'
        ]);

        Tanggapan::create([
            'pengaduan_id' => $pengaduan->id,
            'user_id' => Auth::id(),
            'tgl_tanggapan' => now(),
            'tanggapan' => $request->tanggapan
        ]);

        // Ubah status jadi ditanggapi
        $pengaduan->update([
            'status' => 'proses'
        ]);

        return back()->with('success', 'Tanggapan berhasil ditambahkan');
    }
}
