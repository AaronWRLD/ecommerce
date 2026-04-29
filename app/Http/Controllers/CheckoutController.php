<?php

namespace App\Http\Controllers;

use App\Helpers\LoyaltyHelper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Stripe\Stripe;
use Stripe\Checkout\Session as StripeSession;

class CheckoutController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('shop.index')->with('error', 'Your cart is empty.');
        }

        $totals = $this->calculateCheckoutTotals($cart);

        return view('checkout.index', [
            'cart' => $cart,
            'subtotal' => $totals['subtotal'],
            'totalPoints' => $totals['totalPoints'],
            'tier' => $totals['tier'],
            'discountRate' => $totals['discountRate'],
            'discountAmount' => $totals['discountAmount'],
            'deliveryFee' => $totals['deliveryFee'],
            'grandTotal' => $totals['grandTotal'],
        ]);
    }

    public function process(Request $request)
    {
        $request->validate([
            'full_name' => ['required', 'string', 'max:255'],
            'address' => ['required', 'string'],
            'city' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:50'],
        ]);

        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('shop.index')->with('error', 'Your cart is empty.');
        }

        $totals = $this->calculateCheckoutTotals($cart);

        session()->put('checkout_details', [
            'full_name' => $request->full_name,
            'address' => $request->address,
            'city' => $request->city,
            'phone' => $request->phone,
            'subtotal' => $totals['subtotal'],
            'total_points' => $totals['totalPoints'],
            'tier_name' => $totals['tier']['name'],
            'discount_rate' => $totals['discountRate'],
            'discount_amount' => $totals['discountAmount'],
            'delivery_fee' => $totals['deliveryFee'],
            'grand_total' => $totals['grandTotal'],
        ]);

        Stripe::setApiKey(config('services.stripe.secret'));

        $stripeSession = StripeSession::create([
            'payment_method_types' => ['card'],
            'mode' => 'payment',

            'line_items' => [
                [
                    'price_data' => [
                        'currency' => 'ttd',
                        'product_data' => [
                            'name' => 'ElderEaseTT Order',
                            'description' => 'Order total after ' . $totals['tier']['name'] . ' tier discount',
                        ],
                        'unit_amount' => (int) round($totals['grandTotal'] * 100),
                    ],
                    'quantity' => 1,
                ],
            ],

            'success_url' => route('checkout.success') . '?session_id={CHECKOUT_SESSION_ID}',
            'cancel_url' => route('checkout.cancel'),

            'metadata' => [
                'user_id' => Auth::user()->User_ID,
                'email' => Auth::user()->Email_Address,
                'tier' => $totals['tier']['name'],
                'discount_rate' => $totals['discountRate'],
                'discount_amount' => $totals['discountAmount'],
            ],
        ]);

        return redirect($stripeSession->url);
    }

    public function success(Request $request)
    {
        $sessionId = $request->query('session_id');

        if (!$sessionId) {
            return redirect()->route('checkout.index')->with('error', 'Missing Stripe payment session.');
        }

        Stripe::setApiKey(config('services.stripe.secret'));

        $stripeSession = StripeSession::retrieve($sessionId);

        if ($stripeSession->payment_status !== 'paid') {
            return redirect()->route('checkout.index')->with('error', 'Payment was not completed.');
        }

        $cart = session()->get('cart', []);
        $checkoutDetails = session()->get('checkout_details');
        $user = Auth::user();

        if (empty($cart) || !$checkoutDetails) {
            return redirect()->route('shop.index')->with('error', 'Checkout session expired.');
        }

        if (Schema::hasTable('orders')) {
            $existingOrder = DB::table('orders')
                ->where('Stripe_Session_ID', $sessionId)
                ->first();

            if ($existingOrder) {
                session()->forget('cart');
                session()->forget('checkout_details');

                return redirect()->route('home.index')->with('success', 'Payment already confirmed. Your order was placed successfully.');
            }
        }

        DB::transaction(function () use ($cart, $checkoutDetails, $user, $sessionId) {

            if (Schema::hasColumn('Product_Catalog', 'Stock_Quantity')) {
                foreach ($cart as $productId => $item) {
                    DB::table('Product_Catalog')
                        ->where('Product_ID', $productId)
                        ->decrement('Stock_Quantity', $item['quantity']);
                }
            }

            DB::table('User_Accounts')
                ->where('User_ID', $user->User_ID)
                ->increment('Current_Loyalty_Points', $checkoutDetails['total_points']);

            $newTotalPoints = DB::table('User_Accounts')
                ->where('User_ID', $user->User_ID)
                ->value('Current_Loyalty_Points');

            DB::table('Loyalty_Ledger')->insert([
                'User_ID' => $user->User_ID,
                'Points_Change' => $checkoutDetails['total_points'],
                'Total_Points_After' => $newTotalPoints,
                'Activity_Type' => 'Stripe Purchase',
                'Description' => 'Earned points from Stripe order. '
                    . $checkoutDetails['tier_name']
                    . ' tier discount saved $'
                    . number_format($checkoutDetails['discount_amount'], 2)
                    . '. Final paid total: $'
                    . number_format($checkoutDetails['grand_total'], 2),
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            if (Schema::hasTable('orders')) {
                $orderData = [
                    'User_ID' => $user->User_ID,
                    'Stripe_Session_ID' => $sessionId,
                    'Full_Name' => $checkoutDetails['full_name'],
                    'Delivery_Address' => $checkoutDetails['address'],
                    'City' => $checkoutDetails['city'],
                    'Phone' => $checkoutDetails['phone'],
                    'Subtotal' => $checkoutDetails['subtotal'],
                    'Delivery_Fee' => $checkoutDetails['delivery_fee'],
                    'Total_Amount' => $checkoutDetails['grand_total'],
                    'Total_Points_Earned' => $checkoutDetails['total_points'],
                    'Payment_Method' => 'Stripe',
                    'Payment_Status' => 'Paid',
                    'Order_Status' => 'Processing',
                    'created_at' => now(),
                    'updated_at' => now(),
                ];

                if (Schema::hasColumn('orders', 'Tier_Name')) {
                    $orderData['Tier_Name'] = $checkoutDetails['tier_name'];
                }

                if (Schema::hasColumn('orders', 'Discount_Rate')) {
                    $orderData['Discount_Rate'] = $checkoutDetails['discount_rate'];
                }

                if (Schema::hasColumn('orders', 'Discount_Amount')) {
                    $orderData['Discount_Amount'] = $checkoutDetails['discount_amount'];
                }

                $orderId = DB::table('orders')->insertGetId($orderData);

                if (Schema::hasTable('Order_Items')) {
                    foreach ($cart as $productId => $item) {
                        DB::table('Order_Items')->insert([
                            'Order_ID' => $orderId,
                            'Product_ID' => $productId,
                            'Product_Name' => $item['name'],
                            'Quantity' => $item['quantity'],
                            'Unit_Price' => $item['price'],
                            'Line_Total' => $item['price'] * $item['quantity'],
                            'Points_Earned' => ($item['points'] ?? 0) * $item['quantity'],
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                    }
                }
            }
        });

        session()->forget('cart');
        session()->forget('checkout_details');

        return redirect()->route('home.index')->with(
            'success',
            'Stripe payment successful! Your '
                . $checkoutDetails['tier_name']
                . ' tier discount saved you $'
                . number_format($checkoutDetails['discount_amount'], 2)
                . '. You earned '
                . $checkoutDetails['total_points']
                . ' loyalty points.'
        );
    }

    public function cancel()
    {
        return redirect()->route('checkout.index')->with('error', 'Stripe payment was cancelled. Your cart is still saved.');
    }

    private function calculateCheckoutTotals(array $cart): array
    {
        $subtotal = 0;
        $totalPoints = 0;

        foreach ($cart as $item) {
            $itemPrice = $item['price'] ?? 0;
            $itemQuantity = $item['quantity'] ?? 1;
            $itemPoints = $item['points'] ?? LoyaltyHelper::pointsForPrice($itemPrice);

            $subtotal += $itemPrice * $itemQuantity;
            $totalPoints += $itemPoints * $itemQuantity;
        }

        $user = Auth::user();

        $currentPoints = $user->Current_Loyalty_Points ?? 0;
        $tier = LoyaltyHelper::getTier($currentPoints);

        $discountRate = $tier['discount'];
        $discountAmount = round($subtotal * ($discountRate / 100), 2);

        $deliveryFee = 0;
        $grandTotal = max(0, $subtotal - $discountAmount + $deliveryFee);

        return [
            'subtotal' => $subtotal,
            'totalPoints' => $totalPoints,
            'tier' => $tier,
            'discountRate' => $discountRate,
            'discountAmount' => $discountAmount,
            'deliveryFee' => $deliveryFee,
            'grandTotal' => $grandTotal,
        ];
    }
}
