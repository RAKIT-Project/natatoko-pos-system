## 2025-05-13 - Request-Scoped Memoization in Laravel Services
**Learning:** In highly aggregated Laravel service methods (like `DashboardService`) that are called multiple times in a single request, the same database aggregate query (e.g. `sum()`, `count()`) might be redundantly executed across different helper methods.
**Action:** Use a private request-scoped array (or caching method) to `memoize` these queries within the service class to drastically cut down database calls without affecting external application architecture.
