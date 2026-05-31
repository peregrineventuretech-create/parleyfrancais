# Parley Francais WordPress Build

This repository contains a complete WordPress-ready implementation for **Parley Francais**, including:

- A custom responsive theme: `wp-content/themes/parleyfrancais`
- A booking/policies plugin: `wp-content/plugins/parleyfrancais-booking`

## Included website structure

The plugin auto-creates and publishes these pages on activation:

1. Home
2. Sessions
3. About Us
4. How It Works
5. Pricing
6. Booking
7. Contact
8. Privacy Policy
9. Terms & Conditions
10. Learner Declaration

## Booking/payment flow included

- User selects session type, date, available slot, duration
- User enters name, email, phone number
- Learner Declaration acceptance checkbox is mandatory before booking
- Booking is blocked unless declaration checkbox is accepted
- Bank transfer payment instructions shown after booking + in learner email
- Admin receives booking notification email
- Learner receives confirmation email
- Bookings are manageable from WordPress dashboard (`Bookings` menu)
- Stripe/Card flow scaffold is prepared via plugin hooks for future activation

## Setup

1. Place the theme and plugin into your WordPress install (already in this repo under `wp-content`).
2. In WordPress Admin:
   - Activate theme **Parley Francais**
   - Activate plugin **Parley Francais Booking**
3. The required pages are created automatically.
4. Set your uploaded logo via:
   - **Appearance -> Customize -> Site Identity**
5. Update contact details/social links via:
   - **Appearance -> Customize -> Parley Site Settings**
6. Review policy pages with a UK legal professional before production use.

## Design notes

- Mobile-first responsive layout
- Brand colors (navy, red, white)
- Premium, French-inspired visual style
- Trust badges and clear booking calls-to-action
- Fast-loading stock image references (can be replaced in theme files or media library)
