<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Product;
use App\Models\transaction;
use App\Models\transaction_detail;

class TransactionController extends Controller
{
    public function index()
    {
        $products = Product::all();

        return view('transactions.index', compact('products'));
    }
public function history()
{
    $histories = transaction_detail::with([
        'product',
        'transaction'
    ])->latest()->get();

    return view('transactions.history', compact('histories'));
}
   public function store(Request $request)
{
    $product = Product::findOrFail($request->product_id);

    // Cek stok
    if ($request->qty > $product->stock) {
        return back()->withErrors([
            'qty_error' => 'Stok tidak mencukupi!'
        ]);
    }

    DB::transaction(function () use ($request, $product) {

        $subtotal = $product->harga * $request->qty;

        $no_nota = 'TRX-' . strtoupper(uniqid());

        // Simpan transaksi
        $transaction = Transaction::create([
            'no_nota' => $no_nota,
            'total_harga' => $subtotal,
        ]);

        // Simpan detail transaksi
        transaction_detail::create([
            'transaction_id' => $transaction->id,
            'product_id' => $product->id,
            'qty' => $request->qty,
            'harga_satuan' => $product->harga,
            'subtotal' => $subtotal,
        ]);

        // Kurangi stok
        $product->stock = $product->stock - $request->qty;
        $product->save();
    });

    return redirect()
        ->route('transactions.index')
        ->with('success', 'Transaksi berhasil disimpan');
        
}
}