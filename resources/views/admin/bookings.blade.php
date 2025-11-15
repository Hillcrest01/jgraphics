{{-- resources/views/admin/bookings.blade.php --}}
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bookings - JGraphics</title>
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
                            <div class="bg-danger rounded-circle d-inline-flex align-items-center justify-content-center"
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
                            <a class="nav-link text-white active" href="{{ route('admin.bookings') }}">
                                Bookings
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-white" href="{{ route('admin.reports') }}">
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
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2 class="h3">Manage Bookings</h2>
                    <button class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#addBookingModal">
                        Add New Booking
                    </button>
                </div>

                <!-- Filters -->
                <div class="card mb-4">
                    <div class="card-body">
                        <form method="GET" class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label">Status</label>
                                <select name="status" class="form-select">
                                    <option value="">All Statuses</option>
                                    <option value="new" {{ request('status') == 'new' ? 'selected' : '' }}>New</option>
                                    <option value="confirmed" {{ request('status') == 'confirmed' ? 'selected' : '' }}>
                                        Confirmed</option>
                                    <option value="photo_session_done" {{ request('status') == 'photo_session_done' ? 'selected' : '' }}>Photo Session Done</option>
                                    <option value="photos_ready" {{ request('status') == 'photos_ready' ? 'selected' : '' }}>Photos Ready</option>
                                    <option value="photos_sent" {{ request('status') == 'photos_sent' ? 'selected' : '' }}>Photos Sent</option>
                                    <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>
                                        Completed</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Date</label>
                                <input type="date" name="date" value="{{ request('date') }}" class="form-control">
                            </div>
                            <div class="col-md-4 d-flex align-items-end">
                                <button type="submit" class="btn btn-danger me-2">Filter</button>
                                <a href="{{ route('admin.bookings') }}" class="btn btn-secondary">Reset</a>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Bookings Table -->
                <div class="card">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Name</th>
                                        <th>Contact</th>
                                        <th>Booking Date & Time</th>
                                        <th>Package</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($bookings as $booking)
                                        <tr>
                                            <td>{{ $booking->customer_name }}</td>
                                            <td>
                                                <div>{{ $booking->email }}</div>
                                                <small class="text-muted">{{ $booking->phone }}</small>
                                            </td>
                                            <td>
                                                <div>{{ $booking->booking_date->format('M j, Y') }}</div>
                                                <!-- <small class="text-muted">{{ \Carbon\Carbon::parse($booking->booking_time)->format('g:i A') }}</small> -->
                                            </td>
                                            <td>
                                                <span class="badge 
                                                    @if($booking->package == 'studio') bg-info
                                                    @elseif($booking->package == 'outdoor') bg-success
                                                    @elseif($booking->package == 'both') bg-warning text-dark
                                                    @endif">
                                                    {{ ucfirst($booking->package) }}
                                                </span>
                                            </td>
                                            <td>
                                                <!-- Status Display Badge -->
                                                <span class="badge 
                                                    @if($booking->status == 'new') bg-warning text-dark
                                                    @elseif($booking->status == 'confirmed') bg-primary
                                                    @elseif($booking->status == 'photo_session_done') bg-info
                                                    @elseif($booking->status == 'photos_ready') bg-success
                                                    @elseif($booking->status == 'photos_sent') bg-secondary
                                                    @elseif($booking->status == 'completed') bg-dark
                                                    @endif mb-2 d-block">
                                                    {{ str_replace('_', ' ', $booking->status) }}
                                                </span>
                                                
                                                <!-- Status Change Dropdown -->
                                                <form method="POST" action="{{ route('admin.bookings.status', $booking) }}"
                                                    class="d-inline">
                                                    @csrf
                                                    <select name="status" onchange="this.form.submit()"
                                                        class="form-select form-select-sm">
                                                        <option value="new" {{ $booking->status == 'new' ? 'selected' : '' }}>
                                                            New</option>
                                                        <option value="confirmed" {{ $booking->status == 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                                                        <option value="photo_session_done" {{ $booking->status == 'photo_session_done' ? 'selected' : '' }}>
                                                            Session Done</option>
                                                        <option value="photos_ready" {{ $booking->status == 'photos_ready' ? 'selected' : '' }}>Photos Ready</option>
                                                        <option value="photos_sent" {{ $booking->status == 'photos_sent' ? 'selected' : '' }}>Photos Sent</option>
                                                        <option value="completed" {{ $booking->status == 'completed' ? 'selected' : '' }}>Completed</option>
                                                    </select>
                                                </form>
                                            </td>
                                            <td>
                                                <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal"
                                                    data-bs-target="#editBookingModal" data-booking='@json($booking)'>
                                                    Edit
                                                </button>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination -->
                        <div class="d-flex justify-content-center mt-4">
                            {{ $bookings->links() }}
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <!-- Add Booking Modal -->
    <div class="modal fade" id="addBookingModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add New Booking</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST" action="{{ route('admin.bookings.add') }}">
                    @csrf
                    <div class="modal-body">
                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label">Customer Name *</label>
                                <input type="text" name="customer_name" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Email *</label>
                                <input type="email" name="email" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Phone *</label>
                                <input type="text" name="phone" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Booking Date *</label>
                                <input type="date" name="booking_date" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Booking Time *</label>
                                <input type="time" name="booking_time" class="form-control" value="09:00" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Package</label>
                                <select name="package" class="form-select">
                                    <option value="studio">Studio</option>
                                    <option value="outdoor">Outdoor</option>
                                    <option value="both">Outdoor & Studio</option>
                                </select>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Special Requests</label>
                                <textarea name="special_requests" class="form-control" rows="3"></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Add Booking</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Edit Booking Modal -->
    <div class="modal fade" id="editBookingModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Booking</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST" id="editBookingForm">
                    @csrf
                    @method('PUT')
                    <div class="modal-body">
                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label">Customer Name</label>
                                <input type="text" name="customer_name" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Email</label>
                                <input type="email" name="email" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Phone</label>
                                <input type="text" name="phone" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Booking Date</label>
                                <input type="date" name="booking_date" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Booking Time</label>
                                <input type="time" name="booking_time" class="form-control" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Package</label>
                                <select name="package" class="form-select">
                                    <option value="studio">Studio</option>
                                    <option value="outdoor">Outdoor</option>
                                    <option value="both">Outdoor & Studio</option>
                                </select>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Status</label>
                                <select name="status" class="form-select">
                                    <option value="new">New</option>
                                    <option value="confirmed">Confirmed</option>
                                    <option value="photo_session_done">Photo Session Done</option>
                                    <option value="photos_ready">Photos Ready</option>
                                    <option value="photos_sent">Photos Sent</option>
                                    <option value="completed">Completed</option>
                                </select>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Photo Link</label>
                                <input type="url" name="photo_link" class="form-control" placeholder="https://...">
                            </div>
                            <div class="col-12">
                                <label class="form-label">Admin Notes</label>
                                <textarea name="admin_notes" class="form-control" rows="3"></textarea>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Special Requests</label>
                                <textarea name="special_requests" class="form-control" rows="3"></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Update Booking</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Edit Booking Modal
        const editBookingModal = document.getElementById('editBookingModal');
        editBookingModal.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            const booking = JSON.parse(button.getAttribute('data-booking'));

            const form = document.getElementById('editBookingForm');
            form.action = `/admin/bookings/${booking.id}`;

            form.querySelector('[name="customer_name"]').value = booking.customer_name;
            form.querySelector('[name="email"]').value = booking.email;
            form.querySelector('[name="phone"]').value = booking.phone;
            form.querySelector('[name="booking_date"]').value = booking.booking_date;
            form.querySelector('[name="booking_time"]').value = booking.booking_time;
            form.querySelector('[name="package"]').value = booking.package;
            form.querySelector('[name="status"]').value = booking.status;
            form.querySelector('[name="photo_link"]').value = booking.photo_link || '';
            form.querySelector('[name="admin_notes"]').value = booking.admin_notes || '';
            form.querySelector('[name="special_requests"]').value = booking.special_requests || '';
        });
    </script>
</body>
</html>