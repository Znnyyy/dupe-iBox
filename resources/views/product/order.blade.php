<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>iBox</title>
    @vite('resources/css/app.css')
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link href="https://fonts.cdnfonts.com/css/sf-pro-display" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"
        integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
</head>

<body class="bg-gray-50 min-h-screen">
    <div class="max-w-[1220px] mx-auto p-6 md:p-10 bg-white shadow-lg">

        <header class="flex items-center justify-between mb-10 border-b pb-4">
            <div class="flex flex-row gap-4 items-center justify-center">
                <div class="m-0.5">
                    <img src="{{ asset('image/logo.svg') }}" alt="">
                </div>
            </div>
            <h1 class="text-lg text-red-600 font-extralight">*</h1>
        </header>

        <div class="flex flex-col gap-5">
            @php
                $subtotal = $subtotal ?? 0;
                $discount = $discount ?? 0;
                $total_amount = isset($order) && isset($order->total_amount) ? $order->total_amount : ($checkOut->total_price ?? 0);
            @endphp

            {{-- Bagian Kiri: Detail Pesanan --}}
            <div class="p-5 bg-gray-100 rounded-lg">
                <h2 class="text-xl font-bold mb-4">Pesanan #{{ $checkOut->id }}</h2>
                <p class="text-gray-600 mb-4">Pesanan Anda telah berhasil dibuat. <span class="text-red-500">Silakan
                        selesaikan pembayaran.</span>
                </p>
            </div>

            <div class="border-t">
                <div class="flex justify-between font text-lg py-4">
                    <h2 class="text-2xl font-semibold mb-4">Total Pembayaran</h2>
                    <h2 class="text-2xl font-semibold mb-4">Rp.
                        {{ number_format($totalPayment ?? ($checkOut->total_price ?? 0), 0, ',', '.') }}
                    </h2>
                </div>

                <div class="mt-6 text-center">
                    <form action="{{ route('checkouts.payment.status', $checkOut->id) }}" method="POST">
                        @method('PATCH')
                        @csrf
                        <button
                            class="bg-[#0071E3] text-white font-semibold py-3 px-10 rounded-full transition-colors duration-300 hover:bg-blue-700">
                            Bayar Sekarang
                        </button>
                    </form>
                </div>
            </div>

        </div>

    </div>
</body>

</html>