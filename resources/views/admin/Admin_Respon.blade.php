
@extends('layouts.app')
@section('content')
    <x-common.page-breadcrumb pageTitle="" />
    <div class="space-y-6">
        <x-common.component-card title="Admin Table">
            <div class="rounded-2xl border border-gray-200 bg-white pt-4 dark:border-gray-800 dark:bg-white/[0.03]">
        <!-- Header -->
        <div class="flex flex-col gap-2 px-5 mb-4 sm:flex-row sm:items-center sm:justify-between sm:px-6">
            <div class="items-center">
            <div class="mb-[20px]">
                <h3 class="text-lg font-semibold text-black-800 dark:text-white/90">Pengaduan Yang Belum Selesai</h3>
            </div>
            </div>

            <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
                <form method="GET" action="{{ route('admin_response.index') }}">
                    <div class="relative">
                        <button type="submit" class="absolute -translate-y-1/2 left-4 top-1/2">
                            <svg class="fill-gray-500 dark:fill-gray-500" width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd" clip-rule="evenodd" d="M3.04199 9.37381C3.04199 5.87712 5.87735 3.04218 9.37533 3.04218C12.8733 3.04218 15.7087 5.87712 15.7087 9.37381C15.7087 12.8705 12.8733 15.7055 9.37533 15.7055C5.87735 15.7055 3.04199 12.8705 3.04199 9.37381ZM9.37533 1.54218C5.04926 1.54218 1.54199 5.04835 1.54199 9.37381C1.54199 13.6993 5.04926 17.2055 9.37533 17.2055C11.2676 17.2055 13.0032 16.5346 14.3572 15.4178L17.1773 18.2381C17.4702 18.531 17.945 18.5311 18.2379 18.2382C18.5308 17.9453 18.5309 17.4704 18.238 17.1775L15.4182 14.3575C16.5367 13.0035 17.2087 11.2671 17.2087 9.37381C17.2087 5.04835 13.7014 1.54218 9.37533 1.54218Z" fill=""/>
                            </svg>
                        </button>
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search..." class="h-[42px] w-full rounded-lg border border-gray-300 bg-transparent py-2.5 pl-[42px] pr-4 text-sm text-black-800 shadow-theme-xs placeholder:text-black-500 focus:border-blue-300 focus:outline-none focus:ring-2 focus:ring-blue-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30 dark:focus:border-blue-800 xl:w-[300px]"/>
                    </div>
                </form>
            </div>
        </div>

        <!-- Table -->
        <div class="overflow-hidden">
            <div class="max-w-full px-5 overflow-x-auto">
                <table class="min-w-full">
                    <thead>
                        <tr class="border-gray-200 border-y dark:border-gray-700">
                            <th scope="col" class="px-4 py-3 font-normal text-black-500 text-center text-theme-sm dark:text-black-500">No</th>
                            <th scope="col" class="px-4 py-3 font-normal text-black-500 text-center text-theme-sm dark:text-black-500">Judul</th>
                            <th scope="col" class="px-4 py-3 font-normal text-black-500 text-center text-theme-sm dark:text-black-500 hidden lg:table-cell">Foto</th>
                            <th scope="col" class="px-4 py-3 font-normal text-black-500 text-center text-theme-sm dark:text-black-500 hidden md:table-cell">Pelapor</th>
                            <th scope="col" class="px-4 py-3 font-normal text-black-500 text-center text-theme-sm dark:text-black-500 hidden md:table-cell">Lokasi</th>
                            <th scope="col" class="px-4 py-3 font-normal text-black-500 text-center text-theme-sm dark:text-black-500 hidden md:table-cell">Tanggal</th>
                            <th scope="col" class="px-4 py-3 font-normal text-black-500 text-center text-theme-sm dark:text-black-500">Status</th>
                            <th scope="col" class="relative px-4 py-3 capitalize">
                                <span class="sr-only">Actions</span>
                            </th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                        @foreach ($pengaduans as $pengaduan)
                        
                            <tr>
                                <td class="px-4 py-4 text-center text-black-500 text-sm">
                                    {{ $loop->iteration }}
                                </td>
                                <td class="px-4 py-4 text-center text-black-500 text-sm max-w-[100px]">
                                    <a href="{{ route('admin_pengaduan.show', $pengaduan->id) }}" class="font-medium text-blue-600 hover:text-blue-800 dark:text-blue-500 dark:hover:text-blue-300 truncate">
                                        {{ $pengaduan->judul_pengaduan }}
                                    </a>
                                    <p class="text-xs text-gray-500 hidden lg:block truncate">{{ $pengaduan->isi_pengaduan }}</p>
                                </td>
                                <td class="px-4 py-4 text-center text-black-500 text-sm hidden lg:table-cell align-middle">
                                    @if ($pengaduan->foto)
                                        <img src="{{ asset('storage/' . $pengaduan->foto) }}" 
                                            alt="foto" 
                                            class="w-16 h-16 object-cover rounded-lg mx-auto"/>
                                    @else
                                        <span class="text-black-500">No foto</span>
                                    @endif
                                </td>
                                <td class="px-4 py-4 text-center text-black-500 text-sm hidden md:table-cell">
                                    {{ $pengaduan->user->name }}
                                    <br>
                                    {{ $pengaduan->user->email }}
                                </td>
                                <td class="px-4 py-4 text-center text-black-500 text-sm hidden md:table-cell">
                                    {{ $pengaduan->lokasi }}
                                </td>
                                <td class="px-4 py-4 text-center text-black-500 text-sm hidden md:table-cell">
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
