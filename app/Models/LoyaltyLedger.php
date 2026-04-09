<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LoyaltyLedger extends Model
{
    protected $table = 'Loyalty_Ledger';
    protected $primaryKey = 'Ledger_ID';

    protected $fillable = [
        'User_ID',
        'Points_Change',
        'Activity_Type',
        'Description',
    ];

    // This links the Ledger back to the User
    public function user()
    {
        return $this->belongsTo(User::class, 'User_ID');
    }
}
