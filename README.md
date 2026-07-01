# 🌿 ECO-SHOP — Eco-Friendly Marketplace

An eco-friendly e-commerce web application built with **PHP**, **MySQL**, and **XAMPP**. ECO-SHOP connects eco-conscious buyers with sustainable-product sellers, all managed through a dedicated admin panel.

---

## 📸 Features

### 🛒 Buyer
- Register & Login
- Browse eco-friendly products
- Search products
- Add to cart & checkout
- View order history

### 🏪 Seller
- Register & Login as Seller
- Add, edit, and delete products
- Manage incoming orders
- View revenue & sales reports

### 🔧 Admin
- Manage all registered users
- Edit or delete any user account

---

## 🛠️ Tech Stack

| Layer      | Technology                     |
|------------|--------------------------------|
| Frontend   | HTML5, CSS3, JavaScript        |
| AJAX       | Fetch API (Live Search)        |
| Backend    | PHP (Procedural)               |
| Database   | MySQL                          |
| Server     | XAMPP (Apache)                 |
| Font       | Google Fonts — Montserrat      |

---

## 📁 Project Structure

```
ECO-SHOP/
├── admin/
│   ├── manage_users.php     # Admin: view all users
│   ├── edit_user.php        # Admin: edit a user
│   └── delete_user.php      # Admin: delete a user
├── buyer/
│   ├── home.php             # Product listing for buyers
│   ├── cart.php             # Shopping cart
│   ├── checkout.php         # Order placement
│   ├── orders.php           # Order history
│   ├── search_products.php  # Product search
│   ├── add_to_cart.php      # Cart logic
│   └── remove_from_cart.php # Remove from cart
├── seller/
│   ├── add_products.php     # Add new product
│   ├── manage_products.php  # View all own products
│   ├── edit_product.php     # Edit a product
│   ├── delete_product.php   # Delete a product
│   ├── seller_orders.php    # View incoming orders
│   └── revenue_orders.php   # Revenue overview
├── includes/
│   ├── db.php               # ⚠️ DB config (NOT in repo — see setup)
│   ├── header.php           # Common header
│   ├── buyer_header.php     # Buyer nav header
│   ├── seller_header.php    # Seller nav header
│   └── footer.php           # Common footer
├── assets/
│   └── images/              # Product & UI images
├── login.php                # Login page
├── register.php             # Registration page
├── logout.php               # Logout handler
├── create_admin.php         # One-time admin account creator
├── eco_marketplace.sql      # Database schema & seed data
└── .gitignore
```

---

## ⚙️ Installation & Setup

### Prerequisites
- [XAMPP](https://www.apachefriends.org/) (PHP 7.4+ & MySQL/MariaDB)
- A web browser

### Steps

1. **Clone the repository**
   ```bash
   git clone https://github.com/YOUR-USERNAME/ECO-SHOP.git
   ```
   Move (or clone directly) into your XAMPP `htdocs` folder:
   ```
   C:\xampp\htdocs\ECO-SHOP\
   ```

2. **Import the database**
   - Start XAMPP and open **phpMyAdmin** (`http://localhost/phpmyadmin`)
   - Create a new database named `eco-shop`
   - Import the file `eco_marketplace.sql` from the project root

3. **Configure database connection**
   - Create the file `includes/db.php` (this file is excluded from git for security)
   - Use the template below:

   ```php
   <?php
   $host = "localhost";
   $user = "root";        // your MySQL username
   $pass = "";            // your MySQL password
   $db   = "eco-shop";   // your database name
   $port = 3306;          // default MySQL port (XAMPP default is 3306 or 3307)

   $conn = new mysqli($host, $user, $pass, $db, $port);
   if ($conn->connect_error) {
       die("Connection failed: " . $conn->connect_error);
   }
   ?>
   ```

4. **Create the first admin account**
   - Visit `http://localhost/ECO-SHOP/create_admin.php` in your browser
   - This will generate an admin user account
   - **Delete or secure `create_admin.php` after use**

5. **Run the app**
   - Visit `http://localhost/ECO-SHOP/login.php`

---

## 🔐 Security Notes

- `includes/db.php` is **excluded from this repository** via `.gitignore` to protect credentials. Always create it locally following the template above.
- Never push real credentials to a public repository.
- The `create_admin.php` script should be deleted or restricted after initial setup.

---

## 🤝 Contributing

Pull requests are welcome! For major changes, please open an issue first to discuss what you would like to change.

---

## 📄 License

This project is open-source and available under the [MIT License](LICENSE).

---

> 🌱 *Shop sustainably. Live consciously. Choose ECO-SHOP.*
