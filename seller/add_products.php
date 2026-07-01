<?php
session_start();
include '../includes/db.php';
include '../includes/seller_header.php'; 

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'seller'){
    header("Location: ../login.php");
    exit;
}

// Fetch seller brand details
$seller_id = $_SESSION['user_id'];
$res = $conn->query("SELECT brand_name, brand_logo, description FROM users WHERE id='$seller_id'");
$seller = $res->fetch_assoc();

if(isset($_POST['add'])){
    $name = $_POST['name'];
    $desc = $_POST['description'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];

    $image = $_FILES['image']['name'];
    move_uploaded_file($_FILES['image']['tmp_name'], "../assets/images/$image");

    $sql = "INSERT INTO products (seller_id,name,description,price,stock,image) VALUES ('$seller_id','$name','$desc','$price','$stock','$image')";
    if($conn->query($sql)){
        $success = "Product added successfully!";
    } else {
        $error = "Error: ".$conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Add Product | ECO-SHOP</title>
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700&display=swap" rel="stylesheet">
<style>
* {margin:0; padding:0; box-sizing:border-box; font-family:'Montserrat', sans-serif;}
body {
    min-height:100vh;
    background: linear-gradient(135deg, #e0f7e9 0%, #c0edc8 100%);
    display:flex;
    flex-direction:column;
    align-items:center;
}

/* Top Header */
.header-top {
    width:100%;
    background:#2E8B57;
    color:#fff;
    padding:25px 0;
    font-size:48px;
    font-weight:800;
    text-align:center;
    text-shadow:2px 2px 10px #a4d4a5;
    letter-spacing:4px;
    box-shadow:0 5px 15px rgba(0,0,0,0.2);
    position:fixed;
    top:0;
    left:0;
    z-index:100;
}

/* Spacer */
.spacer {height:180px;}

/* Card container */
.card {
    background:#ffffffee;
    border-radius:25px;
    padding:40px 35px;
    width:500px;
    max-width:95%;
    box-shadow:0 20px 50px rgba(0,0,0,0.2);
    text-align:center;
    animation: fadeIn 1s ease forwards;
    position:relative;
}

/* Card animation */
@keyframes fadeIn {
    0% {opacity:0; transform: translateY(30px);}
    100% {opacity:1; transform: translateY(0);}
}

.card h2 {
    color:#2E8B57;
    margin-bottom:20px;
    font-weight:700;
    font-size:32px;
}

/* Brand Info */
.brand-info {
    display:flex;
    flex-direction:column;
    align-items:center;
    margin-bottom:25px;
    background: rgba(46,139,87,0.1);
    padding:15px 10px;
    border-radius:15px;
    box-shadow:0 5px 15px rgba(0,0,0,0.1);
}
.brand-info img {
    width:80px;
    height:80px;
    border-radius:50%;
    object-fit:cover;
    margin-bottom:10px;
    border:2px solid #2E8B57;
}
.brand-info h3 {
    color:#2E8B57;
    font-size:22px;
    margin-bottom:5px;
}
.brand-info p {
    color:#333;
    font-size:14px;
    text-align:center;
}

/* Inputs */
input[type="text"], input[type="number"], textarea, input[type="file"] {
    width:100%;
    padding:15px;
    margin:12px 0;
    border-radius:12px;
    border:2px solid #ccc;
    font-size:16px;
    transition:0.3s;
}
input:focus, textarea:focus {
    border-color:#3CB371;
    box-shadow:0 0 10px rgba(60,179,113,0.5);
    outline:none;
}
textarea { resize:none; height:100px; }

/* Button */
button {
    width:100%;
    padding:15px;
    margin-top:20px;
    background:#2E8B57;
    color:white;
    font-size:18px;
    font-weight:600;
    border:none;
    border-radius:12px;
    cursor:pointer;
    transition:0.4s;
}
button:hover { background:#3CB371; transform: scale(1.05); }

/* Alerts */
.alert { padding:12px; margin-bottom:15px; border-radius:8px; font-size:14px; }
.error {background:#F8D7DA; color:#721C24;}
.success {background:#D4EDDA; color:#155724;}
</style>
</head>
<body>

<div class="header-top">ECO-SHOP</div>
<div class="spacer"></div>

<div class="card">
    <h2>Add Product</h2>

    <!-- Brand Info -->
    <div class="brand-info">
        <?php if($seller['brand_logo']) echo "<img src='../assets/images/".$seller['brand_logo']."' alt='Brand Logo'>"; ?>
        <h3><?php echo htmlspecialchars($seller['brand_name']); ?></h3>
        <p><?php echo htmlspecialchars($seller['description']); ?></p>
    </div>

    <?php if(isset($error)) echo "<div class='alert error'>$error</div>"; ?>
    <?php if(isset($success)) echo "<div class='alert success'>$success</div>"; ?>

    <form method="POST" enctype="multipart/form-data">
        <input type="text" name="name" placeholder="Product Name" required>
        <textarea name="description" placeholder="Product Description" required></textarea>
        <input type="number" step="0.01" name="price" placeholder="Price" required>
        <input type="number" name="stock" placeholder="Stock" required>
        <input type="file" name="image" required>
        <button type="submit" name="add">Add Product</button>
    </form>
</div>

</body>
</html>
