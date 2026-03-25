# Book Store Management System (PHP + MySQL)

## Setup (as per guideline)
1. Install and open XAMPP.
2. Start Apache and MySQL.
3. Copy this folder to `C:\xampp\htdocs\BookStoreManagement`.
4. Open phpMyAdmin and run SQL from `schema.sql`.
5. Visit: `http://localhost/BookStoreManagement/setup_admin.php` to create first admin.
6. Login at: `http://localhost/BookStoreManagement/index.php`.

## Main Features
- Admin login
- Dashboard with counts and revenue
- Books CRUD
- Customers CRUD
- Orders creation with stock deduction

## Local run without XAMPP
If PHP is installed locally, run:
`php -S localhost:8000 -t C:\Users\bhara`
Then open:
`http://localhost:8000/BookStoreManagement/index.php`
