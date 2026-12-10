@extends('admin_layout')

@section('admin_content')
<div class="card">
    <div class="card-header"><h4 class="mb-0">Tạo bài viết</h4></div>
    <div class="card-body">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if($errors->any())
            <div class="alert alert-danger">@foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach</div>
        @endif
        <form action="{{ url('/post/store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label">Tiêu đề</label>
                <input type="text" name="title" class="form-control" value="{{ old('title') }}">
            </div>
            <div class="mb-3">
                <label class="form-label">Nội dung</label>
                <textarea name="content" class="form-control" rows="5">{{ old('content') }}</textarea>
            </div>
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" value="{{ old('email') }}">
            </div>
            <button type="submit" class="btn btn-primary">Lưu bài viết</button>
        </form>
    </div>
</div>
@endsection
