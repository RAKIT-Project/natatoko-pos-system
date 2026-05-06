## 2024-05-06 - Memoization in Dashboard Service
**Learning:** By utilizing request-scoped memoization for aggregates (getDailySummary), we prevent repeating the same expensive eager-loaded DB queries multiple times per request in different dashboard statistics components (e.g. getBoxOrderStats, getGlobalProfit, getSalesComparison).
**Action:** Always check if underlying models are already loaded into memory before performing database aggregations that can be accomplished with Laravel Collections on the cached data.
