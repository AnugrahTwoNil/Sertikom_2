@extends('layouts.app')

@section('content')

<div class="flex justify-center mt-8 px-6">
    <div class="w-full max-w-3xl">

        <h1 class="text-black text-2xl font-bold mb-2">Edit Profile</h1>
        <p class="text-gray-400 text-sm mb-6">Edit {{ $user->name }} profile information</p>

        <form action="{{ route('admin.update', $user->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PATCH')

                        @if($errors->any())
                            <div class="mb-4 rounded-lg bg-red-500/10 border border-red-500 p-4">
                                <ul class="list-disc list-inside text-red-500 text-sm">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

            <input type="hidden" name="profile_photo_cropped" id="profile_photo_cropped"/>
            <input type="file" name="profile_photo" id="profile_photo" accept="image/*" class="hidden"/>

            <div class="md:flex gap-8">

                <div class="flex-1">
                    <div class="mb-[15px]">
                        <label class="mb-1.5 block text-sm font-medium text-gray-400">Nama</label>
                        <input type="text" placeholder="nama admin" name="name" id="name" autocomplete="new-password" value="{{ old('name', $user->name) }}"
                            class="h-11 w-full rounded-lg border border-gray-700 bg-white px-4 py-2.5 text-sm text-black/90 placeholder:text-black/30 focus:ring-3 focus:outline-hidden" />
                    </div>

                    <div class="mb-[15px]">
                        <label class="mb-1.5 block text-sm font-medium text-gray-400">Email</label>
                        <input type="email" placeholder="email" name="email" id="email" autocomplete="new-password" value="{{ old('email', $user->email) }}"
                            class="h-11 w-full rounded-lg border border-gray-700 bg-white px-4 py-2.5 text-sm text-black/90 placeholder:text-black/30 focus:ring-3 focus:outline-hidden" />
                    </div>

                    <div class="mb-[15px]">
                        <label class="mb-1.5 block text-sm font-medium text-gray-400">Password</label>
                        <input type="password" placeholder="password" name="password" id="password" autocomplete="new-password"
                            class="h-11 w-full rounded-lg border border-gray-700 bg-white px-4 py-2.5 text-sm text-black/90 placeholder:text-black/30 focus:ring-3 focus:outline-hidden" />
                    </div>

                    <div class="mb-[15px]">
                        <label class="mb-1.5 block text-sm font-medium text-gray-400">Password Confirmation</label>
                        <input type="password" placeholder="password" name="password_confirmation" id="password_confirmation" autocomplete="new-password"
                            class="h-11 w-full rounded-lg border border-gray-700 bg-white px-4 py-2.5 text-sm text-black/90 placeholder:text-black/30 focus:ring-3 focus:outline-hidden" />
                    </div>
                </div>

                <div class="w-full md:w-64 flex flex-col items-center mt-5">

                    <div class="relative cursor-pointer group mb-4" onclick="document.getElementById('profile_photo').click()">
                        <div id="photo-preview"
                            class="w-28 h-28 rounded-full bg-gray-600 flex items-center justify-center overflow-hidden">
                            @if($user->profile_photo)
                                <img src="{{ Storage::url($user->profile_photo) }}" class="w-full h-full object-cover rounded-full"/>
                            @else
                                <span class="text-black text-3xl">{{ substr($user->name, 0, 1) }}</span>
                            @endif
                        </div>
                        <div class="absolute inset-0 rounded-full bg-black/50 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity duration-200">
                            <svg class="w-6 h-6 text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/>
                            </svg>
                        </div>
                    </div>

                    @error('profile_photo')
                        <p class="text-red-500 text-xs mb-3">{{ $message }}</p>
                    @enderror

                    <p class="text-black font-semibold text-base">{{ $user->name }}</p>
                    <p class="text-gray-400 text-sm mb-6">{{ $user->email }}</p>

                    <div class="flex flex-col gap-3 w-full">
                        <button type="submit"
                                class="w-full rounded-lg bg-[#DBEAFE] border border-[#93C5FD] hover:bg-[#bfdbfe] px-4 py-2 text-sm text-[#193CB8] px-4 py-2 text-sm">
                            Save Changes
                        </button>
                        <a href="{{ route('dashboard') }}"
                            class="w-full text-center rounded-lg bg-gray-100 border border-gray-300 hover:bg-gray-200 px-4 py-2 text-sm text-gray-700 px-4 py-2 text-sm">
                            Cancel
                        </a>
                    </div>
                </div>

            </div>
        </form>
    </div>
</div>

<div id="crop-modal" tabindex="-1" aria-hidden="true"
    class="hidden overflow-x-hidden fixed inset-0 z-50 justify-center items-center w-full">
    <div class="relative p-4 w-full max-w-xl max-h-screen overflow-y-auto mt-15">
        <div class="relative p-4 bg-[#F9FAFB] rounded-lg shadow sm:p-5">

            <div class="flex justify-between items-center pb-4 mb-4">
                <h3 class="text-lg font-semibold text-black">Edit foto</h3>
                <button type="button" id="close-modal"
                        class="text-gray-400 hover:bg-gray-600 rounded-lg p-1.5">
                    ✕
                </button>
            </div>

            <div class="mb-4 overflow-y-auto max-h-96 custom-scroll rounded-lg">
                <img id="crop-image" class="max-w-full"/>
            </div>

            <div class="relative flex items-center justify-center mt-4">
                <div class="flex items-center gap-3 w-64">
                    <svg class="w-4 h-4 text-gray-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M17 11A6 6 0 1 1 5 11a6 6 0 0 1 12 0z"/>
                    </svg>
                    <input type="range" id="zoom-slider" min="0" max="10" step="0.01" value="0"
                        class="w-full h-1 bg-gray-600 rounded-lg appearance-none cursor-pointer accent-blue-500"/>
                    <svg class="w-5 h-5 text-gray-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M17 11A6 6 0 1 1 5 11a6 6 0 0 1 12 0z M11 8v6M8 11h6"/>
                    </svg>
                </div>

                <div class="absolute right-1 flex items-center gap-2">
                    <button type="button" id="rotate-right" class="text-gray-400 hover:text-black">
                        <i class="fas fa-rotate-right"></i>
                    </button>
                </div>
            </div>

            <button type="button" id="crop-btn"
                    class="w-full mt-4 rounded-lg bg-[#DBEAFE] border border-[#93C5FD] hover:bg-[#bfdbfe] px-4 py-2 text-sm text-[#193CB8] px-4 py-2 text-sm font-bold">
                Apply
            </button>
        </div>
    </div>
</div>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.css"/>
<script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.js"></script>

<style>
    .cropper-view-box, .cropper-face { border-radius: 50%; }
    .cropper-bg { background-image: none; background-color: #1f2937; }

    .custom-scroll::-webkit-scrollbar { width: 6px; }
    .custom-scroll::-webkit-scrollbar-track { background: #1f2937; border-radius: 10px; }
    .custom-scroll::-webkit-scrollbar-thumb { background: #4b5563; border-radius: 10px; }
    .custom-scroll::-webkit-scrollbar-thumb:hover { background: #6b7280; }
</style>

<script>
let cropper;

document.getElementById('profile_photo').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (!file) return;

    const reader = new FileReader();
    reader.onload = function(e) {
        const cropImage = document.getElementById('crop-image');
        cropImage.src = e.target.result;

        const modal = document.getElementById('crop-modal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');

        if (cropper) cropper.destroy();

        cropper = new Cropper(cropImage, {
            aspectRatio: 1,
            viewMode: 2,
            dragMode: 'move',
            autoCropArea: 1,
            cropBoxMovable: false,
            cropBoxResizable: false,
            ready() {
                const imageData = cropper.getImageData();
                const initialRatio = imageData.width / imageData.naturalWidth;
                const slider = document.getElementById('zoom-slider');
                slider.min = initialRatio;
                slider.max = initialRatio * 3;
                slider.value = initialRatio;
            }
        });

        cropImage.addEventListener('zoom', function(e) {
            const slider = document.getElementById('zoom-slider');
            if (e.detail.ratio < parseFloat(slider.min) || e.detail.ratio > parseFloat(slider.max)) {
                e.preventDefault();
                return;
            }
            slider.value = e.detail.ratio;
        });

        cropImage.addEventListener('wheel', function(e) {
            e.preventDefault();
            if (!cropper) return;
            const slider = document.getElementById('zoom-slider');
            const imageData = cropper.getImageData();
            const currentZoom = imageData.width / imageData.naturalWidth;
            const delta = e.deltaY > 0 ? -0.1 : 0.1;
            const newZoom = currentZoom + delta;
            if (newZoom < parseFloat(slider.min) || newZoom > parseFloat(slider.max)) return;
            cropper.zoom(delta);
        });

        document.getElementById('zoom-slider').addEventListener('input', function() {
            if (cropper) cropper.zoomTo(parseFloat(this.value));
        });
    }
    reader.readAsDataURL(file);
});

document.getElementById('crop-modal').addEventListener('click', function(e) {
    if (e.target === this) {
        this.classList.add('hidden');
        this.classList.remove('flex');
        if (cropper) cropper.destroy();
        document.getElementById('profile_photo').value = '';
    }
});

document.getElementById('close-modal').addEventListener('click', function() {
    const modal = document.getElementById('crop-modal');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
    if (cropper) cropper.destroy();
    document.getElementById('profile_photo').value = '';
});

document.getElementById('rotate-right').addEventListener('click', function() {
    if (cropper) cropper.rotate(90);
});

document.getElementById('crop-btn').addEventListener('click', function() {
    if (cropper) {
        const croppedData = cropper.getCroppedCanvas({
            width: 300,
            height: 300,
            imageSmoothingEnabled: true,
            imageSmoothingQuality: 'high',
        }).toDataURL('image/jpeg');

        document.getElementById('profile_photo_cropped').value = croppedData;
        document.getElementById('photo-preview').innerHTML =
            `<img src="${croppedData}" class="w-full h-full object-cover rounded-full"/>`;

        const modal = document.getElementById('crop-modal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        if (cropper) cropper.destroy();
        document.getElementById('profile_photo').value = '';
    }
});
</script>
@endsection