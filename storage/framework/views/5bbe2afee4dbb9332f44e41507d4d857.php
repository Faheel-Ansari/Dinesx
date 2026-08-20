<?php $__env->startSection('title' , 'DinesX | '.$singleSearchRest->name); ?>
<?php $__env->startSection('content'); ?>
<?php
use App\Models\User;
use App\Models\Booking;
use Carbon\Carbon;
?>
<a href="#" id="back-to-top"></a>
<div id="de-loader"></div>
<div class="no-bottom no-top" id="content">

    
    <section id="" class="pt-0  text-light ">
    </section>
    <section class="pt-4 sm-pt-40 no-bottom">
        <div class="owl-custom-nav menu-float" data-target="#gallery-carousel">
            <a class="btn-next"></a>
            <a class="btn-prev"></a>

            <div id="gallery-carousel" class="owl-3-cols-autowidth owl-carousel owl-theme">
                <?php $__currentLoopData = $catalog_images; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $catalog_image): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <img src="<?php if($catalog_image != null): ?> <?php echo e(asset('./uploads/restaurant_img/'.$catalog_image->catalog_img)); ?> <?php endif; ?>" class="h-600px" alt="">
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    </section>

    <section>
        <div class="container">
            <div class="row g-4 gx-5">
                <div class="col-lg-7">
                    <h2><?php echo e($singleSearchRest->name); ?></h2>
                    <p><i class="fa-solid fa-location-dot me-2"></i><?php echo e($singleSearchRest->b_address); ?></p>
                    <p><i class="fa-solid fa-phone me-2"></i><?php echo e($singleSearchRest->contact); ?></p>
                    <p><?php if($descp != null): ?> <?php echo e(GoogleTranslate::trans( $descp->descp ,app()->getLocale())); ?> <?php else: ?> No description found <?php endif; ?> </p>
                    <h3><?php echo e(__('msg.menu')); ?></h3>
                    <div id="carouselExampleControls" class="carousel slide" data-bs-ride="carousel">
                        <div class="carousel-inner">
                            <?php $__currentLoopData = $menu_images; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $image): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="carousel-item <?php if($index == 0): ?> active <?php endif; ?>">
                                <img src="<?php echo e(asset('uploads/restaurant_img/'.$image->menu_img)); ?>" class="d-block " height="100" alt="...">
                            </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                        <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleControls" data-bs-slide="prev">
                            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Previous</span>
                        </button>
                        <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleControls" data-bs-slide="next">
                            <span class="carousel-control-next-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Next</span>
                        </button>
                    </div>

                    <div class="d-flex flex-column text-wrap mt-4">
                        <h3><?php echo e(__('msg.popular_dish')); ?></h3>
                        <p><?php $__currentLoopData = $popular_dishes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $dish): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php echo e($dish->dish_name); ?><?php if($index == count($popular_dishes) - 1): ?>. <?php else: ?>, <?php endif; ?> <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></p>
                    </div>
                    <div class="d-flex flex-column text-wrap">
                        <h3><?php echo e(__('msg.cuisine')); ?></h3>
                        <div class="d-flex">
                            <?php if(isset($singleSearchRest->cuisine_option_1)): ?>
                            <p><?php echo e($singleSearchRest->cuisine_option_1); ?></p> &nbsp;
                            <?php endif; ?>
                            <?php if(isset($singleSearchRest->cuisine_option_2)): ?>
                            <p><?php echo e($singleSearchRest->cuisine_option_2); ?></p> &nbsp;
                            <?php endif; ?>
                            <?php if(isset($singleSearchRest->cuisine_option_3)): ?>
                            <p><?php echo e($singleSearchRest->cuisine_option_3); ?></p> &nbsp;
                            <?php endif; ?>
                            <?php if(isset($singleSearchRest->cuisine_option_4)): ?>
                            <p><?php echo e($singleSearchRest->cuisine_option_4); ?></p> &nbsp;
                            <?php endif; ?>
                            <?php if(isset($singleSearchRest->cuisine_option_5)): ?>
                            <p><?php echo e($singleSearchRest->cuisine_option_5); ?></p> &nbsp;
                            <?php endif; ?>
                            <?php if(isset($singleSearchRest->cuisine_option_6)): ?>
                            <p><?php echo e($singleSearchRest->cuisine_option_6); ?></p> &nbsp;
                            <?php endif; ?>
                            <?php if(isset($singleSearchRest->cuisine_option_7)): ?>
                            <p><?php echo e($singleSearchRest->cuisine_option_7); ?></p> &nbsp;
                            <?php endif; ?>
                            <?php if(isset($singleSearchRest->cuisine_option_8)): ?>
                            <p><?php echo e($singleSearchRest->cuisine_option_8); ?></p> &nbsp;
                            <?php endif; ?>
                            <?php if(isset($singleSearchRest->cuisine_option_9)): ?>
                            <p><?php echo e($singleSearchRest->cuisine_option_9); ?></p> &nbsp;
                            <?php endif; ?>
                            <?php if(isset($singleSearchRest->cuisine_option_10)): ?>
                            <p><?php echo e($singleSearchRest->cuisine_option_10); ?></p> &nbsp;
                            <?php endif; ?>
                            <?php if(isset($singleSearchRest->cuisine_option_11)): ?>
                            <p><?php echo e($singleSearchRest->cuisine_option_11); ?></p> &nbsp;
                            <?php endif; ?>
                            <?php if(isset($singleSearchRest->cuisine_option_12)): ?>
                            <p><?php echo e($singleSearchRest->cuisine_option_12); ?></p> &nbsp;
                            <?php endif; ?>
                            <?php if(isset($singleSearchRest->cuisine_option_13)): ?>
                            <p><?php echo e($singleSearchRest->cuisine_option_13); ?></p> &nbsp;
                            <?php endif; ?>
                            <?php if(isset($singleSearchRest->cuisine_option_14)): ?>
                            <p><?php echo e($singleSearchRest->cuisine_option_14); ?></p> &nbsp;
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <div class="col-lg-5 ">
                    <div class="border-1 p-4 pt-5">
                        <?php if($not_logged_in): ?>
                        <div class="d-flex justify-content-center text-wrap">
                            <h4 class="text-danger"><?php echo e(__('msg.please')); ?> <a href="<?php echo e(route('login')); ?>" class="mailto"><?php echo e(__('msg.login')); ?></a> <?php echo e(__('msg.or')); ?> <a href="<?php echo e(route('signup')); ?>" class="mailto"><?php echo e(__('msg.sign_up')); ?></a> <?php echo e(__('msg.started')); ?></h4>
                        </div>
                        <?php elseif($rest_logged_in): ?>
                        <div class="d-flex flex-column justify-content-center align-items-center">
                            <h5 class="text-danger"><?php echo e(__('msg.rest_logout')); ?> <?php echo e(__('msg.please')); ?> <a href="<?php echo e(route('restaurant.logout')); ?>" class="mailto"><?php echo e(__('msg.logout')); ?></a></h5>
                        </div>
                        <?php else: ?>
                        <div class="d-flex justify-content-center">
                            <div>
                                <h3 class="link-underline-dark"><?php echo e(__('msg.make_reserve')); ?></h3>
                            </div>
                        </div>
                        <form action="<?php echo e(route('dinesX.single.restaurant',$singleSearchRest->id)); ?>" method="post" class="mb-4">
                            <?php echo csrf_field(); ?>
                            <input type="hidden" name="location" value="<?php echo e($location); ?>">
                            <div class="rounded-3 border-1 overflow-hidden d-flex justify-content-around align-items-center col-md-12 mb-2">
                                <i class="fa-solid fa-calendar-days col-3 d-flex justify-content-end "></i>
                                <input type="date" name="date" id="date" class="py-2 col-9 text-left ps-5 border-0  <?php $__errorArgs = ['date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" value="<?php echo e($date); ?>">
                                
                            </div>
                            <div class="row d-flex align-items-center ">

                                <div class=" col-lg-6 col-md-12">
                                    <select name="persons" id="persons" class="col-12 text-center py-3 bg-body-secondary btn btn-square border-2">
                                        <option value="1" <?php echo e($persons == '1' ? 'selected' : ''); ?>>1 <?php echo e(__('msg.person')); ?></option>
                                        <option value="2" <?php echo e($persons == '2' ? 'selected' : ''); ?>>2 <?php echo e(__('msg.person')); ?></option>
                                        <option value="3" <?php echo e($persons == '3' ? 'selected' : ''); ?>>3 <?php echo e(__('msg.person')); ?></option>
                                        <option value="4" <?php echo e($persons == '4' ? 'selected' : ''); ?>>4 <?php echo e(__('msg.person')); ?></option>
                                        <option value="5" <?php echo e($persons == '5' ? 'selected' : ''); ?>>5 <?php echo e(__('msg.person')); ?></option>
                                        <option value="6" <?php echo e($persons == '6' ? 'selected' : ''); ?>>6 <?php echo e(__('msg.person')); ?></option>
                                        <option value="7" <?php echo e($persons == '7' ? 'selected' : ''); ?>>7 <?php echo e(__('msg.person')); ?></option>
                                        <option value="8" <?php echo e($persons == '8' ? 'selected' : ''); ?>>8 <?php echo e(__('msg.person')); ?></option>
                                        <option value="9" <?php echo e($persons == '9' ? 'selected' : ''); ?>>9 <?php echo e(__('msg.person')); ?></option>
                                        <option value="10" <?php echo e($persons == '10' ? 'selected' : ''); ?>>10 <?php echo e(__('msg.person')); ?></option>
                                        <option value="11" <?php echo e($persons == '11' ? 'selected' : ''); ?>>11 <?php echo e(__('msg.person')); ?></option>
                                        <option value="12" <?php echo e($persons == '12' ? 'selected' : ''); ?>>12 <?php echo e(__('msg.person')); ?></option>
                                        <option value="13" <?php echo e($persons == '13' ? 'selected' : ''); ?>>13 <?php echo e(__('msg.person')); ?></option>
                                        <option value="14" <?php echo e($persons == '14' ? 'selected' : ''); ?>>14 <?php echo e(__('msg.person')); ?></option>
                                        <option value="15" <?php echo e($persons == '15' ? 'selected' : ''); ?>>15 <?php echo e(__('msg.person')); ?></option>
                                        <option value="16" <?php echo e($persons == '16' ? 'selected' : ''); ?>>16 <?php echo e(__('msg.person')); ?></option>
                                        <option value="17" <?php echo e($persons == '17' ? 'selected' : ''); ?>>17 <?php echo e(__('msg.person')); ?></option>
                                        <option value="18" <?php echo e($persons == '18' ? 'selected' : ''); ?>>18 <?php echo e(__('msg.person')); ?></option>
                                        <option value="19" <?php echo e($persons == '19' ? 'selected' : ''); ?>>19 <?php echo e(__('msg.person')); ?></option>
                                        <option value="20" <?php echo e($persons == '20' ? 'selected' : ''); ?>>20 <?php echo e(__('msg.person')); ?></option>
                                        <option value="larger_party" <?php echo e($persons == 'larger_party' ? 'selected' : ''); ?>><?php echo e(__('msg.larger_party')); ?></option>
                                    </select>
                                </div>
                                <div class="d-flex flex-column justify-content-center  col-lg-6 col-md-12">
                                    <input type="submit" value="Search" class=" py-3 btn btn-secondary border-1">
                                </div>
                            </div>
                        </form>
                        <p><?php echo e(__('msg.select_time')); ?></p>
                        <div class=" d-flex justify-content-between flex-wrap gap-3">
                            <?php
                            $timezone = 'Asia/Karachi';

                            $selectedDate = Carbon::parse($date, $timezone);
                            $isToday = $selectedDate->toDateString() === Carbon::now($timezone)->toDateString();

                            $now = Carbon::now($timezone);
                            $now24 = $now->format('H:i');
                            ?>
                            <?php $__currentLoopData = $locatSearchTime; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $time): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php
                            $slotTime = Carbon::createFromFormat('h:i A', $time->time_slot, $timezone)
                            ->setDate($selectedDate->year, $selectedDate->month, $selectedDate->day);

                            $slotTime24 = $slotTime->format('H:i');

                            // Skip past times if today
                            if ($isToday && $slotTime24 <= $now24) { continue; }; $totalTables=count($tables); $bookedTablesCount=Booking::where('rest_id', $singleSearchRest->id)
                                ->where('date', $date)
                                ->where('time', $time->time_slot)
                                ->where('paid', '1') // Only count paid bookings
                                ->count();


                                $isAvailable = $bookedTablesCount < $totalTables; ?> <?php if($isAvailable): ?> <form action="<?php echo e(route('dinesX.table', $time->id)); ?>" method="post" class="col-3 d-flex justify-content-center ">
                                    <?php echo csrf_field(); ?>
                                    <input type="hidden" name="location" value="<?php echo e($location); ?>">
                                    <input type="hidden" name="date" value="<?php echo e($date); ?>">
                                    <input type="hidden" name="persons" value="<?php echo e($persons); ?>">
                                    <input type="submit" class="btn book-btn px-2 col-12 text-center btn-square btn-outline-secondary" value="<?php echo e($time->time_slot); ?>">
                                    </form>
                                    <?php else: ?>
                                    <input type="submit" class="btn book-btn p-2 text-center btn-square btn-danger" disabled value="<?php echo e($time->time_slot); ?>">
                                    <?php endif; ?>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <div class="spacer-single"></div>

            <div class="row">
                <div class="review-wrapper">
                    <h5 class="mb-2"><?php echo e($locatSearchRating->count()); ?> <?php echo e(__('msg.all_reviews')); ?></h5>
                    <?php
                    $avg = round($locatSearchRating->avg('rating'),1);
                    ?>
                    <div class="g-4 ">
                        <?php for($i = 1; $i <= 5; $i++): ?> <?php if ($avg>= $i) {
                            $isFullStar = true;
                            $isHalfStar = false;
                            } elseif ($avg >= ($i - 0.3) && $avg < $i) { $isFullStar=false; $isHalfStar=true; } else { $isFullStar=false; $isHalfStar=false; } ?> <?php if($isHalfStar): ?> <i class="fa-solid fa-star-half-stroke ratingStar" star-value="<?php echo e($i); ?>"></i>
                                <?php elseif($isFullStar): ?>
                                <i class="fa-solid fa-star ratingStar" star-value="<?php echo e($i); ?>"></i>
                                <?php else: ?>
                                <i class="fa-regular fa-star ratingStar" star-value="<?php echo e($i); ?>"></i>
                                <?php endif; ?>
                                <?php endfor; ?>

                                <input type="hidden" name="rating" class="form-control rating-input" id="ratingInput" value="<?php echo e($avg); ?>">
                                <p><?php echo e($avg); ?> <?php echo e(__('msg.recent_rate')); ?></p>
                    </div>
                    <hr>
                </div>
                <?php $__currentLoopData = $locatSearchRating; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $rating): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php
                $userProfile = User::where('id', $rating->user_id)->first();
                ?>
                <div class="review-wrapper col-md-9">
                    <div class="d-flex justify-content-start align-items-start">
                        <div class="rounded-circle" style="overflow: hidden;">
                            <img src="<?php echo e(!empty($userProfile->photo) ? url('/uploads/user_img/' . $userProfile->photo) : url('/uploads/no_profile.jpg')); ?>" width="80" alt="User Profile Image">
                        </div>
                        <div class="d-flex flex-column justify-content-center mt-1 ps-3">
                            <h5><?php echo e($userProfile->name); ?></h5>
                            <div class="d-flex align-items-start">
                                <div class="d-flex mt-1 gap-1 fs-6">
                                    <i class="fa-solid fa-star ratingStar" star-value="1"></i>
                                    <i class="fa-solid fa-star ratingStar" star-value="2"></i>
                                    <i class="fa-solid fa-star ratingStar" star-value="3"></i>
                                    <i class="fa-solid fa-star ratingStar" star-value="4"></i>
                                    <i class="fa-solid fa-star ratingStar" star-value="5"></i>
                                </div>
                                <!-- Add the rating-input class to target it in JavaScript -->
                                <input type="hidden" name="rating" class="form-control rating-input" id="ratingInput<?php echo e($rating->id); ?>" value="<?php echo e($rating->rating); ?>">
                                <p class="ms-3"><?php echo e($rating->rating); ?>.0 <?php echo e(__('msg.rating')); ?></p>
                            </div>
                        </div>
                    </div>
                    <p><?php echo e($rating->comment); ?></p>
                    <hr>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    </section>
</div>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        let ratingInputs = document.querySelectorAll('.rating-input');

        ratingInputs.forEach(ratingInput => {
            let ratingStars = ratingInput.closest('.review-wrapper').querySelectorAll('.ratingStar');
            let currentRating = ratingInput.value;

            if (currentRating) {
                for (let i = 0; i < currentRating; i++) {
                    ratingStars[i].classList.add('text-warning');
                }
            }
        });
    });

</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('frontend.body.head', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\dinesxlng\resources\views/frontend/restaurant_single.blade.php ENDPATH**/ ?>