<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AssetController;
use App\Http\Controllers\AssetTransferController;
use App\Http\Controllers\AssetDisposalController;
use App\Http\Controllers\InventoryItemController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\WorkPlanController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\DailyIctReportController;
use App\Http\Controllers\WeeklyReportController;
use App\Http\Controllers\PrinterController;
use App\Http\Controllers\SpecializedController;
use App\Http\Controllers\BudgetController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AuditLogController;
use App\Http\Controllers\SystemSettingController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\MasterDataController;
use App\Http\Controllers\PurchaseOrderController;
use App\Http\Controllers\MaintenanceController;
use App\Http\Controllers\OutsourcedMaintenanceController;
use App\Http\Controllers\FieldWorkController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () { return redirect()->route('dashboard'); });

Route::middleware(['auth', 'verified', \App\Http\Middleware\AuthorizeModule::class])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Assets
    Route::resource('assets', AssetController::class);
    Route::post('assets/{asset}/transfer', [AssetTransferController::class, 'store'])->name('assets.transfer');
    Route::post('assets/{asset}/dispose', [AssetDisposalController::class, 'store'])->name('assets.dispose');
    Route::post('assets/{asset}/computer-spec', [AssetController::class, 'updateComputerSpec'])->name('assets.computer-spec');

    // Maintenance & Field Work
    Route::get('maintenance', [MaintenanceController::class, 'index'])->name('maintenance.index');
    Route::post('maintenance/{asset}/log', [MaintenanceController::class, 'logMaintenance'])->name('maintenance.log');
    Route::get('outsourced-maintenance', [OutsourcedMaintenanceController::class, 'index'])->name('outsourced-maintenance.index');
    Route::post('outsourced-maintenance', [OutsourcedMaintenanceController::class, 'store'])->name('outsourced-maintenance.store');
    Route::put('outsourced-maintenance/{outsourcedMaintenance}', [OutsourcedMaintenanceController::class, 'update'])->name('outsourced-maintenance.update');
    Route::get('field-repair', [FieldWorkController::class, 'create'])->name('field.create');
    Route::post('field-repair', [FieldWorkController::class, 'store'])->name('field.store');

    // Inventory
    Route::resource('inventory', InventoryItemController::class);
    Route::post('inventory/{inventory}/adjust', [InventoryItemController::class, 'adjust'])->name('inventory.adjust');

    // Helpdesk
    Route::resource('tickets', TicketController::class);
    Route::post('tickets/{ticket}/rate', [TicketController::class, 'rate'])->name('tickets.rate');
    Route::post('tickets/{ticket}/confirm-resolution', [TicketController::class, 'confirmResolution'])->name('tickets.confirm-resolution');

    // Work Plans
    Route::resource('workplans', WorkPlanController::class);
    Route::post('workplans/{workplan}/activities', [WorkPlanController::class, 'storeActivity'])->name('workplans.activities.store');
    Route::put('workplans/{workplan}/activities/{activity}', [WorkPlanController::class, 'updateActivity'])->name('workplans.activities.update');

    // Reports
    // Daily ICT reports must be registered before the dynamic reports/{report} route.
    Route::get('reports/daily', [DailyIctReportController::class, 'index'])->name('reports.daily');
    Route::get('reports/daily/pdf', [DailyIctReportController::class, 'pdf'])->name('reports.daily.pdf');
    Route::get('reports/daily/excel', [DailyIctReportController::class, 'excel'])->name('reports.daily.excel');
    Route::get('reports/weekly', [WeeklyReportController::class, 'index'])->name('reports.weekly');
    Route::get('reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('reports/create', [ReportController::class, 'create'])->name('reports.create');
    Route::post('reports/generate', [ReportController::class, 'generate'])->name('reports.generate');
    Route::get('reports/{report}', [ReportController::class, 'show'])->name('reports.show');
    Route::get('reports/{report}/pdf', [ReportController::class, 'pdf'])->name('reports.pdf');
    Route::get('reports/{report}/excel', [ReportController::class, 'excel'])->name('reports.excel');
    Route::post('reports/{report}/approve', [ReportController::class, 'approve'])->name('reports.approve');

    // Printers
    Route::resource('printers', PrinterController::class);
    Route::post('printers/{printer}/transactions', [PrinterController::class, 'logTransaction'])->name('printers.transactions');

    // CCTV & ERP
    Route::get('cctv', [SpecializedController::class, 'cctvIndex'])->name('cctv.index');
    Route::post('cctv', [SpecializedController::class, 'cctvStore'])->name('cctv.store');
    Route::get('erp', [SpecializedController::class, 'erpIndex'])->name('erp.index');
    Route::post('erp', [SpecializedController::class, 'erpStore'])->name('erp.store');
    Route::put('erp/{incident}', [SpecializedController::class, 'erpUpdate'])->name('erp.update');
    Route::get('erp/report', [SpecializedController::class, 'erpReport'])->name('erp.report');

    // Procurement
    Route::get('procurement', [PurchaseOrderController::class, 'index'])->name('procurement.index');
    Route::get('procurement/create', [PurchaseOrderController::class, 'create'])->name('procurement.create');
    Route::post('procurement', [PurchaseOrderController::class, 'store'])->name('procurement.store');
    Route::get('procurement/{procurement}', [PurchaseOrderController::class, 'show'])->name('procurement.show');
    Route::post('procurement/{procurement}/approve', [PurchaseOrderController::class, 'approve'])->name('procurement.approve');
    Route::post('procurement/{procurement}/order', [PurchaseOrderController::class, 'markOrdered'])->name('procurement.order');
    Route::post('procurement/{procurement}/receive', [PurchaseOrderController::class, 'receive'])->name('procurement.receive');

    // Budgets
    Route::get('budgets', [BudgetController::class, 'index'])->name('budgets.index');
    Route::post('budgets', [BudgetController::class, 'store'])->name('budgets.store');
    Route::post('budgets/{budget}/expenditure', [BudgetController::class, 'storeExpenditure'])->name('budgets.expenditure');
    Route::get('budgets/sites', [BudgetController::class, 'siteReport'])->name('budgets.sites');

    // Users & Audit & Settings
    Route::resource('users', UserController::class);
    Route::post('users/import', [UserController::class, 'import'])->name('users.import');
    Route::get('audit-logs', [AuditLogController::class, 'index'])->name('audit.index');
    
    Route::get('settings', [SystemSettingController::class, 'index'])->name('settings.index');
    Route::post('settings', [SystemSettingController::class, 'update'])->name('settings.update');
    Route::post('settings/backup', [SystemSettingController::class, 'backup'])->name('settings.backup');
    Route::get('settings/backups', [SystemSettingController::class, 'viewBackups'])->name('settings.backups');
    Route::get('settings/backups/{name}/download', [SystemSettingController::class, 'downloadBackup'])->name('settings.backups.download');
    Route::delete('settings/backups/{name}', [SystemSettingController::class, 'deleteBackup'])->name('settings.backups.delete');

        // Master Data
    Route::get('master-data', [MasterDataController::class, 'index'])->name('master.index');
    
    Route::post('master-data/branch', [MasterDataController::class, 'storeBranch'])->name('master.branch');
    Route::put('master-data/branch/{branch}', [MasterDataController::class, 'updateBranch'])->name('master.branch.update');
    Route::delete('master-data/branch/{branch}', [MasterDataController::class, 'destroyBranch'])->name('master.branch.destroy');

    Route::post('master-data/department', [MasterDataController::class, 'storeDepartment'])->name('master.department');
    Route::put('master-data/department/{department}', [MasterDataController::class, 'updateDepartment'])->name('master.department.update');
    Route::delete('master-data/department/{department}', [MasterDataController::class, 'destroyDepartment'])->name('master.department.destroy');

    Route::post('master-data/project', [MasterDataController::class, 'storeProject'])->name('master.project');
    Route::put('master-data/project/{project}', [MasterDataController::class, 'updateProject'])->name('master.project.update');
    Route::delete('master-data/project/{project}', [MasterDataController::class, 'destroyProject'])->name('master.project.destroy');

    Route::post('master-data/location', [MasterDataController::class, 'storeLocation'])->name('master.location');
    Route::put('master-data/location/{location}', [MasterDataController::class, 'updateLocation'])->name('master.location.update');
    Route::delete('master-data/location/{location}', [MasterDataController::class, 'destroyLocation'])->name('master.location.destroy');

    Route::post('master-data/asset-category', [MasterDataController::class, 'storeAssetCategory'])->name('master.asset-category');
    Route::put('master-data/asset-category/{assetCategory}', [MasterDataController::class, 'updateAssetCategory'])->name('master.asset-category.update');
    Route::delete('master-data/asset-category/{assetCategory}', [MasterDataController::class, 'destroyAssetCategory'])->name('master.asset-category.destroy');

    Route::post('master-data/inventory-category', [MasterDataController::class, 'storeInventoryCategory'])->name('master.inventory-category');
    Route::put('master-data/inventory-category/{inventoryCategory}', [MasterDataController::class, 'updateInventoryCategory'])->name('master.inventory-category.update');
    Route::delete('master-data/inventory-category/{inventoryCategory}', [MasterDataController::class, 'destroyInventoryCategory'])->name('master.inventory-category.destroy');

    Route::post('master-data/ticket-category', [MasterDataController::class, 'storeTicketCategory'])->name('master.ticket-category');
    Route::put('master-data/ticket-category/{ticketCategory}', [MasterDataController::class, 'updateTicketCategory'])->name('master.ticket-category.update');
    Route::delete('master-data/ticket-category/{ticketCategory}', [MasterDataController::class, 'destroyTicketCategory'])->name('master.ticket-category.destroy');

    Route::post('master-data/activity-category', [MasterDataController::class, 'storeActivityCategory'])->name('master.activity-category');
    Route::put('master-data/activity-category/{activityCategory}', [MasterDataController::class, 'updateActivityCategory'])->name('master.activity-category.update');
    Route::delete('master-data/activity-category/{activityCategory}', [MasterDataController::class, 'destroyActivityCategory'])->name('master.activity-category.destroy');


    // Global Search
    Route::get('global-search', [SearchController::class, 'globalSearch'])->name('global.search');

    Route::get('notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::get('notifications/all', [NotificationController::class, 'listAll'])->name('notifications.all');
    Route::delete('notifications/{id}', [NotificationController::class, 'destroy'])->name('notifications.destroy');
    Route::post('notifications/{id}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::post('notifications/mark-all', [NotificationController::class, 'markAllAsRead'])->name('notifications.markAll');

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
