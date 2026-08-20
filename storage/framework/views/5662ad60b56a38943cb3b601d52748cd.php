<?php $__env->startSection('restaurant'); ?>
<div class="page-wrapper">
    <div class="page-content">
        <!--breadcrumb-->
        <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
            <div class="breadcrumb-title pe-3">Restaurant</div>
            <div class="ps-3">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0 p-0">
                        <li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-home-alt"></i></a></li>
                        <li class="breadcrumb-item active" aria-current="page">Add Description</li>
                    </ol>
                </nav>
            </div>
        </div>
        <!--end breadcrumb-->
        <div class="row">
            <div class="col-lg-12">
                <div class="border border-3 p-4 rounded">
                    <?php if($restaurant == null): ?>
                    <div class="alert d-flex alert-warning">
                        <p> Please add your details first</p>
                        <div class="ms-auto"><a href="<?php echo e(route('restaurants.create')); ?>" class="btn btn-primary radius-30 mt-2 mt-lg-0">
                                <i class="bx bxs-plus-square"></i>Add Restaurant details</a>
                        </div>
                    </div>
                    <?php else: ?>
                    <form method="POST" action="<?php echo e(route('restaurant.description.store')); ?>">
                        <?php echo csrf_field(); ?>
                        <div class="card">
                            <div class="card-body p-4">
                                <h5 class="mb-4">Add description</h5>
                                <div class="row g-3">
                                    <input type="hidden" name="rest_id" value="<?php echo e($restaurant->id); ?>">
                                    <input type="hidden" name="role_id" value="<?php echo e($role_id); ?>">
                                    <div class="col-md-12 mb-3">
                                        <label for="descp" class="form-label mb-0">Write Description</label>
                                        <textarea class="form-control <?php $__errorArgs = ['descp'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="descp" name="descp"><?php echo e(old('descp')); ?></textarea>
                                        <span class="text-danger"><?php echo e($errors->first('descp')); ?></span>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="d-md-flex d-grid align-items-center gap-3">
                                            <button type="submit" class="btn btn-primary px-4">Submit</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                    <?php endif; ?>
                </div>
            </div>

        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('restaurant.restaurant_dashboard', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\dinesxlng\resources\views/restaurant/description/create.blade.php ENDPATH**/ ?>