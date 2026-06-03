@extends('layouts.fullscreen-layout')

@section('title', 'Register')

@section('content')
    <div class="relative z-1 bg-white p-6 sm:p-0 light:bg-gray-900">
        <div class="flex h-screen w-full flex-col justify-center sm:p-0 lg:flex-row light:bg-gray-900">
            <!-- Form -->
            <div class="flex w-full flex-1 flex-col lg:w-1/2">
                <div class="mx-auto w-full max-w-md pt-5 sm:py-10">

                </div>
                <div class="mx-auto flex w-full max-w-md flex-1 flex-col justify-center">
                    <div class="mb-5 sm:mb-8">
                        <h1 class="text-title-sm sm:text-title-md mb-2 font-semibold text-gray-800 light:text-white/90">
                            Register
                        </h1>
                        <p class="text-sm text-gray-500 light:text-gray-400">
                            Masukan Nama, Email dan Password untuk membuat akun baru.
                        </p>
                    </div>
                    <div>
                        <form action="{{ route('register') }}" method="POST">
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
                        
                            <div class="space-y-5">
                                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                                    <!-- Full Name -->
                                    <div class="sm:col-span-2">
                                        <label class="mb-1.5 block text-sm font-medium text-gray-700 light:text-gray-400">
                                            Name<span class="text-error-500">*</span>
                                        </label>
                                        <input type="text" id="name" name="name" placeholder="Enter your Full Name"
                                            value="{{ old('name') }}" required autofocus autocomplete="name"
                                            class="light:bg-light-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 light:focus:border-brand-800 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:ring-3 focus:outline-hidden light:border-gray-700 light:bg-gray-900 light:text-white/90 light:placeholder:text-white/30" />
                                    </div>
                                </div>
                                <!-- Email -->
                                <div>
                                    <label class="mb-1.5 block text-sm font-medium text-gray-700 light:text-gray-400">
                                        Email<span class="text-error-500">*</span>
                                    </label>
                                    <input type="email" id="email" name="email" placeholder="Enter Your Email" value="{{ old('email') }}" required autocomplete="name"
                                        class="light:bg-light-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 light:focus:border-brand-800 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:ring-3 focus:outline-hidden light:border-gray-700 light:bg-gray-900 light:text-white/90 light:placeholder:text-white/30" />
                                </div>
                                <!-- Password -->
                                <div>
<div>
    <label class="mb-1.5 block text-sm font-medium text-gray-700 light:text-gray-400">
        Password<span class="text-error-500">*</span>
    </label>
    <input type="password" id="password" name="password" required autocomplete="new-password" placeholder="Enter your Password"
        class="light:bg-light-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 light:focus:border-brand-800 h-11 w-full rounded-lg border border-gray-300 bg-transparent py-2.5 pr-11 pl-4 text-sm text-gray-800 placeholder:text-gray-400 focus:ring-3 focus:outline-hidden light:border-gray-700 light:bg-gray-900 light:text-white/90 light:placeholder:text-white/30" />
</div>

<!-- Confirm Password -->
<div>
    <label class="mb-1.5 mt-[1rem] block text-sm font-medium text-gray-700 light:text-gray-400">
        Confirm Password<span class="text-error-500">*</span>
    </label>
    <input type="password" id="password_confirmation" name="password_confirmation" required autocomplete="new-password" placeholder="Confirm your Password"
        class="light:bg-light-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 light:focus:border-brand-800 h-11 w-full rounded-lg border border-gray-300 bg-transparent py-2.5 pr-11 pl-4 text-sm text-gray-800 placeholder:text-gray-400 focus:ring-3 focus:outline-hidden light:border-gray-700 light:bg-gray-900 light:text-white/90 light:placeholder:text-white/30" />
</div>
                                </div>
                                
                                <!-- Button -->
                                <div>
                                    <button
                                        class="bg-brand-500 shadow-theme-xs hover:bg-brand-600 flex w-full items-center justify-center rounded-lg px-4 py-3 text-sm font-medium text-white transition">
                                        Register
                                    </button>
                                </div>
                            </div>
                        </form>
                        <div class="mt-5">
                            <p class="text-center text-sm font-normal text-gray-700 sm:text-start light:text-gray-400">
                                Sudah Mempunyai Akun?
                                <a href="{{ route('login') }}" class="text-brand-500 hover:text-brand-600 light:text-brand-400">Login</a>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="bg-brand-950 relative hidden h-full w-full items-center lg:grid lg:w-1/2">
                <img src="../images/country/Istana-Bogor-Bogor-Palace.jpg" alt="Logo" class="object-fill h-full w-full">

                <div class="absolute inset-0 bg-black/60"></div>

                <div class="absolute inset-0 flex flex-col items-center justify-center text-center px-6">
                    <img src="../images/logo/logo_kota_bogor.png" alt="logo" class="h-25 w-35 object-contain mt-4">
                    <h1 class="text-2xl font-bold text-[#ffffff] sm:text-3xl md:text-4xl">
                        Sistem Pengaduan Masyarakat
                    </h1>
                    <p class="mt-4 text-sm text-gray-300 sm:text-base md:text-lg">
                        Laporkan masalah yang Anda hadapi, dan kami akan membantu menyelesaikannya.
                    </p>
                </div>
            </div>
            <!-- Toggler -->
        </div>
    </div>
@endsection
