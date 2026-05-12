## 2024-05-13 - Conditional Aggregation Optimization
**Learning:** Combining multiple aggregate queries using conditional aggregation (`SUM(CASE WHEN...)`) is an effective way to optimize database calls in Laravel. However, doing so without a `GROUP BY` clause will always return a row (with NULLs if no matches), so `->first()` handles the result safely without causing errors on null.
**Action:** Use this pattern to reduce query latency on dashboards, but ensure you include an outer `WHERE` clause (e.g., date boundary) so the DB avoids scanning the entire table.

## 2024-05-13 - Composer Updates in Local Env
**Learning:** If Composer fails due to missing PHP version platform reqs, running `composer update --ignore-platform-req=php` works to bootstrap the environment, but it heavily modifies `composer.lock` and upgrades core frameworks. Committing this lockfile violates isolation principles for single-PR performance tweaks.
**Action:** When updating composer dependencies to make tests run in the sandbox, ALWAYS run `git checkout composer.lock composer.json` before creating a pull request.
