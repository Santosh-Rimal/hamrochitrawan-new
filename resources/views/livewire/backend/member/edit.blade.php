<x-layouts::app :title="__('Edit Member')">

<div class="max-w-6xl mx-auto p-6">
    <div class="bg-white shadow rounded-lg p-6">
        <h1 class="text-2xl font-bold mb-6">Edit Member</h1>

        <form
            method="POST"
            action="{{ route('admin.members.update', $member) }}"
            enctype="multipart/form-data"
            class="grid grid-cols-1 md:grid-cols-2 gap-4"
        >
            @csrf
            @method('PUT')

            {{-- Membership No --}}
            <div>
                <label for="membership_no" class="block text-sm font-medium text-gray-700">Membership No</label>
                <input
                    type="text"
                    name="membership_no"
                    id="membership_no"
                    value="{{ old('membership_no', $member->membership_no) }}"
                    class="mt-1 w-full border rounded p-2 @error('membership_no') border-red-500 @enderror"
                >
                @error('membership_no')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Name --}}
            <div>
                <label for="name" class="block text-sm font-medium text-gray-700">Name</label>
                <input
                    type="text"
                    name="name"
                    id="name"
                    value="{{ old('name', $member->name) }}"
                    class="mt-1 w-full border rounded p-2 @error('name') border-red-500 @enderror"
                >
                @error('name')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Address --}}
            <div>
                <label for="address" class="block text-sm font-medium text-gray-700">Address</label>
                <input
                    type="text"
                    name="address"
                    id="address"
                    value="{{ old('address', $member->address) }}"
                    class="mt-1 w-full border rounded p-2"
                >
            </div>

            {{-- Phone Number --}}
            <div>
                <label for="phonenumber" class="block text-sm font-medium text-gray-700">Phone Number</label>
                <input
                    type="text"
                    name="phonenumber"
                    id="phonenumber"
                    value="{{ old('phonenumber', $member->phonenumber) }}"
                    class="mt-1 w-full border rounded p-2"
                >
            </div>

            {{-- Email --}}
            <div>
                <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                <input
                    type="email"
                    name="email"
                    id="email"
                    value="{{ old('email', $member->email) }}"
                    class="mt-1 w-full border rounded p-2"
                >
            </div>

            {{-- Citizenship No --}}
            <div>
                <label for="citizenship_no" class="block text-sm font-medium text-gray-700">Citizenship No</label>
                <input
                    type="text"
                    name="citizenship_no"
                    id="citizenship_no"
                    value="{{ old('citizenship_no', $member->citizenship_no) }}"
                    class="mt-1 w-full border rounded p-2"
                >
            </div>

            {{-- Gender --}}
            <div>
                <label for="gender" class="block text-sm font-medium text-gray-700">Gender</label>
                <select
                    name="gender"
                    id="gender"
                    class="mt-1 w-full border rounded p-2"
                >
                    <option value="">Select Gender</option>
                    <option value="male" {{ old('gender', $member->gender) == 'male' ? 'selected' : '' }}>Male</option>
                    <option value="female" {{ old('gender', $member->gender) == 'female' ? 'selected' : '' }}>Female</option>
                    <option value="other" {{ old('gender', $member->gender) == 'other' ? 'selected' : '' }}>Other</option>
                </select>
            </div>

            {{-- Occupation --}}
            <div>
                <label for="occupation" class="block text-sm font-medium text-gray-700">Occupation</label>
                <input
                    type="text"
                    name="occupation"
                    id="occupation"
                    value="{{ old('occupation', $member->occupation) }}"
                    class="mt-1 w-full border rounded p-2"
                >
            </div>

            {{-- Joined Date --}}
            <div>
                <label for="joined_date" class="block text-sm font-medium text-gray-700">Joined Date</label>
                <input
                    type="date"
                    name="joined_date"
                    id="joined_date"
                    value="{{ old('joined_date', $member->joined_date->format('Y-m-d')) }}"
                    class="mt-1 w-full border rounded p-2"
                >
            </div>

            {{-- Share Amount --}}
            <div>
                <label for="share_amount" class="block text-sm font-medium text-gray-700">Share Amount</label>
                <input
                    type="number"
                    step="0.01"
                    name="share_amount"
                    id="share_amount"
                    value="{{ old('share_amount', $member->share_amount) }}"
                    class="mt-1 w-full border rounded p-2"
                >
            </div>

            {{-- Status --}}
            <div>
                <label for="status" class="block text-sm font-medium text-gray-700">Status</label>
                <select
                    name="status"
                    id="status"
                    class="mt-1 w-full border rounded p-2"
                >
                    <option value="active" {{ old('status', $member->status) == 'active' ? 'selected' : '' }}>Active</option>
                    <option value="inactive" {{ old('status', $member->status) == 'inactive' ? 'selected' : '' }}>Inactive</option>
                </select>
            </div>

            {{-- Employee Checkbox --}}
            <div class="flex items-center gap-2 mt-6">
                <input
                    type="checkbox"
                    name="is_employee"
                    id="is_employee"
                    value="1"
                    {{ old('is_employee', $member->is_employee) ? 'checked' : '' }}
                    class="h-4 w-4 text-blue-600 border-gray-300 rounded"
                >
                <label for="is_employee" class="text-sm font-medium text-gray-700">Employee</label>
            </div>

            {{-- Image Upload & Preview --}}
            <div class="md:col-span-2">
                <label for="image" class="block text-sm font-medium text-gray-700">Image</label>
                <input
                    type="file"
                    name="image"
                    id="image"
                    accept="image/*"
                    onchange="previewImage(event)"
                    class="mt-1 w-full border rounded p-2"
                >

                <div id="image-preview-container" class="mt-3">
                    @if($member->image)
                        <img
                            src="{{ asset('storage/' . $member->image) }}"
                            alt="Current Image"
                            class="w-32 h-32 rounded object-cover"
                            id="current-image"
                        >
                    @endif
                    <img
                        id="image-preview"
                        class="w-32 h-32 rounded object-cover hidden"
                        alt="Preview"
                    >
                </div>
            </div>

            {{-- Submit --}}
            <div class="md:col-span-2">
                <button
                    type="submit"
                    class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded"
                >
                    Update Member
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    function previewImage(event) {
        const file = event.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const preview = document.getElementById('image-preview');
                preview.src = e.target.result;
                preview.classList.remove('hidden');
                // Hide current image if exists
                const current = document.getElementById('current-image');
                if (current) current.style.display = 'none';
            }
            reader.readAsDataURL(file);
        }
    }
</script>
@endpush

</x-layouts::app>