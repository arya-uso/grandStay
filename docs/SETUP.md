<!-- Purpose: provide repeatable development, container, plugin installation, and customization instructions. -->
# Setup and customization

## Start / stop local WordPress

```sh
npm install
npm run build
docker compose up -d
docker compose ps
```

Optionally copy `.env.example` to `.env` to set local ports and database passwords. The defaults are for local development only.

Open `http://localhost:8080`, complete first-run WordPress installation, activate the plugin, then add `[grandstay]` to a page. To stop containers without deleting data, run `docker compose down`. To intentionally delete the local WordPress/MySQL state, run `docker compose down -v` (this removes local database and site uploads).

## Frontend editing

- React entry and screens: `src/main.jsx`.
- API client functions: `src/api.js`.
- Tailwind and responsive styles: `src/styles.css`.
- Build output consumed by WordPress: `wordpress/wp-content/plugins/grandstay-campus/assets/build/`.
- Run `npm run dev` for frontend iteration. The API calls still require the WordPress site at the configured same origin; use the local shortcode page for an end-to-end flow.

The plugin header and PHP REST code live in `wordpress/wp-content/plugins/grandstay-campus/`. Do not edit generated bundle files by hand; edit source under `src/` and rebuild.

## WordPress roles and access

- `grandstay_customer`: created for self-service registration; can read, but has no staff access.
- `grandstay_staff`: can use the campus REST endpoints that check `grandstay_manage_campus`.
- WordPress administrators with `manage_options` can use all staff endpoints.
- Assign staff roles in WordPress Users. Never grant staff capabilities based on a frontend field; the server checks the authenticated account.

## Environment customization

The local Docker credentials in `docker-compose.yml` are intentionally simple demo values. Before sharing the container or deploying, move credentials to an ignored `.env` file or your host secret manager, use unique strong passwords, configure HTTPS, disable debug, and confirm backups. Do not commit production secrets or live customer data.

### File formats and comments

Source files contain purpose comments. Valid JSON does not support comments, so `package.json`, `package-lock.json`, and `data/demo-data.json` are explained here and in their documentation. HTML requires `<!doctype html>` to remain the first document token; the page purpose is documented in this guide and the React entry comment. Markdown files use an opening HTML comment so their purpose remains visible in source while rendering cleanly.
