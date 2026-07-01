<?php
session_start();
include '../includes/db.php';
include '../includes/buyer_header.php';
$user_id = $_SESSION['user_id'];

// Fetch all cart items
$res = $conn->query("SELECT c.product_id, c.quantity, p.price 
                     FROM cart c 
                     JOIN products p ON c.product_id = p.id 
                     WHERE c.user_id='$user_id'");

if($res->num_rows > 0){
    while($row = $res->fetch_assoc()){
        $product_id = $row['product_id'];
        $quantity = (int)$row['quantity'];
        $price = (float)$row['price'];  // ✅ ensure numeric

        $total_price = $price * $quantity;  // ✅ safe multiplication

        // Insert into orders
        $conn->query("INSERT INTO orders (user_id, product_id, quantity, total_price, status) 
                      VALUES ('$user_id','$product_id','$quantity','$total_price','pending')");
    }

    // Clear cart
    $conn->query("DELETE FROM cart WHERE user_id='$user_id'");

    echo "<h3>✅ Order placed successfully!</h3>";
    echo "<a href='orders.php'>View My Orders</a>";
} else {
    echo "<p>Your cart is empty.</p>";
}
include '../includes/footer.php';
?>
