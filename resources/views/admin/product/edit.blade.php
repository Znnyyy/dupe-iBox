@extends('templates.admin')

@section('content')
<div class="p-4">
    <div class="flex justify-between m-5">
        <h3 class="font-bold text-4xl">Edit Product</h3>
    </div>
    
    <div class="border rounded-lg w-full">
        <div class="p-5 md:p-7">
            
            <form method="POST" action="{{ route('admin.products.update', ['id' => $products['id']]) }}" enctype="multipart/form-data" class="w-full">
                @csrf
                @method('PUT')
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    
                    <div class="w-full">
                        <label for="name" class="block mb-2 text-sm font-medium text-heading">Nama Product</label>
                        <input type="text" name="name" id="name" 
                            class="w-full bg-neutral-secondary-medium border @error('name')border-red-500 @else border-default-medium @enderror text-heading text-sm rounded-base focus:ring-brand focus:border-brand block px-3 py-2.5 shadow-xs placeholder:text-body"
                            placeholder="Nama Product"  value="{{ $products['name'] }}"/>
                        @error('name')
                            <small class="text-red-500">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="w-full">
                        <label for="category" class="block mb-2 text-sm font-medium text-heading">Kategori</label>
                        <input type="text" name="category" id="category"
                            class="w-full bg-neutral-secondary-medium border @error('category')border-red-500 @else border-default-medium @enderror text-heading text-sm rounded-base focus:ring-brand focus:border-brand block px-3 py-2.5 shadow-xs placeholder:text-body"
                            placeholder="Kategori" value="{{ $products['category'] }}"/>
                        @error('category')
                            <small class="text-red-500">{{ $message }}</small>
                        @enderror
                    </div>

                </div>


                <div class="mb-6 w-full">
                    <label for="description" class="block mb-2 text-sm font-medium text-heading">Deskripsi</label>
                    <textarea name="description" id="description" rows="4"
                        class="w-full bg-neutral-secondary-medium border @error('description')border-red-500 @else border-default-medium @enderror text-heading text-sm rounded-base focus:ring-brand focus:border-brand block px-3 py-2.5 shadow-xs placeholder:text-body"
                        placeholder="Deskripsi Product">{{ $products['description'] }}</textarea>
                    @error('description')
                        <small class="text-red-500">{{ $message }}</small>
                    @enderror
                </div>

                <div class="flex items-center">
                    <div class="mb-6 w-full">
                        <label for="image" class="block mb-2 text-sm font-medium text-heading">Gambar Product</label>
                        <input type="file" name="image" id="image"
                            class="w-full bg-neutral-secondary-medium border @error('image')border-red-500 @else border-default-medium @enderror text-heading text-sm rounded-base block shadow-xs" />
                        @error('image')
                            <small class="text-red-500">{{ $message }}</small>
                        @enderror
                    </div>
                    <img src="{{ asset('storage/' . $products['image']) }}" alt="" class="block mx-auto mt-3 w-25">
                </div>

                <button type="submit"
                    class="bg-blue-600 text-white font-medium h-[52px] rounded-base w-[108px] transition-all duration-300 cursor-pointer hover:bg-sky-500">Kirim</button>
            </form>
        </div>
    </div>
</div>
@endsection