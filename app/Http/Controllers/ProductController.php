<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Display a listing of medical supplies for caregivers.
     */
    public function index()
    {
        // 1. Fetch all products from the table we seeded
        $products = DB::table('Product_Catalog')->get();

        // 2. Pass them to the 'store' or 'shop' view
        // Based on your routes, we'll call this shop.index
        return view('shop.index', compact('products'));
    }
}
