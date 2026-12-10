@extends('admin_layout')

@section('admin_content')
<h2 class="mb-4">Bảng điều khiển</h2>
<div class="row g-3">
    <div class="col-md-4">
        <div class="card text-bg-primary">
            <div class="card-body">
                <h5 class="card-title">Danh mục</h5>
                <p class="card-text">Quản lý danh mục sản phẩm</p>
                <a href="{{ url('/all-category-product') }}" class="btn btn-light btn-sm">Xem danh mục</a>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-bg-success">
            <div class="card-body">
                <h5 class="card-title">Bài viết</h5>
                <p class="card-text">Tạo nội dung cho cửa hàng</p>
                <a href="{{ url('/post/create') }}" class="btn btn-light btn-sm">Tạo bài viết</a>
            </div>
        </div>
    </div>
</div>
@endsection