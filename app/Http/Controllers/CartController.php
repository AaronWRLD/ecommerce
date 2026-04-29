<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CartController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);

        return view('cart.index', compact('cart'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'product_id' => ['required'],
        ]);

        return $this->addProductToCart($request->product_id, 1);
    }

    public function add($id)
    {
        return $this->addProductToCart($id, 1);
    }

    private function addProductToCart($id, $quantity = 1)
    {
        $product = DB::table('Product_Catalog')
            ->where('Product_ID', $id)
            ->first();

        if (!$product) {
            return redirect()->back()->with('error', 'Product not found.');
        }

        if (isset($product->Stock_Quantity) && $product->Stock_Quantity <= 0) {
            return redirect()->back()->with('error', 'This product is currently out of stock.');
        }

        $cart = session()->get('cart', []);

        $currentQuantity = $cart[$id]['quantity'] ?? 0;
        $newQuantity = $currentQuantity + $quantity;

        if (isset($product->Stock_Quantity) && $newQuantity > $product->Stock_Quantity) {
            return redirect()->back()->with('error', 'Not enough stock available for this product.');
        }

        $cart[$id] = [
            'name' => $product->Product_Name,
            'quantity' => $newQuantity,
            'price' => $product->Price,
            'points' => $product->Points_Value ?? floor($product->Price / 10),
            'image' => $product->Image_Path ?? 'template_default/images/product-1.jpg',
            'category' => $product->Category ?? 'Medical Supply',
        ];

        session()->put('cart', $cart);

        return redirect()->back()->with('success', 'Product added to cart successfully!');
    }

    public function update(Request $request)
    {
        $cart = session()->get('cart', []);

        if ($request->has('id') && $request->has('quantity')) {
            $id = $request->id;
            $quantity = max(1, (int) $request->quantity);

            if (!isset($cart[$id])) {
                return redirect()->back()->with('error', 'Cart item not found.');
            }

            $product = DB::table('Product_Catalog')
                ->where('Product_ID', $id)
                ->first();

            if ($product && isset($product->Stock_Quantity) && $quantity > $product->Stock_Quantity) {
                return redirect()->back()->with('error', 'Not enough stock available.');
            }

            $cart[$id]['quantity'] = $quantity;
            session()->put('cart', $cart);

            return redirect()->back()->with('success', 'Cart updated successfully!');
        }

        return redirect()->back()->with('error', 'Unable to update cart.');
    }

    public function destroy($id)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            unset($cart[$id]);
            session()->put('cart', $cart);
        }

        return redirect()->back()->with('success', 'Product removed from cart.');
    }

    public function clear()
    {
        session()->forget('cart');

        return redirect()->route('cart.index')->with('success', 'Cart cleared successfully.');
    }
}
