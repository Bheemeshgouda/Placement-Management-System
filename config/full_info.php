placement-management-system/
│
├── config/
│   └── db_connect.php   (Database connection file)
│
├── admin/
│   ├── dashboard.php
│   ├── add_faculty.php
│   ├── manage_faculty.php
│   ├── add_subject.php
│   ├── manage_subjects.php
│   ├── add_company.php
│   ├── manage_companies.php
│   ├── manage_students.php
│   ├── manage_applications.php
│   └── update_application_status.php
│
├── student/
│   ├── register.php
│   ├── login.php
│   ├── dashboard.php
│   ├── profile.php
│   ├── view_jobs.php
│   ├── apply_job.php
│   └── application_status.php
│
├── uploads/
│   └── resumes/   (Students' uploaded resumes)
│
├── assets/
│   ├── css/
│   ├── js/
│   └── images/
│
├── index.php  (Home Page)
├── login_admin.php
├── logout.php
└── README.md (optional for documentation)



📌 Core Modules
1. Student Module
Register with:

Name, Email, Password, Roll Number, Department, CGPA, Phone, Resume upload (PDF)

Login with Email and Password

View Profile (update basic details except Roll Number)

View available Jobs (only those jobs where CGPA >= required CGPA)

Apply for Jobs

View application status (Pending / Selected / Rejected)

View Companies they have applied for

Notifications (when selected/rejected)

2. Admin Module
Login (secure, only admin credentials)

Faculty Management:

Add, Edit, Delete Faculty

Assign Faculty to Departments

Subjects Management:

Add subjects for departments

Company Management:

Add Companies (Company Name, Role, Package, Minimum CGPA, Last date to apply, Job description)

View, Edit, Delete Companies

Student Management:

View list of Students

Update Student Status (Selected/Rejected)

View Student applications

Job Applications Management:

View all Applications

Shortlist/Reject Students

Dashboard:

Quick stats: No. of Students, Companies, Applications, Selections




Extra Features (Optional but will impress)
Resume Upload/Download (PDFs)

Email notifications on selection (using PHPMailer)

Filtering Jobs by Department/CGPA

Pagination in job listings

Sorting/filtering students

Export student applications to Excel/CSV

Secure Passwords (Hashing using PHP password_hash() and password_verify())



📌 Important Database Tables

Table	Fields
students	id, name, roll_no, department, email, password, cgpa, phone, resume_path
faculty	id, name, department, email, phone
subjects	id, subject_name, department_id
companies	id, name, role, package, min_cgpa, last_date, description
applications	id, student_id, company_id, application_date, status (pending/selected/rejected)
admin	id, username, password


📌 Step-by-Step Guide to Complete
Set Up Database

Create tables based on the schema above.

Create Registration & Login

Student Registration Form

Student Login Form

Admin Login Form

Student Dashboard

Profile Page

View Jobs Page (Filter based on CGPA automatically)

Apply for Jobs

View Application Status

Admin Dashboard

Add/Edit Faculty

Add/Edit Subjects

Add/Edit Companies

View Students

Manage Applications (Update selected/rejected)

Testing

Test student login, job filtering by CGPA, admin updating selection status

Security

Validate inputs (prevent SQL Injection)

Use password hashing

Session management

Extras

Resume upload/download

Email alerts (if you have time)



Entities and Attributes:

students (student_id, name, roll_no, department, email, password, cgpa, phone, resume_path)

faculty (faculty_id, name, department, email, phone)

subjects (subject_id, subject_name, department)

companies (company_id, company_name, role, package, min_cgpa, last_date, description)

applications (application_id, student_id, company_id, application_date, status)

admin (admin_id, username,department, password)








applications table :application_id	student_id	company_id	application_status	applied_on                     
 companeis table:company_id	company_name	role	package	min_cgpa	last_date	
students table : s_id
name
email
password
student_id
department
cgpa
phone
resume_path
created_at 