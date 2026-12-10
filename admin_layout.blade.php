<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Quản trị E-Shopper</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    @if(Session::get('admin_id'))
        <nav class="navbar navbar-dark bg-dark">
            <div class="container">
                <a class="navbar-brand" href="{{ url('/dashboard') }}">E-Shopper Admin</a>
                <div>
                    <a class="btn btn-outline-light btn-sm" href="{{ url('/') }}">Xem cửa hàng</a>
                    <a class="btn btn-outline-light btn-sm" href="{{ url('/logout') }}">Đăng xuất</a>
                </div>
            </div>
        </nav>
        <div class="container py-4">
            <div class="row">
                <aside class="col-md-3 mb-3">
                    <div class="list-group">
                        <a class="list-group-item list-group-item-action" href="{{ url('/dashboard') }}">Tổng quan</a>
                        <a class="list-group-item list-group-item-action" href="{{ url('/all-category-product') }}">Danh mục sản phẩm</a>
                        <a class="list-group-item list-group-item-action" href="{{ url('/create-category-product') }}">Thêm danh mục</a>
                        <a class="list-group-item list-group-item-action" href="{{ url('/post/create') }}">Tạo bài viết</a>
                    </div>
                </aside>
                <main class="col-md-9">@yield('admin_content')</main>
            </div>
        </div>
    @else
        @yield('admin_content')
    @endif
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>