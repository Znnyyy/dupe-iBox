@extends('templates.admin')

@section('content')
    <div class="p-4 ">
        <div class="flex justify-between m-5">
            <h3 class="font-bold text-4xl">Daftar Product</h3>
            <div>
                <a href="{{ route('admin.products.export') }}"
                    class="text-zinc-700 border border-gray-400 font-medium py-3 px-4 rounded-lg w-[110px] transition-all duration-300 cursor-pointer hover:bg-gray-100 me-2">
                    Export <i class="bi bi-download ms-1"></i></a>
                <a href="{{ route('admin.products.create') }}"
                    class="inline-flex items-center justify-center h-11 bg-blue-600 text-white font-medium rounded-lg w-[140px] transition-all duration-300 cursor-pointer hover:bg-sky-500">
                    + Add Product
                </a>
            </div>
        </div>
        <div class="overflow-x-auto border rounded-lg">
            <table class="w-full text-sm text-gray-800">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="px-6 py-3 font-medium text-left">Image</th>
                        <th class="px-6 py-3 font-medium text-left">Product</th> 
                        <th class="px-6 py-3 font-medium text-left">Stock</th>
                        <th class="px-6 py-3 font-medium text-left">Action</th>
                    </tr>
                </thead>

                <tbody class="divide-y">
                    @foreach ($products as $index => $item)
                        <tr class="hover:bg-gray-50">
                            <td class="p-4">
                                <img src="{{ asset('storage/' . $item['image']) }}" class="w-20 rounded-md">
                            </td>
                            <td class="px-6 py-4 font-semibold">{{ $item['name'] }}</td>
                            <td class="px-6 py-4">
                                @if ($item['actived'] == 1)
                                    <span class="bg-success-soft text-fg-success-strong text-xs font-medium px-1.5 py-0.5 rounded">In stock</span>
                                @else
                                    <span class="bg-danger-soft text-fg-danger-strong text-xs font-medium px-1.5 py-0.5 rounded">Out of stock</span>
                                @endif
                            </td>
                            
                            <td class="px-6 py-4">
                                <div class="inline-flex space-x-3 items-center">
                                    <a href="{{ route('admin.products.edit', ['id' => $item['id']]) }}" title="Edit Product" class="text-blue-600 text-lg hover:text-blue-800">
                                        <i class="bi bi-pencil-square" style="font-size:1.25rem"></i>
                                    </a>
                                    
                                    <button 
                                        title="Lihat Detail" 
                                        class="text-yellow-500 text-lg hover:text-yellow-700"
                                        onclick="showDetailModal({{ json_encode($item) }})">
                                        <i class="bi bi-card-heading" style="font-size:1.25rem"></i>
                                    </button>

                                    @if ($item['actived'] == 1)
                                        <form action="{{ route('admin.products.deactivate', ['id' => $item['id']]) }}" method="POST">
                                            @csrf
                                            @method('PUT')
                                            <i class="bi bi-toggle-off" style="font-size:1.25rem"></i>
                                        </form>
                                    @else
                                        <form action="{{ route('admin.products.activate', ['id' => $item['id']]) }}" method="POST">
                                            @csrf
                                            @method('PUT')
                                            <i class="bi bi-toggle-on" style="font-size:1.25rem"></i>
                                        </form>
                                    @endif

                                    <form action="{{ route('admin.products.delete', ['id' => $item['id']]) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" title="Hapus User" class="text-red-600 text-lg hover:text-red-800" onclick="return confirm('Are you sure you want to delete this product?');">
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

    <div id="product-detail-modal" class="hidden fixed inset-0 z-50 overflow-y-auto bg-gray-900 bg-opacity-75 transition-opacity duration-300">
        <div class="flex items-center justify-center min-h-screen p-4">
            <div class="bg-white rounded-lg shadow-xl w-full max-w-lg overflow-hidden transform transition-all duration-300 scale-95 opacity-0" id="modal-content-area">
                
                <div class="px-6 py-4 bg-gray-50 flex justify-between items-center border-b">
                    <h3 class="text-xl font-bold text-gray-900" id="modal-title">Detail Produk</h3>
                    <button onclick="closeDetailModal()" class="text-gray-400 hover:text-gray-600 focus:outline-none">
                        <i class="bi bi-x-lg text-2xl"></i>
                    </button>
                </div>

                <div class="p-6">
                    <div class="flex flex-col md:flex-row gap-4 items-center md:items-start">
                        <img id="modal-image" class="w-full md:w-36 h-36 object-cover rounded-lg shadow-md" src="" alt="Product Image">
                        <div class="w-full">
                            <h4 class="text-2xl font-bold mb-1 text-gray-900" id="modal-product-name"></h4>
                            <p class="text-sm font-medium text-blue-600 mb-3" id="modal-category"></p>
                            
                            <h5 class="font-semibold text-gray-700 mb-1">Deskripsi:</h5>
                            <p class="text-gray-600 text-sm" id="modal-description"></p>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

@endsection

@push('script')
    <script>
        const modal = document.getElementById('product-detail-modal');
        const modalContent = document.getElementById('modal-content-area');

        function showDetailModal(item) {
            let imagePath = "{{ asset('storage/') }}" + "/" + item.image;

            document.getElementById('modal-product-name').textContent = item.name;
            document.getElementById('modal-image').src = imagePath;
            document.getElementById('modal-category').textContent = 'Kategori: ' + (item.category || 'N/A');
            document.getElementById('modal-description').textContent = item.description || 'No description provided.';

            modal.classList.remove('hidden');            
            modal.offsetHeight; 
            modalContent.classList.remove('scale-95', 'opacity-0');
            modalContent.classList.add('scale-100', 'opacity-100');
        }

        function closeDetailModal() {
            modalContent.classList.remove('scale-100', 'opacity-100');
            modalContent.classList.add('scale-95', 'opacity-0');

            setTimeout(() => {
                modal.classList.add('hidden');
            }, 300);
        }
        
        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') {
                closeDetailModal();
            }
        });
        
        modal.addEventListener('click', (event) => {
            if (event.target === modal) {
                closeDetailModal();
            }
        });
    </script>
@endpush