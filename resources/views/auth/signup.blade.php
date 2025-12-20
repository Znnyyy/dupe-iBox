@extends('templates.user')

@section('content')
    <div class="flex flex-col gap-10 items-center justify-start w-full py-13">
        <h1 class="text-[2.3rem] font-medium">Daftar akun</h1>
        <form action="{{ route('signup.send_data') }}" id="form" method="POST" class="flex flex-col justify-center gap-10">
            @csrf
            <div class="flex flex-col gap-5 justify-start w-full">
                <div class="mb-4">
                    <input type="text" name="name" class="put rounded-md w-full h-12 transition-all @error('name')border-red-500 border-2
                    @enderror
                    border-gray-300 hover:border-zinc-700" placeholder="Nama Lengkap">
                    @error('name')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-4">
                    <input type="text" name="address" class="put rounded-md w-full h-12 transition-all @error('address')border-red-500 border-2
                    @enderror
                    border-gray-300 hover:border-zinc-700" placeholder="Alamat">
                    @error('address')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-4">
                    <input type="email" name="email" class="put rounded-md w-full h-12 transition-all @error('email')border-red-500 border-2
                    @enderror
                    border-gray-300 hover:border-zinc-700" placeholder="Email">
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
                <button type="submit"
                    class="bg-blue-600 text-white font-medium h-[52px] rounded-full w-[146px] transition-all duration-300 cursor-pointer hover:bg-sky-500">Daftar
                    akun</button>
            </div>
        </form>
    </div>
@endsection