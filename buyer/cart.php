<?php
session_start();
include '../includes/db.php';
include '../includes/buyer_header.php';
$user_id = $_SESSION['user_id'];

$res = $conn->query("SELECT c.id as cart_id, p.name, p.price, p.image, c.quantity 
                     FROM cart c 
                     JOIN products p ON c.product_id = p.id 
                     WHERE c.user_id='$user_id'");
$total = 0;
?>

<!DOCTYPE html>
<html>
<head>
    <title>Your Cart | ECO-SHOP</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        * { margin:0; padding:0; box-sizing:border-box; font-family:'Montserrat', sans-serif; }
        body { background:#f5f7f6; color:#333; }
        .container { max-width:1100px; margin:30px auto; padding:0 20px; }
        h2 { text-align:center; color:#2E8B57; margin-bottom:30px; font-size:32px; }

        .cart-grid { display:grid; grid-template-columns:repeat(auto-fit,minmax(280px,1fr)); gap:25px; }

        .cart-card {
            background:#fff;
            border-radius:20px;
            padding:20px;
            box-shadow:0 10px 30px rgba(0,0,0,0.1);
            display:flex;
            flex-direction:column;
            align-items:center;
            transition: transform 0.3s, box-shadow 0.3s;
            position:relative;
        }
        .cart-card:hover { transform:translateY(-5px); box-shadow:0 15px 35px rgba(0,0,0,0.2); }

        .cart-card img { width:120px; height:120px; object-fit:cover; border-radius:15px; margin-bottom:15px; }

        .cart-card h3 { font-size:18px; font-weight:700; margin-bottom:10px; text-align:center; }
        .cart-details { width:100%; text-align:left; font-size:14px; margin-bottom:15px; }
        .cart-details p { margin:6px 0; }

        .cart-card form { margin-top:auto; width:100%; text-align:center; }
        .cart-card form input[type="submit"] {
            background:#2E8B57;
            color:#fff;
            border:none;
            padding:10px 20px;
            border-radius:12px;
            cursor:pointer;
            font-weight:600;
            transition:0.3s;
        }
        .cart-card form input[type="submit"]:hover { background:#3CB371; transform:scale(1.05); }

        .cart-total { text-align:right; font-size:20px; font-weight:700; margin-top:30px; }
        .checkout-btn {
            display:block;
            margin:20px 0;
            padding:15px 25px;
            background:#2E8B57;
            color:#fff;
            font-size:18px;
            text-align:center;
            text-decoration:none;
            border-radius:12px;
            font-weight:600;
            transition:0.3s;
        }
        .checkout-btn:hover { background:#3CB371; transform:scale(1.03); }

        @media(max-width:768px){ .cart-grid { grid-template-columns:1fr; } }
    </style>
</head>
<body>
<div class="container">
    <h2>Your Cart</h2>

    <?php if($res->num_rows > 0){ ?>
        <div class="cart-grid">
        <?php while($row = $res->fetch_assoc()){
            $subtotal = $row['price'] * $row['quantity'];
            $total += $subtotal;
        ?>
            <div class="cart-card">
                <img src="../assets/images/<?php echo $row['image']; ?>" alt="<?php echo $row['name']; ?>">
                <h3><?php echo $row['name']; ?></h3>
                <div class="cart-details">
                    <p><b>Price:</b> ₹<?php echo $row['price']; ?></p>
                    <p><b>Quantity:</b> <?php echo $row['quantity']; ?></p>
                    <p><b>Subtotal:</b> ₹<?php echo $subtotal; ?></p>
                </div>
                <form method="POST" action="remove_from_cart.php">
                    <input type="hidden" name="cart_id" value="<?php echo $row['cart_id']; ?>">
                    <input type="submit" value="Remove">
                </form>
            </div>
        <?php } ?>
        </div>

        <div class="cart-total">
            Total: ₹<?php echo $total; ?>
        </div>
        <a class="checkout-btn" href="checkout.php">Proceed to Checkout</a>

    <?php } else { ?>
        <p style="text-align:center; font-size:18px; color:#777;">Your cart is empty.</p>
    <?php } ?>
</div>
</body>
</html>
