<x-layouts::app :title="__('Edit Notice')">
   <div>
    @if (session()->has('message'))
        <div class="mb-4 p-4 bg-green-100 text-green-800 rounded-lg">
            {{ session('message') }}
        </div>
    @endif

    <div class="min-h-screen bg-gray-50 p-6">
        <div class="max-w-3xl mx-auto bg-white shadow rounded-xl p-6">

            <div class="flex justify-between items-center mb-6">
                <h2 class="text-2xl font-bold text-gray-800">Edit Notice</h2>
                <a href="{{ route('admin.notices.index') }}" class="text-sm text-blue-600 hover:underline">
                    ← Back to Notices
                </a>
            </div>

            {{-- Standard form with PUT method --}}
            <form action="{{ route('admin.notices.update', $notice->id) }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                @csrf
                @method('PUT')

                <!-- Title -->
                <div>
                    <label class="text-sm font-medium text-gray-700">Title</label>
                    <input type="text" name="title" value="{{ old('title', $notice->title) }}"
                           class="w-full mt-1 border rounded-lg p-2 focus:ring-2 focus:ring-blue-400 @error('title') border-red-500 @enderror"
                           placeholder="Enter notice title" />
                    @error('title') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                </div>

                <!-- Description -->
                <div>
                    <label class="text-sm font-medium text-gray-700">Description</label>
                    <textarea name="description"
                              class="w-full mt-1 border rounded-lg p-2 focus:ring-2 focus:ring-blue-400 @error('description') border-red-500 @enderror"
                              rows="4" placeholder="Enter notice description">{{ old('description', $notice->description) }}</textarea>
                    @error('description') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                </div>

                <!-- Type -->
                <div>
                    <label class="text-sm font-medium text-gray-700">Type</label>
                    <select name="type"
                            class="w-full mt-1 border rounded-lg p-2 @error('type') border-red-500 @enderror">
                        <option value="">Select type</option>
                        <option value="Announcement" {{ old('type', $notice->type) == 'Announcement' ? 'selected' : '' }}>Announcement</option>
                        <option value="Notice" {{ old('type', $notice->type) == 'Notice' ? 'selected' : '' }}>Notice</option>
                        <option value="Event" {{ old('type', $notice->type) == 'Event' ? 'selected' : '' }}>Event</option>
                    </select>
                    @error('type') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                </div>

                <!-- Dates -->
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="text-sm font-medium text-gray-700">Publish Date</label>
                        <input type="date" name="publish_date" value="{{ old('publish_date', $notice->publish_date?->format('Y-m-d')) }}"
                               class="w-full mt-1 border rounded-lg p-2 @error('publish_date') border-red-500 @enderror" />
                        @error('publish_date') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="text-sm font-medium text-gray-700">Expiry Date</label>
                        <input type="date" name="expiry_date" value="{{ old('expiry_date', $notice->expiry_date?->format('Y-m-d')) }}"
                               class="w-full mt-1 border rounded-lg p-2 @error('expiry_date') border-red-500 @enderror" />
                        @error('expiry_date') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>

                <!-- Image -->
                <div>
                    <label class="text-sm font-medium text-gray-700">Upload Image</label>
                    <input type="file" name="image"
                           class="w-full mt-1 border rounded-lg p-2 @error('image') border-red-500 @enderror"
                           accept="image/*"
                           onchange="previewImage(event)" />
                    @error('image') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror

                    {{-- Show existing image or preview new one --}}
                    <div class="mt-2">
                        @if ($notice->image)
                            {{-- Use Storage::url for a more reliable path --}}
                            <img id="imagePreview" src="{{ asset('storage/' . $notice->image) }}" alt="Current image" class="w-32 h-32 object-cover rounded-md border" />
                        @else
                            <img id="imagePreview" src="#" alt="Image preview" class="w-32 h-32 object-cover rounded-md border hidden" />
                        @endif
                    </div>
                </div>

                <!-- Link -->
                <div>
                    <label class="text-sm font-medium text-gray-700">Link</label>
                    <input type="text" name="link" value="{{ old('link', $notice->link) }}"
                           class="w-full mt-1 border rounded-lg p-2 @error('link') border-red-500 @enderror"
                           placeholder="Optional link" />
                    @error('link') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                </div>

                <!-- Active Checkbox -->
                <div class="flex items-center gap-2">
                    <input type="hidden" name="is_active" value="0">
                    <input type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', $notice->is_active) ? 'checked' : '' }} />
                    <label for="is_active" class="text-sm text-gray-700">Active</label>
                </div>

                <!-- Buttons -->
                <div class="flex justify-end gap-3 pt-4">
                    <a href="{{ route('admin.notices.index') }}"
                       class="px-4 py-2 rounded-lg border text-gray-600 hover:bg-gray-100">
                        Cancel
                    </a>
                    <button type="submit"
                            class="px-5 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg">
                        Update Notice
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>

{{-- JavaScript for image preview --}}
<script>
    function previewImage(event) {
        const reader = new FileReader();
        reader.onload = function() {
            const preview = document.getElementById('imagePreview');
            preview.src = reader.result;
            preview.classList.remove('hidden');
        };
        if (event.target.files && event.target.files[0]) {
            reader.readAsDataURL(event.target.files[0]);
        }
    }
</script>
</x-layouts::app>