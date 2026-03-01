<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Customer;
use App\Models\Order;
use App\Models\Offer;

class PageController extends Controller
{
    public function show($page)
    {
        $data = [];
        
        if ($page == 'offers') {
            $data['offers'] = Offer::latest()->get();
            return view('admin.offers.index', $data);
        }

        if ($page == 'offers') {
            $data['offers'] = Offer::latest()->get();
            return view('admin.offers.index', $data);
        }

        return view('admin.placeholder', compact('page'));
    }
}
