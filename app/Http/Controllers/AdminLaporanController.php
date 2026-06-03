<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pengaduan;
use Illuminate\View\View;


class AdminLaporanController extends Controller
{
    public function index(Request $request){
        $pengaduans =Pengaduan::with('user')->whereIn('status', ['selesai', 'ditolak'])->
                    when($request->search, function($query) use ($request) {
                        $query->where('judul_pengaduan', 'like', '%' . $request->search . '%');
                    })->latest()
                    ->get();
        return view('admin.Admin_Laporan', compact('pengaduans'));
    }
}
