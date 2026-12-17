# RoamNRest — Setup Guide

Follow these steps to run RoamNRest on your own computer.

## What you need
- XAMPP (Apache + MySQL + PHP)
- A web browser
- Git (only if you want to clone instead of downloading a ZIP)

## Step 1 — Start XAMPP
1. Open the XAMPP Control Panel.
2. Click Start for Apache and MySQL.
3. Both must turn green. If Apache does not start, another program
   may be using port 80 — close it and try again.

## Step 2 — Get the project files
Option A (Git):
```
cd C:\xampp\htdocs
git clone https://github.com/ahmedsharjil24/RoamNRest-A-Trip-Stay-Booking-Platform.git roamnrest
```
Option B (ZIP): download the ZIP from GitHub, extract it, and rename
the folder to `roamnrest` inside `C:\xampp\htdocs`.

## Step 3 — Import the database
1. Open http://localhost/phpmyadmin
2. Click Import, choose `database/roamnrest_db.sql` from the project
   folder, and click Go.
   (The SQL file will be added during development. Until then, only
   the front-end pages open.)
3. A database named `roamnrest_db` should appear on the left.

## Step 4 — Open the website
Open http://localhost/roamnrest/ in your browser.

## Demo accounts
To be filled in after the database is ready.

| Role | Email | Password |
|---|---|---|
| Admin | | |
| Approved provider | | |
| Pending provider | | |
| Traveller | | |

## Common problems
- "This site can't be reached": Apache is not running. Start it
  in the XAMPP Control Panel.
- Page opens but shows errors about the database: MySQL is not
  running, or the SQL file was not imported yet.
- Old page keeps showing after a change: press Ctrl+F5 to reload
  without cache.
- Git push asks for a password and fails: GitHub does not accept
  account passwords for Git. Sign in through the browser window
  that Git opens.