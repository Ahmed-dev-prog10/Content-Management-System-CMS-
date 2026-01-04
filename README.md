# Content Management System (CMS) - Blog Website

A **standalone Blog CMS** built with Core PHP, MySQL, HTML, CSS, and JavaScript.  
This system allows users to submit articles that are **reviewed and approved by an Admin** before being published, ensuring high-quality content.

---

## 🚀 Project Overview

This project is a full-featured **Content Management System** for blogging.  
Key highlights:
- Users can submit articles for review
- Admins can approve, reject, or edit submissions
- Role-based access (Users vs Admin)
- Clean dashboard for Admin content management
- Ideal for portfolio demonstration of backend and frontend skills

---

## 👥 User Roles & Features

### 👤 User
- Register and login
- Submit articles/blog posts
- Edit own submissions
- View status of submitted posts (Pending, Approved, Rejected)
- User profile management

### 🛠️ Admin
- Admin dashboard
- Review, approve, or reject posts
- Edit or delete any article
- Manage users
- Moderate content before publishing

> 🔒 Admin access is demonstrated via a video walkthrough for security purposes.

---

## 🎥 Video Demo
A full demo video is included in the portfolio showing:
- User submitting a post
- Admin reviewing and approving/rejecting
- Published articles visible to users

---

## 🧰 Technologies & Libraries Used

### Backend
- PHP (Core PHP)
- MySQL

### Frontend
- HTML5
- CSS3
- JavaScript

### Libraries & Plugins
- Bootstrap
- SweetAlert
- AOS (Animate On Scroll)

---

## 📁 Project Structure

cms-blog/
│
├── admin/
│ ├── css/
│ ├── js/
│ └── admin dashboard files
│
├── user/
│ ├── create-post.php
│ ├── edit-post.php
│ └── post history
│
├── css/ # shared styles
├── js/ # shared scripts
├── assets/
├── index.php
................

### 📌 Structure Notes
- Admin dashboard has **separate CSS & JS files**
- Users use the **shared CSS & JS files**
- All posts require **admin approval** before publication
- Not based on any framework (Core PHP), but organized cleanly for clarity

---

## ⚙️ Running the Project
- Runs on **Localhost** using XAMPP or similar
- Uses a MySQL database (not included)
- Designed for **portfolio showcase purposes**

---

## 👨‍💻 Author
**Ahmed Mahmoud Helal**

---

## ⭐ Portfolio Purpose
This project demonstrates:
- CMS workflows with admin moderation
- Role-based dashboards
- User content management
- Practical PHP/MySQL backend implementation
- Integration of frontend libraries (Bootstrap, SweetAlert, AOS)
