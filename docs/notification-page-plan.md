# RoamNRest — Notification Page Plan

Prepared by: Raiyan

## What the page shows
- A list of notifications, newest first
- Each item: title, short message, date and time
- Unread items are highlighted with a dot and bold title
- An unread count badge on the Notifications menu link
- "Mark all as read" button at the top
- Clicking a notification marks it read and opens the related page
  (booking details, support ticket, or dashboard)

## Empty state
"No notifications yet. Booking and account updates will appear here."

## Notification types and example messages
### For travellers
- Booking confirmed:
  "Booking confirmed — Dhaka to Cox's Bazar, seat A1. Code: RR-XXXXXX"
- Booking cancelled:
  "Your booking RR-XXXXXX was cancelled. Refund is due."
- Refund recorded:
  "Refund recorded for booking RR-XXXXXX."
- Schedule cancelled by provider:
  "Your journey was cancelled by the provider. Refund is due."
- Support reply:
  "Support replied to your ticket: <subject>"

### For providers
- Application approved:
  "Your provider account is approved. You can now log in."
- Application rejected:
  "Your provider application was not approved."
- New booking:
  "New booking received: <route or hotel>, <date>."
- Booking cancelled:
  "A booking was cancelled: RR-XXXXXX."
- Support ticket about their service:
  "A traveller opened a support ticket about your service."

### For admin
- New provider application:
  "New provider application waiting for review: <business name>."
- New support ticket:
  "New support ticket: <subject>"

## Rules
- A user sees only their own notifications.
- Notifications are created by the system when the event happens;
  nobody writes them by hand.
- Reading a notification never deletes it.
- The unread badge disappears when all are read.