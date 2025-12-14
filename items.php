<!DOCTYPE html>
<html>
<head> 
<meta charset="utf-8">
<title>PHP 프로그래밍 입문 - 상품 목록</title>
<link rel="stylesheet" type="text/css" href="./css/common.css">
<style>
    /* 상품 목록 스타일 */
    #product_box {
        width: 1000px;
        margin: 20px auto;
    }
    #product_box h3 {
        margin-bottom: 20px;
        padding-bottom: 10px;
        border-bottom: solid 1px #cccccc;
        font-size: 1.2em;
        font-weight: bold;
    }
    #product_list {
        display: flex;
        flex-wrap: wrap;
        padding: 0;
        margin: 0;
        list-style: none;
        gap: 20px;
    }
    #product_list li {
        width: calc((100% - 40px) / 3);
        box-sizing: border-box;
        border: 1px solid #ddd;
        border-radius: 8px;
        overflow: hidden;
        background-color: #fff;
        box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        transition: transform 0.2s;
    }
    #product_list li:hover {
        transform: translateY(-5px);
    }
    #product_list .img_wrapper {
        width: 100%;
        height: 320px;
        overflow: hidden;
        background-color: #f8f8f8;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    #product_list .img_wrapper img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    #product_list .info {
        padding: 15px;
        text-align: center;
    }
    #product_list .info .name {
        font-size: 1.1em;
        font-weight: bold;
        color: #333;
        margin-bottom: 10px;
        display: block;
    }
    #product_list .info .price {
        font-size: 1em;
        color: #e74c3c;
        font-weight: bold;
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
   	<div id="product_box">
	    <h3>
			상품 목록
		</h3>
        <ul id="product_list">
<?php
	$con = mysqli_connect("localhost", "user1", "12345", "sample");
	$sql = "select * from products order by id desc";
	$result = mysqli_query($con, $sql);

	if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_array($result)) {
            $name = $row["name"];
            $image_path = $row["image_path"];
            $price = $row["price"];
            
            // 이미지 경로에 http가 없으면 로컬 경로로 가정 (여기서는 예시 데이터가 https라 그대로 사용)
            // 만약 실제 파일 업로드 구현이라면 "./data/".$image_path 처럼 변경 필요 가능성 있음
            // sample 데이터는 외부 URL로 되어있음.
?>
            <li>
                <div class="img_wrapper">
                    <img src="<?=$image_path?>" alt="<?=$name?>">
                </div>
                <div class="info">
                    <span class="name"><?=$name?></span>
                    <span class="price"><?=number_format($price)?>원</span>
                    <button style="margin-top:10px; cursor:pointer;" onclick="location.href='cart_insert.php?id=<?=$row['id']?>&name=<?=urlencode($name)?>&price=<?=$price?>&image_path=<?=urlencode($image_path)?>'">장바구니 담기</button>
                </div>
            </li>
<?php
        }
    } else {
        echo "<p style='text-align:center; width:100%; padding: 50px;'>등록된 상품이 없습니다.</p>";
    }
    mysqli_close($con);
?>
        </ul>
	</div> 
</section> 
<footer>
    <?php include "footer.php";?>
</footer>
</body>
</html>
