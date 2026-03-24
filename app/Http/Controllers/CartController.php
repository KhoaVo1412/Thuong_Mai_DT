<?php

namespace App\Http\Controllers;

use App\Models\Categories;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function gio_hang()
    {
        $headerCate = Categories::with('brands')->get();
        return view('layout.cart', [
            'headerCate' => $headerCate,
        ]);
    }
}
