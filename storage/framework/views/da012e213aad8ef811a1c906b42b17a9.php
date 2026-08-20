<header class="fixed bg-white">
    <div id="topbar">
        <div class="container-fluid padding">
            <div class="row top-bar-links">
                <div class="col-lg-12">
                    <div class="gap-4 d-flex  justify-content-end">
                        
                    <a class="all-links text-dark" href="<?php echo e(route('restaurant.signup.form')); ?>"><?php echo e(GoogleTranslate::trans('For Businesses',app()->getLocale())); ?></a>
                    
                <select id="languages" class="no-bg p-0 border-0">
                    <option value="en" <?php echo e(session()->get('locale') == 'en' ? 'selected' : ''); ?>>English</option>
                    <option value="de" <?php echo e(session()->get('locale') == 'de' ? 'selected' : ''); ?>>Deutsch</option>
                    <option value="es" <?php echo e(session()->get('locale') == 'es' ? 'selected' : ''); ?>>Español</option>
                    <option value="fr" <?php echo e(session()->get('locale') == 'fr' ? 'selected' : ''); ?>>Français</option>
                    <option value="it" <?php echo e(session()->get('locale') == 'it' ? 'selected' : ''); ?>>Italiano</option>
                    <option value="nl" <?php echo e(session()->get('locale') == 'nl' ? 'selected' : ''); ?>>Nederlands</option>
                    <option value="chi" <?php echo e(session()->get('locale') == 'chi' ? 'selected' : ''); ?>>中文</option>
                    <option value="ja" <?php echo e(session()->get('locale') == 'ja' ? 'selected' : ''); ?>>日本語</option>
                </select>
                
            </div>

        </div>
    </div>
    <div class="row  border-bottom d-flex justify-content-between">
        <div class="col-12  mobile-opt align-items-center justify-content-between">
            
            <img src="<?php echo e(asset('/backend/assets/images/icons/dinesx-logo.jpg')); ?>" width="90" alt="" srcset="">
            <span class="d-flex align-items-center justify-content-between gap-3">
                <i class="fa-solid fa-magnifying-glass text-secondary fs-4"></i>
                <button class="no-bg border-0 " type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasRight" aria-controls="offcanvasRight"><i class="fa-solid fa-bars text-secondary fs-4"></i></button>
            </span>
        </div>

        <div class="col-2 lg-header gap-3 py-0 justify-content-between align-items-center ">
            <a href="<?php echo e(route('dinesX.index')); ?>"><img src="<?php echo e(asset('/backend/assets/images/icons/dinesx-logo.jpg')); ?>" width="90" alt="" srcset=""></a>
            <form action="<?php echo e(route('dinesX.search')); ?>" id="header_location" method="POST">
                <?php echo csrf_field(); ?>
                <input type="hidden" value="1" name="persons">
                <select name="location" id="location_opt" class="no-bg border-0 p-0">
                    <option value="<?php echo e(null); ?>"><?php echo e(GoogleTranslate::trans('Location',app()->getLocale())); ?></option>
                    <option value="London"><?php echo e(GoogleTranslate::trans('London',app()->getLocale())); ?></option>
                    <option value="Edinburgh"><?php echo e(GoogleTranslate::trans('Edinburgh',app()->getLocale())); ?></option>
                    <option value="Birmingham"><?php echo e(GoogleTranslate::trans('Birmingham',app()->getLocale())); ?></option>
                    <option value="Bradford"><?php echo e(GoogleTranslate::trans('Bradford',app()->getLocale())); ?></option>
                    <option value="Kent"><?php echo e(GoogleTranslate::trans('Kent',app()->getLocale())); ?></option>
                    <option value="Manchester"><?php echo e(GoogleTranslate::trans('Manchester',app()->getLocale())); ?></option>
                </select>
            </form>

        </div>
        <div class="col-2  lg-header align-items-center gap-3  justify-content-end py-3 ">
            <?php if(Auth::check()): ?>
            <?php if(Auth::user()->role == 'user'): ?>
            <a href="<?php echo e(route('user.dashboard.index')); ?>" class="px-3 py-1 text-white rounded-3 justify-content-center align-items-center bg-secondary"><?php echo e(GoogleTranslate::trans('Dashboard',app()->getLocale())); ?></a>
            <?php endif; ?>
            <?php if(Auth::user()->role == 'restaurant'): ?>
            <a href="<?php echo e(route('restaurant.dashboard.index')); ?>" class="px-3 py-1 text-white rounded-3 justify-content-center align-items-center bg-secondary"><?php echo e(GoogleTranslate::trans('Dashboard',app()->getLocale())); ?></a>
            <?php endif; ?>
            <?php if(Auth::user()->role == 'admin'): ?>
            <a href="<?php echo e(route('admin.dashboard')); ?>" class="px-3 py-1 text-white rounded-3 justify-content-center align-items-center bg-secondary"><?php echo e(GoogleTranslate::trans('Dashboard',app()->getLocale())); ?></a>
            <?php endif; ?>
            <?php else: ?>
            <a href="<?php echo e(route('login')); ?>" class="px-3 py-1 text-white rounded-3 justify-content-center align-items-center bg-danger"><?php echo e(GoogleTranslate::trans('Sign-In',app()->getLocale())); ?></a>
            
            <a href="<?php echo e(route('signup')); ?>" class="px-3 py-1 text-white rounded-3 justify-content-center align-items-center bg-success"><?php echo e(GoogleTranslate::trans('Sign-Up',app()->getLocale())); ?></a>
            <?php endif; ?>
            <span class="d-inline-block text-secondary fs-4"><i class="fa-solid fa-user"></i></span>
        </div>
    </div>
    <div class="clearfix"></div>
    </div>
    </div>

    <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasRight" aria-labelledby="offcanvasRightLabel">
        <div class="offcanvas-header border-bottom">
            <h5 class="offcanvas-title" id="offcanvasRightLabel"><?php echo e(GoogleTranslate::trans('Dinesx',app()->getLocale())); ?></h5>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body">
            <div class="row">
                <a href="<?php echo e(route('login')); ?>" class="text-center px-3 py-1 text-white rounded-3 bg-secondary"><?php echo e(GoogleTranslate::trans('Sign-In',app()->getLocale())); ?></a>
                <div class="border-bottom mb-4">&nbsp;</div>
                <span class=" d-flex align-items-center rounded-3 border-1">
                    <i class="col-1 px-0 fa-solid fa-globe text-secondary fs-2"></i>
                    <select id="mobilelanguages" class=" py-2 col-11  border-0">
                        <option value="en" <?php echo e(session()->get('locale') == 'en' ? 'selected' : ''); ?>>English</option>
                        <option value="de" <?php echo e(session()->get('locale') == 'de' ? 'selected' : ''); ?>>Deutsch</option>
                        <option value="es" <?php echo e(session()->get('locale') == 'es' ? 'selected' : ''); ?>>Español</option>
                        <option value="fr" <?php echo e(session()->get('locale') == 'fr' ? 'selected' : ''); ?>>Français</option>
                        <option value="it" <?php echo e(session()->get('locale') == 'it' ? 'selected' : ''); ?>>Italiano</option>
                        <option value="nl" <?php echo e(session()->get('locale') == 'nl' ? 'selected' : ''); ?>>Nederlands</option>
                        <option value="chi" <?php echo e(session()->get('locale') == 'chi' ? 'selected' : ''); ?>>中文</option>
                        <option value="ja" <?php echo e(session()->get('locale') == 'ja' ? 'selected' : ''); ?>>日本語</option>
                    </select>
                </span>
                
            <div class="border-bottom mb-4">&nbsp;</div>
            <div class=""><a class="text-dark" href="<?php echo e(route('restaurant.signup.form')); ?>"><?php echo e(GoogleTranslate::trans('For Businesses',app()->getLocale())); ?></a></div>
            <div class="border-bottom mb-4">&nbsp;</div>
            <p><?php echo e(GoogleTranslate::trans('Manage your reservation anywhere',app()->getLocale())); ?></p>
        </div>
    </div>
    </div>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            document.querySelectorAll('#location_opt').forEach(e => {
                e.addEventListener('change', () => {
                    document.querySelector('#header_location').submit()
                })
            });


            $('#languages').on('change', function() {
                $.ajax({
                    url: "<?php echo e(route('dinesX.lang.change')); ?>"
                    , type: 'POST'
                    , data: {
                        _token: '<?php echo e(csrf_token()); ?>'
                        , lang: this.value
                    }
                    , success: function(res) {
                        if (res.status === 'success') {
                            location.reload(); // reload current page safely
                        }
                    }
                });
            });
            $('#mobilelanguages').on('change', function() {
                $.ajax({
                    url: "<?php echo e(route('dinesX.lang.change')); ?>"
                    , type: 'POST'
                    , data: {
                        _token: '<?php echo e(csrf_token()); ?>'
                        , lang: this.value
                    }
                    , success: function(res) {
                        if (res.status === 'success') {
                            location.reload(); // reload current page safely
                        }
                    }
                });
            });





            // let url = "<?php echo e(route('dinesX.lang.change')); ?>";
            // document.querySelector('#languages').addEventListener('change', (e) => {
            // window.location.href = url + "?lang=" + e.target.value

            // });
            // document.querySelector('#mobilelanguages').addEventListener('change', (e) => {
            // window.location.href = url + "?lang=" + e.target.value

            // })
        })

    </script>

</header>
<?php /**PATH C:\xampp\htdocs\reservationdinesX\resources\views/frontend/body/header.blade.php ENDPATH**/ ?>