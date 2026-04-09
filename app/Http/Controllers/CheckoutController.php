<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\LoyaltyLedger;

class CheckoutController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->route('shop.index')->with('error', 'Your cart is empty!');
        }
        return view('checkout.index', compact('cart'));
    }

    public function process(Request $request)
    {
        $cart = session()->get('cart', []);
        $user = auth()->user();

        $pointsToEarn = 0;
        foreach ($cart as $item) {
            $pointsToEarn += ($item['points'] * $item['quantity']);
        }

        // Use a Transaction to ensure everything saves together
        DB::transaction(function () use ($user, $pointsToEarn, $cart) {

            // 1. Update User's Total Points
            DB::table('User_Accounts')
                ->where('User_ID', $user->User_ID)
                ->increment('Current_Loyalty_Points', $pointsToEarn);

            // 2. Create the Ledger Entry
            DB::table('Loyalty_Ledger')->insert([
                'User_ID' => $user->User_ID,
                'Points_Change' => $pointsToEarn,
                'Activity_Type' => 'Purchase',
                'Description' => 'Earned points from medical supply order',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        });

        // 3. Clear the Cart
        session()->forget('cart');

        return redirect()->route('home')->with('success', "Order placed! You earned $pointsToEarn points!");
    }
}
