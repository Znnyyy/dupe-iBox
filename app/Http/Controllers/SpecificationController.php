<?php

namespace App\Http\Controllers;

use App\Models\Specification;
use App\Models\Store;
use App\Models\Product;
use Illuminate\Http\Request;

class SpecificationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $stores = Store::all();
        $products = Product::all();

        $specifications = Specification::with(['store', 'product'])->get();
        return view('staff.specification.index', compact('specifications', 'stores', 'products'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $stores = Store::all();
        $products = Product::all();

        return view('staff.specification.create', compact('stores', 'products'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // 1. Validasi Data
        $request->validate([
            'store_id' => 'required',
            'product_id' => 'required',
            'price' => 'required|numeric',

            // Memastikan input dinamis berupa array dan isinya tidak kosong
            'color.*' => 'required|string|max:100',
            'capacity.*' => 'required|string|max:100',
        ], [
            'store_id.required' => 'Toko Wajib Dipilih',
            'product_id.required' => 'Produk Wajib Dipilih',
            'price.required' => 'Harga Wajib Diisi',
            'price.numeric' => 'Harga Wajib Berupa Angka',
            'color.*.required' => 'Semua kolom Warna wajib diisi.',
            'capacity.*.required' => 'Semua kolom Kapasitas wajib diisi.',
        ]);

        $color = Specification::value('color');
        $colorBefore = $color ?? [];
        $meregeColor = array_merge($colorBefore, $request->color);
        $newColor = array_unique($meregeColor);

        $capacity = Specification::value('capacity');
        $capacityBefore = $capacity ?? [];
        $meregeCapacity = array_merge($capacityBefore, $request->capacity);
        $newCapacity = array_unique($meregeCapacity);


        $createData = Specification::updateOrCreate([
            'store_id' => $request->store_id,
            'product_id' => $request->product_id,
        ], [
            'price' => $request->price,
            'color' => $newColor,
            'capacity' => $newCapacity

        ]);

        if ($createData) {
            return redirect()->route('staff.specifications.index')->with('success', 'Specification Berhasil Ditambahkan');
        } else {
            return redirect()->back()->with('error', 'Specification Gagal Ditambahkan');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Specification $specification)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Specification $specification)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Specification $specification)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Specification $specification)
    {
        //
    }
}
