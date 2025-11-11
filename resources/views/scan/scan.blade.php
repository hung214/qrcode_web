@extends('layouts.app')

@section('title', 'Scan List')

@section('content')
    <style>
        /* 訊息提示樣式 */
        #message {
            max-width: 400px;
            width: 100%;
            margin-top: 10px;
            padding: 12px 16px;
            border-radius: 8px;
            display: none;
            color: #fff;
            font-weight: bold;
            font-size: 16px;
            text-align: center;
        }

        /* 全局修改 placeholder 樣式 */
        .form-control::placeholder {
            color: #a3aab1;
            opacity: 1;
        }

        #message.success {
            background-color: #28a745;
        }

        #message.error {
            background-color: #dc3545;
        }

        /* Mobile-specific styles for scan page */
        @media (max-width: 768px) {
            .table-responsive .table {
                font-size: 14px;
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
                border: 1px solid #dee2e6;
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

            .table td:nth-child(1):before { content: "編號: "; }
            .table td:nth-child(2):before { content: "商品編碼: "; }
            .table td:nth-child(3):before { content: "商品名稱: "; }
            .table td:nth-child(4):before { content: "商品類型: "; }
            .table td:nth-child(5):before { content: "總領取次數: "; }
        }
    </style>
    <script>
        window.onload = function() {
            const input = document.getElementById("barcode");
            const message = document.getElementById("message");
            const get_message = document.getElementById("get_message");

            input.focus(); // 頁面載入自動聚焦輸入框

            input.addEventListener("keydown", function(event) {
                if (event.key === "Enter") {
                    const code = input.value.trim();
                    if (code === "") return;

                    fetch("{{ route('scan.store') }}", {
                            method: "POST",
                            headers: {
                                "Content-Type": "application/json",
                                "X-CSRF-TOKEN": "{{ csrf_token() }}"
                            },
                            body: JSON.stringify({
                                code: code
                            })
                        })
                        .then(res => res.json())
                        .then(data => {
                            // 顯示訊息
                            message.textContent = data.message;
                            message.className = data.success ? "success" : "error";
                            message.style.display = "block";
                            // 3秒後消失
                            setTimeout(() => {
                                message.style.display = "none";
                            }, 2000);

                            let count = $("#get_message tr").length + 1;

                            if (data.scan) {
                                str = "<tr><td>" + count + "</td><td>" + data.scan["code"] +"</td><td>"+ data.scan["name"] +"</td><td>"+ data.scan["type"]
                                    if(data.scan['count']){
                                        str += "</td><td>" + data.scan['count']
                                    }
                                str += "</td></tr>"
                                $("#get_message").prepend(str);
                            }
                                // get_message.textContent = data.scan;
                            input.value = ""; // 清空輸入框
                            input.focus(); // 再次聚焦等待下一個掃碼
                        })
                        .catch(err => {
                            message.textContent = "存入失敗";
                            message.className = "error";
                            message.style.display = "block";
                            setTimeout(() => {
                                message.style.display = "none";
                            }, 2000);
                            input.value = "";
                            input.focus();
                        });
                }
            });
        };
    </script>
    <div class="container-fluid">
        <div class="text-center mb-4">
            <h2>掃描條碼</h2>
        </div>

        <div class="row justify-content-center">
            <div class="col-12 col-lg-8">
                <div class="mb-4">
                    <input type="text" id="barcode" class="form-control form-control-lg" placeholder="請掃描條碼或手動輸入" autocomplete="off">
                    <div class="d-flex justify-content-center mt-3">
                        <div id="message"></div>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th>編號</th>
                                <th>商品編碼</th>
                                <th>商品名稱</th>
                                <th>商品類型</th>
                                <th>總領取次數</th>
                            </tr>
                        </thead>
                        <tbody id="get_message">
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
