## 2024-05-20 - [Cleanup Before Commit]
**Learning:** Even if a performance optimization works perfectly and reduces database queries effectively, leaving root-level testing scripts (like `test_optim.php` or `test_all_optimizations.php`) and unintended lockfile modifications (`composer.lock` due to setup commands) blocks a clean pull request.
**Action:** Always clean up temporary debug or profiling scripts using `rm test_*.php` and restore unintended dependency modifications using `git restore composer.lock` before finishing pre-commit steps or submitting a PR.
