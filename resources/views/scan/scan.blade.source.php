<!DOCTYPE html>
<html lang="zh-TW">
<head>
<meta charset="UTF-8">
<title>條碼掃描存入資料庫</title>
<style>
/* 訊息提示樣式 */
#message {
    width: 200px;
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
#message.success { background-color: #4CAF50; }  /* 成功綠色 */
#message.error { background-color: #f44336; }    /* 錯誤紅色 */
</style>
<script>
window.onload = function() {
    const input = document.getElementById("barcode");
    const message = document.getElementById("message");

    input.focus(); // 頁面載入自動聚焦輸入框

    input.addEventListener("keydown", function(event) {
        if(event.key === "Enter") {
            const code = input.value.trim();
            if(code === "") return;

            fetch("app.php", {
                method: "POST",
                headers: {"Content-Type": "application/json"},
                body: JSON.stringify({code: code})
            })
            .then(res => res.json())
            .then(data => {
                // 顯示訊息
                message.textContent = data.message;
                message.className = data.success ? "success" : "error";
                message.style.display = "block";

                // 3秒後消失
                setTimeout(() => { message.style.display = "none"; }, 2000);

                input.value = ""; // 清空輸入框
                input.focus();    // 再次聚焦等待下一個掃碼
            })
            .catch(err => {
                message.textContent = "存入失敗";
                message.className = "error";
                message.style.display = "block";
                setTimeout(() => { message.style.display = "none"; }, 2000);
                input.value = "";
                input.focus();
            });
        }
    });
};
</script>
</head>
<body>
    <div align="center">
        <h1>掃描條碼</h1>
        <input type="text" id="barcode" placeholder="請掃描條碼" autocomplete="off">
        <div id="message"></div>
    </div>
</body>
</html>
