<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index()
    {
        $orders = DB::table('orders')
            ->where('User_ID', Auth::user()->User_ID)
            ->orderBy('Order_ID', 'desc')
            ->paginate(10);

        return view('orders.index', compact('orders'));
    }

    public function show($id)
    {
        $order = DB::table('orders')
            ->where('Order_ID', $id)
            ->where('User_ID', Auth::user()->User_ID)
            ->first();

        if (!$order) {
            return redirect()->route('orders.index')->with('error', 'Order not found.');
        }

        $items = DB::table('Order_Items')
            ->where('Order_ID', $order->Order_ID)
            ->get();

        return view('orders.show', compact('order', 'items'));
    }
}
