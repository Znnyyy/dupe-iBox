<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>iBox</title>
    @vite('resources/css/app.css')
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link href="https://fonts.cdnfonts.com/css/sf-pro-display" rel="stylesheet">
</head>

<body>

    <button data-drawer-target="logo-sidebar" data-drawer-toggle="logo-sidebar" aria-controls="logo-sidebar"
        type="button"
        class="text-heading bg-transparent box-border border border-transparent hover:bg-neutral-secondary-medium focus:ring-4 focus:ring-neutral-tertiary font-medium leading-5 rounded-base ms-3 mt-3 text-sm p-2 focus:outline-none inline-flex sm:hidden">
        <span class="sr-only">Open sidebar</span>
        <svg class="w-6 h-6" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none"
            viewBox="0 0 24 24">
            <path stroke="currentColor" stroke-linecap="round" stroke-width="2" d="M5 7h14M5 12h14M5 17h10" />
        </svg>
    </button>

    <aside id="logo-sidebar"
        class="fixed top-0 left-0 z-40 w-64 h-full transition-transform -translate-x-full sm:translate-x-0 border"
        aria-label="Sidebar">
        <div class="h-full px-3 py-4">
            <a href="https://flowbite.com/" class="flex items-center ps-2.5 mb-5">
                <img src="{{ asset('image/logo.svg') }}" class="h-9 my-4" alt="" />
            </a>
            <ul class="space-y-2">
                <li>
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center px-2 py-1.5 text-body rounded-base hover:bg-neutral-tertiary">
                        <i class="bi bi-bar-chart-line" style="font-size: 1.25rem"></i>
                        <p class="ms-3">Dashboard</p>
                    </a>
                </li>
                @if (Auth::check() && Auth::user()->role == 'admin')
                    <li>
                        <button type="button"
                            class="flex items-center w-full justify-between px-2 py-1.5 text-body rounded-base hover:bg-neutral-tertiary hover:text-fg-brand group"
                            aria-controls="dropdown-stores" data-collapse-toggle="dropdown-stores">
                            <i class="bi bi-shop-window" style="font-size: 1.25rem"></i>
                            <span class="flex-1 ms-3 text-left rtl:text-right whitespace-nowrap">Stores</span>
                            <i class="bi bi-chevron-down"></i>
                        </button>
                        <ul id="dropdown-stores" class="hidden py-2 space-y-2">
                            <li>
                                <a href="{{ route('admin.stores.index') }}"
                                    class="pl-10 flex items-center px-2 py-1.5 text-body rounded-base hover:bg-neutral-tertiary hover:text-fg-brand group">Index</a>
                            </li>
                            <li>
                                <a href="{{ route('admin.stores.create') }}"
                                    class="pl-10 flex items-center px-2 py-1.5 text-body rounded-base hover:bg-neutral-tertiary hover:text-fg-brand group">Add
                                    Store</a>
                            </li>
                            <li>
                                <a href="#"
                                    class="pl-10 flex items-center px-2 py-1.5 text-body rounded-base hover:bg-neutral-tertiary hover:text-fg-brand group">Recycle
                                    Bin</a>
                            </li>
                        </ul>
                    </li>
                    <li>
                        <button type="button"
                            class="flex items-center w-full justify-between px-2 py-1.5 text-body rounded-base hover:bg-neutral-tertiary hover:text-fg-brand group"
                            aria-controls="dropdown-products" data-collapse-toggle="dropdown-products">
                            <i class="bi bi-cart" style="font-size: 1.25rem"></i>
                            <span class="flex-1 ms-3 text-left rtl:text-right whitespace-nowrap">Products</span>
                            <i class="bi bi-chevron-down"></i>
                        </button>
                        <ul id="dropdown-products" class="hidden py-2 space-y-2">
                            <li>
                                <a href="{{ route('admin.products.index') }}"
                                    class="pl-10 flex items-center px-2 py-1.5 text-body rounded-base hover:bg-neutral-tertiary hover:text-fg-brand group">Index</a>
                            </li>
                            <li>
                                <a href="{{ route('admin.products.create') }}"
                                    class="pl-10 flex items-center px-2 py-1.5 text-body rounded-base hover:bg-neutral-tertiary hover:text-fg-brand group">Add
                                    Product</a>
                            </li>
                            <li>
                                <a href="#"
                                    class="pl-10 flex items-center px-2 py-1.5 text-body rounded-base hover:bg-neutral-tertiary hover:text-fg-brand group">Recycle
                                    Bin</a>
                            </li>
                        </ul>
                    </li>
                    <li>
                        <button type="button"
                            class="flex items-center w-full justify-between px-2 py-1.5 text-body rounded-base hover:bg-neutral-tertiary hover:text-fg-brand group"
                            aria-controls="dropdown-users" data-collapse-toggle="dropdown-users">
                            <i class="bi bi-people" style="font-size: 1.25rem"></i>
                            <span class="flex-1 ms-3 text-left rtl:text-right whitespace-nowrap">Users</span>
                            <i class="bi bi-chevron-down"></i>
                        </button>
                        <ul id="dropdown-users" class="hidden py-2 space-y-2">
                            <li>
                                <a href="{{ route('admin.staffs.index') }}"
                                    class="pl-10 flex items-center px-2 py-1.5 text-body rounded-base hover:bg-neutral-tertiary hover:text-fg-brand group">Index</a>
                            </li>
                            <li>
                                <a href="{{ route('admin.staffs.create') }}"
                                    class="pl-10 flex items-center px-2 py-1.5 text-body rounded-base hover:bg-neutral-tertiary hover:text-fg-brand group">Add
                                    User</a>
                            </li>
                            <li>
                                <a href="#"
                                    class="pl-10 flex items-center px-2 py-1.5 text-body rounded-base hover:bg-neutral-tertiary hover:text-fg-brand group">Recycle
                                    Bin</a>
                            </li>
                        </ul>
                    </li>
                @else
                    <li>
                        <button type="button"
                            class="flex items-center w-full justify-between px-2 py-1.5 text-body rounded-base hover:bg-neutral-tertiary hover:text-fg-brand group"
                            aria-controls="dropdown-specific" data-collapse-toggle="dropdown-specific">
                            <i class="bi bi-collection" style="font-size: 1.25rem"></i>
                            <span class="flex-1 ms-3 text-left rtl:text-right whitespace-nowrap">Specification</span>
                            <i class="bi bi-chevron-down"></i>
                        </button>
                        <ul id="dropdown-specific" class="hidden py-2 space-y-2">
                            <li>
                                <a href="{{ route('staff.specifications.index') }}"
                                    class="pl-10 flex items-center px-2 py-1.5 text-body rounded-base hover:bg-neutral-tertiary hover:text-fg-brand group">Index</a>
                            </li>
                            <li>
                                <a href="{{ route('staff.specifications.create') }}"
                                    class="pl-10 flex items-center px-2 py-1.5 text-body rounded-base hover:bg-neutral-tertiary hover:text-fg-brand group">Add
                                    Data</a>
                            </li>
                            <li>
                                <a href="#"
                                    class="pl-10 flex items-center px-2 py-1.5 text-body rounded-base hover:bg-neutral-tertiary hover:text-fg-brand group">Recycle
                                    Bin</a>
                            </li>
                        </ul>
                    </li>
                    <li>
                        <button type="button"
                            class="flex items-center w-full justify-between px-2 py-1.5 text-body rounded-base hover:bg-neutral-tertiary hover:text-fg-brand group"
                            aria-controls="dropdown-promo" data-collapse-toggle="dropdown-promo">
                            <i class="bi bi-ticket-detailed" style="font-size: 1.25rem"></i>
                            <span class="flex-1 ms-3 text-left rtl:text-right whitespace-nowrap">Promo</span>
                            <i class="bi bi-chevron-down"></i>
                        </button>
                        <ul id="dropdown-promo" class="hidden py-2 space-y-2">
                            <li>
                                <a href="{{ route('staff.promos.index') }}"
                                    class="pl-10 flex items-center px-2 py-1.5 text-body rounded-base hover:bg-neutral-tertiary hover:text-fg-brand group">Index</a>
                            </li>
                            <li>
                                <a href="{{ route('staff.promos.create') }}"
                                    class="pl-10 flex items-center px-2 py-1.5 text-body rounded-base hover:bg-neutral-tertiary hover:text-fg-brand group">Add
                                    Promo</a>
                            </li>
                            <li>
                                <a href="#"
                                    class="pl-10 flex items-center px-2 py-1.5 text-body rounded-base hover:bg-neutral-tertiary hover:text-fg-brand group">Recycle
                                    Bin</a>
                            </li>
                        </ul>
                    </li>
                @endif
                <li>
                    <a href="{{ route('logout') }}"
                        class="flex items-center px-2 py-1.5 text-body rounded-base hover:bg-neutral-tertiary">
                        <i class="bi bi-box-arrow-in-right" style="font-size: 1.25rem"></i>
                        <p class="flex-1 ms-3 whitespace-nowrap">Log out</p>
                    </a>
                </li>
            </ul>
        </div>
    </aside>

    <div class="p-4 sm:ml-64">
        <div class="p-4">
            @yield('content')
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/flowbite@4.0.1/dist/flowbite.min.js"></script>
    @stack('script')
</body>

</html>