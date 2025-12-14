<!DOCTYPE html>
<html>
<head> 
<meta charset="utf-8">
<title>PHP 프로그래밍 입문 - 주문 실패</title>
<link rel="stylesheet" type="text/css" href="./css/common.css">
<style>
    #order_box {
        width: 1000px;
        margin: 20px auto;
        padding: 40px;
        text-align: center;
    }
    #order_box h3 {
        margin-bottom: 30px;
        padding-bottom: 10px;
        border-bottom: solid 1px #cccccc;
        font-size: 1.5em;
        font-weight: bold;
    }
    .fail_message {
        font-size: 1.2em;
        color: #e74c3c;
        margin: 30px 0;
        padding: 20px;
        background-color: #fadbd8;
        border-radius: 8px;
    }
    .error_info {
        margin: 30px auto;
        width: 600px;
        text-align: left;
        background-color: #f8f8f8;
        padding: 20px;
        border-radius: 8px;
    }
    .error_info p {
        margin: 10px 0;
        font-size: 1em;
    }
    .error_info strong {
        display: inline-block;
        width: 150px;
        color: #443e58;
    }
    .buttons {
        margin-top: 40px;
    }
    .buttons button {
        padding: 12px 30px;
        font-size: 1em;
        cursor: pointer;
        margin: 0 10px;
    }
</style>
</head>
<body> 
<header>
    <?php include "header.php";?>
</header>  
<section>
    <div id="main_img_bar">
        <img src="./img/main_img.png">
    </div>
   	<div id="order_box">
<?php
    // 토스페이먼츠에서 리다이렉트로 전달한 에러 정보 받기
    $errorCode = isset($_GET["code"]) ? $_GET["code"] : "UNKNOWN_ERROR";
    $errorMessage = isset($_GET["message"]) ? $_GET["message"] : "알 수 없는 오류가 발생했습니다.";
    $orderId = isset($_GET["orderId"]) ? $_GET["orderId"] : "";
?>
	    <h3>주문 실패</h3>
        <div class="fail_message">
            ✗ 결제에 실패했습니다.
        </div>
        
        <div class="error_info">
            <p><strong>오류 코드:</strong> <?=htmlspecialchars($errorCode)?></p>
            <p><strong>오류 메시지:</strong> <?=htmlspecialchars($errorMessage)?></p>
            <?php if (!empty($orderId)) { ?>
            <p><strong>주문번호:</strong> <?=htmlspecialchars($orderId)?></p>
            <?php } ?>
        </div>
        
        <div class="buttons">
            <button onclick="location.href='cart.php'">장바구니로 돌아가기</button>
            <button onclick="location.href='items.php'">쇼핑 계속하기</button>
        </div>
	</div> 
</section> 
<footer>
    <?php include "footer.php";?>
</footer>
</body>
</html>
