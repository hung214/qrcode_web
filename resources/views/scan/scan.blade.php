@extends('layouts.app')

@section('title', 'Scan List')

@section('content')
    <style>
        /* 訊息提示樣式 */
        #message {
            width: 300px;
            margin-top: 10px;
            padding: 8px 12px;
            border-radius: 5px;
            display: none;
            color: #fff;
            font-weight: bold;
            /* position: fixed;
                    top: 20px;
                    left: 50%;
                    transform: translateX(-50%);
                    padding: 10px 20px;
                    border-radius: 5px;
                    display: none;
                    color: #fff;
                    font-weight: bold; */
        }
        #get_message {
            /* width: 300px; */
            margin-top: 10px;
            padding: 8px 12px;
            border-radius: 5px;
        }

        /* 全局修改 placeholder 樣式 */
        .form-control::placeholder {
            color: #a3aab1;
            /* Bootstrap 的 text-muted 灰色 */
            opacity: 1;
            /* 確保 Safari、Firefox 不會半透明 */
        }

        #message.success {
            background-color: #4CAF50;
        }

        /* 成功綠色 */
        #message.error {
            background-color: #f44336;
        }

        /* 錯誤紅色 */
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
    <p>
    <div class="text-center">
        <h2>掃描條碼</h2>

        <div class="row justify-content-center">
            <div class="col-12 col-md-8 col-lg-4">
                <input type="text" id="barcode" class="form-control" placeholder="請掃描條碼" autocomplete="off">
                <div class="d-flex justify-content-center">
                    <div id="message"></div>
                </div>
                    <table class="table table-striped">
                        <thead>
                        <tr>
                            <th class="col-1">編號</th>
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
@endsection
