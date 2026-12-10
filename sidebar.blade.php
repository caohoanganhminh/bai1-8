<div class="left-sidebar">
    <h2>Danh mục sản phẩm</h2>
    <div class="panel-group category-products">
        @if(isset($category))
            @foreach($category as $key => $cate)
                <div class="panel panel-default">
                    <div class="panel-heading">
                        <h4 class="panel-title">
                            <a href="#">{{ $cate->category_name }}</a>
                        </h4>
                    </div>
                </div>
            @endforeach
        @endif
    </div>
</div>