# RoamNRest — Profile Page Plan

Prepared by: Raiyan

## What the profile page shows
- Full name
- Email address
- Phone number
- Gender
- Date of birth
- NID (masked — only the last 4 digits are shown, e.g. *******1234)
- Account type (Traveller / Provider)
- Account created date
- Total number of bookings

## What the user can edit
- Full name
- Phone number
- Password (current password + new password + confirm new password)

## What the user cannot edit
- Email address (it is the login ID)
- NID (identity information, fixed after registration)
- Gender and date of birth

## Validation rules and messages
- Name empty: "Please enter your full name."
- Name shorter than 3 characters: "Name must be at least 3 characters."
- Phone empty: "Please enter your phone number."
- Phone not 11 digits starting with 01: "Enter a valid 11-digit phone number starting with 01."
- Phone already used by another account: "This phone number is already used by another account."
- Current password wrong: "Current password is incorrect."
- New password shorter than 8 characters: "Password must be at least 8 characters."
- New password and confirm password do not match: "Passwords do not match."
- New password same as current password: "New password must be different from the current password."

## Success messages
- Profile updated: "Profile updated successfully."
- Password changed: "Password changed successfully. Please log in again."

## Security notes
- The full NID is never shown on screen; only the last 4 digits.
- Validation runs in the browser for quick feedback and again on the server,
  because browser checks can be bypassed.
- After a password change, the user is logged out and must log in again.