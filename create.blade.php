@extends('admin_layout')

@section('admin_content')
<div class="card">
    <div class="card-header"><h4 class="mb-0">Thêm danh mục sản phẩm</h4></div>
    <div class="card-body">
        @if($errors->any())
            <div class="alert alert-danger">@foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach</div>
        @endif
        <form action="{{ url('/save-category-product') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label">Tên danh mục</label>
                <input type="text" name="category_name" class="form-control" value="{{ old('category_name') }}" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Mô tả</label>
                <textarea name="category_desc" class="form-control" rows="4">{{ old('category_desc') }}</textarea>
            </div>
            <div class="mb-3">
                <label class="form-label">Trạng thái</label>
                <select name="category_status" class="form-select">
                    <option value="1" selected>Hiển thị</option>
                    <option value="0">Ẩn</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Lưu danh mục</button>
            <a href="{{ url('/all-category-product') }}" class="btn btn-secondary">Hủy</a>
        </form>
    </div>
</div>
@endsection