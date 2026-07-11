HireMate — Job Portal Management System
======================================

Technology:
- PHP
- MySQL / MariaDB
- HTML, CSS, Bootstrap 5
- JavaScript

Installation in XAMPP:
1. Copy the hiremate folder into: C:\xampp\htdocs\
2. Start Apache and MySQL from XAMPP Control Panel.
3. Open phpMyAdmin.
4. Import database.sql file.
5. Open project in browser:
   http://localhost/hiremate/

Database Name:
hiremate_db

Default Admin Login:
Username: admin
Password: admin123

Main Panels:
- Admin: http://localhost/hiremate/admin/login.php
- Employer: http://localhost/hiremate/employer/login.php
- Candidate: http://localhost/hiremate/candidate/login.php

Important Flow:
1. Employer registers and posts job.
2. Admin approves employer and job.
3. Candidate registers, searches job, and applies.
4. Employer views application and shortlists/rejects candidate.

Note:
If your XAMPP password is different, update database details in:
config/db.php
