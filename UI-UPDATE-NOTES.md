# ICT Infrastructure UI update

This update refreshes the authenticated application shell and dashboard presentation.

## Included
- Responsive dark navigation rail with clear infrastructure-oriented groups.
- Permission-aware sidebar: each item is shown only when the signed-in user has its mapped Spatie permission and the named route exists. Empty groups are omitted.
- Cleaner top bar with global search, notification dropdown, and profile/sign-out menu.
- Responsive dashboard with KPI cards, service-desk trend, asset lifecycle chart, ticket workload chart, and site asset distribution.
- Improved shared form/table utility styles and Tom Select presentation.
- Alpine.js is loaded through the Vite entrypoint, avoiding a duplicate CDN Alpine runtime.

## Frontend setup
The project uses Tailwind CSS 4 with `@tailwindcss/vite` 4. The root `tailwindcss` dependency is therefore pinned to the same major version and the old Tailwind PostCSS plugin entry has been removed.

From the project directory run:

```bash
npm install
npm run build
php artisan optimize:clear
```

For development, use `npm run dev` in one terminal and `php artisan serve --port=8001` in another.

No database migration is required for this visual update. Existing routes, controllers, and report data contracts are retained. Backend authorization and department data scoping should still be tested separately; hiding navigation items is a usability measure and does not replace route/controller authorization.
