<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProductController extends Controller
{
    /**
     * Pulls data from the 'product_catalog' table
     */
    public function index(Request $request)
    {
        // 1. Initialize query on your specific table name
        $query = DB::table('product_catalog');

        // 2. Search by Product_Name
        if ($request->filled('search')) {
            $query->where('Product_Name', 'like', '%' . $request->search . '%');
        }

        // 3. Filter by Category
        if ($request->filled('category')) {
            $query->where('Category', $request->category);
        }

        // 4. Sorting Logic
        if ($request->sort == 'price_low') {
            $query->orderBy('Price', 'asc');
        } elseif ($request->sort == 'price_high') {
            $query->orderBy('Price', 'desc');
        } else {
            $query->latest('created_at');
        }

        // 5. Paginate results (9 per page)
        $products = $query->paginate(9);

        return view('shop.index', compact('products'));
    }
}
