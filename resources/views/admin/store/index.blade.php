@extends('templates.admin')

@section('content')
    <div class="p-4">
        {{-- Hapus m-5 di div ini agar tidak ada margin besar yang menyebabkan overflow --}}
        <div class="flex justify-between items-center px-1">
            <h3 class="font-bold text-4xl">Daftar Toko</h3>
            <div>
                <a href="{{ route('admin.stores.create') }}"
                    class="inline-flex items-center justify-center h-11 bg-blue-600 text-white font-medium rounded-lg w-[140px] transition-all duration-300 cursor-pointer hover:bg-sky-500">
                    + Add Store
                </a>
            </div>
        </div>

        <div class="mt-4">
            <div class="overflow-x-auto border rounded-lg">
                <table class="w-full text-sm text-gray-800">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="px-6 py-3 font-medium text-left">Name</th>
                            <th class="px-6 py-3 font-medium text-left">Location</th>
                            <th class="px-6 py-3 font-medium text-left">Action</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y">
                        @foreach ($stores as $item)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 font-semibold w-2/5">{{ $item['name'] }}</td>
                                <td class="px-6 py-4 w-2/5">{{ $item['location'] }}</td>

                                <td class="px-6 py-4 w-1/5">
                                    <div class="inline-flex space-x-3 items-center">
                                        <a href="{{ route('admin.stores.edit', ['id' => $item['id']]) }}" title="Edit Store"
                                            class="text-blue-600 text-lg hover:text-blue-800">
                                            <i class="bi bi-pencil"></i>
                                        </a>

                                        <form action="{{ route('admin.stores.delete', ['id' => $item['id']]) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" title="Hapus Store"
                                                class="text-red-600 text-lg hover:text-red-800">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection