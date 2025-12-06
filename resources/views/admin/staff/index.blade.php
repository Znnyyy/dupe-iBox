@extends('templates.admin')

@section('content')
    <div class="p-4 ">
        <div class="flex justify-between m-5">
            <h3 class="font-bold text-4xl">Daftar Users</h3>
            <div>
                <a href="{{ route('admin.staffs.create') }}"
                    class="inline-flex items-center justify-center h-11 bg-blue-600 text-white font-medium rounded-lg w-[140px] transition-all duration-300 cursor-pointer hover:bg-sky-500">
                    + Add User
                </a>
            </div>
        </div>
        <div class="overflow-x-auto border rounded-lg">
            <table class="w-full text-sm text-gray-800">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="px-6 py-3 font-medium text-left">Name</th>
                        <th class="px-6 py-3 font-medium text-left">Email</th>
                        <th class="px-6 py-3 font-medium text-left">Role</th>
                        <th class="px-6 py-3 font-medium text-left">Action</th>
                    </tr>
                </thead>

                <tbody class="divide-y">
                    @foreach ($staffs as $item)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 font-semibold">{{ $item['name'] }}</td>
                            <td class="px-6 py-4">{{ $item['email'] }}</td>
                            <td class="px-6 py-4">
                                @if ($item['role'] == 'admin')
                                    <span class="bg-success-soft text-fg-success-strong text-xs font-medium px-1.5 py-0.5 rounded">{{ $item['role'] }}</span>
                                @elseif ($item['role'] == 'staff')
                                    <span class="bg-danger-soft text-fg-danger-strong text-xs font-medium px-1.5 py-0.5 rounded">{{ $item['role'] }}</span>
                                @else
                                    <span class="bg-brand-soft text-fg-brand-strong text-xs font-medium px-1.5 py-0.5 rounded">{{ $item['role'] }}</span>
                                @endif
                            </td>
                            
                            <td class="px-6 py-4">
                                <div class="inline-flex space-x-3 items-center">
                                    <button title="Edit User" class="text-blue-600 text-lg hover:text-blue-800">
                                        <i class="bi bi-pencil"></i>
                                    </button>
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