<?php
include 'includes/db.php';

if(isset($_POST['register'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);
    $role = $_POST['role'];

    $brand_name = ($role=='seller') ? $_POST['brand_name'] : NULL;
    $description = ($role=='seller') ? $_POST['description'] : NULL;

    // Handle brand logo
    $brand_logo = NULL;
    if($role=='seller' && isset($_FILES['brand_logo']) && $_FILES['brand_logo']['name'] != ""){
        $brand_logo = $_FILES['brand_logo']['name'];
        move_uploaded_file($_FILES['brand_logo']['tmp_name'], "assets/images/$brand_logo");
    }

    $sql = "INSERT INTO users (name,email,password,role,brand_name,brand_logo,description)
            VALUES ('$name','$email','$password','$role','$brand_name','$brand_logo','$description')";
    
    if($conn->query($sql)){
        $success = "Registration successful! <a href='login.php'>Login here</a>";
    } else {
        $error = "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>ECO-SHOP | Register</title>
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700&display=swap" rel="stylesheet">
<style>
* {margin:0; padding:0; box-sizing:border-box; font-family:'Montserrat', sans-serif;}
body {
    min-height:100vh;
    display:flex;
    flex-direction:column;
    justify-content:flex-start;
    align-items:center;
    background: linear-gradient(135deg, #d4edda 0%, #a8e6a3 100%);
}

/* Full-width Header */
.header-top {
    width:100%;
    background:#2E8B57;
    color:#fff;
    padding:30px 0;
    font-size:56px;
    font-weight:800;
    text-align:center;
    text-shadow:2px 2px 12px #a4d4a5;
    letter-spacing:5px;
    box-shadow:0 5px 15px rgba(0,0,0,0.2);
    position:fixed;
    top:0;
    left:0;
    z-index:100;
}

/* Spacer to push content below header */
.spacer {height:180px;}

/* Card Styling */
.card {
    background:#ffffffee;
    border-radius:20px;
    box-shadow:0 15px 40px rgba(0,0,0,0.2);
    width:450px;
    max-width:90%;
    padding:50px 30px;
    text-align:center;
    animation: slideUp 1s ease-out;
}

@keyframes slideUp {
    0% {opacity:0; transform: translateY(50px);}
    100% {opacity:1; transform: translateY(0);}
}

.card h2 {
    color:#2E8B57;
    margin-bottom:30px;
    font-weight:600;
}

input[type="text"], input[type="email"], input[type="password"], textarea, select {
    width:100%;
    padding:14px;
    margin:10px 0;
    border-radius:10px;
    border:1px solid #ccc;
    font-size:15px;
    transition:0.3s;
}
input:focus, textarea:focus, select:focus {
    border-color:#3CB371;
    box-shadow:0 0 8px rgba(60,179,113,0.5);
    outline:none;
}

button {
    width:100%;
    padding:14px;
    margin-top:20px;
    background:#2E8B57;
    color:white;
    font-size:17px;
    font-weight:600;
    border:none;
    border-radius:10px;
    cursor:pointer;
    transition:0.4s;
}
button:hover {
    background:#3CB371;
    transform: scale(1.05);
}

.alert {
    padding:12px;
    margin-bottom:15px;
    border-radius:6px;
    font-size:14px;
    text-align:center;
}
.error {background:#F8D7DA; color:#721C24;}
.success {background:#D4EDDA; color:#155724;}

p.login-link {
    margin-top:20px;
    font-size:14px;
    color:#2E8B57;
}
p.login-link a {
    color:#2E8B57;
    font-weight:bold;
    text-decoration:none;
    transition:0.3s;
}
p.login-link a:hover {
    color:#3CB371;
    text-decoration:underline;
}

/* Responsive */
@media (max-width:500px){
    .card {padding:40px 20px;}
    .header-top {font-size:42px; padding:25px 0;}
}
</style>
</head>
<body>

<div class="header-top">ECO-SHOP</div>
<div class="spacer"></div>

<div class="card">
    <h2>Register</h2>

    <?php if(isset($error)) echo "<div class='alert error'>$error</div>"; ?>
    <?php if(isset($success)) echo "<div class='alert success'>$success</div>"; ?>

    <form method="POST" enctype="multipart/form-data">
        <input type="text" name="name" placeholder="Name" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>

        <select name="role" id="role" onchange="toggleSellerFields()" required>
            <option value="buyer">Buyer</option>
            <option value="seller">Seller</option>
        </select>

        <div id="seller_fields" style="display:none;">
            <input type="text" name="brand_name" placeholder="Brand Name">
            <input type="file" name="brand_logo">
            <textarea name="description" placeholder="Brand Description"></textarea>
        </div>

        <button type="submit" name="register">Register</button>
    </form>

    <p class="login-link">Already have an account? <a href="login.php">Login here</a></p>
</div>

<script>
function toggleSellerFields(){
    var role = document.getElementById('role').value;
    document.getElementById('seller_fields').style.display = (role=='seller') ? 'block' : 'none';
}
</script>

</body>
</html>
