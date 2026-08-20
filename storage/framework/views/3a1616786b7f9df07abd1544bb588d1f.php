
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
            <div class="col-lg-5">
                <div class="pt-5 mt-5 px-3">
                    <p class="fs-4" style="font-weight: 600"><?php echo e($blogs->category->category); ?></p>
                    <h2 class=""><?php echo e($blogs->title); ?></h2>
                </div>
            </div>
            <div class="col-lg-5 overflow-hidden">
                <img src="<?php echo e(asset('uploads/admin_images/'.$blogs->img)); ?>" width="100%" alt="">
            </div>
        </div>
    </div>
    <div class="container-fluid mt-5">
        <div class="row justify-content-center">
            <div class="col-12 col-md-7 col-lg-5 p-3 rounded overflow-hidden">
                <div class="text-wrap text-break">
                    <?php echo strip_tags($blogs->descp, '<h1><h2><h3><h4><h5><h6><p><ul><ol><li><strong><br><i><em><u>'); ?>

                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('frontend.body.head', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\dinesxlng\resources\views/frontend/blogpage.blade.php ENDPATH**/ ?>