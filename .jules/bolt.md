
## 2026-05-09 - Combine Multiple Counts and Sums using Conditional Aggregation
**Learning:** In Laravel, executing multiple consecutive `count()` and `sum()` queries on the same table is a common N+1 pattern that inflates database overhead.
**Action:** Use conditional aggregation via `selectRaw("SUM(CASE WHEN...)")` to combine multiple separate queries into a single SQL query. Always remember to add a base `WHERE` clause (e.g. widest date boundary or indexed status) so the database doesn't perform a full table scan.
