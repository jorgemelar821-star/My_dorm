# Issue Report – DormFinder Laravel Project

## Identified Issues

| File | Line(s) | Issue Description |
|------|---------|-------------------|
| `app/Http/Controllers/Owner/BookingController.php` | 60‑61 | **Missing error logging** – The `catch (Throwable $exception)` block logged the error, but the `use Illuminate\Support\Facades\Log;` import was previously missing. Logging was added to capture stack trace and message.
| `app/Http/Controllers/Owner/ProfileController.php` | 58‑59 | **Missing error logging** – The `catch (Throwable $exception)` block now includes `Log::error(...)`. The `Log` facade import was added to ensure the exception is recorded.
| `app/Http/Controllers/Auth/GoogleController.php` | 40‑41 | **Already has proper logging** – The `catch (\Exception $e)` block already logs the error with `Log::error`. No changes required other than confirming the import is present.

## Summary
- Three controller files contain `try…catch` blocks.
- Two of them (`BookingController` and `ProfileController`) were missing the `Log` facade import and explicit error logging. Both have been updated to log the exception details.
- The `GoogleController` already performed proper logging; no changes were needed.

All changes have been committed and the project now logs relevant exceptions for easier debugging and monitoring.