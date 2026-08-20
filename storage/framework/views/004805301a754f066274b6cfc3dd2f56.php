<header>
    <div class="topbar d-flex align-items-center">
        <nav class="navbar navbar-expand gap-3">
            <div class="mobile-toggle-menu"><i class='bx bx-menu'></i>
            </div>

            <div class="top-menu ms-auto">
                <ul class="navbar-nav align-items-center gap-1">
                    <div class="">
                        <a href="<?php echo e(route('dinesX.index')); ?>" class="btn btn-danger">Goto DinesX.com</a>
                    </div>
                    <li class="nav-item dark-mode d-none d-sm-flex">
                        <a class="nav-link dark-mode-icon" href="javascript:;"><i class='bx bx-moon'></i>
                        </a>
                    </li>
                    <div class="header-notifications-list">
                    </div>
                    <div class="header-message-list">
                    </div>
                </ul>
            </div>
            <?php
            $id = Auth::user()->id;
            $profileData = App\Models\User::find($id);
            ?>
            <div class="user-box dropdown px-3">
                <a class="d-flex align-items-center nav-link dropdown-toggle gap-3 dropdown-toggle-nocaret" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <img src="<?php echo e(!empty($profileData->photo) ? url('/uploads/restaurant_img/' . $profileData->photo) : url('/uploads/no_profile.jpg')); ?>" class="user-img" alt="user avatar">
                    <div class="user-info">
                        <p class="user-name mb-0"><?php echo e($profileData->name); ?></p>
                        <p class="designattion mb-0"><?php echo e($profileData->username); ?></p>
                    </div>
                </a>
                <ul class="dropdown-menu dropdown-menu-end">


                    <li><a class="dropdown-item d-flex align-items-center" href="<?php echo e(route('restaurant.profile')); ?>"><i class="bx bx-user fs-5"></i><span>Profile</span></a></li>
                    <li><a class="dropdown-item d-flex align-items-center" href="<?php echo e(route('restaurant.change.password')); ?>"><i class="bx bx-cog fs-5"></i><span>Change
                                Password</span></a>
                    </li>
                    <li><a class="dropdown-item d-flex align-items-center" href="javascript:;"><i class="bx bx-home-circle fs-5"></i><span>Dashboard</span></a>
                    </li>
                    <li><a class="dropdown-item d-flex align-items-center" href="<?php echo e(route('restaurant.logout')); ?>"><i class="bx bx-log-out-circle"></i><span>Logout</span></a>
                    </li>
                    </form>
                </ul>
            </div>
        </nav>
    </div>
</header>
<?php /**PATH C:\xampp\htdocs\dinesxlng\resources\views/restaurant/body/header.blade.php ENDPATH**/ ?>