# LeadFlow — Client Lead Management System (Mini CRM)

A simple, professional CRM for agencies, freelancers, and startups. Capture website contact-form submissions, track lead status, log follow-ups, and convert leads into clients — all from a secure admin panel.

Built with **PHP**, **MySQL (MariaDB)**, **HTML/CSS**, and **JavaScript** so it runs out of the box on **XAMPP**.

## Features

- **Public contact form** — visitors submit name, email, phone, source, and message
- **Lead listing** — name, email, source, status, timestamps
- **Status workflow** — `new` → `contacted` → `converted`
- **Follow-up notes** — add notes per lead
- **Secure admin login** — session-based auth with CSRF protection
- **Search & filter** — by keyword and status
- **Simple analytics** — total leads, new today, contacted, converted, conversion rate

## Requirements

- XAMPP (Apache + MySQL/MariaDB + PHP 7.4+)
- Browser

## Setup

### 1. Start XAMPP

Start **Apache** and **MySQL** from the XAMPP Control Panel.

### 2. Create the database

**Option A — phpMyAdmin**

1. Open [http://localhost/phpmyadmin](http://localhost/phpmyadmin)
2. Go to **Import**
3. Choose `database/schema.sql`
4. Click **Go**

**Option B — command line**

```bash
c:\xampp\mysql\bin\mysql.exe -u root < c:\xampp\htdocs\PROJECT_02\database\schema.sql
```

### 3. Configure database (if needed)

Edit `config/database.php` if your MySQL username/password are not the XAMPP defaults (`root` / empty password).

### 4. Open the app

| Page | URL |
|------|-----|
| Public contact form | [http://localhost/PROJECT_02/](http://localhost/PROJECT_02/) |
| Admin login | [http://localhost/PROJECT_02/admin/login.php](http://localhost/PROJECT_02/admin/login.php) |

### Default admin credentials

- **Username:** `admin`
- **Password:** `admin123`

Change this password before using the app in a real setting.

## Project structure

```
PROJECT_02/
├── admin/              # Dashboard, leads list, lead detail, login
├── assets/css/         # Styles
├── assets/js/          # UI helpers
├── config/             # Database connection
├── database/           # SQL schema + seed data
├── includes/           # Auth helpers, lead queries, nav
├── index.php           # Public contact form
└── README.md
```

## How it works (business flow)

1. A visitor submits the **contact form** → a lead is stored as `new`
2. An admin signs in and sees new leads on the **dashboard**
3. Admin opens a lead, updates status to **contacted**, and adds **follow-up notes**
4. When the deal closes, status becomes **converted** — visible in analytics

## Tech notes

- Passwords stored with PHP `password_hash()` / `password_verify()`
- Prepared statements (PDO) for all SQL
- CSRF tokens on forms
- Sample leads included in `schema.sql` for demo

## Portfolio tip

Push this repo to GitHub, add screenshots of the dashboard and lead detail page, and share a short demo on LinkedIn — tag [Future Interns](https://www.linkedin.com/company/future-interns/).
