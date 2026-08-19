# MovieHub Pro

MovieHub Pro is a PHP and MySQL based online movie ticket booking system.

## Technologies Used

- PHP
- MySQL
- HTML
- CSS
- JavaScript
- XAMPP
- Razorpay Payment Gateway

## Requirements

Before running the project, install:

- XAMPP
- Composer
- PHP
- MySQL

## Installation

### 1. Clone or Download

Download the MovieHub Pro project from GitHub and place it inside:

C:\xampp\htdocs\MovieHub Pro

### 2. Database Setup

1. Open phpMyAdmin.
2. Create a database named `moviehub`.
3. Import the `moviehub.sql` file into the `moviehub` database.

### 3. Composer

Open Command Prompt inside the project folder and run:

composer install

### 4. Environment Configuration

Create a `.env` file in the project root.

Copy the structure from `.env.example` and add your Razorpay credentials:

RAZORPAY_KEY_ID=your_key_id
RAZORPAY_KEY_SECRET=your_secret_key

Do not share or upload the `.env` file publicly.

### 5. Start XAMPP

Start:

- Apache
- MySQL

### 6. Run the Project

Open the browser and visit:

http://localhost/MovieHub%20Pro/

## Razorpay

The project uses Razorpay for online payments.

For testing, use Razorpay Test Mode credentials.

Never expose the Razorpay Secret Key in a public GitHub repository.

## Database

The project includes `moviehub.sql` for database setup.

## Important

Do not upload:

- `.env`
- `vendor/`

The `.env.example` file is provided as a template for environment variables.
