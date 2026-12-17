# RoamNRest — File Guide

What each file in the project does. Maintained by Raiyan.
Update this list whenever a file is added or renamed.

## Documents (project root)
- README.md — project introduction, roles, features, team responsibilities
- SETUP.md — how to install and run the project on XAMPP
- FILES.md — this file guide
- TESTING.md — test cases, results and honest limits of the checks

## Planning documents (docs folder)
- docs/seed-content.md — sample cities, routes, hotels and prices for seeding
- docs/ERD.png — entity relationship diagram (image)
- docs/RoamNRest-ERD.drawio — editable ER diagram source
- docs/profile-page-plan.md — profile fields, editing rules, messages
- docs/provider-form-plan.md — provider form fields and approval flow
- docs/home-help-content.md — home page text, FAQ and support form plan
- docs/registration-validation-plan.md — registration and login messages
- docs/notification-page-plan.md — notification types and messages
- docs/test-log.md — dated record of checks performed and bug log

## Current front-end pages
- login.html — traveller/provider login page
- register.html — traveller registration page
- dashboard.html — dashboard page
- transport.html — transport search page
- hotels.html — hotel search page
- profile.html — user profile page
- provider.html — provider application page
- help.html — help and support page
- app.js — shared JavaScript (form validation, filters)
- style.css — shared styles for all pages
- img/ — logo and favicon images

## Planned structure (being built)
- config.php — database connection and shared settings
- controller/ — form handling and page logic
- model/ — database queries
- view/ — page templates, shared header and footer
- api/ — JSON endpoints for AJAX search and live overview
- assets/ — CSS and JavaScript files
- database/roamnrest_db.sql — database schema and sample data

Files move from "planned" to their real sections as the team
builds them.