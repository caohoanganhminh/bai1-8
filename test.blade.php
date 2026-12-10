@extends('layout')

@section('content')
<div class="card p-4">
    <h2>{{ $title }}</h2>
    <ul>@foreach($items as $item)<li>{{ $item }}</li>@endforeach</ul>
</div>
@endsection