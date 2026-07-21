<div>
    {{-- Flash message --}}
    @if (session()->has('message'))
        <div class="mb-4 p-4 bg-green-100 text-green-800 rounded-lg">
            {{ session('message') }}
        </div>
    @endif

    <div class="min-h-screen bg-gray-50 p-6">
        <div class="max-w-3xl mx-auto bg-white shadow rounded-xl p-6">

            {{-- Header --}}
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-2xl font-bold text-gray-800">
                    {{ $isEdit ? 'Edit Notice' : 'Create Notice' }}
                </h2>

                <a href="#" class="text-sm text-blue-600 hover:underline">
                    ← Back to Notices
                </a>
            </div>

            {{-- Form --}}
            <form wire:submit.prevent="save" enctype="multipart/form-data" class="space-y-5">

                {{-- Title --}}
                <div>
                    <label class="text-sm font-medium text-gray-700">Title</label>
                    <input type="text" wire:model="title"
                           class="w-full mt-1 border rounded-lg p-2 focus:ring-2 focus:ring-blue-400 @error('title') border-red-500 @enderror"
                           placeholder="Enter notice title" />
                    @error('title') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                </div>

                {{-- Description --}}
                <div>
                    <label class="text-sm font-medium text-gray-700">Description</label>
                    <textarea wire:model="description"
                              class="w-full mt-1 border rounded-lg p-2 focus:ring-2 focus:ring-blue-400 @error('description') border-red-500 @enderror"
                              rows="4" placeholder="Enter notice description"></textarea>
                    @error('description') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                </div>

                {{-- Type --}}
                <div>
                    <label class="text-sm font-medium text-gray-700">Type</label>
                    <select wire:model="type"
                            class="w-full mt-1 border rounded-lg p-2 @error('type') border-red-500 @enderror">
                        <option value="">Select type</option>
                        <option value="Announcement">Announcement</option>
                        <option value="Notice">Notice</option>
                        <option value="Event">Event</option>
                    </select>
                    @error('type') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                </div>

                {{-- Dates --}}
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="text-sm font-medium text-gray-700">Publish Date</label>
                        <input type="date" wire:model="publish_date"
                               class="w-full mt-1 border rounded-lg p-2 @error('publish_date') border-red-500 @enderror" />
                        @error('publish_date') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="text-sm font-medium text-gray-700">Expiry Date</label>
                        <input type="date" wire:model="expiry_date"
                               class="w-full mt-1 border rounded-lg p-2 @error('expiry_date') border-red-500 @enderror" />
                        @error('expiry_date') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>

                {{-- Image Upload --}}
                <div>
                    <label class="text-sm font-medium text-gray-700">Upload Image</label>
                    <input type="file" wire:model="image"
                           class="w-full mt-1 border rounded-lg p-2 @error('image') border-red-500 @enderror"
                           accept="image/*" />
                    @error('image') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror

                    {{-- Image preview --}}
                    @if ($imagePreview)
                        <div class="mt-2">
                            <img src="{{ $imagePreview }}" alt="Image preview" class="w-32 h-32 object-cover rounded-md border" />
                        </div>
                    @endif
                </div>

                {{-- Link --}}
                <div>
                    <label class="text-sm font-medium text-gray-700">Link</label>
                    <input type="text" wire:model="link"
                           class="w-full mt-1 border rounded-lg p-2 @error('link') border-red-500 @enderror"
                           placeholder="Optional link" />
                    @error('link') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                </div>

                {{-- Active --}}
                <div class="flex items-center gap-2">
                    <input type="checkbox" wire:model="is_active" id="is_active" />
                    <label for="is_active" class="text-sm text-gray-700">Active</label>
                </div>

                {{-- Buttons --}}
                <div class="flex justify-end gap-3 pt-4">
                    <a href="#"
                       class="px-4 py-2 rounded-lg border text-gray-600 hover:bg-gray-100">
                        Cancel
                    </a>
                    <button type="submit"
                            class="px-5 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg">
                        {{ $isEdit ? 'Update Notice' : 'Save Notice' }}
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>