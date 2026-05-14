# 📖 User Manual
## University Canteen Ordering System

**Version:** 1.0.0  
**Date:** January 2026  
**For:** Students, Staff, and Administrators

---

## Table of Contents

1. [Introduction](#1-introduction)
2. [Getting Started](#2-getting-started)
3. [Student Guide](#3-student-guide)
4. [Staff Guide](#4-staff-guide)
5. [Administrator Guide](#5-administrator-guide)
6. [Frequently Asked Questions](#6-faq)
7. [Troubleshooting](#7-troubleshooting)
8. [Support](#8-support)

---

## 1. Introduction

### 1.1 What is This System?

The University Canteen Ordering System allows students to order food from campus canteens without waiting in long queues.

**Key Features:**
- 🍛 Order rice and curry with custom options
- 📍 Choose from multiple campus canteens
- 🔢 Secure PIN-based collection
- 📧 Email confirmations
- 📊 Order history tracking

### 1.2 Who Can Use It?

**Students:**
- Must have university email (@stu.kln.ac.lk)
- Can self-register
- Can order from any campus canteen

**Staff:**
- Canteen staff members
- Accounts created by admin
- Manage orders and menus

**Administrators:**
- System managers
- Create staff accounts
- Manage canteens

### 1.3 System Access

**Website:** http://canteen.kln.ac.lk  
(Or URL provided by your university)

**Browser Requirements:**
- Chrome 90+
- Firefox 88+
- Safari 14+
- Edge 90+

---

## 2. Getting Started

### 2.1 Student Registration

**⚠️ IMPORTANT: Only @stu.kln.ac.lk emails are accepted**

**Step 1: Create Account**

1. Go to the website
2. Click **"Create Account"**
3. Fill in your details:
   - Full Name
   - Student ID
   - Email: **must end with @stu.kln.ac.lk**
   - Phone Number
   - Password (minimum 8 characters)

4. Click **"Register"**

**Step 2: Verify Email**

1. Check your university email inbox
2. Open email from "University Canteen"
3. Click the **verification link**
4. You'll see "Account Activated"

**Step 3: Login**

1. Go back to website
2. Enter your email and password
3. Click **"Login"**

**Common Issues:**

- ❌ "Invalid email domain" → You must use @stu.kln.ac.lk email
- ❌ "Email already registered" → Try logging in or reset password
- ❌ No verification email → Check spam folder, wait 5 minutes

---

## 3. Student Guide

### 3.1 Logging In

1. Go to system URL
2. Enter **email** (your @stu.kln.ac.lk email)
3. Enter **password**
4. Click **"Login"**

### 3.2 Dashboard Overview

After login, you'll see:

- 🏠 Home
- 🍽️ Order Food
- 📜 Order History
- 👤 My Profile
- 🚪 Logout

### 3.3 Selecting a Canteen

1. Click **"Order Food"**
2. You'll see list of canteens:
```
Main Canteen
Location: Ground Floor, Main Building
Status: 🟢 OPEN
[Click to Order]

Faculty Canteen
Location: 2nd Floor, Faculty Building
Status: 🔴 CLOSED
```

3. Click on **OPEN** canteen

**Note:** You cannot order from closed canteens.

### 3.4 Viewing Menu

You'll see all menu items:
- Rice & Curry ✅ (Can order online)
- Breakfast Items ℹ️ (Display only)
- Beverages ℹ️ (Display only)
- Snacks ℹ️ (Display only)

**Only rice & curry can be ordered online.**

### 3.5 Placing an Order

**Step 1: Click "Order Rice & Curry"**

**Step 2: Select Items**
```
☐ Fish      [ ] pieces
☐ Egg       [ ] pieces
☐ Chicken   [ ] pieces
☐ Vegetable [ ] servings
```

**Step 3: Enter Quantities**

Example:
```
☑ Fish      [0] pieces (not selected)
☑ Egg       [2] pieces ✓
☑ Chicken   [1] piece  ✓
☑ Vegetable [1] serving ✓
```

**Step 4: Select Meal Type**
- ○ Breakfast
- ● Lunch (selected)
- ○ Dinner

**Step 5: Review Order**
- Items: Egg (2), Chicken (1), Vegetable (1)
- Total: Rs. 250

**Step 6: Click "Place Order"**

### 3.6 Order Confirmation

You'll see:
```
✅ Order Placed Successfully!

Your PIN Number: 0047

Canteen: Main Canteen
Meal: Lunch
Items: Egg (2), Chicken (1), Vegetable (1)
Total: Rs. 250

Save this PIN to collect your food!
```

**You'll also receive email confirmation.**

### 3.7 Collecting Your Food

**At the Canteen:**

1. Go to canteen at meal time
2. Tell staff your **PIN number**: "0047"
3. Staff verifies your order
4. **Pay cash**
5. Receive your food

**Forgot PIN?**
- Check your email
- Or: Login → Order History → View PIN

### 3.8 Order History

1. Click **"Order History"**
2. See all your past orders:
   - Date and time
   - Canteen name
   - Items ordered
   - PIN number
   - Status (Pending/Collected/Not Collected)
   - Amount

3. Filter by:
   - Date range
   - Canteen
   - Status

---

## 4. Staff Guide

### 4.1 Staff Login

**Your account is created by admin.**

**Default Credentials:**
- Email: staff@kln.ac.lk
- Password: admin123

**⚠️ CHANGE PASSWORD AFTER FIRST LOGIN!**

**Login Steps:**
1. Go to system URL
2. Enter email
3. Enter password
4. Click "Login"

### 4.2 Staff Dashboard

After login:

- 🏠 Dashboard
- 🍽️ Manage Menu
- 📋 Order Queue (pending orders)
- ✅ Collected Orders
- ❌ Not Collected Orders
- ⚙️ Canteen Settings
- 📊 Reports

### 4.3 Opening/Closing Canteen

1. Go to **"Canteen Settings"**
2. Current Status: **OPEN** or **CLOSED**
3. Click to toggle:
   - **OPEN** → Students can order
   - **CLOSED** → Students cannot order

**When to close:**
- End of service time
- Out of ingredients
- Maintenance

### 4.4 Managing Menu

**Adding Items:**

1. Go to **"Manage Menu"**
2. Click **"Add New Item"**
3. Fill details:
   - Name: "Fish Curry"
   - Category: Rice & Curry
   - Price: 80
   - Is Orderable: ✅ Yes (for rice items)
   - Is Available: ✅ Yes

4. Click **"Save"**

**Editing Items:**

1. Find item in list
2. Click **"Edit"** (pencil icon)
3. Change details
4. Click **"Update"**

**Setting Availability:**

- Toggle switch: Green = Available, Red = Not Available
- Students won't see unavailable items

**⏰ Important Time Rule:**

**Menu can only be updated up to 1 hour before service time.**

Example:
- Lunch at 12:00 PM
- Last menu update: 11:00 AM
- After 11:00 AM: Menu is "LOCKED"
```
⚠️ Menu Locked
Cannot modify within 1 hour of service.
```

### 4.5 Viewing Order Queue

1. Go to **"Order Queue"**

2. You'll see table:

| PIN | Student | Time | Items | Amount | Action |
|-----|---------|------|-------|--------|--------|
| 0047 | John Silva | 11:45 | Egg(2), Chicken(1) | Rs.250 | ✓ |
| 0048 | Mary Perera | 11:50 | Fish(1), Veg(1) | Rs.180 | ✓ |

3. Orders sorted by time (oldest first)

### 4.6 Processing Orders

**When Student Arrives:**

1. Student says: **"My PIN is 0047"**

2. Find PIN 0047 in queue

3. Verify:
   - Student name
   - Order items

4. Prepare food:
   - 2 eggs
   - 1 chicken piece
   - Rice
   - Vegetables

5. Student pays **cash**: Rs. 250

6. Click **✓** button

7. Order moves to **"Collected"** section

8. Hand food to student

### 4.7 Reports

**Collected Orders:**
- See all collected orders
- Filter by date
- Export to Excel/PDF

**Not Collected Orders:**
- Orders not picked up
- **Automatically updated at 11:59 PM**
- Helps track no-shows

**Analytics:**
- Daily summary (total orders, revenue)
- Popular items
- Peak ordering times
- Weekly trends

### 4.8 Daily Routine

**Morning:**
1. Login
2. Set status to **OPEN**
3. Check menu
4. Update availability

**During Meals:**
1. Monitor order queue
2. Process orders as students arrive
3. Mark collected immediately

**End of Day:**
1. Set status to **CLOSED**
2. Review reports
3. Plan tomorrow's menu

---

## 5. Administrator Guide

### 5.1 Admin Login

**Default Credentials:**
- Email: admin@kln.ac.lk
- Password: admin123

**⚠️ CHANGE PASSWORD IMMEDIATELY!**

### 5.2 Admin Dashboard

Main functions:
- 👥 User Management
- 🏢 Canteen Management
- 📊 System Reports
- ⚙️ Settings

### 5.3 Creating Staff Accounts

1. Go to **"User Management"** → **"Staff"**
2. Click **"Create New Staff"**
3. Fill details:
   - Name
   - Email
   - Username
   - Password: **admin123** (default)
   - Assign to Canteen

4. Click **"Create"**

5. **Give credentials to staff member**

**Note:** All staff accounts use password **admin123** by default. Instruct staff to change it.

### 5.4 Adding Canteens

1. Go to **"Canteen Management"**
2. Click **"Add New Canteen"**
3. Fill details:
   - Name: "Faculty of Science Canteen"
   - Location: "2nd Floor, Science Building"
   - Operating Hours:
     - Breakfast: 7:00 AM - 9:00 AM
     - Lunch: 12:00 PM - 2:00 PM
     - Dinner: 6:00 PM - 8:00 PM
   - Assign Manager (staff member)

4. Click **"Create"**

### 5.5 System Reports

View:
- Total registered students
- Total orders (daily/weekly/monthly)
- Revenue statistics
- Popular items across canteens
- Peak ordering times
- Collection rates

Export reports as PDF or Excel.

### 5.6 Managing Users

**Students:**
- View all registered students
- Search by name/ID/email
- View order history
- Deactivate accounts (if needed)
- Reset passwords

**Staff:**
- View all staff accounts
- Edit details
- Reassign to different canteen
- Reset passwords

---

## 6. FAQ

### For Students

**Q: What email do I need?**  
A: You MUST use your university email ending with **@stu.kln.ac.lk**. Other emails (Gmail, Yahoo, etc.) will not work.

**Q: I didn't get verification email?**  
A: 
1. Check spam folder
2. Wait 5-10 minutes
3. Try registering again
4. Contact support

**Q: Can I order items other than rice & curry?**  
A: No, only rice & curry can be ordered online. Other items are shown for information only.

**Q: Can I order egg AND chicken together?**  
A: Yes! Check both boxes and enter quantities:
- ☑ Egg [2]
- ☑ Chicken [1]

**Q: I forgot my PIN?**  
A: Check your email or login → Order History → View order

**Q: Can I cancel an order?**  
A: No, orders cannot be cancelled. If you don't collect, it will be marked "Not Collected" at midnight.

**Q: What if I don't collect my order?**  
A: No penalty, but please collect orders you place to reduce food waste.

### For Staff

**Q: How do I update tomorrow's menu?**  
A: Login and add/edit items. Remember: can only edit up to 1 hour before service.

**Q: We ran out of an item. What do I do?**  
A: Manage Menu → Find item → Toggle "Available" to OFF

**Q: Menu is locked, can't edit?**  
A: You're within 1 hour of service. Edit after current meal service ends.

**Q: Student lost PIN?**  
A: Search by student name/ID in order queue

### For Admins

**Q: How to reset staff password?**  
A: User Management → Staff → Select user → Reset Password

**Q: Can students create accounts for staff?**  
A: No, only admins create staff accounts

---

## 7. Troubleshooting

### Cannot Register

**Error:** "Invalid email domain"

**Solution:**
- Use @stu.kln.ac.lk email only
- Check for typos
- No spaces in email

---

### Cannot Login

**Problem:** Login fails

**Solutions:**
1. Check Caps Lock is OFF
2. Verify email is correct
3. Try "Forgot Password"
4. Clear browser cache
5. Try different browser

---

### Canteen Shows "Closed"

**Problem:** Can't order

**Solutions:**
1. Check canteen hours
2. Try different canteen
3. Wait until canteen opens
4. Contact canteen staff

---

### Order Not Showing

**Problem:** Order placed but not in staff queue

**Solutions:**
1. Refresh page
2. Check correct canteen selected
3. Verify order was successful (check email)
4. Contact admin

---

## 8. Support

### Technical Support

**Email:** support@kln.ac.lk  
**Phone:** +94 XX XXX XXXX  
**Hours:** Monday-Friday, 9:00 AM - 5:00 PM

### Administrative Support

**Email:** admin@kln.ac.lk  
**Phone:** +94 XX XXX XXXX

### Feedback

**Email:** feedback@kln.ac.lk  
**In-app:** Dashboard → Send Feedback

---

## Important Notes

### Email Domain Restriction

**⚠️ CRITICAL:** This system ONLY accepts **@stu.kln.ac.lk** emails for student registration.

**For System Administrators:**

If your university uses a different email domain, you must change it in the code:

**File to Edit:** `register.php` or `includes/StudentRegistration.php`

**Find this line:**
```php
private $allowedDomain = '@stu.kln.ac.lk';
```

**Change to your domain:**
```php
private $allowedDomain = '@youruniversity.edu';
```

**Also update:** `config.php`
```php
define('ALLOWED_EMAIL_DOMAIN', '@youruniversity.edu');
```

### Default Passwords

**⚠️ SECURITY WARNING:**

Both Admin and Staff accounts use the same default password: **admin123**

**You MUST change this immediately after installation!**

**Admin:**
- Email: admin@kln.ac.lk
- Password: admin123 → **CHANGE IT!**

**Staff:**
- Email: staff@kln.ac.lk
- Password: admin123 → **CHANGE IT!**

---

## Glossary

**PIN Number:** 4-digit code (0001-9999) for order collection

**Meal Type:** Breakfast, Lunch, or Dinner

**Order Queue:** List of pending orders

**Collection Rate:** % of orders actually collected

**Menu Lock:** 1-hour restriction before service

---

**User Manual Version:** 1.0.0  
**Last Updated:** January 2026  
**Total Pages:** 18

**END OF USER MANUAL**