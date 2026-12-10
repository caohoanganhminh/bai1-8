<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MyController extends Controller
{
    public function testView()
    {
        $title = "Chào mừng bạn đến với Laravel";
        $items = ['Laravel', 'PHP', 'MySQL', 'Blade Template'];
        return view('test', compact('title', 'items'));
    }
}