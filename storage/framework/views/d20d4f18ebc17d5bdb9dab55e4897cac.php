<?php $__env->startSection('title', 'DinesX | Search Restaurant'); ?>
<?php $__env->startSection('content'); ?>
<?php
use Carbon\Carbon;
use App\Models\TimeSlot;
use App\Models\Booking;
use App\Models\Restaurant;
use App\Models\Table;
?>
<style>
    .expand {
        height: 18vh;
        overflow: hidden;
    }

</style>
<a href="#" id="back-to-top"></a>
<div id="de-loader"></div>
<div class="no-bottom no-top" id="content">

    <div id="top"></div>
    <section id="section_form" class="relative ">
        <?php if(session('date') || (session('locatSearchRest') && session('location')&& session('persons'))): ?>
        <?php
        $locatSearchRest = session('locatSearchRest');
        $date = session('date');
        $location = session('location');
        $persons = session('persons');
        ?>
        <div class="container">
            <form action="<?php echo e(route('dinesX.search')); ?>" method="POST" id="searchForm" class="">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="location" value="<?php echo e($location); ?>">
                <input type="hidden" name="date" value="<?php echo e($date); ?>">
                <input type="hidden" name="persons" value="<?php echo e($persons); ?>">
                <div class="row d-flex justify-content-around">
                    <div class="d-flex flex-column col-md-3">

                        <label for="date"><?php echo e(__('msg.date')); ?></label>
                        <span class="rounded-3 border-1 px-4 overflow-hidden d-flex justify-content-around align-items-center">
                            <i class="fa-solid fa-calendar-days"></i>
                            <input type="text" id="searchDate" class="py-2 text-center border-0 no-bg <?php $__errorArgs = ['date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" value="<?php echo e(\Carbon\Carbon::parse($date)->format('d M')); ?>">
                        </span>
                        <input type="hidden" name="date" id="hiddenDate" value="<?php echo e($date); ?>">
                    </div>
                    <div class="d-flex flex-column col-md-3">

                        <label for="person"><?php echo e(__('msg.person')); ?></label>
                        <span class="rounded-3 border-1 d-flex align-items-center justify-content-center">
                            <i class="fa-regular fa-user  fs-5 text-secondary"></i>
                            <select name="persons" id="person" class=" text-center col-10 py-2 border-0">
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
                        </span>
                    </div>
                    <div class="d-flex flex-column col-md-4 ">

                        <label for="location"><?php echo e(__('msg.location')); ?></label>
                        
                        <span class="col-12 border-1 rounded-3 d-flex gap-3 align-items-center  ps-2">
                            <i class="fa-solid fa-magnifying-glass fs-4 text-dark col-1"></i>
                            <input type="text" name="location" class="  py-2 no-bg border-0" value="<?php echo e($location); ?>">
                        </span>
                    </div>
                    <div class="d-flex flex-column justify-content-center pt-4 col-md-2 ">

                        <input type="submit" value="Search" class=" py-2 btn btn-danger border-1">
                    </div>
                </div>

                <div class="container pt-5">
                    <div class="row g-4 d-flex justify-content-between">
                        <!-- room begin -->
                        <div class="col-lg-3">
                            
                    <div class="row regions border-bottom pb-3">
                        <div class="d-flex align-items-center mb-2 gap-2">
                            <i class="fa-solid fa-location-dot"></i>
                            <h5 class="mt-2"><?php echo e(__('msg.region')); ?></h5>
                        </div>
                        <div class="d-flex align-items-start  gap-2 ">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="region[]" value="cityoflondon" id="flexSwitchCheckCityoflondon" <?php echo e(in_array('cityoflondon', old('region', session('region', [])) ?? []) ? 'checked' : ''); ?>>
                                <label class="form-check-label" for="flexSwitchCheckCityoflondon"><?php echo e(__('msg.city_london')); ?> london</label>
                            </div>
                            
                        </div>
                        <div class="d-flex align-items-start  gap-2 ">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="region[]" value="northlondon" id="flexSwitchCheckNorthlondon" <?php echo e(in_array('northlondon', old('region', session('region', [])) ?? []) ? 'checked' : ''); ?>>
                                <label class="form-check-label" for="flexSwitchCheckNorthlondon"><?php echo e(__('msg.north')); ?> london</label>
                            </div>
                            
                        </div>
                        <div class="d-flex align-items-start  gap-2 ">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="region[]" value="northwestlondon" id="flexSwitchCheckNorthWestlondon" <?php echo e(in_array('northwestlondon', old('region', session('region', [])) ?? []) ? 'checked' : ''); ?>>
                                <label class="form-check-label" for="flexSwitchCheckNorthWestlondon"><?php echo e(__('msg.north_west')); ?> london</label>
                            </div>
                            
                        </div>
                        <div class="d-flex align-items-start  gap-2 ">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="region[]" value="southeastlondon" id="flexSwitchCheckSouthEastlondon" <?php echo e(in_array('southeastlondon', old('region', session('region', [])) ?? []) ? 'checked' : ''); ?>>
                                <label class="form-check-label" for="flexSwitchCheckSouthEastlondon"><?php echo e(__('msg.south_east')); ?> london</label>
                            </div>
                            
                        </div>
                        <div class="d-flex align-items-start  gap-2 ">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="region[]" value="southwestlondon" id="flexSwitchCheckSouthWestlondon" <?php echo e(in_array('southwestlondon', old('region', session('region', [])) ?? []) ? 'checked' : ''); ?>>
                                <label class="form-check-label" for="flexSwitchCheckSouthWestlondon"><?php echo e(__('msg.south_west')); ?> london</label>
                            </div>
                            
                        </div>
                        <div class="d-flex align-items-start  gap-2 ">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="region[]" value="westendlondon" id="flexSwitchCheckWestEndlondon" <?php echo e(in_array('westendlondon', old('region', session('region', [])) ?? []) ? 'checked' : ''); ?>>
                                <label class="form-check-label" for="flexSwitchCheckWestEndlondon"><?php echo e(__('msg.west_end')); ?> london</label>
                            </div>
                            
                        </div>
                    </div>
                    
                    
                </div>
            </form>
            <div class="col-lg-9 ">
                <div class="row d-flex justify-content-end gap-3">
                    
                <?php if(session('option') && session('optionRest')): ?>
                <?php
                $option = session('option');
                $optionRest = session('optionRest');
                $optionAvailable = false;
                ?>
                <?php $__currentLoopData = $optionRest; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $restaurant): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php if($restaurant->more_option_1 == $option->explore_more_name || $restaurant->more_option_2 == $option->explore_more_name || $restaurant->more_option_3 == $option->explore_more_name || $restaurant->more_option_4 == $option->explore_more_name || $restaurant->more_option_5 == $option->explore_more_name): ?>
                <?php
                $optionAvailable = true;
                ?>
                <div class="col-lg-11 border-1 rounded-1 p-4">
                    <form action="<?php echo e(route('dinesX.single.restaurant',$restaurant->id)); ?>" method="post">
                        <?php echo csrf_field(); ?>
                        <input type="hidden" name="location" value="<?php echo e($location); ?>">
                        <input type="hidden" name="date" value="<?php echo e($date); ?>">
                        <input type="hidden" name="persons" value="<?php echo e($persons); ?>">
                        <div class="row">
                            <button type="submit" class="col-md-3 relative text-light border-0 no-bg p-0">
                                <img src="<?php echo e(asset('./uploads/restaurant_img/'.$restaurant->main_img)); ?>" width="130%" class="img-fluid rounded-1" alt="">
                            </button>
                            <div class="col-md-9 d-flex align-items-center justify-content-center no-bg">
                                <div class="col-6">
                                    <input type="submit" value="<?php echo e($restaurant->name); ?>" class="fs-3 py-3 border-0 no-bg">
                                    <p><?php echo e($restaurant->city); ?></p>
                                    <p><?php echo e($restaurant->b_address); ?></p>
                                </div>
                                <div class="col-6 d-flex align-items-start justify-content-end">
                                    <input type="submit" class="btn btn-outline-danger" value="<?php echo e(__('msg.explore_rest')); ?>">
                                </div>

                            </div>
                        </div>
                    </form>

                </div>
                <?php endif; ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <?php if($optionAvailable == false): ?>
                <h3 class="text-center"><i class="fa-solid fa-magnifying-glass fs-3"></i> <?php echo e(__('msg.not_found')); ?></h3>
                <?php endif; ?>
                <?php elseif(session('cuisine') && session('cuisineRest')): ?>
                <?php
                $cuisine = session('cuisine');
                $cuisineRest = session('cuisineRest');
                $cuisineAvailable = false;
                ?>
                <?php $__currentLoopData = $cuisineRest; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $restaurant): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php if($restaurant->cuisine_option_1 == $cuisine->cuisine_name || $restaurant->cuisine_option_2 == $cuisine->cuisine_name || $restaurant->cuisine_option_3 == $cuisine->cuisine_name || $restaurant->cuisine_option_4 == $cuisine->cuisine_name || $restaurant->cuisine_option_5 == $cuisine->cuisine_name|| $restaurant->cuisine_option_6 == $cuisine->cuisine_name|| $restaurant->cuisine_option_7 == $cuisine->cuisine_name|| $restaurant->cuisine_option_8 == $cuisine->cuisine_name|| $restaurant->cuisine_option_9 == $cuisine->cuisine_name|| $restaurant->cuisine_option_10 == $cuisine->cuisine_name|| $restaurant->cuisine_option_11 == $cuisine->cuisine_name|| $restaurant->cuisine_option_12 == $cuisine->cuisine_name|| $restaurant->cuisine_option_13 == $cuisine->cuisine_name|| $restaurant->cuisine_option_14 == $cuisine->cuisine_name): ?>
                <?php
                $cuisineAvailable = true;
                ?>
                <div class="col-lg-11 border-1 rounded-1 p-4">
                    <form action="<?php echo e(route('dinesX.single.restaurant',$restaurant->id)); ?>" method="post">
                        <?php echo csrf_field(); ?>
                        <input type="hidden" name="location" value="<?php echo e($location); ?>">
                        <input type="hidden" name="date" value="<?php echo e($date); ?>">
                        <input type="hidden" name="persons" value="<?php echo e($persons); ?>">
                        <div class="row">
                            <button type="submit" class="col-md-3 relative text-light border-0 no-bg p-0">
                                <img src="<?php echo e(asset('./uploads/restaurant_img/'.$restaurant->main_img)); ?>" width="130%" class="img-fluid rounded-1" alt="">
                            </button>
                            <div class="col-md-9 d-flex align-items-center justify-content-center no-bg">
                                <div class="col-6">
                                    <input type="submit" value="<?php echo e($restaurant->name); ?>" class="fs-3 py-3 border-0 no-bg">
                                    <p><?php echo e($restaurant->city); ?></p>
                                    <p><?php echo e($restaurant->b_address); ?></p>
                                </div>
                                <div class="col-6 d-flex align-items-start justify-content-end">
                                    <input type="submit" class="btn btn-outline-danger" value="<?php echo e(__('msg.explore_rest')); ?>">
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                <?php endif; ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <?php if($cuisineAvailable == false): ?>
                <h3 class="text-center"><i class="fa-solid fa-magnifying-glass fs-3"></i> <?php echo e(__('msg.not_found')); ?></h3>
                <?php endif; ?>
                <?php elseif(session('region')): ?>
                <?php
                $region = session('region');
                $regionAvailable = false;
                ?>
                <?php $__currentLoopData = $region; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $reg): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php
                $restaurants = Restaurant::where('city',$location)->Where('region',$reg)->get();
                ?>
                <?php if($restaurants->isNotEmpty()): ?>
                <?php
                $regionAvailable = true;
                ?>
                <?php $__currentLoopData = $restaurants; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $restaurant): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="col-lg-11 border-1 rounded-1 p-4">
                    <form action="<?php echo e(route('dinesX.single.restaurant',$restaurant->id)); ?>" method="post">
                        <?php echo csrf_field(); ?>
                        <input type="hidden" name="location" value="<?php echo e($location); ?>">
                        <input type="hidden" name="date" value="<?php echo e($date); ?>">
                        <input type="hidden" name="persons" value="<?php echo e($persons); ?>">
                        <div class="row">
                            <button type="submit" class="col-md-3 relative text-light border-0 no-bg p-0">
                                <img src="<?php echo e(asset('./uploads/restaurant_img/'.$restaurant->main_img)); ?>" width="130%" class="img-fluid rounded-1" alt="">
                            </button>
                            <div class="col-md-9 d-flex align-items-center justify-content-center no-bg">
                                <div class="col-6">
                                    <input type="submit" value="<?php echo e($restaurant->name); ?>" class="fs-3 py-3 border-0 no-bg">
                                    <p><?php echo e($restaurant->city); ?></p>
                                    <p><?php echo e($restaurant->b_address); ?></p>
                                </div>
                                <div class="col-6 d-flex align-items-start justify-content-end">
                                    <input type="submit" class="btn btn-outline-danger" value="<?php echo e(__('msg.explore_rest')); ?>">
                                </div>
                                <?php
                                $locatSearchBook = Booking::where('rest_id', $restaurant->id)->get();
                                $locatSearchTime = TimeSlot::where('rest_id', $restaurant->id)->get();
                                $tables = Table::where('rest_id', $restaurant->id)->get();
                                ?>
                            </div>
                        </div>
                    </form>
                    
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <?php endif; ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <?php if(!$regionAvailable): ?>
                <h3 class="text-center"><i class="fa-solid fa-magnifying-glass fs-3"></i> <?php echo e(__('msg.not_found')); ?></h3>
                <?php endif; ?>
                <?php else: ?>
                <?php $__currentLoopData = $locatSearchRest; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $restaurant): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="col-lg-11 border-1 rounded-1 p-4">
                    <form action="<?php echo e(route('dinesX.single.restaurant',$restaurant->id)); ?>" method="post">
                        <?php echo csrf_field(); ?>
                        <input type="hidden" name="location" value="<?php echo e($location); ?>">
                        <input type="hidden" name="date" value="<?php echo e($date); ?>">
                        <input type="hidden" name="persons" value="<?php echo e($persons); ?>">
                        <div class="row">
                            <button type="submit" class="col-md-3 relative text-light border-0 no-bg p-0">
                                <img src="<?php echo e(asset('./uploads/restaurant_img/'.$restaurant->main_img)); ?>" width="130%" class="img-fluid rounded-1" alt="">
                            </button>
                            <div class="col-md-9 d-flex align-items-center justify-content-center no-bg">
                                <div class="col-6">
                                    <input type="submit" value="<?php echo e($restaurant->name); ?>" class="fs-3 py-3 border-0 no-bg">
                                    <p><?php echo e($restaurant->city); ?></p>
                                    <p><?php echo e($restaurant->b_address); ?></p>
                                </div>
                                <div class="col-6 d-flex align-items-start justify-content-end">
                                    <input type="submit" class="btn btn-outline-danger" value="<?php echo e(__('msg.explore_rest')); ?>">
                                </div>
                            </div>
                        </div>
                    </form>
                    <div class="d-flex justify-content-between flex-wrap gap-4 mt-3 pt-3 border-top">
                        <?php
                        $locatSearchTime = TimeSlot::where('rest_id', $restaurant->id)->get();
                        $tables = Table::where('rest_id', $restaurant->id)->get();
                        $timezone = 'Asia/Karachi';

                        $selectedDate = Carbon::parse($date, $timezone);
                        $isToday = $selectedDate->toDateString() === Carbon::now($timezone)->toDateString();

                        $now = Carbon::now($timezone);
                        $now24 = $now->format('H:i');
                        ?>

                        <?php $__currentLoopData = $locatSearchTime; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $time): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php
                        // Convert DB time to full datetime on selected date
                        $slotTime = Carbon::createFromFormat('h:i A', $time->time_slot, $timezone)
                        ->setDate($selectedDate->year, $selectedDate->month, $selectedDate->day);

                        $slotTime24 = $slotTime->format('H:i');

                        // Skip past times if today
                        if ($isToday && $slotTime24 <= $now24) { continue; } $totalTables=$tables->count();
                            $bookedTablesCount = Booking::where('rest_id', $restaurant->id)
                            ->where('date', $date)
                            ->where('time', $time->time_slot)
                            ->where('paid', '1')
                            ->count();

                            $isAvailable = $bookedTablesCount < $totalTables; ?> <?php if($isAvailable): ?> <form action="<?php echo e(route('dinesX.table', $time->id)); ?>" method="post" class="col-md-2 col-3 d-flex justify-content-center">
                                <?php echo csrf_field(); ?>
                                <input type="hidden" name="location" value="<?php echo e($location); ?>">
                                <input type="hidden" name="date" value="<?php echo e($date); ?>">
                                <input type="hidden" name="persons" value="<?php echo e($persons); ?>">
                                <input type="submit" class="btn book-btn col-12 py-2 text-center btn-square border-1 btn-outline-secondary" value="<?php echo e($time->time_slot); ?>">
                                </form>
                                <?php else: ?>
                                <div class="col-md-2 col-3 d-flex justify-content-center">
                                    <input type="button" class="btn book-btn col-12 py-2 text-center btn-square btn-danger" disabled value="<?php echo e($time->time_slot); ?>">
                                </div>
                                <?php endif; ?>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>

                    
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

            <?php if($locatSearchRest == null || $locatSearchRest->isEmpty()): ?>
            <h3 class="text-center"><i class="fa-solid fa-magnifying-glass fs-3"></i> <?php echo e(__('msg.not_found')); ?></h3>
            <?php endif; ?>
            <?php endif; ?>
            
        </div>
</div>
</div>
</div>
<?php endif; ?>

</div>
</section>
<!-- <section class="relative lines-deco">
            </section> -->
</div>
<script>
    let expandDivs = document.querySelectorAll('#expandDiv');
    let seeMoreButtons = document.querySelectorAll('#seeMore');

    seeMoreButtons.forEach((s, index) => {
        s.addEventListener('click', (e) => {
            let expandDiv = expandDivs[index];

            if (expandDiv.classList.contains('expand')) {
                expandDiv.classList.remove('expand');
                e.target.textContent = '- Less';
            } else {
                expandDiv.classList.add('expand');
                e.target.textContent = '+ More';
            }
        });
    });

    document.addEventListener('DOMContentLoaded', () => {
        let options = document.querySelectorAll('input[name="seating[]"]');
        let regions = document.querySelectorAll('input[name="region[]"]');
        // console.log(regions);

        options.forEach(e => {
            e.addEventListener('change', () => {
                document.getElementById('searchForm').submit();
            })
        });
        regions.forEach(e => {
            e.addEventListener('change', () => {
                document.getElementById('searchForm').submit();

            })
        });
    });

    flatpickr("#searchDate", {
        dateFormat: "d M"
        , onChange: updateHiddenDate
        , onReady: updateHiddenDate
    });

    function updateHiddenDate(selectedDates) {
        if (selectedDates.length > 0) {
            const date = selectedDates[0];
            const yyyy = date.getFullYear();
            const mm = String(date.getMonth() + 1).padStart(2, '0');
            const dd = String(date.getDate()).padStart(2, '0');
            hiddenInput.value = `${yyyy}-${mm}-${dd}`;
        }
    }

</script>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('frontend.body.head', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\dinesxlng\resources\views/frontend/searchrestaurant.blade.php ENDPATH**/ ?>