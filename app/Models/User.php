<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * Map this model to your custom student-professional table name.
     */
    protected $table = 'User_Accounts';

    /**
     * Define your custom Primary Key.
     */
    protected $primaryKey = 'User_ID';

    /**
     * The attributes that are mass assignable.
     * These MUST match the names in your Migration file.
     */
    protected $fillable = [
        'Firstname',
        'Lastname',
        'Email_Address',
        'Password_Hash',
        'Contact_Number',
        'Home_Address',
        'Relationship_To_Patient',
        'Patient_Setting',
        'Home_Name',
        'Home_Location',
        'Current_Loyalty_Points',
        'Account_Status',
    ];

    /**
     * Attributes hidden for security.
     */
    protected $hidden = [
        'Password_Hash',
        'remember_token',
    ];

    /**
     * Tell Laravel to use 'Password_Hash' instead of 'password' for authentication.
     */
    public function getAuthPassword()
    {
        return $this->Password_Hash;
    }

    /**
     * Casting for dates and types.
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'Password_Hash' => 'hashed',
        ];
    }

    /**
     * =============== RELATIONSHIPS  ===============
     */

    // Example: If you have a loyalty ledger later
    /*
    public function loyaltyTransactions()
    {
        return $this->hasMany(Loyalty_Ledger::class, 'User_ID', 'User_ID');
    }
    */

    /**
     * =============== FUNCTIONS  ===============
     */

    public function getGroups(): array
    {
        return [];
    }
}
