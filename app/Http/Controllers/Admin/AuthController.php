<?php

namespace App\Http\Controllers\Admin;
use Illuminate\Support\Facades\Session;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;


class AuthController extends Controller
{
    public function getLogin()
    {
        return view('backend.pages.login');
    }

    public function postLogin(Request $request)
    {
        // Validate the request input
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        // Attempt to log the user in
        if (auth()->attempt([
            'email' => $request->email,
            'password' => $request->password
        ])) {
            // Fetch menus and pages only if login is successful
            

            // Store user info and menus/pages in session
            Session::put('user_info', auth()->user());
            // Redirect to the dashboard with a success message
            return redirect()->route('dashboard')->with('success', 'Login successful');
        }

        // Redirect back with an error message if authentication fails
        return redirect()->back()->with('error', 'Invalid credentials');
    }

    public function logout(Request $request)
{
    // Logout the user and forget the menus session
    auth()->logout();
    session()->forget('user_info');
    session()->forget('menus');

    // Prevent caching of the logout page and previous pages
    return redirect()->route('getLogin')
                     ->with('success', 'You have been successfully logged out')
                     ->header('Cache-Control', 'no-store, no-cache, must-revalidate, post-check=0, pre-check=0');
}

}
