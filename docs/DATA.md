<!-- Purpose: show how to customize the central campus demo JSON and safely replace the symbolic-linked local image. -->
# Central demo data and assets

## One source for sample content

Edit `data/demo-data.json` to change the campus name/copy, contact, currency/timezone, service slugs, sample base prices, capacities, amenities, sample bookings, and sample admin metrics. The frontend imports this file through `src/data.js`; the plugin reads the matching symlink at `wordpress/wp-content/plugins/grandstay-campus/data/demo-data.json`. Do not create separate frontend and PHP copies: update this central file, rebuild the frontend, and reload the plugin page.

`sample_bookings` and `sample_admin_metrics` are clearly labeled visual examples. Real authenticated customer pages use database records. The admin page uses central sample values only as empty-state examples; it does not write them into MySQL.

## Central image and symbolic link

- Edit or replace `data/demo-assets/campus.svg`.
- Frontend link: `src/assets/campus.svg` → `../../data/demo-assets/campus.svg`.
- Import: `src/data.js` exposes the linked SVG to React; Vite compiles it into the plugin bundle.
- PHP and WordPress render the built asset, not the source symlink, so plugin zip installers can work without preserving symlinks after `npm run build`.

Use optimized, licensed campus imagery. If you change the asset extension, update the symbolic link and import in `src/data.js`. On Windows, Git stores the link but developer mode/permissions may affect checkout; see `git config core.symlinks` and the host's symlink support.
