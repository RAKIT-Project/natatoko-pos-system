## 2025-05-04 - SQLite selectRaw cast issue

**Learning:** When using conditional aggregation (SUM(CASE WHEN...)) in Laravel's selectRaw() on SQLite, methods like ->value() or ->pluck() can suffer from casting issues that incorrectly return 0.
**Action:** Always retrieve the full row via ->first() and access attributes manually (e.g., $result->profit) to prevent silent failures. Or use DB::raw with sum() instead.
