<div class="mt-auto pb-4">
    <div class="flex min-w-0 bg-[#DBEAFE] border border-[#93C5FD] px-4 py-2 text-sm p-5 gap-4 rounded-lg overflow-hidden">
        {{-- Profile photo --}}
        <div class="flex-shrink-0">  {{-- prevents photo from shrinking --}}
            @if(auth()->user()->profile_photo)
                <img src="{{ asset('storage/' . auth()->user()->profile_photo) }}"
                    class="w-16 h-16 rounded-full object-cover"/>
            @else
                <div class="w-16 h-16 rounded-full bg-[#475467] flex items-center justify-center">
                    <span class="text-white text-xl font-bold">
                        {{ substr(auth()->user()->name, 0, 1) }}
                    </span>
                </div>
            @endif
        </div>

        <div class="min-w-0 flex-1">
            <p class="font-medium text-[#193CB8] truncate"> 
                {{ auth()->user()->name }}
            </p>
            <p class="text-sm text-gray-500 truncate">
                {{ auth()->user()->email }}
            </p>
            <p class="text-sm text-gray-500">
                {{ auth()->user()->role }}
            </p>
        </div>
    </div>

    <p class="text-center text-xs text-gray-400 mt-3 mb-4">
        © {{ date('Y') }} Kota Bogor <br> (dibuat oleh Muhammad Anugrah Ashri X-3)
    </p>
</div>