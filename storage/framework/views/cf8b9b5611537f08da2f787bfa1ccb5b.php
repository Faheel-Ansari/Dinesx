<?php $__env->startSection('title', 'DinesX.com'); ?>
<?php $__env->startSection('content'); ?>
<?php
use App\Models\RatingAndReview;
?>
<a href="#" id="back-to-top"></a>

<!-- page preloader begin -->
<div id="de-loader"></div>
<div class="no-bottom no-top" id="content">
    <div class="container relative  pt-5 z-index-1000">
        <div class="col-sm-12  text-center  mt-5 pt-5">
            <?php if(session('status') == 'loginandsingup'): ?>
            <div class="text-center mb-4 ">
                <h4 class="text-danger">Please <a href="<?php echo e(route('login')); ?>" class="mailto">Login</a> or <a href="<?php echo e(route('signup')); ?>" class="mailto">Sign-Up</a> to continue.</h4>
            </div>
            <?php elseif(session('status') == 'logout'): ?>
            <div class="text-center mb-4 ">
                <h4 class="text-danger">Restaurants can't book table. Please <a href="<?php echo e(route('restaurant.logout')); ?>" class="mailto">logout</a></h4>
            </div>
            <?php endif; ?>
            <form action="<?php echo e(route('dinesX.search')); ?>" method="post" class="row d-flex gap-2  justify-content-center align-items-center">
                <?php echo csrf_field(); ?>
                <div class="d-flex flex-column text-center col-lg-2 col-md-3">

                    
                    <span class="rounded-3 border-1 px-4 overflow-hidden d-flex justify-content-around align-items-center">
                        <i class="fa-solid fa-calendar-days"></i>
                        <input type="text" id="customDate" class="py-2 text-center border-0 no-bg <?php $__errorArgs = ['date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                    </span>
                    <!-- Hidden field to send formatted date -->
                    <input type="hidden" name="date" id="hiddenDate">
                    <span class="text-danger opacity-0"><?php echo e($errors->first('location')); ?></span>
                </div>
                
                <div class="d-flex flex-column col-lg-2 col-md-3">

                    
                    <span class="rounded-3 border-1">
                        <i class="fa-regular fa-user text-secondary"></i>
                        <select name="persons" name="person" id="person" class=" text-center py-2 border-0 no-bg">
                            <option value="1" class="text-black"><?php echo e(GoogleTranslate::trans('1 person',app()->getLocale())); ?></option>
                            <option value="2" class="text-black"><?php echo e(GoogleTranslate::trans('2 persons',app()->getLocale())); ?></option>
                            <option value="3" class="text-black"><?php echo e(GoogleTranslate::trans('3 persons',app()->getLocale())); ?></option>
                            <option value="4" class="text-black"><?php echo e(GoogleTranslate::trans('4 persons',app()->getLocale())); ?></option>
                            <option value="5" class="text-black"><?php echo e(GoogleTranslate::trans('5 persons',app()->getLocale())); ?></option>
                            <option value="6" class="text-black"><?php echo e(GoogleTranslate::trans('6 persons',app()->getLocale())); ?></option>
                            <option value="7" class="text-black"><?php echo e(GoogleTranslate::trans('7 persons',app()->getLocale())); ?></option>
                            <option value="8" class="text-black"><?php echo e(GoogleTranslate::trans('8 persons',app()->getLocale())); ?></option>
                            <option value="9" class="text-black"><?php echo e(GoogleTranslate::trans('9 persons',app()->getLocale())); ?></option>
                            <option value="10" class="text-black"><?php echo e(GoogleTranslate::trans('10 persons',app()->getLocale())); ?></option>
                            <option value="11" class="text-black"><?php echo e(GoogleTranslate::trans('11 persons',app()->getLocale())); ?></option>
                            <option value="12" class="text-black"><?php echo e(GoogleTranslate::trans('12 persons',app()->getLocale())); ?></option>
                            <option value="13" class="text-black"><?php echo e(GoogleTranslate::trans('13 persons',app()->getLocale())); ?></option>
                            <option value="14" class="text-black"><?php echo e(GoogleTranslate::trans('14 persons',app()->getLocale())); ?></option>
                            <option value="15" class="text-black"><?php echo e(GoogleTranslate::trans('15 persons',app()->getLocale())); ?></option>
                            <option value="16" class="text-black"><?php echo e(GoogleTranslate::trans('16 persons',app()->getLocale())); ?></option>
                            <option value="17" class="text-black"><?php echo e(GoogleTranslate::trans('17 persons',app()->getLocale())); ?></option>
                            <option value="18" class="text-black"><?php echo e(GoogleTranslate::trans('18 persons',app()->getLocale())); ?></option>
                            <option value="19" class="text-black"><?php echo e(GoogleTranslate::trans('19 persons',app()->getLocale())); ?></option>
                            <option value="20" class="text-black"><?php echo e(GoogleTranslate::trans('20 persons',app()->getLocale())); ?></option>
                            <option value="larger_party" class="text-black"><?php echo e(GoogleTranslate::trans('Larger Party',app()->getLocale())); ?></option>
                        </select>
                    </span>
                    <span class="text-danger opacity-0"><?php echo e($errors->first('location')); ?></span>
                </div>

                <div class="d-flex flex-column align-items-center col-lg-5 col-md-6">
                    <span class="col-12 border-1 rounded-3 d-flex ps-2">
                        <i class="fa-solid fa-magnifying-glass fs-4 pt-2 mt-1 text-dark col-1"></i>
                        <input type="text" name="location" class=" col-11 border-0 px-2 py-2 this_focus" placeholder="<?php echo e(GoogleTranslate::trans('Search by, Location',app()->getLocale())); ?>">
                    </span>
                    <span class="text-danger"><?php echo e($errors->first('location')); ?></span>
                </div>
                <div class="d-flex flex-column col-md-3 col-lg-2">
                    <span class="col-lg-12 btn-danger rounded-3">
                        
                        <i class="fa-solid fa-magnifying-glass fs-6"></i>
                        <input type="submit" value='<?php echo e(GoogleTranslate::trans("Let's go",app()->getLocale())); ?>' class="text-white text-bold no-bg border-0 px-3 py-2 ">
                    </span>
                    <span class="text-danger opacity-0"><?php echo e(GoogleTranslate::trans($errors->first('location'),app()->getLocale())); ?></span>
                </div>
            </form>
        </div>
    </div>
    
    <div class="container mt-5 ">
        <div class="row ">
            <div id="carouselExampleAutoplaying" class="carousel slide" data-bs-ride="carousel">
                <div class="carousel-inner">
                    <?php $__currentLoopData = $top_banner; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $banner): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    
                    <div class="carousel-item <?php if($index == 0): ?> active <?php endif; ?>">
                        <img src="<?php echo e(asset('./uploads/admin_images/'. $banner->top_banner)); ?>" class="d-block rounded-5" style="height: 50vh; object-fit: cover; object-position: center;" alt="...">
                    </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
                
            </div>
            
        </div>
    </div>

    <section id="" class="relative ">
        <div class="container d-flex flex-column align-items-center">
            <div class="row hexagon-wrapper mb-5 col-12 d-flex flex-column align-items-center justify-content-center">
                <span class="d-flex justify-content-center">
                    <h2 class=""><?php echo e(GoogleTranslate::trans('Explore Quick Cuisines',app()->getLocale())); ?></h2>
                </span>
                <div class="d-flex scroll-container cuisine_slider gap-4 justify-content-around">
                    <div class="cuisine_slider_inner d-flex gap-4">

                        <?php $__currentLoopData = $cuisines; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cuisine): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <a href="<?php echo e(route('dinesX.search.cuisine',$cuisine->id)); ?>" class="cuisine_anchor">
                            <span class="cuisine_circle rounded-circle text-white overflow-hidden d-flex align-items-center justify-content-center">
                                <img src="<?php echo e(asset('/uploads/admin_images/'.$cuisine->cuisine_img)); ?>" width="110%" alt="">
                            </span>
                            <h4 class="cuisine_name mt-3 text-center"><?php echo e(GoogleTranslate::trans($cuisine->cuisine_name,app()->getLocale())); ?></h4>
                        </a>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                    </div>
                </div>
            </div>
            <div class="row hexagon-wrapper mb-5 col-12 d-flex flex-column align-items-center justify-content-center">
                <span class="d-flex justify-content-center">
                    <h2 class=""><?php echo e(GoogleTranslate::trans('More on DinesX',app()->getLocale())); ?></h2>
                </span>
                <div class="d-flex scroll-container more_slider justify-content-around">
                    <div class="more-slider col-12 d-flex gap-2">
                        <?php $__currentLoopData = $explore_more; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $card): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <a href="<?php echo e(route('dinesX.search.option',$card->id)); ?>" class="more_anchor col-lg-3 col-md-4 col-12 d-flex justify-content-center rounded-4 py-3 px-2 gap-5 align-items-center flex-column border-2 border-secondary border">
                            <h4 class="more_name  text-center"><?php echo e(GoogleTranslate::trans($card->explore_more_name,app()->getLocale())); ?></h4>
                            <span class="rounded-bottom-4  rounded-top-1 text-white overflow-hidden d-flex align-items-center justify-content-center">
                                <img src="<?php echo e(asset('/uploads/admin_images/'.$card->explore_more_img)); ?>" class="more_image" width="120%" alt="">
                            </span>
                        </a>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>


                    </div>
                </div>
            </div>


            <div class="container pt-5  d-flex justify-content-center">
                <div class="row spot-wrapper mt-5 col-12 d-flex flex-column align-items-center justify-content-center">
                    <span class="d-flex justify-content-center">
                        <h2 class=""><?php echo e(GoogleTranslate::trans('In the Spotlight',app()->getLocale())); ?></h2>
                    </span>
                    <div class="d-flex spot-container scroll-container spotrest-container justify-content-around">
                        <div class="spot-slider d-flex col-12 gap-2">
                            <?php $__currentLoopData = $spotRestaurants; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $spotRestaurant): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php
                            $spotRating = RatingAndReview::where('rest_id', $spotRestaurant->id)->get();
                            $avg = round($spotRating->avg('rating'),1);
                            ?>

                            <form action="<?php echo e(route('dinesX.single.restaurant',$spotRestaurant->id)); ?>" class="col-lg-3 col-md-4 rounded-1 col-12 bg-body-tertiary spot-card border-1 p-2" method="post">
                                <?php echo csrf_field(); ?>
                                <input type="hidden" name="location" value="<?php echo e($spotRestaurant->city); ?>">
                                <button type="submit" class="bg-body-tertiary border-0 p-0">
                                    <div class="row d-flex align-items-center flex-column">
                                        <div class="col-11 text-light rounded-1 d-flex align-items-center justify-content-center overflow-hidden">
                                            <img src="<?php echo e(asset('./uploads/restaurant_img/'.$spotRestaurant->main_img)); ?>" width="110%" class="spotimg" alt="">
                                        </div>
                                        <div class="col-md-11 text-wrap d-flex flex-column justify-content-start align-items-start">
                                            <h4><?php echo e($spotRestaurant->name); ?></h4>
                                            <p><?php echo e(GoogleTranslate::trans($spotRestaurant->city,app()->getLocale())); ?></p>
                                            <div class="review-wrapper d-flex align-items-start ">
                                                <div class=" ">
                                                    <?php for($i = 1; $i <= 5; $i++): ?> <?php $isFullStar=false; $isHalfStar=false; if ($avg>= $i) {
                                                        $isFullStar = true;
                                                        }

                                                        elseif ($avg >= $i - 0.5 && $avg < $i) { $isHalfStar=true; } else { $isFullStar=false; $isHalfStar=false; } ?> <?php if($isHalfStar): ?> <i class="fa-solid fa-star-half-stroke ratingStar" star-value="<?php echo e($i); ?>"></i>
                                                            <?php elseif($isFullStar): ?>
                                                            <i class="fa-solid fa-star ratingStar" star-value="<?php echo e($i); ?>"></i>
                                                            <?php else: ?>
                                                            <i class="fa-regular fa-star ratingStar" star-value="<?php echo e($i); ?>"></i>
                                                            <?php endif; ?>
                                                            <?php endfor; ?>

                                                            <input type="hidden" name="rating" class="form-control rating-input" id="ratingInput" value="<?php echo e($avg); ?>">
                                                </div>
                                                <p class="ms-3 "><?php echo e($avg); ?> <?php echo e(GoogleTranslate::trans('rating',app()->getLocale())); ?></p>
                                            </div>
                                        </div>
                                    </div>
                                </button>
                            </form>

                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                        </div>
                    </div>
                </div>
            </div>
            <div class="container pt-5 d-flex justify-content-center">
                <div class="row spot-wrapper mt-5 col-12 d-flex flex-column align-items-center justify-content-center">
                    <span class="d-flex justify-content-center">
                        <h2 class=""><?php echo e(GoogleTranslate::trans('Sponsor Advertisment',app()->getLocale())); ?></h2>
                    </span>
                    <h4><?php echo e(GoogleTranslate::trans('Featured these:',app()->getLocale())); ?></h4>
                    <div class="d-flex feature-container scroll-container gap-4 justify-content-around">
                        <div class="feature-slider d-flex col-12 gap-2">
                            <?php $__currentLoopData = $featureRestaurants; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $featureRestaurant): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <form action="<?php echo e(route('dinesX.single.restaurant',$featureRestaurant->id)); ?>" class="col-lg-3 col-md-4 col-12 rounded-1 bg-body-tertiary feature-card border-1 p-2" method="post">
                                <?php echo csrf_field(); ?>
                                <input type="hidden" name="location" value="<?php echo e($featureRestaurant->city); ?>">
                                <button type="submit" class="no-bg border-0 p-0">
                                    <div class="row d-flex align-items-center flex-column">
                                        <div class="col-11 text-light rounded-1 d-flex align-items-center justify-content-center overflow-hidden">
                                            <img src="<?php echo e(asset('./uploads/restaurant_img/'.$featureRestaurant->main_img)); ?>" width="110%" class="featureimg" alt="">

                                        </div>
                                        <div class="col-md-11 ms-2 text-wrap d-flex flex-column justify-content-start align-items-start">
                                            <h4><?php echo e($featureRestaurant->name); ?></h4>
                                            <p><?php echo e(GoogleTranslate::trans($featureRestaurant->city,app()->getLocale())); ?></p>
                                        </div>
                                    </div>
                                </button>
                            </form>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                        </div>
                    </div>
                </div>
            </div>
            <div class="container pt-5 d-flex justify-content-center">
                <div class="row spot-wrapper mt-5 col-12 d-flex flex-column align-items-center justify-content-center">
                    <h4><?php echo e(GoogleTranslate::trans('Budget Cuisines:',app()->getLocale())); ?></h4>
                    <div class="budget-container scroll-container justify-content-around">
                        <div class="spot-slider d-flex col-12 gap-2">
                            <?php $__currentLoopData = $budgetRestaurants; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $budgetRestaurant): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <form action="<?php echo e(route('dinesX.single.restaurant',$budgetRestaurant->id)); ?>" class="col-lg-3 col-md-4 col-12 rounded-1 bg-body-tertiary budget-card border-1 p-2" method="post">
                                <?php echo csrf_field(); ?>
                                <input type="hidden" name="location" value="<?php echo e($budgetRestaurant->city); ?>">
                                <button type="submit" class="no-bg border-0 p-0">
                                    <div class="row d-flex align-items-center flex-column">
                                        <div class="col-11 text-light rounded-1 d-flex align-items-center justify-content-center overflow-hidden">
                                            <img src="<?php echo e(asset('./uploads/restaurant_img/'.$budgetRestaurant->main_img)); ?>" width="110%" class="budgetimg" alt="">
                                        </div>
                                        <div class="col-md-11 ms-2 text-wrap d-flex flex-column justify-content-start align-items-start">
                                            <h4><?php echo e($budgetRestaurant->name); ?></h4>
                                            <p><?php echo e(GoogleTranslate::trans($budgetRestaurant->city,app()->getLocale())); ?></p>
                                        </div>
                                    </div>
                                </button>
                            </form>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="container mt-5 pt-3 ">
            <div class="py-3 border-bottom">
                <h3><?php echo e(GoogleTranslate::trans('Explore DinesX',app()->getLocale())); ?></h3>
            </div>
            <div class="row mt-4 d-flex align-items-center gap-4 justify-content-between">
                <form action="<?php echo e(route('dinesX.search')); ?>" method="POST" class="col-md-3 ">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="persons" value="1">
                    <input type="submit" name="location" class="col-md-12 py-3 explore_widget btn rounded-4 btn-outline-danger border-dark" value="<?php echo e(GoogleTranslate::trans('London',app()->getLocale())); ?>" readonly>
                </form>
                <form action="<?php echo e(route('dinesX.search')); ?>" method="POST" class="col-md-3">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="persons" value="1">
                    <input type="submit" name="location" class="col-md-12 py-3 explore_widget btn rounded-4 btn-outline-danger border-dark" value="<?php echo e(GoogleTranslate::trans('Birmingham',app()->getLocale())); ?>" readonly>
                </form>
                <form action="<?php echo e(route('dinesX.search')); ?>" method="POST" class="col-md-3">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="persons" value="1">
                    <input type="submit" name="location" class="col-md-12 py-3 explore_widget btn rounded-4 btn-outline-danger border-dark" value="<?php echo e(GoogleTranslate::trans('Glasgow',app()->getLocale())); ?>" readonly>
                </form>
                <form action="<?php echo e(route('dinesX.search')); ?>" method="POST" class="col-md-3">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="persons" value="1">
                    <input type="submit" name="location" class="col-md-12 py-3 explore_widget btn rounded-4 btn-outline-danger border-dark" value="<?php echo e(GoogleTranslate::trans('Liverpool',app()->getLocale())); ?>" readonly>
                </form>
                <form action="<?php echo e(route('dinesX.search')); ?>" method="POST" class="col-md-3">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="persons" value="1">
                    <input type="submit" name="location" class="col-md-12 py-3 explore_widget btn rounded-4 btn-outline-danger border-dark" value="<?php echo e(GoogleTranslate::trans('Bristol',app()->getLocale())); ?>" readonly>
                </form>
                <form action="<?php echo e(route('dinesX.search')); ?>" method="POST" class="col-md-3">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="persons" value="1">
                    <input type="submit" name="location" class="col-md-12 py-3 explore_widget btn rounded-4 btn-outline-danger border-dark" value="<?php echo e(GoogleTranslate::trans('Manchester',app()->getLocale())); ?>" readonly>
                </form>
                <form action="<?php echo e(route('dinesX.search')); ?>" method="POST" class="col-md-3">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="persons" value="1">
                    <input type="submit" name="location" class="col-md-12 py-3 explore_widget btn rounded-4 btn-outline-danger border-dark" value="<?php echo e(GoogleTranslate::trans('Sheffield',app()->getLocale())); ?>" readonly>
                </form>
                <form action="<?php echo e(route('dinesX.search')); ?>" method="POST" class="col-md-3">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="persons" value="1">
                    <input type="submit" name="location" class="col-md-12 py-3 explore_widget btn rounded-4 btn-outline-danger border-dark" value="<?php echo e(GoogleTranslate::trans('Leeds',app()->getLocale())); ?>" readonly>
                </form>
                <form action="<?php echo e(route('dinesX.search')); ?>" method="POST" class="col-md-3">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="persons" value="1">
                    <input type="submit" name="location" class="col-md-12 py-3 explore_widget btn rounded-4 btn-outline-danger border-dark" value="<?php echo e(GoogleTranslate::trans('Edinburgh',app()->getLocale())); ?>" readonly>
                </form>
                <form action="<?php echo e(route('dinesX.search')); ?>" method="POST" class="col-md-3">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="persons" value="1">
                    <input type="submit" name="location" class="col-md-12 py-3 explore_widget btn rounded-4 btn-outline-danger border-dark" value="<?php echo e(GoogleTranslate::trans('Leicester',app()->getLocale())); ?>" readonly>
                </form>
                <form action="<?php echo e(route('dinesX.search')); ?>" method="POST" class="col-md-3">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="persons" value="1">
                    <input type="submit" name="location" class="col-md-12 py-3 explore_widget btn rounded-4 btn-outline-danger border-dark" value="<?php echo e(GoogleTranslate::trans('Bradford',app()->getLocale())); ?>" readonly>
                </form>
                <form action="<?php echo e(route('dinesX.search')); ?>" method="POST" class="col-md-3">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="persons" value="1">
                    <input type="submit" name="location" class="col-md-12 py-3 explore_widget btn rounded-4 btn-outline-danger border-dark" value="<?php echo e(GoogleTranslate::trans('Belfast',app()->getLocale())); ?>" readonly>
                </form>
                <form action="<?php echo e(route('dinesX.search')); ?>" method="POST" class="col-md-3">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="persons" value="1">
                    <input type="submit" name="location" class="col-md-12 py-3 explore_widget btn rounded-4 btn-outline-danger border-dark" value="<?php echo e(GoogleTranslate::trans('Nottingham',app()->getLocale())); ?>" readonly>
                </form>
                <form action="<?php echo e(route('dinesX.search')); ?>" method="POST" class="col-md-3">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="persons" value="1">
                    <input type="submit" name="location" class="col-md-12 py-3 explore_widget btn rounded-4 btn-outline-danger border-dark" value="<?php echo e(GoogleTranslate::trans('Newcastle',app()->getLocale())); ?>" readonly>
                </form>
                <form action="<?php echo e(route('dinesX.search')); ?>" method="POST" class="col-md-3">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="persons" value="1">
                    <input type="submit" name="location" class="col-md-12 py-3 explore_widget btn rounded-4 btn-outline-danger border-dark" value="<?php echo e(GoogleTranslate::trans('Southampton',app()->getLocale())); ?>" readonly>
                </form>
                <form action="<?php echo e(route('dinesX.search')); ?>" method="POST" class="col-md-3">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="persons" value="1">
                    <input type="submit" name="location" class="col-md-12 py-3 explore_widget btn rounded-4 btn-outline-danger border-dark" value="<?php echo e(GoogleTranslate::trans('Derby',app()->getLocale())); ?>" readonly>
                </form>
                <form action="<?php echo e(route('dinesX.search')); ?>" method="POST" class="col-md-3">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="persons" value="1">
                    <input type="submit" name="location" class="col-md-12 py-3 explore_widget btn rounded-4 btn-outline-danger border-dark" value="<?php echo e(GoogleTranslate::trans('Kent',app()->getLocale())); ?>" readonly>
                </form>
                <form action="<?php echo e(route('dinesX.search')); ?>" method="POST" class="col-md-3">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="persons" value="1">
                    <input type="submit" name="location" class="col-md-12 py-3 explore_widget btn rounded-4 btn-outline-danger border-dark" value="<?php echo e(GoogleTranslate::trans('Cardiff',app()->getLocale())); ?>" readonly>
                </form>
            </div>
        </div>
        <div class="container mt-5 ">
            <div class="row ">
                <div id="carouselExampleAutoplaying" class="carousel slide" data-bs-ride="carousel">
                    <div class="carousel-inner">
                        <?php $__currentLoopData = $bottom_banner; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $banner): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="carousel-item <?php if($index == 0): ?> active <?php endif; ?>">
                            <img src="<?php echo e(asset('./uploads/admin_images/'.$banner->bottom_banner)); ?>" class="d-block rounded-5" style="height: 50vh; object-fit: cover; object-position: center;" alt="...">
                        </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                    
                    
                </div>
                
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

        let url = "<?php echo e(route('dinesX.lang.change')); ?>";
        document.querySelector('#languages').addEventListener('change', (e) => {
            window.location.href = url + "?lang=" + e.target.value

        })
    });

    const cuisineContainer = document.querySelector('.cuisine_slider.scroll-container');
    const cuisineItems = cuisineContainer.querySelectorAll('.cuisine_anchor');
    let cuisineIndex = 0;

    function getItemWidth() {
        const item = cuisineItems[0];
        const style = window.getComputedStyle(item);
        const margin = parseFloat(style.marginLeft) + parseFloat(style.marginRight);
        return item.offsetWidth + margin;
    }

    let itemWidth = getItemWidth();

    function scrollToItem(index, behavior = 'smooth') {
        cuisineContainer.scrollTo({
            left: index * itemWidth
            , behavior: behavior
        });
    }

    function autoScroll() {
        cuisineIndex++;
        if (cuisineIndex >= cuisineItems.length) {
            scrollToItem(0, 'auto');
            cuisineIndex = 0;

            // Slightly longer delay to ensure reset is processed
            setTimeout(() => {
                scrollToItem(cuisineIndex, 'smooth');
            }, 100);
        } else {
            scrollToItem(cuisineIndex);
        }
    }

    setInterval(autoScroll, 3000);



    // const moreContainer = document.querySelector('.more_slider.scroll-container');
    // const moreItems = moreContainer.querySelectorAll('.more_anchor');

    // let moreIndex = 0;

    // setInterval(() => {
    //     moreIndex++;

    //     if (moreIndex >= moreItems.length) {
    //         moreIndex = 0;
    //         // Instant jump back to the first item
    //         moreContainer.scrollTo({
    //             left: moreItems[moreIndex].offsetLeft
    //             , behavior: 'auto' // prevents slow scroll back
    //         });
    //     } else {
    //         // Smooth scroll to the next item
    //         moreContainer.scrollTo({
    //             left: moreItems[moreIndex].offsetLeft
    //             , behavior: 'smooth'
    //         });
    //     }
    // }, 3000);

    const spotrestContainer = document.querySelector('.scroll-container.spot-container');
    const spotItems = spotrestContainer.querySelectorAll('.spot-card');
    let spotIndex = 0;

    function getSpotItemWidth() {
        const item = spotItems[0];
        const style = window.getComputedStyle(item);
        const margin = parseFloat(style.marginLeft) + parseFloat(style.marginRight);
        return item.offsetWidth + margin;
    }

    let spotItemWidth = getSpotItemWidth();

    function scrollToSpotItem(index, behavior = 'smooth') {
        spotrestContainer.scrollTo({
            left: index * spotItemWidth
            , behavior: behavior
        });
    }

    function autoScrollSpots() {
        spotIndex++;
        if (spotIndex >= spotItems.length) {
            scrollToSpotItem(0, 'auto');
            spotIndex = 0;

            // Small delay to allow the hard reset to complete
            setTimeout(() => {
                scrollToSpotItem(spotIndex, 'smooth');
            }, 100);
        } else {
            scrollToSpotItem(spotIndex);
        }
    }

    setInterval(autoScrollSpots, 3000);


    const featurerestContainer = document.querySelector('.scroll-container.feature-container');
    const featureItems = featurerestContainer.querySelectorAll('.feature-card');

    let featureIndex = 0;

    setInterval(() => {
        featureIndex++;

        if (featureIndex >= featureItems.length) {
            featureIndex = 0;
            // Instant jump back to the first item
            featurerestContainer.scrollTo({
                left: featureItems[featureIndex].offsetLeft
                , behavior: 'auto' // prevents slow scroll back
            });
        } else {
            // Smooth scroll to the next item
            featurerestContainer.scrollTo({
                left: featureItems[featureIndex].offsetLeft
                , behavior: 'smooth'
            });
        }
    }, 3000);

    const budgetrestContainer = document.querySelector('.scroll-container.budget-container');
    const budgetItems = budgetrestContainer.querySelectorAll('.budget-card');

    let budgetIndex = 0;

    setInterval(() => {
        budgetIndex++;

        if (budgetIndex >= budgetItems.length) {
            budgetIndex = 0;
            // Instant jump back to the first item
            budgetrestContainer.scrollTo({
                left: budgetItems[budgetIndex].offsetLeft
                , behavior: 'auto' // prevents slow scroll back
            });
        } else {
            // Smooth scroll to the next item
            budgetrestContainer.scrollTo({
                left: budgetItems[budgetIndex].offsetLeft
                , behavior: 'smooth'
            });
        }
    }, 3000);

</script>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('frontend.body.head', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\reservationdinesX\resources\views/frontend/index.blade.php ENDPATH**/ ?>