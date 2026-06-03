<?php

namespace App\Http\Controllers;

use App\Models\Pengaduan;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class UserPengaduanController extends Controller
{
    public function index(Request $request): View
    {
        $pengaduans =Pengaduan::where('user_id', auth()->id())->
                    when($request->search, function($query) use ($request) {
                        $query->where('judul_pengaduan', 'like', '%' . $request->search . '%');
                    })->latest()
                    ->get();
        return view('user.pengaduan', compact('pengaduans'));
    }

    public function create(): View
    {
        return view('user.create_pengaduan');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'judul_pengaduan' => 'required|string|max:255',
            'isi_pengaduan' => 'required|string',
            'lokasi' => 'required|string|max:255',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        Pengaduan::create([
            'user_id' => auth()->id(),
            'judul_pengaduan' => $request->judul_pengaduan,
            'isi_pengaduan' => $request->isi_pengaduan,
            'lokasi' => $request->lokasi,
            'foto' => $request->file('foto') ? $request->file('foto')->store('pengaduan', 'public') : null,
            'status' => 'pending',
        ]);

        return redirect()->route('user_pengaduan.index');
    }
}