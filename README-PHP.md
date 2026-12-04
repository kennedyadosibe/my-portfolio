# Kennedy Awine Portfolio

This portfolio runs on XAMPP with PHP and MySQL.

## Setup

1. Start Apache and MySQL in the XAMPP Control Panel.
2. Open phpMyAdmin and import `database.sql`.
3. Visit `http://localhost/KEN_Portfolio/`.
4. Visit `http://localhost/KEN_Portfolio/admin/setup.php` once to create
   the first administrator account. Use a unique password of at least
   12 characters.

## Dashboard

Open `http://localhost/KEN_Portfolio/admin/` to:

- edit the main portfolio wording and contact links;
- add, reorder, publish, hide, or remove projects;
- read and manage messages received through the contact form;
- write reports as drafts, attach a JPEG, PNG, or WebP image, and publish
  them to the portfolio;
- activate authenticator-based multi-factor authentication from **Security**.

The setup page closes automatically after the first administrator is
created. The database also enforces a single administrator account, so
additional accounts cannot be registered. Dashboard changes are stored in
MySQL.

## Password recovery

After signing in, open `Admin > Security` and connect a time-based
authenticator app. Once active:

- dashboard sign-in requires your password and authenticator code;
- password recovery requires a short-lived email code and a separate
  authenticator code;
- reset codes expire after 10 minutes and lock after five failed attempts.

Email recovery depends on the same local SMTP configuration used by the
contact form.

The default database settings match a standard XAMPP installation:

- Host: `127.0.0.1`
- Database: `ken_portfolio`
- User: `root`
- Password: empty

If your settings differ, define the `PORTFOLIO_DB_HOST`,
`PORTFOLIO_DB_PORT`, `PORTFOLIO_DB_NAME`, `PORTFOLIO_DB_USER`, and
`PORTFOLIO_DB_PASSWORD` environment variables.

## Contact email

Messages are stored in MySQL and sent to `adosibeken@gmail.com` through
PHP's configured mail transport. To use a different recipient, set the
`PORTFOLIO_CONTACT_EMAIL` environment variable.

For delivery from a local XAMPP installation, configure
`C:\xampp\php\php.ini` and `C:\xampp\sendmail\sendmail.ini` with an SMTP
account. Gmail accounts normally require an app password when two-step
verification is enabled; keep that password only in the local Sendmail
configuration and never commit it to this project.
