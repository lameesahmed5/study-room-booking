# Study Room Booking Website

A website where university students book study rooms by the hour. Students see the free hours instantly and can cancel a booking with one click. The interface is in Arabic.

![Booking page showing free and booked hours](docs/screenshots/book.png)

**My role:** Team leader, responsible for booking and AJAX. I organized the team's work and built the home page, the booking page and its rules, the "My Bookings" page, and the two AJAX endpoints that load free hours and cancel bookings.

## Features

| User | What they can do |
| :--- | :--- |
| **Visitor** | Browse rooms, create an account, log in |
| **Student** | Pick a room and date, book a free hour, view and cancel their bookings |
| **Admin** | Add, edit, and delete rooms, and view all bookings |

## Booking rules

- **No past dates.** Checked in the date field and again in PHP.
- **No double booking.** Checked in PHP, with a `UNIQUE` constraint in the database as a final guard.

## Security

- Passwords are stored as hashes with `password_hash()`
- Queries that take user input use PDO prepared statements
- Text entered by users is escaped before it is displayed
- Students can only cancel their own bookings

## Tech stack

PHP 8, MySQL, JavaScript (Fetch API), HTML5, CSS3

## Database

Three tables: `users`, `rooms`, and `bookings`. Each booking links one user to one room through foreign keys, and deleting a user or room also deletes its bookings.

## Running it with XAMPP

1. Copy this folder into `htdocs` and name it `study-rooms`.
2. Start Apache and MySQL.
3. In phpMyAdmin, import `database/study_rooms.sql`. **This replaces any existing tables with the same names in a `study_rooms` database.**
4. Open `http://localhost/study-rooms/`.

Demo accounts, for local use only:

| Role | Email | Password |
| :--- | :--- | :--- |
| Admin | `admin@example.com` | `Admin@123` |
| Student | `sara@example.com` | `Student@123` |

## Screenshots

| Home | My bookings |
| :---: | :---: |
| ![Home page](docs/screenshots/home.png) | ![My bookings page](docs/screenshots/my-bookings.png) |

**Admin dashboard**

![Admin dashboard](docs/screenshots/admin.png)

## More

[Project report](docs/report.pdf) and [presentation](docs/presentation.pptx)

## Team

Team of three. Web Application Development (CS486), Princess Nourah bint Abdulrahman University, 2026.
