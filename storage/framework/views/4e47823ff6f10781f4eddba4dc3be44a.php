<div class="sidebar-wrapper" data-simplebar="true">
    <div class="sidebar-header">
        <div>
            <img src="<?php echo e(!empty($profileData->photo) ? url('/uploads/user_img/' . $profileData->photo) : url('/uploads/no_profile.jpg')); ?>" class="logo-icon" alt="logo icon">
        </div>
        <div>
            <h5 class="logo-text"><?php echo e($profile->name); ?></h5>
        </div>
        <div class="toggle-icon ms-auto"><i class='bx bx-arrow-back'></i>
        </div>
    </div>
    <!--navigation-->
    <ul class="metismenu" id="menu">
        <li>
            <a href="<?php echo e(route('user.dashboard.index')); ?>">
                <div class="parent-icon"><i class='bx bx-home-alt'></i>
                </div>
                <div class="menu-title">Dashboard</div>
            </a>

        </li>
        <li>
            <a href="<?php echo e(route('dinesX.index')); ?>">
                <div class="parent-icon"><i class='bx bx-home-alt'></i>
                </div>
                <div class="menu-title">Goto DinesX.com</div>
            </a>

        </li>
        







    </ul>
    <!--end navigation-->
</div>
<?php /**PATH C:\xampp\htdocs\dinesxlng\resources\views/user/body/sidebar.blade.php ENDPATH**/ ?>