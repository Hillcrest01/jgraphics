{{-- resources/views/booking.blade.php --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>JGraphics - Graduation Booking</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container">
        <div class="row justify-content-center min-vh-100 align-items-center">
            <div class="col-md-6">
                <div class="text-center mb-4">
                    <h1 class="display-5 fw-bold text-danger">JGraphics</h1>
                    <p class="text-muted">Graduation Photo Booking</p>
                </div>
                
                <div class="card shadow">
                    <div class="card-body p-4">
                        <form method="POST" action="{{ route('book.store') }}">
                            @csrf
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Full Name *</label>
                                    <input type="text" name="customer_name" class="form-control" required>
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Email *</label>
                                    <input type="email" name="email" class="form-control" required>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Phone *</label>
                                <input type="text" name="phone" class="form-control" required>
                            </div>
                            <?php
                                $maxDate = \Carbon\Carbon::now()->toDateString();
                            ?>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Booking Date *</label>
                                    <input type="date" name="booking_date" min="{{ $maxDate }}" class="form-control" required>
                                </div>
                                
                                <div class="col-md-6 mb-3 d-none">
                                    <label class="form-label">Booking Time *</label>
                                    <input type="time" value="12:00:00" name="booking_time" class="form-control">
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Package</label>
                                <select name="package" class="form-select">
                                    <!-- <option value="standard">Standard - $50</option> -->
                                    <option value="studio">Studio</option>
                                    <option value="outdoor">Outdoor</option>
                                    <option value="both">Outdoor & Studio</option>
                                </select>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Special Requests</label>
                                <textarea name="special_requests" class="form-control" rows="3"></textarea>
                            </div>
                            
                            <button type="submit" class="btn btn-danger w-100 py-2">Book Session</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>