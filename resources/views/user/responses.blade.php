<style>
    /* scrollbar width */
    .custom-scroll::-webkit-scrollbar {
        width: 6px;
    }

    /* scrollbar track (background) */
    .custom-scroll::-webkit-scrollbar-track {
        background: #1f2937; /* gray-800 */
        border-radius: 10px;
    }

    /* scrollbar thumb (the draggable part) */
    .custom-scroll::-webkit-scrollbar-thumb {
        background: #4b5563; /* gray-600 */
        border-radius: 10px;
    }

    /* scrollbar thumb on hover */
    .custom-scroll::-webkit-scrollbar-thumb:hover {
        background: #6b7280; /* gray-500 */
    }
</style>
@extends('layouts.app')

@section('title', '')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
@foreach ($pengaduans as $pengaduan)

                        @php
                            $colors = match ($pengaduan->status) {
                                'selesai' => 'bg-[#DBFCE7] text-[#017A88] border-[#A7F3D0]',
                                'ditolak' => 'bg-[#FECACA] text-[#C92912] border-[#FECACA]',
                                'diproses' => 'bg-[#DBEAFE] text-[#293CB8] border-[#93C5FD]',
                                default => 'bg-gray-100 text-gray-800',
                            };
                        @endphp

    <div data-modal-target="modal-{{ $pengaduan->id }}" 
        data-modal-toggle="modal-{{ $pengaduan->id }}"
        class="cursor-pointer rounded-lg border border-gray-200 bg-white p-4">
        <h3 class="font-semibold text-black truncate">
            {{ $pengaduan->judul_pengaduan }}
        </h3>
        <p class="text-gray-500 text-sm mt-4">Balasan:</p>
        <p class="text-sm truncate {{ $colors }} px-4 py-2 text-sm  p-2 rounded-lg">
            {{ $pengaduan->responses->first()->response ?? 'Belum ada balasan' }}
        </p>
        <p class="text-gray-400 text-xs mt-2">{{ $pengaduan->lokasi }}</p>
        <p class="text-gray-400 text-xs">{{ $pengaduan->created_at->format('d M Y') }}</p>
    </div>

    <div id="modal-{{ $pengaduan->id }}" tabindex="-1" aria-hidden="true" 
        class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">
        <div class="relative p-4 w-full max-w-xl max-h-full">
            <div class="relative p-4 bg-white rounded-lg shadow dark:bg-gray-800 sm:p-5">
                
                <div class="flex justify-between items-center pb-4 mb-4 dark:border-gray-600">
                    <h3 class="text-lg font-semibold text-black">
                        {{ $pengaduan->judul_pengaduan }}
                    </h3>
                    <button data-modal-toggle="modal-{{ $pengaduan->id }}" 
                            class="text-gray-400 hov    er:bg-gray-600 rounded-lg p-1.5">
                        ✕
                    </button>
                </div>

            @if ($pengaduan->responses->count() > 0)
                <div class="mb-6 overflow-y-auto max-h-96 custom-scroll">
                        @foreach ($pengaduan->responses as $index => $respon)

                        <div class="{{ $colors }} px-4 py-2 text-sm border rounded-lg p-4 mb-3">
                            <p class="text-gray-500 text-xs mb-2">Balasan {{ $index + 1 }} — {{ $respon->created_at->format('d M Y') }}</p>
                            <p class="p-2 rounded-lg break-words whitespace-normal">{{ $respon->response ?? 'Belum ada balasan' }}</p>
                        </div>
                    @endforeach
                </div>
            @endif
                <div class="mt-4">
                    <p class="text-gray-400 text-sm">Status: {{ ucfirst($pengaduan->status) }}</p>
                    <p class="text-gray-400 text-xs">Lokasi: {{ $pengaduan->lokasi }}</p>
                    <p class="text-gray-400 text-xs mb-2">{{ $pengaduan->created_at->format('d M Y') }}</p>
                </div>
            </div>
        </div>
    </div>

@endforeach
</div>

@endsection
