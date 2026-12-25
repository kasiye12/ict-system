# Daily ICT Reports module

This update adds a Daily ICT Support & Operations Reports module to the Laravel application.

## Features
- Daily activity entry using the supplied workbook's fields: Gregorian/Ethiopian date, site/department, category, task title, work description, status, priority, hours, ICT officer, requester and remarks.
- Date-filtered daily register with task/status/hour summaries.
- Printable daily report (browser Print / Save as PDF).
- CSV export that opens in Microsoft Excel.
- Sidebar navigation and permission enforcement through the existing `reports` permissions.
- ICT Technician role receives report view/create permissions after the role seeder is run.

## Deployment
1. Back up the application files and database.
2. Upload and extract this project update, preserving your existing `.env` file and `storage` contents.
3. Run:
   ```bash
   php artisan migrate --force
   php artisan db:seed --class=RolePermissionSeeder --force
   php artisan optimize:clear
   ```
   If your hosting terminal's `php` points to the wrong version, use your PHP 8.4 CLI executable, for example:
   ```bash
   /opt/cpanel/ea-php84/root/usr/bin/php artisan migrate --force
   /opt/cpanel/ea-php84/root/usr/bin/php artisan db:seed --class=RolePermissionSeeder --force
   /opt/cpanel/ea-php84/root/usr/bin/php artisan optimize:clear
   ```
4. Sign in with an account that has `reports.view` and `reports.create` permissions.
5. Open **Governance & insights → Daily ICT reports**.

## Notes
- This adds a new `daily_ict_logs` table and does not delete or modify existing report records.
- Daily entries are newly entered in the ERP. The previously supplied Excel workbook's historical 26 entries are not automatically imported by this module.
- CSV export is Excel-compatible. The daily report screen can be printed or saved as PDF through the browser.
- Run the role seeder only after reviewing its existing behavior in your production environment, since it synchronizes permissions for the roles it manages.
