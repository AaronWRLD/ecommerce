<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        return view('profile.index', compact('user'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'Firstname' => ['required', 'string', 'max:255'],
            'Lastname' => ['required', 'string', 'max:255'],
            'Email_Address' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('User_Accounts', 'Email_Address')->ignore($user->User_ID, 'User_ID'),
            ],
            'Contact_Number' => ['required', 'string', 'max:15'],
            'Home_Address' => ['required', 'string'],
            'Relationship_To_Patient' => ['required', 'string'],
            'Patient_Setting' => ['required', 'string'],
            'Home_Name' => ['required_if:Patient_Setting,Elderly Home', 'nullable', 'string', 'max:255'],
            'Home_Location' => ['required_if:Patient_Setting,Elderly Home', 'nullable', 'string', 'max:255'],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);

        $user->Firstname = $request->Firstname;
        $user->Lastname = $request->Lastname;
        $user->Email_Address = $request->Email_Address;
        $user->Contact_Number = $request->Contact_Number;
        $user->Home_Address = $request->Home_Address;
        $user->Relationship_To_Patient = $request->Relationship_To_Patient;
        $user->Patient_Setting = $request->Patient_Setting;

        if ($request->Patient_Setting === 'Elderly Home') {
            $user->Home_Name = $request->Home_Name;
            $user->Home_Location = $request->Home_Location;
        } else {
            $user->Home_Name = null;
            $user->Home_Location = null;
        }

        if ($request->filled('password')) {
            $user->Password_Hash = Hash::make($request->password);
        }

        $user->save();

        return redirect()->route('profile')->with('success', 'Profile updated successfully!');
    }
}
