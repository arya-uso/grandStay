<!-- Purpose: record shell commands used during this project so the setup and implementation can be retraced. -->
# Command log

Every shell command used for project work is recorded here with its purpose. Tool-based file patches are not shell commands and are not listed. Commands run before this log was created are reconstructed from this session.

| # | Command | Purpose |
|---|---|---|
| 1 | `pwd; rg --files -g 'AGENTS.md' -g '*.md' -g 'package.json' -g 'composer.json' -g '*.php' -g 'vite.config.*' -g 'index.html' -g 'src/**' -g 'app/**' -g 'README*' -g 'tailwind.config.*' -g 'postcss.config.*' -g 'wp-config.php'` | Inspect initial project files and local project instructions. |
| 2 | `ls -la` | Inspect the workspace root. |
| 3 | `find . -name AGENTS.md -o -name SKILL.md; git status --short --branch; ls -la .agents .codex` | Check project instructions and working-tree state. |
| 4 | `find . -maxdepth 3 -type f -not -path './.git/*' -not -path './node_modules/*' -print; node --version; npm --version; php --version; docker --version; docker compose version` | Identify project files and local runtime versions. |
| 5 | `find . -maxdepth 3 -type f -not -path './.git/*' -not -path './node_modules/*' -print; cat package.json; ls -la node_modules >/dev/null 2>&1 && printf 'node_modules exists\n' || printf 'node_modules missing\n'; docker compose version` | Inspect current frontend dependencies and Docker Compose availability. |
| 6 | `mkdir -p src/assets wordpress/wp-content/plugins/grandstay-campus/includes wordpress/wp-content/plugins/grandstay-campus/assets/build` | Prepare React asset, plugin source, and build-output directories. |
| 7 | `ln -s ../../data/demo-assets/campus.svg src/assets/campus.svg` | Make the frontend reference the centrally stored demo campus illustration through a symbolic link. |

| 8 | `rg -n "booking-fields|Check availability|availability-result|Select <|YOUR GRANDSTAY|service-grid|modal-backdrop|GrandStay Campus|Arrival|requestType" src/main.jsx` | Locate prototype controls that need REST integration. |
| 9 | `sed -n '120,130p' src/main.jsx` | Inspect dashboard and authentication markup before connecting remaining customer flows. |
| 10 | `sed -n '1,25p' src/main.jsx; sed -n '115,135p' src/main.jsx` | Check active imports and page markup after frontend integration edits. |
| 11 | `mkdir -p wordpress/wp-content/plugins/grandstay-campus/data` | Prepare the plugin's central-data symbolic-link mount point. |
| 12 | `ln -s ../../../../data wordpress/wp-content/plugins/grandstay-campus/data` | Initial directory-link attempt; the unused nested alias was removed in command 38. |
| 13 | `cat package.json; cat vite.config.js` | Inspect current build configuration before switching output to installable WordPress plugin assets. |
| 14 | `ln -s ../../../../../data/demo-data.json wordpress/wp-content/plugins/grandstay-campus/data/demo-data.json` | Link the plugin's demo configuration to the central JSON file. |
| 15 | `tail -n 8 src/styles.css; tail -n 8 src/main.jsx` | Check responsive stylesheet ending and React mount before appending component styles. |
| 16 | `rg -n "GrandStayConfig.apiUrl|my-profile|login-button|createObjectURL|profileDraft|signOut" src/main.jsx` | Locate remaining sign-in, invoice download, and profile controls. |
| 17 | `python3 -` (Python source passed on standard input) | Replace the invoice download handler with the printable invoice JSON response and insert the editable profile form. |
| 18 | `python3 -` (Python source passed on standard input) | Source option prices from central data and complete the profile form and invoice download markup. |
| 19 | `rg -n "admin' &&|my-profile|createObjectURL|From <strong>|GrandStayConfig.apiUrl|@media" src/main.jsx src/styles.css` | Inspect current app integration and ensure data-backed/profile controls are present. |
| 20 | `npm run build` | Compile the React/Tailwind frontend into the WordPress plugin's production asset directory. |
| 21 | `php -l wordpress/wp-content/plugins/grandstay-campus/grandstay-campus.php` | Check WordPress plugin bootstrap syntax. |
| 22 | `php -l wordpress/wp-content/plugins/grandstay-campus/includes/class-grandstay-data.php` | Check shared data loader syntax. |
| 23 | `php -l wordpress/wp-content/plugins/grandstay-campus/includes/class-grandstay-database.php` | Check schema installer syntax. |
| 24 | `php -l wordpress/wp-content/plugins/grandstay-campus/includes/class-grandstay-api.php` | Check REST API syntax. |
| 25 | `php -l wordpress/wp-content/plugins/grandstay-campus/includes/class-grandstay-plugin.php` | Check shortcode and asset integration syntax. |
| 26 | `docker compose config` | Validate the local WordPress/MySQL Compose configuration. |
| 27 | `docker compose up -d` | Pull/start the local WordPress and MySQL services for an end-to-end installation check. |
| 28 | `docker compose up -d` (escalated Docker daemon access) | Retry local startup after the default sandbox denied access to `/var/run/docker.sock`; the host still denied the connection. |
| 29 | `python3 -` (Python source passed on standard input) | Add service-request status management controls to the staff dashboard. |
| 30 | `npm run build` | Rebuild the updated React screens and plugin assets after the staff-request/profile changes. |
| 31 | `php -l wordpress/wp-content/plugins/grandstay-campus/includes/class-grandstay-api.php` | Recheck API syntax after adding staff service-request endpoints. |
| 32 | `php -l wordpress/wp-content/plugins/grandstay-campus/includes/class-grandstay-plugin.php` | Recheck shortcode asset-loader syntax after conditional enqueue changes. |
| 33 | `docker compose config` | Revalidate container configuration after environment-variable support was added. |
| 34 | `rg -n "getInvoiceHtml|profile-form|staff-requests|GrandStayConfig.apiUrl" src/main.jsx` | Verify invoice download, editable profile, and staff request UI are wired. |
| 35 | `ls -l src/assets/campus.svg wordpress/wp-content/plugins/grandstay-campus/data/demo-data.json; find wordpress/wp-content/plugins/grandstay-campus/assets/build -maxdepth 3 -type f -print` | Inspect central symbolic links and generated plugin build artifacts. |
| 36 | `python3 -` (Python source passed on standard input) | Move the staff-only request panel from the booking summary to the admin dashboard. |
| 37 | `python3 -` (Python source passed on standard input) | Verify request-panel placement, make the booking option unit dynamic, and keep demo dates in the future. |
| 38 | `unlink wordpress/wp-content/plugins/grandstay-campus/data/data` | Remove an unused broken symbolic link created during the central-data mount setup; retain the correct demo-data JSON link. |
| 39 | `sed -n '1,24p' docs/SETUP.md; sed -n '1,40p' docker-compose.yml` | Review setup instructions and local Compose defaults before final validation. |
| 40 | `python3 -` (Python source passed on standard input) | Format customer invoice amounts with the central campus currency setting. |
| 41 | `npm run build` | Produce the final WordPress plugin frontend bundle. |
| 42 | `php -l wordpress/wp-content/plugins/grandstay-campus/grandstay-campus.php` | Final syntax check for the plugin entry file. |
| 43 | `php -l wordpress/wp-content/plugins/grandstay-campus/includes/class-grandstay-data.php` | Final syntax check for the shared data reader. |
| 44 | `php -l wordpress/wp-content/plugins/grandstay-campus/includes/class-grandstay-database.php` | Final syntax check for the MySQL schema installer. |
| 45 | `php -l wordpress/wp-content/plugins/grandstay-campus/includes/class-grandstay-api.php` | Final syntax check for public, customer, and staff REST routes. |
| 46 | `php -l wordpress/wp-content/plugins/grandstay-campus/includes/class-grandstay-plugin.php` | Final syntax check for shortcode and asset loading. |
| 47 | `docker compose config` | Final validation of local WordPress/MySQL configuration. |
| 48 | `git status --short` | Review final project files and generated plugin bundle. |
| 49 | `ls -l promt.xlsm; git status --short --untracked-files=all --ignored -- promt.xlsm` | Check the initial workspace spreadsheet after the final file review; the path was absent at that point. |
| 50 | `sed -n '1,90p' COMMAND_LOG.md` | Review the command history for completeness and correct the inline-script entries. |

The Python commands above used here-document input via `python3 -`; their purposes are recorded in the table. No environment secrets were printed or stored.
