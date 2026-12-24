# ICT System Update — 23 December 2026

## Included
- Sidebar navigation now filters each menu item using the matching Spatie permission. Empty menu groups are hidden.
- Report generation includes an optional searchable technician selector. Leaving it blank includes all technicians.
- Technician selection is saved on each report and filters assigned tickets, maintenance work orders, and activities.
- Report details and PDF include a ten-column technician performance summary.
- Excel export includes a dedicated Technician Performance sheet with the same ten indicators.
- Date-based report queries include the full final reporting date.

## Apply update
1. Back up the database and project folder.
2. Copy the updated files into the existing Laravel project, preserving `.env`, `storage`, and existing user uploads.
3. Run `php artisan migrate` to add the nullable `technician_id` field to reports.
4. Run `php artisan optimize:clear`.
5. Run `npm run build` if frontend assets are deployed from source.

## Permission mapping
The sidebar uses the project's existing Spatie permission names, including `dashboard.view`, `helpdesk.view`, `work_plans.view`, `assets.view`, `maintenance.view`, `inventory.view`, `procurement.view`, `reports.view`, `users.view`, `audit.view`, and `settings.view` / `settings.edit`.

Hiding a sidebar link is a user-interface control, not a replacement for route/controller authorization. Continue enforcing permissions in controllers or route middleware for every protected operation.
