@extends('includePage')

@section('content')

<div class="max-w-4xl mx-auto">
    <!-- Page Header -->
    <div class="mb-8">
        <h2 class="text-3xl font-bold text-slate-800 mb-2">Edit Role</h2>
        <p class="text-slate-600">Update the role information below.</p>
    </div>

    <!-- Card Container -->
    <div class="bg-white rounded-2xl shadow-lg border border-slate-200 p-8">

        @if ($errors->any())
            <div class="mb-6 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg">
                <strong class="block mb-2">Errors:</strong>
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('roles.update', $role) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            <!-- Role Information Section -->
            <div class="border-b border-slate-200 pb-6">
                <h3 class="text-lg font-semibold text-slate-800 mb-4">Role Information</h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Name -->
                    <div>
                        <label for="name" class="block text-sm font-semibold text-slate-700 mb-2">Role Name *</label>
                        <input type="text" id="name" name="name" value="{{ old('name', $role->name) }}"
                            class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition @error('name') border-red-500 @enderror"
                            placeholder="e.g., Admin, Doctor, Nurse" required>
                        @error('name')
                            <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Slug -->
                    <div>
                        <label for="slug" class="block text-sm font-semibold text-slate-700 mb-2">Role Slug *</label>
                        <input type="text" id="slug" name="slug" value="{{ old('slug', $role->slug) }}"
                            class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition @error('slug') border-red-500 @enderror"
                            placeholder="e.g., admin, doctor, nurse" required>
                        @error('slug')
                            <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                        @enderror
                        <p class="text-xs text-slate-500 mt-1">Slug should be lowercase with hyphens (e.g., senior-doctor)</p>
                    </div>
                </div>
            </div>

            <div class="border-b border-slate-200 pb-6">
                <h3 class="text-lg font-semibold text-slate-800 mb-4">Module Permissions</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                    @foreach ($permissions as $permission)
                        <label class="flex items-start gap-3 rounded-lg border border-slate-200 p-3">
                            <input type="checkbox" name="permission_ids[]" value="{{ $permission->id }}"
                                @checked(in_array($permission->id, old('permission_ids', $role->permissions->pluck('id')->all())))>
                            <span>
                                <span class="block text-sm font-medium text-slate-800">{{ $permission->name }}</span>
                                <span class="block text-xs text-slate-500">{{ $permission->module }}</span>
                            </span>
                        </label>
                    @endforeach
                </div>
                @error('permission_ids')
                    <span class="text-red-500 text-sm mt-2">{{ $message }}</span>
                @enderror
            </div>

            <!-- Form Actions -->
            <div class="flex items-center justify-between pt-6">
                <a href="{{ route('roles.index') }}" class="bg-slate-500 text-white font-semibold py-2 px-6 rounded-lg hover:bg-slate-600 transition">
                    Cancel
                </a>
                <button type="submit" class="bg-gradient-to-r from-blue-500 to-blue-600 text-white font-semibold py-2 px-6 rounded-lg hover:shadow-lg transform hover:-translate-y-0.5 transition duration-200">
                    Update Role
                </button>
            </div>
        </form>
    </div>
</div>

@endsection