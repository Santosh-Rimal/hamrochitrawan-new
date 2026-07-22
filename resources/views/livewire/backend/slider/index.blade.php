{{-- resources/views/admin/sliders/index.blade.php --}}
<x-layouts::app :title="__('Sliders')">
    <div class="p-6 bg-gray-50 min-h-screen">
        <div class="max-w-6xl mx-auto bg-white shadow rounded-xl p-6">

            <div class="flex justify-between items-center mb-6">
                <h2 class="text-2xl font-bold text-gray-800">Sliders</h2>
                <a href="{{ route('admin.sliders.create') }}" wire:navigate 
                   class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm">
                    + Create Slider
                </a>
            </div>

            @if (session('message'))
                <div class="mb-4 p-4 bg-green-100 text-green-800 rounded-lg">
                    {{ session('message') }}
                </div>
            @endif

            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left border">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="p-3">ID</th>
                            <th class="p-3">Image</th>
                            <th class="p-3">Title</th>
                            <th class="p-3">Description</th>
                            <th class="p-3">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($sliders as $slider)
                            <tr class="border-t hover:bg-gray-50">
                                <td class="p-3">{{ $slider->id }}</td>
                                <td class="p-3">
                                    @if ($slider->image)
                                        <img src="{{ Storage::disk('public')->url($slider->image) }}" 
                                             alt="{{ $slider->title }}" 
                                             class="w-16 h-16 object-cover rounded border">
                                    @else
                                        <span class="text-gray-400">No image</span>
                                    @endif
                                </td>
                                <td class="p-3">{{ $slider->title }}</td>
                                <td class="p-3">{{ Str::limit($slider->description, 50) }}</td>
                                <td class="p-3 flex space-x-2">
                                    <a href="{{ route('admin.sliders.show', $slider) }}" 
                                       class="text-blue-600 hover:underline" wire:navigate>View</a>
                                    <a href="{{ route('admin.sliders.edit', $slider) }}" 
                                       class="text-yellow-600 hover:underline" wire:navigate>Edit</a>
                                    <form action="{{ route('admin.sliders.destroy', $slider) }}" 
                                          method="POST" 
                                          onsubmit="return confirm('Delete this slider?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:underline">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="p-4 text-center text-gray-500">
                                    No sliders found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">
                {{ $sliders->links() }}
            </div>

        </div>
    </div>
</x-layouts::app>