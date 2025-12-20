@extends('templates.admin')

@section('content')
    <div class="p-4">
        <div class="flex justify-between m-5">
            <h3 class="font-bold text-4xl">Edit</h3>
        </div>

        <div class="border rounded-lg w-full p-6">
            <form method="POST" action="{{ route('admin.staffs.update', ['id' => $staffs['id']]) }}" class="w-full">
                @csrf
                @method('PUT')
                <div class="space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="w-full">
                            <label for="name" class="block mb-2 text-sm font-medium text-gray-700">Nama User:</label>
                            <input type="text" name="name" id="name" value="{{ $staffs['name'] }}" class="w-full bg-neutral-secondary-medium border text-heading text-sm rounded-base focus:ring-brand focus:border-brand block px-3 py-2.5 shadow-xs placeholder:text-body
                                @error('name')border-red-500 @enderror" placeholder="Masukkan Nama Lengkap" />
                            @error('name')
                                <small class="text-red-500 block mt-1">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="w-full">
                            <label for="email" class="block mb-2 text-sm font-medium text-gray-700">Email:</label>
                            <input type="email" name="email" id="email"value="{{ $staffs['email'] }}"  class="w-full bg-neutral-secondary-medium border text-heading text-sm rounded-base focus:ring-brand focus:border-brand block px-3 py-2.5 shadow-xs placeholder:text-body
                                 @error('email')border-red-500 @enderror" placeholder="Masukkan Alamat Email" />
                            @error('email')
                                <small class="text-red-500 block mt-1">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="w-full">
                            <label for="role" class="block mb-2 text-sm font-medium text-gray-700">Role:</label>
                            @if ($staffs['role'] == 'admin')
                                <input type="text" name="role" id="role" value="{{ $staffs['role'] }}" class="w-full bg-neutral-secondary-medium border text-gray-500 text-sm rounded-base focus:ring-brand focus:border-brand block px-3 py-2.5 shadow-xs placeholder:text-body"
                                    disabled />
                            @else
                                <select name="role" id="role" class="w-full bg-neutral-secondary-medium border text-heading text-sm rounded-base focus:ring-brand focus:border-brand block px-3 py-2.5 shadow-xs placeholder:text-body
                                    @error('role')border-red-500 @enderror">
                                    <option value="user" {{ $staffs['role'] == 'user' ? 'selected' : '' }}>User</option>
                                    <option value="staff" {{ $staffs['role'] == 'staffs' ? 'selected' : '' }}>Staff</option>
                                </select>
                                @error('role')
                                    <small class="text-red-500 block mt-1">{{ $message }}</small>
                                @enderror
                            @endif
                        </div>

                        <div class="w-full">
                            <label for="password" class="block mb-2 text-sm font-medium text-gray-700">Password:</label>
                            <input type="password" name="password" id="password" class="w-full bg-neutral-secondary-medium border text-heading text-sm rounded-base focus:ring-brand focus:border-brand block px-3 py-2.5 shadow-xs placeholder:text-body
                                @error('password')border-red-500 @enderror" placeholder="Masukkan Password" />
                            @error('password')
                                <small class="text-red-500 block mt-1">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>

                    <div class="w-full">
                        <label for="address" class="block mb-2 text-sm font-medium text-gray-700">Alamat:</label>
                        <textarea name="address" id="address" rows="3" class="w-full bg-neutral-secondary-medium border text-heading text-sm rounded-base focus:ring-brand focus:border-brand block px-3 py-2.5 shadow-xs placeholder:text-body
                            @error('address')border-red-500 @enderror"
                            placeholder="Masukkan Alamat Lengkap">{{ $staffs['address'] }}</textarea>
                        @error('address')
                            <small class="text-red-500 block mt-1">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="mt-6">
                        <button type="submit"
                            class="px-4 py-2 bg-blue-600 text-white font-medium rounded-lg hover:bg-blue-700 w-full md:w-auto">
                            Kirim
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection