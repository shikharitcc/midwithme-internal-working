<div x-data="{ previewUrl: null }" class="relative">
    {{-- Display the Image --}}
    <img
        src="{{ $getState() }}"
        alt="Image Preview"
        class="w-32 h-32 object-cover rounded cursor-pointer"
        @click="previewUrl = '{{ $getState() }}'">

    {{-- Modal for Large Preview --}}
    <div
        x-show="previewUrl"
        x-transition
        style="display: none; background: rgba(0,0,0,0.50);"
        class="fixed inset-0 z-50 flex items-center justify-center">

        <div class="relative flex justify-center" @click.away="previewUrl = null">
            {{-- Buttons --}}
            <div class="absolute" style="right: 0; top: -2em;">
                <div class="flex flex-row items-center justify-center gap-3">
                    <a
                        href="{{ $getState() }}"
                        download
                        target="_blank"
                        class="rounded-full bg-black">
                        <x-filament::icon
                            icon="heroicon-m-arrow-top-right-on-square"
                            class="h-5 w-5 text-white"
                        />
                    </a>
                    <button
                        @click="previewUrl = null"
                        class="rounded-full text-white text-2xl">
                        &times;
                    </button>
                </div>
            </div>
            {{-- Full-Size Image --}}
            <a href="{{ $getState() }}" target="_blank">
                <img :src="previewUrl" class="max-w-screen-xl rounded-lg shadow-lg" style="max-height: 700px;">
            </a>
        </div>
    </div>
</div>

