# Fixes and deployment checklist

## Included changes

1. Notification Center routes no longer require a separate `notifications.*` permission. They still require authentication and email verification, and all reads, updates, and deletes use the signed-in user's notification relationship. Employees cannot access another employee's notifications by changing an ID.
2. Empty Notification Center pages show the existing empty state instead of a permission error.
3. Field Service Activity now receives a dedicated `source=field_service` marker. Newly submitted field repair work appears separately in generated report pages and PDF/Excel exports. Routine maintenance work orders remain in the maintenance section.
4. Login and application shell styling has been simplified with a lighter navigation surface and restrained colors.
5. Composer's PHP requirement is now `^8.4.1`.
6. Added a notification privacy feature test and a database backup helper.

## Deployment order

1. Back up the production database first. Configure the live `.env` on the server; do not upload `.env copy` or any local environment file.
2. In the hosting control panel, set the website PHP version to **8.4** (minimum 8.4.1). Also select PHP 8.4 for CLI/terminal commands. The web PHP and CLI PHP versions can differ on shared hosting.
3. Upload the source package and run:

   ```bash
   php -v
   composer install --no-dev --optimize-autoloader
   php artisan migrate --force
   php artisan optimize:clear
   npm ci
   npm run build
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   ```

4. Ensure `storage/` and `bootstrap/cache/` are writable by the web-server user.
5. Test notification center access with an ordinary employee account, including a user with no notifications. Confirm that a second employee's notifications never appear.
6. Create a new Field Service Activity and generate a report covering its reported date. Confirm it appears in the web report and both exports.

## Data classification note

The original schema did not identify whether an existing work order was created by the Field Service Activity form or by the Maintenance module. The new migration labels existing records as `maintenance` rather than guessing. Newly submitted field service work is classified accurately from this update onward. Historical field-service work orders need a manual review if they must be reclassified.

## Verification limits

PHP source files and the backup shell script were syntax-checked in the build environment. The upload did not include `vendor/`, `node_modules/`, a production `.env`, or the live database, and Composer is not installed in this build environment; therefore Laravel feature tests, dependency installation, frontend compilation, and a live database dump could not be executed here. Run the deployment commands above on the server after taking the backup.
