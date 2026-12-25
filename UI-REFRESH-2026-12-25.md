# ICTOPS UI refresh — 2026-12-25

## Included
- Reworked the sign-in screen into a responsive, high-contrast two-panel layout with a simpler form, clear labels, accessible password visibility control, validation feedback, and mobile branding.
- Updated the application shell to use a 280px desktop navigation rail, a flex-constrained independently scrolling menu, a compact fixed profile footer, and overflow-safe main content.
- The active navigation link is brought into view when the page loads, so long role-filtered menus do not strand the user at the top of the list.
- Refined the Work Plans page heading, action area, table spacing, and empty state presentation.
- Preserved existing authentication routes, permission checks, navigation route names, and application modules.

## Navigation visibility
Navigation links remain permission-aware. The sidebar shows all links the signed-in user's role is authorized to access; it intentionally does not expose restricted modules to users without the corresponding permission. The navigation area scrolls independently from the user profile footer.

## Deployment
1. Back up the live database and current application files.
2. Upload and extract this project, preserving the production `.env` on the server.
3. Use PHP 8.4.1 or newer and install dependencies with `composer install --no-dev --optimize-autoloader`.
4. Build front-end assets with `npm ci && npm run build` in an environment with Node.js/npm.
5. Run `php artisan optimize:clear`, then `php artisan config:cache`, `php artisan route:cache`, and `php artisan view:cache`.
6. Test login, password reset, mobile navigation, every role's permitted menu, and key workflows before switching production traffic.

No production database dump is included. Generate it from the production host using the documented database backup procedure.
