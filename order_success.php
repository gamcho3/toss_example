<!DOCTYPE html>
<html>
<head> 
<meta charset="utf-8">
<title>PHP 프로그래밍 입문 - 주문 완료</title>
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
    .success_message {
        font-size: 1.2em;
        color: #27ae60;
        margin: 30px 0;
        padding: 20px;
        background-color: #e8f8f5;
        border-radius: 8px;
    }
    .order_info {
        margin: 30px auto;
        width: 600px;
        text-align: left;
        background-color: #f8f8f8;
        padding: 20px;
        border-radius: 8px;
    }
    .order_info p {
        margin: 10px 0;
        font-size: 1em;
    }
    .order_info strong {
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
    // 토스페이먼츠에서 리다이렉트로 전달한 파라미터 받기
    $paymentKey = isset($_GET["paymentKey"]) ? $_GET["paymentKey"] : "";
    $orderId = isset($_GET["orderId"]) ? $_GET["orderId"] : "";
    $amount = isset($_GET["amount"]) ? $_GET["amount"] : 0;
    
    if (empty($paymentKey) || empty($orderId) || $amount <= 0) {
        echo "<h3>주문 실패</h3>";
        echo "<p class='success_message' style='color:#e74c3c; background-color:#fadbd8;'>유효하지 않은 결제 정보입니다.</p>";
        echo "<div class='buttons'><button onclick='location.href=\"items.php\"'>쇼핑 계속하기</button></div>";
    } else {
        // 토스페이먼츠 결제 승인 API 호출
        $secretKey = 'test_sk_DLJOpm5QrlPAd7LN2N25rPNdxbWn'; // 테스트 시크릿 키
        $url = "https://api.tosspayments.com/v1/payments/confirm";
        
        $data = array(
            "paymentKey" => $paymentKey,
            "orderId" => $orderId,
            "amount" => $amount
        );
        
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array(
            "Authorization: Basic " . base64_encode($secretKey . ":"),
            "Content-Type: application/json"
        ));
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        
        $result = json_decode($response, true);
        
        if ($httpCode == 200 && isset($result["status"]) && $result["status"] == "DONE") {
            // 결제 승인 성공
            $method = isset($result["method"]) ? $result["method"] : "알 수 없음";
            $approvedAt = isset($result["approvedAt"]) ? $result["approvedAt"] : "";
            
            // 장바구니 비우기
            $_SESSION["cart"] = array();
?>
	    <h3>주문 완료</h3>
        <div class="success_message">
            ✓ 결제가 성공적으로 완료되었습니다!
        </div>
        
        <div class="order_info">
            <p><strong>주문번호:</strong> <?=htmlspecialchars($orderId)?></p>
            <p><strong>결제금액:</strong> <?=number_format($amount)?>원</p>
            <p><strong>결제수단:</strong> <?=htmlspecialchars($method)?></p>
            <p><strong>결제일시:</strong> <?=htmlspecialchars($approvedAt)?></p>
        </div>
        
        <div class="buttons">
            <button onclick="location.href='items.php'">쇼핑 계속하기</button>
            <button onclick="location.href='index.php'">홈으로 가기</button>
        </div>
<?php
        } else {
            // 결제 승인 실패
            $errorCode = isset($result["code"]) ? $result["code"] : "UNKNOWN_ERROR";
            $errorMessage = isset($result["message"]) ? $result["message"] : "알 수 없는 오류가 발생했습니다.";
?>
	    <h3>주문 실패</h3>
        <div class="success_message" style="color:#e74c3c; background-color:#fadbd8;">
            ✗ 결제 승인에 실패했습니다.
        </div>
        
        <div class="order_info">
            <p><strong>오류 코드:</strong> <?=htmlspecialchars($errorCode)?></p>
            <p><strong>오류 메시지:</strong> <?=htmlspecialchars($errorMessage)?></p>
        </div>
        
        <div class="buttons">
            <button onclick="location.href='cart.php'">장바구니로 돌아가기</button>
            <button onclick="location.href='items.php'">쇼핑 계속하기</button>
        </div>
<?php
        }
    }
?>
	</div> 
</section> 
<footer>
    <?php include "footer.php";?>
</footer>
</body>
</html>
