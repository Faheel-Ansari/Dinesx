<?php $__env->startSection('restaurant'); ?>
<?php
use App\Models\RatingAndReview;
?>
<div class="page-wrapper">
    <div class="page-content">
        <div class="row">
            <div class="col">
                <h6><?php echo e($restaurant->name ?? ''); ?> Restaurant Dashboard</h6>
            </div>
        </div>
        <div class="row ">
            <div class="col-12 col-sm-6">
                <div class="card radius-10 border-start  border-4 border-info">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div>
                                <p class="mb-0 text-secondary"><strong>Bookings</strong></p>
                                <h4 class="my-1 text-info"><?php echo e($bookingCount != null ? $bookingCount->count() : 0); ?></h4>
                                
                            </div>
                            <div class="widgets-icons-2 rounded-circle bg-gradient-blues text-white ms-auto"><i class='bx bxs-cart'></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-12 col-sm-6">
                <div class="card radius-10 border-start  border-4 border-danger">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div>
                                <p class="mb-0 text-secondary"><strong>Customers</strong></p>
                                <h4 class="my-1 text-danger"><?php echo e($customers != null ? $customers->count() : 0); ?></h4>
                                
                            </div>
                            <div class="widgets-icons-2 rounded-circle bg-gradient-burning text-white ms-auto"><i class='bx bxs-wallet'></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            

        </div>
        <!--end row-->

        <div class="row">
            <div class="col-12 col-lg-12 d-flex">
                <div class="card radius-10 w-100">
                    <?php if($restaurant && $restaurant->approval == '1'): ?>
                    <div class="card-header">
                        <div class="d-flex align-items-center">
                            <div>
                                <h6 class="mb-0">Booking Details</h6>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <?php if($bookingDetails != null && !$bookingDetails->isEmpty()): ?>
                        <div class="table-responsive">
                            <table class="table mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Booked at</th>
                                        <th>Rating</th>
                                        <th>Name</th>
                                        <th>Contact</th>
                                        <th>Booked for</th>
                                        <th>Persons</th>
                                        <th>Table</th>
                                        <th>Time</th>
                                        
                                        <th>Special occasion</th>
                                        <th>Special request</th>
                                        <th>Paid</th>
                                    </tr>

                                </thead>
                                <tbody>
                                    <?php $__currentLoopData = $bookingDetails; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $detail): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <tr>
                                        <td style="vertical-align: middle"><?php echo e($detail->pay_date); ?></td>
                                        <td style="vertical-align: middle"><button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="<?php echo e('#ModalReview'.$detail->id); ?>">Review</button></td>
                                        <td style="vertical-align: middle"><?php echo e($detail->name); ?></td>
                                        <td style="vertical-align: middle"><?php echo e($detail->phone_no); ?></td>
                                        <td style="vertical-align: middle"><?php echo e($detail->date); ?></td>
                                        <td style="vertical-align: middle"><?php echo e($detail->persons); ?></td>
                                        <td style="vertical-align: middle">Table <?php echo e($detail->table_name); ?></td>
                                        <td style="vertical-align: middle"><?php echo e($detail->time); ?></td>
                                        
                                        <td style="vertical-align: middle"><?php echo e($detail->occasion ? $detail->occasion : 'None'); ?></td>
                                        <td style="vertical-align: middle"><button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="<?php echo e('#modal'.$detail->id); ?>">See request</button></td>
                                        
                                        <?php if($detail->paid == '0'): ?>
                                        <td style="vertical-align: middle"><button class="btn btn-square btn-danger px-3 py-2 text-white" disabled="disabled">Un-Paid</button></td>
                                        <?php else: ?>
                                        <td style="vertical-align: middle"><button class="btn btn-square btn-success px-3 py-2 text-white" disabled="disabled">Paid</button></td>
                                        <?php endif; ?>
                                    </tr>

                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </tbody>
                            </table>
                        </div>
                        <div class="mt-5">
                            <?php echo $bookingDetails->withQueryString()->links('pagination::bootstrap-5'); ?>

                        </div>
                        <?php else: ?>
                        <p>No record found</p>
                        <?php endif; ?>
                    </div>
                    <?php elseif($restaurant && $restaurant->approval == '2'): ?>
                    <div class="card-body">
                        <div class="alert alert-danger">Your approval has been rejected. Please contact to Admin for further inquiry.</div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>

        </div>
        <!--end row-->

    </div>
</div>
<?php if($bookingDetails != null): ?>
<?php $__currentLoopData = $bookingDetails; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $detail): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
<!-- Modal -->
<div class="modal fade" id="<?php echo e('modal' . $detail->id); ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <table class="table">
                    <tbody>
                        <tr>
                            <td class="text-primary">Special request :</td>
                            <td><?php echo e(isset($detail->special_request) ? $detail->special_request : '--'); ?></td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- Button to trigger modal -->

<!-- Modal structure for each detail -->
<div class="modal fade review" id="ModalReview<?php echo e($detail->id); ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="exampleModalLabel">Rate Review <?php echo e($detail->id); ?></h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <?php
            $ratingData = RatingAndReview::where('book_id',$detail->id)->first()
            ?>
            <form action="<?php echo e(route('rating',$detail->id)); ?>" method="post">
                <?php echo csrf_field(); ?>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="rating" class="col-form-label">Rate:</label>
                        <div class="d-flex gap-1 fs-5">
                            <i class="fa-solid fa-star ratingStar" star-value="1"></i>
                            <i class="fa-solid fa-star ratingStar" star-value="2"></i>
                            <i class="fa-solid fa-star ratingStar" star-value="3"></i>
                            <i class="fa-solid fa-star ratingStar" star-value="4"></i>
                            <i class="fa-solid fa-star ratingStar" star-value="5"></i>
                        </div>
                        <input type="hidden" name="rating" class="form-control" id="ratingInput<?php echo e($detail->id); ?>" value="<?php echo e($ratingData ? $ratingData->rating : ''); ?>">
                        <input type="hidden" name="rest_id" class="form-control" value="<?php echo e($detail->rest_id); ?>">
                        <input type="hidden" name="book_id" class="form-control" value="<?php echo e($detail->id); ?>">
                        <input type="hidden" name="user_id" class="form-control" value="<?php echo e($detail->user_id); ?>">
                    </div>
                    <div class="mb-3">
                        <label for="comment" class="col-form-label">Comment</label>
                        <textarea class="form-control" disabled name="comment" id="message-text<?php echo e($detail->id); ?>"><?php echo e($ratingData ? $ratingData->comment : ''); ?></textarea>
                    </div>
                </div>
                
            </form>
        </div>
    </div>
</div>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const modals = document.querySelectorAll('.review');

        modals.forEach(modal => {
            modal.addEventListener('shown.bs.modal', function() {
                let modalId = modal.id;
                let ratingStars = modal.querySelectorAll('.ratingStar');
                let ratingInput = modal.querySelector(`#ratingInput${modalId.replace('ModalReview', '')}`);
                let messageText = modal.querySelector(`#message-text${modalId.replace('ModalReview', '')}`);

                let currentRating = ratingInput.value;
                // console.log(currentRating);

                if (currentRating) {
                    for (let i = 0; i < currentRating; i++) {
                        ratingStars[i].classList.add('text-warning');
                    }
                }
                // ratingStars.forEach((star) => {
                //     star.addEventListener('click', function() {
                //         const value = star.getAttribute('star-value');
                //         ratingInput.value = value;
                //         ratingStars.forEach((s) => {
                //             s.classList.remove('text-warning');
                //         });
                //         for (let i = 0; i < value; i++) {
                //             ratingStars[i].classList.add('text-warning');
                //         }
                //     });
                // });

            });
        });
    });

</script>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
<?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('restaurant.restaurant_dashboard', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\dinesxlng\resources\views/restaurant/index.blade.php ENDPATH**/ ?>