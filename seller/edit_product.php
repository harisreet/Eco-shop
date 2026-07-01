<?php
session_start();
include '../includes/db.php';
include '../includes/seller_header.php';

if(!isset($_SESSION['user_id'])){
    header("Location: ../login.php");
    exit();
}

$seller_id = $_SESSION['user_id'];

// Get product ID
if(!isset($_GET['id'])){
    header("Location: manage_products.php");
    exit();
}

$product_id = intval($_GET['id']);

// Fetch product details
$stmt = $conn->prepare("SELECT * FROM products WHERE id=? AND seller_id=?");
$stmt->bind_param("ii", $product_id, $seller_id);
$stmt->execute();
$result = $stmt->get_result();

if($result->num_rows == 0){
    echo "<p style='text-align:center; margin-top:50px;'>Product not found!</p>";
    exit();
}

$product = $result->fetch_assoc();

// Handle form submission
if(isset($_POST['update_product'])){
    $name = $_POST['name'];
    $price = floatval($_POST['price']);
    $stock = intval($_POST['stock']);
    $description = $_POST['description'];

    // Handle image upload
    if(isset($_FILES['image']) && $_FILES['image']['name'] != ''){
        $image_name = time() . '_' . $_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], "../assets/images/" . $image_name);
    } else {
        $image_name = $product['image'];
    }

    $stmt2 = $conn->prepare("UPDATE products SET name=?, price=?, stock=?, description=?, image=? WHERE id=? AND seller_id=?");
    $stmt2->bind_param("sdisiii", $name, $price, $stock, $description, $image_name, $product_id, $seller_id);
    if($stmt2->execute()){
        header("Location: manage_products.php");
        exit();
    } else {
        $error = "Failed to update product.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Edit Product</title>
<style>
body { font-family:'Montserrat',sans-serif; background:#f4f7f9; padding:40px; }
form { max-width:500px; margin:auto; background:#fff; padding:20px; border-radius:12px; box-shadow:0 2px 8px rgba(0,0,0,0.2); }
h2 { text-align:center; color:#2E8B57; margin-bottom:20px; }
input, textarea { width:100%; padding:10px; margin:8px 0; border-radius:8px; border:1px solid #ccc; }
button { padding:10px 20px; background:#2E8B57; color:#fff; border:none; border-radius:8px; cursor:pointer; }
button:hover { background:#3CB371; }
.error { color:red; text-align:center; }
</style>
</head>
<body>
<h2>Edit Product</h2>
<?php if(isset($error)) echo "<p class='error'>$error</p>"; ?>
<form method="POST" enctype="multipart/form-data">
    <label>Product Name</label>
    <input type="text" name="name" value="<?php echo htmlspecialchars($product['name']); ?>" required>

    <label>Price</label>
    <input type="number" name="price" step="0.01" value="<?php echo $product['price']; ?>" required>

    <label>Stock</label>
    <input type="number" name="stock" value="<?php echo $product['stock']; ?>" required>

    <label>Description</label>
    <textarea name="description" rows="4" required><?php echo htmlspecialchars($product['description']); ?></textarea>

    <label>Image</label>
    <input type="file" name="image">
    <small>Leave blank to keep existing image</small>

    <button type="submit" name="update_product">Update Product</button>
</form>
</body>
</html>
