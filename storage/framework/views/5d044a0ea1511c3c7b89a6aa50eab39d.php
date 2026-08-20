
<?php $__env->startSection('title', 'DinesX | Solution'); ?>
<?php $__env->startSection('content'); ?>

<a href="#" id="back-to-top"></a>
<div id="de-loader"></div>
<div class=" no-top" id="content">
    <div id="top"></div>
    <section class="  pt-0">
    </section>
    <div class="container-fluid text-white mt-4 relative z-index-1000" style="background-color: #DC3545">
        <div class="row  justify-content-center">
            <div class="col-lg-3">
                <div class="pt-5 mt-5 px-3">
                    <p class="fs-1 " style="font-weight: 600"><?php echo e($data->heading); ?></p>
                    <p class="mt-3" style="text-align: justify"><?php echo e($data->title); ?></p>
                </div>
            </div>
            <div class="col-lg-3">
                <img src="<?php echo e(asset('uploads/admin_images/'.$data->image)); ?>" class="rounded-4" width="120%" alt="">
            </div>
        </div>
    </div>
    <div class="container-fluid mt-5 pt-5">
        <div class="row d-flex justify-content-center align-items-center">
            <div class="col-11 p-0 d-flex flex-wrap gap-3 justify-content-center align-items-center">
                <?php $__currentLoopData = $blogs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $blog): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <a href="<?php echo e(route('blogpage',$blog->id)); ?>" class="blog-card col-lg-3 col-md-5 col-12 d-flex p-0 border border-1 border-dark overflow-hidden flex-column rounded-4" style="max-height: 70vh !important;">
                    <div class="col-lg-12 d-flex align-items-center justify-content-center object-fit-cover">
                        <img src="<?php echo e(asset('uploads/admin_images/'.$blog->img)); ?>" width="130%" style=" object-fit: contain;">
                    </div>
                    <div class="col-lg-12 text-wrap p-4">
                        <p class="text-danger"><?php echo e($blog->category->category); ?></p>
                        <h4 class="blog-title"><?php echo e($blog->title); ?></h4>
                    </div>
                </a>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('frontend.body.head', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\dinesxlng\resources\views/frontend/blog.blade.php ENDPATH**/ ?>