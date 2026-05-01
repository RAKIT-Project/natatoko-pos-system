## 2025-05-15 - [Redundant In-Memory vs Aggregation Logic]
**Learning:** `getDailySummary` eagerly loads `ShopSession` and `BoxOrder` into memory for the active date and uses collection aggregation, but other methods (`getGlobalProfit`, `getSalesComparison`) were unnecessarily executing new SQL queries for the exact same data during a single request lifecycle.
**Action:** Always check if a request-scoped cache can memoize models that are already loaded in memory to prevent redundant database queries for sums and counts within the same request.
