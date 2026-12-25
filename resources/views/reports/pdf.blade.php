<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>TNT ICT Report</title>
    <style>
        @page { size: A4 landscape; margin: 15mm; }
        body { font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; font-size: 11px; color: #333; line-height: 1.5; }
        .header { width: 100%; border-bottom: 3px solid #1e3a8a; padding-bottom: 10px; margin-bottom: 20px; }
        .header td { border: none; padding: 0; vertical-align: middle; }
        .logo-img { max-height: 60px; max-width: 80px; }
        .company-name { font-size: 20px; font-weight: 900; color: #1e3a8a; margin: 0; }
        .company-sub { font-size: 9px; color: #92400e; text-transform: uppercase; letter-spacing: 1px; margin: 2px 0 0 0; }
        .report-title h2 { font-size: 14px; margin: 0; color: #0f172a; text-transform: uppercase; }
        
        table { width: 100%; border-collapse: collapse; margin-top: 10px; page-break-inside: auto; }
        tr { page-break-inside: avoid; page-break-after: auto; }
        th { background: #e2e8f0; color: #1e293b; font-weight: bold; text-align: left; padding: 8px; border: 1px solid #cbd5e1; font-size: 10px; text-transform: uppercase; }
        td { padding: 8px; border: 1px solid #e2e8f0; vertical-align: top; font-size: 10px; }
        
        .section-title { font-size: 13px; font-weight: bold; color: #1e3a8a; border-left: 4px solid #d97706; padding-left: 8px; margin-top: 25px; margin-bottom: 5px; text-transform: uppercase; page-break-after: avoid; }
        .signatures { width: 100%; margin-top: 40px; page-break-inside: avoid; }
        .signatures td { width: 33%; border: none; padding: 15px; text-align: center; }
        .sign-line { border-top: 1px solid #333; margin-top: 50px; margin-bottom: 5px; }
        .page-break { page-break-after: always; }
        .footer { position: fixed; bottom: 0; left: 0; right: 0; text-align: center; font-size: 8px; color: #94a3b8; border-top: 1px solid #e2e8f0; padding-top: 5px; }
    </style>
</head>
<body>

    <!-- HEADER -->
    <div class="header">
        <table>
            <tr>
                <td style="width: 90px;"><img src="{{ $logoData }}" class="logo-img" alt="TNT Logo"></td>
                <td>
                    <h1 class="company-name">TNT CONSTRUCTION & TRADING PLC</h1>
                    <p class="company-sub">ICT Department — {{ ucfirst($report->type) }} Performance Report</p>
                </td>
                <td class="report-title" style="text-align: right;">
                    <h2>{{ $report->report_no }}</h2>
                    <p style="font-size: 9px; color: #64748b;">{{ $report->period_start->format('M d, Y') }} - {{ $report->period_end->format('M d, Y') }}</p>
                </td>
            </tr>
        </table>
    </div>

    <div class="section-title">Executive Management Brief</div>
    <p>{{ $executiveSummary['period_observation'] }}</p>
    <table>
        <thead><tr><th>Management Indicator</th><th>Reported Result</th><th>Context</th></tr></thead>
        <tbody>
            <tr><td>Helpdesk tickets</td><td>{{ $executiveSummary['tickets_total'] }}</td><td>{{ $executiveSummary['tickets_resolved'] }} resolved; {{ $executiveSummary['tickets_open'] }} open</td></tr>
            <tr><td>Maintenance work orders</td><td>{{ $executiveSummary['maintenance_total'] }}</td><td>{{ $executiveSummary['maintenance_completed'] }} completed or verified</td></tr>
            <tr><td>Field service activities</td><td>{{ $executiveSummary['field_service_total'] }}</td><td>{{ $executiveSummary['field_service_completed'] }} completed or verified</td></tr>
            <tr><td>Department activities</td><td>{{ $executiveSummary['activities_total'] }}</td><td>{{ $executiveSummary['activities_completed'] }} completed</td></tr>
            <tr><td>New ICT assets</td><td>{{ $executiveSummary['assets_registered'] }}</td><td>Registered during this reporting period</td></tr>
            <tr><td>ERP incidents</td><td>{{ $executiveSummary['erp_incidents'] }}</td><td>Recorded during this reporting period</td></tr>
            <tr><td>ICT expenditure</td><td>{{ number_format($executiveSummary['expenditure_total'], 2) }} ETB</td><td>Recorded expenditure during this period</td></tr>
        </tbody>
    </table>
    <p style="font-size:9px;color:#64748b;">Management note: figures represent records available in the ICT system for the stated period. They should be interpreted alongside operational context and any work not recorded in the system.</p>

    <!-- 1. KPIs -->
    <div class="section-title">1. Executive KPI Summary</div>
    <table>
        <thead><tr><th style="width: 30%">KPI Metric</th><th style="width: 15%">Value</th><th style="width: 55%">Definition</th></tr></thead>
        <tbody>
            @foreach($report->snapshot_json as $key => $metric)
            <tr>
                <td style="font-weight: bold; color: #1e293b;">{{ ucwords(str_replace('_', ' ', $key)) }}</td>
                <td>@if($metric['value'] === null) <span style="color: #94a3b8; font-style: italic;">No Data</span> @else <span style="font-size: 12px; font-weight: bold; color: #2563eb;">{{ is_numeric($metric['value']) ? number_format($metric['value'], 2) : $metric['value'] }}</span> @endif</td>
                <td>{{ $metric['definition'] }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <!-- TECHNICIAN PERFORMANCE -->
    <div class="section-title">2. Technician Performance & Workload (10 Indicators)</div>
    <table>
        <thead><tr><th>Technician</th><th>Tickets Assigned</th><th>Resolved</th><th>Open</th><th>Work Orders</th><th>Maint. Completed</th><th>Activities</th><th>Activities Done</th><th>Downtime (min)</th><th>Maint. Cost (ETB)</th></tr></thead>
        <tbody>
            @forelse($technicianSummary as $row)
            <tr><td>{{ $row->technician }}</td><td>{{ $row->tickets_assigned }}</td><td>{{ $row->tickets_resolved }}</td><td>{{ $row->tickets_open }}</td><td>{{ $row->work_orders }}</td><td>{{ $row->maintenance_completed }}</td><td>{{ $row->activities_assigned }}</td><td>{{ $row->activities_completed }}</td><td>{{ number_format($row->downtime_minutes) }}</td><td>{{ number_format($row->maintenance_cost, 2) }}</td></tr>
            @empty
            <tr><td colspan="10" style="text-align:center">No technician work assigned in this period.</td></tr>
            @endforelse
        </tbody>
    </table>

    <!-- 2. FINANCIALS -->
    <div class="page-break"></div>
    <div class="section-title">3. Financial Expenditures</div>
    <table>
        <thead><tr><th style="width: 15%">Date</th><th style="width: 25%">Category</th><th style="width: 40%">Description / Site</th><th style="width: 20%">Amount (ETB)</th></tr></thead>
        <tbody>
            @forelse($expenditures as $exp)
            <tr><td>{{ $exp->expense_date->format('M d, Y') }}</td><td style="font-weight: bold;">{{ $exp->category }}</td><td>{{ $exp->description }} <br><span style="color:#64748b; font-size:9px;">Site: {{ $exp->project->name ?? 'Head Office' }}</span></td><td style="text-align: right; font-weight: bold; color: #dc2626;">{{ number_format($exp->amount, 2) }}</td></tr>
            @empty
            <tr><td colspan="4" style="text-align: center; color: #94a3b8;">No expenditures.</td></tr>
            @endforelse
        </tbody>
    </table>

    <!-- 3. ASSETS -->
    <div class="section-title">4. New ICT Assets Registered</div>
    <table>
        <thead><tr><th style="width: 15%">Asset Code</th><th style="width: 30%">Asset Name</th><th style="width: 20%">Category</th><th style="width: 20%">Serial Number</th><th style="width: 15%">Cost (ETB)</th></tr></thead>
        <tbody>
            @forelse($newAssets as $asset)
            <tr><td style="font-family: monospace;">{{ $asset->asset_code }}</td><td style="font-weight: bold;">{{ $asset->name }}</td><td>{{ $asset->category->name }}</td><td>{{ $asset->serial_no ?? 'N/A' }}</td><td style="text-align: right;">{{ number_format($asset->purchase_cost, 2) }}</td></tr>
            @empty
            <tr><td colspan="5" style="text-align: center; color: #94a3b8;">No assets registered.</td></tr>
            @endforelse
        </tbody>
    </table>

    <!-- 4. ERP -->
    <div class="page-break"></div>
    <div class="section-title">5. ERP Incidents & Support</div>
    <table>
        <thead><tr><th style="width: 25%">Department</th><th style="width: 15%">Module</th><th style="width: 40%">Issue Description</th><th style="width: 20%">Status</th></tr></thead>
        <tbody>
            @forelse($erpIncidents as $incident)
            <tr>
                <td style="font-weight: bold; color: #1e3a8a;">{{ $incident->department->name ?? 'General' }}</td>
                <td>{{ $incident->module }}</td>
                <td>{{ $incident->description }}</td>
                <td>{{ $incident->solution ?? ucfirst($incident->status) }}</td>
            </tr>
            @empty
            <tr><td colspan="4" style="text-align: center; color: #94a3b8;">No ERP incidents.</td></tr>
            @endforelse
        </tbody>
    </table>

    <!-- FIELD SERVICE ACTIVITY -->
    <div class="section-title">Field Service Activity</div>
    <table>
        <thead><tr><th>Work Order</th><th>Asset</th><th>Type</th><th>Issue / Problem</th><th>Solution / Work Performed</th><th>Technician</th><th>Downtime (min)</th><th>Status</th></tr></thead>
        <tbody>
            @forelse($fieldServiceActivities as $fieldActivity)
            <tr><td>{{ $fieldActivity->wo_number }}</td><td>{{ $fieldActivity->asset?->name ?? 'N/A' }}</td><td>{{ ucfirst($fieldActivity->type) }}</td><td>{{ $fieldActivity->problem }}</td><td>{{ $fieldActivity->work_performed }}</td><td>{{ $fieldActivity->assignee?->name ?? 'Unassigned' }}</td><td>{{ $fieldActivity->downtime_minutes }}</td><td>{{ ucfirst(str_replace('_', ' ', $fieldActivity->status)) }}</td></tr>
            @empty
            <tr><td colspan="8" style="text-align:center">No field service activities recorded in this period.</td></tr>
            @endforelse
        </tbody>
    </table>

    <!-- 5. HELPDESK -->
    <div class="section-title">6. Helpdesk Support & SLA</div>
    <table>
        <thead><tr><th>Ticket</th><th>Department</th><th>Location</th><th>Issue Description</th><th>Root Cause</th><th>Solution / Resolution</th><th>Assigned Technician</th><th>Status</th></tr></thead>
        <tbody>
            @forelse($tickets as $ticket)
            <tr>
                <td style="font-family: monospace;">{{ $ticket->ticket_no }}</td>
                <td style="font-weight: bold; color: #1e3a8a;">{{ $ticket->department->name ?? 'N/A' }}</td>
                <td>{{ $ticket->location->name ?? 'Head Office' }}</td>
                <td>{{ $ticket->description ?? '—' }}</td>
                <td>{{ $ticket->root_cause ?? '—' }}</td>
                <td>{{ $ticket->resolution ?? '—' }}</td>
                <td>{{ $ticket->assignee?->name ?? 'Unassigned' }}</td>
                <td style="font-weight: bold; color: {{ in_array($ticket->status, ['resolved','closed']) ? '#16a34a' : '#ca8a04' }};">{{ ucfirst(str_replace('_', ' ', $ticket->status)) }}</td>
            </tr>
            @empty
            <tr><td colspan="8" style="text-align: center; color: #94a3b8;">No tickets.</td></tr>
            @endforelse
        </tbody>
    </table>

    <!-- 6. MAINTENANCE -->
    <div class="section-title">7. Maintenance & Repairs</div>
    <table>
        <thead><tr><th style="width: 15%">WO Number</th><th style="width: 40%">Asset / Problem</th><th style="width: 20%">Assigned Tech</th><th style="width: 25%">Status</th></tr></thead>
        <tbody>
            @forelse($maintenance as $wo)
            <tr><td style="font-family: monospace;">{{ $wo->wo_number }}</td><td><strong>{{ $wo->asset->name }}</strong> <br><span style="color:#64748b; font-size:9px;">{{ Str::limit($wo->problem, 60) }}</span></td><td>{{ $wo->assignee->name ?? 'Unassigned' }}</td><td style="font-weight: bold; color: {{ in_array($wo->status, ['completed','verified']) ? '#16a34a' : '#ca8a04' }};">{{ ucfirst($wo->status) }}</td></tr>
            @empty
            <tr><td colspan="4" style="text-align: center; color: #94a3b8;">No maintenance.</td></tr>
            @endforelse
        </tbody>
    </table>

    <table class="signatures">
        <tr>
            <td><div class="sign-line"></div><div style="font-size: 10px; font-weight: bold;">Prepared By</div><div style="font-size: 9px; color: #64748b;">{{ $report->generator->name }}</div></td>
            <td><div class="sign-line"></div><div style="font-size: 10px; font-weight: bold;">Reviewed By</div><div style="font-size: 9px; color: #64748b;">ICT Manager</div></td>
            <td><div class="sign-line"></div><div style="font-size: 10px; font-weight: bold;">Approved By</div><div style="font-size: 9px; color: #64748b;">General Manager</div></td>
        </tr>
    </table>

    <div class="footer">TNT Construction & Trading PLC — Confidential Report — Generated on {{ now()->format('M d, Y') }} by {{ auth()->user()->name }}</div>
</body>
</html>
