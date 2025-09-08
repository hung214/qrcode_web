<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use App\Models\Scan;

class ScanController extends Controller
{
    // 顯示所有掃描記錄
    public function index()
    {
        $scans = Scan::all();
        return view('scan.scan', compact('scans'));
    }

    // 顯示新增表單
    public function create()
    {
        return view('scan.create');
    }

    // 儲存新增領料次數
    public function store(Request $request)
    {
        $request->validate([
            'code' => 'required',
        ]);

        // 檢查 product 表中是否存在該 code
        $product = \App\Models\Product::where('code', $request->code)->first();

        if (!$product) {
            return response()->json([
                'success' => false,
                'message' => '產品代碼不存在'
            ]);
        }

        $today = now()->format('Y-m-d');

        // 如果產品類型是 mod，檢查今天是否已經有記錄
        // if ($product->type === 'mod') {
        //     $existingScan = Scan::where('code', $request->code)
        //                        ->where('date', $today)
        //                        ->first();

        //     if ($existingScan) {
        //         return response()->json([
        //             'success' => true,
        //             'message' => '今日已掃描過此 MOD 產品'
        //         ]);
        //     }
        // }

        // 創建新的掃描記錄
        $scan=Scan::create([
            'code' => $product->code,
            'name' => $product->name,
            'type' => $product->type,
            'date' => $today,
            'use_times' => 1
        ]);
        if($scan['type']=='mod'){
            $scan['count']=Scan::where(['code' => $request->code])->count();
        }

        return response()->json([
            'success' => true,
            'scan' => $scan,
            'message' => '掃描成功，已記錄領取'
        ]);
    }

    // 顯示編輯表單
    public function edit(Scan $scan)
    {
        return view('scan.edit', compact('scan'));
    }

    // 更新產品
    public function update(Request $request, Scan $scan)
    {
        $request->validate([
            'code' => 'required|unique:scans,code,' . $scan->id,
            'name' => 'required',
            // 'date' => 'required|date',
            // 'use_times' => 'required|integer|min:0',
        ]);

        $scan->update($request->all());

        return redirect()->route('scan.index')->with('success', 'Product updated successfully.');
    }

    // // 刪除產品
    // public function destroy(Scan $scan)
    // {
    //     $scan->delete();
    //     return redirect()->route('scan.scan')->with('success', 'Product deleted successfully.');
    // }
}
