{{-- resources/views/admin/sliders/index.blade.php --}}
<x-layouts::app :title="__('Members')">
<div class="max-w-6xl mx-auto p-6">
    <div class="bg-white shadow rounded-lg p-6">
        <div class="flex justify-between items-center mb-4">
            <h1 class="text-2xl font-bold">Members</h1>
            <a href="{{ route('admin.members.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700" wire:navigate>
                + Add Member
            </a>
        </div>

        <table class="w-full border-collapse">
            <thead>
                <tr class="bg-gray-100">
                    <th class="border p-2 text-left">ID</th>
                    <th class="border p-2 text-left">Membership No</th>
                    <th class="border p-2 text-left">Name</th>
                    <th class="border p-2 text-left">Email</th>
                    <th class="border p-2 text-left">Phone</th>
                    <th class="border p-2 text-left">Status</th>
                    <th class="border p-2 text-left">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($members as $member)
                <tr>
                    <td class="border p-2">{{ $member->id }}</td>
                    <td class="border p-2">{{ $member->membership_no }}</td>
                    <td class="border p-2">{{ $member->name }}</td>
                    <td class="border p-2">{{ $member->email }}</td>
                    <td class="border p-2">{{ $member->phonenumber }}</td>
                    <td class="border p-2">
                        <span class="px-2 py-1 rounded text-white text-xs {{ $member->status == 'active' ? 'bg-green-500' : 'bg-red-500' }}">
                            {{ ucfirst($member->status) }}
                        </span>
                    </td>
                    <td class="border p-2">
                        <a href="{{ route('admin.members.show', $member) }}" class="text-blue-600 hover:underline" wire:navigate>View</a>
                        <a href="{{ route('admin.members.edit', $member) }}" class="text-yellow-600 hover:underline ml-2" wire:navigate>Edit</a>
                        <form action="{{ route('admin.members.destroy', $member) }}" method="POST" class="inline-block ml-2">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:underline" onclick="return confirm('Delete this member?')">Delete</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="border p-2 text-center">No members found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>

        {{-- Pagination (if you use Laravel's paginate) --}}
        {{ $members->links() }}
    </div>
</div>
</x-layouts::app>