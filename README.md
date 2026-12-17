# GD Presentation Scheduler

A web-based presentation scheduling and project-submission system built with native PHP and MySQL for an academic environment.

The application provides a student-facing portal for viewing published presentation dates and booking available time slots, alongside an administrator area for managing schedules, bookings and submitted project archives.

## Technology Stack

- **Backend:** Native PHP (no PHP framework)
- **Database:** MySQL / MariaDB
- **Database access:** PHP Data Objects (PDO) with prepared statements
- **Frontend:** HTML, CSS and JavaScript
- **Local development:** XAMPP (Apache and MySQL)
- **Timezone:** Asia/Colombo (Sri Lanka Standard Time)

## Features

### Student portal
- View published presentation dates in a calendar.
- Check available, booked and unavailable time slots.
- Book an available slot with group details, project name and member information.
- Upload a project ZIP archive (application limit: 100 MB).
- Receive a booking reference after a successful booking.
- View the previous, current and next presentation slots for the current Sri Lankan date.

### Administrator area
- Password-hashed administrator authentication.
- Dashboard showing booking and slot totals.
- Create presentation dates and generate consecutive time slots.
- Manage availability and published schedules.
- View booking details and group member information.
- Download submitted project ZIP archives.
- Cancel bookings and release their time slots.
- Search bookings and view date-based reports.
- Calendar view for presentation schedules.

## Project Structure

```text
GD-Presentation-Scheduler-Full/
├── admin/                  # Admin dashboard and scheduling tools
├── actions/                # Booking form processing
├── assets/
│   ├── css/                # Stylesheets
│   ├── images/             # University and faculty images
│   └── js/                 # Client-side scripts
├── database/               # Database schema
├── includes/               # Shared PHP functions and layout
├── uploads/
│   └── projects/           # Runtime project uploads (not committed)
├── config.php              # Local application/database configuration
├── index.php               # Student portal
├── booking.php             # Booking form
├── booking-success.php     # Booking confirmation
└── setup.php               # Initial administrator setup
```

## Requirements

- XAMPP with Apache and MySQL/MariaDB
- PHP with PDO MySQL, Fileinfo and Zip extensions enabled
- A modern web browser

## Installation (XAMPP)

1. Clone the repository into `C:\xampp\htdocs\`:
   ```powershell
   cd C:\xampp\htdocs
   git clone https://github.com/RavinduNagahapitiya/GD-Presentation-Scheduler.git
   ```

2. The application files are in `GD-Presentation-Scheduler-Full`. Open that folder as your project directory, or move its contents directly into your desired web root folder.

3. Start **Apache** and **MySQL** from the XAMPP Control Panel.

4. Open phpMyAdmin at `http://localhost/phpmyadmin` and import:
   `database/gd_presentation_scheduler.sql`

5. Review `config.php` and set the database host, database name, username and password for your local environment. The default values in the supplied configuration are intended for a standard local XAMPP setup; change them for your own environment.

6. Open the project in your browser and visit `setup.php` to create the first administrator account. Use a unique password of at least 10 characters.

7. **Delete `setup.php` from the server immediately after creating the administrator account.** The page disables itself once an admin exists, but it should not remain deployed.

8. Open the student portal at `index.php` and the administrator sign-in page at `admin/login.php`.

## PHP Upload Configuration

The application accepts project ZIP files up to 100 MB. In your local PHP `php.ini`, set suitable values, for example:

```ini
upload_max_filesize = 100M
post_max_size = 110M
```

Restart Apache after changing `php.ini`. Ensure the application can write to `uploads/projects/`.

## Security and Deployment Notes

- Do not commit real database credentials, passwords, private student records or submitted project archives.
- The repository intentionally excludes the old seeded-admin SQL helper because it contained a default administrator credential. Create the first admin through the one-time `setup.php` page with a new, unique password.
- Keep `uploads/projects/` contents out of version control. These are runtime submissions, not source files.
- Remove `setup.php` from the deployed server after initial administrator creation.
- For production, use HTTPS, least-privilege database credentials, secure session-cookie settings, and store uploaded files outside the public web root where possible.
- Test on the target PHP and MySQL/MariaDB versions before using the system with real student submissions.
- The current project does not include email notifications or real university identity verification.

## Database

The schema is provided in `database/gd_presentation_scheduler.sql`. It creates tables for administrators, presentation dates, time slots, bookings and group members.

## Author

**Ravindu Piumal Nagahapitiya**

GitHub: [@RavinduNagahapitiya](https://github.com/RavinduNagahapitiya)

## Project

[GD Presentation Scheduler – GitHub Repository](https://github.com/RavinduNagahapitiya/GD-Presentation-Scheduler)
