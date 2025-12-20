@extends('templates.admin')

@section('content')
<div class="p-4">
    <div class="flex justify-between m-5">
        <h3 class="font-bold text-4xl">Edit Specification</h3>
    </div>

    <div class="border rounded-lg w-full p-6">
        <form method="POST" action="{{ route('staff.specifications.update', ['id' => $specification-['id']]) }}" class="w-full">
            @csrf
            @method('PUT')

            <div class="space-y-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="store_id" class="block mb-2 text-sm font-medium text-gray-700">Toko (Store):</label>
                        <select id="store_id" name="store_id" class="block w-full px-3 py-2.5 border rounded-base">
                            <option value="" disabled>Pilih Toko</option>
                            @foreach ($stores as $store)
                                <option value="{{ $store['id'] }}" {{ $specification['store_id'] == $store-['id'] ? 'selected' : '' }}>
                                    {{ $store['name'] }}
                                </option>
                            @endforeach
                        </select>
                        @error('store_id') <small class="text-red-500 block mt-1">{{ $message }}</small> @enderror
                    </div>

                    <div>
                        <label for="product_id" class="block mb-2 text-sm font-medium text-gray-700">Produk:</label>
                        <select id="product_id" name="product_id" class="block w-full px-3 py-2.5 border rounded-base">
                            <option value="" disabled>Pilih Produk</option>
                            @foreach ($products as $product)
                                <option value="{{ $product['id'] }}" {{ $specification['product_id'] == $product['id'] ? 'selected' : '' }}>
                                    {{ $product['name'] }}
                                </option>
                            @endforeach
                        </select>
                        @error('product_id') <small class="text-red-500 block mt-1">{{ $message }}</small> @enderror
                    </div>
                </div>

                <div class="w-full">
                    <label for="price" class="block mb-2 text-sm font-medium text-gray-700">Harga:</label>
                    <input type="number" name="price" id="price" value="{{ old('price', $specification->price) }}" class="w-full px-3 py-2.5 border rounded-base" />
                    @error('price') <small class="text-red-500 block mt-1">{{ $message }}</small> @enderror
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 border p-4 rounded-lg bg-gray-50">
                    <div>
                        <label class="block mb-2 text-sm font-bold text-gray-700">Warna:</label>
                        <div id="dynamic-colors" class="space-y-3">
                            @php $colors = old('color', $specification->color ?? []) @endphp
                            @if(count($colors) == 0) @php $colors = [''] @endphp @endif
                            @foreach($colors as $c)
                            <div class="flex space-x-2 color-input-set">
                                <input type="text" name="color[]" value="{{ $c }}" class="w-full px-3 py-2.5 border rounded-base" />
                            </div>
                            @endforeach
                        </div>
                        <div class="mt-3 flex space-x-2">
                            <button type="button" onclick="addColorInput()" class="px-3 py-1 bg-gray-100 rounded-md">+ Tambah Warna</button>
                            <button type="button" onclick="removeColorInput()" class="px-3 py-1 bg-red-100 rounded-md">- Hapus Terakhir</button>
                        </div>
                    </div>

                    <div>
                        <label class="block mb-2 text-sm font-bold text-gray-700">Kapasitas:</label>
                        <div id="dynamic-capacities" class="space-y-3">
                            @php $caps = old('capacity', $specification->capacity ?? []) @endphp
                            @if(count($caps) == 0) @php $caps = [''] @endphp @endif
                            @foreach($caps as $cap)
                            <div class="flex space-x-2 capacity-input-set">
                                <input type="text" name="capacity[]" value="{{ $cap }}" class="w-full px-3 py-2.5 border rounded-base" />
                            </div>
                            @endforeach
                        </div>
                        <div class="mt-3 flex space-x-2">
                            <button type="button" onclick="addCapacityInput()" class="px-3 py-1 bg-gray-100 rounded-md">+ Tambah Kapasitas</button>
                            <button type="button" onclick="removeCapacityInput()" class="px-3 py-1 bg-red-100 rounded-md">- Hapus Terakhir</button>
                        </div>
                    </div>
                </div>

                <div class="mt-6">
                    <button type="submit" class="bg-blue-600 text-white font-medium h-[52px] rounded-base px-6">Simpan</button>
                    <a href="{{ route('staff.specifications.index') }}" class="ml-3 inline-block align-middle text-sm text-gray-600">Batal</a>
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
        let content = `<div class="flex space-x-2 color-input-set"><input type="text" name="color[]" class="w-full px-3 py-2.5 border rounded-base" /></div>`;
        dynamicColors.insertAdjacentHTML('beforeend', content);
    }
    function removeColorInput() {
        const c = dynamicColors.querySelectorAll('.color-input-set');
        if (c.length > 1) 
            dynamicColors.removeChild(c[c.length-1]); 
        else 
            alert('Minimal 1 warna');
    }
    function addCapacityInput() {
        let content = `<div class="flex space-x-2 capacity-input-set"><input type="text" name="capacity[]" class="w-full px-3 py-2.5 border rounded-base" /></div>`;
        dynamicCapacities.insertAdjacentHTML('beforeend', content);
    }
    function removeCapacityInput() {
        const c = dynamicCapacities.querySelectorAll('.capacity-input-set');
        if (c.length > 1) 
            dynamicCapacities.removeChild(c[c.length-1]); 
        else 
            alert('Minimal 1 kapasitas');
    }
</script>
@endpush