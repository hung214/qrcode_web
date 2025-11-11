@extends('layouts.app')

@section('title', 'Product List')

@section('content')
    <div class="container-fluid">
        <div class="text-center mb-3">
            <h2>產品列表</h2>
            <a href="{{ route('product.create') }}" class="btn btn-primary">新增產品</a>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Code</th>
                        <th>Name</th>
                        <th>Type</th>
                        <th>Specifications</th>
                        <th>操作</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($products as $product)
                        <tr>
                            <td data-label="ID">{{ $product->id }}</td>
                            <td data-label="Code">{{ $product->code }}</td>
                            <td data-label="Name">{{ $product->name }}</td>
                            <td data-label="Type">{{ $product->type }}</td>
                            <td data-label="Specifications">{{ $product->specifications }}</td>
                            <td data-label="操作">
                                <div class="d-flex flex-column flex-md-row gap-2">
                                    <a href="{{ route('product.edit', $product) }}" class="btn btn-sm btn-warning">編輯</a>
                                    <form action="{{ route('product.destroy', $product) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('確定刪除?')">刪除</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <style>
        @media (max-width: 768px) {
            .table-responsive .table {
                border: 0;
            }

            .table thead {
                display: none;
            }

            .table tbody,
            .table tr,
            .table td {
                display: block;
                width: 100%;
            }

            .table tr {
                border: 1px solid #ddd;
                margin-bottom: 15px;
                padding: 15px;
                border-radius: 8px;
                background-color: #f8f9fa;
            }

            .table td {
                border: none;
                padding: 8px 0;
                text-align: left;
                position: relative;
                padding-left: 50%;
            }

            .table td:before {
                content: attr(data-label) ": ";
                font-weight: bold;
                position: absolute;
                left: 6px;
                width: 45%;
                text-align: left;
                color: #495057;
            }

            .table td:last-child {
                padding-left: 0;
            }

            .table td:last-child:before {
                display: none;
            }
        }
    </style>
@endsection
