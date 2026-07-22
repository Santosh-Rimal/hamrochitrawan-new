{{-- resources/views/admin/sliders/show.blade.php --}}
<x-layouts::app :title="__('View Slider')">
    <div class="p-6 bg-gray-50 min-h-screen">
        <div class="max-w-3xl mx-auto bg-white shadow rounded-xl p-6">

            <div class="flex justify-between items-center mb-6">
                <h2 class="text-2xl font-bold text-gray-800">Slider Details</h2>
                <a href="{{ route('admin.sliders.index') }}" class="text-sm text-blue-600 hover:underline" wire:navigate>
                    ← Back to Sliders
                </a>
            </div>

            <div class="space-y-4">
                <div>
                    <span class="font-medium text-gray-700">ID:</span>
                    <span class="ml-2">{{ $slider->id }}</span>
                </div>

                <div>
                    <span class="font-medium text-gray-700">Title:</span>
                    <span class="ml-2">{{ $slider->title }}</span>
                </div>

                <div>
                    <span class="font-medium text-gray-700">Description:</span>
                    <div class="mt-1 p-2 bg-gray-50 rounded border">
                        {{ $slider->description ?: 'No description' }}
                    </div>
                </div>

                <div>
                    <span class="font-medium text-gray-700">Image:</span>
                    <div class="mt-2">
                        @if ($slider->image)
                            <img src="{{ Storage::disk('public')->url($slider->image) }}" 
                                 alt="{{ $slider->title }}" 
                                 class="w-48 h-40 object-cover rounded border">
                        @else
                            <span class="text-gray-400">No image</span>
                        @endif
                    </div>
                </div>

                <div>
                    <span class="font-medium text-gray-700">Created at:</span>
                    <span class="ml-2">{{ $slider->created_at->format('Y-m-d H:i') }}</span>
                </div>

                <div>
                    <span class="font-medium text-gray-700">Updated at:</span>
                    <span class="ml-2">{{ $slider->updated_at->format('Y-m-d H:i') }}</span>
                </div>
            </div>

            <div class="mt-6 flex gap-3">
                <a href="{{ route('admin.sliders.edit', $slider) }}" 
                   class="bg-yellow-600 hover:bg-yellow-700 text-white px-4 py-2 rounded-lg text-sm" wire:navigate>
                    Edit
                </a>
                <form action="{{ route('admin.sliders.destroy', $slider) }}" method="POST" 
                      onsubmit="return confirm('Delete this slider?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg text-sm">
                        Delete
                    </button>
                </form>
            </div>

        </div>
    </div>
</x-layouts::app>