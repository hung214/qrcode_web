<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Scan;
use App\Models\Product;
use Illuminate\Support\Facades\DB;

class QueryController extends Controller
{
    public function index(Request $request)
    {
        $results = null;
        $searchType = $request->get('search_type', 'code'); // 預設搜尋類型為 code
        $searchValue = $request->get('search');
        $startDate = $request->get('start_date');
        $endDate = $request->get('end_date');

        if ($searchValue || ($startDate && $endDate)) {
            if ($searchType === 'code') {
                $results = $this->searchByCode($searchValue);
            } elseif ($searchType === 'date') {
                $results = $this->searchByDate($searchValue);
            } elseif ($searchType === 'date_range') {
                $results = $this->searchByDateRange($startDate, $endDate);
            }
        }

        return view('query.index', compact('results', 'searchType', 'searchValue'));
    }

    private function searchByCode($code)
    {
        // 先從 products 表查詢產品類型
        $product = Product::where('code', $code)->first();
        
        if (!$product) {
            return ['error' => '找不到此產品代碼'];
        }

        if ($product->type === 'mod') {
            // 如果是 mod 類型，執行特殊查詢
            $result = DB::select("
                SELECT code, name, type, get_date, 
                       (SELECT count(*) FROM scans WHERE code = ?) as count 
                FROM scans 
                WHERE code = ? 
                ORDER BY id DESC 
                LIMIT 1
            ", [$code, $code]);
        } else {
            // 非 mod 類型，執行一般查詢
            $result = DB::select("
                SELECT * FROM scans 
                WHERE code = ? 
                ORDER BY id DESC 
                LIMIT 1
            ", [$code]);
        }

        return [
            'product' => $product,
            'scan_data' => $result,
            'is_mod' => $product->type === 'mod'
        ];
    }

    private function searchByDate($date)
    {
        // 查詢指定日期的所有 scans 資料
        $results = Scan::where('get_date', $date)
                      ->orderBy('id', 'desc')
                      ->get();

        return [
            'date_search' => true,
            'date' => $date,
            'scans' => $results
        ];
    }

    private function searchByDateRange($startDate, $endDate)
    {
        // 查詢日期範圍內的所有 scans 資料
        $results = Scan::whereBetween('get_date', [$startDate, $endDate])
                      ->orderBy('get_date', 'desc')
                      ->orderBy('id', 'desc')
                      ->get();

        // 統計資料
        $totalScans = $results->count();
        $uniqueProducts = $results->unique('code')->count();
        $dateRange = $startDate . ' 至 ' . $endDate;

        // 按日期分組統計
        $dailyStats = $results->groupBy('get_date')->map(function ($scans, $date) {
            return [
                'date' => $date,
                'count' => $scans->count(),
                'unique_products' => $scans->unique('code')->count()
            ];
        })->sortByDesc('date');

        return [
            'date_range_search' => true,
            'start_date' => $startDate,
            'end_date' => $endDate,
            'date_range' => $dateRange,
            'scans' => $results,
            'total_scans' => $totalScans,
            'unique_products' => $uniqueProducts,
            'daily_stats' => $dailyStats
        ];
    }
}
