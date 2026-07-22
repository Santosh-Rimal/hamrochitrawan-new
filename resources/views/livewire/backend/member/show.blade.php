<x-layouts::app :title="__('Member Details')">

<div class="max-w-6xl mx-auto p-6">
    <div class="bg-white shadow rounded-lg p-6">
        <h1 class="text-2xl font-bold mb-6">Member Details</h1>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            {{-- Membership No --}}
            <div>
                <strong>Membership No:</strong>
                <span class="ml-1">{{ $member->membership_no }}</span>
            </div>

            {{-- Name --}}
            <div>
                <strong>Name:</strong>
                <span class="ml-1">{{ $member->name }}</span>
            </div>

            {{-- Address --}}
            <div>
                <strong>Address:</strong>
                <span class="ml-1">{{ $member->address }}</span>
            </div>

            {{-- Phone Number --}}
            <div>
                <strong>Phone:</strong>
                <span class="ml-1">{{ $member->phonenumber }}</span>
            </div>

            {{-- Email --}}
            <div>
                <strong>Email:</strong>
                <span class="ml-1">{{ $member->email }}</span>
            </div>

            {{-- Citizenship No --}}
            <div>
                <strong>Citizenship No:</strong>
                <span class="ml-1">{{ $member->citizenship_no }}</span>
            </div>

            {{-- Gender --}}
            <div>
                <strong>Gender:</strong>
                <span class="ml-1">{{ ucfirst($member->gender) }}</span>
            </div>

            {{-- Occupation --}}
            <div>
                <strong>Occupation:</strong>
                <span class="ml-1">{{ $member->occupation }}</span>
            </div>

            {{-- Joined Date --}}
            <div>
                <strong>Joined Date:</strong>
                <span class="ml-1">{{ $member->joined_date->format('Y-m-d') }}</span>
            </div>

            {{-- Share Amount --}}
            <div>
                <strong>Share Amount:</strong>
                <span class="ml-1">{{ number_format($member->share_amount, 2) }}</span>
            </div>

            {{-- Status --}}
            <div>
                <strong>Status:</strong>
                <span class="ml-1">
                    <span class="px-2 py-1 rounded text-white text-xs {{ $member->status == 'active' ? 'bg-green-500' : 'bg-red-500' }}">
                        {{ ucfirst($member->status) }}
                    </span>
                </span>
            </div>

            {{-- Employee --}}
            <div>
                <strong>Employee:</strong>
                <span class="ml-1">{{ $member->is_employee ? 'Yes' : 'No' }}</span>
            </div>

            {{-- Image --}}
            <div class="md:col-span-2">
                <strong>Image:</strong>
                @if($member->image)
                    <div class="mt-2">
                        <img
                            src="{{ asset('storage/' . $member->image) }}"
                            alt="{{ $member->name }}"
                            class="w-32 h-32 rounded object-cover"
                        >
                    </div>
                @else
                    <span class="text-gray-500">No image uploaded</span>
                @endif
            </div>
        </div>

        {{-- Action Buttons --}}
        <div class="mt-6 flex gap-3">
            <a
                href="{{ route('admin.members.index') }}"
                class="bg-gray-300 hover:bg-gray-400 px-4 py-2 rounded"
            >
                Back to List
            </a>
            <a
                href="{{ route('admin.members.edit', $member) }}"
                class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded"
            >
                Edit Member
            </a>
            <form
                action="{{ route('admin.members.destroy', $member) }}"
                method="POST"
                class="inline"
                onsubmit="return confirm('Are you sure you want to delete this member?')"
            >
                @csrf
                @method('DELETE')
                <button
                    type="submit"
                    class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded"
                >
                    Delete Member
                </button>
            </form>
        </div>
    </div>
</div>

</x-layouts::app>