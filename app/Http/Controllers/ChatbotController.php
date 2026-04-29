<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ChatbotController extends Controller
{
    public function ask(Request $request)
    {
        $request->validate([
            'message' => ['required', 'string', 'max:500'],
        ]);

        $message = strtolower(trim($request->message));

        if ($this->containsAny($message, ['hello', 'hi', 'hey', 'good morning', 'good evening'])) {
            return response()->json([
                'reply' => 'Hello! I am the ElderEaseTT assistant. Tell me what type of elderly or hospice care product you need, such as mobility, bathing, bedding, wound care, or daily care supplies.',
                'products' => [],
            ]);
        }

        if ($this->containsAny($message, ['delivery', 'shipping', 'ship', 'deliver'])) {
            return response()->json([
                'reply' => 'ElderEaseTT currently offers delivery support across Trinidad and Tobago. You can confirm your delivery address during checkout.',
                'products' => [],
            ]);
        }

        if ($this->containsAny($message, ['points', 'loyalty', 'tier', 'discount', 'rewards'])) {
            return response()->json([
                'reply' => 'You earn loyalty points when you purchase products. Your points place you into Bronze, Silver, Gold, or Platinum tiers, which can unlock future discounts at checkout.',
                'products' => [],
            ]);
        }

        if ($this->containsAny($message, ['payment', 'pay', 'stripe', 'card', 'checkout'])) {
            return response()->json([
                'reply' => 'You can pay securely through Stripe during checkout. The system also applies your tier discount before payment.',
                'products' => [],
            ]);
        }

        $keywords = $this->getProductKeywords($message);
        $products = $this->searchProducts($keywords);

        if ($products->count() > 0) {
            return response()->json([
                'reply' => 'Based on your message, these products may be suitable:',
                'products' => $products,
            ]);
        }

        return response()->json([
            'reply' => 'I could not find an exact match, but you can try searching for terms like wheelchair, walker, bed, bath chair, wound care, diapers, or mobility support.',
            'products' => [],
        ]);
    }

    private function getProductKeywords($message)
    {
        $keywordMap = [
            'mobility' => ['mobility', 'wheelchair', 'walker', 'walking', 'cane', 'crutch', 'move around', 'cannot walk'],
            'bedding' => ['bed', 'mattress', 'pillow', 'bed rail', 'hospital bed', 'sleep', 'lying down'],
            'bathroom' => ['bath', 'bathing', 'shower', 'toilet', 'commode', 'bath chair', 'bathroom'],
            'daily care' => ['diaper', 'wipes', 'gloves', 'pads', 'adult diaper', 'incontinence'],
            'wound care' => ['wound', 'bandage', 'gauze', 'dressing', 'plaster', 'cut', 'sore'],
            'hospice' => ['hospice', 'terminal', 'palliative', 'comfort care'],
            'safety' => ['safety', 'fall', 'falling', 'support', 'rail', 'grab bar'],
        ];

        $keywords = [];

        foreach ($keywordMap as $category => $terms) {
            foreach ($terms as $term) {
                if (str_contains($message, $term)) {
                    $keywords[] = $category;
                    $keywords[] = $term;
                }
            }
        }

        if (empty($keywords)) {
            $words = explode(' ', $message);

            foreach ($words as $word) {
                $word = trim($word);

                if (strlen($word) > 3) {
                    $keywords[] = $word;
                }
            }
        }

        return array_unique($keywords);
    }

    private function searchProducts($keywords)
    {
        if (empty($keywords)) {
            return collect();
        }

        $query = DB::table('Product_Catalog');

        $query->where(function ($q) use ($keywords) {
            foreach ($keywords as $keyword) {
                $q->orWhere('Product_Name', 'like', '%' . $keyword . '%')
                  ->orWhere('Category', 'like', '%' . $keyword . '%')
                  ->orWhere('Description', 'like', '%' . $keyword . '%');
            }
        });

        return $query
            ->limit(4)
            ->get()
            ->map(function ($product) {
                return [
                    'id' => $product->Product_ID,
                    'name' => $product->Product_Name,
                    'category' => $product->Category ?? 'Medical Supply',
                    'price' => number_format($product->Price, 2),
                    'url' => route('shop.details', $product->Product_ID),
                    'image' => $product->Image_Path
                        ? asset('storage/' . $product->Image_Path)
                        : asset('template_default/images/product-1.jpg'),
                ];
            });
    }

    private function containsAny($message, array $words)
    {
        foreach ($words as $word) {
            if (str_contains($message, $word)) {
                return true;
            }
        }

        return false;
    }
}
