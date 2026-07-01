<?php
session_start();
include '../includes/db.php'; // make sure path is correct

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin'){
    header("Location: ../login.php");
    exit();
}

// Fetch all users
$res = $conn->query("SELECT * FROM users ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin - Manage Users</title>
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@500;700&display=swap" rel="stylesheet">
<style>
body { font-family:'Montserrat',sans-serif; background:#f0f2f5; margin:0; padding:40px; }
h1 { text-align:center; color:#2E8B57; margin-bottom:40px; }

/* Table Styles */
table {
    width:100%;
    border-collapse:collapse;
    background:#fff;
    border-radius:12px;
    overflow:hidden;
    box-shadow:0 10px 25px rgba(0,0,0,0.1);
}
th, td {
    padding:12px 15px;
    text-align:left;
}
th {
    background:#2E8B57;
    color:#fff;
    font-weight:700;
}
tr:nth-child(even) { background:#f9f9f9; }
tr:hover { background:#e6f7e6; transition:0.3s; }


.action-btn {
    padding:6px 12px;
    border:none;
    border-radius:8px;
    color:#fff;
    font-weight:600;
    cursor:pointer;
    text-decoration:none;
    transition:0.3s;
}
.edit-btn { background:#3498db; }
.edit-btn:hover { background:#217dbb; }
.delete-btn { background:#e74c3c; }
.delete-btn:hover { background:#c0392b; }
</style>
</head>
<body>

<h1>Manage Users</h1>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Role</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php if($res->num_rows > 0): ?>
            <?php while($user = $res->fetch_assoc()): ?>
            <tr>
                <td><?php echo htmlspecialchars($user['id']); ?></td>
                <td><?php echo htmlspecialchars($user['name']); ?></td>
                <td><?php echo htmlspecialchars($user['email']); ?></td>
                <td><?php echo htmlspecialchars($user['role']); ?></td>
                <td>
                    <a href="edit_user.php?id=<?php echo $user['id']; ?>" class="action-btn edit-btn">Edit</a>
                    <a href="delete_user.php?id=<?php echo $user['id']; ?>" class="action-btn delete-btn" onclick="return confirm('Are you sure you want to delete this user?')">Delete</a>
                </td>
            </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr>
                <td colspan="5" style="text-align:center; padding:20px; color:#777;">No users found.</td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>

</body>
</html>
