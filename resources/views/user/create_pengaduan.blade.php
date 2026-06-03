@extends('layouts.app')

@section('title', '')

@section('content')
    <x-common.page-breadcrumb pageTitle="" />
        <div class="space-y-6">
<x-common.component-card title="Tambah Pengaduan">
    <form action="{{ route('user_pengaduan.store') }}" method="POST" autocomplete="off" enctype="multipart/form-data" autocomplete="off">
        @csrf
        
@if ($errors->any())
    <div class="mb-4 rounded-lg bg-red-50 p-4 text-sm text-red-600">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
    <!-- Elements -->
    <div class="mb-[15px]">
        <label class="mb-1.5 block text-sm font-medium text-black-400">
            Judul Pengaduan
        </label>
        <input type="text" placeholder="judul pengaduan" name="judul_pengaduan" id="judul_pengaduan" autocomplete="new-password"
            class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-black-800 placeholder:text-black-400 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30" />
    </div>
    
    <div class="mb-[15px]">
        <label class="mb-1.5 block text-sm font-medium text-black-400">
            Isi Pengaduan
        </label>
        <textarea placeholder="isi pengaduan" name="isi_pengaduan" id="isi_pengaduan" autocomplete="new-password" rows="10"
            class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-black-800 placeholder:text-black-400 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30"></textarea>
    </div>

    <div class="mb-[15px]">
        <label class="mb-1.5 block text-sm font-medium text-black-400">
            Lokasi
        </label>
        <input type="text" placeholder="lokasi" name="lokasi" id="lokasi" autocomplete="new-password"
            class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-black-800 placeholder:text-black-400 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30" />
    </div>

    <div class="mb-[15px]">
        <label for="foto" class="mb-1.5 block text-sm font-medium text-black-400">Foto <span class="text-gray-400">(png, jpg, jpeg)</span></label>
        <input type="file" name="foto" id="foto" accept="image/*" class="block w-full text-sm text-black-500 file:mr-4 file:py-2 file:px-4 file:border-0 file:text-sm file:font-semibold file:bg-[#DBEAFE] file:text-[#1941C1] rounded-lg focus:ring-3 focus:outline-hidden border-gray-800 bg-transparrent focus:ring-[#BFDBFE] focus:border-[#93C5FD] dark:focus:border-brand-800" />
    </div>

    </div>
    <button type="submit" class="inline-flex items-center justify-center rounded-lg border border-[#93C5FD] bg-[#DBEAFE] px-4 py-2 text-sm font-medium text-[#1941C1] hover:bg-[#bfdbfe] focus:outline-none focus:ring-2 focus:ring-brand-500 focus:ring-offset-2 dark:focus:ring-offset-dark-900">Upload</button>
    </form>
    </div>

</x-common.component-card>


@endsection
