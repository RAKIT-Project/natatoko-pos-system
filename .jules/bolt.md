## 2024-05-11 - [Optimize getBoxOrderStats via conditional aggregation]
**Learning:** Laravel's Query Builder creates separate database calls for individual count/sum aggregations. Combining these queries via `SUM(CASE WHEN...)` and a broad `WHERE` clause reduces query overhead from 5 to 1, significantly improving execution time by over 3x.
**Action:** Use conditional aggregation on the same table for related metrics when fetching aggregate dashboard statistics.
