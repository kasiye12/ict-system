<?php
namespace App\Providers;

use App\Models\Asset;
use App\Models\PurchaseOrder;
use App\Models\WorkOrder;
use App\Observers\AuditableObserver;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {
        Asset::observe(AuditableObserver::class);
        WorkOrder::observe(AuditableObserver::class);
        PurchaseOrder::observe(AuditableObserver::class);
    }
}
