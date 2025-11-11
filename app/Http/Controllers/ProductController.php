<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class ProductController extends Controller
{
    // 顯示所有產品
    public function index()
    {
        $products = Product::all();
        return view('product.index', compact('products'));
    }

    // 顯示新增表單
    public function create()
    {
        return view('product.create');
    }

    // 儲存新增產品
    public function store(Request $request)
    {
        $request->validate([
            'code' => 'required|unique:products,code',
            'name' => 'required',
            'type' => 'required',
            'specifications' => '|string|max:1000',
            // 'date' => 'required|date',
            // 'use_times' => '|integer|min:0',
        ]);

        Product::create($request->all());

        return redirect()->route('product.index')->with('success', 'Product created successfully.');
    }

    // 顯示編輯表單
    public function edit(Product $product)
    {
        return view('product.edit', compact('product'));
    }

    // 更新產品
    public function update(Request $request, Product $product)
    {
        $request->validate([
            'code' => 'required|unique:products,code,' . $product->id,
            'name' => 'required',
            'type' => 'required',
            'specifications' => 'required|string|max:1000',
            // 'date' => 'required|date',
            // 'use_times' => 'required|integer|min:0',
        ]);

        $product->update($request->all());

        return redirect()->route('product.index')->with('success', 'Product updated successfully.');
    }

    // 刪除產品
    public function destroy(Product $product)
    {
        $product->delete();
        return redirect()->route('product.index')->with('success', 'Product deleted successfully.');
    }
}
