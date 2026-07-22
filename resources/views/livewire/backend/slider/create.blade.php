{{-- resources/views/admin/sliders/create.blade.php --}}
<x-layouts::app :title="__('Create Slider')">
    <div class="p-6 bg-gray-50 min-h-screen">
        <div class="max-w-3xl mx-auto bg-white shadow rounded-xl p-6">

            <div class="flex justify-between items-center mb-6">
                <h2 class="text-2xl font-bold text-gray-800">Create Slider</h2>
                <a href="{{ route('admin.sliders.index') }}" class="text-sm text-blue-600 hover:underline" wire:navigate>
                    ← Back to Sliders
                </a>
            </div>

            <form action="{{ route('admin.sliders.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                @csrf

                <div>
                    <label class="text-sm font-medium text-gray-700">Title</label>
                    <input type="text" name="title" value="{{ old('title') }}"
                           class="w-full mt-1 border rounded-lg p-2 focus:ring-2 focus:ring-blue-400 @error('title') border-red-500 @enderror"
                           placeholder="Enter title" />
                    @error('title') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="text-sm font-medium text-gray-700">Description</label>
                    <textarea name="description"
                              class="w-full mt-1 border rounded-lg p-2 focus:ring-2 focus:ring-blue-400 @error('description') border-red-500 @enderror"
                              rows="4" placeholder="Enter description">{{ old('description') }}</textarea>
                    @error('description') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="text-sm font-medium text-gray-700">Image</label>
                    <input type="file" name="image" accept="image/*"
                           class="w-full mt-1 border rounded-lg p-2 @error('image') border-red-500 @enderror"
                           onchange="previewImage(event)" />
                    @error('image') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror

                    <div class="mt-2">
                        <img id="imagePreview" src="#" alt="Preview" 
                             class="w-32 h-32 object-cover rounded-md border hidden" />
                    </div>
                </div>

                <div class="flex justify-end gap-3 pt-4">
                    <a href="{{ route('admin.sliders.index') }}"
                       class="px-4 py-2 rounded-lg border text-gray-600 hover:bg-gray-100" wire:navigate>
                        Cancel
                    </a>
                    <button type="submit"
                            class="px-5 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg">
                        Save Slider
                    </button>
                </div>

            </form>
        </div>
    </div>

    <script>
        function previewImage(event) {
            const file = event.target.files[0];
            const preview = document.getElementById('imagePreview');
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    preview.classList.remove('hidden');
                };
                reader.readAsDataURL(file);
            } else {
                preview.classList.add('hidden');
            }
        }
    </script>
</x-layouts::app>