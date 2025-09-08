@extends('layouts.app')

@section('title', 'Product List')

@section('content')
    <div class="text-center">
        <h2>產品列表</h2>

        <a href="{{ route('product.create') }}">新增產品</a>

        <table border="1" cellpadding="5" class="table table-bordered mx-auto" style="width:50%;margin-top:10px">
            <tr>
                <th>ID</th>
                <th>Code</th>
                <th>Name</th>
                <th>Type</th>
                {{-- <th>品項編碼</th>
                <th>品項名稱</th>
                <th>產品類型</th> --}}
                {{-- <th>Date</th> --}}
                {{-- <th>Use Times</th> --}}
                <th>操作</th>
            </tr>
            @foreach ($products as $product)
                <tr>
                    <td>{{ $product->id }}</td>
                    <td>{{ $product->code }}</td>
                    <td>{{ $product->name }}</td>
                    <td>{{ $product->type }}</td>
                    {{-- <td>{{ $product->date }}</td>
                    <td>{{ $product->use_times }}</td> --}}
                    <td>
                        <a href="{{ route('product.edit', $product) }}">編輯</a>
                        <form action="{{ route('product.destroy', $product) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" onclick="return confirm('確定刪除?')">刪除</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </table>
    </div>
@endsection
