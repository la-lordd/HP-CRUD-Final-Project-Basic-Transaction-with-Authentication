# 🩸 LifeFlow — Blood Donation Management System
**PHP CRUD Final Project | Bootstrap UI + PDO + Sessions + Cookies + Role-Based Access**

---

## 📋 Project Overview
A full-featured Blood Donation Management System built with PHP, MySQL (via XAMPP), and Bootstrap 5.

### Features Implemented
| Requirement | Status |
|---|---|
| Registration (POST) | ✅ |
| Login with `password_verify()` | ✅ |
| Sessions (protect all CRUD pages) | ✅ |
| Cookies (Remember Me + Last Login) | ✅ |
| CREATE — Add Donation | ✅ |
| READ — List with Search & Pagination | ✅ |
| UPDATE — Edit Donation Record | ✅ |
| DELETE — With Confirmation Dialog | ✅ |
| PDO with Prepared Statements | ✅ |
| Input Validation | ✅ |
| Bootstrap 5 UI | ✅ |
| **BONUS: Search Function** | ✅ |
| **BONUS: Pagination** | ✅ |
| **BONUS: Role-Based Access (Admin/Donor)** | ✅ |

---

## 🚀 Installation Guide (XAMPP)

### Step 1 — Copy Files
Copy the entire `blood_donation` folder to:
```
C:\xampp\htdocs\blood_donation\
```

### Step 2 — Import Database
1. Open **phpMyAdmin** → `http://localhost/phpmyadmin`
2. Click **Import**
3. Select `blood_donation.sql`
4. Click **Go**

### Step 3 — Fix Admin Password
The SQL seeded a demo hash. To set a real admin password:
1. In phpMyAdmin, open `blood_donation_db` → `users` table
2. Edit the admin row
3. Replace the `password` field with:
```php
<?php echo password_hash('Admin@1234', PASSWORD_BCRYPT); ?>
```
Or just register a new admin via the registration page.

### Step 4 — Configure (if needed)
Open `includes/config.php` and verify:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');       // Leave blank for default XAMPP
define('DB_NAME', 'blood_donation_db');
```

### Step 5 — Access
Open browser → `http://localhost/blood_donation/`

---

## 👤 Default Login
| Role | Email | Password |
|---|---|---|
| Admin | Register a new admin via `/register.php` | — |
| Donor | Register via `/register.php` | — |

---

## 📁 File Structure
```
blood_donation/
├── index.php              — Redirects to login
├── login.php              — Login (POST, session, cookies)
├── register.php           — Registration (POST, password_hash)
├── logout.php             — Destroys session
├── blood_donation.sql     — Database export
│
├── includes/
│   ├── config.php         — DB connection (PDO), helpers
│   ├── header.php         — HTML head + CSS
│   ├── navbar.php         — Top navigation
│   ├── footer.php         — JS, closing tags
│   ├── sidebar_admin.php  — Admin sidebar
│   └── sidebar_donor.php  — Donor sidebar
│
├── admin/
│   ├── dashboard.php      — Admin dashboard + stats
│   ├── donations.php      — READ + Search + Pagination + Delete
│   ├── add_donation.php   — CREATE
│   ├── edit_donation.php  — UPDATE
│   ├── users.php          — Manage users (role-based)
│   └── inventory.php      — Blood inventory
│
└── donor/
    ├── dashboard.php      — Donor dashboard
    ├── my_donations.php   — READ (own) + Search + Pagination
    ├── add_donation.php   — CREATE
    └── edit_donation.php  — UPDATE (pending only)
```

---

## 🛡️ Security Features
- **PDO Prepared Statements** — All queries use `?` placeholders
- **password_hash / password_verify** — Bcrypt password hashing
- **Session Protection** — All CRUD pages check `$_SESSION['user_id']`
- **Role Guard** — Admin pages call `requireAdmin()`; donor pages check role
- **Input Sanitization** — `htmlspecialchars + strip_tags + trim` on all output
- **CSRF-safe** — Forms use POST; destructive actions require button clicks
- **Validation** — Empty fields, negative numbers, future dates all rejected

---

## 🎁 Bonus Features
1. **Search** — Live search on donations table (by donor, hospital, email)
2. **Pagination** — 8-10 records per page with prev/next navigation
3. **Role-Based Access** — Separate Admin and Donor dashboards + permissions
4. **Bootstrap 5 UI** — Fully responsive, custom blood-red theme

---

*Built for PHP Web Development Final Project*
