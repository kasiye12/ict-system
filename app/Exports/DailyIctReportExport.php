<?php
namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithTitle;

class DailyIctReportExport implements FromArray, WithTitle
{
    public function __construct(private array $report) {}
    public function title(): string { return 'Daily ICT Report'; }

    public function array(): array
    {
        $rows = [
            ['TNT CONSTRUCTIONS - DAILY ICT REPORT'],
            ['Reporting date', $this->report['date']],
            [],
            ['HELP DESK SUMMARY','Count'],
            ['Tickets received', $this->report['summary']['tickets_total']],
            ['Resolved / closed', $this->report['summary']['tickets_resolved']],
            ['Pending / active', $this->report['summary']['tickets_pending']],
            ['Escalated', $this->report['summary']['tickets_escalated']],
            [],
            ['HELP DESK TICKETS'],
            ['Ticket No','Reported At','Requester','Department','Assigned Technician','Priority','Status','Description','Resolution'],
        ];
        foreach ($this->report['tickets'] as $t) $rows[] = [
            $t->ticket_no, optional($t->reported_at)->format('Y-m-d H:i'), $t->requester?->name,
            $t->department?->name, $t->assignee?->name, $t->priority, $t->status, $t->description, $t->resolution,
        ];
        array_push($rows, [], ['FIELD SERVICE SUMMARY','Count'],
            ['Field jobs', $this->report['summary']['field_total']],
            ['Completed / verified', $this->report['summary']['field_completed']],
            ['Outstanding', $this->report['summary']['field_outstanding']],
            [], ['FIELD SERVICE / WORK ORDERS'],
            ['WO No','Reported At','Asset','Department','Technician','Type','Status','Problem','Work Performed']);
        foreach ($this->report['orders'] as $w) $rows[] = [
            $w->wo_number, optional($w->reported_at)->format('Y-m-d H:i'), $w->asset?->name,
            $w->asset?->department?->name, $w->assignee?->name, $w->type, $w->status, $w->problem, $w->work_performed,
        ];
        return $rows;
    }
}
