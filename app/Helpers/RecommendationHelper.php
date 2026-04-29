<?php

namespace App\Helpers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Session;

class RecommendationHelper
{
    public static function trackSearch(?string $searchTerm): void
    {
        if (!$searchTerm) {
            return;
        }

        $searchTerm = strtolower(trim($searchTerm));

        if ($searchTerm === '') {
            return;
        }

        $searches = Session::get('recommendation_searches', []);

        array_unshift($searches, $searchTerm);

        $searches = array_values(array_unique($searches));
        $searches = array_slice($searches, 0, 10);

        Session::put('recommendation_searches', $searches);
    }

    public static function trackCategory(?string $category): void
    {
        if (!$category) {
            return;
        }

        $category = strtolower(trim($category));

        if ($category === '') {
            return;
        }

        $categories = Session::get('recommendation_categories', []);

        array_unshift($categories, $category);

        $categories = array_values(array_unique($categories));
        $categories = array_slice($categories, 0, 10);

        Session::put('recommendation_categories', $categories);
    }

    public static function trackProduct($productId): void
    {
        if (!$productId) {
            return;
        }

        $viewedProducts = Session::get('recommendation_viewed_products', []);

        array_unshift($viewedProducts, (int) $productId);

        $viewedProducts = array_values(array_unique($viewedProducts));
        $viewedProducts = array_slice($viewedProducts, 0, 10);

        Session::put('recommendation_viewed_products', $viewedProducts);
    }

    public static function getRecommendedProducts(int $limit = 4, array $excludeIds = [])
    {
        $searches = Session::get('recommendation_searches', []);
        $categories = Session::get('recommendation_categories', []);
        $viewedProducts = Session::get('recommendation_viewed_products', []);

        $products = DB::table('Product_Catalog')
            ->whereNotIn('Product_ID', $excludeIds)
            ->limit(80)
            ->get();

        if ($products->isEmpty()) {
            return collect();
        }

        $scoredProducts = $products->map(function ($product) use ($searches, $categories, $viewedProducts) {
            $score = 0;

            $productName = strtolower($product->Product_Name ?? '');
            $category = strtolower($product->Category ?? '');
            $description = strtolower($product->Description ?? '');

            foreach ($categories as $savedCategory) {
                if ($category === $savedCategory) {
                    $score += 8;
                }

                if (str_contains($category, $savedCategory)) {
                    $score += 5;
                }
            }

            foreach ($searches as $search) {
                if (str_contains($productName, $search)) {
                    $score += 7;
                }

                if (str_contains($category, $search)) {
                    $score += 5;
                }

                if (str_contains($description, $search)) {
                    $score += 3;
                }
            }

            foreach ($viewedProducts as $viewedProductId) {
                if ((int) $product->Product_ID === (int) $viewedProductId) {
                    $score += 1;
                }
            }

            if (Schema::hasColumn('Product_Catalog', 'Is_Featured') && isset($product->Is_Featured) && $product->Is_Featured == 1) {
                $score += 2;
            }

            $product->recommendation_score = $score;

            return $product;
        });

        $recommended = $scoredProducts
            ->filter(function ($product) {
                return $product->recommendation_score > 0;
            })
            ->sortByDesc('recommendation_score')
            ->values()
            ->take($limit);

        if ($recommended->count() > 0) {
            return $recommended;
        }

        return DB::table('Product_Catalog')
            ->whereNotIn('Product_ID', $excludeIds)
            ->orderBy('Product_ID', 'desc')
            ->limit($limit)
            ->get();
    }

    public static function reset(): void
    {
        Session::forget('recommendation_searches');
        Session::forget('recommendation_categories');
        Session::forget('recommendation_viewed_products');
    }
}
