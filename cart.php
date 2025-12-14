<!DOCTYPE html>
<html>
<head> 
<meta charset="utf-8">
<title>PHP 프로그래밍 입문 - 장바구니</title>
<link rel="stylesheet" type="text/css" href="./css/common.css">
<style>
    /* 장바구니 스타일 */
    #cart_box {
        width: 1000px;
        margin: 20px auto;
    }
    #cart_box h3 {
        margin-bottom: 20px;
        padding-bottom: 10px;
        border-bottom: solid 1px #cccccc;
        font-size: 1.2em;
        font-weight: bold;
    }
    #cart_list {
        width: 100%;
        border-top: 2px solid #443e58;
        border-collapse: collapse;
    }
    #cart_list th, #cart_list td {
        border-bottom: 1px solid #ddd;
        padding: 10px;
        text-align: center;
    }
    #cart_list th {
        background-color: #f8f8f8;
    }
    #cart_list .img_col { width: 100px; }
    #cart_list .subject_col { text-align: left; padding-left: 20px; }
    #cart_list img { width: 80px; height: 80px; object-fit: cover; }
    .total_price {
        text-align: right;
        font-size: 1.2em;
        font-weight: bold;
        margin-top: 20px;
        color: #e74c3c;
    }
    .buttons {
        text-align: center;
        margin-top: 30px;
    }
    .buttons button {
        padding: 10px 20px;
        font-size: 1em;
        cursor: pointer;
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
   	<div id="cart_box">
	    <h3>
			장바구니
		</h3>
        <table id="cart_list">
            <thead>
                <tr>
                    <th class="img_col">이미지</th>
                    <th class="subject_col">상품명</th>
                    <th>수량</th>
                    <th>가격</th>
                    <th>합계</th>
                    <th>삭제</th>
                </tr>
            </thead>
            <tbody>
<?php
    if (isset($_SESSION["cart"]) && count($_SESSION["cart"]) > 0) {
        $total_sum = 0;
        foreach ($_SESSION["cart"] as $key => $item) {
            $sum = $item["price"] * $item["qty"];
            $total_sum += $sum;
?>
                <tr>
                    <td><img src="<?=$item["image_path"]?>"></td>
                    <td class="subject_col"><?=$item["name"]?></td>
                    <td><?=$item["qty"]?></td>
                    <td><?=number_format($item["price"])?>원</td>
                    <td><?=number_format($sum)?>원</td>
                    <td><a href="cart_delete.php?index=<?=$key?>">[삭제]</a></td>
                </tr>
<?php
        }
    } else {
        echo "<tr><td colspan='6' style='padding: 50px;'>장바구니에 담긴 상품이 없습니다.</td></tr>";
        $total_sum = 0;
    }
?>
            </tbody>
        </table>
        
        <div class="total_price">
            총 결제 금액 : <?=number_format($total_sum)?>원
        </div>

        <ul class="buttons">
            <button onclick="location.href='items.php'">쇼핑 계속하기</button>
            <button onclick="alert('주문 기능은 구현되지 않았습니다.')">주문하기</button>
        </ul>
	</div> 
</section> 
<footer>
    <?php include "footer.php";?>
</footer>
</body>
</html>
