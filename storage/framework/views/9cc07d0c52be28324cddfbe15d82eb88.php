
<?php $__env->startSection('user'); ?>
<div class="page-wrapper">
    <div class="page-content">
        <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
            <div class="breadcrumb-title pe-3">User</div>
            <div class="ps-3">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0 p-0">
                        <li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-home-alt"></i></a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">Payment</li>
                    </ol>
                </nav>
            </div>
        </div>

        <!--end row-->

        <div class="row">
            <div class="card">
                <div class="card-body">
                    <div class=" col-12 col-lg-12 d-flex justify-content-center align-items-center" style="height: 76vh">
                        <div class="d-flex flex-column gap-3 ">
                            <h5>"yes" to confirm payment</h5>
                            <div class="d-flex align-items-center justify-content-around ">
                                <form action="<?php echo e(route('user.payment.done')); ?>" method="post">
                                    <?php echo csrf_field(); ?>
                                    <input type="hidden" name="location" value="<?php echo e($location); ?>">
                                    <input type="hidden" name="rest_name" value="<?php echo e($rest_name); ?>">
                                    <input type="hidden" name="rest_id" value="<?php echo e($rest_id); ?>">
                                    <input type="hidden" name="rest_contact" value="<?php echo e($rest_contact); ?>">
                                    <input type="hidden" name="time" value="<?php echo e($time); ?>">
                                    <input type="hidden" name="table_id" value="<?php echo e($table_id); ?>">
                                    <input type="hidden" name="table_name" value="<?php echo e($table_name); ?>">
                                    
                                    
                                    <input type="hidden" name="date" value="<?php echo e($date); ?>">
                                    <input type="hidden" name="persons" value="<?php echo e($persons); ?>">
                                    
                                    
                                    <input type="hidden" name="book_name" value="<?php echo e($book_name); ?>">
                                    <input type="hidden" name="book_email" value="<?php echo e($book_email); ?>">
                                    <input type="hidden" name="book_phone" value="<?php echo e($book_phone); ?>">
                                    <input type="hidden" name="occasion" value="<?php echo e($occasion); ?>">
                                    <input type="hidden" name="user_id" value="<?php echo e($user_id); ?>">
                                    <input type="hidden" name="special_req" value="<?php echo e($special_req); ?>">
                                    <button type="submit" class="btn btn-square px-4 btn-primary">Yes</button>
                                </form>
                                <button class="btn btn-square px-4 btn-danger">No</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!--end row-->

    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('user.user_dashboard', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\dinesxlng\resources\views/user/payment/payment.blade.php ENDPATH**/ ?>