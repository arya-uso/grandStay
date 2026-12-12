# GrandStay

GrandStay is a React booking interface hosted as a WordPress page, with a PHP REST API and MySQL tables supplied by a WordPress plugin. It covers rooms, seminar halls and rental offices on one campus, customer bookings, scheduled canteen food orders, kitchen status updates and admin user management.

## Stack and layout

- React, Vite and plain CSS: `src/`
- PHP WordPress plugin and REST API: `wordpress/wp-content/plugins/grandstay/`
- Minimal WordPress theme: `wordpress/wp-content/themes/grandstay/`
- WordPress and MySQL local services: `docker-compose.yml`
- Relational data model: `docs/database-erd.md`

Every frontend page, component, API module and PHP handler has a purpose comment. The endpoint map in [docs/API-MAP.md](docs/API-MAP.md) traces visible actions through their page/component, API wrapper and PHP route.

## Run locally

1. Start Docker Desktop.
2. Start the local WordPress and MySQL containers with `docker compose up -d`.
3. Open `http://localhost:8081` and complete the WordPress first-run setup.
4. In WordPress Admin, activate **GrandStay App** under Plugins. Activation creates the booking, listing, order and normalized role tables and seeds four campus places to browse. The plugin also migrates existing plugin tables when its schema version changes.
5. Create a page named **GrandStay** and add the `[grandstay_app]` shortcode to its content. Publish the page.
6. Install frontend packages with `npm install`, then build the React bundle using `npm run build`.
7. Refresh the published WordPress page. The built assets are written into the mounted plugin directory and loaded by the shortcode.

For local frontend work, use `npm install` followed by `npm run dev`. Vite proxies `/wp-json` to the Docker WordPress service at `http://localhost:8081` and rewrites requests for installations without pretty permalinks, so real WordPress accounts can register and sign in while the container is running and the plugin is active. The frontend requires the WordPress API for authentication and application data. There are no preview accounts or fabricated reservations; start the Docker services and activate the plugin before signing in.

## Account setup

Public registration accepts full name, any available username, email, optional phone and password. WordPress verifies credentials against its real `wp_users` MySQL table; the GrandStay RBAC tables map each account to admin, staff or customer. The signed-in designation determines the dashboard. The first WordPress administrator is mapped to GrandStay admin. An admin can add users, change designations, and remove accounts. Create the canteen staff account from the admin dashboard.

Customers can open larger booking and order detail dialogs, cancel an upcoming booking, cancel a food order while it is still preparing, and schedule breakfast or dinner against booking dates. The admin booking and order dialogs show the account name, email and saved phone number; admins can cancel active bookings.

The interface uses a higher-contrast dark forest theme, and the home availability search filters a campus-area dropdown instead of cities.

## Frontend modules

- `src/pages/`: `HomePage`, `LoginPage`, and customer, staff and admin dashboards.
- `src/components/`: shared navigation, availability cards, booking/order panels and detail dialogs.
- `src/api/`: separate `auth`, `availability`, `bookings`, `orders` and `admin` wrappers, backed by `client.js`.
- `src/App.jsx`: route state, authenticated session and shared dashboard/dialog coordination.
- `docs/API-MAP.md`: button and page to PHP endpoint mapping.

## REST routes

- `POST /wp-json/grandstay/v1/register`
- `POST /wp-json/grandstay/v1/login`
- `GET /wp-json/grandstay/v1/availability`
- `GET, POST /wp-json/grandstay/v1/bookings`
- `PATCH /wp-json/grandstay/v1/bookings/{id}` to cancel an upcoming booking or an active booking as admin
- `GET, POST /wp-json/grandstay/v1/orders`
- `PATCH /wp-json/grandstay/v1/orders/{id}`
- `PATCH /wp-json/grandstay/v1/orders/{id}/cancel` to cancel a preparing order
- `GET, POST /wp-json/grandstay/v1/admin/users`
- `PATCH, DELETE /wp-json/grandstay/v1/admin/users/{id}`
- `POST /wp-json/grandstay/v1/admin/listings` to add an active room, seminar hall or rental office

See the [RDBMS diagram](docs/database-erd.md) for the WordPress login tables, GrandStay RBAC mapping, listings, bookings and scheduled orders.

## Local-only database values

The compose file uses `grandstay` / `grandstay_local` for the local database user and `grandstay_root_local` for the local database root password. Set production secrets in the hosting environment instead of reusing these local values.
