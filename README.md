<!-- Purpose: introduce the GrandStay project and explain how to run it locally or install it into an existing WordPress site. -->
# GrandStay Campus

GrandStay is a campus services WordPress plugin with a React and Tailwind interface, a PHP REST API, and MySQL-backed bookings and service requests. The project is designed as an editable learning example: the demo copy and image live centrally, while WordPress supplies account security and the database.

## What is included

- Public campus overview and service availability search.
- Booking requests for accommodation, seminars, and rental offices.
- WordPress customer registration, sign-in, sign-out, password reset, and profile name editing.
- Customer dashboard for bookings, meal/transport/checkout requests, and printable invoices.
- Staff dashboard for bookings, customer/staff directory, arrival overview, and booking status changes.
- WordPress plugin shortcode: `[grandstay]`.
- Docker Compose with WordPress and MySQL for an isolated local install.
- One demo data source at `data/demo-data.json` and local campus artwork at `data/demo-assets/campus.svg`.
- A command history in [COMMAND_LOG.md](COMMAND_LOG.md).

## Run locally

Requirements: Docker with the Compose plugin, Node.js 20.19+ (or 22.12+), and npm. PHP and MySQL are provided by the WordPress and MySQL containers.

1. Build the plugin's React assets:

   ```sh
   npm install
   npm run build
   ```

2. Start local WordPress and MySQL:

   ```sh
   docker compose up -d
   ```

3. Open `http://localhost:8080`, complete WordPress's first-run setup, then activate **GrandStay Campus** under **Plugins**.
4. Create a WordPress page, add `[grandstay]`, publish it, and open that page.
5. To use the admin dashboard, create a WordPress account with the **GrandStay Staff** role (or use a WordPress administrator), then sign into the app.

The local WordPress installer and plugin share the same origin, so browser credentials use WordPress's secure auth cookies and REST nonce. Local database passwords are for development only.

## Install in an existing WordPress site

1. Build assets with `npm run build`.
2. Copy `wordpress/wp-content/plugins/grandstay-campus` into the existing site's `wp-content/plugins/` directory, including `assets/build/`.
3. Copy `data/demo-data.json` into `wp-content/grandstay-data/demo-data.json` if the plugin's central-data symlink is not preserved by your deployment method.
4. Activate the plugin and add `[grandstay]` to a page.
5. Make sure the production WordPress host serves the page and REST API from the same origin over HTTPS. Change local DB credentials, disable public debug output, and review registration and privacy requirements before opening the service to customers.

Some hosting panels remove symlinks from uploaded plugin archives. The PHP reader checks the central `wp-content/grandstay-data/demo-data.json` fallback; the SVG has already been compiled into the production bundle, so it does not need to be copied separately after build.

## Documentation map

- [Architecture and flow diagram](docs/ARCHITECTURE.md)
- [Local setup and customization](docs/SETUP.md)
- [Database schema and editing](docs/DATABASE.md)
- [REST API and authentication](docs/API.md)
- [Central data and assets](docs/DATA.md)
- [Build log](BUILD_LOG.md)
- [Shell command history](COMMAND_LOG.md)

## Product assumptions and limits

- A booking request starts as `pending`. Staff confirms it after checking operational inventory.
- Demo capacity numbers and prices are examples. Change them in `data/demo-data.json` before use.
- Invoices are generated as printable HTML documents that browsers can save as PDF. No payment processor is included, and the plugin never stores card numbers.
- Password reset uses WordPress's built-in reset flow. Email delivery depends on the hosting site's mail configuration.
- User profiles use WordPress accounts. Booking data is scoped to its owner; staff endpoints require the GrandStay staff capability or administrator permission.
- This starter does not replace operational policies for cancellation, taxes, accessibility, attendee consent, privacy retention, or local payment compliance. Confirm these policies with the campus operator and update the project before production use.
