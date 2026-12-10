<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PostController extends Controller
{
    public function create()
    {
        if (!Session::get('admin_id')) {
            return redirect('/admin');
        }
        return view('admin.post_create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'   => 'required|min:5|max:255',
            'content' => 'required',
            'email'   => 'required|email',
        ], [
            'title.required'   => 'Tiêu đề không được để trống.',
            'title.min'        => 'Tiêu đề phải có ít nhất 5 ký tự.',
            'content.required' => 'Nội dung không được để trống.',
            'email.required'   => 'Vui lòng nhập email.',
            'email.email'      => 'Định dạng email không hợp lệ.',
        ]);

        return back()->with('success', 'Dữ liệu hợp lệ và đã được lưu thành công!');
    }
}