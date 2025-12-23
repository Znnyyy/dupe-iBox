@extends('templates.user')

@section('content')
    <div class="mx-auto mt-9 max-w-[1220px]">
        <div class="flex flex-col gap-10">
            <div class="flex flex-row gap-12 items-start justify-center w-full">
                <div class="flex h-auto max-h-[564px] items-center justify-center mx-14 w-full mb-16 pt-16">
                    <img src="{{ asset('storage/' . $product['image']) }}" alt="">
                </div>

                <div class="flex flex-col gap-4 items-start justify-start size-full clipped:max-w-[398px]">
                    <div class="gap-2 items-start justify-start">
                        <h1 class="text-[2.25rem] font-medium">{{ $product['name'] }}</h1>
                    </div>

                    <div class="">
                        <span class="text-[1.5rem] font-medium text-black">Rp.
                            {{ number_format($specifications['price'], 0, ',', '.') }}</span>
                    </div>

                    <div class="flex flex-col w-full space-y-8">
                        <div class="flex flex-col gap-4 items-start justify-start">
                            <h2 class="text-[1.1rem] font-medium">Pilih Warna</h2>
                            <div class="flex flex-row gap-3">
                                @if(count($specifications->color) > 0)
                                    @foreach ($specifications->color as $index => $color)
                                        <button onclick="selectedColor('{{ $specifications->id }}', '{{ $index }}', this)"
                                            class="flex items-center justify-center outline outline-gray-400 rounded-md transition-all 
                                            duration-300 cursor-pointer hover:outline-[#0071E3] focus:outline-2 focus:outline-[#0071E3] px-5 py-2">
                                            {{ $color }}</button>
                                    @endforeach
                                @else
                                    <p class="text-gray-400">Tidak ada pilihan warna</p>
                                @endif
                            </div>
                        </div>

                        <div class="flex flex-col gap-4 items-start justify-start">
                            @if ($product['category'] == 'Watch')
                            <h2 class="text-[1.1rem] font-medium">Pilih Ukuran</h2>
                            @else
                            <h2 class="text-[1.1rem] font-medium">Pilih Kapasitas</h2>
                            @endif
                            <div class="flex flex-row gap-3">
                                @if(count($specifications->capacity) > 0)
                                    @foreach ($specifications->capacity as $index => $capacity)
                                        <button onclick="selectedCapacity('{{ $specifications->id }}', '{{ $index }}', this)"
                                            class="flex items-center justify-center outline outline-gray-400 rounded-md transition-all 
                                            duration-300 cursor-pointer hover:outline-[#0071E3] focus:outline-2 focus:outline-[#0071E3] px-5 py-2">
                                            {{ $capacity }}</button>
                                    @endforeach
                                @else
                                    <p class="text-gray-400">Tidak ada pilihan kapasitas</p>
                                @endif
                            </div>
                        </div>

                        <div class="flex flex-col gap-4 items-start justify-start">
                            <h2 class="text-[1.1rem] font-medium">Jumlah</h2>
                            <div class="flex items-center border border-gray-400 rounded-md overflow-hidden">
                                <button class="w-10 h-10 flex items-center justify-center text-xl"
                                    onclick="decrementQuantity()">
                                    &minus;
                                </button>

                                <div id="quantity-display" class="w-12 h-10 flex items-center justify-center text-lg">
                                    1
                                </div>

                                <button class="w-10 h-10 flex items-center justify-center text-xl"
                                    onclick="incrementQuantity()">
                                    &plus;
                                </button>
                            </div>
                        </div>
                        <hr>

                        <div class="flex flex-col gap-3 cursor-pointer w-full">
                            <h1 class="text-[1.7rem] font-medium">Deskripsi</h1>
                            <h2 class="text-[1.1rem]">{{ $product['description']}}</h2>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="fixed bottom-0 left-0 right-0 bg-gray-50 border-t h-[117px] border-gray-200 shadow-lg p-4 z-50">
        <div class="mx-auto max-w-[1220px] flex items-center justify-between mt-2.5">

            <div class="flex flex-col space-y-1 items-start">
                <span class="text-md text-gray-500">Pilih Toko:</span>

                <button id="select-store-button"
                    class="flex items-center gap-2 text-lg font-semibold text-[#0071E3] cursor-pointer hover:underline focus:outline-none">
                    <i class="bi bi-shop-window"></i>

                    <span id="selected-store-name">{{ $specifications['store']['name'] }}</span>
                </button>
            </div>

            <div class="flex flex-col space-y-1">
                <span class="text-md text-gray-500">Total harga:</span>
                <div class="text-right">
                    <span class="text-[1.5rem] font-semibold text-black">Rp.
                        {{ number_format($specifications['price'], 0, ',', '.') }}</span>
                </div>
            </div>

            <div class="flex items-center gap-6">
                <a href="javascript:void(0)" id="btnOrder"
                    class="bg-gray-400 text-white font-semibold py-3 px-8 rounded-full transition-colors duration-300 cursor-not-allowed"
                    style="pointer-events: none;"
                    onclick="addToCart()">
                    Tambah keranjang
                </a>
            </div>
        </div>
    </div>
@endsection

@push('script')
<script>
    let currentQuantity = 1;
    let selectedColorIndex = null;
    let selectedCapacityIndex = null;
    let lastClickedColor = null;
    let lastClickedCapacity = null;

    const btnOrder = document.getElementById('btnOrder');

    function toggleHighlight(currentElement, lastClickedElement) {
        if (lastClickedElement) {
            lastClickedElement.classList.remove('outline-2', 'outline-[#0071E3]');
            lastClickedElement.classList.add('outline-gray-400');
        }

        currentElement.classList.remove('outline-gray-400');
        currentElement.classList.add('outline-2', 'outline-[#0071E3]');

        return currentElement;
    }

    function updateQuantityDisplay() {
        document.getElementById('quantity-display').innerText = currentQuantity;
    }

    function incrementQuantity() {
        currentQuantity++;
        updateQuantityDisplay();
    }

    function decrementQuantity() {
        if (currentQuantity > 1) {
            currentQuantity--;
            updateQuantityDisplay();
        }
    }

    function updateAddToCartButtonState() {
        if (selectedColorIndex !== null && selectedCapacityIndex !== null) {
            btnOrder.classList.remove('bg-gray-400', 'cursor-not-allowed');
            btnOrder.classList.add('bg-[#0071E3]', 'hover:bg-blue-700', 'cursor-pointer');
            btnOrder.style.pointerEvents = 'auto';
        } else {
            btnOrder.classList.remove('bg-[#0071E3]', 'hover:bg-blue-700', 'cursor-pointer');
            btnOrder.classList.add('bg-gray-400', 'cursor-not-allowed');
            btnOrder.style.pointerEvents = 'none';
        }
    }

    function addToCart() {
    const specificationId = '{{ $specifications->id }}';
    const quantity = currentQuantity;
    
    const cartData = {
        specification_id: specificationId,
        color_index: selectedColorIndex,
        capacity_index: selectedCapacityIndex,
        quantity: quantity,
        _token: '{{ csrf_token() }}'
    };
    
    fetch('{{ route('cart.add') }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'X-Requested-With': 'XMLHttpRequest'
        },
        body: JSON.stringify(cartData)
    })
    .then(response => {
        if (response.status === 401|| response.redirected) {
            window.location.href = '{{ route('login') }}';
            return;
        }
        return response.json();
    })
    .then(data => {
        if (data && data.success) {
            window.location.href = '{{ route('cart.index') }}';
        }
    })
    .catch(error => {
        window.location.href = '{{ route('login') }}';
    });
}

    function selectedColor(specificationId, colorIndex, el) {
        selectedColorIndex = colorIndex;
        lastClickedColor = toggleHighlight(el, lastClickedColor);
        updateAddToCartButtonState();
    }

    function selectedCapacity(specificationId, capacityIndex, el) {
        selectedCapacityIndex = capacityIndex;
        lastClickedCapacity = toggleHighlight(el, lastClickedCapacity);
        updateAddToCartButtonState();
    }

    document.addEventListener('DOMContentLoaded', () => {
        updateQuantityDisplay();
        updateAddToCartButtonState();
    });
</script>
@endpush