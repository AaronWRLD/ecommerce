<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class CheckoutController extends Controller
{
    /**
     * Display the checkout page with cart summary.
     */
    public function index()
    {
        // Only allow logged-in users to access checkout
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Please login to complete your order.');
        }

        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('shop.index')->with('error', 'Your cart is empty!');
        }

        return view('checkout.index', compact('cart'));
    }

    /**
     * Process the order, update points, and record in ledger.
     */
    public function process(Request $request)
    {
        $cart = session()->get('cart', []);
        $user = Auth::user();

        // 1. Safety Check
        if (empty($cart)) {
            return redirect()->route('shop.index')->with('error', 'Cart is empty.');
        }

        // 2. Calculate Total Points to Earn
        $pointsToEarn = 0;
        foreach ($cart as $item) {
            $pointsToEarn += ($item['points'] * $item['quantity']);
        }

        // 3. Database Transaction (All or Nothing)
        DB::transaction(function () use ($user, $pointsToEarn) {

            // Update User's Total Points in User_Accounts table
            DB::table('User_Accounts')
                ->where('User_ID', $user->User_ID)
                ->increment('Current_Loyalty_Points', $pointsToEarn);

            // Fetch the new total for audit purposes
            $newTotal = DB::table('User_Accounts')
                ->where('User_ID', $user->User_ID)
                ->value('Current_Loyalty_Points');

            // Insert record into Loyalty_Ledger
            DB::table('Loyalty_Ledger')->insert([
                'User_ID' => $user->User_ID,
                'Points_Change' => $pointsToEarn,
                'Total_Points_After' => $newTotal,
                'Activity_Type' => 'Purchase',
                'Description' => 'Earned points from medical supply order',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        });

        // 4. Clear the Session Cart
        session()->forget('cart');

        // 5. Redirect back home with the win!
        return redirect()->route('home.index')->with('success', "Order placed successfully! You earned $pointsToEarn loyalty points.");
    }
}
