<!-- Purpose: document every plugin-owned table and give maintainers safe guidance for changing the schema. -->
# Database schema

The plugin uses WordPress's active MySQL database and table prefix. On activation, `GrandStay_Database::activate()` calls WordPress `dbDelta()` to create or update the following tables. User accounts remain in WordPress core tables and must be changed through WordPress APIs.

## `{$wpdb->prefix}grandstay_bookings`

| Field | Purpose |
|---|---|
| `id` | Booking primary key. |
| `user_id` | WordPress owner account ID. |
| `service` | `stay`, `seminar`, or `office`. |
| `title` | Human-readable service title. |
| `start_date`, `end_date` | Inclusive start and exclusive end date used for overlap checks. |
| `guests` | Number of guests/attendees consuming configured capacity. |
| `location` | Staff-assigned room or venue; blank until assigned. |
| `status` | `pending`, `confirmed`, `cancelled`, or `completed`. |
| `amount_cents` | Price snapshot in minor currency units when requested. |
| `created_at`, `updated_at` | UTC timestamps. |

Indexes support customer/status lookups and service/date availability scans.

## `{$wpdb->prefix}grandstay_requests`

| Field | Purpose |
|---|---|
| `id` | Request primary key. |
| `user_id`, `booking_id` | Owner and optional related booking. |
| `request_type` | `meal`, `transport`, or `checkout`. |
| `requested_for` | Optional scheduled service time; currently nullable. |
| `payload` | JSON object of allow-listed scalar details. |
| `status` | Starts as `requested`; staff workflow can extend this. |
| `created_at` | UTC timestamp. |

## `{$wpdb->prefix}grandstay_invoices`

| Field | Purpose |
|---|---|
| `id` | Invoice primary key. |
| `booking_id`, `user_id` | Related booking and owner. |
| `invoice_number` | Unique customer-facing invoice identifier. |
| `amount_cents` | Amount snapshot in minor currency units. |
| `status` | Starts `unpaid`; payment processing is not included in this version. |
| `created_at` | UTC timestamp. |

## Safe schema changes

1. Edit the SQL in `includes/class-grandstay-database.php` and follow `dbDelta()` conventions: one column per line, explicit primary keys, and indexes on frequently filtered fields.
2. Increment `GrandStay_Database::activate()`'s `grandstay_db_version` value when shipping a schema change. Add a migration path for data conversions rather than deleting existing tables.
3. Keep all user data ownership checks in PHP REST handlers; a frontend filter is never sufficient authorization.
4. Re-activate the plugin or run the versioned migration hook in a local copy and inspect the actual prefixed tables before release.
5. Back up production data before schema migration. Never test destructive schema changes against live customer records.

The central demo dataset is configuration, not database seed content. Existing database rows win for live availability and customer dashboards.
