<?php

namespace App\Http\Controllers;

use App\Models\CheckOut;
use App\Models\Promo;
use App\Models\Payment;
use Barryvdh\DomPDF\Facade\Pdf;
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
            'specification_id' => $request->specification_id,
            'promo_id' => $request->input('promo_id', null),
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
        $checkOut = CheckOut::where('id', $coId)->with(['specification', 'specification.store', 'specification.product'])->first();
        $promos = Promo::where('actived', 1)->get();
        return view('product.order', compact('checkOut', 'promos'));
    }

    public function updateStatusPayment(Request $request, $coId)
    {
        $updateData = Payment::where('checkout_id', $coId)->update([
            'status' => 'paid-off',
            'paid_date' => now()
        ]);
        if ($updateData) {
            CheckOut::where('id', $coId)->update(['actived' => 1]);
        }
        return redirect()->route('checkouts.proffPage', $coId);
    }

    public function proffPage($coId)
    {
        $checkOut = CheckOut::findOrFail($coId)->load(['specification.store', 'specification.product', 'promo', 'payment']);

        // Calculate initial price
        $initialPrice = $checkOut->total_price ?? 0;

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

        return view('product.proff', compact('checkOut', 'subtotal', 'discount'));
    }

        public function exportPdf($coId)
    {
        $checkOut = CheckOut::where('id', $coId)->with(['specification', 'specification.store', 'specification.product', 'promo', 'payment'])->first()->toArray();
        view()->share('checkOut', $checkOut);

        $pdf = Pdf::loadView('product.export-pdf', $checkOut);
        $fileName = 'Struk' . $checkOut['id'] . '.pdf';
        return $pdf->download($fileName);
    }

    /**
     * Menyimpan metode pembayaran yang dipilih ke dalam CheckOut.
     * Route: POST /checkout/{$coId}/pay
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
