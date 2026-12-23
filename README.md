# DSport — PHP / MySQL starter

DSport is a responsive sports streaming platform starter designed for Namecheap Stellar Plus shared hosting.

## Current starter features
- Responsive sports-focused landing page.
- Separate Live TV, Matches, Competitions and Highlights sections.
- PHP session-based registration and login using password hashing.
- Member dashboard and role-protected admin landing page.
- MySQL schema for users, plans, subscriptions, channels, competitions and matches.
- CSRF token checks on registration and login forms.

## Requirements
- PHP 8.1+ recommended (verify the PHP version available in your Namecheap cPanel).
- MySQL or MariaDB.
- PHP PDO MySQL extension.
- HTTPS enabled for production.

## Local setup
1. Place this folder in your PHP server document root (for example, XAMPP's htdocs).
2. Create a MySQL database and import `database/dsport.sql` using phpMyAdmin.
3. Copy `config/database.php` to `config/database.local.php` and add your database credentials.
4. Update `includes/bootstrap.php` to load the local config file if you enable the database connection. Keep all credentials out of Git.
5. Open `http://localhost/dsport-platform/`.

> The database connection is intentionally disabled in the committed starter. Do not commit real database credentials.

## Namecheap deployment
1. In cPanel, create a MySQL database and database user; assign the user all required privileges.
2. Import the SQL file using phpMyAdmin.
3. Upload the application files to the domain's document root (usually `public_html`).
4. Configure the database connection in a private, non-public configuration file. Update the bootstrap loader to read it.
5. Enable HTTPS and test registration, login, logout and admin permissions.

## Security and launch checklist
- Set secure session cookie options and enforce HTTPS.
- Keep database credentials, API keys, payment secrets and private stream URLs outside Git and outside public web paths.
- Add email verification, password reset, rate limiting, audit logging and stronger admin provisioning before launch.
- Create the first admin account through a one-time secure server-side process; do not expose a public admin-registration form.
- Integrate a payment provider with signed webhook verification before activating subscriptions.
- Only add streams and video assets that DSport is licensed and authorised to distribute. A subscription database does not provide video delivery; use a suitable authorised streaming provider/CDN.
- Connect a trusted sports-data provider before showing live fixtures or scores.

## Important
This is Stage 1 scaffolding, not a production-ready paid streaming service. Payment processing, protected video playback, channel administration CRUD, match administration CRUD, and automated subscription enforcement remain to be implemented and tested.
