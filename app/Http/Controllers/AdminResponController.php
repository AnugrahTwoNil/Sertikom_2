<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pengaduan;
use App\Models\Response;
use Illuminate\View\View;


class AdminResponController extends Controller
{
    public function index(Request $request){
        $pengaduans =Pengaduan::with('user')->whereIn('status', ['diproses', 'pending'])->
                    when($request->search, function($query) use ($request) {
                        $query->where('judul_pengaduan', 'like', '%' . $request->search . '%');
                    })->latest()
                    ->get();
        return view('admin.Admin_Respon', compact('pengaduans'));
    }

        public function destroy($pengaduan_id, $response_id)
    {
        $response = Response::where('id', $response_id)
                            ->where('pengaduan_id', $pengaduan_id)
                            ->firstOrFail();

        $response->delete();

        return redirect()->route('admin_pengaduan.show', $pengaduan_id)->with('success', 'Response berhasil dihapus.');
    }
}
