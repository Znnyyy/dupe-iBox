@extends('templates.admin')

@section('content')
<div class="p-4">
    <div class="flex justify-between m-5">
        <h3 class="font-bold text-4xl">Edit Promo</h3>
    </div>

    <div class="border rounded-lg w-full p-6">
        <form method="POST" action="{{ route('staff.promos.update', ['id' => $promos['id']]) }}" class="w-full">
            @csrf
            @method('PUT')

            <div class="space-y-6">
                <div class="w-full">
                    <label for="promo_code" class="block mb-2 text-sm font-medium text-gray-700">Kode Promo:</label>
                    <input type="text" name="promo_code" id="promo_code" value="{{ $promos['promo_code'] }}" class="w-full px-3 py-2.5 border rounded-base" />
                    @error('promo_code') <small class="text-red-500 block mt-1">{{ $message }}</small> @enderror
                </div>

                <div class="w-full">
                    <label for="type" class="block mb-2 text-sm font-medium text-gray-700">Tipe Promo:</label>
                    <select name="type" id="type" class="w-full px-3 py-2.5 border rounded-base">
                        <option value="percent" {{ $promos['type'] == 'percent' ? 'selected' : '' }}>Persen (%)</option>
                        <option value="rupiah" {{ $promos['type'] == 'rupiah' ? 'selected' : '' }}>Rupiah (Rp)</option>
                    </select>
                    @error('type') <small class="text-red-500 block mt-1">{{ $message }}</small> @enderror
                </div>

                <div class="w-full">
                    <label for="discount" class="block mb-2 text-sm font-medium text-gray-700">Jumlah Potongan:</label>
                    <input type="number" name="discount" id="discount" value="{{ old('discount', $promos->discount) }}" class="w-full px-3 py-2.5 border rounded-base" />
                    @error('discount') <small class="text-red-500 block mt-1">{{ $message }}</small> @enderror
                </div>

                <div class="mt-6">
                    <button type="submit" class="bg-blue-600 text-white font-medium h-[52px] rounded-base px-6">Simpan</button>
                    <a href="{{ route('staff.promos.index') }}" class="ml-3 inline-block align-middle text-sm text-gray-600">Batal</a>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection