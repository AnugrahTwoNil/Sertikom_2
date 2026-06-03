<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pengaduan;
use App\Models\Response;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class UserDashboardController extends Controller
{
    public function index(Request $request): View
    {
        $pengaduans =Pengaduan::where('user_id', auth()->id())
                        ->latest()
                        ->get();
        $totalPengaduan = Pengaduan::where('user_id', auth()->id())->count();
        $pengaduanDiproses = Pengaduan::where('user_id', auth()->id())->where('status', 'diproses')->count();
        $pengaduanDitolak = Pengaduan::where('user_id', auth()->id())->where('status', 'ditolak')->count();
        $pengaduanPending = Pengaduan::where('user_id', auth()->id())->where('status', 'pending')->count();
        $pengaduanSelesai = Pengaduan::where('user_id', auth()->id())->where('status', 'selesai')->count();
        $pengaduanSent = Pengaduan::whereDate('created_at', now()->toDateString())->where('user_id', auth()->id())->count();

        return view('user.userDashboard', compact('pengaduans', 'totalPengaduan', 'pengaduanDiproses', 'pengaduanDitolak', 'pengaduanPending', 'pengaduanSelesai', 'pengaduanSent'));
    }
}
