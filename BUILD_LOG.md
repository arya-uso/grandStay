<!-- Purpose: preserve the product decisions and implementation history from project setup through future releases. -->
# GrandStay Campus — Build Log

This file records the product decisions and implementation steps from the initial workspace through future releases.

## Product brief

GrandStay is a campus services experience for visitors, seminar delegates, accommodation guests, rental-office customers, and campus staff. The first release establishes the front-end experience and the key user journeys. The product brief calls for a campus overview, an availability-first booking flow, customer self-service, and staff administration.

## Intended technology

- **Frontend:** React, Tailwind CSS, Vite during development.
- **Backend:** PHP REST API (the brief said “resetAPI”; interpreted as REST API), hosted with the WordPress environment.
- **Data:** MySQL.
- **Hosting:** WordPress-capable hosting, subject to confirming PHP/MySQL versions, deployment access, and whether WordPress is the CMS or only the hosting environment.

The current frontend is a standalone React prototype. It does not yet connect to WordPress, PHP, or MySQL. Authentication, payments, availability, invoices, and persisted bookings need server APIs before production use.

## Build record

### 1. Workspace review

- Inspected the GrandStay workspace; it had no application source or project instructions.
- Kept the existing `promt.xlsm` file untouched.
- Chose a fresh Vite + React scaffold so the interface can be developed independently of the eventual WordPress/PHP integration.

### 2. Product structure

- Added a home page with campus introduction, navigation, contact details, and three availability categories: stay, seminar, rental office.
- Added an availability result state that moves visitors into a booking selection page.
- Added a booking page with stay/seminar/office choice, attendee count, an example option, meal add-on, and sign-in prompt.
- Added a customer dashboard concept with bookings, accommodation, rental office, food/travel requests, checkout, payments/invoices, and profile navigation.
- Added an admin overview concept with campus metrics, delegate/customer management, seminar attendees, accommodation, rental offices, staff, and daily arrivals/departures.
- Added a just-in-time sign-in modal, instead of asking visitors to sign in before checking availability.

### 3. Frontend foundation

- Added Vite configuration, React entry point, Tailwind/PostCSS configuration, and responsive styling.
- Added a restrained campus palette, typography, responsive layouts, and simple interaction states.
- Centralized sample data in `data/demo-data.json` and the local campus illustration in `data/demo-assets/campus.svg`; frontend and plugin references use this storage.

### 4. WordPress plugin and local services

- Added a WordPress plugin with shortcode `[grandstay]`, same-origin frontend asset loading, and a PHP REST API.
- Added WordPress-native customer/staff roles and password/cookie authentication, with login throttling and owner-scoped reads/writes.
- Added `grandstay_bookings`, `grandstay_requests`, and `grandstay_invoices` tables using WordPress `dbDelta()`.
- Added Docker Compose for local WordPress and MySQL, with persistent named volumes and project source/data mounts.
- Added editable architecture, API, database, data, setup, and command log documentation.

### 5. Functional release scope

- Availability reads service/date/guest values and checks overlapping active reservations.
- Customer accounts use WordPress sessions; customer dashboard reads bookings, requests, invoices, and profile details through REST.
- Staff dashboard checks server permissions and can inspect bookings/customers and update reservation status.
- Payment capture is intentionally outside this starter. Invoices are printable HTML; no payment card information is collected.

## Next steps to reach production

1. Confirm the WordPress hosting setup and whether the app will be deployed as a WordPress theme, embedded React app, or separately hosted frontend.
2. Define MySQL entities for users, roles, campuses, rooms, offices, seminars, bookings, meal orders, rides, invoices, and audit records.
3. Implement PHP REST endpoints with input validation, authorization, and role checks; connect the React screens to those endpoints.
4. Implement secure sign-in and account recovery, booking availability/holds, payment provider integration, invoice generation, and email notifications.
5. Replace sample availability, names, dates, metrics, and imagery with verified campus content.
6. Review accessibility, privacy requirements, retention rules, and operational workflows with the campus team.
7. Configure deployment, backups, monitoring, and a release process on the selected hosting environment.

## Release status

**Local plugin foundation:** implemented in this workspace. Build and container startup still need to be run in the local environment; production host secrets, payment provider, inventory rules, and mail delivery remain operator configuration.
