# Final checks: scanning and findings (Asantewaa)

**Date:** 2 December 2026 · **Code:** `frontend-ui` at commit `68a8da2` · **Setup:** Laravel 12, PHP 8.3, SQLite, Semgrep 1.186.0, real queue worker (`php artisan queue:work`)

## Automated tests

`php artisan test` with Semgrep installed: **55 passed, 0 failed, 0 skipped** (331 assertions). That's the team's 53 plus 2 new ones for the fix below.

## Hands-on checks (in the browser, real accounts, real worker)

| Check | What I did | Result |
|---|---|---|
| Multiple file uploads | Uploaded 3 files in one scan: a file with all 8 vulnerability types, a safe file, and a mixed file | ✅ Completed. 8 / 0 / 1 findings on the correct lines; safe code (`htmlspecialchars`, prepared statements, `password_hash`) not flagged |
| Finding status updates and history | Changed one finding Open → Fixed → Ignored → Open, another to Fixed | ✅ All 4 changes saved in `finding_history` with user and time, shown under "Status history" |
| Dashboard statistics | Compared dashboard numbers with the database | ✅ Total scans 1, total findings 9, open 8, high 7, medium 1. All match. Updated correctly after a second scan (2 / 17 / 16 / 14) |
| Failed scan recovery | Ran the worker with Semgrep unavailable, uploaded a file, then fixed the worker and pressed **Retry scan** | ✅ Scan showed Failed with a clear message, a Retry button, no partial results and a "scan_failed" alert. After retry: Completed with all 8 findings |
| User isolation | A second account opened the first account's scan link | ✅ "Not found" (404) |
| Clean-up | Temporary scanner files after all scans | ✅ None left behind |

## Bug found and fixed

Scan History and the dashboard's Recent scans table showed **0 findings** for failed, pending and running scans, which looks like clean code. They now show **–** until a scan completes. (This was fixed once before but was lost in a merge.) The new test `tests/Feature/ScanHistoryDisplayTest.php` fails on the old pages and passes on the fixed ones, so this can't silently come back.

Changed files: `resources/views/scans/index.blade.php`, `resources/views/dashboard.blade.php`, `tests/Feature/ScanHistoryDisplayTest.php` (new), `docs/final-scan-checks.md` (new).
