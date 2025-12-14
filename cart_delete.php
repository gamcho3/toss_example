<?php
    session_start();
    
    if (isset($_GET["index"])) {
        $index = $_GET["index"];
        
        if (isset($_SESSION["cart"][$index])) {
            unset($_SESSION["cart"][$index]);
            // Re-index array to prevent gaps
            $_SESSION["cart"] = array_values($_SESSION["cart"]);
        }
    }
    
    echo "
        <script>
            location.href = 'cart.php';
        </script>
    ";
?>
