# SecureScope: Asantewaa's part (uploads, scans, findings, history, dashboard)

> Historical handoff notes. The application now has real authentication, queued
> Semgrep scans, alerts and account activity. Follow README.md for current setup.

Everything in this folder sits in the same place it belongs in the project.
For example `app/Services/ScanService.php` here goes to `app/Services/ScanService.php` in the repo.

## What each file does

| File | Plain-language job |
|---|---|
| `routes/web.php` | The app's address book: which URL runs which code. All my pages sit behind a login check. |
| `app/Http/Requests/StoreScanRequest.php` | The security guard at the door. Checks every uploaded file before we keep it. |
| `app/Http/Controllers/ScanController.php` | Upload form, saving files, scan history, one scan's results, deleting a scan. |
| `app/Http/Controllers/FindingController.php` | The findings list with filters, and changing a finding's status. |
| `app/Http/Controllers/DashboardController.php` | Works out the numbers shown on the dashboard. |
| `app/Services/ScanService.php` | Runs a scan: gives each file to the analyzer and saves what it reports. |
| `app/Contracts/Analyzer.php` | The agreement with David: what his analyzer receives and what it must return. |
| `app/Services/PlaceholderAnalyzer.php` | A small stand-in analyzer (6 rules) so everything works before David's is ready. |
| `app/Providers/AppServiceProvider.php` | One line that says which analyzer to use. |
| `app/Models/Scan.php`, `ScanFile.php`, `Finding.php`, `FindingHistory.php` | Araba's models with a small fix (see below). |
| `resources/views/...` | The pages: dashboard, upload form, scan history, scan results, findings. |
| `resources/views/layouts/app.blade.php` | Araba's layout with the sidebar links now pointing to real pages. |
| `public/css/scans.css` | Styling for my pages, using Araba's colours. |
| `tests/Feature/ScanWorkflowTest.php` | 16 automated checks that prove the features and security rules work. |

## Things teammates need to know

- **Araba (models):** `scans`, `scan_files`, `findings` and `finding_history` have `created_at` but no `updated_at`.
  Laravel tries to write `updated_at` by default, which crashed every save. I added `const UPDATED_AT = null;`
  to those four models. I also added `Scan::findings()` and the allowed severity/status lists to `Finding`.
- **Araba (frontend):** my pages extend your `layouts.app`. I changed the sidebar links in the layout, added a
  line that loads `css/scans.css`, and added a box that shows success messages. Restyle anything you like.
- **Victoria (login):** my routes use the `auth` middleware. Until your login is merged there is a TEMPORARY
  `/login` route at the bottom of `routes/web.php` that logs in a test user on a developer machine only.
  Delete that block when your real `/login` goes in.
- **David (analyzer):** make a class that `implements App\Contracts\Analyzer`. It gets the PHP code as a string
  and returns a list of findings (keys are described in that file). Then change one line in
  `AppServiceProvider` to use your class instead of `PlaceholderAnalyzer`.
- **Claire (testing):** run `php artisan test` to run my checks.

## Getting this onto GitHub (first time)

1. Install Git, PHP 8.2+ and Composer (on a Mac, the free "Laravel Herd" app installs PHP and Composer together).
2. In Terminal:
   ```
   cd ~/Documents
   git clone https://github.com/maameaa18/Security.git
   cd Security
   git checkout frontend-ui
   git checkout -b asantewaa-scan-workflow
   ```
   This makes your own branch, starting from Araba's frontend branch (it has the layout my pages use).
3. Copy everything from this folder (except this README) into `Documents/Security`, replacing files when asked.
4. Set the project up and run it:
   ```
   composer install
   cp .env.example .env
   php artisan key:generate
   touch database/database.sqlite
   php artisan migrate
   php artisan test
   php artisan serve
   ```
   Then open http://127.0.0.1:8000/login in a browser. It logs you in as the test user and shows the dashboard.
5. Save and upload your work:
   ```
   git add .
   git commit -m "Add secure uploads, scan workflow, findings, history and dashboard"
   git push -u origin asantewaa-scan-workflow
   ```
6. On GitHub, open a Pull Request from `asantewaa-scan-workflow` so the group can review it.
