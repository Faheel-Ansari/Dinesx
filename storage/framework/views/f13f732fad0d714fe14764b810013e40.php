<!DOCTYPE html>
<html lang="en">

<head>
    <title><?php echo $__env->yieldContent('title'); ?></title>
    <link rel="icon" href="<?php echo e(asset('frontend/images/icon.webp')); ?>" type="image/gif" sizes="16x16">
    <meta content="text/html;charset=utf-8" http-equiv="Content-Type">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="Almaris — Hotel Website Template" name="description">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <meta content="" name="keywords">
    <meta content="" name="author">
    <!-- CSS Files
    ================================================== -->
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.5.0/fonts/remixicon.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link href="<?php echo e(asset('frontend/css/bootstrap.min.css')); ?>" rel="stylesheet" type="text/css" id="bootstrap">
    <link href="<?php echo e(asset('frontend/css/plugins.css')); ?>" rel="stylesheet" type="text/css">
    <link href="<?php echo e(asset('frontend/css/swiper.css')); ?>" rel="stylesheet" type="text/css">
    <link href="<?php echo e(asset('frontend/css/style.css')); ?>" rel="stylesheet" type="text/css">
    <link href="<?php echo e(asset('frontend/css/coloring.css')); ?>" rel="stylesheet" type="text/css">
    <!-- color scheme -->
    <link id="colors" href="<?php echo e(asset('frontend/css/colors/scheme-01.css')); ?>" rel="stylesheet" type="text/css">
    <style>
        .this_focus:focus {
            border: none !important;
            outline: none !important;
            background: transparent;
        }

        .this_focus {
            background: transparent;
        }

        .cuisine_circle {
            /* clip-path: polygon(50% 0%, 100% 25%, 100% 75%, 50% 100%, 0% 75%, 0% 25%); */

            height: 18vh;
            width: 18vh;
            flex: 0 0 auto;

            /* display: flex;
            align-items: center;
            justify-content: center; */
            /* text-align: center; */
            /* font-size: 1.2rem; */
            /* font-weight: bold; */
            /* border: 2px solid black; */
            /* box-shadow: 10 0 0 4px black; */
            /* animation: spin 30s linear infinite; */
        }

        @keyframes spin {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }

        .cuisine_anchor h4 {
            transition: all ease-in-out 0.3s
        }

        .cuisine_anchor {
            flex: 0 0 auto;
            /* prevent shrinking */
            scroll-snap-align: start;
            text-align: center;
            /* width: 120px; */
            /* adjust as needed */
            display: flex;
            flex-direction: column;
            align-items: center;
            transition: all ease-in-out 0.3s;
        }

        .cuisine_anchor:hover h4 {
            color: #DC3545;
        }

        .cuisine_anchor:hover {
            scale: 1.07;
        }

        .all-links:hover {
            color: #DC3545;
        }

        .joining-container {
            height: 60vh;
            position: relative;
        }

        .joining-form {
            background-color: #6c757d33;
        }

        .scroll-container {
            overflow-x: auto;
            overflow-x: auto;
            scroll-snap-type: x mandatory;
            scroll-behavior: smooth;
            -webkit-overflow-scrolling: touch;
            transition: all ease-in-out 0.3s;
            /* display: flex;
            overflow-y: hidden;
            overflow-x: auto;
            position: relative;
            flex-wrap: nowrap;
            -webkit-overflow-scrolling: touch;
            padding: 10px;
            scrollbar-width: none;
            -ms-overflow-style: none; */
        }

        .cuisine_slider_inner {
            display: flex;
            flex-wrap: nowrap;
            /* display: flex; */
            /* animation: slideLeft 50s linear infinite; */
        }

        .cuisine_slider::-webkit-scrollbar {
            display: none;
        }

        .spot-container::-webkit-scrollbar {
            display: none;
        }

        .feature-container::-webkit-scrollbar {
            display: none;
        }

        .budget-container::-webkit-scrollbar {
            display: none;
        }

        .spot-slider {
            display: flex;
            flex-wrap: nowrap;
            /* animation: spotLeft 40s linear infinite; */
        }

        .spot-card {
            flex: 0 0 auto;
            /* prevent shrinking */
            scroll-snap-align: start;
            text-align: center;
            /* width: 120px; */
            /* adjust as needed */
            display: flex;
            flex-direction: column;
            align-items: center;
            transition: all ease-in-out 0.3s;
        }

        .spotimg {
            transition: all ease-in-out 0.3s;
        }

        .spot-card h4 {
            transition: all ease-in-out 0.3s;
        }

        .spot-card:hover h4 {
            color: #DC3545;
        }

        .spot-card:hover .spotimg {
            scale: 1.1;
        }

        .feature-slider {
            display: flex;
            flex-wrap: nowrap;
            /* animation: featureLeft 40s linear infinite; */
        }

        .feature-card {
            flex: 0 0 auto;
            scroll-snap-align: start;
            text-align: center;
            display: flex;
            flex-direction: column;
            align-items: center;
            transition: all ease-in-out 0.3s;
        }

        .featureimg {
            transition: all ease-in-out 0.3s;
        }

        .feature-card h4 {
            transition: all ease-in-out 0.3s;
        }

        .feature-card:hover h4 {
            color: #DC3545;
        }

        .feature-card:hover .featureimg {
            scale: 1.1;
        }

        .budget-card {
            flex: 0 0 auto;
            scroll-snap-align: start;
            text-align: center;
            display: flex;
            flex-direction: column;
            align-items: center;
            transition: all ease-in-out 0.3s;
        }

        .budgetimg {
            transition: all ease-in-out 0.3s;
        }

        .budget-card h4 {
            transition: all ease-in-out 0.3s;
        }

        .budget-card:hover h4 {
            color: #DC3545;
        }

        .budget-card:hover .budgetimg {
            scale: 1.1;
        }

        .more_slider::-webkit-scrollbar {
            display: none;
        }

        .more-slider {
            display: flex;
            flex-wrap: nowrap;
            /* animation: moreLeft 40s linear infinite; */
        }

        .more_anchor {
            flex: 0 0 auto;
            /* prevent shrinking */
            scroll-snap-align: start;
            text-align: center;
            /* width: 120px; */
            /* adjust as needed */
            display: flex;
            flex-direction: column;
            align-items: center;
            transition: all ease-in-out 0.3s;
        }

        .more_image,
        .more_name {
            transition: all ease-in-out 0.3s;

        }

        .more_anchor:hover .more_image {
            scale: 1.1;
        }

        .more_anchor:hover .more_name {
            color: #DC3545;
        }

        .budget-card {
            background-color: rgba(161, 142, 126, 0.192);
            /* animation: slideLeft 5s linear infinite; */
        }

        .book-btn {
            border-radius: 7px;
        }

        .lg-header {
            display: flex;
        }

        .mobile-opt {
            display: flex;
        }

        .explore_widget {
            color: #000;
            transition: all ease-in-out 0.2s;
        }

        .explore_widget:hover {
            color: white;
        }

        .add-links {
            color: #000;
            font-weight: 600
        }

        .add-links:hover {
            color: #DC3545;

        }

        .main-banner {
            height: 50vh;
            object-position: center;
            object-fit: cover;
        }

        .padding {
            padding: 0 8vw 0 8vw;
        }

        #booking_form h3{
            transition: all ease-in-out 0.3s;
        }

        #booking_form:hover h3 {
            color: #DC3545;
        }

        .mailto{
            color: #DC3545
        }
        .mailto:hover{
            text-decoration: underline;
            color: #DC3545;
        }

        @media screen and (max-width: 530px) {
            .lg-header {
                display: none;
            }

            .top-bar-links {
                display: none;
            }

            .forms-margin {
                margin-top: 10vw;
            }

            .add-restaurant {
                margin-top: 10vw
            }
        }

        @media screen and (max-width: 990px) {
            .forms-margin {
                margin-top: 10vw;
            }

            .container-padding {
                padding: 0 5vw 0 5vw;
            }

            .add-restaurant {
                margin-top: 5vw
            }

            .padding {
                padding: 0;
            }
        }

        @media screen and (min-width: 531px) {
            .mobile-opt {
                display: none;
            }
        }

    </style>
</head>
<body>
    <div id="wrapper">
        <?php echo $__env->make('frontend.body.header', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        <?php echo $__env->yieldContent('content'); ?>
        <?php echo $__env->make('frontend.body.footer', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    </div>
    <?php echo $__env->make('frontend.body.scripts', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\reservationdinesX\resources\views/frontend/body/head.blade.php ENDPATH**/ ?>