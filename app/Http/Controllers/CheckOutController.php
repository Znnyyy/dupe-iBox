<?php

namespace App\Http\Controllers;

use App\Models\CheckOut;
use App\Models\Promo;
use App\Models\Payment;
use App\Enums\PaymentMethod;
use Illuminate\Http\Request;

class CheckOutController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required',
            'total_price' => 'required',
        ]);

        // Get cart from session
        $cartItems = session()->get('cart', []);

        // Calculate total quantity from cart items
        $totalQuantity = 0;
        foreach ($cartItems as $item) {
            $totalQuantity += $item['quantity'] ?? 0;
        }

        $createData = CheckOut::create([
            'user_id' => $request->input('user_id'),
            'quantity' => $totalQuantity > 0 ? $totalQuantity : 1,
            'total_price' => $request->input('total_price'),
            'date' => now(),
            'actived' => 0
        ]);

        // Clear cart from session after checkout
        session()->forget('cart');

        return response()->json([
            'message' => 'Berhasil membuat checkout',
            'data' => $createData
        ]);
    }

    public function orderPage($coId)
    {
        $checkout = CheckOut::where('id', $coId)->with(['specification.product', 'specification.store', 'user', 'promo'])->firstOrFail();
        $promos = Promo::where('actived', 1)->get();

        // Use specification single item; price is checkout->total_price
        $subtotal = $checkout->total_price ?? 0;

        $discount = 0;
        if ($checkout->promo) {
            if ($checkout->promo->type === 'percent') {
                $discount = $subtotal * ($checkout->promo->discount / 100);
            } elseif ($checkout->promo->type === 'fixed') {
                $discount = $checkout->promo->discount;
            }
            $discount = min($discount, $subtotal);
        }

        return view('product.order', compact('checkout', 'promos', 'subtotal', 'discount'));
    }

    public function summaryPage($checkOutId)
    {
        $checkOut = CheckOut::where('id', $checkOutId)
            ->with(['user', 'items.product', 'promo'])
            ->firstOrFail();

        $initialPrice = $checkOut->items->sum(function ($item) {
            return $item->price * $item->quantity;
        });

        $discount = 0;
        if ($checkOut->promo) {
            if ($checkOut->promo->type === 'percent') {
                $discount = $initialPrice * ($checkOut->promo->discount / 100);
            } elseif ($checkOut->promo->type === 'fixed') {
                $discount = $checkOut->promo->discount;
            }
            $discount = min($discount, $initialPrice);
        }

        $subtotal = $initialPrice;

        return view('checkout_summary', compact('checkOut', 'subtotal', 'discount'));
    }

    /**
     * Menyimpan metode pembayaran yang dipilih ke dalam CheckOut.
     * Route: POST /checkout/{checkOutId}/pay
     */

    /**
     * Display the specified resource.
     */
    public function show(CheckOut $checkOut)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(CheckOut $checkOut)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, CheckOut $checkOut)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(CheckOut $checkOut)
    {
        //
    }
}
