<?php
session_start();
include '../includes/db.php';

if(!isset($_SESSION['user_id'])){
    header("Location: ../login.php");
    exit();
}

$seller_id = $_SESSION['user_id'];

if(!isset($_GET['id'])){
    header("Location: manage_products.php");
    exit();
}

$product_id = intval($_GET['id']);

// Optional: Delete product image file
$stmt = $conn->prepare("SELECT image FROM products WHERE id=? AND seller_id=?");
$stmt->bind_param("ii", $product_id, $seller_id);
$stmt->execute();
$stmt->bind_result($image_name);
$stmt->fetch();
$stmt->close();

if($image_name && file_exists("../assets/images/".$image_name)){
    unlink("../assets/images/".$image_name);
}

// Delete product
$stmt2 = $conn->prepare("DELETE FROM products WHERE id=? AND seller_id=?");
$stmt2->bind_param("ii", $product_id, $seller_id);
$stmt2->execute();
$stmt2->close();

header("Location: manage_products.php");
exit();
?>
