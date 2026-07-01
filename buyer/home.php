<?php
session_start();
include '../includes/db.php';
include '../includes/buyer_header.php';
?>

<!DOCTYPE html>
<html>
<head>
    <title>ECO-SHOP - Buyer</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@500;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Montserrat', sans-serif; margin:0; padding:0; background:#f0f2f5; }
        .container { max-width:1200px; margin:30px auto; padding:0 20px; }

        
        .search-bar { display:flex; justify-content:center; margin-bottom:30px; }
        .search-bar input[type="text"] {
            width:60%; padding:12px 20px; border-radius:25px 0 0 25px; border:2px solid #2E8B57;
            outline:none; font-size:16px; transition: all 0.3s ease;
        }
        .search-bar input[type="text"]:focus { box-shadow:0 0 12px rgba(46,139,87,0.5); }
        .search-bar input[type="submit"] {
            padding:12px 25px; border:none; border-radius:0 25px 25px 0;
            background: linear-gradient(45deg,#FFB347,#FFCC33); color:white; font-weight:600;
            cursor:pointer; transition:0.3s;
        }
        .search-bar input[type="submit"]:hover { background: linear-gradient(45deg,#FFCC33,#FFB347); }

       
        .products-grid { display:grid; grid-template-columns:repeat(auto-fit,minmax(250px,1fr)); gap:25px; }

        
        .product-card {
            background: #ffffff;
            border-radius: 20px;
            padding: 20px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
            transition: transform 0.3s, box-shadow 0.3s;
            display: flex;
            flex-direction: column;
            align-items: center;
            position: relative;
        }
        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 35px rgba(0,0,0,0.25);
        }
        .product-card img { width:150px; height:150px; object-fit:cover; border-radius:15px; margin-bottom:10px; }
        .brand {
            background: #2E8B57;
            color: #fff;
            font-size: 12px;
            padding: 4px 10px;
            border-radius: 12px;
            margin-bottom: 10px;
        }

        
        .description {
            font-size:14px;
            color:#555;
            text-align:center;
            margin-bottom:10px;
            max-height:60px;
            overflow:hidden;
            position:relative;
        }
        .description::after {
            content:''; position:absolute; bottom:0; left:0; width:100%; height:15px;
            background: linear-gradient(to top,#fff,transparent);
        }

       
        .price {
            font-size:20px;
            font-weight:700;
            background: linear-gradient(90deg,#FFB347,#FFCC33);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom:10px;
        }

        
        .stock {
            font-size:14px;
            font-weight:600;
            padding:5px 10px;
            border-radius:12px;
            color:#fff;
            margin-bottom:15px;
        }
        .in-stock { background: #2E8B57; }
        .out-stock { background: #E74C3C; }

        
        .product-card form { display:flex; align-items:center; gap:10px; }
        .product-card input[type="number"] {
            width:60px; padding:5px; border-radius:8px; border:1px solid #ccc; text-align:center;
        }
        .product-card button {
            padding:8px 15px;
            background: linear-gradient(45deg,#FFB347,#FFCC33);
            border:none;
            border-radius:10px;
            color:#fff;
            font-weight:600;
            cursor:pointer;
            transition:0.3s;
        }
        .product-card button:hover { background: linear-gradient(45deg,#FFCC33,#FFB347); }

        @media(max-width:768px){ .search-bar input[type="text"]{ width:70%; } }
    </style>
</head>
<body>

<div class="container">
    
    <form class="search-bar" id="searchForm">
        <input type="text" id="searchInput" name="query" placeholder="Search by product or brand...">
        <input type="submit" value="Search">
    </form>

    <div class="products-grid" id="productsContainer">
    
    </div>
</div>

<script>
const searchForm = document.getElementById('searchForm');
const searchInput = document.getElementById('searchInput');
const productsContainer = document.getElementById('productsContainer');


function loadProducts(query=""){
    fetch('search_products.php?query=' + encodeURIComponent(query))
    .then(response => response.text())
    .then(data => {
        productsContainer.innerHTML = data;
    });
}


loadProducts();


let typingTimer;
searchInput.addEventListener('keyup', () => {
    clearTimeout(typingTimer);
    typingTimer = setTimeout(() => {
        loadProducts(searchInput.value);
    }, 300);
});


searchForm.addEventListener('submit', function(e){
    e.preventDefault();
    loadProducts(searchInput.value);
});
</script>

<?php include '../includes/footer.php'; ?>
</body>
</html>
