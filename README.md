# 🗳️ JëL Liñu Moom — Membership Platform

**A web platform to enroll, validate, verify and manage the members of a local political party.**

---

## 1. Overview

**JëL Liñu Moom Web App** is a web platform for **online enrollment and tracking of memberships** of the JëL Liñu Moom political party. It replaces paper forms and spreadsheets with a single, traceable process: a citizen applies online, pays the membership card by **local mobile money**, goes through a **rigorous validation process**, and receives a **verifiable membership card**. The party can validate, track and, when necessary, **revoke** members from a secure admin area.

## 2. Goals

- Make joining the party simple, fast and accessible from a phone.
- Guarantee that every member is **identified, paid and validated**.
- Give the party a **reliable, up-to-date member registry**.
- Allow anyone to **check the authenticity** of a membership card.

## 3. Key Features

| Feature | Description |
|---|---|
| **Membership management** | Online application form, member profile, status tracking, search and filters, export. |
| **Member verification** | Public check by membership number or QR code; returns only minimal data (name, status, validity). |
| **Mobile money payment** | Membership card paid via local mobile money (e.g. Wave, Orange Money, Free Money) through a payment provider; automatic confirmation via webhook, receipt issued. |
| **Rigorous validation workflow** | An application is only activated after identity checks, confirmed payment and approval by an authorized reviewer. Every decision is recorded. |
| **Member revocation** | An authorized admin can revoke a member with a mandatory reason; the card instantly becomes invalid on verification. |
| **Decoupled architecture** | Independent frontend and backend communicating through a secured REST API. |
| **Audit trail** | Every sensitive action (validation, revocation, payment) is logged with author and date. |


## 4. Roles

| Role | Permissions |
|---|---|
| **Visitor** | Apply for membership, pay, verify a member. |
| **Member** | View own profile, card and payment history. |
| **Reviewer** | Review and approve / reject applications. |
| **Administrator** | Manage members, revoke memberships, manage payments, documents and reports. |
| **Super administrator** | Manage admin accounts, roles and audit logs. |

## 5. Architecture

```
┌────────────┐   HTTPS / REST (JSON)   ┌─────────────┐      ┌──────────┐
│  Frontend  │ ──────────────────────► │   Backend   │ ───► │ Database │
│ (web app)  │ ◄────────────────────── │    (API)    │      └──────────┘
└────────────┘                         └──────┬──────┘
                                              │ ▲ webhook
                                              ▼ │
                                     ┌─────────────────┐
                                     │ Mobile money    │
                                     │ payment provider│
                                     └─────────────────┘
```

- **Frontend**: responsive, mobile-first web app.
- **Backend**: REST API handling business rules, authentication and payments.
- **Payments**: provider callbacks are verified (signature) and processed **idempotently** to avoid double charges or double activation.


## 6. Tech Stack

> To be completed according to the implementation.

| Layer | Technology |
|---|---|
| Frontend | Html / Css / Javascript |
| Backend | native Php |
| Database | MySQL MariaDb|
| Payments | local Mobile monney Gateway like Wave, OM |
| Deployment | Filezilla, VPS / cPanel_ |

## 9. Getting Started

```bash
# Backend
cd backend && cp .env.example .env && <install & run>

# Frontend
cd frontend && cp .env.example .env && <install & run>
```

---


# JëL Liñu Moom — Installation Guide

## ⚡ Installation in 5 Steps

> **Requirements:** PHP 8.0+ (with `pdo_mysql`, `mbstring`, `fileinfo`), MySQL 5.7+ / MariaDB 10.4+, Apache with `mod_rewrite` enabled.

---

### STEP 1 — Install XAMPP (local development)
1. Download XAMPP: https://www.apachefriends.org/
2. Install it and start **Apache** and **MySQL**
3. Copy the `jlm/` folder to: `C:\xampp\htdocs\jlm\`

---

### STEP 2 — Create the database
1. Open http://localhost/phpmyadmin
2. Create a new database named `jlm_db` (collation `utf8mb4_unicode_ci`)
3. Click **Import** → choose `database.sql`
4. Click **Go**

---

### STEP 3 — Configure the project
Open `config.php` and edit:

```php
define('DB_HOST',  'localhost');
define('DB_NAME',  'jlm_db');
define('DB_USER',  'root');    // Your MySQL user
define('DB_PASS',  '');        // Your MySQL password
define('SITE_URL', 'http://localhost/jlm');
```

> ⚠️ `root` with an empty password is acceptable **for local development only**. Never commit real credentials to a public repository, and never use these values in production.

---

### STEP 4 — Test locally
Open: http://localhost/jlm/

**Admin area:**
- URL: http://localhost/jlm/admin/
- Email: admin@jlm.sn
- Password: password

> ⚠️ These are **default credentials for local testing only**. Change the admin password before any public deployment (see *Change the admin password* below).

---

### STEP 5 — Deploy to production

#### Option A: o2switch / cPanel
1. Get a hosting plan at o2switch.fr (around €7/month — check current pricing)
2. Create a MySQL database via cPanel → **MySQL® Databases**
3. Import `database.sql` through phpMyAdmin
4. Upload all files via FileZilla into `public_html/`
5. Edit `config.php`:
   ```php
   define('DB_USER',  'your_cpanel_user');
   define('DB_PASS',  'your_password');
   define('SITE_URL', 'https://your-domain.com');
   ```
6. Enable HTTPS (free SSL certificate from cPanel → **SSL/TLS Status**) and make sure `SITE_URL` uses `https://`
7. Delete `database.sql` from the server once the import is done

#### Option B: Hostinger
Same procedure as o2switch, using hPanel.

---

## 📁 Project Structure

```
jlm/
├── index.php              → Home
├── apropos.php            → About
├── adhesion.php           → Membership form
├── don.php                → Donation page
├── verification.php       → Member verification
├── documents.php          → Document library
├── contact.php            → Contact
├── config.php             → Configuration (DB, URL)
├── database.sql           → Database SQL script
├── .htaccess              → Security and performance
├── assets/
│   ├── css/style.css      → Global design
│   ├── js/main.js         → Frontend scripts
│   └── img/               → Images (add tahirou_sarr.png here)
├── includes/
│   ├── header.php         → Shared header
│   └── footer.php         → Shared footer
├── api/
│   ├── adhesion.php       → Membership form handler
│   ├── don.php            → Donation form handler
│   ├── verification.php   → Member verification API (JSON)
│   └── contact.php        → Contact form handler
├── uploads/               → Member photos + PDFs
└── admin/
    ├── login.php          → Admin login
    ├── logout.php         → Admin logout
    ├── index.php          → Dashboard
    ├── membres.php        → Member management
    ├── dons.php           → Donation management
    ├── documents.php      → Document management
    ├── contacts.php       → Received messages
    ├── assets/css/
    │   └── admin.css      → Admin design
    └── includes/
        ├── auth.php       → Session check
        ├── header.php     → Admin header
        └── footer.php     → Admin footer
```

> 🔒 **Security tip:** the `uploads/` folder must not execute scripts. Add an `.htaccess` file inside it:
> ```apache
> php_flag engine off
> RemoveHandler .php .phtml .php3 .php4 .php5
> ```

---

## 🖼️ Add the Secretary General's Photo
Place the photo at: `assets/img/tahirou_sarr.png`
(Recommended: JPG or PNG, portrait orientation, at least 400×600 px. If you use a JPG, rename the file reference accordingly in the code.)

---

## 🔐 Change the Admin Password
In phpMyAdmin → table `admins`:
```sql
UPDATE admins SET mot_de_passe = '$2y$10$...' WHERE email = 'admin@jlm.sn';
```
Generate the hash with PHP (CLI):
```bash
php -r "echo password_hash('new_password', PASSWORD_DEFAULT);"
```
Use a strong password (12+ characters, mixed case, digits and symbols), and consider changing the default admin email as well.

---

## ❓ Support

Author

**Omar Sene** — Junior Developer — <omar90.sene@gmail.com> — Digitalization Expert