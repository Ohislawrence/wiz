<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Settings') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="bg-emerald-50 border-l-4 border-emerald-500 text-emerald-800 px-4 py-3 rounded-lg mb-6 flex items-center gap-3">
                    <svg class="w-5 h-5 text-emerald-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-gray-200">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-semibold text-gray-800 mb-1">Homepage Hero Background</h3>
                    <p class="text-sm text-gray-500 mb-6">Set the background image shown on the homepage hero section. If no image is set, the default images are used.</p>

                    <form action="{{ route('admin.settings.hero-background') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="mb-6">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Current Background</label>
                            <div class="relative w-full max-w-md aspect-video rounded-xl overflow-hidden bg-gray-100 border-2 border-dashed border-gray-300" id="hero-preview">
                                @if($heroBackground)
                                    <img src="{{ asset('storage/' . $heroBackground) }}" alt="Hero Background" class="w-full h-full object-cover">
                                @else
                                    <div class="absolute inset-0 flex flex-col items-center justify-center text-gray-400">
                                        <svg class="w-12 h-12 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                        <span class="text-xs">No custom background set</span>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <div class="mb-6">
                            <label for="hero_background_image" class="block text-sm font-medium text-gray-700 mb-2">Upload New Image</label>
                            <input type="file" name="hero_background_image" id="hero_background_image" accept="image/jpeg,image/png,image/jpg,image/gif,image/webp"
                                class="block w-full text-sm text-gray-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 file:cursor-pointer cursor-pointer">
                            <p class="text-gray-400 text-xs mt-1">JPEG, PNG, GIF, WebP. Max 5MB.</p>
                            @error('hero_background_image') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div class="flex items-center gap-4 pt-4 border-t border-gray-100">
                            <button type="submit" class="px-6 py-2.5 rounded-lg bg-gradient-to-r from-indigo-600 to-purple-600 text-white font-semibold text-sm hover:from-indigo-700 hover:to-purple-700 shadow-md hover:shadow-lg transition-all duration-200">
                                Save Background
                            </button>
                            @if($heroBackground)
                                <button type="submit" name="remove_hero_background" value="1" class="px-6 py-2.5 rounded-lg border border-red-300 text-red-700 font-medium text-sm hover:bg-red-50 transition">
                                    Remove Image
                                </button>
                            @endif
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        document.getElementById('hero_background_image')?.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                document.getElementById('hero-preview').innerHTML = '<img src="' + URL.createObjectURL(file) + '" class="w-full h-full object-cover">';
            }
        });
    </script>
    @endpush
</x-app-layout>
