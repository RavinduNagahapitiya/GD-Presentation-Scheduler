GD PRESENTATION SCHEDULER - FULL NATIVE PHP PROJECT

Technology:
- Core PHP (no Laravel or PHP framework)
- MySQL / MariaDB
- PDO prepared statements
- HTML, CSS, JavaScript
- University of Peradeniya logo supplied by the user
- Timezone: Asia/Colombo (Sri Lanka Standard Time, UTC+05:30)

INSTALLATION WITH XAMPP
1. Extract this folder into C:\xampp\htdocs\
   Example: C:\xampp\htdocs\GD-Presentation-Scheduler-Full\
2. Start Apache and MySQL from XAMPP Control Panel.
3. Open phpMyAdmin: http://localhost/phpmyadmin
4. Import database/gd_presentation_scheduler.sql
   The SQL creates the gd_presentation_scheduler database and tables.
5. Open config.php and confirm DB_HOST, DB_NAME, DB_USER and DB_PASS.
   Default XAMPP settings are host 127.0.0.1, database gd_presentation_scheduler,
   user root and blank password.
6. Open:
   http://localhost/GD-Presentation-Scheduler-Full/setup.php
7. Create the first administrator account. Use a strong password of at least 10 characters.
8. DELETE setup.php from the project folder after creating the administrator.
9. Student portal:
   http://localhost/GD-Presentation-Scheduler-Full/
10. Admin login:
   http://localhost/GD-Presentation-Scheduler-Full/admin/login.php

FEATURES
Student:
- View published presentation dates in a calendar.
- Select a date and inspect available, booked and unavailable slots.
- Book an available slot with group number, project name, group member names and university IDs.
- Upload one ZIP project folder (100 MB application limit).
- Receive a booking reference after successful booking.
- View live previous/current/next slot for the current Sri Lankan date.

Admin:
- Secure password-hashed admin login.
- Dashboard with booking and slot totals.
- Create presentation dates and generate consecutive slots (15, 20, 30, 45 or 60 minutes).
- Default example: 08:00 to 17:00 in 30-minute intervals creates 18 slots.
- Calendar view and per-date slot management.
- Mark unbooked slots unavailable or available.
- View booking details and member list.
- Download submitted project ZIP files.
- Cancel a booking and release its slot.
- Search bookings and view date-wise reports.

IMPORTANT SECURITY / DEPLOYMENT NOTES
- This is a functional starting project, but it should be tested on the target XAMPP/PHP/MySQL versions before real student use.
- Configure PHP upload_max_filesize and post_max_size to at least 100M in php.ini (post_max_size should be slightly higher, e.g. 110M), then restart Apache.
- Ensure uploads/projects is writable by the web server.
- The app validates extension, MIME type and ZIP structure, uses randomized stored filenames and serves downloads only through the admin download endpoint.
- For stronger production security, move uploads outside the public web root, enforce HTTPS, configure secure session cookie flags, set least-privilege MySQL credentials and add university-approved authentication/access rules.
- Students do not need accounts in this version. A group is prevented from booking an occupied slot; admin can cancel and release a booking.
- Admin date schedules are published immediately.
- No email notifications or real university identity verification are included.


ADMIN ACCOUNT SQL (IF setup.php HAS BEEN DELETED)
1. Open phpMyAdmin and select the gd_presentation_scheduler database.
2. Open the SQL tab.
3. Copy and run the contents of database/create-admin.sql.
4. Sign in at /admin/login.php using:
   Username: ravindu@123
   Password: jz9llhn1
5. Change this password to a longer, unique password as soon as possible.
