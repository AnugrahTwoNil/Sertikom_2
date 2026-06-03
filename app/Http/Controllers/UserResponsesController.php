<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pengaduan;
use App\Models\Response;
use Illuminate\View\View;


class UserResponsesController extends Controller
{
public function index(): View
{
    $pengaduans = Pengaduan::where('user_id', auth()->id())
        ->where(function($query) {
            $query->where('status', 'selesai')
                ->orWhere('status', 'diproses')->orWhere('status', 'ditolak');
        })
        ->with('responses')
        ->latest()
        ->get();

    return view('user.responses', compact('pengaduans'));
}
}
