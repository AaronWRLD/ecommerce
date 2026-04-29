<?php

namespace App\Http\Controllers;

use App\Helpers\RecommendationHelper;
use Illuminate\Support\Facades\DB;

class DetailController extends Controller
{
    public function index($id)
    {
        $product = DB::table('Product_Catalog')
            ->where('Product_ID', $id)
            ->first();

        if (!$product) {
            return redirect()->route('shop.index')->with('error', 'Product not found.');
        }

        RecommendationHelper::trackProduct($product->Product_ID);
        RecommendationHelper::trackCategory($product->Category ?? null);

        $relatedProducts = DB::table('Product_Catalog')
            ->where('Category', $product->Category)
            ->where('Product_ID', '!=', $product->Product_ID)
            ->limit(4)
            ->get();

        $recommendedProducts = RecommendationHelper::getRecommendedProducts(4, [$product->Product_ID]);

        return view('shop.details', compact('product', 'relatedProducts', 'recommendedProducts'));
    }
}
