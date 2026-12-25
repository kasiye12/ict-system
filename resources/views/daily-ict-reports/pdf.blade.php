<!doctype html><html><head><meta charset="utf-8"><style>
body{font-family:DejaVu Sans,sans-serif;font-size:9px;color:#1e293b}h1{font-size:18px}h2{font-size:13px;margin-top:20px}table{width:100%;border-collapse:collapse;margin-top:8px}th,td{border:1px solid #cbd5e1;padding:5px;text-align:left;vertical-align:top}th{background:#e2e8f0}.summary td{font-size:11px;font-weight:bold}
</style></head><body>
<h1>TNT CONSTRUCTIONS — DAILY ICT REPORT</h1><p>Reporting date: {{ $date }} | Generated: {{ now()->format('Y-m-d H:i') }}</p>
<h2>Help Desk Summary</h2><table class="summary"><tr><td>Received: {{ $summary['tickets_total'] }}</td><td>Resolved / closed: {{ $summary['tickets_resolved'] }}</td><td>Pending / active: {{ $summary['tickets_pending'] }}</td><td>Escalated: {{ $summary['tickets_escalated'] }}</td></tr></table>
<table><thead><tr><th>Ticket</th><th>Reported</th><th>Requester</th><th>Department</th><th>Technician</th><th>Priority</th><th>Status</th><th>Description / resolution</th></tr></thead><tbody>
@foreach($tickets as $t)<tr><td>{{ $t->ticket_no }}</td><td>{{ optional($t->reported_at)->format('H:i') }}</td><td>{{ $t->requester?->name }}</td><td>{{ $t->department?->name }}</td><td>{{ $t->assignee?->name ?? 'Unassigned' }}</td><td>{{ $t->priority }}</td><td>{{ $t->status }}</td><td>{{ $t->description }}<br>{{ $t->resolution }}</td></tr>@endforeach
</tbody></table>
<h2>Field Service Summary</h2><table class="summary"><tr><td>Jobs: {{ $summary['field_total'] }}</td><td>Completed / verified: {{ $summary['field_completed'] }}</td><td>Outstanding: {{ $summary['field_outstanding'] }}</td></tr></table>
<table><thead><tr><th>Work order</th><th>Reported</th><th>Asset</th><th>Department</th><th>Technician</th><th>Type</th><th>Status</th><th>Work performed</th></tr></thead><tbody>
@foreach($orders as $w)<tr><td>{{ $w->wo_number }}</td><td>{{ optional($w->reported_at)->format('H:i') }}</td><td>{{ $w->asset?->name }}</td><td>{{ $w->asset?->department?->name }}</td><td>{{ $w->assignee?->name ?? 'Unassigned' }}</td><td>{{ $w->type }}</td><td>{{ $w->status }}</td><td>{{ $w->work_performed ?: $w->problem }}</td></tr>@endforeach
</tbody></table></body></html>
