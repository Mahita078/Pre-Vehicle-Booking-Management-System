# Pre Vehicle Booking Management System

A DBMS mini-project built with PHP, MySQL, HTML, CSS and JavaScript.

## Features
- View available vehicles
- Submit advance booking requests
- Calculate estimated booking amount by number of days
- Search bookings using registered phone number
- Admin login and booking approval/rejection/completion
- Add vehicles from admin dashboard

## Requirements
- XAMPP (Apache + MySQL)
- PHP 8.0+
- Web browser

## Setup (Windows)
1. Install and open XAMPP.
2. Start Apache and MySQL.
3. Copy the `PreVehicleBookingManagement` folder into `C:\\xampp\\htdocs\\`.
4. Open `http://localhost/phpmyadmin`.
5. Import `database.sql` from this project.
6. Open `includes/db.php` and update database username/password if needed.
7. Visit `http://localhost/PreVehicleBookingManagement/`.

## Admin demo credentials
- Username: `admin`
- Password: `admin123`

Change these demo credentials before any real deployment. This is an academic demo, not a production booking/payment platform.

## GitHub upload
Create a repository named `Pre-Vehicle-Booking-Management-System`, then upload the extracted project folder contents. Do not upload real customer data or database credentials.

## Database tables
- `vehicles`: vehicle inventory and availability
- `bookings`: customer pre-booking requests and booking status

## Suggested DBMS viva topics
Primary key, foreign key, one-to-many relationship, constraints, ENUM, normalization, SQL INSERT/SELECT/UPDATE, joins, prepared statements.
