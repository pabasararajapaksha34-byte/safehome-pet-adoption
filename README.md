Member 1 – User Management

About

This module is responsible for managing user accounts in the SafeHome Pet Adoption System. It allows users to register, log in, view and update their profile information, and manage their accounts.

Features

* User Registration
* User Login
* User Profile Management
* Edit Profile Details
* Delete User Account
* User Logout
* Secure Password Hashing
* MySQL Database Connection

Technologies Used

* HTML
* CSS
* PHP
* MySQL
* XAMPP

Files and Their Responsibilities

File Name	Description
index.php	Main page of the User Management module
register.php	Allows new users to create accounts
login.php	Allows registered users to log in
profile.php	Displays user profile information
edit-profile.php	Allows users to update profile details
delete-account.php	Allows users to delete their accounts
logout.php	Logs users out of the system
style.css	Contains styling for the module
config/database.php	Connects the application to the MySQL database

Database

Database Name: safehome_db

Table Name: users

The users table stores:

* User ID
* Full Name
* Email
* Phone Number
* Password
* Account Creation Date

Installation and Setup

1. Install and open XAMPP.
2. Start Apache and MySQL.
3. Create the safehome_db database using phpMyAdmin.
4. Import the project’s database.sql file.
5. Place the project inside the XAMPP htdocs folder.
6. Update the database connection settings in config/database.php.
7. Open the following URL in your browser:

http://localhost/safehome/Member-1-User-Management/

Module Responsibility

Member 1 is responsible for developing and maintaining the User Management functionality of the SafeHome Pet Adoption System.
