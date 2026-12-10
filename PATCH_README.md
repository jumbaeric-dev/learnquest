# LearnQuest Family Dashboard — Phase 2

This package continues from `LearnQuest-parent-child-visual-refresh-phase1.zip`.

## Included

- Parent dashboard redesigned into a family learning overview with a welcome hero, weekly summary metrics, seven-day activity chart, and clearer child progress cards.
- `ParentDashboardService` now returns a timezone-aware seven-day `daily_activity` series, including zero-activity days.
- Child portal receives shared LQDS visual polish for card surfaces, text hierarchy, progress controls, navigation focus states, and mobile spacing while retaining its existing child-facing theme and components.
- Added a feature test for the seven-day activity series.
- Updated production CSS bundle and Vite manifest to serve the new stylesheet.

## Files changed

- `app/Services/ParentPortal/ParentDashboardService.php`
- `resources/views/livewire/parent-portal/dashboard/index.blade.php`
- `resources/css/lqds/screens/parent-portal.css`
- `resources/css/lqds/screens/dashboard.css`
- `tests/Feature/ParentDashboardTest.php`
- `public/build/assets/app-learnquest-family-dashboard-v2.css`
- `public/build/manifest.json`

## Verification

- PHP syntax checks passed for the service and feature test.
- ZIP integrity checked after packaging.
- Vite manifest points to the new compiled CSS asset.
- Full Laravel feature tests and browser rendering were not run because this archive does not include `vendor/` or `node_modules/`.

After deployment, run `php artisan optimize:clear` and hard-refresh the browser. No database migration is required.
