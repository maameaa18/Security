# Scan workflow: end-to-end test results

**Tested by:** Asantewaa · **Date:** 20 November 2026 · **Code tested:** `main` at commit `1216a46` plus the fixes in this branch
**Setup:** Laravel 12.71, PHP 8.3, SQLite, Semgrep 1.186.0 (the real analyzer, not the placeholder)

## 1. Automated tests

`php artisan test` with Semgrep installed: **33 passed, 0 failed, 0 skipped (115 assertions).**

| Test file | Tests | Result |
|---|---|---|
| `ScanWorkflowTest` (uploads, scans, findings, history, dashboard) | 20 | All passed |
| `SemgrepAnalyzerTest` (David's analyzer, real Semgrep) | 11 | All passed, none skipped |
| Laravel example tests | 2 | All passed |


## 2. Manual test through the browser (`php artisan serve`)

| # | What I did | Expected | Actual | Result |
|---|---|---|---|---|
| 1 | Uploaded `tests/samples/vulnerable.php` (one example of each of the 8 vulnerability types) | Scan completes, all 8 found on the right lines | Completed; 8 findings, lines 2, 4, 5, 6, 7, 8, 9, 10, one per rule; message "Scan finished. 8 problems were found." | Pass |
| 2 | Uploaded `tests/samples/safe.php` (the same features written safely) | Scan completes, no findings | Completed; 0 findings; "No problems found in this file." | Pass |
| 3 | Uploaded `vulnerable.php` with Semgrep made unavailable | Scan marked failed, never shown as clean | Status Failed; red warning "do not treat this code as safe"; file says "not fully scanned"; no "Scan finished" message | Pass |
| 4 | Scan history after tests 1 to 3 | Correct status and counts | 8 / 0 / "-" (failed scans no longer show "0 findings") | Pass |
| 5 | Database after test 1 | Linked records | `scans` row owned by the user, `scan_files` row linked to it, 8 `findings` linked to the file, all `open` | Pass |
| 6 | Temporary analyzer files after all scans | None left behind | `storage/app/private/analyzer` empty | Pass |

Findings from test 1:

| Line | Rule | Severity |
|---|---|---|
| 2 | securescope.hardcoded-credentials | Medium |
| 4 | securescope.sql-injection | High |
| 5 | securescope.xss | High |
| 6 | securescope.command-injection | High |
| 7 | securescope.file-inclusion | High |
| 8 | securescope.path-traversal | High |
| 9 | securescope.insecure-deserialization | High |
| 10 | securescope.weak-password-hashing | High |

Upload validation, deleting scans, finding status changes with history, filters and user isolation (another user gets "not found") are covered by the automated tests in section 1.

## 3. Problems found and fixed

| Problem | Effect | Fix |
|---|---|---|
| **Every scan failed when the app ran through `php artisan serve`**, even with Semgrep installed | The demo would show every upload as failed | PHP's built-in web server gives child processes an empty `PATH`, so Semgrep could not start its helper programs. `SemgrepAnalyzer` now passes `PATH` to Semgrep. (Automated tests never noticed because they don't run through the web server.) New test added. |
| A failed scan still showed **"Scan finished."** | Misleading | The message now depends on the real result: "Scan finished. N problems were found." / "No problems were found." / no success message when it failed |
| A failed scan's files said **"No problems found in this file."** | Dangerous: broken scans looked like clean code | Only completed scans say this. Failed scans show a red warning and "This file was not fully scanned". |
| Scan history and dashboard showed **0 findings** for failed scans | Looked like a clean result | Shows "-" for scans that did not complete |

## 4. Notes for the team

- **David:** I changed one thing in `SemgrepAnalyzer.php` (passing `PATH`, see above). Also, on a computer without internet, `semgrep --version` waits about 100 seconds trying to check for updates. `requireSemgrep()` in your test calls it without `SEMGREP_ENABLE_VERSION_CHECK=0`, so your tests time out offline. Adding that setting (or running `export SEMGREP_ENABLE_VERSION_CHECK=0` before the tests) fixes it.
- **Victoria:** still to do once PR #3 is merged: repeat test 1 while signed in with a real account, and check a second real account cannot open the first account's scan.
- **Claire:** scan failures are written to the Laravel log (`storage/logs/laravel.log`), not to `security_events`. If you want them as security events, record only the scan id, user id and "scan_failed", never the uploaded code.
- **Everyone:** Semgrep must be installed on any computer that runs scans (`pip install semgrep` or `brew install semgrep`). Without it, every scan correctly shows as Failed.
