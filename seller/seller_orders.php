<?php
session_start();
include '../includes/db.php';
include '../includes/seller_header.php'; 

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'seller'){
    header("Location: ../login.php");
    exit();
}

$seller_id = $_SESSION['user_id'];

// Handle status update
if(isset($_POST['update_status'])){
    $order_id = intval($_POST['order_id']);
    $new_status = $_POST['status'];
    $allowed = ['Pending','Shipped','Delivered','Cancelled'];

    if(in_array($new_status, $allowed)){
        // If marking as Delivered, update stock
        if($new_status == 'Delivered'){
            $stmt = $conn->prepare("SELECT product_id, quantity FROM orders WHERE id=?");
            $stmt->bind_param("i", $order_id);
            $stmt->execute();
            $stmt->bind_result($product_id, $quantity);
            $stmt->fetch();
            $stmt->close();

            $stmt2 = $conn->prepare("UPDATE products SET stock = stock - ? WHERE id=?");
            $stmt2->bind_param("ii", $quantity, $product_id);
            $stmt2->execute();
            $stmt2->close();
        }

        $stmt3 = $conn->prepare("UPDATE orders o 
                                 JOIN products p ON o.product_id=p.id 
                                 SET o.status=? 
                                 WHERE o.id=? AND p.seller_id=?");
        $stmt3->bind_param("sii", $new_status, $order_id, $seller_id);
        $stmt3->execute();
        $stmt3->close();
    }
}

// Fetch Pending & Shipped orders
$res = $conn->query("
    SELECT o.id as order_id, o.quantity, o.total_price, o.status, o.created_at,
           p.name as product_name, p.image as product_image,
           u.name as buyer_name
    FROM orders o
    JOIN products p ON o.product_id=p.id
    JOIN users u ON o.user_id=u.id
    WHERE p.seller_id='$seller_id' AND o.status != 'Delivered' AND o.status != 'Cancelled'
    ORDER BY o.created_at DESC
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Seller Orders | ECO-SHOP</title>
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700&display=swap" rel="stylesheet">
<style>
* {margin:0; padding:0; box-sizing:border-box; font-family:'Montserrat', sans-serif;}
body { background:#f0f2f5; padding:50px; }

/* Header */
h1 { text-align:center; color:#2E8B57; margin-bottom:40px; }

/* Orders Grid */
.order-grid { display:flex; flex-wrap:wrap; gap:20px; justify-content:center; }
.order-card {
    background:white; border-radius:20px; box-shadow:0 10px 25px rgba(0,0,0,0.15);
    width:300px; padding:20px; text-align:center; transition:0.3s;
}
.order-card:hover { transform:translateY(-5px); box-shadow:0 15px 30px rgba(0,0,0,0.2); }

/* Product Image */
.order-card img { width:120px; height:120px; object-fit:cover; border-radius:15px; margin-bottom:15px; }

/* Order Details */
.order-card h3 { color:#2E8B57; margin-bottom:10px; }
.order-card p { font-size:14px; margin:5px 0; }
.order-card .status { font-weight:600; padding:5px 10px; border-radius:12px; color:white; display:inline-block; }
.status-Pending { background:#f0ad4e; }
.status-Shipped { background:#5bc0de; }

/* Status Form */
.status-form select {
    padding:6px 10px; border-radius:8px; border:1px solid #ccc; font-size:14px;
}
.status-form button {
    padding:6px 12px; border:none; border-radius:8px; background:#2E8B57; color:white; cursor:pointer;
    font-weight:600; transition:0.3s;
}
.status-form button:hover { background:#3CB371; }
</style>
</head>
<body>

<h1>Pending & Shipped Orders</h1>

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
            <p class="status status-<?php echo $row['status']; ?>"><?php echo $row['status']; ?></p>

            <form method="POST" class="status-form">
                <input type="hidden" name="order_id" value="<?php echo $row['order_id']; ?>">
                <select name="status">
                    <option value="Pending" <?php if($row['status']=='Pending') echo 'selected'; ?>>Pending</option>
                    <option value="Shipped" <?php if($row['status']=='Shipped') echo 'selected'; ?>>Shipped</option>
                    <option value="Delivered">Delivered</option>
                    <option value="Cancelled">Cancelled</option>
                </select>
                <button type="submit" name="update_status">Update Status</button>
            </form>
        </div>
    <?php } ?>
<?php } else { ?>
    <p style="text-align:center; font-size:18px; color:#777;">No pending or shipped orders.</p>
<?php } ?>
</div>

</body>
</html>
