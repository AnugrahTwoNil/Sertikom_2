@extends('layouts.blank')

@section('content')
<div class="min-h-screen flex items-center justify-center">
    <div class="bg-gray-200 rounded-lg p-10 w-full max-w-md">

        <h1 class="text-black text-2xl font-bold mb-2">Setup Profile</h1>
        <p class="text-gray-500 text-sm mb-6">Upload a profile photo or skip for now.</p>

        <form action="{{ route('profile.photo.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <input type="hidden" name="profile_photo_cropped" id="profile_photo_cropped"/>

            <div class="flex justify-center mb-6">
                <div class="relative cursor-pointer group" onclick="document.getElementById('profile_photo').click()">
                    <div id="photo-preview" 
                        class="w-24 h-24 rounded-full bg-gray-600 flex items-center justify-center overflow-hidden">
                        <span class="text-white text-3xl">{{ substr(auth()->user()->name, 0, 1) }}</span>
                    </div>
                    <div class="absolute inset-0 rounded-full bg-black/50 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity duration-200">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/>
                        </svg>
                    </div>
                </div>
            </div>

            <input type="file" name="profile_photo" id="profile_photo" accept="image/*" class="hidden"/>

            @error('profile_photo')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror

            <div class="flex gap-3 mt-6">
                <button type="submit" 
                        class="flex-1 rounded-lg bg-blue-100 border border-blue-300 px-4 py-2 text-sm text-blue-800 hover:bg-[#bfdbfe]">
                    Upload & Lanjut
                </button>
                <a href="{{ route('user_dashboard') }}"
                    class="flex-1 text-center rounded-lg bg-red-200 border border-red-400 px-4 py-2 text-sm text-red-700 hover:bg-red-300">
                    Skip
                </a>
            </div>
        </form>
    </div>
</div>

{{-- Crop Modal --}}
<div id="crop-modal" tabindex="-1" aria-hidden="true"
    class="hidden overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">
    <div class="relative p-4 w-full max-w-xl max-h-full">
        <div class="relative p-4 bg-white rounded-lg shadow sm:p-5 rounded-lg">

            <div class="flex justify-between items-center pb-4 mb-4">
                <h3 class="text-lg font-semibold text-black">Crop Photo</h3>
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
                    <button type="button" id="rotate-right" class="text-gray-400 hover:text-white">
                        <i class="fas fa-rotate-right"></i>
                    </button>
                </div>
            </div>

            <button type="button" id="crop-btn"
                    class="w-full mt-4 rounded-lg bg-[#DBEAFE] px-4 py-2 text-sm font-medium text-[#343CB8] hover:bg-[#BFDBFE] border border-blue-300">
                Crop & Simpan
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

        document.getElementById('zoom-slider').value = 0;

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
            if (e.detail.ratio < parseFloat(slider.min  ) || e.detail.ratio > parseFloat(slider.max)) {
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