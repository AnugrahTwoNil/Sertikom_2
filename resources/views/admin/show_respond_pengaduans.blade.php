@extends('layouts.app')
@section('content')
    <div class="space-y-6">
        <x-common.component-card title="Detail Pengaduan">
            
            <div>
                <h1 class="text-black font-bold text-[30px] ms-1 mb-4">{{ $pengaduans->judul_pengaduan }}</h1>
                <p class="text-black">Foto Bukti:</p>
                @if ($pengaduans->foto)
                    <img src="{{ asset('storage/' . $pengaduans->foto) }}" alt="foto" class="w-60 h-60 rounded-lg mt-4 mb-4">
                @else
                    <span class="text-gray-400">No foto</span>
                @endif
                <p class="text-black bg-[#DBEAFE] border border-[#93C5FD] p-[20px] rounded-lg mt-4">{{ $pengaduans->isi_pengaduan }}</p>
                <p class="text-gray-600 mt-2 ms-1">Dilaporkan oleh: {{ $pengaduans->user->name }}</p>
                <p class="text-gray-600 mt-2 ms-1">{{ $pengaduans->lokasi }}</p>
                <p class="text-gray-600 mt-2 ms-1">{{ $pengaduans->created_at->format('d M Y') }}</p>
            </div>

            @if ($pengaduans->responses->count() > 0)
                <div class="mb-6">
                    <h4 class="text-white font-semibold mb-3">Balasan:</h4>
                    @foreach ($pengaduans->responses as $index => $respon)
                        <div class="bg-[#DBEAFE] border border-[#93C5FD] rounded-lg p-4 mb-3">
                            <p class="text-black text-xs mb-2">Balasan {{ $index + 1 }} — {{ $respon->created_at->format('d M Y') }}</p>
                            <p class="text-black">{{ $respon->response }}</p>
                                    <form id="delete-form-{{ $respon->id }}" action="{{ route('respon.destroy', ['pengaduan_id' => $pengaduans->id, 'response_id' => $respon->id]) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" class="text-red-400" onclick="confirmDelete({{ $respon->id }})"> Delete </button>
                                    </form>                        
                                </div>
                    @endforeach
                </div>
            @endif

        @if (in_array($pengaduans->status, ['selesai', 'ditolak']))
            <div class="mt-4 p-4 bg-[#FFE2E2] border border-[#fecaca] text-[#9F0712] rounded-lg flex items-center justify-between">
                <span>Pengaduan ini telah {{ $pengaduans->status }} dan tidak bisa dibalas.</span>
                <button type="button" onclick="confirmReset({{ $pengaduans->id }})"
                    class="rounded-lg bg-white border border-[#fecaca] hover:bg-[#fecaca] px-3 py-1.5 text-sm text-[#AB0712] ml-4 whitespace-nowrap">
                    Buka Kembali
                </button>
            </div>

            <form id="reset-form-{{ $pengaduans->id }}" action="{{ route('admin_pengaduan.update', $pengaduans->id) }}" method="POST" class="hidden">
                @csrf
                @method('PUT')
                <input type="hidden" name="status" value="diproses"/>
            </form>
            @else
                <form action="{{ route('respon.store', $pengaduans->id) }}" method="POST">
                    @csrf

                        @if($errors->any())
                            <div class="mb-4 rounded-lg bg-red-500/10 border border-red-500 p-4">
                                <ul class="list-disc list-inside text-red-500 text-sm">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                    <label class="mb-1.5 block text-lg ms-1 font-medium text-black">Balasan</label>
                    <textarea placeholder="isi balasan" name="response" rows="10"
                        class="w-full rounded-lg border border-gray-700 bg-transparent px-4 py-2.5 text-sm dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30"></textarea>
                    
                    <div class="flex gap-3 mt-2">
                        <button type="submit" class="rounded-lg bg-[#DBEAFE] border border-[#93C5FD] hover:bg-[#bfdbfe] px-4 py-2 text-sm text-[#193CB8]">
                            Balas
                        </button>
                        <button type="button" onclick="confirmSelesai({{ $pengaduans->id }})"
                            class="rounded-lg bg-[#DBFCE7] border border-[#a7f3d0] hover:bg-[#a7f3d0] px-4 py-2 text-sm text-[#016630]">
                            Selesai
                        </button>
                        <button type="button" onclick="confirmDitolak({{ $pengaduans->id }})"
                            class="rounded-lg bg-[#FFE2E2] border border-[#fecaca] hover:bg-[#fecaca] px-4 py-2 text-sm text-[#AB0712]">
                            Ditolak
                        </button>
                    </div>
                </form>

                <form id="selesai-form-{{ $pengaduans->id }}" action="{{ route('admin_pengaduan.update', $pengaduans->id) }}" method="POST" class="hidden">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="status" value="selesai"/>
                </form>

                <form id="ditolak-form-{{ $pengaduans->id }}" action="{{ route('admin_pengaduan.update', $pengaduans->id) }}" method="POST" class="hidden">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="status" value="ditolak"/>
                </form>
            @endif

        </x-common.component-card>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
    function confirmSelesai(id) {
        Swal.fire({
            title: 'Tandai Selesai?',
            text: "Pengaduan akan ditutup!",
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#22c55e',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Ya, Selesai!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('selesai-form-' + id).submit();
            }
        });
    }

    function confirmDitolak(id) {
        Swal.fire({
            title: 'Tolak Pengaduan?',
            text: "Pengaduan akan ditolak!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ef4444',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Ya, Tolak!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('ditolak-form-' + id).submit();
            }
        });
    }
function confirmDelete(id) {
Swal.fire({
title: 'Yakin ingin menghapus?',
text: "Data yang dihapus tidak bisa dikembalikan!",
icon: 'warning',
showCancelButton: true,
confirmButtonColor: '#d33',
cancelButtonColor: '#3085d6',
confirmButtonText: 'Ya, hapus!',
cancelButtonText: 'Batal'
}).then((result) => {
if (result.isConfirmed) {
// Submit form dengan id sesuai data
document.getElementById('delete-form-' +

id).submit();
}
});
}

function confirmReset(id) {
    Swal.fire({
        title: 'Buka Kembali?',
        text: "Status akan dikembalikan ke proses!",
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#6b7280',
        confirmButtonText: 'Ya, Buka!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById('reset-form-' + id).submit();
        }
    });
}

    </script>
@endsection