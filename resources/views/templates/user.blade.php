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
</head>

<body>
    <div class="flex flex-col items-center justify-center xs:box-content xl:box-border bg-white border-b-[0.5px] 
        border-b-gray-300 xs:py-0 xl:py-9 xs:h-[120px] xl:h-40 z-50 transition-all duration-300">
        <div class="flex flex-col gap-7 items-start justify-start bg-white w-full xl:max-w-[1220px] mx-auto">

            <!-- Top Section -->
            <div class="flex flex-row items-center justify-between w-full">
                <!-- Logo -->
                <a href="/" class="logo-link">
                    <div class="flex flex-row gap-4 items-center justify-center">
                        <div class="m-0.5">
                            <img src="{{ asset('image/logo.svg') }}" alt="">
                        </div>
                    </div>
                </a>

                <!-- Search Bar -->
                <div class="flex flex-row items-start justify-start relative xl:w-[450px] xs:py-2 lg:py-0">
                    <!-- Search Icon -->
                    <div class="flex flex-row items-start justify-start absolute translate-y-1 left-4" tabindex="-1">
                        <i class="bi bi-search text-gray-20"></i>
                    </div>

                    <!-- Search Input -->
                    <input type="search" class="search-input-custom rounded-full w-full transition-all duration-30"
                        placeholder="Cari produk" data-testid="qa-searchfield" aria-label="Search" value="">
                </div>

                <!-- User Actions -->
                <div class="flex flex-row items-center justify-start gap-4">
                    @if (Auth::check())
                        <a href="{{ route('logout') }}"
                            class="account-btn transition-all duration-300 cursor-pointer hover:scale-125">
                            <i class="bi bi-person" style="font-size: 1.50rem;"></i>
                        </a>
                    @else
                        <a href="{{ route('login') }}"
                            class="account-btn transition-all duration-300 cursor-pointer hover:scale-[1.1]">
                            <i class="bi bi-person" style="font-size: 1.50rem;"></i>
                        </a>
                    @endif

                    <div class="cart-wrapper">
                        <button class="cart-btn">
                            <i class="bi bi-bag" style="font-size: 1.25rem"></i>
                        </button>
                        <div class="cart-panel">
                            <!-- Cart Content -->
                        </div>
                    </div>
                </div>
            </div>

            <!-- Navigation -->
            <div class="flex flex-row items-center justify-between w-full">
                <ul class="flex flex-row items-center justify-between w-full text-zinc-600">
                    <li class="relative">
                        <button type="button" aria-controls="dropdown-mac"
                            class="transition-all duration-300 hover:underline focus:underline underline-offset-4 "
                            data-collapse-toggle="dropdown-mac">Mac</button>

                        <ul id="dropdown-mac"
                            class="absolute z-10 hidden py-2 space-y-2 top-full left-0 bg-white border border-gray-200 min-w-[200px] p-2">
                            @foreach ($products as $key => $item)
                                <li>
                                    <a href="{{ route('product.details', $item['id']) }}"
                                        class="pl-3 flex items-center px-2 py-1.5 text-body rounded-base transition-all duration-300 hover:underline underline-offset-4 decoration-2">{{ $item['name'] }}</a>
                                </li>
                            @endforeach
                        </ul>
                    </li>

                    <li>
                        <button>iPad</button>
                    </li>

                    <li>
                        <button>iPhone</button>
                    </li>

                    <li>
                        <button>Watch</button>
                    </li>

                    <li>
                        <button>Music</button>
                    </li>

                    <li>
                        <button>Aksesori</button>
                    </li>

                    <li>
                        <button>Layanan</button>
                    </li>

                    <li>
                        <button>Event & Promo</button>
                    </li>

                    <li>
                        <div class="nav-divider text-gray-700">|</div>
                    </li>

                    <li>
                        <button>Toko</button>
                    </li>

                    <li>
                        <button>Bisnis</button>
                    </li>

                    <li>
                        <button>Edukasi</button>
                    </li>
                </ul>
            </div>

        </div>
    </div>

    @yield('content')

    <!-- script -->
    <script src="https://cdn.jsdelivr.net/npm/flowbite@4.0.1/dist/flowbite.min.js"></script>
    @stack('script')
</body>

</html>