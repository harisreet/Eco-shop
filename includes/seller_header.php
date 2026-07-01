<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'seller') {
    header("Location: ../login.php");
    exit();
}
?>


<!DOCTYPE html>
<html>
<head>
    <title>ECO-SHOP - Seller</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@500;700&display=swap" rel="stylesheet">
    <style>
        body { margin:0; font-family: 'Montserrat', sans-serif; }

        /* Header Bar */
        .seller-header {
            display:flex; justify-content:space-between; align-items:center;
            padding:15px 40px; background:#2E8B57; color:#fff;
            box-shadow:0 2px 6px rgba(0,0,0,0.2); position:sticky; top:0; z-index:1000;
        }
        .seller-header h2 {
            margin:0; font-size:22px; font-weight:700; letter-spacing:1px;
        }

        /* Navigation */
        .seller-nav { display:flex; gap:20px; }
        .seller-nav a {
            text-decoration:none; color:#fff; font-weight:500;
            padding:8px 15px; border-radius:8px; transition:background 0.3s;
        }
        .seller-nav a:hover { background:rgba(255,255,255,0.2); }

        /* Right Profile */
        .seller-profile { display:flex; align-items:center; gap:12px; }
        .seller-profile span { font-weight:600; }
        .logout-btn {
            background:#E74C3C; color:#fff; padding:6px 12px;
            border:none; border-radius:6px; cursor:pointer; font-size:14px;
            transition:0.3s;
        }
        .logout-btn:hover { background:#C0392B; }
    </style>
</head>
<body>
    <header class="seller-header">
        <h2>ECO-SHOP</h2>
        <nav class="seller-nav">
            <a href="../seller/seller_orders.php">Orders</a>
            <a href="../seller/revenue_orders.php">Revenue</a>
            <a href="../seller/add_products.php">Add Product</a>
            <a href="../seller/manage_products.php">Manage Products</a>
        </nav>
        <div class="seller-profile">
            <form method="POST" action="../logout.php" style="margin:0;">
                <button type="submit" class="logout-btn">Logout</button>
            </form>
        </div>
    </header>
