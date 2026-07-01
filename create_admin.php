<?php
include 'includes/db.php';

$name = 'Admin User';
$email = 'admin@example.com';
$password_plain = 'AdminPass123';
$role = 'admin';

$hash = password_hash($password_plain, PASSWORD_BCRYPT);

// Remove created_at since column does not exist
$stmt = $conn->prepare("INSERT INTO users (name, email, password, role) VALUES (?,?,?,?)");
$stmt->bind_param("ssss", $name, $email, $hash, $role);

if($stmt->execute()){
    echo "Admin created. Email: $email, Password: $password_plain\n";
} else {
    echo "Error: " . $stmt->error;
}

$stmt->close();
?>
