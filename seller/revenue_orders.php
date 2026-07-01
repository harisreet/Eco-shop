<?php
session_start();
include '../includes/db.php';
include '../includes/seller_header.php'; 


if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'seller'){
    header("Location: ../login.php");
    exit();
}

$seller_id = $_SESSION['user_id'];

// Fetch all delivered orders for this seller
$res = $conn->query("
    SELECT o.id as order_id, o.quantity, o.total_price, o.created_at,
           p.name as product_name, p.image as product_image,
           u.name as buyer_name
    FROM orders o
    JOIN products p ON o.product_id = p.id
    JOIN users u ON o.user_id = u.id
    WHERE p.seller_id='$seller_id' AND o.status='Delivered'
    ORDER BY o.created_at DESC
");

// Calculate total revenue
$revenue_res = $conn->query("
    SELECT SUM(total_price) as total_revenue
    FROM orders o
    JOIN products p ON o.product_id=p.id
    WHERE p.seller_id='$seller_id' AND o.status='Delivered'
");
$revenue_row = $revenue_res->fetch_assoc();
$total_revenue = $revenue_row['total_revenue'] ?? 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Revenue Orders | ECO-SHOP</title>
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700&display=swap" rel="stylesheet">
<style>
* {margin:0; padding:0; box-sizing:border-box; font-family:'Montserrat', sans-serif;}
body { background:#f7f9fc; padding:40px; }

/* Header */
h1 { text-align:center; color:#2E8B57; font-size:36px; margin-bottom:20px; letter-spacing:2px; }
.revenue { text-align:center; font-size:24px; font-weight:700; color:#333; margin-bottom:40px; }

/* Orders Grid */
.order-grid {
    display:grid;
    grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
    gap:25px;
}

/* Card */
.order-card {
    background:white; border-radius:20px; box-shadow:0 12px 30px rgba(0,0,0,0.12);
    padding:20px; text-align:center; transition:all 0.3s ease;
}
.order-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 18px 35px rgba(0,0,0,0.18);
}

/* Product Image */
.order-card img { width:130px; height:130px; object-fit:cover; border-radius:15px; margin-bottom:15px; }

/* Order Details */
.order-card h3 { color:#2E8B57; margin-bottom:8px; font-size:22px; }
.order-card p { font-size:14px; margin:5px 0; color:#555; }
.status { font-weight:600; padding:6px 12px; border-radius:12px; color:white; display:inline-block; margin:8px 0; font-size:14px; background:#28a745; }

/* Empty State */
.empty-state { text-align:center; font-size:18px; color:#777; grid-column: 1 / -1; }
</style>
</head>
<body>

<h1>Delivered Orders</h1>
<div class="revenue">Total Revenue: ₹<?php echo $total_revenue; ?></div>

<div class="order-grid">
<?php if($res->num_rows > 0){ ?>
    <?php while($row = $res->fetch_assoc()){ ?>
        <div class="order-card">
            <img src="../assets/images/<?php echo $row['product_image']; ?>" alt="<?php echo $row['product_name']; ?>">
            <h3><?php echo $row['product_name']; ?></h3>
            <p><b>Buyer:</b> <?php echo $row['buyer_name']; ?></p>
            <p><b>Quantity:</b> <?php echo $row['quantity']; ?></p>
            <p><b>Total Price:</b> ₹<?php echo $row['total_price']; ?></p>
            <p><b>Ordered On:</b> <?php echo $row['created_at']; ?></p>
            <p class="status">Delivered</p>
        </div>
    <?php } ?>
<?php } else { ?>
    <div class="empty-state">No delivered orders yet.</div>
<?php } ?>
</div>

</body>
</html>
