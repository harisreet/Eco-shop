<?php
session_start();
include '../includes/db.php';
include '../includes/buyer_header.php';

$user_id = $_SESSION['user_id'];

// Fetch all orders for this user
$res = $conn->query("
    SELECT o.id as order_id, o.quantity, o.total_price, o.status, o.created_at, 
           p.name as product_name, p.image as product_image, s.brand_name
    FROM orders o
    JOIN products p ON o.product_id = p.id
    JOIN users s ON p.seller_id = s.id
    WHERE o.user_id='$user_id'
    ORDER BY o.created_at DESC
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Orders | ECO-SHOP</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        * { margin:0; padding:0; box-sizing:border-box; font-family:'Montserrat', sans-serif; }
        body { background:#f5f7f6; color:#333; }

        .container { max-width:1200px; margin:30px auto; padding:0 20px; }

        h2 { text-align:center; color:#2E8B57; margin-bottom:30px; font-size:32px; }

        /* Orders Grid */
        .orders-grid { display:grid; grid-template-columns:repeat(auto-fit,minmax(300px,1fr)); gap:25px; }

        /* Order Card */
        .order-card {
            background:#fff;
            border-radius:20px;
            padding:20px;
            box-shadow:0 10px 30px rgba(0,0,0,0.1);
            transition: transform 0.3s, box-shadow 0.3s;
            display:flex;
            flex-direction:column;
            align-items:center;
            position:relative;
        }
        .order-card:hover { transform:translateY(-5px); box-shadow:0 15px 35px rgba(0,0,0,0.2); }

        /* Product Image */
        .order-card img {
            width:150px;
            height:150px;
            object-fit:cover;
            border-radius:15px;
            margin-bottom:15px;
        }

        /* Brand */
        .brand { 
            background:#2E8B57; 
            color:#fff; 
            font-size:12px; 
            padding:5px 10px; 
            border-radius:12px; 
            margin-bottom:10px; 
        }

        h3 { font-size:18px; font-weight:700; text-align:center; margin-bottom:10px; }

        /* Order Details */
        .order-details { width:100%; text-align:left; font-size:14px; margin-bottom:15px; }
        .order-details p { margin:6px 0; }

        /* Status Badge */
        .status {
            font-weight:600;
            padding:5px 12px;
            border-radius:12px;
            color:#fff;
            display:inline-block;
        }
        .status.Pending { background:#f39c12; }
        .status.Shipped { background:#3498db; }
        .status.Delivered { background:#2ecc71; }
        .status.Cancelled { background:#e74c3c; }

        @media(max-width:768px){ .orders-grid { grid-template-columns:1fr; } }

    </style>
</head>
<body>
<div class="container">
    <h2>My Orders</h2>
    <?php if($res->num_rows > 0){ ?>
        <div class="orders-grid">
        <?php while($row = $res->fetch_assoc()){ ?>
            <div class="order-card">
                <img src="../assets/images/<?php echo $row['product_image']; ?>" alt="<?php echo $row['product_name']; ?>">
                <div class="brand"><?php echo $row['brand_name']; ?></div>
                <h3><?php echo $row['product_name']; ?></h3>
                <div class="order-details">
                    <p><b>Quantity:</b> <?php echo $row['quantity']; ?></p>
                    <p><b>Total Price:</b> ₹<?php echo $row['total_price']; ?></p>
                    <p><b>Ordered On:</b> <?php echo $row['created_at']; ?></p>
                    <p><b>Status:</b> <?php 
$statusClass = ucfirst(strtolower($row['status'])); // Converts "pending" → "Pending"
?>
<span class="status <?php echo $statusClass; ?>"><?php echo $statusClass; ?></span>
</p>
                </div>
            </div>
        <?php } ?>
        </div>
    <?php } else { ?>
        <p style="text-align:center; font-size:18px; color:#777;">You have no orders yet.</p>
    <?php } ?>
</div>
</body>
</html>
