# KentechX Production Deployment Checklist

This checklist contains no passwords. Keep real credentials only in the server's
environment settings or a private `.env` file that is never committed to Git.

## 1. Private backup

- Keep `ken_portfolio.sql` and `uploaded-files.zip` outside the public web folder.
- Treat the SQL export as sensitive: it contains administrator security data and
  may contain private contact messages.
- Make a new backup before every deployment or database migration.

## 2. Hosting database

1. Create a new MySQL/MariaDB database in the hosting control panel.
2. Create a dedicated database user with a strong, unique password. Do not use
   the MySQL `root` account on production.
3. Import `ken_portfolio.sql` using phpMyAdmin or the host's database import tool.
4. Set the host-provided values in the private production environment:

```dotenv
PORTFOLIO_ENV=production
PORTFOLIO_PUBLIC_URL=https://your-domain.example
PORTFOLIO_CONTACT_EMAIL=your-email@gmail.com
PORTFOLIO_DB_HOST=host-provided-database-server
PORTFOLIO_DB_PORT=3306
PORTFOLIO_DB_NAME=host_provided_database_name
PORTFOLIO_DB_USER=host_provided_database_user
PORTFOLIO_DB_PASSWORD=strong-private-database-password
```

## 3. Email recovery

Copy the working SMTP values from the private local `.env` into the host's
private environment settings. Never upload or commit the local `.env` publicly.
After deployment, request one password-recovery email and complete the reset.

## 4. Uploaded files

1. Extract `uploaded-files.zip` so the files return under `assets/uploads/`.
2. Give PHP write access only to:
   - `assets/uploads/cv/`
   - `assets/uploads/reports/`
3. Do not make the whole website writable.
4. Test a CV replacement and a report-image upload after deployment.

## 5. HTTPS and server protection

- Enable the host's SSL certificate before setting `PORTFOLIO_ENV=production`.
- Redirect all HTTP traffic to HTTPS in the hosting control panel.
- Confirm session cookies show `Secure`, `HttpOnly`, and `SameSite=Lax`.
- Keep Apache `.htaccess` support enabled. It blocks private configuration,
  database dumps, logs, backup files, directory listing, and direct vendor access.
- The admin area sends `X-Robots-Tag: noindex, nofollow, noarchive`.
- Do not enable HSTS until HTTPS works correctly on the final domain and all
  required subdomains.

## 6. Single-administrator protection

- `admin/setup.php` redirects to login whenever an administrator exists.
- The `admins.uq_admin_singleton` database constraint prevents a second
  administrator even if the setup-page check is bypassed.
- After importing the database, confirm the `admins` table contains exactly one
  row and opening `/admin/setup.php` redirects to `/admin/login.php`.

## 7. Final live checks

- Homepage, projects, reports, report sharing images, CV download, and contact form.
- Administrator login, MFA, logout, password recovery, message inbox, CV upload,
  report publishing, editing, and deletion.
- LinkedIn and GitHub links.
- `robots.txt`, `sitemap.xml`, custom 404 page, and social sharing preview.
- Browser console and Network panels show no broken files or server errors.
