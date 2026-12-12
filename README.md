Employee Management System

A web-based Employee Management System developed as an academic programming project. The system provides basic employee record management through a PHP web application connected to a MySQL database.

Features

- User login and logout.
- Add new employee records.
- View employee records.
- Edit existing employee information.
- Delete employee records.
- Change account password.
- MySQL database integration.

Technologies Used

- PHP
- MySQL
- HTML5
- JavaScript
- Laragon
- Visual Studio Code
  

 Project Structure
 

| File | Purpose |
|---|---|
| `index.php` | Main application page |
| `login.php` | User login |
| `add_employee.php` | Add employee records |
| `view_employees.php` | Display employee records |
| `edit_employee.php` | Edit employee records |
| `delete_employee.php` | Delete employee records |
| `change_password.php` | Change account password |
| `logout.php` | User logout |
| `navbar.php` | Navigation component |
| `db.php` | Database connection |
| `script.js` | JavaScript functionality |
| `style.css` | Application styling |
| `ems_db.sql` | Database file |

Installation and Setup

1. Install and open Laragon.

2. Start Apache and MySQL.

3. Place the project folder inside Laragon's "www" directory.

4. Open phpMyAdmin or another MySQL management tool.

5. Import the "ems_db.sql" database file.

6. Check "db.php" and ensure the database connection settings match your local MySQL configuration.

7. Open the project in your browser using:
   
   "http://localhost/Employee-Management-System/"


   Default Login Credentials


Use the following credentials to access the application during local testing:

- Username: "admin"
- Password: "admin123"

Note: These are default demonstration credentials intended for local testing with Laragon. Change the password before deploying the application or using real employee data.

Purpose

This project was developed to practise web development, PHP programming, database connectivity and CRUD operations (Create, Read, Update and Delete).

Author

Patric Masuku

Computer Science Student
Eswatini Medical Christian University (EMCU)
