<?php
include '../includes/db.php';

$search = isset($_GET['query']) ? $_GET['query'] : "";

if($search != ""){
    $stmt = $conn->prepare("SELECT p.*, s.brand_name 
                            FROM products p 
                            JOIN users s ON p.seller_id = s.id 
                            WHERE p.name LIKE ? OR s.brand_name LIKE ?");
    $searchTerm = "%$search%";
    $stmt->bind_param("ss", $searchTerm, $searchTerm);
    $stmt->execute();
    $res = $stmt->get_result();
} else {
    $res = $conn->query("SELECT p.*, s.brand_name 
                         FROM products p 
                         JOIN users s ON p.seller_id = s.id");
}

if($res->num_rows > 0){
    while($row = $res->fetch_assoc()){ ?>
        <div class="product-card">
            <img src="../assets/images/<?php echo $row['image']; ?>" alt="<?php echo $row['name']; ?>">
            <div class="brand"><?php echo $row['brand_name']; ?></div>
            <h3><?php echo $row['name']; ?></h3>
            <div class="description"><?php echo $row['description']; ?></div>
            <div class="price">₹<?php echo $row['price']; ?></div>
            <?php if($row['stock']>0){ ?>
                <div class="stock in-stock"><?php echo $row['stock'];?> Available</div>
                <form method="POST" action="add_to_cart.php">
                    <input type="hidden" name="product_id" value="<?php echo $row['id']; ?>">
                    <input type="number" name="quantity" value="1" min="1" max="<?php echo $row['stock']; ?>">
                    <button type="submit">Add to Cart</button>
                </form>
            <?php } else { ?>
                <div class="stock out-stock">Out of Stock</div>
            <?php } ?>
        </div>
    <?php }
} else {
    echo "<p style='text-align:center; grid-column:1/-1;'>No products found.</p>";
}
?>
