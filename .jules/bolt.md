## 2026-04-24 - Redundant Aggregate Queries in Dashboard
**Learning:** Multiple dashboard components calculate identical aggregates (e.g., today's box sales) leading to redundant database queries. Fetching models just to calculate an aggregate also leads to unnecessary hydration.
**Action:** Use centralized memoized properties within the Service layer for request-scoped caching of aggregates, and reuse these cached aggregates in Controllers rather than calling methods that hydrate full model collections.
