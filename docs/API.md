<!-- Purpose: document the plugin REST contract and authentication boundaries for frontend and backend maintainers. -->
# REST API and authentication

Base path: `/wp-json/grandstay/v1`. The React client uses same-origin requests with WordPress cookies. JSON writes from authenticated sessions include `X-WP-Nonce`.

## Routes

| Method and path | Access | Purpose |
|---|---|---|
| `GET /site-data` | Public | Campus text, services, prices, and amenities from central JSON. |
| `GET /availability?service=&start_date=&end_date=&guests=` | Public | Validate dates and return remaining configured capacity. |
| `POST /auth/register` | Public, throttled | Create a `grandstay_customer` WordPress account and sign it in. Requires name, email, password (12+ characters). |
| `POST /auth/login` | Public, throttled | Sign in using email/password and return safe user data plus refreshed REST nonce. |
| `POST /auth/logout` | Signed in | End WordPress session. |
| `GET /auth/me` | Signed in | Return the current account's safe profile and staff flag. |
| `PATCH /auth/me` | Signed in | Update only the account display name. |
| `PATCH /auth/me` | Signed in | Update only the account display name. |
| `GET /bookings` | Signed in | List the current customer's bookings and linked invoice summary. |
| `POST /bookings` | Signed in | Create a pending reservation and unpaid invoice after capacity validation. |
| `DELETE /bookings/{id}` | Signed in, owner | Cancel an owned pending booking. |
| `GET /requests` | Signed in | List the customer's food, transport, and checkout requests. |
| `POST /requests` | Signed in | Add an owned `meal`, `transport`, or `checkout` request. |
| `GET /invoices` | Signed in | List the current customer's invoice metadata. |
| `GET /invoices/{id}/download` | Owner or staff | Return printable invoice HTML in a JSON `html` property. Save the downloaded HTML as PDF using the browser print dialog. |
| `GET /admin/overview` | Staff/admin | Customer/staff counts, booking statuses, and upcoming visits. |
| `GET /admin/bookings` | Staff/admin | Paginated campus booking list. |
| `PATCH /admin/bookings/{id}` | Staff/admin | Update a booking's status and assigned location. |
| `GET /admin/requests` | Staff/admin | List food, transport, and checkout requests across customers. |
| `PATCH /admin/requests/{id}` | Staff/admin | Advance a request through `requested`, `in_progress`, `completed`, or `cancelled`. |
| `GET /admin/users` | Staff/admin | Customer/staff directory summary. |

Errors use WordPress REST error objects with a machine code, readable message, and HTTP status. Availability is rechecked when a booking request is created; a race still requires staff confirmation, so bookings remain pending.

## Authentication model

- Password hashes and auth cookies are managed by WordPress core; this plugin never stores plaintext passwords or creates its own token system.
- Customer registration creates the least-privilege `grandstay_customer` role. Registration is rate-limited by remote address.
- Staff routes check `grandstay_manage_campus` or WordPress `manage_options` on the server.
- Customer routes scope queries to `get_current_user_id()`. Invoice downloads check owner or staff access.
- WordPress handles password reset at `/wp-login.php?action=lostpassword`; email delivery depends on site configuration.
- Production should use HTTPS, a same-origin WordPress setup, strong secrets, and a reviewed spam/rate-limiting policy.

There is no card payment endpoint in this starter. Connect a provider through a separate, audited integration that stores provider references and signed webhook results, never card data.
