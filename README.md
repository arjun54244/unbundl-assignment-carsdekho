# CarsDekho Website

A complete car dealership website with admin panel functionality.

## Features

### Task 1: Car Selection Form
- Customer form with fields: Name, Phone Number, Email Id, Address
- Multiple car type selection (Hatchback, Sedan, SUV) using checkboxes
- Form validation and database storage
- Modern, responsive design

### Task 2: Homepage
- Header with logo and navigation menu
- Banner section
- Most searched cars section
- Latest cars section
- Footer
- Fully responsive design

### Admin Panel
- Manage header content (logo, menu items)
- Add/Delete banners
- Add/Delete cars
- View form submissions
- Update car images and details

## Installation

1. **Database Setup**
   - Open phpMyAdmin (http://localhost/phpmyadmin)
   - Import the `database.sql` file to create the database and tables
   - Or run the SQL commands manually

2. **Configuration**
   - The database configuration is in `config.php`
   - Default settings:
     - Host: localhost
     - User: root
     - Password: (empty)
     - Database: carsdekho_db

3. **File Structure**
   ```
   assisment/
   ├── index.php          # Homepage
   ├── form.php           # Car selection form
   ├── admin.php          # Admin panel
   ├── config.php         # Database configuration
   ├── database.sql       # Database schema
   ├── assets/
   │   ├── css/
   │   │   └── style.css  # Main stylesheet
   │   └── js/
   │       ├── main.js    # Main JavaScript
   │       └── admin.js   # Admin panel JavaScript
   └── api/
       ├── update_header.php
       ├── add_banner.php
       ├── delete_banner.php
       ├── add_car.php
       └── delete_car.php
   ```

## Usage

1. **Access Homepage**
   - Open: http://localhost/assisment/index.php

2. **Access Form**
   - Open: http://localhost/assisment/form.php
   - Fill in the form and select car types
   - Submit to save to database

3. **Access Admin Panel**
   - Open: http://localhost/assisment/admin.php
   - Manage header, banners, and cars
   - View form submissions

## Database Tables

- `form_submissions` - Stores customer form data
- `header_content` - Stores header logo and menu items
- `banners` - Stores banner images and content
- `cars` - Stores car information

## Technologies Used

- PHP
- MySQL
- HTML5
- CSS3
- JavaScript

## Responsive Design

The website is fully responsive and works on:
- Desktop computers
- Tablets
- Mobile phones

## Notes

- Make sure XAMPP Apache and MySQL services are running
- Image URLs can be local paths or external URLs
- The admin panel allows adding content dynamically
- All form submissions are stored in the database

