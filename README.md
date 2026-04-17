# AIRA - Airline Ticket Booking Web App

AIRA is a PHP + MySQL web application for searching flights, ordering tickets, managing account data, and handling payment/invoice flow.

## Tech Stack

- PHP (plain PHP pages)
- MySQL / MariaDB
- HTML/CSS + small inline JavaScript
- Optional `parcel-bundler` (present in `package.json`)

## Features

- User registration and login
- Flight search by route and date
- Flight ordering for multiple passengers
- Ticket management (unpaid and paid)
- Payment processing from unpaid to paid table
- Invoice display for paid tickets
- Account profile update

## Project Screenshots

### Home Page

![Home Page](Images/Home%20Page.png)

### Login Page

![Login Page](Images/Login%20Page.png)

### Register Page

![Register Page](Images/Register%20Page.png)

### Ticket List / Search Results

![Ticket Lists](Images/Ticket%20Lists.png)

### Flight Order Page

![Flight Order Page](Images/Flight%20Order%20Page.png)

### Flight Order Page (After Amount Input)

![Flight Order After Amount Input](Images/Flight%20Order%20After%20Amount%20Input.png)

### My Profile

![My Profile](Images/MyProfile.png)

### My Ticket (Unpaid)

![My Ticket](Images/My%20Ticket.png)

### My Ticket (With Paid Tickets)

![My Ticket With Paid Tickets](Images/My%20Ticket%20With%20Paid%20Tickets.png)

### Ticket Details / Payment Input

![Ticket Details](Images/Ticket%20Details.png)

### Invoice

![Invoice](Images/Invoice.png)

## Run Locally

## Option 1: Built-in PHP server

1. Install PHP and MySQL.
2. Import the SQL file in `SQL/webdat_db.sql`.
3. Update DB credentials in the PHP files if needed.
4. Start server from project root:

```bash
php -S localhost:8000
```

5. Open:

```text
http://localhost:8000/index.php
```

## Option 2: XAMPP / WAMP / MAMP

1. Copy this folder into your server document root (`htdocs` or `www`).
2. Import `SQL/webdat_db.sql` using phpMyAdmin.
3. Open `http://localhost/<folder-name>/index.php`.

## Important Notes

- SQL dump sample data has been sanitized to remove personal identifiers.
- This project is for learning/demo use and currently has known security weaknesses (e.g., SQL injection risk in several pages, plain-text password handling in some flows).
- Run a privacy sweep before sharing/exporting:

```bash
npm run privacy:scan
```

For detailed architecture and route/database documentation, see `DOCUMENTATION.md`.