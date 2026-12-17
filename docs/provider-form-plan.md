# RoamNRest — Provider Registration Form Plan

Prepared by: Raiyan
Fields confirmed with Sharjil on 17 December 2026.

## Form fields (only these five)
1. Business / contact name
2. Email address
3. Phone number
4. Password
5. Service type (dropdown: Transport / Hotel / Both)

Button text: "Submit provider application"

Notice shown on the form:
"Your application will be reviewed by an admin. You can log in after approval."

## What happens after submit
- The provider account is created with status "pending".
- A pending provider cannot log in.
- The admin sees the application in the admin panel and can Approve or Reject.
- After approval, the provider can log in and add schedules or hotels.
- After rejection, the provider still cannot log in.

## Validation rules and messages
- Name empty: "Please enter the business or contact name."
- Name shorter than 3 characters: "Name must be at least 3 characters."
- Email empty: "Please enter your email address."
- Email format wrong: "Enter a valid email address."
- Email already registered: "This email is already registered. Please log in."
- Phone empty: "Please enter your phone number."
- Phone not 11 digits starting with 01: "Enter a valid 11-digit phone number starting with 01."
- Phone already registered: "This phone number is already registered."
- Password empty: "Please enter a password."
- Password shorter than 8 characters: "Password must be at least 8 characters."
- Service type not selected: "Please select a service type."

## Success message
"Application submitted successfully. Please wait for admin approval."

## Login messages for providers
- Pending account tries to log in:
  "Your account is waiting for admin approval."
- Rejected account tries to log in:
  "Your application was not approved. Please contact support."

## Security notes
- The password is stored hashed, never as plain text.
- Validation runs in the browser and again on the server.
- Only an admin can change a provider from pending to approved.