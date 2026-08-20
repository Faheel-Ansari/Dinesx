
<?php $__env->startSection('title', 'DinesX | Table Selection'); ?>
<?php $__env->startSection('content'); ?>
<?php
use Carbon\Carbon;
?>
<a href="#" id="back-to-top"></a>

<!-- page preloader begin -->
<div id="de-loader"></div>
<div class="no-bottom no-top" id="content">
    
    <section id="" class="relative ">
        <div class="container-fluid forms-margin">
            <div class="row g-4 gx-5 d-flex justify-content-center">
                <div class="col-lg-10 ">
                    <h2 class="text-center"><?php echo e($restaurantData->name); ?></h2>
                    <div class="d-flex flex-wrap justify-content-center gap-4">
                        <div class="person d-flex"><i class="fa-solid fa-person fs-5 me-2 text-dark"></i>
                            <h6><?php echo e($persons. __('msg.person')); ?></h6>
                        </div>
                        <div class="date d-flex"><i class="fa-solid fa-calendar-days fs-5 me-2 text-dark"></i>
                            <h6><?php echo e(date('l, F j', strtotime($date))); ?></h6>
                        </div>
                        <div class="location d-flex "><i class="fa-solid fa-location-dot fs-5 me-2 text-dark"></i>
                            <h6><?php echo e($location); ?></h6>
                        </div>
                        <div class="time d-flex"><i class="fa-solid fa-clock fs-5 me-2 text-dark"></i>
                            <h6><?php echo e($time); ?></h6>
                        </div>
                    </div>
                    <div class="d-flex flex-column justify-content-center align-items-center">
                        <h3 class="text-danger  mt-5"><strong><?php echo e(__('msg.table_mapping')); ?></strong></h3>
                        <h5 class="mb-4 mt-3"><?php echo e(__('msg.select_table')); ?></h5>
                    </div>
                    <div class="d-flex align-items-center justify-content-center" style="position: relative">
                        <?php
                        $table_names = [];
                        $table_id = [];
                        $table_availability = [];
                        ?>
                        <?php $__currentLoopData = $tableData; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php
                        $table_names[] = $data->table_name;
                        $table_id[] = $data->id;

                        $isAvailable = true;
                        foreach ($bookingData as $booking) {
                        if (
                        $booking->date == $date &&
                        $booking->time == $time &&
                        $booking->rest_id == $data->rest_id &&
                        $booking->table_name == $data->table_name
                        ) {
                        $isAvailable = false;
                        break;
                        }
                        }

                        $table_availability[] = $isAvailable;
                        ?>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        

                        
                        <div class="row rounded-3 pt-4 px-0 border  border-dark">
                            <div class="row p-0 m-0">
                                <div class="col-lg-6 col-md-12 border-end border-dark">
                                    <div class="col-lg-12 col-md-8 col-12 d-flex rounded-top-3 border  border-bottom border-dark">
                                        <div class="col-3 py-2 text-center border-end border-dark"><?php echo e(__('msg.level1')); ?></div>
                                        <div class="col-3 py-2 text-center border-end border-dark">
                                            <form action="<?php echo e(route('dinesX.table.lowerfloor',$time_id)); ?>" method="POST">
                                                <?php echo csrf_field(); ?>
                                                <input type="hidden" name="time" value="<?php echo e($time); ?>">
                                                <input type="hidden" name="date" value="<?php echo e($date); ?>">
                                                <input type="hidden" name="persons" value="<?php echo e($persons); ?>">
                                                <input type="hidden" name="location" value="<?php echo e($location); ?>">
                                                <button type="submit" class="no-bg border-0"><?php echo e(__('msg.lower_floor')); ?></button>
                                            </form>
                                        </div>
                                        <div class="col-3 py-2 text-center border-end border-dark">
                                            <form action="<?php echo e(route('dinesX.table.rooftop',$time_id)); ?>" method="POST">
                                                <?php echo csrf_field(); ?>
                                                <input type="hidden" name="time" value="<?php echo e($time); ?>">
                                                <input type="hidden" name="date" value="<?php echo e($date); ?>">
                                                <input type="hidden" name="persons" value="<?php echo e($persons); ?>">
                                                <input type="hidden" name="location" value="<?php echo e($location); ?>">
                                                <button type="submit" class="no-bg border-0"><?php echo e(__('msg.roof_top')); ?></button>
                                            </form>
                                        </div>
                                        <div class="col-3 py-2 text-center ">
                                            <form action="<?php echo e(route('dinesX.table.outdoor',$time_id)); ?>" method="POST">
                                                <?php echo csrf_field(); ?>
                                                <input type="hidden" name="time" value="<?php echo e($time); ?>">
                                                <input type="hidden" name="date" value="<?php echo e($date); ?>">
                                                <input type="hidden" name="persons" value="<?php echo e($persons); ?>">
                                                <input type="hidden" name="location" value="<?php echo e($location); ?>">
                                                <button type="submit" class="no-bg border-0"><?php echo e(__('msg.out_door')); ?></button>
                                            </form>
                                        </div>
                                    </div>
                                    <div class="col-lg-11 col-md-11 col-11 border-bottom  border-dark p-4"></div>
                                    <div class="col-lg-11 d-flex justify-content-evenly align-items-center p-3">
                                        <?php if($table_availability[0]): ?>
                                        <span class="col-lg-3 col-md-4 col-5 text-center">
                                            <form action="<?php echo e(route('dinesX.booking', $table_id[0])); ?>" method="post" class="col-12 rounded-3 ">
                                                <?php echo csrf_field(); ?>
                                                <input type="hidden" name="location" value="<?php echo e($location); ?>">
                                                <input type="hidden" name="rest_name" value="<?php echo e($restaurantData->name); ?>">
                                                <input type="hidden" name="rest_id" value="<?php echo e($restaurantData->id); ?>">
                                                <input type="hidden" name="rest_contact" value="<?php echo e($restaurantData->contact); ?>">
                                                <input type="hidden" name="time" value="<?php echo e($time); ?>">
                                                <input type="hidden" name="date" value="<?php echo e($date); ?>">
                                                <input type="hidden" name="persons" value="<?php echo e($persons); ?>">
                                                <button type="submit" class="col-12 bg-transparent p-4"><?php echo e($table_names[0]); ?></button>
                                            </form>
                                            <p>4 Paks</p>
                                        </span>
                                        <?php else: ?>
                                        <span class="col-lg-3 col-md-4 col-5 text-center">
                                            <form class="col-12 rounded-3">
                                                <?php echo csrf_field(); ?>
                                                <input type="hidden" name="location" value="<?php echo e($location); ?>">
                                                <input type="hidden" name="rest_name" value="<?php echo e($restaurantData->name); ?>">
                                                <input type="hidden" name="rest_id" value="<?php echo e($restaurantData->id); ?>">
                                                <input type="hidden" name="rest_contact" value="<?php echo e($restaurantData->contact); ?>">
                                                <input type="hidden" name="time" value="<?php echo e($time); ?>">
                                                <input type="hidden" name="date" value="<?php echo e($date); ?>">
                                                <input type="hidden" name="persons" value="<?php echo e($persons); ?>">
                                                <button class="col-12 btn-danger p-4" disabled><?php echo e($table_names[0]); ?></button>
                                            </form>
                                            <p class="text-danger">4 Paks</p>
                                        </span>
                                        <?php endif; ?>
                                        <?php if($table_availability[1]): ?>
                                        <span class="col-lg-3 col-md-4 col-5 text-center">
                                            <form action="<?php echo e(route('dinesX.booking', $table_id[1])); ?>" method="post" class="col-12 rounded-3 ">
                                                <?php echo csrf_field(); ?>
                                                <input type="hidden" name="location" value="<?php echo e($location); ?>">
                                                <input type="hidden" name="rest_name" value="<?php echo e($restaurantData->name); ?>">
                                                <input type="hidden" name="rest_id" value="<?php echo e($restaurantData->id); ?>">
                                                <input type="hidden" name="rest_contact" value="<?php echo e($restaurantData->contact); ?>">
                                                <input type="hidden" name="time" value="<?php echo e($time); ?>">
                                                <input type="hidden" name="date" value="<?php echo e($date); ?>">
                                                <input type="hidden" name="persons" value="<?php echo e($persons); ?>">
                                                <button type="submit" class="col-12 bg-transparent p-4"><?php echo e($table_names[1]); ?></button>
                                            </form>
                                            <p>6 Paks</p>
                                        </span>
                                        <?php else: ?>
                                        <span class="col-lg-3 col-md-4 col-5 text-center">
                                            <form class="col-12 rounded-3 ">
                                                <?php echo csrf_field(); ?>
                                                <input type="hidden" name="location" value="<?php echo e($location); ?>">
                                                <input type="hidden" name="rest_name" value="<?php echo e($restaurantData->name); ?>">
                                                <input type="hidden" name="rest_id" value="<?php echo e($restaurantData->id); ?>">
                                                <input type="hidden" name="rest_contact" value="<?php echo e($restaurantData->contact); ?>">
                                                <input type="hidden" name="time" value="<?php echo e($time); ?>">
                                                <input type="hidden" name="date" value="<?php echo e($date); ?>">
                                                <input type="hidden" name="persons" value="<?php echo e($persons); ?>">
                                                <button class="col-12 btn-danger p-4" disabled><?php echo e($table_names[1]); ?></button>
                                            </form>
                                            <p class="text-danger">6 Paks</p>
                                        </span>
                                        <?php endif; ?>
                                    </div>
                                    <div class="col-lg-11 d-flex justify-content-evenly align-items-center p-3">
                                        <?php if($table_availability[2]): ?>
                                        <span class="col-lg-3 col-md-4 col-5 text-center">
                                            <form action="<?php echo e(route('dinesX.booking', $table_id[2])); ?>" method="post" class="col-12 rounded-3 ">
                                                <?php echo csrf_field(); ?>
                                                <input type="hidden" name="location" value="<?php echo e($location); ?>">
                                                <input type="hidden" name="rest_name" value="<?php echo e($restaurantData->name); ?>">
                                                <input type="hidden" name="rest_id" value="<?php echo e($restaurantData->id); ?>">
                                                <input type="hidden" name="rest_contact" value="<?php echo e($restaurantData->contact); ?>">
                                                <input type="hidden" name="time" value="<?php echo e($time); ?>">
                                                <input type="hidden" name="date" value="<?php echo e($date); ?>">
                                                <input type="hidden" name="persons" value="<?php echo e($persons); ?>">
                                                <button type="submit" class="col-12 bg-transparent p-4"><?php echo e($table_names[2]); ?></button>
                                            </form>
                                            <p>4 Paks</p>
                                        </span>
                                        <?php else: ?>
                                        <span class="col-lg-3 col-md-4 col-5 text-center">
                                            <form class="col-12 rounded-3 ">
                                                <?php echo csrf_field(); ?>
                                                <input type="hidden" name="location" value="<?php echo e($location); ?>">
                                                <input type="hidden" name="rest_name" value="<?php echo e($restaurantData->name); ?>">
                                                <input type="hidden" name="rest_id" value="<?php echo e($restaurantData->id); ?>">
                                                <input type="hidden" name="rest_contact" value="<?php echo e($restaurantData->contact); ?>">
                                                <input type="hidden" name="time" value="<?php echo e($time); ?>">
                                                <input type="hidden" name="date" value="<?php echo e($date); ?>">
                                                <input type="hidden" name="persons" value="<?php echo e($persons); ?>">
                                                <button class="col-12 btn-danger p-4" disabled><?php echo e($table_names[2]); ?></button>
                                            </form>
                                            <p class="text-danger">6 Paks</p>
                                        </span>
                                        <?php endif; ?>
                                        <?php if($table_availability[3]): ?>
                                        <span class="col-lg-3 col-md-4 col-5 text-center">
                                            <form action="<?php echo e(route('dinesX.booking', $table_id[3])); ?>" method="post" class="col-12 rounded-3 ">
                                                <?php echo csrf_field(); ?>
                                                <input type="hidden" name="location" value="<?php echo e($location); ?>">
                                                <input type="hidden" name="rest_name" value="<?php echo e($restaurantData->name); ?>">
                                                <input type="hidden" name="rest_id" value="<?php echo e($restaurantData->id); ?>">
                                                <input type="hidden" name="rest_contact" value="<?php echo e($restaurantData->contact); ?>">
                                                <input type="hidden" name="time" value="<?php echo e($time); ?>">
                                                <input type="hidden" name="date" value="<?php echo e($date); ?>">
                                                <input type="hidden" name="persons" value="<?php echo e($persons); ?>">
                                                <button type="submit" class="col-12 bg-transparent p-4"><?php echo e($table_names[3]); ?></button>
                                            </form>
                                            <p>8 Paks</p>
                                        </span>
                                        <?php else: ?>
                                        <span class="col-lg-3 col-md-4 col-5 text-center">
                                            <form class="col-12 rounded-3 ">
                                                <?php echo csrf_field(); ?>
                                                <input type="hidden" name="location" value="<?php echo e($location); ?>">
                                                <input type="hidden" name="rest_name" value="<?php echo e($restaurantData->name); ?>">
                                                <input type="hidden" name="rest_id" value="<?php echo e($restaurantData->id); ?>">
                                                <input type="hidden" name="rest_contact" value="<?php echo e($restaurantData->contact); ?>">
                                                <input type="hidden" name="time" value="<?php echo e($time); ?>">
                                                <input type="hidden" name="date" value="<?php echo e($date); ?>">
                                                <input type="hidden" name="persons" value="<?php echo e($persons); ?>">
                                                <button class="col-12 btn-danger p-4" disabled><?php echo e($table_names[3]); ?></button>
                                            </form>
                                            <p class="text-danger">8 Paks</p>
                                        </span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <div class="col-lg-6 col-md-12">
                                    <div class="col-lg-11 d-flex justify-content-evenly align-items-center p-3">
                                        <?php if($table_availability[4]): ?>
                                        <span class="col-lg-3 col-md-4 col-5 text-center">
                                            <form action="<?php echo e(route('dinesX.booking', $table_id[4])); ?>" method="post" class="col-12 rounded-3 ">
                                                <?php echo csrf_field(); ?>
                                                <input type="hidden" name="location" value="<?php echo e($location); ?>">
                                                <input type="hidden" name="rest_name" value="<?php echo e($restaurantData->name); ?>">
                                                <input type="hidden" name="rest_id" value="<?php echo e($restaurantData->id); ?>">
                                                <input type="hidden" name="rest_contact" value="<?php echo e($restaurantData->contact); ?>">
                                                <input type="hidden" name="time" value="<?php echo e($time); ?>">
                                                <input type="hidden" name="date" value="<?php echo e($date); ?>">
                                                <input type="hidden" name="persons" value="<?php echo e($persons); ?>">
                                                <button type="submit" class="col-12 bg-transparent p-4"><?php echo e($table_names[4]); ?></button>
                                            </form>
                                            <p>10 Paks</p>
                                        </span>
                                        <?php else: ?>
                                        <span class="col-lg-3 col-md-4 col-5 text-center">
                                            <form class="col-12 rounded-3 ">
                                                <?php echo csrf_field(); ?>
                                                <input type="hidden" name="location" value="<?php echo e($location); ?>">
                                                <input type="hidden" name="rest_name" value="<?php echo e($restaurantData->name); ?>">
                                                <input type="hidden" name="rest_id" value="<?php echo e($restaurantData->id); ?>">
                                                <input type="hidden" name="rest_contact" value="<?php echo e($restaurantData->contact); ?>">
                                                <input type="hidden" name="time" value="<?php echo e($time); ?>">
                                                <input type="hidden" name="date" value="<?php echo e($date); ?>">
                                                <input type="hidden" name="persons" value="<?php echo e($persons); ?>">
                                                <button class="col-12 btn-danger p-4" disabled><?php echo e($table_names[4]); ?></button>
                                            </form>
                                            <p class="text-danger">10 Paks</p>
                                        </span>
                                        <?php endif; ?>
                                        <?php if($table_availability[5]): ?>
                                        <form action="<?php echo e(route('dinesX.booking', $table_id[5])); ?>" method="post" class="col-lg-3 col-md-4 col-5 rounded-3 ">
                                            <?php echo csrf_field(); ?>
                                            <input type="hidden" name="location" value="<?php echo e($location); ?>">
                                            <input type="hidden" name="rest_name" value="<?php echo e($restaurantData->name); ?>">
                                            <input type="hidden" name="rest_id" value="<?php echo e($restaurantData->id); ?>">
                                            <input type="hidden" name="rest_contact" value="<?php echo e($restaurantData->contact); ?>">
                                            <input type="hidden" name="time" value="<?php echo e($time); ?>">
                                            <input type="hidden" name="date" value="<?php echo e($date); ?>">
                                            <input type="hidden" name="persons" value="<?php echo e($persons); ?>">
                                            <button type="submit" class="col-12 bg-transparent p-4"><?php echo e($table_names[5]); ?></button>
                                        </form>
                                        <?php else: ?>
                                        <form class="col-lg-3 col-md-4 col-5 rounded-3 ">
                                            <input type="hidden" name="location" value="<?php echo e($location); ?>">
                                            <input type="hidden" name="rest_name" value="<?php echo e($restaurantData->name); ?>">
                                            <input type="hidden" name="rest_id" value="<?php echo e($restaurantData->id); ?>">
                                            <input type="hidden" name="rest_contact" value="<?php echo e($restaurantData->contact); ?>">
                                            <input type="hidden" name="time" value="<?php echo e($time); ?>">
                                            <input type="hidden" name="date" value="<?php echo e($date); ?>">
                                            <input type="hidden" name="persons" value="<?php echo e($persons); ?>">
                                            <button class="col-12 btn-danger p-4" disabled><?php echo e($table_names[5]); ?></button>
                                        </form>
                                        <?php endif; ?>
                                    </div>
                                    <div class="col-lg-11 d-flex justify-content-evenly align-items-center p-3">
                                        <?php if($table_availability[6]): ?>
                                        <form action="<?php echo e(route('dinesX.booking', $table_id[6])); ?>" method="post" class="col-lg-3 col-md-4 col-5 rounded-3 ">
                                            <?php echo csrf_field(); ?>
                                            <input type="hidden" name="location" value="<?php echo e($location); ?>">
                                            <input type="hidden" name="rest_name" value="<?php echo e($restaurantData->name); ?>">
                                            <input type="hidden" name="rest_id" value="<?php echo e($restaurantData->id); ?>">
                                            <input type="hidden" name="rest_contact" value="<?php echo e($restaurantData->contact); ?>">
                                            <input type="hidden" name="time" value="<?php echo e($time); ?>">
                                            <input type="hidden" name="date" value="<?php echo e($date); ?>">
                                            <input type="hidden" name="persons" value="<?php echo e($persons); ?>">
                                            <button type="submit" class="col-12 bg-transparent p-4"><?php echo e($table_names[6]); ?></button>
                                        </form>
                                        <?php else: ?>
                                        <form class="col-lg-3 col-md-4 col-5 rounded-3 ">
                                            <input type="hidden" name="location" value="<?php echo e($location); ?>">
                                            <input type="hidden" name="rest_name" value="<?php echo e($restaurantData->name); ?>">
                                            <input type="hidden" name="rest_id" value="<?php echo e($restaurantData->id); ?>">
                                            <input type="hidden" name="rest_contact" value="<?php echo e($restaurantData->contact); ?>">
                                            <input type="hidden" name="time" value="<?php echo e($time); ?>">
                                            <input type="hidden" name="date" value="<?php echo e($date); ?>">
                                            <input type="hidden" name="persons" value="<?php echo e($persons); ?>">
                                            <button class="col-12 btn-danger p-4" disabled><?php echo e($table_names[6]); ?></button>
                                        </form>
                                        <?php endif; ?>
                                        <?php if($table_availability[7]): ?>
                                        <form action="<?php echo e(route('dinesX.booking', $table_id[7])); ?>" method="post" class="col-lg-3 col-md-4 col-5 rounded-3 ">
                                            <?php echo csrf_field(); ?>
                                            <input type="hidden" name="location" value="<?php echo e($location); ?>">
                                            <input type="hidden" name="rest_name" value="<?php echo e($restaurantData->name); ?>">
                                            <input type="hidden" name="rest_id" value="<?php echo e($restaurantData->id); ?>">
                                            <input type="hidden" name="rest_contact" value="<?php echo e($restaurantData->contact); ?>">
                                            <input type="hidden" name="time" value="<?php echo e($time); ?>">
                                            <input type="hidden" name="date" value="<?php echo e($date); ?>">
                                            <input type="hidden" name="persons" value="<?php echo e($persons); ?>">
                                            <button type="submit" class="col-12 bg-transparent p-4"><?php echo e($table_names[7]); ?></button>
                                        </form>
                                        <?php else: ?>
                                        <form class="col-lg-3 col-md-4 col-5 rounded-3 ">
                                            <input type="hidden" name="location" value="<?php echo e($location); ?>">
                                            <input type="hidden" name="rest_name" value="<?php echo e($restaurantData->name); ?>">
                                            <input type="hidden" name="rest_id" value="<?php echo e($restaurantData->id); ?>">
                                            <input type="hidden" name="rest_contact" value="<?php echo e($restaurantData->contact); ?>">
                                            <input type="hidden" name="time" value="<?php echo e($time); ?>">
                                            <input type="hidden" name="date" value="<?php echo e($date); ?>">
                                            <input type="hidden" name="persons" value="<?php echo e($persons); ?>">
                                            <button class="col-12 btn-danger p-4" disabled><?php echo e($table_names[7]); ?></button>
                                        </form>
                                        <?php endif; ?>
                                    </div>
                                    <div class="col-lg-11 d-flex justify-content-evenly align-items-center p-3">
                                        <?php if($table_availability[8]): ?>
                                        <form action="<?php echo e(route('dinesX.booking', $table_id[8])); ?>" method="post" class="col-lg-3 col-md-4 col-5 rounded-3 ">
                                            <?php echo csrf_field(); ?>
                                            <input type="hidden" name="location" value="<?php echo e($location); ?>">
                                            <input type="hidden" name="rest_name" value="<?php echo e($restaurantData->name); ?>">
                                            <input type="hidden" name="rest_id" value="<?php echo e($restaurantData->id); ?>">
                                            <input type="hidden" name="rest_contact" value="<?php echo e($restaurantData->contact); ?>">
                                            <input type="hidden" name="time" value="<?php echo e($time); ?>">
                                            <input type="hidden" name="date" value="<?php echo e($date); ?>">
                                            <input type="hidden" name="persons" value="<?php echo e($persons); ?>">
                                            <button type="submit" class="col-12 bg-transparent p-4"><?php echo e($table_names[8]); ?></button>
                                        </form>
                                        <?php else: ?>
                                        <form class="col-lg-3 col-md-4 col-5 rounded-3 ">
                                            <input type="hidden" name="location" value="<?php echo e($location); ?>">
                                            <input type="hidden" name="rest_name" value="<?php echo e($restaurantData->name); ?>">
                                            <input type="hidden" name="rest_id" value="<?php echo e($restaurantData->id); ?>">
                                            <input type="hidden" name="rest_contact" value="<?php echo e($restaurantData->contact); ?>">
                                            <input type="hidden" name="time" value="<?php echo e($time); ?>">
                                            <input type="hidden" name="date" value="<?php echo e($date); ?>">
                                            <input type="hidden" name="persons" value="<?php echo e($persons); ?>">
                                            <button class="col-12 btn-danger p-4" disabled><?php echo e($table_names[8]); ?></button>
                                        </form>
                                        <?php endif; ?>
                                        <?php if($table_availability[9]): ?>
                                        <form action="<?php echo e(route('dinesX.booking', $table_id[9])); ?> " method="post" class="col-lg-3 col-md-4 col-5 rounded-3 ">
                                            <?php echo csrf_field(); ?>
                                            <input type="hidden" name="location" value="<?php echo e($location); ?>">
                                            <input type="hidden" name="rest_name" value="<?php echo e($restaurantData->name); ?>">
                                            <input type="hidden" name="rest_id" value="<?php echo e($restaurantData->id); ?>">
                                            <input type="hidden" name="rest_contact" value="<?php echo e($restaurantData->contact); ?>">
                                            <input type="hidden" name="time" value="<?php echo e($time); ?>">
                                            <input type="hidden" name="date" value="<?php echo e($date); ?>">
                                            <input type="hidden" name="persons" value="<?php echo e($persons); ?>">
                                            <button type="submit" class="col-12 bg-transparent p-4"><?php echo e($table_names[9]); ?></button>
                                        </form>
                                        <?php else: ?>
                                        <form class="col-lg-3 col-md-4 col-5 rounded-3 ">
                                            <input type="hidden" name="location" value="<?php echo e($location); ?>">
                                            <input type="hidden" name="rest_name" value="<?php echo e($restaurantData->name); ?>">
                                            <input type="hidden" name="rest_id" value="<?php echo e($restaurantData->id); ?>">
                                            <input type="hidden" name="rest_contact" value="<?php echo e($restaurantData->contact); ?>">
                                            <input type="hidden" name="time" value="<?php echo e($time); ?>">
                                            <input type="hidden" name="date" value="<?php echo e($date); ?>">
                                            <input type="hidden" name="persons" value="<?php echo e($persons); ?>">
                                            <button class="col-12 btn-danger p-4" disabled><?php echo e($table_names[9]); ?></button>
                                        </form>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                            <div class="row m-0 p-0">
                                <div class="col-lg-4 col-md-4 col-6 d-flex align-items-center justify-content-center pe-5">
                                    <?php if($table_availability[10]): ?>
                                    <span class="col-lg-4 col-md-10 col-12 text-center">
                                        <form action="<?php echo e(route('dinesX.booking', $table_id[10])); ?> " method="post" class="col-12 rounded-3 ">
                                            <?php echo csrf_field(); ?>
                                            <input type="hidden" name="location" value="<?php echo e($location); ?>">
                                            <input type="hidden" name="rest_name" value="<?php echo e($restaurantData->name); ?>">
                                            <input type="hidden" name="rest_id" value="<?php echo e($restaurantData->id); ?>">
                                            <input type="hidden" name="rest_contact" value="<?php echo e($restaurantData->contact); ?>">
                                            <input type="hidden" name="time" value="<?php echo e($time); ?>">
                                            <input type="hidden" name="date" value="<?php echo e($date); ?>">
                                            <input type="hidden" name="persons" value="<?php echo e($persons); ?>">
                                            <button type="submit" class="col-12 bg-transparent p-4"><?php echo e($table_names[10]); ?></button>
                                        </form>
                                        <p>2 Paks</p>
                                    </span>
                                    <?php else: ?>
                                    <span class="col-lg-4 col-md-10 col-12 text-center">
                                        <form class="col-12 rounded-3 ">
                                            <input type="hidden" name="location" value="<?php echo e($location); ?>">
                                            <input type="hidden" name="rest_name" value="<?php echo e($restaurantData->name); ?>">
                                            <input type="hidden" name="rest_id" value="<?php echo e($restaurantData->id); ?>">
                                            <input type="hidden" name="rest_contact" value="<?php echo e($restaurantData->contact); ?>">
                                            <input type="hidden" name="time" value="<?php echo e($time); ?>">
                                            <input type="hidden" name="date" value="<?php echo e($date); ?>">
                                            <input type="hidden" name="persons" value="<?php echo e($persons); ?>">
                                            <button class="col-12 btn-danger p-4" disabled><?php echo e($table_names[10]); ?></button>
                                        </form>
                                        <p class="text-danger">2 Paks</p>
                                    </span>
                                    <?php endif; ?>
                                </div>
                                <div class="col-lg-8 col-md-7 col-6 p-0">
                                    <div class="col-lg-8 rounded-3 border border-dark m-0 p-4"><?php echo e(__('msg.bar')); ?></div>
                                </div>
                            </div>
                            <div class="row m-0 mt-3 p-0">
                                <div class="col-lg-4 col-md-4 col-6 d-flex align-items-center justify-content-center pe-5">
                                    <?php if($table_availability[11]): ?>
                                    <span class="col-lg-4 col-md-10 col-12 text-center">
                                        <form action="<?php echo e(route('dinesX.booking', $table_id[11])); ?>" method="post" class="col-12 rounded-3 ">
                                            <?php echo csrf_field(); ?>
                                            <input type="hidden" name="location" value="<?php echo e($location); ?>">
                                            <input type="hidden" name="rest_name" value="<?php echo e($restaurantData->name); ?>">
                                            <input type="hidden" name="rest_id" value="<?php echo e($restaurantData->id); ?>">
                                            <input type="hidden" name="rest_contact" value="<?php echo e($restaurantData->contact); ?>">
                                            <input type="hidden" name="time" value="<?php echo e($time); ?>">
                                            <input type="hidden" name="date" value="<?php echo e($date); ?>">
                                            <input type="hidden" name="persons" value="<?php echo e($persons); ?>">
                                            <button type="submit" class="col-12 bg-transparent p-4"><?php echo e($table_names[11]); ?></button>
                                        </form>
                                        <p>2 Paks</p>
                                    </span>
                                    <?php else: ?>
                                    <span class="col-lg-4 col-md-10 col-12 text-center">
                                        <form class="col-12 rounded-3 ">
                                            <input type="hidden" name="location" value="<?php echo e($location); ?>">
                                            <input type="hidden" name="rest_name" value="<?php echo e($restaurantData->name); ?>">
                                            <input type="hidden" name="rest_id" value="<?php echo e($restaurantData->id); ?>">
                                            <input type="hidden" name="rest_contact" value="<?php echo e($restaurantData->contact); ?>">
                                            <input type="hidden" name="time" value="<?php echo e($time); ?>">
                                            <input type="hidden" name="date" value="<?php echo e($date); ?>">
                                            <input type="hidden" name="persons" value="<?php echo e($persons); ?>">
                                            <button class="col-12 btn-danger p-4" disabled><?php echo e($table_names[11]); ?></button>
                                        </form>
                                        <p class="text-danger">2 Paks</p>
                                    </span>
                                    <?php endif; ?>
                                </div>
                                <div class="col-lg-8 col-md-7 col-6 p-0">
                                    <div class="col-lg-8 rounded-3 border border-dark m-0 p-4"><?php echo e(__('msg.down_stairs')); ?></div>
                                </div>
                            </div>
                            <div class="row d-flex align-items-center justify-content-center mt-5 pt-5">
                                <div class="col-lg-2 col-md-3 col-5 rounded-top-3 border  border-bottom-0 border-dark p-3"><?php echo e(__('msg.enterance')); ?></div>
                                <div class="col-lg-2 col-md-3 col-5 rounded-top-3 border  border-bottom-0 border-dark p-3"><?php echo e(__('msg.enterance')); ?></div>
                            </div>
                        </div>
                        

                </div>
            </div>
        </div>
</div>
</section>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('frontend.body.head', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\dinesxlng\resources\views/frontend/table_1.blade.php ENDPATH**/ ?>