# RoamNRest — Testing

Maintained by: Raiyan
Dated check-by-check record: docs/test-log.md

## Checks already performed (17 December 2026)
- XAMPP Apache and MySQL start and turn green — Pass
- http://localhost and phpMyAdmin open — Pass
- Repository clones into C:\xampp\htdocs\roamnrest — Pass
- Login, profile and provider pages open in the browser — Pass
- Git branch, commit and push to GitHub work — Pass

## Acceptance test cases
Run each case on localhost after the feature is built.
Write the actual result and Pass/Fail after running.

| ID | Test case | Expected result | Actual | Result |
|---|---|---|---|---|
| TC-01 | Register with valid data | Account created, can log in | | Not run yet |
| TC-02 | Register with an email already used | Rejected with message | | Not run yet |
| TC-03 | Register with phone not starting 01 | Rejected with message | | Not run yet |
| TC-04 | Register with NID of wrong length | Rejected with message | | Not run yet |
| TC-05 | Register with age under 18 | Rejected with message | | Not run yet |
| TC-06 | Register with JavaScript disabled | Server still rejects bad data | | Not run yet |
| TC-07 | Log in with wrong password | "Invalid email or password" | | Not run yet |
| TC-08 | Pending provider tries to log in | Waiting-for-approval message | | Not run yet |
| TC-09 | Admin approves provider, provider logs in | Login succeeds | | Not run yet |
| TC-10 | Admin blocks a user, user opens a page | Access denied | | Not run yet |
| TC-11 | Profile shows real data, NID masked | Only last 4 digits visible | | Not run yet |
| TC-12 | Change password with wrong current password | Rejected with message | | Not run yet |
| TC-13 | Search transport by route and date | Matching journeys listed | | Not run yet |
| TC-14 | Book 1 seat | Booking code and price shown | | Not run yet |
| TC-15 | Book 4 seats together | All 4 seats in one booking | | Not run yet |
| TC-16 | Try to book a blocked seat | Seat cannot be selected | | Not run yet |
| TC-17 | Two users book the same seat at once | Only one succeeds | | Not run yet |
| TC-18 | Provider tries to block a confirmed seat | Rejected | | Not run yet |
| TC-19 | Search hotels by city and dates | Available rooms listed | | Not run yet |
| TC-20 | Book the last room, search same dates again | Room no longer available | | Not run yet |
| TC-21 | Book a room starting on another guest's check-out day | Booking succeeds | | Not run yet |
| TC-22 | Cancel a paid booking | Status becomes refund due | | Not run yet |
| TC-23 | Record refund, try to record it again | Second refund rejected | | Not run yet |
| TC-24 | Provider cancels a schedule with bookings | Bookings cancelled, refunds due | | Not run yet |
| TC-25 | Change schedule price after a booking | Old booking price unchanged | | Not run yet |
| TC-26 | Traveller opens support ticket on a booking | Provider and admin can see it | | Not run yet |
| TC-27 | Another provider tries to view that ticket | Access denied | | Not run yet |
| TC-28 | Support ticket resolved, traveller replies | Ticket reopens | | Not run yet |
| TC-29 | Booking made, check notifications | Traveller and provider notified | | Not run yet |
| TC-30 | Admin overview left open, new booking made | Numbers update within seconds | | Not run yet |
| TC-31 | Open site on a phone-sized screen | Layout stays readable | | Not run yet |
| TC-32 | Fresh clone + SETUP.md steps on another PC | Project runs | | Not run yet |

## What these checks do not prove
- They do not prove the site is safe against every attack; they
  cover the main rules (login, roles, ownership, validation).
- Payment and refund are manual records; no real money moves,
  so payment-gateway behaviour is not tested.
- Tests run on one localhost machine; heavy load with many
  simultaneous users is not tested.
- Browser checks cover the browsers available to the team,
  not every browser and device.