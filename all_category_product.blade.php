@extends('admin_layout')

@section('admin_content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Danh mục sản phẩm</h2>
    <a href="{{ url('/create-category-product') }}" class="btn btn-primary">Thêm danh mục</a>
</div>

@if(Session::get('message'))
    <div class="alert alert-success">{{ Session::get('message') }}</div>
    {{ Session::put('message', null) }}
@endif

<div class="card">
    <div class="table-responsive">
        <table class="table table-striped table-hover mb-0">
            <thead><tr><th>Tên danh mục</th><th>Mô tả</th><th>Trạng thái</th><th>Thao tác</th></tr></thead>
            <tbody>
            @forelse($all_category_product as $category)
                <tr>
                    <td>{{ $category->category_name }}</td>
                    <td>{{ $category->category_desc }}</td>
                    <td>
                        @if($category->category_status)
                            <span class="badge text-bg-success">Hiển thị</span>
                        @else
                            <span class="badge text-bg-secondary">Đã ẩn</span>
                        @endif
                    </td>
                    <td>
                        <a class="btn btn-sm btn-outline-primary" href="{{ url('/edit-category-product/'.$category->category_id) }}">Sửa</a>
                        @if($category->category_status)
                            <a class="btn btn-sm btn-outline-warning" href="{{ url('/unactive-category-product/'.$category->category_id) }}">Ẩn</a>
                        @else
                            <a class="btn btn-sm btn-outline-success" href="{{ url('/active-category-product/'.$category->category_id) }}">Hiện</a>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="text-center">Chưa có danh mục</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection