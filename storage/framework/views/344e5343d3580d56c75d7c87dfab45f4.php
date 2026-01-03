

<?php $__env->startSection('title', 'Rooms - Grand Hotel'); ?>

<?php $__env->startSection('content'); ?>
<div class="container py-5">
    <div class="mb-4">
        <h1 class="text-dark">Reserve Your Room</h1>
        <p class="text-muted">Find the perfect accommodation for your stay</p>
    </div>

    <!-- Search Filters -->
    <div class="card mb-4 border-custom">
        <div class="card-body">
            <form method="GET" action="<?php echo e(route('rooms.index')); ?>">
                <div class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label">Check-in Date</label>
                        <input type="date" 
                               class="form-control" 
                               name="check_in" 
                               value="<?php echo e(request('check_in')); ?>"
                               min="<?php echo e(date('Y-m-d')); ?>">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Check-out Date</label>
                        <input type="date" 
                               class="form-control" 
                               name="check_out" 
                               value="<?php echo e(request('check_out')); ?>"
                               min="<?php echo e(request('check_in') ?: date('Y-m-d')); ?>">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Guests</label>
                        <select class="form-select" name="guests">
                            <option value="">Any</option>
                            <option value="1" <?php echo e(request('guests') == '1' ? 'selected' : ''); ?>>1 Guest</option>
                            <option value="2" <?php echo e(request('guests') == '2' ? 'selected' : ''); ?>>2 Guests</option>
                            <option value="3" <?php echo e(request('guests') == '3' ? 'selected' : ''); ?>>3 Guests</option>
                            <option value="4" <?php echo e(request('guests') == '4' ? 'selected' : ''); ?>>4 Guests</option>
                            <option value="5" <?php echo e(request('guests') == '5' ? 'selected' : ''); ?>>5 Guests</option>
                            <option value="6" <?php echo e(request('guests') == '6' ? 'selected' : ''); ?>>6+ Guests</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Room Type</label>
                        <select class="form-select" name="type">
                            <option value="all" <?php echo e(request('type') == 'all' ? 'selected' : ''); ?>>All Types</option>
                            <option value="standard" <?php echo e(request('type') == 'standard' ? 'selected' : ''); ?>>Standard</option>
                            <option value="deluxe" <?php echo e(request('type') == 'deluxe' ? 'selected' : ''); ?>>Deluxe</option>
                            <option value="suite" <?php echo e(request('type') == 'suite' ? 'selected' : ''); ?>>Suite</option>
                        </select>
                    </div>
                    <div class="col-md-2 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="fas fa-search me-2"></i> Search
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Rooms Grid -->
    <div class="row g-4">
        <?php $__empty_1 = true; $__currentLoopData = $rooms; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $room): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <div class="col-lg-6">
            <div class="card h-100 border-custom hover-shadow">
                <div class="position-relative">
                    <img src="<?php echo e($room->image_url ?: 'https://images.unsplash.com/photo-1631049307264-da0ec9d70304?w=800'); ?>" 
                         class="card-img-top" alt="<?php echo e($room->name); ?>" style="height: 300px; object-fit: cover;">
                    <span class="badge bg-light text-dark position-absolute top-0 end-0 m-3">
                        <?php echo e($room->available_rooms); ?> Available
                    </span>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <h4><?php echo e($room->name); ?></h4>
                            <div class="text-warning mb-2">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                            </div>
                            <p class="text-muted"><?php echo e($room->description); ?></p>
                        </div>
                        <div class="text-end">
                            <h3 class="text-primary">$<?php echo e(number_format($room->price, 0)); ?></h3>
                            <small class="text-muted">per night</small>
                        </div>
                    </div>

                    <div class="mb-3">
                        <p class="text-muted mb-2">
                            <i class="fas fa-users me-2"></i> Up to <?php echo e($room->capacity); ?> guests
                        </p>
                        <div class="d-flex flex-wrap gap-2">
                            <?php $__currentLoopData = $room->amenities; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $amenity): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <span class="badge bg-light-custom text-dark">
                                <i class="fas fa-check me-1"></i> <?php echo e($amenity); ?>

                            </span>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    </div>

                    <?php if(request('check_in') && request('check_out')): ?>
                    <form method="GET" action="<?php echo e(route('rooms.book', $room)); ?>">
                        <input type="hidden" name="check_in" value="<?php echo e(request('check_in')); ?>">
                        <input type="hidden" name="check_out" value="<?php echo e(request('check_out')); ?>">
                        <input type="hidden" name="guests" value="<?php echo e(request('guests')); ?>">
                        <button type="submit" class="btn btn-primary w-100" <?php echo e($room->available_rooms == 0 ? 'disabled' : ''); ?>>
                            <i class="fas fa-bed me-2"></i> <?php echo e($room->available_rooms > 0 ? 'Book Now' : 'Sold Out'); ?>

                        </button>
                    </form>
                    <?php else: ?>
                    <button type="button" class="btn btn-outline-primary w-100" onclick="alert('Please select check-in and check-out dates')">
                        <i class="fas fa-calendar me-2"></i> Select Dates to Book
                    </button>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <div class="col-12">
            <div class="alert alert-info">
                <i class="fas fa-info-circle me-2"></i> No rooms available for the selected criteria.
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Jasper Van\Desktop\FinalProject-LaravelHotelReservationSystem\resources\views/rooms/index.blade.php ENDPATH**/ ?>