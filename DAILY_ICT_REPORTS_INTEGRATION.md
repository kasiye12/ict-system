# Daily ICT Reports — Help Desk + Field Service Integration

This update replaces the old manual daily log page with a read-only consolidated report sourced from existing ERP records.

## Data sources
- Help Desk: `tickets`, assigned technician (`assigned_to`), requester, department, reported date, priority, status, description and resolution.
- Field Service: `work_orders`, assigned technician (`assigned_to`), related asset and the asset's department, reported/completed dates, type, status, problem and work performed.

The daily ticket list uses `tickets.reported_at`. Field Service includes work orders reported on the selected date or completed on the selected date. Work order department is taken from the linked asset because `work_orders` has no `department_id` column in this project schema.

## Filters and exports
- Reporting date
- Technician
- Department
- PDF via DomPDF
- XLSX via Laravel Excel (Maatwebsite)

The existing project dependencies already include `barryvdh/laravel-dompdf` and `maatwebsite/excel`.

## Access
The routes remain under the authenticated `AuthorizeModule` middleware and use `reports.view` / `reports.export`. The permission seeder now defines `Help Desk Officer` and `Field Technician` roles with the corresponding module permissions. Assign the roles to users in the existing Users/Roles interface.

## Deploy
1. Back up the live application and database.
2. Upload and extract the updated project files, preserving the live `.env` and user uploads.
3. Run `php artisan optimize:clear`.
4. Run `php artisan db:seed --class=RolePermissionSeeder --force` to create the two roles and permissions.
5. Assign `Help Desk Officer`, `Field Technician`, or `ICT Manager` roles to the appropriate users.
6. Visit Reports → Daily ICT Report. There is no daily activity create form; report data comes from tickets and work orders.

No new database table or migration is required for this integration.
