# RoamNRest — A Trip & Stay Booking Platform

RoamNRest is a web application for booking transport tickets and hotel
rooms in Bangladesh from one place. Travellers can search routes and
hotels, book seats and rooms, and manage their bookings. Providers
(transport companies and hotels) can offer their services after admin
approval, and the admin manages users, providers and bookings.

This is a Web Technologies course group project.

## User roles
- **Traveller** — registers, searches transport and hotels, books
  tickets and rooms, cancels bookings, sends support messages.
- **Provider** — applies through the provider form, waits for admin
  approval, then adds transport schedules or hotels and rooms.
- **Admin** — approves or rejects providers, manages users and
  services, watches bookings and payments.

## Main features
- Registration, login and profile with masked NID
- Provider application with admin approval
- Transport search and seat booking (up to 4 seats)
- Hotel search and room booking with date-based availability
- Booking cancellation with payment/refund records
- Support tickets with replies
- Notifications and an admin overview that updates live

## Technology
- PHP and MySQL (XAMPP)
- HTML, CSS and JavaScript
- AJAX and JSON for search and live updates

## How to run
1. Install XAMPP and start Apache and MySQL.
2. Clone this repository into the `htdocs` folder as `roamnrest`.
3. Import `database/roamnrest_db.sql` in phpMyAdmin.
   (Database file will be added during development.)
4. Open `http://localhost/roamnrest/` in the browser.

## Demo accounts
To be added after the database is ready:
admin, approved provider, pending provider and traveller accounts.

## Not included
- Real online payment (bKash/card/bank) — payments are recorded
  manually in the system only.
- OTP verification, maps, chatbot and PDF tickets.
- Live hosting — the project runs on localhost for the demo.

## Team responsibilities
- **Sharjil** — project structure, login/session, admin panel, integration
- **Arnob** — database, transport and hotel search, booking
- **Rakib** — dashboards, booking lists, payments, notifications
- **Raiyan** — profile page, provider form, help/support pages,
  documentation, testing and demo presentation

## Planning documents
See the `docs` folder: seed content list, ER diagram, profile page
plan, provider form plan and test log.