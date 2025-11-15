<!DOCTYPE html>
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
<title>JGraphics - Bookings Report</title>

<style>
    /* ----------------------------------------
       GLOBAL
    ---------------------------------------- */
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');

    body {
        font-family: 'Inter', sans-serif;
        font-size: 12px;
        margin: 0;
        padding: 26px;
        color: #2a2a2a;
    }

    h1, h2, h3 {
        margin: 0;
        padding: 0;
    }

    .section-title {
        font-size: 14px;
        font-weight: 600;
        color: #2c5aa0;
        margin: 20px 0 10px;
        padding-left: 10px;
        border-left: 4px solid #2c5aa0;
    }

    /* ----------------------------------------
       HEADER
    ---------------------------------------- */
    .header {
        text-align: center;
        padding-bottom: 18px;
        margin-bottom: 30px;
        border-bottom: 3px solid #2c5aa0;
    }

    .company-name {
        font-size: 26px;
        font-weight: 700;
        color: #2c5aa0;
        margin-bottom: 4px;
        letter-spacing: 0.5px;
    }

    .report-title {
        font-size: 15px;
        font-weight: 600;
        color: #666;
    }

    .report-meta {
        font-size: 10px;
        color: #999;
        margin-top: 5px;
    }

    /* ----------------------------------------
       FILTERS
    ---------------------------------------- */
    .filters-box {
        background: #f4f7fa;
        padding: 12px 15px;
        border-radius: 6px;
        border-left: 4px solid #2c5aa0;
        margin-bottom: 25px;
        font-size: 11px;
    }

    .filters-box strong {
        color: #2c5aa0;
    }

    /* ----------------------------------------
       STATS GRID
    ---------------------------------------- */
    .stats-grid {
        width: 100%;
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 14px;
        margin: 20px 0 30px;
    }

    .stat-card {
        background: #fafbfd;
        border: 1px solid #e1e6ef;
        border-radius: 8px;
        padding: 16px 10px;
        text-align: center;
    }

    .stat-number {
        font-size: 22px;
        font-weight: 700;
        color: #2c5aa0;
        margin-bottom: 6px;
    }

    .stat-label {
        font-size: 10px;
        text-transform: uppercase;
        color: #666;
        font-weight: 600;
        letter-spacing: 0.5px;
    }

    /* ----------------------------------------
       TABLE
    ---------------------------------------- */
    table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 15px;
        font-size: 11px;
        background: #ffffff;
    }

    th {
        background: #2c5aa0;
        color: white;
        padding: 10px 8px;
        font-size: 11px;
        text-transform: uppercase;
        font-weight: 600;
    }

    td {
        padding: 9px 8px;
        border-bottom: 1px solid #e4e4e4;
        vertical-align: top;
    }

    tr:nth-child(even) {
        background: #f8fbff;
    }

    /* Status badges */
    .status-badge {
        padding: 4px 7px;
        border-radius: 10px;
        font-size: 9px;
        font-weight: 600;
        text-transform: uppercase;
        display: inline-block;
    }

    .status-new { background:#fff3cd; color:#856404; }
    .status-confirmed { background:#cce7ff; color:#004085; }
    .status-photo_session_done { background:#d1ecf1; color:#0c5460; }
    .status-photos_ready { background:#d4edda; color:#155724; }
    .status-photos_sent { background:#e2e3e5; color:#383d41; }
    .status-completed { background:#d1e7dd; color:#0f5132; }

    /* ----------------------------------------
       SUMMARY
    ---------------------------------------- */
    .summary-box {
        background: #f5f7fa;
        border: 1px solid #dde3ea;
        padding: 15px;
        border-radius: 6px;
        margin-top: 25px;
    }

    .summary-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 12px;
        font-size: 11px;
    }

    /* ----------------------------------------
       FOOTER
    ---------------------------------------- */
    .footer {
        text-align: center;
        margin-top: 35px;
        padding-top: 15px;
        border-top: 1px solid #e6e6e6;
        font-size: 10px;
        color: #555;
    }

    .contact-info {
        margin-top: 5px;
        font-size: 9px;
        color: #999;
    }
</style>

</head>
<body>

    <!-- HEADER -->
    <div class="header">
        <div class="company-name">JGraphics Photography</div>
        <div class="report-title">Graduation Bookings Report</div>
        <div class="report-meta">Generated on: {{ $generated_at }}</div>
    </div>

    <!-- FILTERS -->
    @if(!empty(array_filter($filters)))
    <div class="filters-box">
        @if($filters['status'] ?? false)
            <strong>Status:</strong> {{ ucfirst(str_replace('_',' ',$filters['status'])) }} &nbsp;&nbsp;
        @endif
        @if($filters['date'] ?? false)
            <strong>Date:</strong> {{ \Carbon\Carbon::parse($filters['date'])->format('F j, Y') }}
        @endif
    </div>
    @endif

    <!-- STATS -->
    <h3 class="section-title">Overview</h3>

    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-number">{{ $stats['total'] }}</div>
            <div class="stat-label">Total</div>
        </div>
        <div class="stat-card">
            <div class="stat-number">{{ $stats['new'] }}</div>
            <div class="stat-label">New</div>
        </div>
        <div class="stat-card">
            <div class="stat-number">{{ $stats['confirmed'] }}</div>
            <div class="stat-label">Confirmed</div>
        </div>
        <div class="stat-card">
            <div class="stat-number">{{ $stats['completed'] }}</div>
            <div class="stat-label">Completed</div>
        </div>
    </div>

    <!-- TABLE -->
    <h3 class="section-title">Bookings List</h3>

    <table>
        <thead>
            <tr>
                <th>Customer</th>
                <th>Contact</th>
                <th>Session</th>
                <th>Status</th>
                <th>Special Requests</th>
            </tr>
        </thead>
        <tbody>
        @foreach($bookings as $booking)
            <tr>
                <td><strong>{{ $booking->customer_name }}</strong></td>
                <td>
                    {{ $booking->email }}<br>
                    <span style="color:#777; font-size:10px;">{{ $booking->phone }}</span>
                </td>
                <td>
                    <strong>{{ $booking->booking_date->format('M j, Y') }}</strong><br>
                    <span style="color:#777; font-size:10px;">{{ $booking->booking_time }}</span>
                </td>
                <td>
                    <span class="status-badge status-{{ $booking->status }}">
                        {{ str_replace('_',' ',$booking->status) }}
                    </span>
                </td>
                <td style="max-width:150px;">
                    @if($booking->special_requests)
                        <span style="font-size:10px;">{{ Str::limit($booking->special_requests, 55) }}</span>
                    @else
                        <span style="color:#bbb; font-size:10px;">None</span>
                    @endif
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>

    <!-- SUMMARY -->
    <h3 class="section-title">Summary</h3>

    <div class="summary-box">
        <div class="summary-grid">
            <div><strong>Total Bookings:</strong> {{ $stats['total'] }}</div>
            <div><strong>New:</strong> {{ $stats['new'] }}</div>
            <div><strong>Confirmed:</strong> {{ $stats['confirmed'] }}</div>
            <div><strong>Completed:</strong> {{ $stats['completed'] }}</div>
            <div><strong>Report Date:</strong> {{ $generated_at }}</div>
        </div>
    </div>

    <!-- FOOTER -->
    <div class="footer">
        <div>JGraphics Photography</div>
        <div class="contact-info">
            Email: israeljerry999@gmail.com | Phone: 0710794319 / 0743404973 | Website: www.jgraphics.co.ke
        </div>
        <div style="margin-top: 8px; font-size: 9px; color:#999;">
            This report is auto-generated and contains confidential information.
        </div>
    </div>

</body>
</html>
