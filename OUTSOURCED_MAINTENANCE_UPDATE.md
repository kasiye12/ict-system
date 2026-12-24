# Dashboard and outsourced maintenance update

## Changes
- Fixed ERP KPI department filtering to use `erp_incidents.department_id` rather than a missing `assignee()` relationship query.
- Added `ErpIncident::assignee()` mapped to the existing `assigned_to` column, and made `assigned_to` mass assignable.
- Added an Outsourced Maintenance register with asset, service provider, scope, contract/PO reference, schedule, quotation, approved amount, actual invoice cost, payment status, paid amount and outstanding balance.
- Added reporting-period dashboard totals for approved, actual, paid and outstanding outsourced maintenance costs.
- Added an entry point from Preventive Maintenance to Outsourced Maintenance & Cost Management.

## Apply to your local project
1. Back up your database and current project.
2. Copy the updated project files into your project (or compare and merge them if you have local changes).
3. From the Laravel project root run:

```bash
php artisan migrate
php artisan optimize:clear
php artisan route:clear
php artisan view:clear
php artisan route:list --name=outsourced-maintenance
```

4. Open `/outsourced-maintenance` or use the link on the Preventive Maintenance page.
5. Revisit `/dashboard`.

## Cost-control workflow
- Register the asset and vendor quotation.
- Record the approved amount after authorization.
- Update the status as work progresses.
- On completion, enter the actual invoice cost and invoice number.
- Record payments and keep the remaining balance visible.

The application currently uses its configured currency; no currency symbol was hard-coded.

## Table-name correction (2026-12-23)
The migration and Eloquent's default model table name are now aligned on `outsourced_maintenances`.
A follow-up migration renames the old singular `outsourced_maintenance` table when it exists, so both fresh and previously migrated databases are handled.
