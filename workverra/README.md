# WorkVerra Solutions — Website Setup Guide

## 📁 File Structure
```
workverra/
├── index.php              ← Main homepage
├── style.css              ← All styles
├── script.js              ← All JavaScript
├── db.php                 ← Database connection
├── submit_contact.php     ← Contact form handler (AJAX)
├── setup_database.sql     ← Run this ONCE to set up DB
└── admin/
    ├── login.php          ← Admin login page
    ├── dashboard.php      ← Admin panel (view/delete submissions)
    ├── logout.php         ← Logout handler
    └── auth_check.php     ← Session guard (included automatically)
```

---

## 🚀 Quick Start (XAMPP)

### 1. Place files
Copy the entire `workverra/` folder to:
```
C:\xampp\htdocs\workverra\
```

### 2. Start XAMPP
- Start **Apache** and **MySQL** in XAMPP Control Panel

### 3. Set up database
1. Open: http://localhost/phpmyadmin
2. Click **SQL** tab
3. Paste contents of `setup_database.sql` and click **Go**

### 4. Open the website
```
http://localhost/workverra/
```

### 5. Access Admin Panel
```
http://localhost/workverra/admin/login.php
```
**Default credentials:**
- Email: `admin@workverra.com`
- Password: `password`

> ⚠️ **IMPORTANT:** Change the admin password after first login!

---

## 🔐 Changing the Admin Password

Run this PHP snippet once to generate a new hash:
```php
<?php echo password_hash('YourNewPassword', PASSWORD_DEFAULT); ?>
```

Then in phpMyAdmin, run:
```sql
UPDATE users SET password = '<your_new_hash>' WHERE email = 'admin@workverra.com';
```

---

## ⚙️ Configuration

Edit `db.php` to change database settings:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');        // Set your MySQL password
define('DB_NAME', 'testdb');
```

---

## ✨ Features

### Frontend
- Dark futuristic theme with neon blue + orange accents
- Animated particle canvas background
- Smooth scroll reveal animations
- Stats counter animation
- Auto-rotating projects carousel
- Auto-rotating testimonials slider
- Dark/Light mode toggle (saved to localStorage)
- Custom cursor (desktop only)
- Page load animation
- Ripple click effects

### Floating Contact Button
- Fixed to the right side of the screen
- Pulses with orange glow animation
- Opens a quick contact modal

### Contact Form
- AJAX submission (no page reload)
- Server-side validation
- Saved to MySQL database
- Success/error feedback

### Admin Panel
- Secure PHP session authentication
- View all contact submissions in a table
- Search by name/email
- Filter by read/unread status
- View full message details in modal
- Mark messages as read
- Delete entries with confirmation
- Stats dashboard (total, unread, today)

---

## 🎨 Customization

### Colors (style.css)
```css
:root {
  --neon-blue: #00c6ff;      /* Primary accent */
  --neon-orange: #f7971e;    /* Secondary accent */
  --neon-purple: #a855f7;    /* Tertiary accent */
}
```

### Company Info
Search for `workverra.com` in `index.php` and replace with your real contact details.

### Logo
Replace the animated "W" logo in the hero section with your actual logo image:
```html
<img src="images/logo.png" alt="WorkVerra Logo" class="hero-logo-img" />
```

---

## 📞 Support
For issues, contact your developer or refer to the inline code comments.
