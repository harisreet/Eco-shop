<?php
include '../includes/db.php';
include '../includes/seller_header.php'; // ✅ This already handles session and seller check

$seller_id = $_SESSION['user_id'];

// Fetch all products belonging to this seller
$sql = "SELECT * FROM products WHERE seller_id='$seller_id' ORDER BY id DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Products - ECO-SHOP</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@500;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Montserrat', sans-serif;
            background: #f4f7f9;
            margin: 0;
            padding: 30px;
        }

        h2 {
            text-align: center;
            margin-bottom: 30px;
            color: #2E8B57;
            font-size: 28px;
            letter-spacing: 1px;
        }

        .products-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 25px;
            padding: 10px;
        }

        .product-card {
            background: #fff;
            padding: 20px;
            border-radius: 14px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            transition: transform 0.25s, box-shadow 0.25s;
            position: relative;
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
        }

        .product-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 6px 25px rgba(0,0,0,0.2);
        }

        .product-card img {
            width: 120px;
            height: 120px;
            object-fit: cover;
            border-radius: 12px;
            margin-bottom: 12px;
            border: 2px solid #2E8B57;
        }

        .product-card h3 {
            margin: 10px 0;
            font-size: 20px;
            color: #333;
        }

        .product-card p {
            margin: 6px 0;
            font-size: 15px;
            color: #555;
        }

        .price {
            font-size: 18px;
            font-weight: 700;
            color: #2E8B57;
        }

        .stock {
            font-size: 14px;
            font-weight: 600;
            margin: 5px 0 10px;
        }

        .in-stock {
            color: #27ae60;
        }

        .out-stock {
            color: #e74c3c;
        }

        .product-actions {
            display: flex;
            justify-content: center;
            gap: 12px;
            margin-top: 15px;
        }

        .product-actions a {
            text-decoration: none;
            padding: 8px 16px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .edit-btn {
            background: #3498db;
            color: #fff;
        }
        .edit-btn:hover {
            background: #217dbb;
        }

        .delete-btn {
            background: #e74c3c;
            color: #fff;
        }
        .delete-btn:hover {
            background: #c0392b;
        }

        .no-products {
            text-align: center;
            font-size: 18px;
            color: #777;
            margin-top: 50px;
            font-weight: 500;
        }
    </style>
</head>
<body>

    <h2>Manage Your Products</h2>

    <div class="products-container">
        <?php
        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo "<div class='product-card'>";
                echo "<img src='../assets/images/" . htmlspecialchars($row['image']) . "' alt='Product'>";
                echo "<h3>" . htmlspecialchars($row['name']) . "</h3>";
                echo "<p class='price'>₹" . htmlspecialchars($row['price']) . "</p>";

                if ($row['stock'] > 0) {
                    echo "<p class='stock in-stock'>Stock: " . htmlspecialchars($row['stock']) . "</p>";
                } else {
                    echo "<p class='stock out-stock'>Out of Stock</p>";
                }

                echo "<div class='product-actions'>";
                echo "<a href='edit_product.php?id=" . $row['id'] . "' class='edit-btn'>Edit</a>";
                echo "<a href='delete_product.php?id=" . $row['id'] . "' class='delete-btn' onclick='return confirm(\"Are you sure you want to delete this product?\")'>Delete</a>";
                echo "</div>";
                echo "</div>";
            }
        } else {
            echo "<p class='no-products'>No products added yet.</p>";
        }
        ?>
    </div>

</body>
</html>
