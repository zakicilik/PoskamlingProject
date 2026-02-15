<?php

namespace App\Http\Controllers;

use App\Models\Pengaduan;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $role = Auth::user()->role;

        return match ($role) {
            'admin' => redirect()->route('admin.dashboard'),
            'petugas' => redirect()->route('petugas.dashboard'),
            default => redirect()->route('masyarakat.dashboard'),
        };
    }

    // ================= ADMIN =================
    public function admin()
    {
        $pengaduans = Pengaduan::all();
        return view('admin.dashboard', compact('pengaduans'));
    }

    // ================= PETUGAS =================
    public function petugas()
    {
        $pengaduans = Pengaduan::all();
        return view('petugas.dashboard', compact('pengaduans'));
    }

    // ================= MASYARAKAT =================
    public function masyarakat()
    {
        $pengaduans = Pengaduan::all();
        return view('masyarakat.dashboard', compact('pengaduans'));
    }

    // ================= UPDATE STATUS =================
    public function updateStatus($id)
    {
        $pengaduan = Pengaduan::findOrFail($id);

        if ($pengaduan->status == 'proses') {
            $pengaduan->update([
                'status' => 'selesai'
            ]);
        }

        return back();
    }

    // ================= VERIFIKASI =================
    public function verifikasi($id)
    {
        $pengaduan = Pengaduan::findOrFail($id);

        $pengaduan->update([
            'status' => 'terverifikasi'
        ]);

        return back();
    }
}
