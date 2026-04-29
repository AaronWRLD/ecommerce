<?php

namespace App\Http\Controllers;

use App\Helpers\RecommendationHelper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = DB::table('Product_Catalog');

        if ($request->filled('search')) {
            RecommendationHelper::trackSearch($request->search);

            $query->where(function ($q) use ($request) {
                $q->where('Product_Name', 'like', '%' . $request->search . '%')
                  ->orWhere('Category', 'like', '%' . $request->search . '%')
                  ->orWhere('Description', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->filled('category')) {
            RecommendationHelper::trackCategory($request->category);

            $query->where('Category', $request->category);
        }

        if ($request->sort === 'price_low') {
            $query->orderBy('Price', 'asc');
        } elseif ($request->sort === 'price_high') {
            $query->orderBy('Price', 'desc');
        } elseif ($request->sort === 'name_az') {
            $query->orderBy('Product_Name', 'asc');
        } else {
            $query->orderBy('Product_ID', 'desc');
        }

        $products = $query->paginate(9)->appends($request->query());

        $categories = DB::table('Product_Catalog')
            ->select('Category')
            ->whereNotNull('Category')
            ->where('Category', '!=', '')
            ->distinct()
            ->orderBy('Category')
            ->pluck('Category');

        $recommendedProducts = RecommendationHelper::getRecommendedProducts(4);

        return view('shop.index', compact('products', 'categories', 'recommendedProducts'));
    }
}
