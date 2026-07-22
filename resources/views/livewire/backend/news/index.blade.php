<x-layouts::app :title="__('Dashboard')">
   <div>
    {{-- Flash message --}}
    @if (session()->has('message'))
        <div class="mb-4 p-4 bg-green-100 text-green-800 rounded-lg">
            {{ session('message') }}
        </div>
    @endif

    <div class="min-h-screen bg-gray-50 p-6">
        <div class="max-w-7xl mx-auto">

            {{-- Header with Create button --}}
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-2xl font-bold text-gray-800">All Notices</h2>
                <a href="{{ route('admin.notices.create') }}" wire:navigate
                   class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-sm">
                    + Create New Notice
                </a>
            </div>

            {{-- Search --}}
            <div class="mb-4">
                <input type="text" wire:model.live.debounce.300ms="search"
                       placeholder="Search notices..."
                       class="w-full md:w-64 border rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-400" />
            </div>

            {{-- Notices Table --}}
            <div class="bg-white shadow rounded-xl overflow-hidden">
                <table class="w-full text-sm">
                    <thead class="bg-gray-100 text-gray-700">
                        <tr>
                            <th class="px-4 py-3 text-left">#</th>
                            <th class="px-4 py-3 text-left">Title</th>
                            <th class="px-4 py-3 text-left">Type</th>
                            <th class="px-4 py-3 text-left">Publish Date</th>
                            <th class="px-4 py-3 text-left">Status</th>
                            <th class="px-4 py-3 text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($notices as $notice)
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-3">{{ $loop->iteration }}</td>
                                <td class="px-4 py-3 font-medium">{{ Str::limit($notice->title, 50) }}</td>
                                <td class="px-4 py-3">
                                    <span class="px-2 py-1 rounded-full text-xs bg-blue-100 text-blue-800">
                                        {{ $notice->type }}
                                    </span>
                                </td>
                                <td class="px-4 py-3">{{ $notice->publish_date?->format('Y-m-d') ?? 'N/A' }}</td>
                                <td class="px-4 py-3">
                                    @if($notice->is_active)
                                        <span class="px-2 py-1 rounded-full text-xs bg-green-100 text-green-800">Active</span>
                                    @else
                                        <span class="px-2 py-1 rounded-full text-xs bg-gray-100 text-gray-600">Inactive</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-center">
                                    <div class="flex items-center justify-center gap-2">
                                        {{-- Edit --}}
                                        <a href="{{ route('admin.notices.edit', $notice->id) }}" wire:navigate
                                           class="px-3 py-1 text-xs bg-yellow-500 hover:bg-yellow-600 text-white rounded">
                                            Edit
                                        </a>

                                        {{-- Delete --}}
                                        <form action="{{ route('admin.notices.destroy', $notice->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this notice?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="px-3 py-1 text-xs bg-red-500 hover:bg-red-600 text-white rounded">
                                                Delete
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-6 text-center text-gray-500">
                                    No notices found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            <div class="mt-4">
                {{ $notices->links() }}
            </div>

        </div>
    </div>
</div>
</x-layouts::app>