<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class WifiPortalController extends Controller
{
    public function showLogin()
    {
        return view('wifi.login');
    }

    public function processLogin(Request $request)
    {
        // 1. Validate username and password inputs
        $request->validate([
            'username' => 'required|string',
            'password' => 'required',
        ]);

        // 2. Set allowed credentials for testing
        $validUsername = 'tendai_guest';
        $validPassword = 'wifi123';

        // 3. Check if entered details match
        if ($request->input('username') === $validUsername && $request->input('password') === $validPassword) {
            
            // ✅ SUCCESS: Pass the username to the success screen
            return redirect()->route('wifi.success')->with('guestName', $request->input('username'));
        }

        // ❌ DENIED: Return back with rejection message
        return back()->with('error', 'Access Denied: Invalid Username or Password.');
    }

    public function showSuccess()
    {
        return view('wifi.success');
    }
}