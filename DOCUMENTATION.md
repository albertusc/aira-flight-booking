# AIRA Project Documentation

## 1. Project Summary

AIRA is a server-rendered PHP application for airline ticket booking. Users can:

- Register and log in
- Search available flights
- Place orders for one or more passengers
- View unpaid and paid tickets
- Complete payment and generate invoice views
- Update profile/account information

## 2. Folder Structure

- `index.php`: Home page + flight search and listing
- `login.php`: Login page and session initialization
- `register.php`: Account registration
- `order.php`: Selected flight order page and passenger input
- `my-tick.php`: Ticket dashboard (unpaid/paid)
- `payment.php`: Moves ticket from unpaid to paid table
- `invoice.php`: Invoice view for paid ticket
- `my-acc.php`: Account profile view and update
- `*.css`: Page styles
- `components/`: Static component files from design export
- `public/playground_assets/`: Image assets used by UI
- `Images/`: Project screenshots used in README/docs
- `SQL/webdat_db.sql`: SQL schema + sample data
- `SQL/webdat_db.txt`: Text copy of SQL dump

## 3. Main Application Flow

1. User opens `index.php`.
2. User logs in via `login.php` (session stores username).
3. User searches flights on `index.php`.
4. User selects a flight and opens `order.php` with `flight_id`.
5. User fills passenger list and submits order.
6. Ticket records are inserted into `unpaid` table.
7. User visits `my-tick.php` and chooses payment.
8. `payment.php` inserts into `paid` and deletes corresponding `unpaid` row.
9. User can open `invoice.php` from paid ticket action.

## 4. Database Tables Used in Code

From current PHP usage:

- `register`: User account information
- `available`: Flight listing data
- `unpaid`: Pending ticket orders
- `paid`: Completed/paid ticket orders

## 5. Routes and Responsibilities

- `index.php`
  - Session-aware home page
  - Search form (`from`, `to`, `departure_date`)
  - Dynamic result table and order action

- `login.php`
  - Authenticates against `register`
  - Creates session variable `username`
  - Redirects to home after success

- `register.php`
  - Inserts new user into `register`
  - Validates duplicate email/username

- `order.php`
  - Loads selected flight from `available`
  - Generates passenger inputs based on amount
  - Inserts one row per passenger into `unpaid`

- `my-tick.php`
  - Displays unpaid and paid tickets for logged-in user
  - Handles cancel operation for unpaid tickets

- `payment.php`
  - Receives ticket data via POST
  - Writes to `paid`, removes from `unpaid`

- `invoice.php`
  - Reads paid ticket by ID
  - Renders invoice table

- `my-acc.php`
  - Displays account information
  - Updates full name/email/username
  - Supports optional password update

## 6. Screenshots

### Home

![Home](Images/Home%20Page.png)

### Login

![Login](Images/Login%20Page.png)

### Register

![Register](Images/Register%20Page.png)

### Flight Search Results

![Ticket Lists](Images/Ticket%20Lists.png)

### Order Page

![Order Page](Images/Flight%20Order%20Page.png)

### Order Page with Passenger Inputs

![Order With Amount](Images/Flight%20Order%20After%20Amount%20Input.png)

### My Account

![My Account](Images/MyProfile.png)

### My Ticket

![My Ticket](Images/My%20Ticket.png)

### My Ticket with Paid Section

![My Ticket Paid](Images/My%20Ticket%20With%20Paid%20Tickets.png)

### Ticket Details and Payment Form

![Ticket Details](Images/Ticket%20Details.png)

### Invoice

![Invoice](Images/Invoice.png)

## 7. Local Setup

1. Create/import database using `SQL/webdat_db.sql`.
2. Ensure DB credentials in PHP files match your local DB.
3. Start local PHP server from project root:

```bash
php -S localhost:8000
```

4. Open `http://localhost:8000/index.php`.

## 8. Privacy and Sanitization Review (April 17, 2026)

Performed checks:

- Text scan for name/email/IP patterns across workspace
- Visual review of all screenshots in `Images/`
- Basic PNG metadata and embedded string checks

Actions taken:

- Replaced personal name/email aliases in:
  - `SQL/webdat_db.sql`
  - `SQL/webdat_db.txt`
- Normalized SQL dump host header text to `localhost`

Current status:

- No direct matches for personal name variants found in source files after sanitization
- Screenshots in `Images/` contain some blacked-out fields and no clear unredacted personal identifiers in visible content
- No obvious personal strings found embedded in image binaries from performed checks

## 9. Known Security Risks (Current Code)

- SQL injection risk in pages using direct string interpolation for SQL queries
- Plain-text password handling still present in login/register flow
- Inconsistent validation/sanitization across forms

Recommendation for production hardening:

- Use prepared statements consistently
- Hash passwords on registration and verify with `password_verify`
- Add CSRF protection
- Move DB credentials to environment config
