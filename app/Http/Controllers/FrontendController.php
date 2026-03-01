<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Product;

class FrontendController extends Controller
{
    /**
     * Display the marketplace home page.
     */
    public function index()
    {
        // For now, we'll return the view directly. 
        // Later we can pass actual categories and featured products.
        return view('home');
    }
}
