# ShopSphere – Full-Stack E-Commerce Web Application

ShopSphere is a dynamic full-stack e-commerce web application built using **PHP, MySQL, HTML, CSS, and JavaScript**. The platform allows users to browse products, manage accounts, add items to a shopping cart, and place orders, while administrators manage products and users through a dedicated admin dashboard.

## 🚀 Features

- User authentication (registration & login)
- Product browsing with detailed product pages
- Shopping cart and order confirmation system
- Admin dashboard for product and user management
- User account management
- Contact and About pages
- Secure session handling
- Responsive user interface

## 🛠️ Technologies Used

- **Frontend:** HTML, CSS, JavaScript  
- **Backend:** PHP  
- **Database:** MySQL  
- **Server:** Apache (XAMPP / WAMP)

## 📂 Project Structure

```
web/
│── admin/               # Admin dashboard files
│── css/                 # Stylesheets
│── js/                  # JavaScript files
│── images/              # Website assets
│── includes/            # Shared PHP components
│── index.php            # Home page
│── products.php         # Product listing
│── product_details.php  # Product details
│── cart.php             # Shopping cart
│── login.php            # Authentication
│── register.php         # User registration
│── logout.php           # Logout handler
│── account.php          # User profile
│── order_confirmation.php
│── contact.php
│── about.php
│── database_schema.sql  # Database schema
```

## 🧩 Database Setup

1. Create a MySQL database.
2. Import `database_schema.sql`.
3. Update database credentials in the configuration file inside the `includes/` folder.

## ▶️ Running the Project Locally

1. Install **XAMPP** or **WAMP**
2. Move the project folder into:
   ```
   htdocs/
   ```
3. Start **Apache** and **MySQL**
4. Open your browser and navigate to:
   ```
   http://localhost/web/
   ```

## 👤 Admin Access

- Admin functionality is available in the `admin/` directory.
- Admin credentials must be created in the database.

## 📌 Notes

- Built for portfolio and learning purposes.
- Additional security and validation would be required for production deployment.

## 📜 License

This project is open-source and available for educational and personal use.