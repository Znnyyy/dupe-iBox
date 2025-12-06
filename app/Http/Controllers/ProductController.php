<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products = Product::all();
        return view('admin.product.index', compact('products'));

    }

    public function home()
    {
        $products = Product::where('actived', 1)->orderBy('created_at', 'DESC')->limit(4)->get();
        return view('home', compact('products'));
    }

    public function detail($id)
    {
        $products = Product::findOrFail($id);

        return view('product.detail', compact('products'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.product.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'category' => 'required',
            'description' => 'required|min:10',
            'image' => 'required|image|mimes:jpg,png,jpeg,svg,webp|max:2048',
        ], [
            'name.required' => 'Nama product wajib diisi',
            'category.required' => 'Kategori wajib diisi',
            'image.required' => 'Gambar wajib diisi',
            'description.required' => 'Deskripsi wajib diisi',
            'description.min' => 'Deskripsi minimal 10 karakter',
            'image.mimes' => 'Format gambar wajib berupa jpg, png, jpeg, svg, webp',
        ]);

        $image = $request->file('image');
        $namaFile = Str::random(10) . "image." . $image->getClientOriginalExtension();
        $path = $image->storeAs("image", $namaFile, "public");


        $createData = Product::create([
            'name' => $request->name,
            'category' => $request->category,
            'description' => $request->description,
            'image' => $path,
            'actived' => 1
        ]);

        if ($createData) {
            return redirect()->route('admin.products.index')->with('success', 'Berhasil menambahkan data');
        } else {
            return redirect()->back()->with('error', 'Gagal menambahkan data');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $products = Product::find($id);
        return view('admin.product.edit', compact('products'));

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $product)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
        //
    }
}
