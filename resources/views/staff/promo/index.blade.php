@extends('templates.admin')

@section('content')
    <div class="p-4 ">
        <div class="flex justify-between m-5">
            <h3 class="font-bold text-4xl">Daftar Promo</h3>
            <div>
                <a href="{{ route('staff.promos.create') }}"
                    class="inline-flex items-center justify-center h-11 bg-blue-600 text-white font-medium rounded-lg w-[140px] transition-all duration-300 cursor-pointer hover:bg-sky-500">
                    + Add Promo
                </a>
            </div>
        </div>
        <div class="overflow-x-auto border rounded-lg">
            <table class="w-full text-sm text-gray-800">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="px-6 py-3 font-medium text-left">Promo Code</th>
                        <th class="px-6 py-3 font-medium text-left">Discount</th>
                        <th class="px-6 py-3 font-medium text-left">Status</th>
                        <th class="px-6 py-3 font-medium text-left">Action</th>
                    </tr>
                </thead>

                <tbody class="divide-y">
                    @foreach ($promos as $item)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 font-semibold">{{ $item['promo_code'] }}</td>
                            <td class="px-6 py-4">
                                @if ($item['type'] == 'percent')
                                    <span>{{ $item['discount'] }}%</span>
                                @else
                                    <span>Rp.{{ number_format($item['discount'], 0, ',', '.') }}</span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                @if ($item['actived'] == 1)
                                    <span class="bg-success-soft text-fg-success-strong text-xs font-medium px-1.5 py-0.5 rounded">Active</span>
                                @else
                                    <span class="bg-danger-soft text-fg-danger-strong text-xs font-medium px-1.5 py-0.5 rounded">Inactive</span>
                                @endif
                            </td>
                            
                            <td class="px-6 py-4">
                                <div class="inline-flex space-x-3 items-center">
                                    <a href="{{ route('staff.promos.edit', ['id' => $item['id']]) }}" title="Edit Store"
                                        class="text-blue-600 text-lg hover:text-blue-800">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <button title="Hapus Promo" class="text-red-600 text-lg hover:text-red-800">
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