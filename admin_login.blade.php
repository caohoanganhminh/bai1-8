@extends('admin_layout')

@section('admin_content')
<div class="container d-flex align-items-center justify-content-center" style="min-height:100vh;">
    <div class="card shadow-sm" style="width:400px;max-width:100%;">
        <div class="card-body p-4">
            <h4 class="card-title text-center mb-4">Đăng nhập quản trị</h4>
            @if(Session::get('message'))
                <div class="alert alert-danger">{{ Session::get('message') }}</div>
                {{ Session::put('message', null) }}
            @endif
            <form action="{{ url('/admin-dashboard') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="admin_email" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Mật khẩu</label>
                    <input type="password" name="admin_password" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-primary w-100">Đăng nhập</button>
            </form>
            <p class="text-muted text-center mt-3 mb-0">Tài khoản demo: admin@gmail.com / 123456</p>
        </div>
    </div>
</div>
@endsection