# E-Commerce PHP Project

## Overview
This project is a simple e-commerce website built using PHP and MySQL. It allows users to register, log in, browse products, make purchases, and receive payment receipts for cash on delivery (COD) transactions.

## Features
- User authentication (login and logout)
- Product listing
- Purchase items
- Generate payment receipts for COD transactions

## Project Structure
```
ecommerce-php
├── src
│   ├── config
│   │   └── database.php
│   ├── controllers
│   │   ├── AuthController.php
│   │   ├── ProductController.php
│   │   ├── OrderController.php
│   │   └── ReceiptController.php
│   ├── models
│   │   ├── User.php
│   │   ├── Product.php
│   │   ├── Order.php
│   │   └── Receipt.php
│   ├── views
│   │   ├── auth
│   │   │   ├── login.php
│   │   │   └── logout.php
│   │   ├── products
│   │   │   └── list.php
│   │   ├── orders
│   │   │   ├── purchase.php
│   │   │   └── receipt.php
│   │   └── layout.php
│   ├── public
│   │   ├── index.php
│   │   ├── login.php
│   │   ├── logout.php
│   │   ├── products.php
│   │   ├── purchase.php
│   │   └── receipt.php
│   └── helpers
│       └── functions.php
├── sql
│   └── schema.sql
├── .gitignore
└── README.md
```

## Setup Instructions
1. Clone the repository to your local machine.
2. Navigate to the project directory.
3. Create a MySQL database and import the `sql/schema.sql` file to set up the necessary tables.
4. Update the database connection settings in `src/config/database.php`.
5. Start a local server (e.g., XAMPP) and navigate to `src/public/index.php` to access the application.

## Technologies Used
- PHP
- MySQL
- HTML/CSS
- JavaScript (optional for future enhancements)

## Future Enhancements
- User registration functionality
- Product search and filtering
- User profile management
- Order history and tracking

## License
This project is open-source and available for modification and distribution.