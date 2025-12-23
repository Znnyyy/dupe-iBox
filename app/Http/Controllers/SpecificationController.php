<?php

namespace App\Http\Controllers;

use App\Models\Specification;
use App\Models\Store;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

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
        $request->validate([
            'store_id' => 'required',
            'product_id' => 'required',
            'price' => 'required|numeric',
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

        $key = [
            'store_id' => $request->store_id,
            'product_id' => $request->product_id,
        ];

        $existingSpecification = Specification::where($key)->first();

        $oldColors = $existingSpecification ? $existingSpecification->color : [];
        $oldCapacities = $existingSpecification ? $existingSpecification->capacity : [];

        $newColorData = array_unique(array_merge($oldColors, $request->color));
        $newCapacityData = array_unique(array_merge($oldCapacities, $request->capacity));

        $createData = Specification::updateOrCreate($key, [
            'price' => $request->price,
            'color' => $newColorData,
            'capacity' => $newCapacityData
        ]);

        if ($createData) {
            return redirect()->route('staff.specifications.index')->with('success', 'Specification Berhasil Ditambahkan.');
        } else {
            return redirect()->back()->with('error', 'Specification Gagal Diperbarui.');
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
    public function edit($id)
    {
        $specification = Specification::find($id);
        $stores = Store::all();
        $products = Product::all();
        return view('staff.specification.edit', compact('specification', 'stores', 'products'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'store_id' => 'required',
            'product_id' => 'required',
            'price' => 'required|numeric',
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

        $specification = Specification::find($id);

        $updateData = [
            'store_id' => $request->store_id,
            'product_id' => $request->product_id,
            'price' => $request->price,
            'color' => array_unique($request->color),
            'capacity' => array_unique($request->capacity)
        ];

        if (Specification::where('id', $id)->update($updateData)) {
            return redirect()->route('staff.specifications.index')->with('success', 'Specification Berhasil Diperbarui.');
        } else {
            return redirect()->back()->with('error', 'Specification Gagal Diperbarui.');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Specification $specification)
    {
        //
    }
}
