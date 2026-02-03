# Bird Flight Management System (Bird FMS)

A simple PHP-based flight management system with *admin CRUD operations* for flights, airlines, and airports + public flight searching and booking access for travelers across Nepal.

Admin credentials are *hardcoded*, while travelers can register their own accounts.

---

## Login Credentials

*Admin Account*  
Username: admin  
Password: admin123

(Travelers can use the **Register** feature to create their own accounts for booking flights.)

---

## Features Implemented

### General / Public Features
- **Browse & Search Flights**: Search for available flights by departure, destination, and date.
- **AJAX Live Suggestions**: Real-time airport suggestions as you type in the search fields.
- **User Registration & Login**: Secure account creation for travelers to manage their bookings.
- **Flight Booking**: Book tickets for scheduled flights with a simple interface.
- **My Bookings**: View personal booking history and current ticket status.
- **Profile Management**: Update personal account details.
- **Responsive Design**: Clean and functional layout for different screen sizes.

### Admin Features (after login)
- **Admin Dashboard**: Real-time statistics showing the total number of flights, airports, airlines, and bookings.
- **Flight Management (CRUD)**:
  - Add/Schedule new flights.
  - Edit existing flight details.
  - Delete flights with confirmation.
- **Airport Management**: Manage the list of operational airports (View-only for some roles, full CRUD for others).
- **Airline Management**: Manage participating airlines in the system.
- **Booking Monitoring**: View and track all user bookings made through the platform.

### Technical Features
- **PDO with Prepared Statements**: Robust protection against SQL injection.
- **XSS Protection**: Inputs are cleaned using a custom `sanitize()` function and `htmlspecialchars()`.
- **Session-based Authentication**: Secure login sessions with role-based access control (Admin vs. User).
- **AJAX Integration**: Powering the search bar for a smoother, faster user experience.
- **Clean Separation of Concerns**: Modular code structure with dedicated includes for functions, db connection, and UI components.

---

## Project Structure (main files)
fms/
│
├── admin/
│ ├── airlines.php
│ ├── airports.php
│ ├── bookings.php
│ ├── flights.php
│ └── index.php
│
├── assets/ 
│ ├── css/
│ └── js/
│ └── script.js
│
├── config/ 
│ └── db.php 
│
├── includes/ 
│ ├── header.php
│ ├── footer.php
│ └── functions.php
│
├── public/ 
│ ├── add_flight.php
│ ├── ajax_search_airports.php
│ ├── autocomplete.php
│ ├── book_flight.php
│ ├── book.php
│ ├── dashboard.php
│ ├── delete_flight.php
│ ├── edit_flight.php
│ ├── fix_admin.php
│ ├── index.php
│ ├── login.php
│ ├── logout.php
│ ├── my_bookings.php
│ ├── profile.php
│ ├── search.php
│ └── search_bookings.php
│
└── README.md

## Security Measures

- **PDO Prepared Statements**: Used for all database queries involving user input.
- **HTML Escaping**: All output is escaped to prevent Cross-Site Scripting (XSS).
- **Role-based Access**: Admin routes are protected with `requireAdmin()` check.
- **Input Sanitization**: Global `sanitize()` function applied to POST and GET data.
- **Confirmation Dialogs**: JavaScript-based confirmation before deleting records.

---

## Validation

*Server-side*
- Required fields validation for all forms.
- Flight date validation (prevents booking past dates).
- Check for existing usernames during registration.
- Role verification before granting admin access.

---

## User Interface Highlights

- **Hero Section**: Welcoming landing page with featured destinations.
- **Card-based Grid**: Clean display of flight details and admin stats.
- **Interactive Search**: Real-time autocomplete for airport selection.
- **Flash Messages**: Instant feedback for successful actions or errors (e.g., "Welcome back, Admin").
- **Minimalist Styling**: Focus on usability with a modern, clear aesthetic.

---

## Limitations / Possible Improvements

- Hardcoded admin password (should be moved to database in production).
- No integrated payment gateway (booking only, no payment processing).
- Basic seat management (no specific seat selection on a plane map).
- Limited filtering on the "My Bookings" page.
- No automated email notifications for bookings.

---

## Conclusion

This Flight Management System demonstrates a solid foundation for handling complex relationships between flights, airports, and users. It showcases best practices in:

- Secure database interactions with **PDO**.
- Improving User Experience with **AJAX**.
- Implementing **Role-Based Access Control (RBAC)**.
- Organizing code into a maintainable, modular structure.

---
