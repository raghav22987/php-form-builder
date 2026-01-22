# PHP Form Builder

This project is a simple **PHP Form Builder** created as part of an assignment during training. The main goal of this project is to understand how dynamic forms work using core PHP and MySQL.

## Project Overview

The application allows an admin to create forms, add different types of fields, and collect user submissions. Submitted data can be viewed later from the admin panel.

## Features

* Create new forms with name and description
* Add, edit, and delete form fields
* Supported field types:

  * Text
  * Email
  * Number
  * Textarea
  * Dropdown
  * Radio
  * Checkbox
* Submit forms and store data in database
* View all submissions for a selected form
* Export submissions to CSV file
* Basic responsive UI using CSS

## Technologies Used

* PHP (Core PHP)
* MySQL
* HTML, CSS
* JavaScript (basic)
* XAMPP (Apache & MySQL)

## Project Structure

```
PHP-Form-Builder/
├── admin/
│   ├── create_form.php
│   ├── add_field.php
│   ├── view_submissions.php
│   └── export_csv.php
├── public/
│   ├── form.php
│   └── submit.php
├── includes/
│   └── db.php
├── css/
│   └── style.css
├── database.sql
└── README.md
```

## How to Setup

### 1. Requirements

* XAMPP installed
* Apache and MySQL services running

### 2. Database Setup

1. Open phpMyAdmin
2. Create a database named:

   ```
   form_builder
   ```
3. Import the `database.sql` file into the database

### 3. Database Configuration

Check `includes/db.php` file:

```php
$host = "localhost";
$user = "root";
$pass = "";
$db = "form_builder";
```

Update credentials if required.

### 4. Run the Application

* Create Form:

  ```
  http://localhost/PHP-Form-Builder/admin/create_form.php
  ```

* Add Fields:

  ```
  http://localhost/PHP-Form-Builder/admin/add_field.php?form_id=1
  ```

* View Submissions:

  ```
  http://localhost/PHP-Form-Builder/admin/view_submissions.php
  ```

* Public Form:

  ```
  http://localhost/PHP-Form-Builder/public/form.php?form_id=1
  ```

## Database Tables

* **forms** – stores form details
* **fields** – stores fields related to a form
* **submissions** – stores each form submission
* **submission_values** – stores values of each field

## Notes

* This project is for learning and assignment purpose
* No authentication system is implemented
* Code is written in core PHP to understand basics clearly

## Author

PHP Form Builder Assignment (6-Month PHP Trainee)
