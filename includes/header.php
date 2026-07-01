<?php
session_start();
?>
<header style="background:#2ecc71; padding:10px;">
    <h1>Eco Artisan Marketplace</h1>
    <nav>
        <a href="../index.php">Home</a> |
        <?php if(isset($_SESSION['user_id'])): ?>
            <span>Welcome, <?php echo $_SESSION['name']; ?></span>
            <a href="../logout.php">Logout</a>
        <?php else: ?>
            <a href="../login.php">Login</a> |
            <a href="../register.php">Register</a>
        <?php endif; ?>
    </nav>
</header>
