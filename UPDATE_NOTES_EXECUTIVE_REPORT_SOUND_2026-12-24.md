# ICT Operations System Update — Executive Reporting & Sound Notifications

## What's updated
- Added an executive management brief to the report detail page and PDF, including helpdesk, maintenance, activity, asset, ERP incident and expenditure indicators.
- Added an Excel export button to report details.
- Added a dedicated `Management Overview` worksheet to each Excel report, with report metadata and period totals. Existing KPI, activity, ticket, inventory, budget, ERP incident and technician performance worksheets remain.
- Notification dropdown now checks for new database notifications every 5 seconds while the signed-in page is open.
- Added an in-app sound toggle beside the notification bell. Sound preference is remembered in the browser. Click the speaker icon once to enable sound; browsers require a user gesture before playing audio.
- Low-stock alerts are now saved to the in-app notification center as well as sent by email.

## Apply
1. Back up the existing project and database.
2. Merge these updated files into the current Laravel project. Preserve `.env`, `storage`, uploaded files and existing production configuration.
3. No database migration is required for these changes; the existing Laravel notifications table is used.
4. Run:
   ```bash
   php artisan optimize:clear
   npm run build
   ```
5. Ensure the web server can access the compiled assets and the user is signed in. Leave the app open for polling-based alerts. The browser sound toggle must be enabled separately on each browser/device.

## Notification behavior
This is authenticated in-app polling (5-second interval), not WebSocket push. It plays a short tone when a new unread database notification appears while the page is open. It does not play while the browser/app is closed or guarantee background delivery. True background push would require service-worker push infrastructure and a push subscription server.
