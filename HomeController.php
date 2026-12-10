<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    public function index()
    {
        // Lấy danh mục sản phẩm đang hiển thị (status = 1) cho sidebar (Bài 4)
        $cate_product = DB::table('tbl_category_product')
            ->where('category_status', '1')
            ->orderby('category_id', 'desc')
            ->get();

        return view('pages.home')->with('category', $cate_product);
    }
}