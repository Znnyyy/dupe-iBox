@extends('templates.user')

@section('content')
    <div class="flex flex-col gap-10 items-center justify-start w-full py-13">
        <h1 class="text-[2.3rem] font-medium">Masuk</h1>
        <form action="{{ route('auth') }}" method="POST" id="form" class="flex flex-col justify-center gap-10">
            @csrf
            <div class="flex flex-col gap-2 justify-start w-full">
                @if (Session::get('success'))
                    <div id="alert-success"
                        class="flex items-start h-12 px-5 sm:items-center justify-between gap-3 mb-4 text-green-700 bg-green-100 border border-green-300 rounded-lg"
                        role="alert">

                        <div class="flex flex-row items-center gap-3">
                            <i class="bi bi-info-circle text-lg"></i>
                            <div class="text-md">
                                {{ Session::get('success') }}
                            </div>
                        </div>

                        <button type="button"
                            class="ml-auto text-green-700 hover:text-green-900 hover:bg-green-200 rounded p-1 transition"
                            data-dismiss-target="#alert-success" aria-label="Close">
                            <i class="bi bi-x-lg"></i>
                        </button>
                    </div>
                @endif
                @if (Session::get('error'))
                    <div id="alert-error"
                        class="flex items-start h-12 px-5 sm:items-center justify-between gap-3 mb-4 text-red-700 bg-red-100 border border-red-300 rounded-lg"
                        role="alert">

                        <div class="flex flex-row items-center gap-3">
                            <i class="bi bi-info-circle text-lg"></i>
                            <div class="text-md">
                                {{ Session::get('error') }}
                            </div>
                        </div>

                        <button type="button"
                            class="ml-auto text-red-700 hover:text-red-900 hover:bg-red-200 rounded p-1 transition"
                            data-dismiss-target="#alert-error" aria-label="Close">
                            <i class="bi bi-x-lg"></i>
                        </button>
                    </div>
                @endif
                <div class="mb-4">
                    <input type="email" name="email" class="put border-gray-300 hover:border-zinc-700 rounded-md w-full h-12 transition-all @error('email')border-red-500 border-2
                            @enderror
                            " placeholder="Email">
                    @error('email')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-4">
                    <input type="password" name="password" class="put rounded-md w-full h-12 transition-all @error('password')border-red-500 border-2
                            @enderror
                            border-gray-300 hover:border-zinc-700" placeholder="Password">
                    @error('password')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
            </div>

            <div class="flex flex-col gap-4 items-center justify-start">
                <button
                    class="bg-blue-600 text-white font-medium h-[52px] rounded-full w-[108px] transition-all duration-300 cursor-pointer hover:bg-sky-500">Masuk</button>

                <a href="{{ route('signup') }}"
                    class="text-blue-600 font-medium transition-all duration-300 hover:text-sky-500 hover:underline underline-offset-4 decoration-2">Daftar
                    akun</a>
            </div>
        </form>
    </div>
@endsection