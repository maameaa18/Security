# Authentication and user management — Victoria

This branch integrates real registration and login with the shared scan, findings, and dashboard workflow. It replaces the temporary development login.

## Features

- Registration, hashed passwords, login throttling, logout, and regenerated sessions.
- Profile name editing and current-password-verified password changes.
- Ordinary user and administrator roles, with user status controls for administrators.
- Active-account checks across the dashboard, scan, findings, and account routes.
- Account security events saved in the existing security_events table.
- Profile, Users, and Sign out navigation on the shared dashboard layout.

The shared dashboard, analyzer binding, upload workflow, and existing ownership checks are preserved. Another user's scan remains a 404 response in this repository. The separate placeholder dashboard/scan pages from the original authentication prototype were not copied over.

## Setup after pulling

Keep your existing .env and APP_KEY. Do not commit .env or your installed vendor folder.

```sh
composer install
php artisan migrate
php artisan config:clear
php artisan serve
```

Open /register and create an account. New accounts always receive the user role and active status. The additive migration creates role and is_active on the existing users table.

To make an existing registered active user an administrator, run this on your own development machine, replacing the example email:

```sh
php artisan securescope:promote-user your-email@example.com
```

There is no default administrator password. Local accounts and their passwords are database records and are not shared through this commit. The administrator screen can activate/deactivate ordinary accounts, but cannot disable administrators or assign administrator roles.

Session invalidation for password changes and account deactivation uses the default SESSION_DRIVER=database. The active middleware also checks status on every protected request.

## Validation

```sh
php artisan test
```

AccountTest covers registration, rejected privilege injection, duplicate email validation, login/logout, login cooldown, inactive accounts, profile restrictions, password changes, admin permissions, status changes, session removal, scan ownership, and console provisioning. Integration tests also verify that deactivated users cannot access scans/findings and that the real scanner navigation remains reachable after login.

The test configuration uses an isolated in-memory SQLite database. Real Semgrep tests may be skipped if Semgrep is not installed; the workflow tests use the existing placeholder analyzer.

Integration run on November 18, 2026: 44 tests, 188 assertions, no failures, 9 Semgrep-dependent tests skipped. PHP 8.2.12 with GD enabled was used. No development MySQL data was modified by this run.

## Manual checks already completed on the account prototype

Registration; logout and dashboard redirect; incorrect/correct password login; profile name persistence; password changes and old-password rejection; administrator promotion; account deactivation with session removal; reactivation; ordinary-user rejection from /admin/users.

Forgotten-password recovery and email verification are not included. Email is read-only on the profile page until a verified email-change flow is added.
