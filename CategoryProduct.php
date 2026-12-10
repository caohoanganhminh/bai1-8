<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Redirect;

class CategoryProduct extends Controller
{
    public function create()
    {
        if (!Session::get('admin_id')) {
            return Redirect::to('/admin');
        }
        return view('admin.create');
    }

    public function store(Request $request)
    {
        if (!Session::get('admin_id')) {
            return Redirect::to('/admin');
        }

        $validated = $request->validate([
            'category_name' => 'required|max:255',
            'category_desc' => 'nullable',
            'category_status' => 'required|boolean',
        ]);

        DB::table('tbl_category_product')->insert([
            'category_name' => $validated['category_name'],
            'category_desc' => $validated['category_desc'] ?? '',
            'category_status' => $validated['category_status'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        Session::put('message', 'Thêm danh mục sản phẩm thành công');
        return Redirect::to('/all-category-product');
    }

    public function edit($category_product_id)
    {
        if (!Session::get('admin_id')) {
            return Redirect::to('/admin');
        }
        $category = DB::table('tbl_category_product')->where('category_id', $category_product_id)->first();
        abort_if(!$category, 404);
        return view('admin.edit_category_product')->with('category', $category);
    }

    public function update(Request $request, $category_product_id)
    {
        if (!Session::get('admin_id')) {
            return Redirect::to('/admin');
        }

        $validated = $request->validate([
            'category_name' => 'required|max:255',
            'category_desc' => 'nullable',
            'category_status' => 'required|boolean',
        ]);

        DB::table('tbl_category_product')->where('category_id', $category_product_id)->update([
            'category_name' => $validated['category_name'],
            'category_desc' => $validated['category_desc'] ?? '',
            'category_status' => $validated['category_status'],
            'updated_at' => now(),
        ]);

        Session::put('message', 'Cập nhật danh mục sản phẩm thành công');
        return Redirect::to('/all-category-product');
    }

    public function all_category_product()
    {
        if (!Session::get('admin_id')) {
            return Redirect::to('/admin');
        }
        $all_category_product = DB::table('tbl_category_product')->get();
        return view('admin.all_category_product')->with('all_category_product', $all_category_product);
    }

    public function unactive_category_product($category_product_id)
    {
        if (!Session::get('admin_id')) {
            return Redirect::to('/admin');
        }
        DB::table('tbl_category_product')->where('category_id', $category_product_id)->update(['category_status' => 0]);
        Session::put('message', 'Ẩn danh mục sản phẩm thành công');
        return Redirect::to('all-category-product');
    }

    public function active_category_product($category_product_id)
    {
        if (!Session::get('admin_id')) {
            return Redirect::to('/admin');
        }
        DB::table('tbl_category_product')->where('category_id', $category_product_id)->update(['category_status' => 1]);
        Session::put('message', 'Kích hoạt danh mục sản phẩm thành công');
        return Redirect::to('all-category-product');
    }
}