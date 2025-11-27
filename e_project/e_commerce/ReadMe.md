<?php
/*
=============================================
 Project Name: Online Order Management System
 Author: Maaz Tariq
=============================================

📌 Description:
This is a PHP & MySQL-based e-commerce order management system.
Users can browse products, place orders, and view their order status.
Admins can view all orders, see customer details, and update statuses.

⚠️ Note:
This project is NOT fully completed.  
It has been created with very simple and easy-to-follow steps  
without over-complicating the logic, so developers who are new to PHP  
can easily understand the flow and learn how PHP works with MySQL.

📌 Setup Instructions:
1. Install XAMPP (or any local PHP server).
2. Place the project folder inside the `htdocs` directory of XAMPP.
3. Open `phpMyAdmin` from your XAMPP control panel.
4. Create a new database named: `e_commerce`.
5. Import the provided SQL file:
     - Go to the folder `database/`
     - Open `phpMyAdmin` → Select `e_commerce` → Import → Choose `e_commerce.sql`
6. You can also check the `tables_structure.txt` file inside the same folder 
   to see the structure of each table.
7. Start Apache and MySQL from the XAMPP control panel.
8. Access the project in your browser:
     http://localhost/your_project_folder/

📌 Project Flow:
- Users:
   1. Register/Login
   2. Browse products
   3. Add items to cart
   4. Checkout → Order is stored in `orders` and `order_items`
   5. View pending/shipped/delivered status on the "My Orders" page

- Admin:
   1. Login to admin panel
   2. View all orders with customer details
   3. Update order status from Pending → Shipped → Delivered

📌 Technologies Used:
- PHP (Backend)
- MySQL (Database)
- Tailwind CSS (Frontend Styling)
- HTML / JavaScript

=============================================
*/
?>
