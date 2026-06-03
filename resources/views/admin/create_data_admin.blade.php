@extends('layouts.app')

@section('content')
        <div class="space-y-6">
<x-common.component-card title="Add Admin">
    <form action="{{ route('admin_users.store') }}" method="POST" autocomplete="off">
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
            Nama Admin
        </label>
        <input type="text" placeholder="nama admin" name="name" id="name" autocomplete="new-password"
            class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-black-800 placeholder:text-black-400 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30" />
    </div>
    
    <div class="mb-[15px]">
        <label class="mb-1.5 block text-sm font-medium text-black-400">
            Email
        </label>
        <input type="email" placeholder="email" name="email" id="email" autocomplete="new-password"
            class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-black-800 placeholder:text-black-400 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30" />
    </div>

    <div class="mb-[15px]">
        <label class="mb-1.5 block text-sm font-medium text-black-400">
            Password
        </label>
        <input type="password" placeholder="password" name="password" id="password" autocomplete="new-password"
            class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-black-800 placeholder:text-black-400 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30" />
    </div>

    <div class="mb-[15px]">
        <label class="mb-1.5 block text-sm font-medium text-black-400">
            Password Confirmation
        </label>
        <input type="password" placeholder="password" name="password_confirmation" id="password_confirmation" autocomplete="new-password"
            class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-black-800 placeholder:text-black-400 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30" />
    </div>

    </div>
    <button type="submit" class="inline-flex bg-[#DBEAFE] border border-[#93C5FD] hover:bg-[#bfdbfe] px-4 py-2 text-sm text-[#193CB8] items-center justify-center rounded-lg px-4 py-2 text-sm font-medium focus:outline-none focus:ring-2 focus:ring-brand-500 focus:ring-offset-2 dark:focus:ring-offset-dark-900">Simpan</button>
    </form>
    </div>

</x-common.component-card>


@endsection
