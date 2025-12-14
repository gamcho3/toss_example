<?php
    session_start();
    
    // Retrieve product details from GET request
    // In a real app, you might only pass ID and fetch details from DB to prevent tampering,
    // but for this exercise we will trust the passed parameters or minimal DB check.
    // Let's stick to simple session storage.
    
    if (isset($_GET["id"]) && isset($_GET["name"]) && isset($_GET["price"]) && isset($_GET["image_path"])) {
        $id = $_GET["id"];
        $name = $_GET["name"];
        $price = $_GET["price"];
        $image_path = $_GET["image_path"];
        
        // Initialize cart if not exists
        if (!isset($_SESSION["cart"])) {
            $_SESSION["cart"] = array();
        }
        
        // Check if item already exists in cart, maybe increase quantity?
        // For simplicity, we will just add it as a new line item or increment quantity if found.
        
        $found = false;
        for ($i = 0; $i < count($_SESSION["cart"]); $i++) {
            if ($_SESSION["cart"][$i]["id"] == $id) {
                $_SESSION["cart"][$i]["qty"] += 1;
                $found = true;
                break;
            }
        }
        
        if (!$found) {
            $new_item = array(
                "id" => $id,
                "name" => $name,
                "price" => $price,
                "image_path" => $image_path,
                "qty" => 1
            );
            array_push($_SESSION["cart"], $new_item);
        }
    }
    
    // Redirect back to items.php or cart.php
    echo "
        <script>
            alert('장바구니에 상품이 담겼습니다.');
            history.go(-1);
        </script>
    ";
?>
