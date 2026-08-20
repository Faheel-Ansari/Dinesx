
<?php $__env->startSection('title', 'DinesX | Booking Restaurant'); ?>
<?php $__env->startSection('content'); ?>
<a href="#" id="back-to-top"></a>

<!-- page preloader begin -->
<div id="de-loader"></div>
<div class="no-bottom no-top" id="content">
    
    <section id="" class="relative ">
        <div class="container forms-margin">
            <div class="row g-4 gx-5">
                <div class="col-lg-6">
                    <h2><?php echo e($restaurantData->name); ?></h2>
                    <div class="d-flex flex-wrap gap-4">
                        <div class="person d-flex"><i class="fa-solid fa-person fs-5 me-2 text-dark"></i>
                            <h6><?php echo e($persons.__('msg.person')); ?></h6>
                        </div>
                        <div class="date d-flex"><i class="fa-solid fa-calendar-days fs-5 me-2 text-dark"></i>
                            <h6><?php echo e(date('l, F j', strtotime($date))); ?></h6>
                        </div>
                        <div class="location d-flex "><i class="fa-solid fa-location-dot fs-5 me-2 text-dark"></i>
                            <h6><?php echo e($location); ?></h6>
                        </div>
                        <div class="time d-flex "><i class="fa-solid fa-clock fs-5 me-2 text-dark"></i>
                            <h6><?php echo e($time); ?></h6>
                        </div>

                        
                        <div class="table_name d-flex"><i class="fa-solid fa-dice-d6 me-2 text-dark"></i>
                            <h6>Table <?php echo e($table_name); ?></h6>
                        </div>
                        
                        
                    </div>
                    <h3 class="mb-4 mt-5"><?php echo e(__('msg.diner_details')); ?></h3>
                    <form name="booking_form" id="contact_form" class="position-relative z1000" method="post" action="<?php echo e(route('dinesX.user.login.form')); ?>">
                        <?php echo csrf_field(); ?>
                        <input type="hidden" name="location" value="<?php echo e($location); ?>">
                        <input type="hidden" name="rest_name" value="<?php echo e($restaurantData->name); ?>">
                        <input type="hidden" name="rest_id" value="<?php echo e($restaurantData->id); ?>">
                        <input type="hidden" name="rest_contact" value="<?php echo e($restaurantData->contact); ?>">
                        <input type="hidden" name="time" value="<?php echo e($time); ?>">
                        <input type="hidden" name="date" value="<?php echo e($date); ?>">
                        <input type="hidden" name="persons" value="<?php echo e($persons); ?>">
                        <input type="hidden" name="table_id" value="<?php echo e($table_id); ?>">
                        <input type="hidden" name="table_name" value="<?php echo e($table_name); ?>">
                        
                        
                        
                        
                        <div id="contact_form_wrap" class="row gx-4">
                            <div class="col-lg-12 col-md-12 mb10">
                                <div class="field-set">
                                    <input type="text" name="phone_no" id="phone_no" value="<?php echo e(old('phone_no')); ?>" oninput="updatePhoneNumber()" placeholder="<?php echo e(__('msg.phone_no')); ?>" class="form-control <?php $__errorArgs = ['phone_no'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" required>
                                    <span class="text-danger"><?php echo e(GoogleTranslate::trans($errors->first('phone_no'),app()->getLocale())); ?></span>
                                </div>
                            </div>
                            <div class="col-lg-12 col-md-12 mb10">
                                <div class="field-set">
                                    <input type="text" name="f_name" id="f_name" class="form-control <?php $__errorArgs = ['f_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" value="<?php echo e(old('f_name')); ?>" placeholder="<?php echo e(__('msg.full_name')); ?>" required>
                                    <span class="text-danger"><?php echo e(GoogleTranslate::trans($errors->first('f_name'),app()->getLocale())); ?></span>
                                </div>
                            </div>
                            <div class="col-lg-12 col-md-12 mb10">
                                <div class="field-set">
                                    <input type="email" name="email" id="email" class="form-control <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" value="<?php echo e(old('email')); ?>" placeholder="<?php echo e(__('msg.example_email')); ?>" required>
                                    <span class="text-danger"><?php echo e(GoogleTranslate::trans($errors->first('email'),app()->getLocale())); ?></span>
                                </div>
                            </div>
                        </div>
                        
                        <div id="contact_form_wrap" class="row gx-4">
                            <input type="hidden" name="form_action" id="form_action" value="login">
                            <div class="col-lg-6 col-md-6 mb10">
                                <div class="field-set">
                                    <select name="occasion" id="occasion" class="form-control">
                                        <option value="null"><?php echo e(__('msg.select_occassion')); ?></option>
                                        <option value="birthday"><?php echo e(__('msg.occ_birthday')); ?></option>
                                        <option value="aniversary"><?php echo e(__('msg.occ_aniversary')); ?></option>
                                        <option value="date_night"><?php echo e(__('msg.occ_datenight')); ?></option>
                                        <option value="bussiness_meal"><?php echo e(__('msg.occ_businessmeal')); ?></option>
                                        <option value="celebration"><?php echo e(__('msg.occ_celebration')); ?></option>
                                    </select>
                                    <span class="text-danger"><?php echo e(GoogleTranslate::trans($errors->first('occasion'),app()->getLocale())); ?></span>
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-6 mb10">
                                <div class="">
                                    <textarea type="text" name="special_req" id="special_req" placeholder="<?php echo e(__('msg.special_request')); ?>" cols="1" class="form-control <?php $__errorArgs = ['special_req'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"><?php echo e(old('special_req')); ?></textarea>
                                    <span class="text-danger"><?php echo e(GoogleTranslate::trans($errors->first('special_req'),app()->getLocale())); ?></span>
                                </div>
                            </div>
                            <div class="col-lg-12 d-flex justify-content-center">
                                <div class="text-center">
                                    <input type="submit" value="<?php echo e(__('msg.complete_reservation')); ?>" class="btn-danger border-0 px-5 py-2 rounded-1">
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="col-lg-6 d-flex align-items-center justify-content-center">
                    <?php if($virtual_video != null): ?>
                    <div class=" overflow-hidden d-flex flex-column align-items-center justify-content-center">
                        <h3 class="fs-2"><?php echo e($restaurantData->name); ?> : <?php echo e(__('msg.virtual_tour')); ?></h3>
                        <video width="100%" class="rounded-1" muted autoplay loop src="<?php echo e(asset('uploads/restaurant_videos/'.$virtual_video->video)); ?>"></video>
                    </div>
                    <?php else: ?>
                    <div class="overflow-hidden d-flex flex-column align-items-center justify-content-center">
                        <h3 class="fs-2"><span class="text-danger">DinesX </span><?php echo e(__('msg.ad_here')); ?></h3>
                        <video width="100%" class="rounded-1" muted autoplay loop src="<?php echo e(asset('uploads/admin_videos/'.$admin_video->video)); ?>"></video>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('frontend.body.head', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\dinesxlng\resources\views/frontend/booking.blade.php ENDPATH**/ ?>