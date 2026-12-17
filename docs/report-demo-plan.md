# RoamNRest — Report Outline and Demo Script

Prepared by: Raiyan
Note: final report format will follow the teacher's instructions.

## Report outline
1. Title page — project name, course, team members, IDs, section
2. Abstract — what the system does, in half a page
3. Introduction — problem: booking transport and hotels separately;
   objective of RoamNRest
4. Requirement analysis
   - Functional requirements (roles, booking, approval, support)
   - Non-functional requirements (security, usability, speed)
5. System design
   - Architecture: PHP + MySQL + AJAX/JSON, MVC-style folders
   - ER diagram (docs/ERD.png) and table list
   - Use cases for traveller, provider, admin
6. Implementation
   - Technology used and why
   - Main modules: auth, search, booking, payments ledger, support
   - Security: password hashing, sessions, role checks, validation
7. Testing — test-case table from TESTING.md with real results
8. User manual — setup steps and demo accounts (from SETUP.md)
9. Limitations and future work
   - Manual payment records, no real gateway
   - No OTP, maps, or live hosting
   - Future: online payment, email/SMS alerts, mobile app
10. Conclusion
11. References
Appendix: screenshots of main pages

## Demo script (about 8–10 minutes)
Before starting: XAMPP running, database imported, demo accounts
ready, backup copy of the project on a pen drive.

1. Home page — one line on what RoamNRest is. (Raiyan)
2. Register a traveller with one deliberate mistake to show
   validation, then register correctly. (Raiyan)
3. Search transport Dhaka to Cox's Bazar, open seat map,
   book 2 seats, show booking code. (Arnob)
4. Search hotels in Cox's Bazar for the same dates,
   book a room. (Arnob)
5. Show profile with masked NID and notification list. (Raiyan)
6. Log in as provider, show the new bookings. (Rakib)
7. Cancel one booking as traveller; show refund-due status;
   admin records the refund. (Rakib)
8. Submit a new provider application; show login is refused
   while pending; admin approves; provider logs in. (Sharjil)
9. Open a support ticket on a booking; provider replies;
   resolve it. (Raiyan)
10. Admin live overview — make a booking in another window and
    show the numbers update. (Sharjil)
11. Close with limitations and future work. (Raiyan)

## Viva preparation
Each member must explain the whole system at concept level,
not only their own part. Key questions to prepare:
- Why is the NID masked on the profile?
- Why do providers stay pending until admin approval?
- Why is validation done in both browser and server?
- How does the system stop two people booking the same seat?
- How does hotel availability handle overlapping dates?
- Who can see a support ticket, and why?
- How was the system tested?