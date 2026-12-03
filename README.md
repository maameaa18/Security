# SecureScope

A Laravel 12 application that scans uploaded PHP source with local Semgrep rules.
It includes registration and login, private uploads, background scanning, severity
filters, finding status history, account activity, alerts, and failed-scan retry.

## Requirements

- PHP 8.2+ with PDO SQLite (or PDO MySQL), fileinfo, mbstring, OpenSSL and XML
- Composer
- Python 3.10+ for Semgrep (tested here with Python 3.14 and Semgrep 1.186.0)
- A queue worker running alongside the web server

The application serves its CSS directly from public/css. Node is only needed if
you choose to use the optional Vite asset pipeline or the composer dev shortcut.

## Setup on Windows (PowerShell)

Run these commands inside the securescope folder:

```powershell
composer install
Copy-Item .env.example .env    # only if .env does not already exist
php artisan key:generate      # only for a new installation
python -m venv .venv
.\.venv\Scripts\python.exe -m pip install -r requirements-scanner.txt
```

Set these values in your .env (use your actual absolute paths with forward slashes):

```dotenv
APP_NAME=SecureScope
APP_ENV=local
APP_URL=http://127.0.0.1:8000
DB_CONNECTION=sqlite
DB_DATABASE=C:/path/to/securescope/database/database.sqlite
QUEUE_CONNECTION=database
DB_QUEUE_RETRY_AFTER=420
SEMGREP_BINARY=C:/path/to/securescope/.venv/Scripts/semgrep.exe
SEMGREP_TIMEOUT=30
```

Create database/database.sqlite if it does not exist, then:

```powershell
php artisan config:clear
php artisan migrate
```

For macOS/Linux, create the same virtual environment using python3 and install
requirements-scanner.txt using .venv/bin/python. Set SEMGREP_BINARY to the absolute
path of .venv/bin/semgrep. SQLite works on all three platforms. MySQL is also
supported: set DB_CONNECTION=mysql and the usual DB_HOST, DB_PORT, DB_DATABASE,
DB_USERNAME and DB_PASSWORD values before migrating.
**Intel Mac compatibility note:** On some Intel macOS systems, the Semgrep version pinned in `requirements-scanner.txt` may not provide a compatible scanner binary. An alternative is to install Semgrep 1.182.0 using pipx:

```bash
pipx install semgrep==1.182.0
```

Find its executable path with:

```bash
which semgrep
```

Set `SEMGREP_BINARY` in `.env` to the absolute path returned by that command. For example:

```dotenv
SEMGREP_BINARY=/Users/your-username/.local/bin/semgrep
```

Then run `php artisan config:clear`. This is an alternative for affected Intel Macs; it does not change the project's pinned Semgrep version.

Never replace an existing database or regenerate an existing application's key
as part of an upgrade. Use php artisan migrate to apply new migrations.

## Run

Open two terminals in this folder:

```text
php artisan serve --host=127.0.0.1 --port=8000
```

```text
php artisan queue:work --tries=1 --timeout=360 --sleep=1
```

Alternatively, run npm install once, then composer dev to start both processes.
SQLite uses WAL mode, a busy timeout and immediate transactions so the web app
and background worker can share the database reliably.

Visit http://127.0.0.1:8000 and create an account. There is no automatic test-user
login or default account password. Keep the worker running: pending scans wait
for it. Restart workers after code/config changes with php artisan queue:restart.

## Administrator access

Run `php artisan migrate` to add the role column. Existing accounts and new
registrations start as regular users. To grant website editing access to an
existing account, run the following from the project directory:

```powershell
php artisan users:make-admin "admin@example.com"
```

Use the email address registered in SecureScope. Administrators can edit homepage
content, system branding, and the login image. Scan history and findings remain
private to their owners for both account roles.

Scans accept up to ten .php files, each at most 1 MB. PHP's post_max_size should
be at least 12M, upload_max_filesize at least 1M, and max_file_uploads at least 10
to accept the maximum batch. The app validates content and never executes uploads.
Files are stored under storage/app/private with random .txt names.

## Using the app

1. Register or sign in, then choose Upload.
2. Upload PHP files. The results page refreshes while a worker scans them.
3. Review findings by file, line and severity, including remediation advice.
4. Mark a finding open, fixed or ignored. Its status history is visible on the scan.
5. High-severity findings and failures create alerts. Resolving an alert acknowledges
   it and does not mark the underlying findings fixed.
6. Failed scans can be retried. No partial results are published. Syntax errors,
   scanner warnings, timeouts and nonzero exit codes fail the scan.
7. Delete a scan to remove its uploaded source and findings. Running scans cannot
   be deleted until they finish. Account activity remains in Security Events.

## Verification

```text
php artisan test
php vendor/bin/pint --dirty --test
```

The tests use an in-memory SQLite database and isolated file storage. Semgrep
integration tests run the real local engine and rule fixtures; they are skipped
if the configured executable is unavailable. A passing workflow suite alone does
not verify the scanner installation.

Rules live in semgrep/rules; each YAML file has an annotated PHP test fixture.
Coverage includes SQL injection, XSS, command injection, file inclusion, path
traversal, insecure deserialization, hardcoded credentials and weak password
hashing. Critical rule metadata maps to high severity in the application's model.

## Architecture

- routes/web.php: public, guest and authenticated routes
- app/Http/Controllers: auth, scans, findings, dashboard and security activity
- app/Http/Requests/StoreScanRequest.php: file validation and limits
- app/Jobs/RunScan.php: one background job per scan
- app/Services/ScanService.php: claims jobs once and publishes results atomically
- app/Services/SemgrepAnalyzer.php: private temporary files and local process execution
- resources/views: server-rendered Blade pages
- tests/Feature: authentication, isolation, queue, failure and analyzer coverage

## Deployment and limitations

Use a real web server with public as its document root, HTTPS, APP_ENV=production,
APP_DEBUG=false, secure session cookies and a supervised queue worker. Keep .env,
database files and storage private. Do not expose the development server publicly.
The queue retry interval must exceed the job timeout; defaults are 420s and 360s.
The worker account needs write access to storage and bootstrap/cache and permission
to execute the configured Semgrep binary. No Semgrep cloud account is needed.

This is a focused PHP static-analysis project, not a full security audit. It scans
files independently; cross-file flows and vulnerabilities outside these rules may
be missed. A scan with no findings is not a guarantee of secure code. Review all
findings before acting. Email verification and password recovery are not part of
this project's current account workflow.

Semgrep installation reference: https://semgrep.dev/products/community-edition/
