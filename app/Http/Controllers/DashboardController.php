<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pengaduan;
use App\Models\Response;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $pengaduans =Pengaduan::with('user')->
                    when($request->search, function($query) use ($request) {
                        $query->where('judul_pengaduan', 'like', '%' . $request->search . '%');
                    })->latest()
                    ->get();
        $totalPengaduan = Pengaduan::count();
        $pengaduanDiproses = Pengaduan::where('status', 'diproses')->count();
        $pengaduanDitolak = Pengaduan::where('status', 'ditolak')->count();
        $pengaduanPending = Pengaduan::where('status', 'pending')->count();
        $pengaduanSelesai = Pengaduan::where('status', 'selesai')->count();
        $pengaduanAktif = Pengaduan::whereIn('status', ['pending', 'diproses'])->count();

        return view('admin.dashboard', compact('pengaduans', 'totalPengaduan', 'pengaduanDiproses', 'pengaduanDitolak', 'pengaduanPending', 'pengaduanSelesai', 'pengaduanAktif'));
    }


        public function show($id): View
    {
        $pengaduans = Pengaduan::findOrFail($id);
        
        if ($pengaduans->status === 'pending') {
            $pengaduans->update(['status' => 'diproses']);
        }

        return view('admin.show_respond_pengaduans', compact('pengaduans'));
    }

        public function update(Request $request, $id): RedirectResponse
    {
        $request->validate([
            'status' => 'required|in:pending,diproses,selesai,ditolak',
        ]);

        $pengaduans = Pengaduan::findOrFail($id);
        
        $pengaduans->update([
            'status' => $request->status,
        ]);

        return redirect()->route('admin_dashboard')->with('success', 'Pengaduan berhasil Dibalas.');
    }

}
