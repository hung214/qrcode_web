@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-12 col-lg-8">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white text-center">
                    <h4 class="mb-0">{{ __('查詢頁面') }}</h4>
                </div>

                <div class="card-body p-4">
                    <form method="GET" action="{{ route('query.index') }}">
                        <div class="mb-3">
                            <label for="search_type" class="form-label h5">搜尋類型</label>
                            <select class="form-select form-select-lg" id="search_type" name="search_type">
                                <option value="code" {{ $searchType === 'code' ? 'selected' : '' }}>依產品代碼查詢</option>
                                <option value="date" {{ $searchType === 'date' ? 'selected' : '' }}>依單一日期查詢</option>
                                <option value="date_range" {{ $searchType === 'date_range' ? 'selected' : '' }}>依日期範圍查詢</option>
                            </select>
                        </div>

                        <div class="mb-4">
                            <label for="search" class="form-label h5">搜尋條件</label>
                            
                            <!-- 產品代碼搜尋 -->
                            <div id="code-search-field" style="{{ $searchType === 'date' || $searchType === 'date_range' ? 'display: none;' : '' }}">
                                <input type="text" class="form-control form-control-lg" id="search-code" name="search"
                                       value="{{ $searchType === 'code' ? $searchValue : '' }}"
                                       placeholder="請輸入產品代碼">
                            </div>
                            
                            <!-- 單一日期搜尋 -->
                            <div id="date-search-field" style="{{ $searchType !== 'date' ? 'display: none;' : '' }}">
                                <input type="date" class="form-control form-control-lg" id="search-date" name="search"
                                       value="{{ $searchType === 'date' ? $searchValue : '' }}"
                                       min="2020-01-01" max="{{ date('Y-m-d') }}">
                                <div class="mt-2">
                                    <button type="button" class="btn btn-outline-secondary btn-sm me-2" id="today-btn">
                                        <i class="fas fa-calendar-day"></i> 今天
                                    </button>
                                    <button type="button" class="btn btn-outline-secondary btn-sm me-2" id="yesterday-btn">
                                        <i class="fas fa-calendar-minus"></i> 昨天
                                    </button>
                                    <button type="button" class="btn btn-outline-secondary btn-sm" id="week-ago-btn">
                                        <i class="fas fa-calendar-week"></i> 一週前
                                    </button>
                                </div>
                            </div>
                            
                            <!-- 日期範圍搜尋 -->
                            <div id="date-range-search-field" style="{{ $searchType !== 'date_range' ? 'display: none;' : '' }}">
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="start-date" class="form-label">開始日期</label>
                                        <input type="date" class="form-control form-control-lg" id="start-date" name="start_date"
                                               value="{{ $searchType === 'date_range' ? request('start_date') : '' }}"
                                               min="2020-01-01" max="{{ date('Y-m-d') }}">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="end-date" class="form-label">結束日期</label>
                                        <input type="date" class="form-control form-control-lg" id="end-date" name="end_date"
                                               value="{{ $searchType === 'date_range' ? request('end_date') : '' }}"
                                               min="2020-01-01" max="{{ date('Y-m-d') }}">
                                    </div>
                                </div>
                                <div class="mt-2">
                                    <button type="button" class="btn btn-outline-primary btn-sm me-2" id="this-week-btn">
                                        <i class="fas fa-calendar-week"></i> 本週
                                    </button>
                                    <button type="button" class="btn btn-outline-primary btn-sm me-2" id="last-week-btn">
                                        <i class="fas fa-calendar-alt"></i> 上週
                                    </button>
                                    <button type="button" class="btn btn-outline-primary btn-sm me-2" id="this-month-btn">
                                        <i class="fas fa-calendar"></i> 本月
                                    </button>
                                    <button type="button" class="btn btn-outline-primary btn-sm" id="last-month-btn">
                                        <i class="fas fa-calendar-minus"></i> 上月
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="d-grid gap-2 d-md-flex justify-content-md-center">
                            <button type="submit" class="btn btn-primary btn-lg">
                                搜尋
                            </button>
                            <a href="{{ route('query.index') }}" class="btn btn-secondary btn-lg">
                                清除
                            </a>
                        </div>
                    </form>

                    @if($results)
                        <hr class="my-4">

                        @if(isset($results['error']))
                            <div class="alert alert-danger">
                                <h5 class="alert-heading">錯誤</h5>
                                <p class="mb-0">{{ $results['error'] }}</p>
                            </div>
                        @elseif(isset($results['date_search']))
                            <!-- 日期搜尋結果 -->
                            <div class="alert alert-info">
                                <h5 class="alert-heading">日期搜尋結果</h5>
                                <p class="mb-0">搜尋日期：<strong>{{ $results['date'] }}</strong></p>
                                <p class="mb-0">找到 <strong>{{ count($results['scans']) }}</strong> 筆記錄</p>
                            </div>

                            @if(count($results['scans']) > 0)
                                <div class="table-responsive">
                                    <table class="table table-striped table-hover">
                                        <thead class="table-dark">
                                            <tr>
                                                <th>ID</th>
                                                <th>產品代碼</th>
                                                <th>產品名稱</th>
                                                <th>類型</th>
                                                <th>日期</th>
                                                <th>使用次數</th>
                                                <th>建立時間</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($results['scans'] as $scan)
                                                <tr>
                                                    <td>{{ $scan->id }}</td>
                                                    <td>{{ $scan->code }}</td>
                                                    <td>{{ $scan->name }}</td>
                                                    <td>{{ $scan->type }}</td>
                                                    <td>{{ $scan->get_date }}</td>
                                                    <td>{{ $scan->use_times }}</td>
                                                    <td>{{ $scan->created_at }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @endif
                        @elseif(isset($results['date_range_search']))
                            <!-- 日期範圍搜尋結果 -->
                            <div class="alert alert-primary">
                                <h5 class="alert-heading"><i class="fas fa-calendar-alt"></i> 日期範圍搜尋結果</h5>
                                <p class="mb-1">搜尋期間：<strong>{{ $results['date_range'] }}</strong></p>
                                <div class="row mt-2">
                                    <div class="col-md-4">
                                        <span class="badge bg-info fs-6">總記錄數：{{ $results['total_scans'] }}</span>
                                    </div>
                                    <div class="col-md-4">
                                        <span class="badge bg-success fs-6">不重複產品：{{ $results['unique_products'] }}</span>
                                    </div>
                                    <div class="col-md-4">
                                        <span class="badge bg-warning fs-6">查詢天數：{{ $results['daily_stats']->count() }}</span>
                                    </div>
                                </div>
                            </div>

                            @if($results['daily_stats']->count() > 0)
                                <!-- 每日統計 -->
                                <div class="card mb-4">
                                    <div class="card-header">
                                        <h6 class="mb-0"><i class="fas fa-chart-bar"></i> 每日統計摘要</h6>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            @foreach($results['daily_stats'] as $stat)
                                                <div class="col-md-3 col-sm-6 mb-2">
                                                    <div class="border rounded p-2 text-center">
                                                        <small class="text-muted">{{ $stat['date'] }}</small><br>
                                                        <strong>{{ $stat['count'] }}</strong> 筆記錄<br>
                                                        <small class="text-info">{{ $stat['unique_products'] }} 種產品</small>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            @endif

                            @if(count($results['scans']) > 0)
                                <!-- 詳細記錄表格 -->
                                <div class="card">
                                    <div class="card-header">
                                        <h6 class="mb-0"><i class="fas fa-list"></i> 詳細記錄</h6>
                                    </div>
                                    <div class="card-body p-0">
                                        <div class="table-responsive">
                                            <table class="table table-striped table-hover mb-0">
                                                <thead class="table-dark">
                                                    <tr>
                                                        <th>ID</th>
                                                        <th>產品代碼</th>
                                                        <th>產品名稱</th>
                                                        <th>類型</th>
                                                        <th>日期</th>
                                                        <th>使用次數</th>
                                                        <th>建立時間</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach($results['scans'] as $scan)
                                                        <tr>
                                                            <td>{{ $scan->id }}</td>
                                                            <td><span class="badge bg-secondary">{{ $scan->code }}</span></td>
                                                            <td>{{ $scan->name }}</td>
                                                            <td>
                                                                <span class="badge {{ $scan->type === 'mod' ? 'bg-warning' : 'bg-primary' }}">
                                                                    {{ $scan->type }}
                                                                </span>
                                                            </td>
                                                            <td>{{ $scan->get_date }}</td>
                                                            <td>{{ $scan->use_times }}</td>
                                                            <td>{{ $scan->created_at }}</td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        @else
                            <!-- 產品代碼搜尋結果 -->
                            <div class="alert alert-success">
                                <h5 class="alert-heading">產品資訊</h5>
                                <div class="row">
                                    <div class="col-md-6">
                                        <p><strong>產品代碼：</strong>{{ $results['product']->code }}</p>
                                        <p><strong>產品名稱：</strong>{{ $results['product']->name }}</p>
                                        <p><strong>產品類型：</strong>{{ $results['product']->type }}</p>
                                    </div>
                                    <div class="col-md-6">
                                        <p><strong>規格：</strong>{{ $results['product']->specifications }}</p>
                                        <p><strong>取得日期：</strong>{{ $results['product']->get_date }}</p>
                                    </div>
                                </div>
                            </div>

                            @if(count($results['scan_data']) > 0)
                                <div class="alert alert-info">
                                    <h5 class="alert-heading">最新掃描記錄</h5>
                                </div>

                                <div class="table-responsive">
                                    <table class="table table-striped table-hover">
                                        <thead class="table-dark">
                                            <tr>
                                                <th>產品代碼</th>
                                                <th>產品名稱</th>
                                                <th>類型</th>
                                                <th>日期</th>
                                                @if($results['is_mod'])
                                                    <th>總掃描次數</th>
                                                @else
                                                    <th>使用次數</th>
                                                    <th>ID</th>
                                                    <th>建立時間</th>
                                                @endif
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($results['scan_data'] as $scan)
                                                <tr>
                                                    <td>{{ $scan->code }}</td>
                                                    <td>{{ $scan->name }}</td>
                                                    <td>{{ $scan->type }}</td>
                                                    <td>{{ $scan->get_date }}</td>
                                                    @if($results['is_mod'])
                                                        <td><span class="badge bg-primary">{{ $scan->count }}</span></td>
                                                    @else
                                                        <td>{{ $scan->use_times ?? 'N/A' }}</td>
                                                        <td>{{ $scan->id ?? 'N/A' }}</td>
                                                        <td>{{ $scan->created_at ?? 'N/A' }}</td>
                                                    @endif
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <div class="alert alert-warning">
                                    <p class="mb-0">此產品尚無掃描記錄</p>
                                </div>
                            @endif
                        @endif
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    @media (max-width: 768px) {
        .card-body {
            padding: 1.5rem !important;
        }

        .form-label {
            font-size: 1.1rem;
            margin-bottom: 0.75rem;
        }

        .btn-lg {
            padding: 12px 24px;
            font-size: 16px;
            min-height: 48px;
        }

        .d-grid .btn {
            margin-bottom: 10px;
        }
    }

    @media (max-width: 480px) {
        .card {
            margin: 10px;
        }

        .card-header h4 {
            font-size: 1.2rem;
        }
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchTypeSelect = document.getElementById('search_type');
    const codeSearchField = document.getElementById('code-search-field');
    const dateSearchField = document.getElementById('date-search-field');
    const dateRangeSearchField = document.getElementById('date-range-search-field');
    const codeInput = document.getElementById('search-code');
    const dateInput = document.getElementById('search-date');
    const startDateInput = document.getElementById('start-date');
    const endDateInput = document.getElementById('end-date');

    // 切換搜尋類型時的處理
    searchTypeSelect.addEventListener('change', function() {
        const selectedType = this.value;
        
        // 隱藏所有搜尋欄位
        codeSearchField.style.display = 'none';
        dateSearchField.style.display = 'none';
        dateRangeSearchField.style.display = 'none';
        
        // 清空所有輸入
        codeInput.value = '';
        dateInput.value = '';
        startDateInput.value = '';
        endDateInput.value = '';
        
        // 禁用所有輸入
        codeInput.disabled = true;
        dateInput.disabled = true;
        startDateInput.disabled = true;
        endDateInput.disabled = true;
        
        if (selectedType === 'code') {
            codeSearchField.style.display = 'block';
            codeInput.disabled = false;
            setTimeout(() => codeInput.focus(), 100);
        } else if (selectedType === 'date') {
            dateSearchField.style.display = 'block';
            dateInput.disabled = false;
            setTimeout(() => dateInput.focus(), 100);
        } else if (selectedType === 'date_range') {
            dateRangeSearchField.style.display = 'block';
            startDateInput.disabled = false;
            endDateInput.disabled = false;
            setTimeout(() => startDateInput.focus(), 100);
        }
    });

    // 初始化時設定正確的狀態
    const currentType = searchTypeSelect.value;
    if (currentType === 'date') {
        codeInput.disabled = true;
        dateInput.disabled = false;
        startDateInput.disabled = true;
        endDateInput.disabled = true;
    } else if (currentType === 'date_range') {
        codeInput.disabled = true;
        dateInput.disabled = true;
        startDateInput.disabled = false;
        endDateInput.disabled = false;
    } else {
        dateInput.disabled = true;
        startDateInput.disabled = true;
        endDateInput.disabled = true;
        codeInput.disabled = false;
    }

    // 快速日期選擇按鈕功能 - 單一日期
    const todayBtn = document.getElementById('today-btn');
    const yesterdayBtn = document.getElementById('yesterday-btn');
    const weekAgoBtn = document.getElementById('week-ago-btn');

    if (todayBtn) {
        todayBtn.onclick = function() {
            const today = new Date().toISOString().split('T')[0];
            dateInput.value = today;
            dateInput.focus();
        };
    }

    if (yesterdayBtn) {
        yesterdayBtn.onclick = function() {
            const yesterday = new Date();
            yesterday.setDate(yesterday.getDate() - 1);
            dateInput.value = yesterday.toISOString().split('T')[0];
            dateInput.focus();
        };
    }

    if (weekAgoBtn) {
        weekAgoBtn.onclick = function() {
            const weekAgo = new Date();
            weekAgo.setDate(weekAgo.getDate() - 7);
            dateInput.value = weekAgo.toISOString().split('T')[0];
            dateInput.focus();
        };
    }

    // 快速日期範圍選擇按鈕功能
    const thisWeekBtn = document.getElementById('this-week-btn');
    const lastWeekBtn = document.getElementById('last-week-btn');
    const thisMonthBtn = document.getElementById('this-month-btn');
    const lastMonthBtn = document.getElementById('last-month-btn');

    // 本週
    if (thisWeekBtn) {
        thisWeekBtn.onclick = function() {
            const today = new Date();
            const dayOfWeek = today.getDay();
            const startOfWeek = new Date(today);
            startOfWeek.setDate(today.getDate() - dayOfWeek + (dayOfWeek === 0 ? -6 : 1)); // 週一開始
            
            startDateInput.value = startOfWeek.toISOString().split('T')[0];
            endDateInput.value = today.toISOString().split('T')[0];
        };
    }

    // 上週
    if (lastWeekBtn) {
        lastWeekBtn.onclick = function() {
            const today = new Date();
            const dayOfWeek = today.getDay();
            const startOfLastWeek = new Date(today);
            startOfLastWeek.setDate(today.getDate() - dayOfWeek - 6 + (dayOfWeek === 0 ? -6 : 1));
            const endOfLastWeek = new Date(startOfLastWeek);
            endOfLastWeek.setDate(startOfLastWeek.getDate() + 6);
            
            startDateInput.value = startOfLastWeek.toISOString().split('T')[0];
            endDateInput.value = endOfLastWeek.toISOString().split('T')[0];
        };
    }

    // 本月
    if (thisMonthBtn) {
        thisMonthBtn.onclick = function() {
            const today = new Date();
            const startOfMonth = new Date(today.getFullYear(), today.getMonth(), 1);
            
            startDateInput.value = startOfMonth.toISOString().split('T')[0];
            endDateInput.value = today.toISOString().split('T')[0];
        };
    }

    // 上月
    if (lastMonthBtn) {
        lastMonthBtn.onclick = function() {
            const today = new Date();
            const startOfLastMonth = new Date(today.getFullYear(), today.getMonth() - 1, 1);
            const endOfLastMonth = new Date(today.getFullYear(), today.getMonth(), 0);
            
            startDateInput.value = startOfLastMonth.toISOString().split('T')[0];
            endDateInput.value = endOfLastMonth.toISOString().split('T')[0];
        };
    }

    // 日期範圍驗證
    startDateInput.addEventListener('change', function() {
        if (endDateInput.value && this.value > endDateInput.value) {
            alert('開始日期不能晚於結束日期');
            this.value = '';
        }
    });

    endDateInput.addEventListener('change', function() {
        if (startDateInput.value && this.value < startDateInput.value) {
            alert('結束日期不能早於開始日期');
            this.value = '';
        }
    });

    // 表單提交前確保正確的輸入框被啟用
    document.querySelector('form').addEventListener('submit', function(e) {
        if (searchTypeSelect.value === 'code') {
            codeInput.disabled = false;
            dateInput.disabled = true;
            startDateInput.disabled = true;
            endDateInput.disabled = true;
            
            if (!codeInput.value.trim()) {
                e.preventDefault();
                alert('請輸入產品代碼');
                codeInput.focus();
                return false;
            }
        } else if (searchTypeSelect.value === 'date') {
            dateInput.disabled = false;
            codeInput.disabled = true;
            startDateInput.disabled = true;
            endDateInput.disabled = true;
            
            if (!dateInput.value) {
                e.preventDefault();
                alert('請選擇日期');
                dateInput.focus();
                return false;
            }
        } else if (searchTypeSelect.value === 'date_range') {
            startDateInput.disabled = false;
            endDateInput.disabled = false;
            codeInput.disabled = true;
            dateInput.disabled = true;
            
            if (!startDateInput.value || !endDateInput.value) {
                e.preventDefault();
                alert('請選擇開始日期和結束日期');
                if (!startDateInput.value) startDateInput.focus();
                else endDateInput.focus();
                return false;
            }
            
            if (startDateInput.value > endDateInput.value) {
                e.preventDefault();
                alert('開始日期不能晚於結束日期');
                startDateInput.focus();
                return false;
            }
        }
    });
});
</script>
@endsection
