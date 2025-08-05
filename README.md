# CyberOlympus Laravel Interview Test Project

This project is a solution to an interview test, demonstrating CRUD operations with AJAX, data reporting, and basic user authentication in a Laravel application.

## Table of Contents

1.  [Features](#features)
2.  [Technologies Used](#technologies-used)
3.  [Prerequisites](#prerequisites)
4.  [Installation Guide](#installation-guide)
5.  [Usage](#usage)
6.  [Database Schema (Implied from ERD)](#database-schema-implied-from-erd)
7.  [Project Structure Overview](#project-structure-overview)
8.  [Future Improvements](#future-improvements)

## Features

This application implements the following functionalities as per the test requirements:

### CRUD Operations
*   **Administrator Authentication:** A dedicated login page utilizing Laravel's built-in authentication for administrators.
*   **Admin User Seeding:** An admin user (`admin@cyberolympus.com` with password `cyberadmin`) is created via a database seeder for initial setup.
*   **Customer Management (CRUD):**
    *   **Display Customer Data:** Lists customer information (name, address, phone, registration date).
    *   **jQuery & AJAX:** All customer data display, insertion, and updates are handled asynchronously without full page reloads.
    *   **Accordion UI:** Create, Edit, and Detail forms/views are presented in an accordion-style UI, allowing seamless switching between operations.
    *   **Pagination:** Displays customer data with 10 rows per page.
    *   **Sorting:** Customer data is sorted alphabetically (A-Z) by name.
    *   **Search & Date Range Filter:** Functionality to search customers by name, address, or phone, and filter by registration date range.
    *   **Customer Detail Page:** Shows comprehensive details of a selected customer within the accordion UI.
*   **Data Backup:** The admin user is seeded, fulfilling the "backup all test data in database seeds" requirement for the admin user. For other data (customers, products, orders), you would typically create additional seeders if dummy data is required for testing.

### Data Processing & Reports (No Authentication Required)
*   **Top 10 Products Sold:** Lists the top 10 products based on total quantity sold.
*   **Top 10 Customers by Purchase:** Lists the top 10 customers based on their total purchase amount.
*   **Top 10 Agents by Customer Acquisition:** Lists the top 10 agents based on the number of customers they have acquired (via `referral_id`).
*   **Order List and Detail:**
    *   Displays a list of all orders with pagination.
    *   Includes filters for searching by Invoice ID and customer name, and by delivery date range.
    *   Provides a detail view for individual orders, showing associated products and other information.

## Technologies Used

*   **Laravel Framework Version 12:** (PHP) - Backend API and MVC structure.
*   **PHP Version 8.2:** Programming language.
*   **MySQL:** Database system.
*   **jQuery:** JavaScript library for DOM manipulation and AJAX calls in the frontend.
*   **HTML5/CSS3:** For structuring and styling the web pages.

## Prerequisites

Before you begin, ensure you have the following installed on your system:

*   **PHP (>= 8.2):** [Download PHP](https://www.php.net/downloads.php)
*   **Composer:** [Download Composer](https://getcomposer.org/download/)
*   **Node.js & npm (or Yarn):** [Download Node.js](https://nodejs.org/en/download/)
*   **MySQL Server:** [Download MySQL](https://dev.mysql.com/downloads/mysql/) (or any compatible database system like MariaDB)

## Installation Guide

Follow these steps to get the project up and running on your local machine:

1.  **Clone the Repository:**
    ```bash
    git clone <repository_url> cyberolympus-test-laravel
    cd cyberolympus-test-laravel
    ```
    (Replace `<repository_url>` with the actual URL of your Git repository)

2.  **Install PHP Dependencies:**
    ```bash
    composer install
    ```

3.  **Install Node.js Dependencies:**
    ```bash
    npm install
    # OR if you prefer yarn:
    # yarn install
    ```

4.  **Configure Environment Variables:**
    Copy the example environment file and generate an application key:
    ```bash
    cp .env.example .env
    php artisan key:generate
    ```

5.  **Database Configuration:**
    Open the `.env` file and configure your database connection settings:
    ```dotenv
    DB_CONNECTION=mysql
    DB_HOST=127.0.0.1
    DB_PORT=3306
    DB_DATABASE=your_database_name # Replace with your database name
    DB_USERNAME=your_db_username   # Replace with your database username
    DB_PASSWORD=your_db_password   # Replace with your database password
    ```
    **Important Note:** As per the instructions, you **should not** run migrations as the database schema is assumed to be pre-existing.

6.  **Seed the Database (Admin User):**
    Run the seeder to create the administrator user:
    ```bash
    php artisan db:seed --class=AdminUserSeeder
    ```
    This will create an admin user with the following credentials:
    *   **Email:** `admin@cyberolympus.com`
    *   **Password:** `cyberadmin`

7.  **Compile Frontend Assets:**
    ```bash
    npm run dev
    # OR for production build:
    # npm run build
    ```

8.  **Start the Development Server:**
    ```bash
    php artisan serve
    ```
    This will typically start the server at `http://127.0.0.1:8000`.

## Usage

1.  **Access the Application:**
    Open your web browser and navigate to `http://127.0.0.1:8000/login`.

2.  **Login:**
    Use the admin credentials to log in:
    *   **Email:** `admin@cyberolympus.com`
    *   **Password:** `cyberadmin`
    Upon successful login, you will be redirected to the Reports page.

3.  **Navigation:**
    *   Use the sidebar on the left to navigate between **Customers** and **Reports** sections.
    *   In the **Customers** section, you can add, edit, view details, search, filter, and paginate customer records using the AJAX-powered accordion UI.
    *   In the **Reports** section, you can view various business reports and manage the Order List with its own search, filter, and detail view.

## Database Schema (Implied from ERD)

This project assumes the following database tables (among others that Laravel might create by default for sessions/cache):

*   `myr_users`: Stores user information, including administrators and customer user data.
    *   `id`, `first_name`, `last_name`, `email`, `email_verified_at`, `password`, `pin`, `phone`, `phone_verified_at`, `account_type`, `account_role`, `photo`, `last_login`, `device_token`, `account_status`, `password_reset_code`, `remember_token`, `created_at`, `updated_at`.
*   `myr_customer`: Stores customer-specific details, linked to `myr_users` via `id`.
    *   `id` (FK to `myr_users.id`), `referral_id` (FK to `myr_agent.id`), `address`, `kelurahan`, `kecamatan`, `kota`, `provinsi`, `kode_pos`, `latitude`, `longitude`, `no_rekening`, `buku_rekening`, `point`, `default_address`, `created_at`, `updated_at`.
*   `myr_orders`: Stores main order information.
    *   `id`, `invoice_id`, `customer_id` (FK to `myr_customer.id`), `name`, `phone`, `address`, `kelurahan`, `kecamatan`, `kota`, `provinsi`, `kode_pos`, `agent_id` (FK to `myr_agent.id`), `agent_name`, `payment_method`, `payment_link`, `payment_date`, `buy_by`, `payment_total`, `coupon_id`, `payment_discount_code`, `payment_discount`, `payment_final`, `order_weight`, `order_distance`, `delivery_status`, `delivery_fee`, `delivery_track`, `delivery_time`, `delivery_date`, `order_time`, `status`, `created_at`, `updated_at`.
*   `myr_order_detail`: Stores details of products within an order.
    *   `id`, `product_id` (FK to `myr_product.id`), `order_id` (FK to `myr_orders.id`), `price`, `price_agent`, `qty`, `total_price`, `created_at`, `updated_at`.
*   `myr_product`: Stores product information.
    *   `id`, `product_name`, `category` (FK to `myr_product_category.id`), `type`, `item`, `weight`, `sku`, `price_sell`, `price_promo`, `price_agent`, `photo`, `recommendation`, `description`, `status`, `ordering`, `created_at`, `updated_at`.
*   `myr_product_category`: Stores product category information.
    *   `id`, `name`, `parent_id`, `icon`, `icon_web`, `status`, `ordering`, `created_at`, `updated_at`.
*   `myr_agent`: Stores agent information.
    *   `id`, `store_name`, `partner_id`, `pin_lock`, `store_open`, `store_close`, `address`, `kelurahan`, `kecamatan`, `kota`, `provinsi`, `kode_pos`, `latitude`, `longitude`, `ktp`, `kk`, `npwp`, `no_rekening`, `buku_rekening`, `point`, `credit_limit`, `subscription`, `max_load`, `default_agent`, `created_at`, `updated_at`.
