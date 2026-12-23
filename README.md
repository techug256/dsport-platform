# DSport — PHP / MySQL sports platform

Responsive sports platform starter for Namecheap Stellar Plus shared hosting.

## Stack
- PHP 8.1+ recommended
- MySQL / MariaDB with PDO
- HTML, CSS and JavaScript
- Apache .htaccess protections

## Implemented
- Responsive homepage and navigation.
- Separate Live TV catalogue and match listings read from MySQL.
- Registration/login using password hashing and prepared statements.
- Member dashboard and logout.
- Role-protected admin control centre.
- Channel management: add, edit, activate/deactivate and delete.
- Match management: add, edit scores/status and delete.
- Member listing and role updates.
- Subscription plans read from MySQL.
- Watch-page subscription gate (requires a current active subscription).
- CSRF checks on account and admin forms; safer session cookie flags.
- MySQL schema for users, plans, subscriptions, channels, competitions and matches.
- .htaccess rules to disable directory listing and deny direct web access to config, database, includes and tools folders.

## Local setup
1. Use PHP 8.1+ with PDO MySQL (XAMPP is suitable).
2. Create a MySQL database named dsport.
3. Import database/dsport.sql using phpMyAdmin.
4. Copy config/database.local.php.example to config/database.local.php.
5. Enter your local database credentials in database.local.php. Never commit real credentials.
6. Open the project through your local PHP server, not by double-clicking PHP files.

## Deploy to Namecheap Stellar Plus
1. In cPanel, create a MySQL database and database user; assign all privileges.
2. Import database/dsport.sql through phpMyAdmin.
3. Upload the project into the domain document root (usually public_html).
4. Copy config/database.local.php.example to config/database.local.php on the server and enter the cPanel credentials. Do not upload real credentials to GitHub.
5. Confirm .htaccess files are uploaded and enable SSL/HTTPS.
6. Confirm a supported PHP version and PDO MySQL are enabled.
7. Provision the first admin using the CLI-only helper if SSH/terminal access is enabled: php tools/create_admin.php "Admin Name" admin@example.com "A-long-unique-password". Delete the helper from the server immediately after use. If SSH is unavailable, create a password hash with a trusted local PHP CLI and insert the admin record via phpMyAdmin; never store a plaintext password.
8. Test registration, login, admin pages, channel/match management and subscription gating.

## Before public launch
- Payment gateway, signed webhooks, purchase flow, renewals and automated subscription activation are not implemented.
- The watch page checks subscription status, but video playback is not connected.
- Use only streams and logos DSport is authorised to distribute. Connect a licensed streaming provider/CDN; never publish private stream URLs in this public repository.
- Add email verification, password reset, login throttling, audit logs, backups, admin MFA and a security review before accepting real customers.
- Set PHP and MySQL/server timezones consistently. Match form times currently use server local time.
- Restrict admin access to trusted staff and protect admin accounts.

## Stage 2 status
Backend scaffolding and CRUD are committed. Database setup and live server testing still need to be completed on Namecheap. No payments have been taken and no live stream is available yet.
