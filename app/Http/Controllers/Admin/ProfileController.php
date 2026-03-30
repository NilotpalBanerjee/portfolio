<?php

namespace App\Http\Controllers\Admin;
use Illuminate\Support\Facades\Session;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Menus;
use App\Models\Pages;

class ProfileController extends Controller
{
    public function dashboard()
    {
        // Execute the queries and retrieve the results
        $menus = Menus::all();
        $pages = Pages::all();
    
        // Store the results in session (if needed)
        Session::put('menus_data', ['menus' => $menus, 'pages' => $pages]);
        
        // Return the view
        return view('backend.pages.dashboard');
    }
    
    
    
}
