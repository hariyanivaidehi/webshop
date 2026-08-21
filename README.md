# WebShop – E-Commerce Platform

WebShop is a fully functional, responsive e-commerce web application built using **HTML5, CSS3, JavaScript, and Bootstrap** for the frontend, with **PHP** and **MySQL** powering the backend database logic.

This application provides a complete shopping experience, from browsing cataloged items to user account management, custom shopping carts, and order checkout.

---

## 🚀 Key Features

* **User Authentication & Accounts:**
  * Secure user registration and login system.
  * Password update/change password functionality.
* **Product Discovery:**
  * Dynamic product catalog with item categorization.
  * Live keyword search to find specific items quickly.
* **Interactive Shopping Cart:**
  * Add products to cart dynamically.
  * View, update quantities, and remove items from the cart.
  * Automatically calculates product totals and bill amounts.
* **Wishlist Management:**
  * Add favorite items to a personalized wishlist.
  * View and remove items from the wishlist.
* **Responsive Design:**
  * Styled with Bootstrap to ensure a mobile-first, responsive experience across all screen sizes (mobile, tablet, and desktop).
* **Admin Dashboard:**
  * Dedicated administrative interface to manage product listings, inventory, and order details.

---

## 🛠️ Tech Stack

* **Frontend:** HTML5, CSS3, JavaScript (ES6+), Bootstrap
* **Backend:** PHP (Procedural scripting)
* **Database:** MySQL
* **Libraries:** Swiper Slider (carousel sliders), Chocolat.js (lightbox views), Magnific Popup

---

## 💻 Local Setup & Installation

To run this project locally, you will need a local server environment like **XAMPP** or **WAMP**.

### 1. Clone or Download the Project
Copy the project folder into your server's root directory:
* For XAMPP: `C:\xampp\htdocs\webshop`
* For WAMP: `C:\wamp\www\webshop`

### 2. Set Up the Database
1. Open your browser and go to `http://localhost/phpmyadmin/`.
2. Create a new database named **`webshop`**.
3. Select the `webshop` database, go to the **Import** tab.
4. Choose the SQL file located at: `database/webshop.sql` in your project folder.
5. Click **Import** (or Go) to run the schema and load sample data.

### 3. Database Connection Configuration
The database connection settings are located in `Connection.php`:
```php
$conn = mysqli_connect("localhost", "root", "", "webshop");
```
*Modify these parameters (Host, User, Password, Database Name) if your local MySQL settings differ.*

### 4. Run the Application
Start the **Apache** and **MySQL** modules in your XAMPP Control Panel, then open your browser and navigate to:
```
http://localhost/webshop/
```
