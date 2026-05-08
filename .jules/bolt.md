
## 2026-05-08 - [DashboardService Query Optimization]
**Learning:** Multiple simple aggregate queries (like counts and sums) on the same table but with different time boundaries or statuses can cause noticeable delay (e.g. 5 separate queries taking ~14ms vs 1 query taking ~1.9ms).
**Action:** Use conditional aggregation (`SUM(CASE WHEN ...)`) combined with a single broad `WHERE` clause to fetch multiple metrics efficiently without a full table scan. Ensure correct variable bindings and typecasting.
