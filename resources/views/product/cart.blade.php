@extends('templates.user')

@section('content')
    <div class="mx-auto mt-9 max-w-[1220px]">
        <h1 class="text-[2.5rem] font-bold mb-8">Keranjang Belanja Anda</h1>

        <div id="cart-items-container" class="flex flex-col gap-6">

            @php
                $cartItems = session()->get('cart', []);
                $totalPrice = 0;
            @endphp

            @if ($cartItems == null)
                <p class="text-gray-500 text-lg">Keranjang Anda masih kosong.</p>
            @else
                @foreach ($cartItems as $itemId => $item)
                    @php
                        $totalPrice += $item['price'] * $item['quantity'];
                    @endphp
                    <div id="cart-item-{{ $itemId }}" class="flex border p-4 rounded-lg shadow-sm bg-white items-center">
                        <img src="{{ asset('storage/' . $item['image']) }}" alt="{{ $item['product_name'] }}"
                            class="w-24 h-24 object-contain mr-6">

                        <div class="grow">
                            <h2 class="text-xl font-semibold">{{ $item['product_name'] }}</h2>
                            <p class="text-gray-600 text-sm mb-2">Toko: {{ $item['store_name'] }}</p>
                            <p class="text-sm">Varian: {{ $item['color_name'] }} | {{ $item['capacity_name'] }}</p>
                        </div>

                        <div class="flex flex-col items-end space-y-2">
                            <span id="item-total-{{ $itemId }}" class="text-lg font-bold text-red-600">
                                Rp. {{ number_format($item['price'] * $item['quantity'], 0, ',', '.') }}
                            </span>
                            <div class="flex items-center border border-gray-400 rounded-md overflow-hidden">
                                <button class="w-8 h-8 flex items-center justify-center text-md"
                                    onclick="updateCartQuantity('{{ $itemId }}', 'decrement')">
                                    &minus;
                                </button>
                                <div id="quantity-display-{{ $itemId }}"
                                    class="w-10 h-8 flex items-center justify-center text-md border-x">
                                    {{ $item['quantity'] }}
                                </div>
                                <button class="w-8 h-8 flex items-center justify-center text-md"
                                    onclick="updateCartQuantity('{{ $itemId }}', 'increment')">
                                    &plus;
                                </button>
                            </div>
                            <button class="text-sm text-red-500 hover:text-red-700 mt-1"
                                onclick="removeItemFromCart('{{ $itemId }}')">
                                Hapus
                            </button>
                        </div>
                    </div>
                @endforeach
            @endif
        </div>
    </div>

    <div style="height: 150px;"></div>

    <div class="fixed bottom-0 left-0 right-0 border-t bg-gray-50 border-gray-200 shadow-lg z-50 p-4">

        <div class="mx-auto max-w-[1220px] flex flex-col">

            <div class="w-full mb-3">
                <select id="promo_id"
                    class="w-full form-select p-2 border rounded-lg focus:ring-[#0071E3] focus:border-[#0071E3] shadow-sm text-gray-700"
                    onchange="selectPromo()">
                    <option value="" disabled selected>Gunakan Promo</option>
                    @foreach ($promos as $promo)
                        <option value="{{ $promo['id'] }}" data-type="{{ $promo['type'] }}"
                            data-discount="{{ $promo['discount'] }}">
                            {{ $promo['promo_code'] }} -
                            {{ $promo['type'] == 'percent' ? $promo['discount'] . '%' : 'Rp. ' . number_format($promo['discount'], 0, ',', '.') }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="flex items-center justify-between">
                <div class="flex flex-col space-y-1 items-start">
                    <h2 class="text-md font-bold">Ringkasan Belanja</h2>
                    <div class="flex flex-col">

                        <span class="text-gray-600">Subtotal: Rp. {{ number_format($totalPrice, 0, ',', '.') }}</span>

                        <div class="flex flex-row items-center gap-2">
                            <h2 id="final-total" class="text-2xl font-semibold">
                                Rp. {{ number_format($totalPrice, 0, ',', '.') }}
                            </h2>
    
                            <span id="discount-display" class="text-red-500 font-semibold hidden">
                                
                            </span>
                        </div>
                    </div>
                </div>

                <div class="flex items-center gap-6">
                    <button id="btnCreateOrder"
                        class="bg-gray-400 text-white font-semibold py-3 px-8 rounded-full transition-colors duration-300 cursor-not-allowed">
                        Lanjut ke Pembayaran
                    </button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('script')
    <script>
        const btnCreateOrder = document.getElementById('btnCreateOrder');
        const cartItems = @json(session()->get('cart', []));

        const promosData = @json($promos);

        let initialPrice = {{ $totalPrice }};
        let finalPrice = initialPrice;

        function formatRupiah(number) {
            return 'Rp. ' + new Intl.NumberFormat('id-ID').format(number);
        }

        function calculateDiscount(total, promo) {
            if (!promo) {
                return 0;
            }

            let discountAmount = 0;
            let discountValue = parseFloat(promo.discount);

            if (promo.type === 'percent') {
                discountAmount = total * (discountValue / 100);
            } else if (promo.type === 'fixed') {
                discountAmount = discountValue;
            }

            return Math.min(discountAmount, total);
        }

        function selectPromo() {
            const selectElement = document.getElementById('promo_id');
            const selectedId = selectElement.value;
            const discountDisplay = document.getElementById('discount-display');
            const finalTotalElement = document.getElementById('final-total');

            finalPrice = initialPrice;
            discountDisplay.classList.add('hidden');

            if (selectedId) {
                const selectedPromo = promosData.find(p => p.id == selectedId);

                if (selectedPromo) {
                    const discount = calculateDiscount(initialPrice, selectedPromo);
                    finalPrice = initialPrice - discount;

                    discountDisplay.textContent = ' -' + formatRupiah(discount);
                    discountDisplay.classList.remove('hidden');
                }
            }

            finalTotalElement.textContent = formatRupiah(finalPrice);
        }

        function updateCartQuantity(itemId, action) {
            const url = '{{ route('user.cart.update-quantity', ['itemId' => ':itemId']) }}'.replace(':itemId', itemId);
            const quantityDisplay = document.getElementById(`quantity-display-${itemId}`);
            let currentQuantity = parseInt(quantityDisplay.innerText);

            let newQuantity = currentQuantity;
            if (action === 'increment') {
                newQuantity = currentQuantity + 1;
            } else if (action === 'decrement' && currentQuantity > 1) {
                newQuantity = currentQuantity - 1;
            } else {
                return;
            }

            const data = {
                new_quantity: newQuantity,
                _token: '{{ csrf_token() }}'
            };

            fetch(url, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify(data)
            })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        window.location.reload();
                    } else {
                        console.error("Gagal update kuantitas.");
                    }
                });
        }

        function removeItemFromCart(itemId) {
            if (!confirm("Apakah Anda yakin ingin menghapus produk ini dari keranjang?")) {
                return;
            }

            const url = '{{ route('user.cart.remove-item', ['itemId' => ':itemId']) }}'.replace(':itemId', itemId);
            const data = {
                _token: '{{ csrf_token() }}'
            };

            fetch(url, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify(data)
            })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        window.location.reload();
                    } else {
                        console.error("Gagal menghapus item.");
                    }
                });
        }

        function updateOrderButton() {
            const hasItems = Object.keys(cartItems).length > 0;

            if (hasItems) {
                btnCreateOrder.classList.remove('bg-gray-400', 'cursor-not-allowed');
                btnCreateOrder.classList.add('bg-[#0071E3]', 'hover:bg-blue-700', 'cursor-pointer');
                btnCreateOrder.style.pointerEvents = 'auto';
                btnCreateOrder.onclick = createOrder;
            } else {
                btnCreateOrder.classList.remove('bg-[#0071E3]', 'hover:bg-blue-700', 'cursor-pointer');
                btnCreateOrder.classList.add('bg-gray-400', 'cursor-not-allowed');
                btnCreateOrder.style.pointerEvents = 'none';
                btnCreateOrder.onclick = null;
            }
        }

        function createOrder() {
            const currentCartItems = cartItems;
            const userId = '{{ Auth::id() }}';

            const promoId = document.getElementById('promo_id').value;

            let finalTotalToSubmit = finalPrice;

            // If finalPrice is not numeric or zero, compute from cart items
            if (!finalTotalToSubmit || isNaN(finalTotalToSubmit) || finalTotalToSubmit <= 0) {
                finalTotalToSubmit = 0;
                Object.values(currentCartItems).forEach(ci => {
                    const price = parseFloat(ci.price) || 0;
                    const qty = parseInt(ci.quantity) || 0;
                    finalTotalToSubmit += price * qty;
                });
            }

            if (Object.keys(currentCartItems).length === 0) {
                alert('Keranjang belanja Anda kosong.');
                return;
            }

            if (!userId) {
                alert('Anda harus login untuk melanjutkan pembayaran.');
                return;
            }

            let data = {
                user_id: userId,
                cart_items: JSON.stringify(currentCartItems),
                total_price: finalTotalToSubmit,
                promo_id: promoId || null,
                _token: "{{ csrf_token() }}"
            }

            console.log('createOrder payload', data);

            $.ajax({
                url: "{{ route('checkouts.store') }}",
                method: "POST",
                data: data,
                success: function (response) {
                    let orderId = response.data.id;
                    window.location.href = "{{ route('checkouts.order', ['checkOutId' => ':checkOutId']) }}".replace(':checkOutId', orderId);
                },
                error: function (xhr, status, error) {
                    console.error("Gagal membuat Order:", xhr.responseText);
                    alert('Gagal membuat Order! Detail error di console browser.');
                }
            })
        }

        document.addEventListener('DOMContentLoaded', () => {
            updateOrderButton();
            selectPromo();
        });
    </script>
@endpush