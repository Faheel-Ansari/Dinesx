<footer class="text-dark" style="background-color: rgb(226, 226, 226)">
    <div class="container">
        <div class="row  align-items-center">
            <div class="col-md-12">
                <div class=" d-lg-flex align-items-center justify-content-around gap-5 text-center">
                    <div class="col-lg-3 col-12">
                        <a href="<?php echo e(route('dinesX.index')); ?>"><img src="<?php echo e(asset('/backend/assets/images/icons/dinesx-logo.jpg')); ?>" width="150" class="mb-3" alt="" srcset=""></a>
                        <hr class="my-0">
                        <div>
                            <p><?php if($address != null): ?>
                                <?php echo e($address->city); ?><br>
                                <?php echo e($address->address); ?>

                                <?php endif; ?>
                            </p>
                        </div>
                        <hr class="my-0">
                        <div class="social-icons mb-sm-30 mt-4 ">
                            <?php $__currentLoopData = $sociallinks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $link): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

                            <a href="<?php echo e($link->url); ?>" target="_blank" class="text-dark"><i class="fa-brands <?php echo e($link->name); ?>"></i></a>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                        <hr class="my-0">
                        <p class="mb-sm-30 mt-4"><?php echo e(__('footer.stripe')); ?></p>
                    </div>
                    <div class="d-flex flex-column gap-4">
                        <div class="d-flex flex-column align-items-start justify-content-start">
                            <h3 class="fs-20"><?php echo e(__('footer.use_links')); ?></h3>
                            <div class="d-flex flex-wrap gap-3">
                                <a class="all-links text-dark" href="<?php echo e(route('restaurant.signup.form')); ?>"><?php echo e(__('footer.for_rest')); ?></a>
                                |
                                <a class="all-links text-dark" href="<?php echo e(route('dinesX.index')); ?>"><?php echo e(__('footer.home')); ?></a>
                                |
                                <a class="all-links text-dark" href="<?php echo e(route('login')); ?>"><?php echo e(__('footer.sign_in')); ?></a>
                                |
                                <a class="all-links text-dark" href="<?php echo e(route('restaurant.solution')); ?>"><?php echo e(__('footer.solution')); ?></a>
                                |
                                <a class="all-links text-dark" href="<?php echo e(route('blog')); ?>"><?php echo e(__('footer.blog')); ?></a>
                            </div>
                        </div>
                        <hr class="my-0">
                        <div class="d-flex flex-wrap gap-4">
                            <h3 class="fs-20"><?php echo e(__('footer.contact')); ?> :</h3>
                            <p><?php if($contact != null): ?>
                                <?php echo e($contact->contact); ?> | <?php echo e($contact->email); ?></p>
                            <?php endif; ?>
                        </div>
                        <hr class="my-0">
                        <p class="text-wrap"><?php echo e(__('footer.footer_tagline')); ?></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="subfooter">
        <div class="container">
            <div class="row">
                <div class="col-md-12 text-center">Copyright &copy; 2025 - DinesX</div>
            </div>
        </div>
    </div>
</footer>
<?php /**PATH C:\xampp\htdocs\dinesxlng\resources\views/frontend/body/footer.blade.php ENDPATH**/ ?>