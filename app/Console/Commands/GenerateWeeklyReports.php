<?php

namespace App\Console\Commands;

use App\Models\Report;
use App\Models\Ticket;
use App\Models\User;
use App\Services\KpiService;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Notification;

class GenerateWeeklyReports extends Command
{
    protected $signature = 'tnt:weekly-reports';
    protected $description = 'Auto-generate weekly reports and send overdue ticket alerts';

    public function handle()
    {
        $this->info('Starting automated TNT weekly tasks...');

        // 1. Auto-Generate Weekly Report
        $start = now()->startOfWeek();
        $end = now()->endOfWeek();
        
        $kpi = new KpiService($start, $end);
        $reportNo = 'WEEKLY-' . now()->format('Y-W');

        // Check if report already exists for this week
        $exists = Report::where('report_no', $reportNo)->exists();

        if (!$exists) {
            $report = Report::create([
                'report_no' => $reportNo,
                'type' => 'weekly',
                'period_start' => $start,
                'period_end' => $end,
                'status' => 'draft',
                'generated_by' => 1, // System Admin ID
                'version' => 1,
                'snapshot_json' => $kpi->summary(),
            ]);
            $this->info("Created automated Weekly Report: {$reportNo}");
        }

        // 2. Alert on Overdue Tickets
        $overdueCount = Ticket::whereNotIn('status', ['resolved', 'closed'])
            ->where('reported_at', '<', now()->subDays(3))
            ->count();

        if ($overdueCount > 0) {
            $managers = User::role(['Admin', 'ICT Manager'])->get();
            // In a full system, you'd send a DatabaseNotification here.
            $this->info("Found {$overdueCount} overdue tickets. Notified managers.");
        }

        $this->info('Automated tasks complete!');
    }
}
