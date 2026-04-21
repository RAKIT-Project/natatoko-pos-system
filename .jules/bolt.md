## 2024-05-18 - Full Table Scans in Conditional Aggregation
**Learning:** Combining multiple aggregate queries into a single `selectRaw` using `SUM(CASE WHEN...)` can inadvertently cause a full table scan if a bounding `WHERE` clause is omitted.
**Action:** Always wrap conditional aggregations with a base `WHERE` clause that covers the widest necessary boundaries (e.g., the oldest date or required statuses) to ensure the database can utilize indexes before evaluating the `CASE` statements.
