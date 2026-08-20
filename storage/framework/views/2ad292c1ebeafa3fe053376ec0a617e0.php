
<?php $__env->startSection('title', 'DinesX | Restaurant-Solutions'); ?>
<?php $__env->startSection('content'); ?>
<a href="#" id="back-to-top"></a>
<div id="de-loader"></div>
<div class="no-bottom no-top" id="content">
    <div id="top"></div>
    <section class="  pt-0">
    </section>
    <div class="container add-restaurant">
        <div class="gap-5 d-flex align-items-center fs-6 justify-content-center">
            <div><a href="<?php echo e(route('restaurant.solution')); ?>" class="add-links"><?php echo e(__('msg.solution')); ?></a></div>
            <div><a href="<?php echo e(route('restaurant.pricing')); ?>" class="add-links"><?php echo e(__('msg.pricing')); ?></a></div>
            <div><a href="<?php echo e(route('restaurant.serve')); ?>" class="add-links"><?php echo e(__('msg.serve')); ?></a></div>
        </div>
    </div>
    <div class="container-fluid text-white bg-danger relative z-index-1000">
        <div class="row  justify-content-center">
            <div class="col-lg-6 text-center ">
                <div class=" pt-5 px-3">
                    <p class="fs-1 "><?php echo e(__('msg.join_dinesx')); ?></p>
                    <p class="mt-3 "><?php echo e(__('msg.join_tagline')); ?></p>
                </div>
            </div>
        </div>
    </div>
    <div class="container  pt-5">
        <div class="row rounded-4 g-4 gx-5 joining-form text-dark d-flex justify-content-center">
            <div class="col-lg-7 text-wrap d-flex align-items-center flex-column">
                <h2><?php echo e(__('msg.get_started')); ?></h2>
                <p class="mb-4 mt-5"><?php echo e(__('msg.get_started_line')); ?></p>
                <form name="booking_form" id="contact_form" class="position-relative z1000" method="post" action="<?php echo e(route('restaurant.signup')); ?>">
                    <?php echo csrf_field(); ?>
                    <div id="contact_form_wrap" class="row gx-4">
                        <div class="col-lg-12 col-md-12 mb10">
                            <div class="field-set">
                                <label for="f_name" class=""><?php echo e(__('msg.full_name')); ?></label>
                                <input type="text" name="f_name" id="f_name" class="form-control   <?php $__errorArgs = ['f_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" value="<?php echo e(old('f_name')); ?>">
                                <span class="text-danger"><?php echo e($errors->first('f_name')); ?></span>
                            </div>
                        </div>
                        <div class="col-lg-12 col-md-12 mb10">
                            <div class="field-set">
                                <label for="phone_no" class=""><?php echo e(__('msg.phone_no')); ?></label>
                                <input type="text" name="phone_no" id="phone_no" value="<?php echo e(old('phone_no')); ?>" oninput="updatePhoneNumber()" class="form-control   <?php $__errorArgs = ['phone_no'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                                <span class="text-danger"><?php echo e($errors->first('phone_no')); ?></span>
                            </div>
                        </div>
                        <div class="col-lg-12 col-md-12 mb10">
                            <div class="field-set">
                                <label for="email" class=""><?php echo e(__('msg.email')); ?></label>
                                <input type="email" name="email" id="email" class="form-control   <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" value="<?php echo e(old('email')); ?>">
                                <span class="text-danger"><?php echo e($errors->first('email')); ?></span>
                            </div>
                        </div>
                        <div class="col-lg-12 col-md-12 mb10">
                            <div class="field-set">
                                <label for="password" class=""><?php echo e(__('msg.acc_password')); ?></label>
                                <input type="password" name="password" id="password" class="form-control no-bg   <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" value="<?php echo e(old('password')); ?>">
                                <span class="text-danger"><?php echo e($errors->first('password')); ?></span>
                            </div>
                        </div>
                        <div class="col-lg-12 col-md-12 mb10">
                            <div class="field-set">
                                <label for="job_title" class=""><?php echo e(__('msg.job_title')); ?></label>
                                <select name="job_title" id="job_title" class="form-control   <?php $__errorArgs = ['job_title'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                                    <option value="null">-- <?php echo e(__('msg.please_select')); ?> --</option>
                                    <option value="gm_owner_president"><?php echo e(__('msg.gm_owner')); ?></option>
                                    <option value="finance_accounting"><?php echo e(__('msg.finance')); ?></option>
                                    <option value="sales_marketing"><?php echo e(__('msg.sales')); ?></option>
                                    <option value="operations_administrative"><?php echo e(__('msg.operation')); ?></option>
                                    <option value="other_manager"><?php echo e(__('msg.manager')); ?></option>
                                    <option value="other_non-manager"><?php echo e(__('msg.non_manager')); ?></option>
                                </select>
                                <span class="text-danger"><?php echo e($errors->first('job_title')); ?></span>
                            </div>
                        </div>
                        <div class="col-lg-12 col-md-12 mb10">
                            <div class="field-set">
                                <label for="no_rest_locations" class=""><?php echo e(__('msg.no_restaurant')); ?></label>
                                <select name="no_rest_locations" id="no_rest_locations" class="form-control   <?php $__errorArgs = ['no_rest_locations'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                                    <option value="null">-- <?php echo e(__('msg.please_select')); ?> --</option>
                                    <option value="1">1</option>
                                    <option value="2-19">2-19</option>
                                    <option value="20+">20+</option>
                                </select>
                                <span class="text-danger"><?php echo e($errors->first('no_rest_locations')); ?></span>
                            </div>
                        </div>
                        <div class="col-lg-12 col-md-12 mb10">
                            <div class="field-set">
                                <label for="why_contact" class=""><?php echo e(__('msg.why_contact')); ?></label>
                                <select name="why_contact" id="why_contact" class="form-control   <?php $__errorArgs = ['why_contact'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                                    <option value="null">-- <?php echo e(__('msg.please_select')); ?> --</option>
                                    <option value="learn_opentable"><?php echo e(__('msg.learn_dinesx')); ?></option>
                                    <option value="book_reservation"><?php echo e(__('msg.book_reserve')); ?></option>
                                    <option value="learn_opentable"><?php echo e(__('msg.current_customer')); ?></option>
                                </select>
                                <span class="text-danger"><?php echo e($errors->first('why_contact')); ?></span>
                            </div>
                        </div>
                        <div class="col-lg-12 d-flex mb-4 justify-content-center">
                            <div class="text-center">
                                <input type="submit" value='<?php echo e(__('msg.submit')); ?>' class="btn-danger border-0 fs-6 text-bold px-5 py-2 rounded-1">
                            </div>
                        </div>
                        <p><?php echo e(__('msg.privacy_policy')); ?></p>
                        <p><?php echo e(__('msg.dinesx_news')); ?></p>
                        </p>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('frontend.body.head', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\dinesxlng\resources\views/frontend/restaurant_add.blade.php ENDPATH**/ ?>