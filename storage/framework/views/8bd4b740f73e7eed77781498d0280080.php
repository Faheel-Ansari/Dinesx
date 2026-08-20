<?php $__env->startSection('restaurant'); ?>
<!--start page wrapper -->
<div class="page-wrapper">
    <div class="page-content">
        <!--breadcrumb-->
        <div class="card-body">
            <?php if(session('success')): ?>
            <div id="success-message" class="alert alert-success">
                <?php echo e(session('success')); ?>

            </div>

            <script>
                setTimeout(function() {
                    document.getElementById('success-message').style.display = 'none';
                }, 5000); // Hide after 5 seconds

            </script>
            <?php endif; ?>
            <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
                <div class="breadcrumb-title pe-3">Admin</div>
                <div class="ps-3">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0 p-0">
                            <li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-home-alt"></i></a>
                            </li>
                            <li class="breadcrumb-item active" aria-current="page">Resturent</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <!--end breadcrumb-->
            <div class="card">
                <div class="card-body">
                    <div class="d-lg-flex align-items-center mb-4 gap-3">
                        


                        <?php if($Restaurants->approval == '1'): ?>
                        <?php if(!$Restaurants == $id): ?>
                        <div class="ms-auto"><a href="<?php echo e(route('restaurants.create')); ?>" class="btn btn-primary radius-30 mt-2 mt-lg-0"><i class="bx bxs-plus-square"></i>Add Details</a></div>
                        <?php else: ?>
                        <div class="ms-auto"><a href="<?php echo e(route('restaurants.edit',$Restaurants->id)); ?>" class="btn btn-primary radius-30 mt-2 mt-lg-0"><i class="bx bxs-plus-square"></i>Edit Details</a></div>
                        <?php endif; ?>
                        <?php endif; ?>
                    </div>
                    <?php if(!$Restaurants == null): ?>
                    <div class="table-responsive">
                        <table class="table mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Name</th>
                                    
                                    <th>City</th>
                                    <th>Main Image</th>
                                    <th>Address</th>
                                    <th>Region</th>
                                    <th>Contact</th>
                                    <th>Max Seating</th>
                                    <th>Url</th>
                                    <th>Licence</th>
                                    <th>Other Details</th>
                                    <th>Approval</th>
                                    
                                </tr>

                            </thead>
                            <tbody>

                                <tr>
                                    <td style="vertical-align: middle"><?php echo e($Restaurants->name); ?></td>
                                    
                                    <td style="vertical-align: middle"><?php echo e($Restaurants->city); ?></td>
                                    <td style="vertical-align: middle; width: 8%;" class=" p-0"><img src="<?php echo e(asset('./uploads/restaurant_img/'.$Restaurants->main_img)); ?>" width="100%" alt=""></td>
                                    <td style="vertical-align: middle"><?php echo e($Restaurants->b_address); ?></td>
                                    <td style="vertical-align: middle">
                                        <?php echo e(($Restaurants->region == 'northlondon')? 'North London' : ''); ?>

                                        <?php echo e(($Restaurants->region == 'cityoflondon')? 'City of London' : ''); ?>

                                        <?php echo e(($Restaurants->region == 'northwestlondon')? 'North West London' : ''); ?>

                                        <?php echo e(($Restaurants->region == 'southeastlondon')? 'South East London' : ''); ?>

                                        <?php echo e(($Restaurants->region == 'southwestlondon')? 'South West London' : ''); ?>

                                        <?php echo e(($Restaurants->region == 'westendlondon')? 'West End London' : ''); ?>

                                    </td>
                                    <td style="vertical-align: middle"><?php echo e($Restaurants->contact); ?></td>
                                    <td style="vertical-align: middle"><?php echo e($Restaurants->max_seating); ?></td>
                                    
                                    <td style="vertical-align: middle"><?php echo e($Restaurants->url); ?></td>
                                    
                                    
                                    <td style="vertical-align: middle"><?php echo e($Restaurants->license_no); ?></td>
                                    <td style="vertical-align: middle"><button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="<?php echo e('#modal'.$Restaurants->id); ?>">Other Details</button></td>
                                    <?php if($Restaurants->approval == 1): ?>
                                    <td style="vertical-align: middle"><button disabled="disabled" class="btn btn-square btn-success">Approved</button></td>
                                    <?php elseif($Restaurants->approval == 2): ?>
                                    <td style="vertical-align: middle"><button disabled="disabled" class="btn btn-square btn-danger">Rejected</button></td>
                                    <?php else: ?>
                                    <td style="vertical-align: middle"><button disabled="disabled" class="btn btn-square btn-warning">Pending</button></td>
                                    <?php endif; ?>
                                    
                                    
                                    
                                    
                    </tr>

                    </tbody>
                    </table>
                </div>

                <?php else: ?>
                <div class="alert alert-warning">Please add your Restaurant details</div>
                <?php endif; ?>

            </div>


        </div>
    </div>
</div>
</div>
<div class="modal fade" id="<?php echo e('modal' . $Restaurants->id); ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <table class="table">
                    <tbody>
                        <tr>
                            <td class="text-dark">More Option :</td>
                            <?php if(isset($Restaurants->more_option_1)): ?>
                            <td><?php echo e(isset($Restaurants->more_option_1) ? $Restaurants->more_option_1 : '--'); ?></td>
                            <?php endif; ?>
                        </tr>
                        <?php if(isset($Restaurants->more_option_2)): ?>
                        <tr>
                            <td class="text-dark"></td>
                            <td><?php echo e(isset($Restaurants->more_option_2) ? $Restaurants->more_option_2 : '--'); ?></td>
                        </tr>
                        <?php endif; ?>
                        <?php if(isset($Restaurants->more_option_3)): ?>
                        <tr>
                            <td class="text-dark"></td>
                            <td><?php echo e(isset($Restaurants->more_option_3) ? $Restaurants->more_option_3 : '--'); ?></td>
                        </tr>
                        <?php endif; ?>
                        <?php if(isset($Restaurants->more_option_4)): ?>
                        <tr>
                            <td class="text-dark"></td>
                            <td><?php echo e(isset($Restaurants->more_option_4) ? $Restaurants->more_option_4 : '--'); ?></td>
                        </tr>
                        <?php endif; ?>
                        <?php if(isset($Restaurants->more_option_5)): ?>
                        <tr>
                            <td class="text-dark"></td>
                            <td><?php echo e(isset($Restaurants->more_option_5) ? $Restaurants->more_option_5 : '--'); ?></td>
                        </tr>
                        <?php endif; ?>
                        <tr>
                            <td class="text-dark">Cuisine Option :</td>
                            <?php if(isset($Restaurants->cuisine_option_1)): ?>
                            <td><?php echo e(isset($Restaurants->cuisine_option_1) ? $Restaurants->cuisine_option_1 : '--'); ?></td>
                            <?php endif; ?>
                        </tr>
                        <?php if(isset($Restaurants->cuisine_option_2)): ?>
                        <tr>
                            <td class="text-dark"></td>
                            <td><?php echo e(isset($Restaurants->cuisine_option_2) ? $Restaurants->cuisine_option_2 : '--'); ?></td>
                        </tr>
                        <?php endif; ?>
                        <?php if(isset($Restaurants->cuisine_option_3)): ?>
                        <tr>
                            <td class="text-dark"></td>
                            <td><?php echo e(isset($Restaurants->cuisine_option_3) ? $Restaurants->cuisine_option_3 : '--'); ?></td>
                        </tr>
                        <?php endif; ?>
                        <?php if(isset($Restaurants->cuisine_option_4)): ?>
                        <tr>
                            <td class="text-dark"></td>
                            <td><?php echo e(isset($Restaurants->cuisine_option_4) ? $Restaurants->cuisine_option_4 : '--'); ?></td>
                        </tr>
                        <?php endif; ?>
                        <?php if(isset($Restaurants->cuisine_option_5)): ?>
                        <tr>
                            <td class="text-dark"></td>
                            <td><?php echo e(isset($Restaurants->cuisine_option_5) ? $Restaurants->cuisine_option_5 : '--'); ?></td>
                        </tr>
                        <?php endif; ?>
                        <?php if(isset($Restaurants->cuisine_option_6)): ?>
                        <tr>
                            <td class="text-dark"></td>
                            <td><?php echo e(isset($Restaurants->cuisine_option_6) ? $Restaurants->cuisine_option_6 : '--'); ?></td>
                        </tr>
                        <?php endif; ?>
                        <?php if(isset($Restaurants->cuisine_option_7)): ?>
                        <tr>
                            <td class="text-dark"></td>
                            <td><?php echo e(isset($Restaurants->cuisine_option_7) ? $Restaurants->cuisine_option_7 : '--'); ?></td>
                        </tr>
                        <?php endif; ?>
                        <?php if(isset($Restaurants->cuisine_option_8)): ?>
                        <tr>
                            <td class="text-dark"></td>
                            <td><?php echo e(isset($Restaurants->cuisine_option_8) ? $Restaurants->cuisine_option_8 : '--'); ?></td>
                        </tr>
                        <?php endif; ?>
                        <?php if(isset($Restaurants->cuisine_option_9)): ?>
                        <tr>
                            <td class="text-dark"></td>
                            <td><?php echo e(isset($Restaurants->cuisine_option_9) ? $Restaurants->cuisine_option_9 : '--'); ?></td>
                        </tr>
                        <?php endif; ?>
                        <?php if(isset($Restaurants->cuisine_option_10)): ?>
                        <tr>
                            <td class="text-dark"></td>
                            <td><?php echo e(isset($Restaurants->cuisine_option_10) ? $Restaurants->cuisine_option_10 : '--'); ?></td>
                        </tr>
                        <?php endif; ?>
                        <?php if(isset($Restaurants->cuisine_option_11)): ?>
                        <tr>
                            <td class="text-dark"></td>
                            <td><?php echo e(isset($Restaurants->cuisine_option_11) ? $Restaurants->cuisine_option_11 : '--'); ?></td>
                        </tr>
                        <?php endif; ?>
                        <?php if(isset($Restaurants->cuisine_option_12)): ?>
                        <tr>
                            <td class="text-dark"></td>
                            <td><?php echo e(isset($Restaurants->cuisine_option_12) ? $Restaurants->cuisine_option_12 : '--'); ?></td>
                        </tr>
                        <?php endif; ?>
                        <?php if(isset($Restaurants->cuisine_option_13)): ?>
                        <tr>
                            <td class="text-dark"></td>
                            <td><?php echo e(isset($Restaurants->cuisine_option_13) ? $Restaurants->cuisine_option_13 : '--'); ?></td>
                        </tr>
                        <?php endif; ?>
                        <?php if(isset($Restaurants->cuisine_option_14)): ?>
                        <tr>
                            <td class="text-dark"></td>
                            <td><?php echo e(isset($Restaurants->cuisine_option_14) ? $Restaurants->cuisine_option_14 : '--'); ?></td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
<!--end page wrapper -->
<?php $__env->stopSection(); ?>

<?php echo $__env->make('restaurant.restaurant_dashboard', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\dinesxlng\resources\views/restaurant/details/index.blade.php ENDPATH**/ ?>