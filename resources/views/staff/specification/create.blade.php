@extends('templates.admin')

@section('content')
    <div class="p-4">
        <div class="flex justify-between m-5">
            <h3 class="font-bold text-4xl">Buat Specification Baru</h3>
        </div>
        <div class="border rounded-lg w-full p-6">
            <form method="POST" action="{{ route('staff.specifications.store') }}" class="w-full">
                @csrf

                <div class="space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="store_id" class="block mb-2 text-sm font-medium text-gray-700">Toko (Store):</label>
                            <select id="store_id" name="store_id"
                                class="block w-full px-3 py-2.5 bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-base focus:ring-brand focus:border-brand shadow-xs placeholder:text-body @error('store_id')border-red-500 @enderror">
                                <option value="" selected disabled>Pilih Toko</option>
                                @foreach ($stores as $store)
                                <option value="{{ $store['id'] }}">{{ $store['name'] }}</option>
                                        {{ $store['name'] }}
                                    </option>
                                @endforeach
                            </select>
                            @error('store_id') <small class="text-red-500 block mt-1">{{ $message }}</small> @enderror
                        </div>

                        <div>
                            <label for="product_id" class="block mb-2 text-sm font-medium text-gray-700">Produk:</label>
                            <select id="product_id" name="product_id"
                                class="block w-full px-3 py-2.5 bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-base focus:ring-brand focus:border-brand shadow-xs placeholder:text-body @error('store_id')border-red-500 @enderror @error('product_id')border-red-500 @enderror">
                                <option value="" selected disabled>Pilih Produk</option>
                                @foreach ($products as $product)
                                <option value="{{ $product['id'] }}">{{ $product['name'] }}</option>
                                @endforeach
                            </select>
                            @error('product_id') <small class="text-red-500 block mt-1">{{ $message }}</small> @enderror
                        </div>
                    </div>

                    <div class="w-full">
                        <label for="price" class="block mb-2 text-sm font-medium text-gray-700">Harga:</label>
                        <input type="number" name="price" id="price" value="{{ old('price') }}"
                            class="w-full bg-neutral-secondary-medium border @error('price')border-red-500 @else border-default-medium @enderror text-heading text-sm rounded-base focus:ring-brand focus:border-brand block px-3 py-2.5 shadow-xs placeholder:text-body"
                            placeholder="Masukkan Harga (cth: 15000000)" />
                        @error('price') <small class="text-red-500 block mt-1">{{ $message }}</small> @enderror
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 border p-4 rounded-lg bg-gray-50">

                        <div>
                            <label class="block mb-2 text-sm font-bold text-gray-700">Warna:</label>
                            <div id="dynamic-colors" class="space-y-3">
                                <div class="flex space-x-2 color-input-set">
                                    <input type="text" name="color[]" placeholder="Warna (e.g., Hitam)"
                                        class="w-full bg-white border text-heading text-sm rounded-base focus:ring-brand focus:border-brand block px-3 py-2.5 shadow-xs placeholder:text-body">
                                </div>
                            </div>
                            <div class="mt-3 flex space-x-2">
                                <button type="button"
                                    class="px-3 py-1 bg-gray-100 text-gray-700 rounded-md hover:bg-gray-200"
                                    onclick="addColorInput()">
                                    + Tambah Warna
                                </button>
                                <button type="button" class="px-3 py-1 bg-red-100 text-red-700 rounded-md hover:bg-red-200"
                                    onclick="removeColorInput()">
                                    - Hapus Terakhir
                                </button>
                            </div>
                            @error('color.*') <small class="text-red-500 block mt-1">{{ $message }}</small> @enderror
                        </div>

                        <div>
                            <label class="block mb-2 text-sm font-bold text-gray-700">Kapasitas:</label>
                            <div id="dynamic-capacities" class="space-y-3">
                                <div class="flex space-x-2 capacity-input-set">
                                    <input type="text" name="capacity[]" placeholder="Kapasitas (e.g., 128GB)"
                                        class="w-full bg-white border text-heading text-sm rounded-base focus:ring-brand focus:border-brand block px-3 py-2.5 shadow-xs placeholder:text-body">
                                </div>
                            </div>
                            <div class="mt-3 flex space-x-2">
                                <button type="button"
                                    class="px-3 py-1 bg-gray-100 text-gray-700 rounded-md hover:bg-gray-200"
                                    onclick="addCapacityInput()">
                                    + Tambah Kapasitas
                                </button>
                                <button type="button" class="px-3 py-1 bg-red-100 text-red-700 rounded-md hover:bg-red-200"
                                    onclick="removeCapacityInput()">
                                    - Hapus Terakhir
                                </button>
                            </div>
                            @error('capacity.*') <small class="text-red-500 block mt-1">{{ $message }}</small> @enderror
                        </div>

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

@push('script')
    <script>
        const dynamicColors = document.getElementById('dynamic-colors');
        const dynamicCapacities = document.getElementById('dynamic-capacities');

        function addColorInput() {
            let content = `
                            <div class="flex space-x-2 color-input-set">
                                <input type="text" name="color[]" placeholder="Warna (e.g., Biru)" class="w-full bg-white border text-heading text-sm rounded-base focus:ring-brand focus:border-brand block px-3 py-2.5 shadow-xs placeholder:text-body">
                            </div>
                        `;
            dynamicColors.insertAdjacentHTML('beforeend', content);
        }

        function removeColorInput() {
            const colorSets = dynamicColors.querySelectorAll('.color-input-set');
            if (colorSets.length > 1) {
                dynamicColors.removeChild(colorSets[colorSets.length - 1]);
            } else {
                alert('Minimal harus ada satu input Warna.');
            }
        }

        function addCapacityInput() {
            let content = `
                            <div class="flex space-x-2 capacity-input-set">
                                <input type="text" name="capacity[]" placeholder="Kapasitas (e.g., 256GB)" class="w-full bg-white border text-heading text-sm rounded-base focus:ring-brand focus:border-brand block px-3 py-2.5 shadow-xs placeholder:text-body">
                            </div>
                        `;
            dynamicCapacities.insertAdjacentHTML('beforeend', content);
        }

        function removeCapacityInput() {
            const capacitySets = dynamicCapacities.querySelectorAll('.capacity-input-set');
            if (capacitySets.length > 1) {
                dynamicCapacities.removeChild(capacitySets[capacitySets.length - 1]);
            } else {
                alert('Minimal harus ada satu input Kapasitas.');
            }
        }
    </script>
@endpush