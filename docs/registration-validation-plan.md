# RoamNRest — Traveller Registration Validation Plan

Prepared by: Raiyan

## Form fields
1. Full name
2. Email address
3. Phone number
4. Gender (dropdown: Male / Female / Other)
5. Date of birth
6. NID number
7. Password
8. Confirm password

Button text: "Create account"

## Validation rules and messages
### Full name
- Empty: "Please enter your full name."
- Shorter than 3 characters: "Name must be at least 3 characters."
- Contains numbers or symbols: "Name can contain only letters and spaces."

### Email
- Empty: "Please enter your email address."
- Wrong format: "Enter a valid email address."
- Already registered: "This email is already registered. Please log in."

### Phone
- Empty: "Please enter your phone number."
- Not 11 digits starting with 01:
  "Enter a valid 11-digit phone number starting with 01."
- Already registered: "This phone number is already registered."

### Gender
- Not selected: "Please select your gender."

### Date of birth
- Empty: "Please enter your date of birth."
- Future date: "Date of birth cannot be in the future."
- Age under 18: "You must be at least 18 years old to register."

### NID
- Empty: "Please enter your NID number."
- Not 10, 13 or 17 digits:
  "NID must be 10, 13 or 17 digits."
- Already registered: "This NID is already registered."

### Password
- Empty: "Please enter a password."
- Shorter than 8 characters: "Password must be at least 8 characters."

### Confirm password
- Empty: "Please confirm your password."
- Does not match: "Passwords do not match."

## Success message
"Account created successfully. Please log in."

## Login messages
- Email empty: "Please enter your email address."
- Password empty: "Please enter your password."
- Wrong email or password: "Invalid email or password."
- Blocked account: "Your account has been blocked. Please contact support."
- Pending provider: "Your account is waiting for admin approval."

## Rules for showing messages
- Each message appears under its own field, in red.
- The first wrong field gets focus so the user sees it immediately.
- Correctly filled fields keep their values after an error.
- The same checks run again on the server, because browser
  checks can be bypassed by turning JavaScript off.
- The password is stored hashed, never as plain text.