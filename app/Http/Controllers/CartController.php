<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CartController extends Controller
{
    /**
     * Display the shopping cart.
     */
    public function index()
    {
        $cart = session()->get('cart', []);
        return view('cart.index', compact('cart'));
    }

    /**
     * This handles updating quantities from the cart page.
     */
    public function update(Request $request)
    {
        if($request->id && $request->quantity) {
            $cart = session()->get('cart', []);
            $cart[$request->id]["quantity"] = $request->quantity;
            session()->put('cart', $cart);
            return redirect()->back()->with('success', 'Cart updated successfully!');
        }
    }

    /**
     * Add a product to the session-based cart.
     * UPDATED: Now uses Request to grab the ID from the form
     */
    public function addToCartFromStore(Request $request)
    {
        // 🚨 Grab the ID from the hidden input field in your form 🚨
        $id = $request->input('product_id');

        if (!$id) {
            return redirect()->back()->with('error', 'No product specified!');
        }

        // Using your exact DB table name 'Product_Catalog'
        $product = DB::table('Product_Catalog')->where('Product_ID', $id)->first();

        if (!$product) {
            return redirect()->back()->with('error', 'Product not found!');
        }

        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            $cart[$id]['quantity']++;
        } else {
            $cart[$id] = [
                "name" => $product->Product_Name,
                "quantity" => 1,
                "price" => $product->Price,
                "points" => $product->Points_Value,
                "image" => $product->Image_Path ?? 'template_default/images/product-placeholder.jpg'
            ];
        }

        session()->put('cart', $cart);
        return redirect()->back()->with('success', 'Added to cart!');
    }

    /**
     * Remove an item from the cart.
     */
    public function destroy($id)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            unset($cart[$id]);
            session()->put('cart', $cart);
        }

        return redirect()->back()->with('success', 'Product removed!');
    }
}
