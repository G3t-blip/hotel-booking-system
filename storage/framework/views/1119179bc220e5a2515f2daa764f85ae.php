

<?php $__env->startSection('content'); ?>

<!-- HERO -->
<div class="booking-hero d-flex align-items-center text-white mb-5">
    <div class="container">
        <h1 class="fw-bold">My Bookings</h1>
        <p class="opacity-75">Your hotel reservations</p>
    </div>
</div>

<div class="container mb-5">

    <div class="row g-4">

        <!-- BOOKING CARD -->
        <div class="col-md-6">
            <div class="card booking-card shadow-sm">

                <img src="https://images.unsplash.com/photo-1631049307264-da0ec9d70304"
                     class="card-img-top booking-img">

                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h5 class="mb-0">Deluxe Room</h5>
                        <span class="badge bg-success">Confirmed</span>
                    </div>

                    <p class="text-muted mb-1">
                        Jan 10, 2026 → Jan 12, 2026
                    </p>

                    <p class="mb-3">
                        Guests: <strong>2</strong>
                    </p>

                    <div class="d-flex justify-content-between">
                        <button class="btn btn-outline-primary btn-sm">
                            View Details
                        </button>

                        <button class="btn btn-outline-danger btn-sm">
                            Cancel Booking
                        </button>
                    </div>
                </div>

            </div>
        </div>

        <!-- BOOKING CARD (CANCELLED) -->
        <div class="col-md-6">
            <div class="card booking-card shadow-sm">

                <img src="https://images.unsplash.com/photo-1611892440504-42a792e24d32"
                     class="card-img-top booking-img">

                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h5 class="mb-0">Standard Room</h5>
                        <span class="badge bg-danger">Cancelled</span>
                    </div>

                    <p class="text-muted mb-1">
                        Feb 01, 2026 → Feb 03, 2026
                    </p>

                    <p class="mb-3">
                        Guests: <strong>1</strong>
                    </p>

                    <button class="btn btn-outline-secondary btn-sm" disabled>
                        Booking Cancelled
                    </button>
                </div>

            </div>
        </div>

    </div>

</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Jasper Van\Desktop\FinalProject-LaravelHotelReservationSystem\resources\views/bookings/index.blade.php ENDPATH**/ ?>