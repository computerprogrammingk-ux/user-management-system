# User Management System

This is a simple web application for managing users, built with HTML, CSS, JavaScript, PHP, and MySQL. It allows users to add new entries with a name and age, view all existing entries in a table, and toggle the status of each entry dynamically without page refresh using AJAX.

## Features

-   **Add Users**: A form to input user name and age.
-   **View Users**: A table displaying all users with their ID, Name, Age, Status, and an Action button.
-   **Toggle Status**: A button for each user to switch their status between 'Active' (1) and 'Inactive' (0) instantly.
-   **Dynamic Updates**: Status changes are reflected in the database and on the frontend without reloading the page, using Fetch API.
-   **Database Integration**: Stores user data in a MySQL database.
-   **Clean Code**: PHP backend uses PDO for secure database interactions.

## Project Structure

```
user_project/
├── index.php                 # Main application page (HTML, CSS, JS, PHP for initial data load)
├── config/
│   └── database.php          # Database connection configuration
├── api/
│   ├── add.php               # API endpoint for adding new users
│   └── toggle.php            # API endpoint for toggling user status
├── assets/
│   ├── css/
│   │   └── style.css         # Stylesheet for the application
│   └── js/
│       └── script.js         # JavaScript for form handling and AJAX calls
├── database/
│   └── database.sql          # SQL script to create the database and table
└── README.md                 # This file
```

## Requirements

To run this project, you will need a web server environment with PHP and MySQL. **XAMPP** is highly recommended as it provides Apache, MySQL, PHP, and phpMyAdmin in a single, easy-to-install package.

-   **XAMPP** (or any Apache, PHP, MySQL stack)
-   A modern web browser

## Installation and Setup

Follow these steps to get the project up and running on your local machine using XAMPP:

1.  **Download and Install XAMPP**:
    If you don't have XAMPP installed, download it from the official website: [https://www.apachefriends.org/index.html](https://www.apachefriends.org/index.html). Follow the installation instructions for your operating system.

2.  **Place the Project Folder**:
    After installing XAMPP, locate the `htdocs` directory within your XAMPP installation folder. For example:
    -   Windows: `C:\xampp\htdocs\`
    -   macOS: `/Applications/XAMPP/htdocs/`
    -   Linux: `/opt/lampp/htdocs/`

    Copy the entire `user_project` folder into the `htdocs` directory.

3.  **Start Apache and MySQL**:
    Open the XAMPP Control Panel. Start the Apache and MySQL services by clicking the 'Start' buttons next to them.

4.  **Create/Import Database**:
    -   Open your web browser and navigate to `http://localhost/phpmyadmin/`.
    -   In phpMyAdmin, click on the 'Import' tab.
    -   Click 'Choose File' and select the `database.sql` file located in `user_project/database/`.
    -   Click 'Go' to import the database. This will create a database named `user_management_db` and a table named `users`.

5.  **Access the Application**:
    Open your web browser and go to `http://localhost/user_project/`.

## Usage

### Adding Data

1.  Enter a `Name` in the first input field.
2.  Enter an `Age` (a positive number) in the second input field.
3.  Click the `Add User` button.
4.  The new user will appear at the top of the table without a page refresh.

### Toggling User Status

1.  In the table, locate the user whose status you want to change.
2.  Click the `Toggle` button in the 'Action' column for that user.
3.  The 'Status' column for that user will immediately change between 'Active' and 'Inactive' (0 and 1) without a page refresh.
4.  This change is also updated in the MySQL database.

## Database Connection Settings

The database connection settings are located in `config/database.php`. If your MySQL username or password is not `root` and empty respectively (which are XAMPP defaults), you will need to modify this file:

```php
<?php

$host = 'localhost';
$db   = 'user_management_db';
$user = 'root'; // Your MySQL username
$pass = '';     // Your MySQL password
$charset = 'utf8mb4';

// ... rest of the code

?>
```

## File Explanations

-   **`index.php`**: The main entry point. It contains the HTML structure, includes CSS and JavaScript, displays the user form, and fetches initial user data from the database.
-   **`config/database.php`**: Establishes a PDO connection to the MySQL database. It's configured with default XAMPP credentials.
-   **`api/add.php`**: A PHP script that handles POST requests from the user form. It validates input and inserts new user data into the `users` table.
-   **`api/toggle.php`**: A PHP script that handles POST requests to change a user's status. It fetches the current status, toggles it, and updates the database.
-   **`assets/css/style.css`**: Contains all the styling for the web application, providing a clean and modern look.
-   **`assets/js/script.js`**: Manages client-side interactions, including form submission using Fetch API, dynamically adding new rows to the table, and handling the 'Toggle' button clicks with AJAX to update user status without page reloads.

## Testing

Ensure the following functionalities are working correctly:

-   Adding a new user (Name and Age) successfully stores data in MySQL and displays it in the table.
-   The 'Toggle' button correctly changes the user's status between 'Active' (1) and 'Inactive' (0).
-   Status changes are persistent in the MySQL database.
-   All updates (adding users, toggling status) occur without a full page refresh.
-   No PHP, JavaScript, or MySQL errors are visible in the browser console or server logs.

## Author

Manus AI
