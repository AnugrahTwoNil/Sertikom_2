<?php

namespace App\Http\Controllers;

use App\Models\Pengaduan;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PengaduanController extends Controller
{
    public function index(Request $request){
        $pengaduans =Pengaduan::with('user')->
                    when($request->search, function($query) use ($request) {
                        $query->where('judul_pengaduan', 'like', '%' . $request->search . '%');
                    })->latest()
                    ->get();
        return view('admin.TablePengaduan', compact('pengaduans'));
    }

        public function show($id): View
    {
        $pengaduans = Pengaduan::with('responses')->findOrFail($id);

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

        return redirect()->route('admin_pengaduan.show', $id)->with('success', 'Pengaduan berhasil Dibalas.');
    }

}
