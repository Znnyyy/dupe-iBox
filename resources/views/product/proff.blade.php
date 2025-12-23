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
    <div class="min-h-screen bg-gray-50 py-10">
        <div class="max-w-4xl mx-auto px-4">

            <div class="bg-white rounded-2xl shadow-xl overflow-hidden p-6 md:p-10 text-center">
                <h2 class="text-2xl font-bold text-gray-800 mb-8">Bukti Pemesanan Product</h2>

                <div class="flex flex-wrap justify-center gap-8">
                    <div
                        class="relative w-full max-w-sm border-2 border-dashed border-gray-200 rounded-2xl p-6 bg-white hover:border-blue-300 transition-colors">

                        <div class="flex justify-between items-center mb-4">
                            <div class="text-left">
                                <span class="block text-xs text-gray-400 uppercase tracking-widest">Toko</span>
                                <p class="font-bold text-gray-800">
                                    {{  $checkOut->specification->store->name ?? 'N/A' }}
                                </p>
                            </div>
                            <div class="text-right">
                                <span
                                    class="px-3 py-1 bg-blue-100 text-blue-700 text-xs font-bold rounded-full uppercase">
                                    Toko
                                </span>
                            </div>
                        </div>

                        <div class="border-t border-gray-100 my-4"></div>

                        <div class="text-left space-y-4">
                            <div>
                                <span class="block text-xs text-gray-400 uppercase tracking-widest">Nama Barang</span>
                                <p class="text-lg font-bold text-gray-900 leading-tight">
                                    {{ $checkOut->specification->product->name ?? 'N/A' }}
                                </p>
                            </div>

                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <span class="block text-xs text-gray-400 uppercase tracking-widest">Harga</span>
                                    <p class="text-sm font-semibold text-gray-700">
                                        Rp {{ number_format($checkOut->specification ? $checkOut->specification->price : 0, 0, ',', '.') }}
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div
                            class="absolute -left-3 top-1/2 -translate-y-1/2 w-6 h-6 bg-gray-50 rounded-full border-r border-gray-200">
                        </div>
                        <div
                            class="absolute -right-3 top-1/2 -translate-y-1/2 w-6 h-6 bg-gray-50 rounded-full border-l border-gray-200">
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</body>

</html>