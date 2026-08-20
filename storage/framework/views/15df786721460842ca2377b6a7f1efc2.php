
<?php $__env->startSection('title', 'DinesX | Table Selection'); ?>
<?php $__env->startSection('content'); ?>
<?php
use Carbon\Carbon;
?>
<a href="#" id="back-to-top"></a>

<!-- page preloader begin -->
<div id="de-loader"></div>
<div class="no-bottom no-top" id="content">
    <section id="" class="relative ">
        <div class="container-fluid forms-margin">
            <div class="row g-4 gx-5 d-flex justify-content-center">
                <div class="col-lg-10 ">
                    <h2 class="text-center"><?php echo e($restaurantData->name); ?></h2>
                    <div class="d-flex flex-wrap justify-content-center gap-4">
                        <div class="person d-flex"><i class="fa-solid fa-person fs-5 me-2 text-dark"></i>
                            <h6><?php echo e($persons . __('msg.person')); ?></h6>
                        </div>
                        <div class="date d-flex"><i class="fa-solid fa-calendar-days fs-5 me-2 text-dark"></i>
                            <h6><?php echo e(date('l, F j', strtotime($date))); ?></h6>
                        </div>
                        <div class="location d-flex "><i class="fa-solid fa-location-dot fs-5 me-2 text-dark"></i>
                            <h6><?php echo e($location); ?></h6>
                        </div>
                        <div class="time d-flex"><i class="fa-solid fa-clock fs-5 me-2 text-dark"></i>
                            <h6><?php echo e($time); ?></h6>
                        </div>
                    </div>
                    <div class="d-flex flex-column justify-content-center align-items-center">
                        <h3 class="text-danger  mt-5"><strong><?php echo e(__('msg.table_mapping')); ?></strong></h3>
                        <h5 class="mb-4 mt-3"><?php echo e(__('msg.roof_top')); ?></h5>
                    </div>
                    <div class="d-flex align-items-center justify-content-center" style="position: relative">
                        <div class="col-12 pt-4 px-0 d-flex align-items-center justify-content-center flex-column">
                            <form action="<?php echo e(route('dinesX.table',$time_id)); ?>" method="POST">
                                <?php echo csrf_field(); ?>
                                <input type="hidden" name="time" value="<?php echo e($time); ?>">
                                <input type="hidden" name="date" value="<?php echo e($date); ?>">
                                <input type="hidden" name="persons" value="<?php echo e($persons); ?>">
                                <input type="hidden" name="location" value="<?php echo e($location); ?>">
                                <button type="submit" class="m-4 border-0 px-4 py-2 btn-secondary"><?php echo e(__('msg.back')); ?></button>
                            </form>
                            <div class="col-lg-8 col-12 border rounded-4 border-dark d-flex align-items-center justify-content-center flex-wrap gap-3 p-4">
                                <?php $__currentLoopData = $rooftoptables; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $table): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <form action="<?php echo e(route('dinesX.booking.rooftop', $table->id)); ?>" method="post" class="col-5 py-5 rounded-4 text-center border border-dark fs-4 ">
                                    <?php echo csrf_field(); ?>
                                    <input type="hidden" name="location" value="<?php echo e($location); ?>">
                                    <input type="hidden" name="rest_name" value="<?php echo e($restaurantData->name); ?>">
                                    <input type="hidden" name="rest_id" value="<?php echo e($restaurantData->id); ?>">
                                    <input type="hidden" name="rest_contact" value="<?php echo e($restaurantData->contact); ?>">
                                    <input type="hidden" name="time" value="<?php echo e($time); ?>">
                                    <input type="hidden" name="date" value="<?php echo e($date); ?>">
                                    <input type="hidden" name="persons" value="<?php echo e($persons); ?>">
                                    <button type="submit" class="col-12 no-bg border-0 fs-4"><?php echo e($table->table_name); ?></button>
                                </form>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
</div>
</section>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('frontend.body.head', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\dinesxlng\resources\views/frontend/rooftop_1.blade.php ENDPATH**/ ?>