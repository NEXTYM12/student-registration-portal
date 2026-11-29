# Student Registration & Admission Portal

A PHP and MySQL course project with a landing page, student registration, searchable dashboard, individual student profiles, and saved admission-status updates.

## Features
- Registration form with all fields in the course brief and profile image upload.
- Nigerian state and LGA dropdown populated from local JSON.
- Server-side validation, prepared SQL statements, CSRF protection, and image MIME/size checks.
- Dashboard search by full name and filters for admission status, gender, and JAMB score range.
- Individual profile page with all submitted information and photo.
- Admission checkbox saves Admitted or Undecided to MySQL.
- Responsive layout and navigation links between pages.

## Requirements
PHP 8+, MySQL/MariaDB, Apache, PDO MySQL and Fileinfo PHP extensions. XAMPP is suitable.

## Run with XAMPP
1. Copy this folder into XAMPP's htdocs directory.
2. Start Apache and MySQL.
3. Open phpMyAdmin at http://localhost/phpmyadmin.
4. Import database/student_portal.sql.
5. Check config/database.php. Defaults: host 127.0.0.1, database student_portal, user root, empty password.
6. Ensure uploads/ is writable by Apache.
7. Visit http://localhost/student-registration-portal/.

Environment variables DB_HOST, DB_NAME, DB_USER and DB_PASS can override database settings.

## Location dataset
The form reads data/states-lga.json locally. The bundled data is adapted from temikeezy/nigeria-geojson-data (MIT): https://github.com/temikeezy/nigeria-geojson-data. The Google Drive JSON supplied in the course brief could not be downloaded in this environment, so a compatible local fallback is included. Replace the file with the lecturer's exact dataset if its structure differs.

## Testing checklist
1. Open landing page and follow registration link.
2. Submit a valid student record with JPG/PNG/WebP image.
3. Confirm success message appears at top of form.
4. Confirm record appears on dashboard.
5. Search by part of a student's name.
6. Filter by status, gender and JAMB score range, alone or together.
7. Open View and check all fields and profile image.
8. Toggle admission checkbox and save.
9. Return to dashboard and confirm status changed.
10. Try invalid email, JAMB score and image uploads.

## Deployment warning
This is an educational demonstration. Before using real student data online, add administrator authentication and role-based access, HTTPS, privacy notices, secure production secrets and a protected uploads directory. Do not publish real student records in a public repository.
