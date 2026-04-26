<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
 use App\Models\LoyaltyLedger;

class AdminController extends Controller
{
    // 1. Main Dashboard
    public function index() {
        return view('admin.dashboard');
    }

    // 2. Loyalty Ledger
    public function ledgerIndex() {
    // We use .with('user') so we don't crash the database with 100 tiny queries
    $ledgers = LoyaltyLedger::with('user')->orderBy('Ledger_ID', 'desc')->get();

    return view('admin.ledger', compact('ledgers'));
    }

    // 3. Product List
    public function productsIndex() {
        $products = Product::all();
        return view('admin.products.index', compact('products'));
    }

    // 4. Show Create Form
    public function createProduct() {
        return view('admin.products.create');
    }

    // 5. Save New Product (Updated with Image Logic)
    public function storeProduct(Request $request) {
        $data = $request->all();

        if ($request->hasFile('Image_Path')) {
            // Stores file in storage/app/public/products
            $path = $request->file('Image_Path')->store('products', 'public');
            $data['Image_Path'] = $path;
        }

        Product::create($data);

        return redirect()->route('admin.products.index')->with('success', 'Product added successfully!');
    }

    // 6. Show Edit Form
    public function editProduct($id) {
        $product = Product::findOrFail($id);
        return view('admin.products.edit', compact('product'));
    }

    // 7. Save Edited Product
    public function updateProduct(Request $request, $id) {
        $product = Product::findOrFail($id);
        $data = $request->all();

        if ($request->hasFile('Image_Path')) {
            $path = $request->file('Image_Path')->store('products', 'public');
            $data['Image_Path'] = $path;
        }

        $product->update($data);

        return redirect()->route('admin.products.index')->with('success', 'Product updated!');
    }

    // 8. Delete Product
    public function destroyProduct($id) {
        Product::destroy($id);
        return redirect()->route('admin.products.index')->with('success', 'Product deleted!');
    }
}
