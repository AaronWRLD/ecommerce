<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LoyaltyLedger extends Model
{
    // Update this to your ACTUAL table name from phpMyAdmin
    protected $table = 'Loyalty_Ledger';
    protected $primaryKey = 'Ledger_ID';
    protected $guarded = [];

    // This links the ledger entry to the User
    public function user()
    {
        return $this->belongsTo(User::class, 'User_ID', 'User_ID');
    }
}

