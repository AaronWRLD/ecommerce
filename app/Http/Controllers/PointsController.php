<?php

namespace App\Http\Controllers;

use App\Models\LoyaltyLedger;
use App\Helpers\LoyaltyHelper;
use Illuminate\Support\Facades\Auth;

class PointsController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $currentPoints = $user->Current_Loyalty_Points ?? 0;

        $tier = LoyaltyHelper::getTier($currentPoints);
        $progress = LoyaltyHelper::getProgress($currentPoints);
        $pointsUntilNextTier = LoyaltyHelper::pointsUntilNextTier($currentPoints);
        $tiers = LoyaltyHelper::getAllTiers();

        $transactions = LoyaltyLedger::where('User_ID', $user->User_ID)
            ->orderBy('Ledger_ID', 'desc')
            ->limit(10)
            ->get();

        return view('points.index', compact(
            'user',
            'currentPoints',
            'tier',
            'progress',
            'pointsUntilNextTier',
            'tiers',
            'transactions'
        ));
    }
}
