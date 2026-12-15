# LibroCart

**A lightweight online bookstore prototype**

LibroCart is an independently developed coursework project exploring the fundamentals of full-stack web development through a book catalog and shopping cart.

## Features
- Book browsing and catalog presentation.
- Saved books / shopping cart interface.
- Book creation, update and management.
- Sign-in, profile and settings interfaces.

## Stack
Vanilla HTML, CSS and JavaScript, PHP JSON endpoints and MySQL.

## Structure
HTML pages form the interface; `funcs/` contains supporting application logic, and `img/` contains image assets.

## Local setup
Serve the project using a PHP-capable local server such as XAMPP, configure the database connection and create the schema expected by the PHP handlers. Open `SignIn.html` or `Homepage.html`. The repository does not currently provide a verified one-command database setup.

## Status
Educational prototype; a shopping cart is not a production payment or fulfillment service.

## Database and configuration
Copy `.env.example` to `.env` in the repository root. Set the database credentials and import a schema-only copy of the supplied elibrary SQL export into a fresh database. The schema covers books, categories, users, saved books, shop profiles and feedback. Do not use the original data-bearing export in a public repository.
