<?php
session_start();
include '../includes/db.php';

// Make sure the user is logged in
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'buyer'){
    header("Location: ../login.php");
    exit();
}

// Check if cart_id is provided
if(isset($_POST['cart_id'])){
    $cart_id = intval($_POST['cart_id']); // sanitize input
    $user_id = $_SESSION['user_id'];

    // Delete only if the cart item belongs to this user
    $stmt = $conn->prepare("DELETE FROM cart WHERE id=? AND user_id=?");
    $stmt->bind_param("ii", $cart_id, $user_id);
    if($stmt->execute()){
        $stmt->close();
        header("Location: cart.php?msg=removed");
        exit();
    } else {
        echo "Error removing item: " . $conn->error;
    }
} else {
    header("Location: cart.php");
    exit();
}
?>
