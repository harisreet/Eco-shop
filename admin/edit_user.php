<?php
session_start();
include '../includes/db.php';


if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin'){
    header("Location: ../login.php");
    exit();
}


if(!isset($_GET['id'])){
    die("User ID not provided.");
}

$user_id = intval($_GET['id']);


if(isset($_POST['update_user'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $role = $_POST['role'];

    $stmt = $conn->prepare("UPDATE users SET name=?, email=?, role=? WHERE id=?");
    $stmt->bind_param("sssi", $name, $email, $role, $user_id);

    if($stmt->execute()){
        echo "<p style='color:green;'>User updated successfully.</p>";
    } else {
        echo "<p style='color:red;'>Error: ".$stmt->error."</p>";
    }

    $stmt->close();
}


$stmt = $conn->prepare("SELECT name, email, role FROM users WHERE id=?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$stmt->bind_result($name, $email, $role);
$stmt->fetch();
$stmt->close();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit User</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 30px; background:#f0f2f5; }
        form { max-width: 400px; margin: auto; background: #fff; padding: 20px; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); }
        h2 { text-align: center; color: #2E8B57; }
        input, select { width: 100%; padding: 10px; margin: 10px 0; border-radius: 8px; border:1px solid #ccc; }
        button { background:#2E8B57; color:white; padding:10px 15px; border:none; border-radius:8px; cursor:pointer; font-weight:600; width:100%; }
        button:hover { background:#3CB371; }
    </style>
</head>
<body>

<h2>Edit User</h2>
<form method="POST">
    <label>Name</label>
    <input type="text" name="name" value="<?php echo htmlspecialchars($name); ?>" required>

    <label>Email</label>
    <input type="email" name="email" value="<?php echo htmlspecialchars($email); ?>" required>

    <label>Role</label>
    <select name="role">
        <option value="buyer" <?php if($role=='buyer') echo 'selected'; ?>>Buyer</option>
        <option value="seller" <?php if($role=='seller') echo 'selected'; ?>>Seller</option>
        <option value="admin" <?php if($role=='admin') echo 'selected'; ?>>Admin</option>
    </select>

    <button type="submit" name="update_user">Update User</button>
</form>

</body>
</html>
