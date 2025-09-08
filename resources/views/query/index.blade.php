@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">{{ __('查詢頁面') }}</div>

                <div class="card-body">
                    <form method="GET" action="{{ route('query.index') }}">
                        <div class="mb-3">
                            <label for="search" class="form-label">搜尋條件</label>
                            <input type="text" class="form-control" id="search" name="search" 
                                   value="{{ request('search') }}" placeholder="請輸入商品代碼或名稱">
                        </div>
                        <button type="submit" class="btn btn-primary">搜尋</button>
                        <a href="{{ route('query.index') }}" class="btn btn-secondary">清除</a>
                    </form>

                    @if(request('search'))
                        <hr>
                        <h5>搜尋結果</h5>
                        <!-- 這裡可以加入搜尋結果的顯示邏輯 -->
                        <p>搜尋條件：{{ request('search') }}</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection