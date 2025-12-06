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




@endsection