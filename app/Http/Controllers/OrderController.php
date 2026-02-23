<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Stationary;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            // table name should be plural 'stationaries' to match the model/table
            'product_id' => 'required|exists:stationaries,id',
            'qty' => 'required|integer|min:1',
            'payment' => 'required|in:qris,cod,transfer'
        ]);

        $product = Stationary::findOrFail($request->product_id);

        $total = $product->price * $request->qty;

        Order::create([
            'user_id' => Auth::id(),
            'stationary_id' => $product->id,
            'qty' => $request->qty,
            'total_price' => $total,
            'payment' => $request->payment,
            'status' => 'pending'
        ]);

        return back()->with('success','Order berhasil dibuat!');
    }

    public function index()
{
    $orders = Order::with('product')
        ->where('user_id', auth()->id())
        ->latest()
        ->get();

    return view('orders.index', compact('orders'));
}

}
