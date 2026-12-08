
# Azure Coast Villa – Room Booking System

A dynamic web-based Coastal Villa and Room Booking Management System developed using PHP, MySQL, HTML, CSS and JavaScript.

## Project Overview

Azure Coast Villa is a web application designed to help customers explore villa rooms, register accounts, and submit room booking requests.

The system also provides an administrative panel to manage rooms, monitor reservations, and view booking reports.

## Main Features

### Guest Module
- Guest registration
- Secure login and logout
- Browse available rooms
- View room details
- Submit booking requests
- View personal booking details
- Guest dashboard

### Admin Module
- Admin dashboard
- Room management
- Booking management
- View customer bookings
- Booking reports and analytics

## Technologies Used

| Technology | Purpose |
|---|---|
| HTML5 | Web page structure |
| CSS3 | Styling and layout |
| JavaScript | Client-side interactions |
| PHP | Backend development |
| MySQL | Database management |
| XAMPP | Local development server |
| MySQL Workbench | Database management |

## Project Structure

```text
CoastalVilla/
│
├── admin/
│   ├── bookings.php
│   ├── dashboard.php
│   ├── manage-room.php
│   ├── reports.php
│   └── rooms.php
│
├── assets/
│   ├── css/
│   ├── images/
│   └── js/
│
├── guest/
│   ├── booking-details.php
│   └── dashboard.php
│
├── includes/
│   ├── db.example.php
│   └── navbar.php
│
├── booking.php
├── index.php
├── login.php
├── logout.php
├── register.php
├── rooms.php
├── .gitignore
└── README.md
```

## Installation Guide

### 1. Install Requirements

Install:
- XAMPP
- MySQL Workbench
- Visual Studio Code

### 2. Clone the Repository

```bash
git clone https://github.com/Avishka23523/CoastalVilla.git
```

### 3. Move Project Folder

Move the project into:

```text
C:\xampp\htdocs\
```

### 4. Create Database

Open MySQL Workbench and create a database:

```sql
CREATE DATABASE coastal_villa_db;
```

Import the project's database SQL script after creating the database.

### 5. Configure Database Connection

Open:

```text
includes/db.php
```

Configure your local MySQL host, username, password and database name.

Use `includes/db.example.php` as the configuration reference.

Never upload real database credentials to GitHub.

### 6. Run the Application

Start Apache and MySQL using XAMPP.

Open your browser:

```text
http://localhost/CoastalVilla/
```

## Database

The application uses MySQL tables for:

- Users
- Rooms
- Bookings

A database export should be included with the project for easier setup.

## Project Information

**Project Name:** Azure Coast Villa – Room Booking System

**Project Type:** Web-Based Application

**Developer:** P.G.A.Kaushalya

**Registration Number:** 24IT0481

**Institution:** Institute of Technology, University of Moratuwa

## Future Improvements

- Online payment integration
- Email booking confirmations
- Advanced room availability checking
- Improved security and validation
- Responsive UI enhancements

## License

This project was developed for academic purposes.
