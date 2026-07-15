<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Edit Blog') }}
            </h2>
            <a href="{{ route('admin.blogs.index') }}" class="inline-flex items-center gap-2 text-sm text-gray-600 hover:text-gray-900 bg-white px-4 py-2 rounded-lg border border-gray-200 hover:border-gray-300 transition-all">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                Back to Blogs
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-gray-200">
                <div class="p-6 text-gray-900">
                    <form action="{{ route('admin.blogs.update', $blog) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <!-- Title -->
                        <div class="mb-6">
                            <label for="title" class="block text-sm font-medium text-gray-700">Title</label>
                            <input type="text" name="title" id="title" value="{{ old('title', $blog->title) }}"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                required>
                            @error('title')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Category -->
                        <div class="mb-6">
                            <label for="category" class="block text-sm font-medium text-gray-700">Category <span class="text-gray-400">(optional)</span></label>
                            <select name="category" id="category"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="">— Select a Category —</option>
                                @foreach($categories as $key => $label)
                                    <option value="{{ $key }}" {{ old('category', $blog->category) == $key ? 'selected' : '' }}>{{ $label }}</option>
                                @endforeach
                            </select>
                            @error('category')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Content (CKEditor) -->
                        <div class="mb-6">
                            <label for="content" class="block text-sm font-medium text-gray-700">Content</label>
                            <textarea name="content" id="content" rows="15"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                required>{{ old('content', $blog->content) }}</textarea>
                            @error('content')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Excerpt -->
                        <div class="mb-6">
                            <label for="excerpt" class="block text-sm font-medium text-gray-700">Excerpt <span class="text-gray-400">(optional)</span></label>
                            <textarea name="excerpt" id="excerpt" rows="3"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                maxlength="500">{{ old('excerpt', $blog->excerpt) }}</textarea>
                            @error('excerpt')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Featured Image Upload -->
                        <div class="mb-6">
                            <label for="featured_image" class="block text-sm font-medium text-gray-700">Featured Image <span class="text-gray-400">(optional)</span></label>
                            <div class="mt-1 flex items-center gap-4">
                                <div class="relative">
                                    <div id="featured_preview" class="w-40 h-28 rounded-lg border-2 border-dashed border-gray-300 bg-gray-50 overflow-hidden {{ $blog->getRawOriginal('featured_image') ? '' : 'hidden' }}">
                                        <img id="featured_preview_img" src="{{ $blog->featured_image }}" alt="Preview" class="w-full h-full object-cover">
                                    </div>
                                    @if($blog->getRawOriginal('featured_image'))
                                        <button type="button" id="remove_featured" class="absolute -top-2 -right-2 bg-red-500 text-white rounded-full w-5 h-5 flex items-center justify-center text-xs hover:bg-red-600 shadow-sm" title="Remove image">
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                        </button>
                                    @endif
                                </div>
                                <div class="flex-1">
                                    <input type="file" name="featured_image" id="featured_image" accept="image/jpeg,image/png,image/jpg,image/gif,image/webp"
                                        class="block w-full text-sm text-gray-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 file:cursor-pointer cursor-pointer">
                                    <p class="text-gray-400 text-xs mt-1">JPEG, PNG, GIF, WebP. Max 5MB. Leave empty to keep current image.</p>
                                </div>
                            </div>
                            @error('featured_image')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Published Status -->
                        <div class="mb-6">
                            <label class="inline-flex items-center gap-3 p-3 rounded-lg border border-gray-200 hover:border-indigo-200 hover:bg-indigo-50/30 transition-all cursor-pointer">
                                <input type="checkbox" name="is_published" value="1" {{ old('is_published', $blog->is_published) ? 'checked' : '' }}
                                    class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500">
                                <div>
                                    <span class="text-sm font-medium text-gray-700">Published</span>
                                    @if($blog->published_at)
                                        <p class="text-xs text-gray-400 mt-0.5">{{ $blog->published_at->format('M d, Y \a\t h:i A') }}</p>
                                    @endif
                                </div>
                            </label>
                        </div>

                        <div class="flex items-center justify-end gap-4 border-t border-gray-100 pt-6">
                            <a href="{{ route('admin.blogs.index') }}" class="inline-flex items-center gap-2 px-5 py-2.5 text-sm font-medium text-gray-600 hover:text-gray-800 bg-gray-50 hover:bg-gray-100 rounded-lg border border-gray-200 transition-all duration-200">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                                Cancel
                            </a>
                            <button type="submit" class="inline-flex items-center gap-2 bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 text-white font-semibold py-2.5 px-6 rounded-lg shadow-md hover:shadow-lg transition-all duration-200">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                Update Blog
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script src="https://cdn.ckeditor.com/ckeditor5/41.4.2/classic/ckeditor.js"></script>
    <script>
        // Featured image preview
        document.getElementById('featured_image').addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const preview = document.getElementById('featured_preview');
                    const img = document.getElementById('featured_preview_img');
                    img.src = e.target.result;
                    preview.classList.remove('hidden');

                    const removeBtn = document.getElementById('remove_featured');
                    if (removeBtn) removeBtn.remove();
                }
                reader.readAsDataURL(file);
            }
        });

        // Remove featured image button
        const removeBtn = document.getElementById('remove_featured');
        if (removeBtn) {
            removeBtn.addEventListener('click', function() {
                const preview = document.getElementById('featured_preview');
                preview.classList.add('hidden');
                document.getElementById('featured_image').value = '';
                this.remove();
                // Add hidden input to signal removal
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'remove_featured_image';
                input.value = '1';
                document.querySelector('form').appendChild(input);
            });
        }

        // CKEditor initialization
        let editorInstance;
        ClassicEditor
            .create(document.querySelector('#content'), {
                toolbar: {
                    items: [
                        'undo', 'redo',
                        '|', 'heading',
                        '|', 'bold', 'italic', 'underline', 'strikethrough',
                        '|', 'bulletedList', 'numberedList', 'outdent', 'indent',
                        '|', 'link', 'imageUpload', 'blockQuote', 'insertTable', 'mediaEmbed',
                        '|', 'removeFormat'
                    ],
                    shouldNotGroupWhenFull: true
                },
                image: {
                    toolbar: [
                        'imageTextAlternative', 'imageStyle:full', 'imageStyle:side',
                        '|', 'imageResize'
                    ]
                },
                table: {
                    contentToolbar: ['tableColumn', 'tableRow', 'mergeTableCells']
                },
                simpleUpload: {
                    uploadUrl: '{{ route('admin.blogs.upload-image') }}',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    }
                },
                heading: {
                    options: [
                        { model: 'paragraph', title: 'Paragraph', class: 'ck-heading_paragraph' },
                        { model: 'heading1', view: 'h1', title: 'Heading 1', class: 'ck-heading_heading1' },
                        { model: 'heading2', view: 'h2', title: 'Heading 2', class: 'ck-heading_heading2' },
                        { model: 'heading3', view: 'h3', title: 'Heading 3', class: 'ck-heading_heading3' }
                    ]
                }
            })
            .then(editor => {
                editorInstance = editor;
                // Remove the 'required' attribute from the hidden textarea since CKEditor handles validation
                document.querySelector('#content').removeAttribute('required');
                // Sync CKEditor content to textarea before form submit
                const form = document.querySelector('form');
                form.addEventListener('submit', function(e) {
                    editorInstance.updateSourceElement();
                });
            })
            .catch(error => {
                console.error('CKEditor Error:', error);
            });
    </script>
    @endpush
</x-app-layout>
