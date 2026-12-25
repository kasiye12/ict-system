# Maintenance, Field Repair and ERP Role Access Update

## What changed
- Maintenance dashboard now includes a Field Repair / Maintenance Log with recent work orders, asset, work type, problem/work performed, assigned technician, report date, status and calculated total cost.
- Added open, in-progress and completed work-order counters and a direct Field Repair entry point.
- Corrected ERP navigation to use `erp.view` rather than the unrelated `helpdesk.view` permission; CCTV navigation now uses `cctv.view`.
- Added ERP create/edit/export permission checks to the ERP screen so unavailable actions are not displayed.
- Activated `AuthorizeModule` on authenticated, verified application routes. The middleware now maps ERP, CCTV, printers, budgets, maintenance, outsourced maintenance and other application areas to their own permission namespaces.
- Expanded seeded permissions and roles, including Maintenance Supervisor and ERP Support Officer. Existing role names remain available.

## Apply
Back up the project and database, merge the updated files, then run:

```bash
php artisan migrate --force
php artisan db:seed --class=RolePermissionSeeder --force
php artisan optimize:clear
npm run build
```

The role seeder synchronizes permissions for the roles it manages. Review existing user-role assignments after seeding. Assign the new roles through Users & Access.

## Role overview
- Admin: full access (middleware administrator bypass).
- ICT Manager: broad read/report/approval access, including ERP visibility and reporting.
- ICT Officer: operational maintenance, assets, inventory, helpdesk and ERP access.
- ICT Technician: maintenance, field service and helpdesk work.
- Maintenance Supervisor: maintenance and asset operations, inventory and reports.
- ERP Support Officer: ERP incident create/update and report access.
- Storekeeper / Procurement Officer / Finance Officer / Department Manager / Employee: permissions limited by the seeded module/action matrix.

## Notes
- The work-order list uses existing `work_orders` data; no new work-order table migration is introduced.
- This environment did not include `vendor/` or a configured database, so Laravel feature tests and runtime route checks could not be executed here. Run the commands above in the deployed project and test each role with a non-admin account.
