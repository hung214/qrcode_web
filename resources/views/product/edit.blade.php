@extends('layouts.app')

@section('title', '編輯')

@section('content')
<div class="text-center">
        <h2>編輯產品</h2>
@include('product._form', ['product' => $product])
</div>
@endsection
