DR WEB CBT Pro

A Real-Time Computer Based Test (CBT) Examination Portal
Designed & Developed by: DR WEB INSTITUTE


---

📘 Project Overview

DR WEB CBT Pro is a modern, app-standard Computer Based Test (CBT) system designed for schools, colleges, training institutes, and examination bodies. The platform supports real-time examinations with countdown timers, automatic submission, instant auto-marking, and downloadable results.

The system is built to run on XAMPP (PHP + MySQL) and uses React (via CDN) on the frontend for a smooth, app-like user experience. It is fully prepared for future mobile app conversion using WebView or React Native.


---

🎯 Key Objectives

Replace paper-based examinations

Prevent examination malpractice

Ensure accurate and instant marking

Provide downloadable results for administrators

Offer a scalable foundation for mobile app deployment



---

🎨 UI / UX Design Standard

Color Scheme

Blue – Primary interface and headers

White – Background and cards

Orange – Action buttons, highlights


Layout Structure

Header (logo, navigation, timer)

Sidebar (dashboard navigation)

Main content area

Footer (branding & copyright)


Design Philosophy

App-standard look and feel

Responsive and mobile-friendly

Clean typography and card-based layout



---

🧱 Technology Stack

Frontend

HTML5

Inline CSS + reusable style blocks

JavaScript (exam logic, timer)

React (CDN) for dashboards and CBT interface


Backend

PHP (server-side logic)

MySQL (database)

Runs on XAMPP (Apache & MySQL)


Export & Files

CSV / Excel result export

Printable result views



---

👥 User Roles & Features

🔐 Admin

Register / Login / Logout

Create and manage:

Classes

Subjects

Exams

Exam duration


Upload and manage questions

View all student results

Export results to CSV / Excel

Control exam attempts


🧑‍🏫 Examiner / Teacher

Login securely

Upload exam questions (MCQ)

Set marks per question

Select correct answers

Assign questions to exams


👨‍🎓 Student

Login securely

View available exams

Take exams with live countdown timer

Auto-submit when time expires

View personal exam results



---

⏱️ CBT Core Features

Real-time countdown timer

Automatic submission when time elapses

Automatic marking based on correct answers

Prevention of multiple exam attempts

Secure session-based exam handling



---

🗄️ Database Structure (Summary)

users – admin, examiner, student accounts

classes – academic classes

subjects – subjects per class

exams – exam setup and duration

questions – MCQ questions and answers

student_answers – captured answers

results – final scores and history


Designed for scalability and mobile app integration.


---

📁 Project Folder Structure

drweb-cbt-pro/
│
├── admin/
│   ├── dashboard.php
│   ├── classes.php
│   ├── subjects.php
│   ├── exams.php
│   ├── questions.php
│   ├── results.php
│   └── export_results.php
│
├── examiner/
│   └── dashboard.php
│
├── student/
│   ├── dashboard.php
│   ├── exams.php
│   ├── take_exam.php
│   ├── submit_exam.php
│   └── results.php
│
├── auth/
│   ├── login.php
│   ├── register.php
│   └── logout.php
│
├── react/
│   ├── app.js
│   └── exam.js
│
├── api/
│   └── get_questions.php
│
├── assets/
│   ├── css/
│   ├── js/
│   └── images/
│
├── db/
│   └── db.php
│
├── index.php
└── README.md


---

⚙️ Setup & Installation (Exact Steps)

1️⃣ Install XAMPP

Download and install XAMPP

Start Apache and MySQL


2️⃣ Project Setup

Create folder:


C:\xampp\htdocs\drweb-cbt-pro\

Copy all project files into the folder


3️⃣ Database Setup

Open browser and go to:


http://localhost/phpmyadmin

Create database:


drweb_cbt_pro

Import or run all SQL scripts provided in the project


4️⃣ Configure Database

Open:


db/db.php

Confirm database credentials:


$mysqli = new mysqli("localhost","root","","drweb_cbt_pro");

5️⃣ Run the Project

Open browser:


http://localhost/drweb-cbt-pro/

Register admin, examiner, and student accounts

Begin creating exams and taking tests



---

📊 Result Export

Admin can export all results as:

CSV

Excel-compatible file


Suitable for school records and reporting



---

📱 App Conversion Readiness

This system is designed for easy conversion to:

Android app (WebView)

iOS app

React Native frontend


Backend APIs and React components are already structured for this upgrade.


---

🔐 Security Notes

Passwords are hashed using password_hash()

Session-based authentication

Prevents multiple exam attempts


> ⚠️ For production use:



Enable HTTPS

Strengthen server security

Add input validation and rate limiting



---

🚀 Future Enhancements

CBT question randomization

Question image support

PDF result printing

Student ranking & analytics

Email notifications

Mobile app deployment



---

📄 License

This project is for educational and demonstration purposes.

Commercial deployment should include additional security and compliance checks.


---

👨‍💻 Author

DR WEB INSTITUTE
Training • Software Development • Digital Solutions

> Built with passion to empower modern education 🚀