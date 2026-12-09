<!-- Purpose: explain the components and data flow so maintainers can understand how the WordPress plugin serves the React app. -->
# Architecture

## Component flow

```mermaid
flowchart LR
  Visitor[Visitor or customer browser]
  React[React + Tailwind app]
  Shortcode[WordPress page with grandstay shortcode]
  REST[GrandStay PHP REST API]
  WPAuth[WordPress users, roles, password hashing, auth cookies]
  DB[(MySQL / WordPress database)]
  Data[data/demo-data.json]
  Artwork[data/demo-assets/campus.svg]
  Staff[Customer or staff dashboard]

  Visitor --> Shortcode --> React
  React -->|same-origin fetch + WP REST nonce| REST
  REST -->|login and role checks| WPAuth
  REST -->|dbDelta tables and owner-scoped records| DB
  REST -->|campus and service configuration| Data
  React -->|Vite follows symbolic asset link| Artwork
  WPAuth --> Staff
  DB --> Staff
```

## Runtime responsibilities

- **React and Tailwind:** public pages, availability search controls, booking flow, account screens, and staff views. The app is compiled to `wordpress/wp-content/plugins/grandstay-campus/assets/build/`.
- **WordPress plugin:** shortcode `[grandstay]`, script/style loading, REST routes, customer/staff permissions, and account sessions.
- **PHP REST API:** validates requests, checks the signed-in WordPress user, persists bookings/requests/invoices, and supplies staff-only records.
- **MySQL:** WordPress's existing database stores accounts; three plugin tables store bookings, service requests, and invoices.
- **Central demo data:** the JSON file contains campus text, service capacity/prices, amenities, and labeled sample dashboard records. It is not a substitute for booking inventory records.
- **Central image storage:** the frontend imports `src/assets/campus.svg`, which is a symbolic link to `data/demo-assets/campus.svg`; Vite embeds it into the plugin bundle.

## Request flow

1. WordPress renders a page containing `[grandstay]` and provides the API URL, site URL, and REST nonce to the React app.
2. Public visitors can read campus data and ask whether a service has capacity for a date range.
3. The customer signs in or registers only when starting a protected action. WordPress verifies credentials and sends its normal auth cookie; the API returns a REST nonce for authenticated writes.
4. The API checks ownership/capabilities and stores booking, request, and invoice data in the WordPress database.
5. Staff capabilities gate overview, customer directory, all-booking queries, and status changes.

## Local container flow

```mermaid
flowchart TB
  Compose[Docker Compose]
  WP[wordpress:php8.3-apache at localhost:8080]
  MySQL[mysql:8.4]
  Code[Local plugin source mount]
  Shared[Central data mount]
  VolWP[(wordpress_data volume)]
  VolDB[(mysql_data volume)]
  Compose --> WP
  Compose --> MySQL
  Code --> WP
  Shared --> WP
  WP --> MySQL
  WP --> VolWP
  MySQL --> VolDB
```

The named volumes keep WordPress setup and database content between container restarts. Source code and data remain editable in the workspace.
