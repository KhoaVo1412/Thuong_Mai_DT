<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class Utils extends Controller
{
    public static function tryFopen($filename, $mode)
    {
        return fopen($filename, $mode);
    }
}
