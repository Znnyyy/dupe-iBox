@extends('templates.admin')

@section('content')
    <div class="p-4">
        <div class="flex justify-between m-5">
            <h3 class="font-bold text-4xl">Edit Toko</h3>
        </div>

        <div class="border rounded-lg w-full p-6">
            <form method="POST" action="{{ route('admin.stores.update', ['id' => $stores['id']]) }}" class="w-full">
                @csrf
                @method('PUT') 

                <div class="space-y-6">

                    <div class="w-full">
                        <label for="name" class="block mb-2 text-sm font-medium text-gray-700">Nama Toko:</label>
                        <input type="text" name="name" id="name" value="{{ $stores['name'] }}" class="w-full bg-neutral-secondary-medium border text-heading text-sm rounded-base focus:ring-brand focus:border-brand block px-3 py-2.5 shadow-xs placeholder:text-body
                                @error('name')border-red-500 @enderror"
                            placeholder="Masukkan Nama Toko (cth: iBox Plaza Indonesia)" />
                        @error('name')
                            <small class="text-red-500 block mt-1">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="w-full">
                        <label for="location" class="block mb-2 text-sm font-medium text-gray-700">Lokasi Toko:</label>
                        <textarea name="location" id="location" rows="3" class="w-full bg-neutral-secondary-medium border text-heading text-sm rounded-base focus:ring-brand focus:border-brand block px-3 py-2.5 shadow-xs placeholder:text-body
                                @error('location')border-red-500 @enderror"
                            placeholder="Masukkan Alamat Lengkap Toko">{{ $stores['location'] }}</textarea>
                        @error('location')
                            <small class="text-red-500 block mt-1">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="mt-6">
                        <button type="submit"
                            class="bg-blue-600 text-white font-medium h-[52px] rounded-base w-[180px] transition-all duration-300 cursor-pointer hover:bg-sky-500">Simpan Perubahan</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection