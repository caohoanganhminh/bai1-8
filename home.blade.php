@extends('layout')

@section('content')
<h2 class="mb-4">Sản phẩm nổi bật</h2>
<div class="row g-3">
    @forelse($category as $cate)
        <div class="col-md-4">
            <div class="card h-100">
                <div class="card-body">
                    <h5 class="card-title">{{ $cate->category_name }}</h5>
                    <p class="card-text">{{ $cate->category_desc }}</p>
                    <a href="#" class="btn btn-primary">Xem danh mục</a>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12"><div class="alert alert-info">Chưa có danh mục sản phẩm.</div></div>
    @endforelse
</div>
@endsection