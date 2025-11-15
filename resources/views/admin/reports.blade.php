{{-- resources/views/admin/reports.blade.php --}}
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reports - JGraphics</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <nav class="col-md-3 col-lg-2 d-md-block bg-dark sidebar min-vh-100">
                <div class="position-sticky pt-3">
                    <div class="text-center mb-4 pb-3 border-bottom border-secondary">
                        <div class="mb-3">
                            <div class="bg-primary rounded-circle d-inline-flex align-items-center justify-content-center"
                                style="width: 60px; height: 60px;">
                                <svg class="text-white" width="24" height="24" fill="currentColor" viewBox="0 0 16 16">
                                    <path d="M11 6a3 3 0 1 1-6 0 3 3 0 0 1 6 0z" />
                                    <path fill-rule="evenodd"
                                        d="M0 8a8 8 0 1 1 16 0A8 8 0 0 1 0 8zm8-7a7 7 0 0 0-5.468 11.37C3.242 11.226 4.805 10 8 10s4.757 1.225 5.468 2.37A7 7 0 0 0 8 1z" />
                                </svg>
                            </div>
                        </div>
                        <h6 class="text-white mb-1">{{ Auth::user()->name }}</h6>
                        <small class="" style="color: white">{{ Auth::user()->email }}</small>
                    </div>
                    <h4 class="text-white px-3 mb-3">JGraphics</h4>
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link text-white" href="{{ route('admin.dashboard') }}">
                                Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-white" href="{{ route('admin.bookings') }}">
                                Bookings
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-white active" href="{{ route('admin.reports') }}">
                                Reports
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-white" href="{{ route('admin.password') }}">
                                Change Password
                            </a>
                        </li>
                        <li class="nav-item">
                            <form method="POST" action="{{ route('admin.logout') }}">
                                @csrf
                                <button type="submit" class="nav-link text-white btn btn-link">Logout</button>
                            </form>
                        </li>
                    </ul>
                </div>
            </nav>

            <!-- Main content -->
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
                <h2 class="h3 mb-4">Reports & Analytics</h2>
                <div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="h3">Reports & Analytics</h2>
    <a href="{{ route('admin.download_report') }}?{{ http_build_query(request()->query()) }}" 
       class="btn btn-danger">
        <svg width="16" height="16" fill="currentColor" class="me-2" viewBox="0 0 16 16">
            <path d="M.5 9.9a.5.5 0 0 1 .5.5v2.5a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1v-2.5a.5.5 0 0 1 1 0v2.5a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2v-2.5a.5.5 0 0 1 .5-.5z"/>
            <path d="M7.646 11.854a.5.5 0 0 0 .708 0l3-3a.5.5 0 0 0-.708-.708L8.5 10.293V1.5a.5.5 0 0 0-1 0v8.793L5.354 8.146a.5.5 0 1 0-.708.708l3 3z"/>
        </svg>
        Download PDF Report
    </a>
</div>


                <!-- Status Overview -->
                <div class="row mb-4">
                    @foreach($statusCounts as $status => $count)
                        <div class="col-xl-2 col-md-4 col-6 mb-3">
                            <div class="card 
                                    @if($status == 'new') border-warning
                                    @elseif($status == 'confirmed') border-primary
                                    @elseif($status == 'completed') border-success
                                    @else border-secondary @endif">
                                <div class="card-body text-center">
                                    <h5 class="card-title 
                                            @if($status == 'new') text-warning
                                            @elseif($status == 'confirmed') text-primary
                                            @elseif($status == 'completed') text-success
                                            @else text-secondary @endif">
                                        {{ $count }}
                                    </h5>
                                    <p class="card-text text-muted text-capitalize">{{ str_replace('_', ' ', $status) }}</p>
                                </div>
                            </div>

                        </div>
                    @endforeach

                </div>


                <!-- Detailed Statistics -->
                <div class="row">
                    <div class="col-md-6 mb-4">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title mb-0">Bookings by Status</h5>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-sm">
                                        <thead>
                                            <tr>
                                                <th>Status</th>
                                                <th>Count</th>
                                                <th>Percentage</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @php
                                                $total = array_sum($statusCounts->toArray());
                                            @endphp
                                            @foreach($statusCounts as $status => $count)
                                                <tr>
                                                    <td class="text-capitalize">{{ str_replace('_', ' ', $status) }}</td>
                                                    <td>{{ $count }}</td>
                                                    <td>
                                                        <div class="progress" style="height: 20px;">
                                                            <div class="progress-bar 
                                                                    @if($status == 'new') bg-warning
                                                                    @elseif($status == 'confirmed') bg-primary
                                                                    @elseif($status == 'completed') bg-success
                                                                    @else bg-secondary @endif"
                                                                style="width: {{ $total > 0 ? ($count / $total) * 100 : 0 }}%">
                                                                {{ $total > 0 ? number_format(($count / $total) * 100, 1) : 0 }}%
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endforeach
                                            <tr class="table-primary">
                                                <td><strong>Total</strong></td>
                                                <td><strong>{{ $total }}</strong></td>
                                                <td><strong>100%</strong></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 mb-4">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title mb-0">Quick Actions</h5>
                            </div>
                            <div class="card-body">
                                <div class="d-grid gap-2">
                                    <a href="{{ route('admin.bookings') }}?status=new" class="btn btn-warning">
                                        View New Bookings ({{ $statusCounts['new'] ?? 0 }})
                                    </a>
                                    <a href="{{ route('admin.bookings') }}?status=confirmed" class="btn btn-primary">
                                        View Confirmed ({{ $statusCounts['confirmed'] ?? 0 }})
                                    </a>
                                    <a href="{{ route('admin.bookings') }}?status=photos_ready" class="btn btn-info">
                                        Ready for Delivery ({{ $statusCounts['photos_ready'] ?? 0 }})
                                    </a>
                                    <a href="{{ route('admin.bookings') }}" class="btn btn-secondary">
                                        View All Bookings
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Recent Activity -->
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Recent Bookings Summary</h5>
                    </div>
                    <div class="card-body">
                        @php
                            $recentBookings = \App\Models\Booking::latest()->take(10)->get();
                        @endphp
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>Customer</th>
                                        <th>Date</th>
                                        <th>Package</th>
                                        <th>Status</th>
                                        <th>Photo Link</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($recentBookings as $booking)
                                        <tr>
                                            <td>{{ $booking->customer_name }}</td>
                                            <td>{{ $booking->booking_date->format('M j, Y') }}</td>
                                            <td class="text-capitalize">{{ $booking->package }}</td>
                                            <td>
                                                <span class="badge 
                                                        @if($booking->status == 'new') bg-warning
                                                        @elseif($booking->status == 'confirmed') bg-primary
                                                        @elseif($booking->status == 'completed') bg-success
                                                        @else bg-secondary @endif">
                                                    {{ $booking->status }}
                                                </span>
                                            </td>
                                            <td>
                                                @if($booking->photo_link)
                                                    <a href="{{ $booking->photo_link }}" target="_blank"
                                                        class="btn btn-sm btn-outline-primary">View Photos</a>
                                                @else
                                                    <span class="text-muted">Not added</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>