<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class RegisterController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Register Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles the registration of new users as well as their
    | validation and creation. By default this controller uses a trait to
    | provide this functionality without requiring any additional code.
    |
    */

    use RegistersUsers;

    /**
     * Where to redirect users after registration.
     */
    protected $redirectTo = '/home';

    /**
     * Create a new controller instance.
     */
    public function __construct()
    {
        $this->middleware('guest');
    }

    /**
     * Get a validator for an incoming registration request.
     */
    protected function validator(array $data)
    {
        return Validator::make($data, [
            'Firstname' => ['required', 'string', 'max:255'],
            'Lastname' => ['required', 'string', 'max:255'],
            'Email_Address' => ['required', 'string', 'email', 'max:255', 'unique:User_Accounts,Email_Address'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'Contact_Number' => ['required', 'string', 'max:15'],
            'Home_Address' => ['required', 'string'],
            'Relationship_To_Patient' => ['required', 'string'],
            'Patient_Setting' => ['required', 'string'],
            // Conditional validation for Elderly Home
            'Home_Name' => ['required_if:Patient_Setting,Elderly Home'],
            'Home_Location' => ['required_if:Patient_Setting,Elderly Home'],
        ]);
    }

    /**
     * Create a new user instance after a valid registration.
     */
    protected function create(array $data)
    {
        return User::create([
            'Firstname' => $data['Firstname'],
            'Lastname' => $data['Lastname'],
            'Email_Address' => $data['Email_Address'],
            'Password_Hash' => Hash::make($data['password']),
            'Contact_Number' => $data['Contact_Number'],
            'Home_Address' => $data['Home_Address'],
            'Relationship_To_Patient' => $data['Relationship_To_Patient'],
            'Patient_Setting' => $data['Patient_Setting'],
            'Home_Name' => $data['Home_Name'] ?? null,
            'Home_Location' => $data['Home_Location'] ?? null,
            'Current_Loyalty_Points' => 0,
            'Account_Status' => 'Active',
        ]);
    }
}
