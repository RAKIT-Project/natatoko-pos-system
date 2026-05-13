1. **Analyze performance issue in `DashboardService`**: The `DashboardController::index()` method calls multiple methods from `DashboardService` (e.g., `getDailySummary`, `getBoxOrderStats`, `getSalesComparison`, `getGlobalProfit`) that execute multiple redundant queries against the `box_orders` and `shop_sessions`/`daily_consignments` tables. For example, `BoxOrder::whereDate('created_at', $today)` is queried at least 5 different times (for count, sum, profit, etc.), and similarly for `shop_sessions` for today and this month.
2. **Implement Request-Scoped Memoization in `DashboardService`**: Add a private `$memo = []` property and a `memoize(string $key, callable $callback)` method to cache the results of these repetitive queries during the lifecycle of a single request.
3. **Refactor duplicated queries**:
   - Update `getSalesComparison` to use `memoize` for today's and yesterday's session/box sales.
   - Update `getBoxOrderStats` to use `memoize` for today's orders/revenue and month's orders/revenue.
   - Update `getGlobalProfit` to use `memoize` for today's and month's session/box profit.
4. **Verify Optimization**: Ensure the test suite passes, the dashboard loads correctly, and the number of database queries drops significantly (from ~47 to a much lower number).
5. **Create Journal Entry**: Log the use of Request-Scoped Memoization in Laravel Services.
