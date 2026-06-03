
@extends('layouts.app')

@section('title', '')

@section('content')
    <x-common.page-breadcrumb pageTitle="Dashboard Admin" />
    
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
        <div class="bg-yellow-100 text-yellow-800 border border-2 border-yellow-300 p-4 rounded-lg flex items-center gap-4">
            <div>
                <p><i class="fa-regular fa-clock text-[40px] p-2"></i></p>
            </div>
            <div>
                <h1 class="text-lg font-bold">Pengaduan Pending</h1>
                <p class="text-2xl">{{ $pengaduanPending }}</p>
                <p class="text-sm">Menunggu Direspon</p>
            </div>
        </div>
        <div class="bg-blue-100 text-blue-800 border border-2 border-blue-300 p-4 rounded-lg flex items-center gap-4">
            <div>
                <p><i class="fa-regular fa-hourglass text-[40px] p-2"></i></p>
            </div>
            <div>
                <h1 class="text-lg font-bold">Pengaduan Diproses</h1>
                <p class="text-2xl text-blue-800">{{ $pengaduanDiproses }}</p>
                <p class="text-sm text-blue-800">Sedang Diproses</p>
            </div>
        </div>
        <div class="bg-green-100 text-green-800 border border-2 border-green-300 p-4 rounded-lg flex items-center gap-4">
            <div>
                <p><i class="fa-regular fa-check-circle text-[40px] p-2"></i></p>
            </div>
            <div>
                <h1 class="text-lg font-bold">Pengaduan Selesai</h1>
                <p class="text-2xl text-green-800">{{ $pengaduanSelesai }}</p>
                <p class="text-sm text-green-800">Pengaduan yang selesai</p>
            </div>
        </div>
        <div class="bg-red-100 text-red-800 border border-2 border-red-300 p-4 rounded-lg flex items-center gap-4">
            <div>
                <p><i class="fa-regular fa-times-circle text-[40px] p-2"></i></p>
            </div>
            <div>
                <h1 class="text-lg font-bold">Pengaduan Ditolak</h1>
                <p class="text-2xl text-red-800">{{ $pengaduanDitolak }}</p>
                <p class="text-sm text-red-800">Pengaduan yang ditolak</p>
            </div>
        </div>
    </div>

    <div class="space-y-6">
        <x-common.component-card title="Admin Table">
            <div class="rounded-2xl border border-gray-200 bg-white pt-4 dark:border-gray-800 dark:bg-white/[0.03]">
        <!-- Header -->
        <div class="flex flex-col gap-2 px-5 mb-4 sm:flex-row sm:items-center sm:justify-between sm:px-6">
            <div class="items-center">
            <div class="mb-[20px]">
                <h3 class="text-lg font-semibold text-black-800 dark:text-white/90">Pengaduan Anda</h3>
            </div>
            </div>
        </div>

        <!-- Table -->
        <div class="overflow-hidden">
            <div class="max-w-full px-5 overflow-x-auto">
                <table class="min-w-full">
                    <thead>
                        <tr class="border-gray-200 border-y dark:border-gray-700">
                            <th scope="col" class="px-4 py-3 font-normal text-black-500 text-center text-theme-sm dark:text-black-400">No</th>
                            <th scope="col" class="px-4 py-3 font-normal text-black-500 text-center text-theme-sm dark:text-black-400">Judul</th>
                            <th scope="col" class="px-4 py-3 font-normal text-black-500 text-center text-theme-sm dark:text-black-400 hidden lg:table-cell">Foto</th>
                            <th scope="col" class="px-4 py-3 font-normal text-black-500 text-center text-theme-sm dark:text-black-400 hidden md:table-cell">Pelapor</th>
                            <th scope="col" class="px-4 py-3 font-normal text-black-500 text-center text-theme-sm dark:text-black-400 hidden md:table-cell">Lokasi</th>
                            <th scope="col" class="px-4 py-3 font-normal text-black-500 text-center text-theme-sm dark:text-black-400 hidden md:table-cell">Tanggal</th>
                            <th scope="col" class="px-4 py-3 font-normal text-black-500 text-center text-theme-sm dark:text-black-400">Status</th>
                            <th scope="col" class="relative px-4 py-3 capitalize">
                                <span class="sr-only">Actions</span>
                            </th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                        @foreach ($pengaduans as $pengaduan)
                        
                            <tr>
                                <td class="px-4 py-4 text-center text-black-400 text-sm">
                                    {{ $loop->iteration }}
                                </td>
                                <td class="px-4 py-4 text-center text-black-400 text-sm max-w-[100px]">
                                    <p class="font-medium truncate">{{ $pengaduan->judul_pengaduan }}</p>
                                    <p class="text-xs text-gray-500 truncate hidden md:block">{{ $pengaduan->isi_pengaduan }}</p>
                                </td>
                                <td class="px-4 py-4 text-center text-black-400 text-sm hidden md:table-cell">
                                    @if ($pengaduan->foto)
                                        <img src="{{ asset('storage/' . $pengaduan->foto) }}" 
                                            alt="foto" 
                                            class="w-16 h-16 object-cover rounded-lg mx-auto"/>
                                    @else
                                        <span class="text-black-400">No foto</span>
                                    @endif
                                </td>
                                <td class="px-4 py-4 text-center text-black-400 text-sm hidden md:table-cell">
                                    {{ $pengaduan->user->name }}
                                    <br>
                                    {{ $pengaduan->user->email }}
                                </td>
                                <td class="px-4 py-4 text-center text-black-400 text-sm hidden md:table-cell">
                                    {{ $pengaduan->lokasi }}
                                </td>
                                <td class="px-4 py-4 text-center text-black-400 text-sm hidden md:table-cell">
                                    {{ $pengaduan->created_at->format('d M Y') }}
                                </td>
                                <td class="px-4 py-4 text-center text-sm">
                                    <span class="w-24 px-2 py-1 inline-block text-center rounded-full text-xs font-semibold
                                        {{ $pengaduan->status === 'pending' ? 'bg-yellow-100 text-yellow-800' : '' }}
                                        {{ $pengaduan->status === 'diproses' ? 'bg-blue-100 text-blue-800' : '' }}
                                        {{ $pengaduan->status === 'selesai' ? 'bg-green-100 text-green-800' : '' }}
                                        {{ $pengaduan->status === 'ditolak' ? 'bg-red-100 text-red-800' : '' }}
                                    ">
                                        {{ $pengaduan->status }}
                                    </span>
                                </td>
                            </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </x-common.component-card>
    </div> 
    
@endsection
