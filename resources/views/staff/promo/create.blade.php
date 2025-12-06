@extends('templates.admin')

@section('content')
    <div class="p-4">
        <div class="flex justify-between m-5">
            <h3 class="font-bold text-4xl">Buat Promo</h3>
        </div>

        <div class="border rounded-lg w-full p-6">
            <form method="POST" action="{{ route('staff.promos.store')}}" class="w-full">
                @csrf

                <div class="space-y-6">

                    <div class="w-full">
                        <label for="promo_code" class="block mb-2 text-sm font-medium text-gray-700">Kode Promo:</label>
                        <input type="text" name="promo_code" id="promo_code" value="{{ old('promo_code') }}" class="w-full bg-neutral-secondary-medium border text-heading text-sm rounded-base focus:ring-brand focus:border-brand block px-3 py-2.5 shadow-xs placeholder:text-body
                                @error('promo_code')border-red-500 @enderror"
                            placeholder="Masukkan Kode Promo (cth: DISKON10)" />
                        @error('promo_code')
                            <small class="text-red-500 block mt-1">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="w-full">
                        <label for="type" class="block mb-2 text-sm font-medium text-gray-700">Tipe Promo:</label>
                        <select name="type" id="type" class="w-full bg-neutral-secondary-medium border text-heading text-sm rounded-base focus:ring-brand focus:border-brand block px-3 py-2.5 shadow-xs placeholder:text-body
                                @error('type')border-red-500 @enderror">
                            <option value="" disabled selected>Pilih Tipe Promo</option>
                            <option value="percent" {{ old('type') == 'percent' ? 'selected' : '' }}>Persen (%)</option>
                            <option value="rupiah" {{ old('type') == 'rupiah' ? 'selected' : '' }}>Rupiah (Rp)</option>
                        </select>
                        @error('type')
                            <small class="text-red-500 block mt-1">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="w-full">
                        <label for="discount" class="block mb-2 text-sm font-medium text-gray-700">Jumlah Potongan:</label>
                        <input type="number" name="discount" id="discount" value="{{ old('discount') }}" class="w-full bg-neutral-secondary-medium border text-heading text-sm rounded-base focus:ring-brand focus:border-brand block px-3 py-2.5 shadow-xs placeholder:text-body
                                @error('discount')border-red-500 @enderror"
                            placeholder="Masukkan Jumlah Diskon (cth: 10 atau 5000)" />
                        @error('discount')
                            <small class="text-red-500 block mt-1">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="mt-6">
                        <button type="submit"
                            class="bg-blue-600 text-white font-medium h-[52px] rounded-base w-[108px] transition-all duration-300 cursor-pointer hover:bg-sky-500">Kirim</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection