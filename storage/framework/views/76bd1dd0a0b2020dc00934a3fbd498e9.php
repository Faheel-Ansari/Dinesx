<?php
use App\Models\Restaurant;
$rest_id = Restaurant::where('rest_role_id',$rest_role_id)->first();
use App\Models\RestaurantDesc;
$desc_count = RestaurantDesc::where('role_id', $rest_role_id)->get();
use App\Models\Catalog_image;
$cat_count = Catalog_image::where('role_id', $rest_role_id)->get();
?>
<div class="sidebar-wrapper" data-simplebar="true">
    <div class="sidebar-header">
        <div>
            <img src="<?php echo e(!empty($profile->photo) ? url('/uploads/restaurant_img/' . $profile->photo) : url('/uploads/no_profile.jpg')); ?>" class="logo-icon" alt="logo icon">
        </div>
        <div>
            <h4 class="logo-text"><?php echo e($rest_id != null ? $rest_id->name : ''); ?></h4>
        </div>
        <div class="toggle-icon ms-auto"><i class='bx bx-arrow-back'></i>
        </div>
    </div>
    <!--navigation-->
    <ul class="metismenu" id="menu">
        <li>
            <a href="<?php echo e(route('restaurant.dashboard.index')); ?>">
                <div class="parent-icon"><i class='bx bx-home-alt'></i>
                </div>
                <div class="menu-title">Dashboard</div>
            </a>

        </li>
        <?php if($rest_data == null || $rest_data->approval != '2'): ?>
        <li>
            <a href="javascript:;" class="has-arrow">
                <div class="parent-icon"><i class='bx bx-cart'></i>
                </div>
                <div class="menu-title">Your Details</div>
            </a>
            <ul>
                <?php if($rest_id== null): ?>
                <li> <a href="<?php echo e(route('restaurants.create')); ?>"><i class='bx bx-radio-circle'></i>Add
                        Details</a>
                </li>
                <?php elseif($rest_id->rest_role_id == $rest_role_id): ?>
                <li> <a href="<?php echo e(route('restaurants.index')); ?>"><i class='bx bx-radio-circle'></i>View
                        Details</a>
                </li>
                <?php endif; ?>
            </ul>
        </li>
        <?php if($rest_data && $rest_data->approval != '0'): ?>
        <li>
            <a href="javascript:;" class="has-arrow">
                <div class="parent-icon"><i class='bx bx-cart'></i>
                </div>
                <div class="menu-title">Description</div>
            </a>
            <ul>
                <?php if($desc_count->count() == 1): ?>
                <li> <a href="<?php echo e(route('restaurant.description.index')); ?>"><i class='bx bx-radio-circle'></i>View Description</a>
                </li>
                <?php else: ?>
                <li> <a href="<?php echo e(route('restaurant.description.create')); ?>"><i class='bx bx-radio-circle'></i>Add Description</a>
                </li>
                <?php endif; ?>
            </ul>
        </li>
        <li>
            <a href="javascript:;" class="has-arrow">
                <div class="parent-icon"><i class='bx bx-cart'></i>
                </div>
                <div class="menu-title">Catalog Images</div>
            </a>
            <ul>
                <?php if($cat_count->count() >= 5): ?>
                <li> <a href="<?php echo e(route('catalog.image.index')); ?>"><i class='bx bx-radio-circle'></i>View Catalog Images</a>
                </li>
                <?php else: ?>
                <li> <a href="<?php echo e(route('catalog.image.create')); ?>"><i class='bx bx-radio-circle'></i>Add Catalog Images</a>
                </li>
                <li> <a href="<?php echo e(route('catalog.image.index')); ?>"><i class='bx bx-radio-circle'></i>View Catalog Images</a>
                </li>
                <?php endif; ?>
            </ul>
        </li>
        <li>
            <a href="javascript:;" class="has-arrow">
                <div class="parent-icon"><i class='bx bx-cart'></i>
                </div>
                <div class="menu-title">Timing</div>
            </a>
            <ul>
                <li> <a href="<?php echo e(route('time.create')); ?>"><i class='bx bx-radio-circle'></i>Add Timing</a>
                </li>
                <li> <a href="<?php echo e(route('time.index')); ?>"><i class='bx bx-radio-circle'></i>View Timings</a>
                </li>
            </ul>
        </li>
        
    <li>
        <a href="javascript:;" class="has-arrow">
            <div class="parent-icon"><i class='bx bx-cart'></i>
            </div>
            <div class="menu-title">Virtual Tour Video</div>
        </a>
        <ul>
            <li> <a href="<?php echo e(route('virtualvideo.create')); ?>"><i class='bx bx-radio-circle'></i>Add video</a>
            </li>
            <li> <a href="<?php echo e(route('virtual.video.index')); ?>"><i class='bx bx-radio-circle'></i>View video</a>
            </li>
        </ul>
    </li>
    <li>
        <a href="javascript:;" class="has-arrow">
            <div class="parent-icon"><i class='bx bx-cart'></i>
            </div>
            <div class="menu-title">Table</div>
        </a>
        <ul>
            <li> <a href="<?php echo e(route('table.index')); ?>"><i class='bx bx-radio-circle'></i>view Tables</a>
            </li>

        </ul>
    </li>
    <li>
        <a href="javascript:;" class="has-arrow">
            <div class="parent-icon"><i class='bx bx-cart'></i>
            </div>
            <div class="menu-title">Menu</div>
        </a>
        <ul>
            <li> <a href="<?php echo e(route('menu.index')); ?>"><i class='bx bx-radio-circle'></i>view Menu</a>
            </li>

        </ul>
    </li>
    <li>
        <a href="javascript:;" class="has-arrow">
            <div class="parent-icon"><i class='bx bx-cart'></i>
            </div>
            <div class="menu-title">Popular Dishes</div>
        </a>
        <ul>
            <li> <a href="<?php echo e(route('dish.index')); ?>"><i class='bx bx-radio-circle'></i>view Dishes</a>
            </li>

        </ul>
    </li>
    
    <?php endif; ?>
    <?php endif; ?>

    
    







    </ul>
    <!--end navigation-->
</div>
<?php /**PATH C:\xampp\htdocs\dinesxlng\resources\views/restaurant/body/sidebar.blade.php ENDPATH**/ ?>