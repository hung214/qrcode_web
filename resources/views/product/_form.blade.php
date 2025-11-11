<div class="row justify-content-center mb-3">
    <div class="col-12 col-md-6 col-lg-3">
        <form action="{{ isset($product) ? route('product.update', $product) : route('product.store') }}" method="POST">
            @csrf
            @if (isset($product))
                @method('PUT')
            @endif

            <div class="mb-3">
                <label for="code" class="form-label">Code</label>
                <input type="text" class="form-control" id="code" name="code"
                    value="{{ $product->code ?? old('code') }}" required>
            </div>

            <div class="mb-3">
                <label for="name" class="form-label">Name</label>
                <input type="text" class="form-control" id="name" name="name"
                    value="{{ $product->name ?? old('name') }}" required>
            </div>
            <div class="mb-3">
                <label for="type" class="form-label">Type</label>
                <input type="text" class="form-control" id="type" name="type"
                    value="{{ $product->type ?? old('type') }}" required>
            </div>
            <div class="mb-3">
                <label for="specifications" class="form-label">Specifications</label>
                <input type="text" class="form-control" id="specifications" name="specifications"
                    value="{{ $product->specifications ?? old('specifications') }}" required>
            </div>

            {{-- 可選欄位，如果要啟用可以取消註解 --}}
            {{--
    <div class="mb-3">
        <label for="date" class="form-label">Date</label>
        <input type="date" class="form-control" id="date" name="date" value="{{ $product->date ?? old('date') }}"
            required>
    </div>

    <div class="mb-3">
        <label for="use_times" class="form-label">Use Times</label>
        <input type="number" class="form-control" id="use_times" name="use_times"
            value="{{ $product->use_times ?? old('use_times') }}" min="0">
    </div>
    --}}

            <button type="submit" class="btn btn-primary">
                {{ isset($product) ? '更新' : '新增' }}
            </button>
        </form>
    </div>
</div>
