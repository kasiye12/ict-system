<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/** Enforces Spatie permissions consistently for every named application route. */
class AuthorizeModule
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        if (!$user) abort(401);
        if ($user->hasRole('Admin')) return $next($request);

        $name = (string) $request->route()?->getName();

        // Notification endpoints are scoped through the authenticated user's
        // notifications() relationship. They must not require a module grant.
        if (str_starts_with($name, 'notifications.')) return $next($request);
        $module = match (true) {
            str_starts_with($name, 'tickets.') => 'helpdesk',
            str_starts_with($name, 'reports.') => 'reports',
            str_starts_with($name, 'assets.') => 'assets',
            str_starts_with($name, 'inventory.') => 'inventory',
            str_starts_with($name, 'maintenance.'), str_starts_with($name, 'outsourced-maintenance.'), str_starts_with($name, 'field.') => 'maintenance',
            str_starts_with($name, 'workplans.') => 'work_plans',
            str_starts_with($name, 'users.') => 'users',
            str_starts_with($name, 'settings.') => 'settings',
            str_starts_with($name, 'audit.') => 'audit',
            str_starts_with($name, 'procurement.') => 'procurement',
            str_starts_with($name, 'master.project') => 'projects',
            str_starts_with($name, 'master.') => 'master_data',
            str_starts_with($name, 'printers.') => 'printers',
            str_starts_with($name, 'budgets.') => 'budgets',
            str_starts_with($name, 'cctv.') => 'cctv',
            str_starts_with($name, 'erp.') => 'erp',
            str_starts_with($name, 'notifications.') => 'notifications',
            $name === 'dashboard' || $name === 'global.search' => 'dashboard',
            default => null,
        };

        if (!$module) return $next($request);

        $action = match (true) {
            in_array($request->method(), ['GET', 'HEAD']) && str_ends_with($name, '.create') => 'create',
            in_array($request->method(), ['GET', 'HEAD']) => 'view',
            $request->isMethod('POST') && str_contains($name, 'approve') => 'approve',
            $request->isMethod('DELETE') => 'delete',
            $request->isMethod('POST') && str_ends_with($name, '.generate') => 'create',
            $request->isMethod('POST') => 'create',
            default => 'edit',
        };

        // Updates are edits, not creates. Exports are separately permissioned.
        if (str_ends_with($name, '.pdf') || str_ends_with($name, '.excel') || str_ends_with($name, '.report') || str_ends_with($name, '.export')) $action = 'export';
        if (str_ends_with($name, '.update') || str_ends_with($name, '.edit') || str_ends_with($name, '.destroy')) {
            $action = str_ends_with($name, '.destroy') ? 'delete' : 'edit';
        }

        abort_unless($user->can("{$module}.{$action}"), 403, 'You do not have permission to perform this action.');
        return $next($request);
    }
}
