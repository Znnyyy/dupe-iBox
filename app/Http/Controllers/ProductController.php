<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Specification;
use App\Models\Promo;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Exports\ProductExport;
use Maatwebsite\Excel\Facades\Excel;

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
        $products = Product::where('actived', 1)->whereHas('specification')->orderBy('created_at', 'DESC')->limit(4)->get();
        return view('home', compact('products'));
    }

    public function deactivate($id)
    {
        Product::where('id', $id)->update(['actived' => 0]);
        return redirect()->route('admin.products.index')->with('success', 'Berhasil menonaktifkan product');
    }

    public function activate($id)
    {
        Product::where('id', $id)->update(['actived' => 1]);
        return redirect()->route('admin.products.index')->with('success', 'Berhasil mengaktifkan product');
    }

    public function detail($id)
    {
        // Find the product by ID
        $product = Product::findOrFail($id);

        // Get specification for this product
        $specifications = Specification::where('product_id', $id)->first();

        // Get all products with specifications for header
        $products = Product::where('actived', 1)
            ->whereHas('specification')
            ->orderBy('created_at', 'DESC')
            ->get();

        return view('product.detail', compact('product', 'specifications', 'products'));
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
    public function show($id)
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
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required',
            'category' => 'required',
            'description' => 'required',
        ], [
            'name.required' => 'Nama product wajib diisi',
            'category.required' => 'Kategori wajib diisi',
            'image.required' => 'Gambar wajib diisi',
            'description.required' => 'Deskripsi wajib diisi',
            'description.min' => 'Deskripsi minimal 10 karakter',
        ]);

        $products = Product::find($id);
        if ($request->file('image')) {
            $filePath = storage_path('app/public/' . $products->image);
            if (file_exists($filePath)) {
                unlink($filePath);
            }
            $file = $request->file('image');
            $namaFile = 'image-' . Str::random(10) . '.' .
                $file->getClientOriginalExtension();
            $path = $file->storeAs("image", $namaFile, "public");
        }

        $updateData = Product::where('id', $id)->update([
            'name' => $request->name,
            'category' => $request->category,
            'description' => $request->description,
            'image' => $request->hasFile('image') ? $path : $products->image,
        ]);

        if ($updateData) {
            return redirect()->route('admin.products.index')->with('success', 'Berhasil mengupdate data');
        } else {
            return redirect()->back()->with('error', 'Gagal, silahkan coba lagi');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $specifications = Specification::where('product_id', $id)->count();
        if ($specifications) {
            return redirect()->route('admin.products.index')->with('error', 'Data tidak bisa dihapus karena masih terdaftar dalam penjualan');
        }

        $products = Product::findOrFail($id);

        // Hapus record dari database
        $products->delete();

        return redirect()->route('admin.products.index')->with('success', 'Data dan image berhasil dihapus.');
    }

    public function showCart()
    {
        $cartItems = session()->get('cart', []);
        $promos = Promo::where('actived', 1)->get();
        return view('product.cart', compact('cartItems', 'promos'));
    }

    public function addToCart(Request $request)
    {
        $request->validate([
            'specification_id' => 'required|numeric',
            'color_index' => 'required|numeric',
            'capacity_index' => 'required|numeric',
            'quantity' => 'required|integer|min:1',
        ]);

        $specification = Specification::where('id', $request->specification_id)->with('product', 'store')->first();

        if (!$specification) {
            return response()->json(['success' => false, 'message' => 'Spesifikasi tidak ditemukan.'], 404);
        }

        $cart = session()->get('cart', []);

        $itemId = $specification->id . '_' . $request->color_index . '_' . $request->capacity_index;

        if (isset($cart[$itemId])) {
            $cart[$itemId]['quantity'] += $request->quantity;   
        } else {
            $cart[$itemId] = [
                'specification_id' => $specification->id,
                'product_name' => $specification->product->name,
                'store_name' => $specification->store->name,
                'price' => $specification->price,
                'image' => $specification->product->image,
                'quantity' => $request->quantity,
                'color_name' => $specification->color[$request->color_index],
                'capacity_name' => $specification->capacity[$request->capacity_index],
            ];
        }

        session()->put('cart', $cart);
        return response()->json(['success' => true]);
    }

    public function updateQuantity(Request $request, $itemId)
    {
        $request->validate(['new_quantity' => 'required|integer|min:1']);
        $cart = session()->get('cart', []);

        if (isset($cart[$itemId])) {
            $cart[$itemId]['quantity'] = $request->new_quantity;
            session()->put('cart', $cart);
            return response()->json(['success' => true]);
        }
        return response()->json(['success' => false, 'message' => 'Item tidak ditemukan.'], 404);
    }

    public function removeItem($itemId)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$itemId])) {
            unset($cart[$itemId]);
            session()->put('cart', $cart);
            return response()->json(['success' => true]);
        }
        return response()->json(['success' => false, 'message' => 'Item tidak ditemukan.'], 404);
    }

    public function export()
    {
        return Excel::download(new ProductExport, 'products.xlsx');
    }
}
