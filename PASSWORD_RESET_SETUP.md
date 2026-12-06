# Forgot Password / Gmail SMTP Setup

The sign-in modal now includes a self-service password reset flow. It sends a six-digit code automatically through Gmail SMTP; no administrator needs to send or approve the code.

## 1. Install the email library

Open a terminal in the `Cebu` project folder and run:

```bash
composer install
```

This installs PHPMailer using the included `composer.json`. The project must have Composer available and outbound SMTP access on port 587.

## 2. Configure Gmail once

Use a dedicated Gmail account for the website (not a personal account if possible).

1. Enable 2-Step Verification on that Google account.
2. Create an **App Password** in the Google Account security settings.
3. Add the following constants to the existing root `private-config.php`. Keep this file private and never commit it to GitHub.

```php
define('STN_SMTP_HOST', 'smtp.gmail.com');
define('STN_SMTP_PORT', 587);
define('STN_SMTP_USERNAME', 'your-sender@gmail.com');
define('STN_SMTP_PASSWORD', 'your-16-character-app-password');
define('STN_SMTP_FROM_EMAIL', 'your-sender@gmail.com');
define('STN_SMTP_FROM_NAME', 'Cebu Tourist Navigator');
```

Use the Gmail App Password, not your normal Gmail password. The sender address should match the SMTP username.

## 3. Run the database migration

In phpMyAdmin, select the `smart_tourist_navigator` database, open the SQL tab, and run:

`database/migrations/2026-12-06-add-password-reset.sql`

If you are creating a fresh database from `database/smart_tourist_navigator.sql`, the password reset table is already included there.

## 4. Test the flow

1. Open the website and click **Sign In**.
2. Choose **Continue with email**.
3. Click **Forgot password?**.
4. Enter an email address already registered to an active account.
5. Check the inbox and spam folder for the six-digit code.
6. Enter the code, then create and confirm a new password.
7. Sign in using the new password.

## Security behavior

- Codes are generated using a cryptographically secure random number generator.
- Only a password hash of the code is stored in the database.
- Codes expire after 10 minutes and have a maximum of five verification attempts.
- Passwords continue to be stored using PHP `password_hash()`.
- The endpoint uses the site's CSRF token and does not disclose whether an email is registered.
- The website sends email automatically after the one-time SMTP setup. No admin action is required for individual password resets.

If email sending fails, check the PHP error log, confirm the App Password, and verify that the hosting provider allows outbound SMTP on port 587.
