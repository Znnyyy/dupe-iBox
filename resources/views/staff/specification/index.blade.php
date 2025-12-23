@extends('templates.admin')

@section('content')
    <div class="p-4 ">
        <div class="flex justify-between items-center m-5">
            <h3 class="font-bold text-4xl text-gray-800">Daftar Specifications</h3>
            <div class="flex space-x-3">
                <button
                    class="text-zinc-700 border border-gray-400 font-medium h-11 rounded-lg px-4 transition-all duration-300 hover:bg-gray-100">
                    Export Data <i class="bi bi-download ml-1"></i></button>

                <a href="{{ route('staff.specifications.create') }}"
                    class="inline-flex items-center justify-center h-11 bg-blue-600 text-white font-medium rounded-lg px-4 transition-all duration-300 hover:bg-sky-500">
                    + Add Specification
                </a>
            </div>
        </div>

        @if (session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mx-5 mb-4" role="alert">
                <span class="block sm:inline">{{ session('success') }}</span>
            </div>
        @endif

        <div class="overflow-x-auto border rounded-lg mx-5">
            <table class="w-full text-sm text-gray-800">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="px-6 py-3 font-medium text-left">No</th>
                        <th class="px-6 py-3 font-medium text-left">Toko</th>
                        <th class="px-6 py-3 font-medium text-left">Produk</th>
                        <th class="px-6 py-3 font-medium text-left">Harga</th>
                        <th class="px-6 py-3 font-medium text-left">Warna</th>
                        <th class="px-6 py-3 font-medium text-left">Kapasitas</th>
                        <th class="px-6 py-3 font-medium text-left">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y">
                    @foreach ($specifications as $key => $spec)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4">{{ $key + 1 }}</td>
                            <td class="px-6 py-4">{{ $spec['store']['name'] ?? 'N/A' }}</td>
                            <td class="px-6 py-4 font-semibold">{{ $spec['product']['name'] ?? 'N/A' }}</td>
                            <td class="px-6 py-4">Rp. {{ number_format($spec['price'], 0, ',', '.') }}</td>
                            <td class="px-6 py-4">
                                <ul>
                                    @forelse ($spec['color'] as $color)
                                        <li>{{ $color }}</li>
                                    @empty
                                        <li>N/A</li>
                                    @endforelse
                                </ul>
                            </td>
                            <td class="px-6 py-4">
                                <ul>
                                    @forelse ($spec['capacity'] as $capacity)
                                        <li>{{ $capacity }}</li>
                                    @empty
                                        <li>N/A</li>
                                    @endforelse
                                </ul>
                            </td>
                            <td class="px-6 py-4">
                                <div class="inline-flex space-x-3 items-center">
                                    <a href="{{ route('staff.specifications.edit', ['id' => $spec['id']]) }}" title="Edit Store"
                                        class="text-blue-600 text-lg hover:text-blue-800">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <button title="Hapus User" class="text-red-600 text-lg hover:text-red-800">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection