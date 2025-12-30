# Fitness Pro Gym - Backend Setup Guide

## 📋 Requirements
- XAMPP or WAMP Server
- PHP 7.4 or higher
- MySQL 5.7 or higher

## 🚀 Setup Instructions

### Step 1: Install XAMPP/WAMP
1. Download XAMPP from: https://www.apachefriends.org/
2. Install and run XAMPP Control Panel
3. Start **Apache** and **MySQL** services

### Step 2: Move Project Files
Move the entire `Gym web` folder to:
```
C:\xampp\htdocs\gym-website\
```

Your folder structure should look like:
```
C:\xampp\htdocs\gym-website\
├── backend/
│   ├── api/
│   │   ├── register.php
│   │   ├── login.php
│   │   └── get_member.php
│   ├── config/
│   │   └── database.php
│   └── database.sql
├── css/
│   └── style.css
├── js/
│   └── main.js
├── index.html
├── about.html
├── services.html
├── contact.html
├── gallery.html
├── admission.html
├── login.html
└── dashboard.html
```

### Step 3: Setup Database (Optional)
The database will be created automatically when you first submit a registration form. But if you want to set it up manually:

1. Open phpMyAdmin: http://localhost/phpmyadmin
2. Click on **Import**
3. Choose file: `backend/database.sql`
4. Click **Go**

### Step 4: Access Website
Open your browser and go to:
```
http://localhost/gym-website/
```

## 🔧 Database Configuration

Edit `backend/config/database.php` if your MySQL settings are different:

```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');  // Default XAMPP has no password
define('DB_NAME', 'fitness_pro_gym');
```

## 📡 API Endpoints

### Register New Member
- **URL:** `backend/api/register.php`
- **Method:** POST
- **Data:**
```json
{
  "fullname": "John Doe",
  "age": 25,
  "gender": "male",
  "phone": "0300-1234567",
  "email": "john@example.com",
  "plan": "basic",
  "password": "password123"
}
```

### Login
- **URL:** `backend/api/login.php`
- **Method:** POST
- **Data:**
```json
{
  "login_id": "0300-1234567",
  "password": "password123"
}
```

### Get Member Details
- **URL:** `backend/api/get_member.php?member_id=FPG20240001`
- **Method:** GET

## 🎯 Features
- ✅ User Registration with all form fields
- ✅ Secure password hashing (bcrypt)
- ✅ Auto-generated Member ID (FPG + Year + Random)
- ✅ Membership duration calculation
- ✅ Login with Email/Phone/Member ID
- ✅ User Dashboard with all details
- ✅ Membership expiry tracking
- ✅ Responsive design

## ⚠️ Troubleshooting

### "Connection error" message
- Make sure XAMPP is running
- Check if Apache and MySQL are started
- Verify the project is in htdocs folder

### "Database connection failed"
- Check MySQL is running in XAMPP
- Verify credentials in database.php
- Make sure MySQL user has permissions

### Registration not working
- Check browser console for errors
- Verify form action URL is correct
- Check PHP error logs in XAMPP

## 📞 Support
For any issues, check:
- XAMPP Error Log: `C:\xampp\apache\logs\error.log`
- PHP Info: http://localhost/dashboard/phpinfo.php
