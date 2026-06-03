<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pengaduan;
use App\Models\Response;

class ResponsesController extends Controller
{
    public function store(Request $request, $pengaduan_id)
    {
        $request->validate([
            'response' => 'required|string',
        ]);

        Response::create([
            'pengaduan_id' => $pengaduan_id,
            'admin_id' => auth()->id(),
            'response' => $request->response,
        ]);

        $pengaduan = Pengaduan::findOrFail($pengaduan_id);
        if ($pengaduan->status === 'pending') {
            $pengaduan->update(['status' => 'diproses']);
        }
    
        return redirect()->route('admin_pengaduan.show', $pengaduan_id)->with('success', 'Response berhasil ditambahkan.');
    }

}