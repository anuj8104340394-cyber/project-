# 🌍 Ghumo Firo - Tourism Management System (TMS)

## 📌 Project Description

**Ghumo Firo** is a web-based Tourism Management System developed using **PHP, MySQL, HTML, CSS, and JavaScript**.
It allows users to browse travel packages, send enquiries, book tours, and manage their profile.
An admin panel is also included to manage packages and bookings.

---

## 🛠️ Technologies Used

* Frontend: HTML, CSS, JavaScript, Bootstrap
* Backend: PHP (PDO)
* Database: MySQL
* Server: XAMPP

---

## 📁 Project Structure

```
ghumo-firo/
│
├── admin/                  # Admin panel
├── css/                    # Stylesheets
├── js/                     # Scripts
├── images/                 # Images
├── includes/               # DB config, header, footer
│
├── index.php               # Homepage
├── package-list.php        # All packages
├── package-details.php     # Package booking
├── enquiry.php             # Enquiry form
├── profile.php             # User profile
├── tour-history.php        # Booking history
├── login/signup system
│
├── tms.sql                 # Database file
```

---

## ⚙️ Installation Guide

### Step 1: Install XAMPP

Download and install XAMPP.

---

### Step 2: Copy Project

Move folder to:

```
C:\xampp\htdocs\
```

---

### Step 3: Start Server

Open XAMPP Control Panel:

* Start Apache
* Start MySQL

---

### Step 4: Setup Database

1. Open:

   ```
   http://localhost/phpmyadmin
   ```
2. Create database:

   ```
   shravan
   ```
3. Import:

   ```
   tms.sql
   ```

---

### Step 5: Configure Database

Open:

```
includes/config.php
```

Ensure:

```php
$dbh = new PDO("mysql:host=localhost;dbname=shravan", "root", "");
```

---

### Step 6: Run Project

Open:

```
http://localhost/ghumo-firo/
```

---

## 🔑 Demo Credentials

### 👤 User Login

Email: `test@gmail.com`
Password: `12345` *(or check database)*

### 🔐 Admin Login

URL:

```
http://localhost/ghumo-firo/admin
```

Username: `admin`
Password: `admin`

---

## ✨ Features

### 👤 User Side

* Browse travel packages
* View package details
* Book tours
* Send enquiries
* Manage profile
* View booking history

### 🛠️ Admin Side

* Manage packages
* Upload/update images 
* View bookings
* Manage users

---

## ⚠️ Important Notes

* Database name must be **shravan**
* Apache & MySQL must be running
* Password encryption uses **MD5** (for academic use only)
* Ensure project is inside `htdocs`

---

# 🔧 GUIDE FOR CHANGES / CUSTOMIZATION

## 🎨 1. Change Website Name

Edit:

```
includes/header.php
index.php
```

Replace:

```
Ghumo Firo
```

---

## 🖼️ 2. Change Images

* Folder:

```
admin/pacakgeimages/
```

* Or upload via admin panel

---

## 🗄️ 3. Add New Packages

👉 Go to:

```
/admin
```

Use admin panel to:

* Add package
* Upload image
* Set price & location

---

## 📩 4. Modify Enquiry Form

File:

```
enquiry.php
```

Database table:

```
tblenquiry
```

---

## 📦 5. Booking System

File:

```
package-details.php
```

Stores data in:

```
tblbooking
```

---

## 👤 6. User Profile System

File:

```
profile.php
```

Updates:

```
tblusers
```

---

## 🔐 7. Change Login System

* Uses session:

```
$_SESSION['login']
```

* Modify login logic in:

```
includes/
```

---

## ⚠️ 8. Fix Known Issues

### ❌ Duplicate HTML (IMPORTANT)

In `index.php`:

* Remove duplicate:

```
<html> / <head>
```

---

### ❌ Weak Security

Replace:

```php
md5()
```

With:

```php
password_hash()
password_verify()
```

---

### ❌ Hardcoded Values

Update:

* Static counts (users, bookings)
* Replace with dynamic queries

---

## 🚀 Future Improvements

* Add payment gateway
* Add chatbot AI (for tours)
* Improve UI (modern design)
* Add email notifications
* Deploy online (hosting + domain)

---

## 👨‍💻 Developed By

Shravan

---

## 📌 Conclusion

This project demonstrates a complete Tourism Management System with frontend, backend, and database integration using PHP and MySQL.

---
