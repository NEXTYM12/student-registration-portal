# Student Registration & Admission Portal

A PHP 8 and MySQL web application for collecting student registration details, reviewing records, and recording admission decisions.

## Implemented requirements

- Landing page with links to registration and dashboard.
- Registration form for profile image, first/middle/last name, email, date of birth, gender, phone, residential address, state of origin, local government area, next of kin, and JAMB score.
- State and LGA dropdowns populated from the supplied local JSON dataset.
- Server-side validation and database persistence using PDO prepared statements.
- Success and validation messages on the registration page.
- Dashboard table showing student name, gender, JAMB score, and admission status.
- Search by student name and combined filters for admission status, gender, and JAMB score range.
- Individual student profile showing all submitted details and the uploaded profile image.
- Admission checkbox that saves either Admitted or Undecided to MySQL.
- Navigation links between the landing page, registration form, dashboard, and profile.
- Responsive layout for desktop and mobile screens.

## Technology

- PHP 8+
- MySQL or MariaDB
- HTML5, CSS3, and vanilla JavaScript
- PDO MySQL and PHP Fileinfo extensions

## Run locally with XAMPP

1. Install and open XAMPP.
2. Copy the project folder into `C:\xampp\htdocs\student-registration-portal`.
3. Start **Apache** and **MySQL** from the XAMPP Control Panel.
4. Open `http://localhost/phpmyadmin`.
5. Select **Import**, choose `database/student_portal.sql`, and run the import.
6. Open `config/database.php`. The default local settings are host `127.0.0.1`, database `student_portal`, username `root`, and an empty password. Change them if your MySQL setup is different.
7. Confirm that the `uploads` folder exists and is writable by Apache.
8. Open `http://localhost/student-registration-portal/`.

You can override database settings with the environment variables `DB_HOST`, `DB_NAME`, `DB_USER`, and `DB_PASS`.

## Location data

The form loads `data/states-localgovts.json`. The file contains 37 state/FCT entries and 774 local government areas. The browser uses it to populate the two dropdowns, and PHP checks the submitted state/LGA pair again on the server. The form does not depend on an external location API.

## Functional test checklist

Use a test record and a sample image; do not commit real student personal information or uploaded photos to GitHub.

1. Open the landing page and follow **Start registration**.
2. Confirm the state dropdown loads and selecting a state populates only its LGAs.
3. Submit a valid record with a JPG, PNG, or WebP image no larger than 3 MB.
4. Confirm the success message appears and the form returns to a clean state.
5. Open the dashboard and confirm the new record appears with **Undecided** status.
6. Search using part of the student's name.
7. Test the admission-status filter, gender filter, minimum score, and maximum score separately and together.
8. Open **View record** and confirm every submitted field and the image are displayed.
9. Check **Mark as admitted**, save, and confirm the status changes on both the profile and dashboard.
10. Uncheck it, save again, and confirm the status returns to **Undecided**.
11. Test invalid email, future date of birth, invalid state/LGA pair, JAMB score below 0 or above 400, unsupported image type, and image larger than 3 MB.
12. Try registering the same email twice; the second submission should be rejected.

## Automated checks

GitHub Actions runs PHP syntax checks, validates the JSON syntax and its expected 37/774 dataset totals, and checks that the required application files exist whenever code is pushed to `main` or a pull request targets `main`.

These checks do not replace the local PHP/MySQL functional checklist above.

## Security and deployment notes

This is a classroom project, not a production admissions platform. Before using real student data online, add administrator authentication and role-based permissions, HTTPS, secure production secrets, backups, privacy notices, and access controls for student records and uploaded files. Do not publish real student data in this public repository.

## Project structure

```
student-registration-portal/
├── assets/
│   ├── css/style.css
│   └── js/app.js
├── config/database.php
├── database/student_portal.sql
├── data/states-localgovts.json
├── includes/
│   ├── bootstrap.php
│   ├── header.php
│   └── footer.php
├── uploads/
├── .github/workflows/project-checks.yml
├── dashboard.php
├── index.php
├── register.php
└── view.php
```
