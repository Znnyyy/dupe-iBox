@extends('templates.user')

@section('content')
    @if (Session::get('success'))
        <div id="alert-success"
            class="flex items-start h-12 px-5 sm:items-center justify-between gap-3 mb-4 text-green-700 bg-green-100 border border-green-300"
            role="alert">

            <div class="flex flex-row items-center gap-3">
                <i class="bi bi-info-circle text-lg"></i>
                <div class="text-md">
                    {{ Session::get('success') }}
                    <b>Selamat Datang, {{ Auth::user()->name }}</b>
                </div>
            </div>

            <button type="button" class="ml-auto text-green-700 hover:text-green-900 hover:bg-green-200 rounded p-1 transition"
                data-dismiss-target="#alert-success" aria-label="Close">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>
    @endif
    @if (Session::get('logout'))
        <div id="alert-error"
            class="flex items-start h-12 px-5 sm:items-center justify-between gap-3 mb-4 text-red-700 bg-red-100 border border-red-300"
            role="alert">

            <div class="flex flex-row items-center gap-3">
                <i class="bi bi-info-circle text-lg"></i>
                <div class="text-md">
                    {{ Session::get('logout') }}
                </div>
            </div>

            <button type="button" class="ml-auto text-red-700 hover:text-red-900 hover:bg-red-200 rounded p-1 transition"
                data-dismiss-target="#alert-error" aria-label="Close">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>
    @endif


    <div id="default-carousel" class="relative w-full z-0" data-carousel="slide">
        <!-- Carousel wrapper -->
        <div class="relative h-56 overflow-hidden md:h-96">
            <!-- Item 1 -->
            <div class="w-full flex justify-center bg-[#FFFFFF] duration-700 ease-in-out" data-carousel-item>
                <div class="relative">
                    <img class="h-[406px]" src="{{ asset('image/carousel/image.png') }}" alt="">
                </div>
            </div>
            <!-- Item 2 -->
            <div class="w-full flex justify-center bg-[#F6F5F8] duration-700 ease-in-out" data-carousel-item>
                <div class="relative">
                    <img class="h-[406px]" src="{{ asset('image/carousel/image1.png') }}" alt="">
                </div>
            </div>
            <!-- Item 3 -->
            <div class="w-full flex justify-center bg-[#F6F5F8] duration-700 ease-in-out" data-carousel-item>
                <div class="relative">
                    <img class="h-[406px]" src="{{ asset('image/carousel/image2.png') }}" alt="">
                </div>
            </div>
            <!-- Item 4 -->
            <div class="w-full flex justify-center bg-[#EBEDEE] duration-700 ease-in-out" data-carousel-item>
                <div class="relative">
                    <img class="h-[406px]" src="{{ asset('image/carousel/image3.png') }}" alt="">
                </div>
            </div>
            <!-- Item 5 -->
            <div class="w-full flex justify-center bg-[#000000] duration-700 ease-in-out" data-carousel-item>
                <div class="relative">
                    <img class="h-[406px]" src="{{ asset('image/carousel/image4.png') }}" alt="">
                </div>
            </div>
        </div>
        <!-- Slider indicators -->
        <div class="absolute z-30 bottom-[25px] right-172 -translate-x-1/2 translate-y-[12.5px] md:translate-y-6
             flex items-center justify-center gap-3.5 md:gap-4
             bg-white shadow-lg
             px-[39px] h-[25px] rounded-full
             md:px-6 md:h-12 md:rounded-4xl">
            <button type="button" class="w-3 h-3 rounded-base" aria-current="true" aria-label="Slide 1"
                data-carousel-slide-to="0"></button>
            <button type="button" class="w-3 h-3 rounded-base" aria-current="false" aria-label="Slide 2"
                data-carousel-slide-to="1"></button>
            <button type="button" class="w-3 h-3 rounded-base" aria-current="false" aria-label="Slide 3"
                data-carousel-slide-to="2"></button>
            <button type="button" class="w-3 h-3 rounded-base" aria-current="false" aria-label="Slide 4"
                data-carousel-slide-to="3"></button>
            <button type="button" class="w-3 h-3 rounded-base" aria-current="false" aria-label="Slide 5"
                data-carousel-slide-to="4"></button>
        </div>
    </div>

    <div class="mx-auto mt-9 max-w-[1220px]">
        <div class="flex flex-col gap-5">
            <div>
                <h1 class="text-[32px] font-medium">Produk terbaru Apple.</h1>
            </div>

            <div class="flex flex-row gap-5">
                @foreach ($products as $item)
                    <a href="{{ route('product.details', $item['id']) }}"
                        class="block max-w-sm rounded-2xl shadow-md bg-white">
                        <div class="py-5 px-9 relative">
                            <div class="flex justify-center items-center h-48">
                                <img src="{{ asset('storage/' . $item['image']) }}"
                                    alt="{{ $item['name'] }}" class="object-contain max-h-full max-w-full">
                            </div>

                            <div class="pt-4 text-center">
                                <p class="text-2xl font-bold text-gray-900 mb-1">{{ $item['name'] }}</p>

                                <p class="text-sm text-gray-500 mt-2">Cek Harga Sekarang</p>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </div>

        <footer class="mt-20">
        <div class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8">

                <div class="col-span-2 md:col-span-1">
                    <h3 class="text-xl font-bold mb-3">iBox</h3>
                    <p class="text-sm text-gray-400">
                        Official Apple Premium Reseller. Kunjungi toko kami atau beli secara online.
                    </p>
                </div>

                <div>
                    <h4 class="text-lg font-semibold mb-3">Layanan Pelanggan</h4>
                    <ul class="space-y-2 text-sm">
                        <li><a href="#" class="text-gray-400 hover:text-white transition duration-200">Hubungi Kami</a>
                        </li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition duration-200">FAQ</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition duration-200">Garansi &
                                Pengembalian</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition duration-200">Cara Belanja</a>
                        </li>
                    </ul>
                </div>

                <div>
                    <h4 class="text-lg font-semibold mb-3">Tentang iBox</h4>
                    <ul class="space-y-2 text-sm">
                        <li><a href="#" class="text-gray-400 hover:text-white transition duration-200">Tentang Kami</a>
                        </li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition duration-200">Lokasi Toko</a>
                        </li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition duration-200">Karir</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition duration-200">Syarat &
                                Ketentuan</a></li>
                    </ul>
                </div>
            </div>

            <div class="border-t border-gray-700 mt-8 pt-6">
                <p class="text-center text-sm text-gray-400">
                    &copy; 2025 iBox. All rights reserved. Powered by Erajaya Group.
                </p>
            </div>
        </div>
    </footer>
@endsection