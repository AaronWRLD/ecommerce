<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\LoyaltyLedger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    public function index()
    {
        $totalProducts = DB::table('Product_Catalog')->count();

        $totalUsers = DB::table('User_Accounts')->count();

        $totalPoints = DB::table('User_Accounts')
            ->sum('Current_Loyalty_Points');

        $totalOrders = Schema::hasTable('orders')
            ? DB::table('orders')->count()
            : 0;

        $recentOrders = Schema::hasTable('orders')
            ? DB::table('orders')->orderBy('Order_ID', 'desc')->limit(5)->get()
            : collect();

        return view('admin.dashboard', compact(
            'totalProducts',
            'totalUsers',
            'totalPoints',
            'totalOrders',
            'recentOrders'
        ));
    }

    public function ledgerIndex()
    {
        $ledgers = LoyaltyLedger::with('user')
            ->orderBy('Ledger_ID', 'desc')
            ->paginate(15);

        return view('admin.ledger', compact('ledgers'));
    }

    public function productsIndex()
    {
        $products = Product::orderBy('Product_ID', 'desc')->paginate(10);

        return view('admin.products.index', compact('products'));
    }

    public function createProduct()
    {
        return view('admin.products.create');
    }

    public function storeProduct(Request $request)
    {
        $data = $request->validate([
            'Product_Name' => ['required', 'string', 'max:255'],
            'Category' => ['required', 'string', 'max:255'],
            'Price' => ['required', 'numeric', 'min:0'],
            'Stock_Count' => ['required', 'integer', 'min:0'],
            'Points_Value' => ['nullable', 'integer', 'min:0'],
            'Description' => ['nullable', 'string'],
            'Image_Path' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);

        if ($request->hasFile('Image_Path')) {
            $data['Image_Path'] = $request->file('Image_Path')->store('products', 'public');
        }

        $data['Is_Featured'] = $request->has('Is_Featured') ? 1 : 0;
        $data['Average_Rating'] = 0;

        Product::create($data);

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Product added successfully.');
    }

    public function editProduct($id)
    {
        $product = Product::findOrFail($id);

        return view('admin.products.edit', compact('product'));
    }

    public function updateProduct(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $data = $request->validate([
            'Product_Name' => ['required', 'string', 'max:255'],
            'Category' => ['required', 'string', 'max:255'],
            'Price' => ['required', 'numeric', 'min:0'],
            'Stock_Count' => ['required', 'integer', 'min:0'],
            'Points_Value' => ['nullable', 'integer', 'min:0'],
            'Description' => ['nullable', 'string'],
            'Image_Path' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);

        if ($request->hasFile('Image_Path')) {
            if ($product->Image_Path && Storage::disk('public')->exists($product->Image_Path)) {
                Storage::disk('public')->delete($product->Image_Path);
            }

            $data['Image_Path'] = $request->file('Image_Path')->store('products', 'public');
        }

        $data['Is_Featured'] = $request->has('Is_Featured') ? 1 : 0;

        $product->update($data);

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Product updated successfully.');
    }

    public function destroyProduct($id)
    {
        $product = Product::findOrFail($id);

        if ($product->Image_Path && Storage::disk('public')->exists($product->Image_Path)) {
            Storage::disk('public')->delete($product->Image_Path);
        }

        $product->delete();

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Product deleted successfully.');
    }

    public function ordersIndex()
    {
        if (!Schema::hasTable('orders')) {
            return view('admin.orders.index', ['orders' => collect()]);
        }

        $orders = DB::table('orders')
            ->orderBy('Order_ID', 'desc')
            ->paginate(10);

        return view('admin.orders.index', compact('orders'));
    }

    public function showOrder($id)
    {
        $order = DB::table('orders')
            ->where('Order_ID', $id)
            ->first();

        if (!$order) {
            return redirect()->route('admin.orders.index')->with('error', 'Order not found.');
        }

        $items = DB::table('Order_Items')
            ->where('Order_ID', $order->Order_ID)
            ->get();

        return view('admin.orders.show', compact('order', 'items'));
    }

    public function updateOrderStatus(Request $request, $id)
    {
        $request->validate([
            'Order_Status' => ['required', 'string', 'max:50'],
        ]);

        DB::table('orders')
            ->where('Order_ID', $id)
            ->update([
                'Order_Status' => $request->Order_Status,
                'updated_at' => now(),
            ]);

        return redirect()
            ->route('admin.orders.show', $id)
            ->with('success', 'Order status updated successfully.');
    }
}
