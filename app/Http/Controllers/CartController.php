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
        // Retrieve the cart from the session
        $cart = session()->get('cart', []);

        // Return the cart view with the data
        return view('cart.index', compact('cart'));
    }

    /**
     * This handles updating quantities from the cart page.
     */
    public function store(Request $request)
    {
        // Implementation for updating quantities would go here
        return redirect()->back()->with('success', 'Cart updated!');
    }

    /**
     * Add a product to the session-based cart.
     */
    public function addToCartFromStore($id)
    {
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
                "image" => $product->Image_Path ?? 'https://via.placeholder.com/150'
            ];
        }

        session()->put('cart', $cart);

        return redirect()->back()->with('success', 'Product added to cart successfully!');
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

        return redirect()->back()->with('success', 'Product removed successfully!');
    }
}
