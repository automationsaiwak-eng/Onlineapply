🏛️ Citizen Welfare Application Portal

A secure, government-style online application portal built using:

HTML5

CSS3

Bootstrap 5

JavaScript (ES6)

PHP (Core PHP)

MySQL

This project is inspired by provincial-level welfare login portals and demonstrates how to build a secure citizen registration, login, and application management system.

🎯 Project Overview

The Citizen Welfare Application Portal allows users to:

Register using National ID (CNIC)

Login securely

Submit welfare applications

Upload required documents

Track application status online

An admin panel is included to manage and verify applications.

🚀 Features
👤 User Side

Secure registration system

CNIC-based login authentication

Password hashing

Application form submission

Document upload system

Application status tracking:

Pending

Under Review

Approved

Rejected

Responsive dashboard

Logout system

🔐 Admin Panel

Secure admin login

View all registered users

View all applications

Search by CNIC

Approve / Reject applications

Add remarks

Dashboard statistics:

Total Users

Total Applications

Approved

Rejected

Pending

🏗️ Tech Stack
Frontend

HTML5

CSS3

Bootstrap 5

JavaScript (Form Validation)

Backend

PHP (Core PHP – no framework)

MySQL Database

PDO / MySQLi

📂 Project Structure
citizen-portal/
│
├── index.php (Login Page)
├── register.php
├── dashboard.php
├── apply.php
├── status.php
├── logout.php
│
├── admin/
│   ├── login.php
│   ├── dashboard.php
│   ├── applications.php
│   ├── users.php
│
├── includes/
│   ├── db.php
│   ├── header.php
│   ├── footer.php
│   ├── auth.php
│
├── uploads/
│
├── assets/
│   ├── css/
│   ├── js/
│   ├── images/
│
└── database.sql

🗄️ Database Structure
Tables:
users

id

full_name

cnic

phone

email

password

address

created_at

applications

id

user_id

income

employment_status

documents

status

remarks

submitted_at

admin

id

username

password

⚙️ Installation Guide (Local Setup)
1️⃣ Install Local Server

Install one of the following:

XAMPP

WAMP

Laragon

2️⃣ Clone Repository
git clone https://github.com/your-username/citizen-portal.git

3️⃣ Move Project Folder

Place inside:

htdocs/   (for XAMPP)

4️⃣ Setup Database

Open phpMyAdmin

Create new database (e.g., citizen_portal)

Import database.sql

5️⃣ Configure Database Connection

Open:

includes/db.php


Update credentials:

$host = "localhost";
$user = "root";
$pass = "";
$db   = "citizen_portal";

6️⃣ Run Project

Open in browser:

http://localhost/citizen-portal

🔐 Security Features

Password hashing (password_hash)

Prepared statements (SQL injection prevention)

Session-based authentication

Input validation (Frontend + Backend)

Secure file upload validation

Role-based admin access

📱 Responsive Design

Mobile-first layout

Bootstrap grid system

Optimized forms for mobile devices

Clean government-style UI

🎨 UI Highlights

Professional and minimal layout

Clean login interface

Centered form design

Status badges for application tracking

Structured admin dashboard

🔮 Future Improvements

OTP verification system

Email notification system

CAPTCHA integration

PDF receipt generation

Advanced reporting system

Multi-role admin system

Production-level hosting deployment

⚠️ Disclaimer

This project is developed for educational and demonstration purposes only.
It is not affiliated with or connected to any official government portal.

👨‍💻 Author

Developed by: Saiwak Ram
Role: Full Stack Web Developer
