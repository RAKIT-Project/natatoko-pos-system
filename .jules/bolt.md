## 2025-01-01 - Optimize DashboardService BoxOrderStats
**Learning:** By combining multiple single database queries for the same model with different conditions (like counting, summing for today vs month vs pending) into one single `selectRaw` with conditional aggregations (`CASE WHEN`), we can significantly reduce the query time and database load.
**Action:** Always look for opportunities to combine multiple count/sum queries on the same table into a single query using conditional aggregations.
