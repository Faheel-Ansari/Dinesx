<?php $__env->startSection('user'); ?>
<?php
use App\Models\RatingAndReview;
?>
<div class="page-wrapper">
    <div class="page-content">
        <div class="row">
            <div class="col">
                <h6>User Dashboard</h6>
            </div>
        </div>
        <div class="row ">
            <div class="col-12 col-sm-6">
                <div class="card radius-10 border-start  border-4 border-info">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div>
                                <p class="mb-0 text-secondary"><strong>Bookings this Month</strong></p>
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
                                <p class="mb-0 text-secondary"><strong>Visited Restaurants</strong></p>
                                <h4 class="my-1 text-danger"><?php echo e($restaurants != null ? $restaurants->count() : 0); ?></h4>
                                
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
                    <div class="card-header">
                        <div class="d-flex align-items-center">
                            <div>
                                <h6 class="mb-0">Booking details</h6>
                            </div>
                        </div>
                    </div>
                    <?php if(session('time') && session('date')&& session('location')&& session('persons')&& session('book_name')&& session('book_email')&& session('book_phone')&& session('rest_name')&& session('rest_contact')&& session('rest_id')&& session('table_id')&& session('table_name')): ?>
                    <?php if(session('occasion')&& session('special_req')): ?>
                    <?php
                    $occasion = session('occasion');
                    $special_req = session('special_req');
                    ?>
                    <?php endif; ?>
                    <?php
                    $time = session('time');
                    $date = session('date');
                    $location = session('location');
                    $rest_name = session('rest_name');
                    $rest_id = session('rest_id');
                    $rest_contact = session('rest_contact');
                    $persons = session('persons');
                    $table_id = session('table_id');
                    $table_name = session('table_name');
                    $book_name = session('book_name');
                    $book_email = session('book_email');
                    $book_phone = session('book_phone');
                    ?>

                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table mb-0">
                                <tbody>
                                    <tr>
                                        <td>Booking date :</td>
                                        <td style="vertical-align: middle"><?php echo e($date); ?></td>
                                    </tr>
                                    <tr>
                                        <td>Name :</td>
                                        <td style="vertical-align: middle"><?php echo e($book_name); ?></td>
                                    </tr>
                                    <tr>
                                        <td>Table :</td>
                                        <td style="vertical-align: middle"><?php echo e($table_name); ?></td>
                                    </tr>
                                    
                                    
                                    
                                    <tr>
                                        <td>Persons :</td>
                                        <td style="vertical-align: middle"><?php echo e($persons); ?></td>
                                    </tr>
                                    <tr>
                                        <td>Time :</td>
                                        <td style="vertical-align: middle"><?php echo e($time); ?></td>
                                    </tr>
                                    <tr>
                                        <td>Restaurant :</td>
                                        <td style="vertical-align: middle"><?php echo e($rest_name); ?></td>
                                    </tr>
                                    <tr>
                                        <td>Restaurant contact :</td>
                                        <td style="vertical-align: middle"><?php echo e($rest_contact); ?></td>
                                    </tr>
                                    <tr>
                                        <td>Special occasion :</td>
                                        <td style="vertical-align: middle"><?php echo e(isset($occasion) ? $occasion : '--'); ?></td>
                                        
                                    </tr>
                                    <tr>
                                        <td>Special request :</td>
                                        <td style="vertical-align: middle"><?php echo e(isset($special_req) ? $special_req : '--'); ?></td>
                                        
                                    </tr>
                                    <tr>
                                        <td>Email :</td>
                                        <td style="vertical-align: middle"><?php echo e($book_email); ?></td>
                                    </tr>
                                    <tr>
                                        <td>Phone :</td>
                                        <td style="vertical-align: middle"><?php echo e($book_phone); ?></td>
                                    </tr>
                                    <tr>
                                        <td>location :</td>
                                        <td style="vertical-align: middle"><?php echo e($location); ?></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <div class="row text-center p-4">
                            
                            <form method="post" action="<?php echo e(route('user.payment')); ?>">
                                <?php echo csrf_field(); ?>
                                <input type="hidden" name="location" value="<?php echo e($location); ?>">
                                <input type="hidden" name="rest_name" value="<?php echo e($rest_name); ?>">
                                <input type="hidden" name="rest_id" value="<?php echo e($rest_id); ?>">
                                <input type="hidden" name="rest_contact" value="<?php echo e($rest_contact); ?>">
                                <input type="hidden" name="time" value="<?php echo e($time); ?>">
                                <input type="hidden" name="table_id" value="<?php echo e($table_id); ?>">
                                <input type="hidden" name="table_name" value="<?php echo e($table_name); ?>">
                                
                                
                                
                                <input type="hidden" name="date" value="<?php echo e($date); ?>">
                                <input type="hidden" name="persons" value="<?php echo e($persons); ?>">
                                
                                
                                <input type="hidden" name="book_name" value="<?php echo e($book_name); ?>">
                                <input type="hidden" name="book_email" value="<?php echo e($book_email); ?>">
                                <input type="hidden" name="book_phone" value="<?php echo e($book_phone); ?>">
                                <?php if(isset($occasion)): ?>
                                <input type="hidden" name="occasion" value="<?php echo e($occasion); ?>">
                                <?php else: ?>
                                <input type="hidden" name="occasion" value="<?php echo e(null); ?>">
                                <?php endif; ?>
                                <?php if(isset($special_req)): ?>
                                <input type="hidden" name="special_req" value="<?php echo e($special_req); ?>">
                                <?php else: ?>
                                <input type="hidden" name="special_req" value="<?php echo e(null); ?>">
                                <?php endif; ?>
                                <input type="hidden" name="user_id" value="<?php echo e($id); ?>">
                                <button type="submit" class="px-3 col-md-6 py-2 btn btn-square btn-primary">
                                    <i class="fa-regular fa-credit-card"></i> Pay</button>
                            </form>
                        </div>
                    </div>
                    <?php elseif($bookingDetails->count() > 0): ?>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table mb-0">
                                <thead class="table-light text-left">
                                    <tr>
                                        <th>Booked at</th>
                                        <th>Rating</th>
                                        <th>Restaurant</th>
                                        <th>Location</th>
                                        <th>Contact</th>
                                        <th>Booked for</th>
                                        <th>Name</th>
                                        <th>Persons</th>
                                        <th>Time</th>
                                        <th>Table</th>
                                        
                                        
                                        <th>Other Details</th>
                                        <th>Paid</th>
                                    </tr>

                                </thead>
                                <tbody>
                                    <?php $__currentLoopData = $bookingDetails; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $detail): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <tr>
                                        <td style="vertical-align: middle"><?php echo e($detail->pay_date); ?></td>
                                        <td style="vertical-align: middle"><button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="<?php echo e('#ModalReview'.$detail->id); ?>">Review</button></td>
                                        <td style="vertical-align: middle"><?php echo e($detail->restaurant); ?></td>
                                        <td style="vertical-align: middle"><?php echo e($detail->rest_location); ?></td>
                                        <td style="vertical-align: middle"><?php echo e($detail->rest_contact); ?></td>
                                        <td style="vertical-align: middle"><?php echo e($detail->date); ?></td>
                                        <td style="vertical-align: middle"><?php echo e($detail->name); ?></td>
                                        <td style="vertical-align: middle"><?php echo e($detail->persons); ?></td>
                                        <td style="vertical-align: middle"><?php echo e($detail->time); ?></td>
                                        <td style="vertical-align: middle">Table <?php echo e($detail->table_name); ?></td>
                                        
                                        
                                        
                                        <td style="vertical-align: middle"><button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="<?php echo e('#modal'.$detail->id); ?>">See details</button></td>
                                        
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
                    </div>
                    <?php endif; ?>

                </div>
            </div>
        </div>
        <!--end row-->

    </div>
</div>
<!-- Button trigger modal -->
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
                            <td class="text-primary">Special occasion :</td>
                            <td><?php echo e(isset($detail->occasion) ? $detail->occasion : '--'); ?></td>
                        </tr>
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
                        <textarea class="form-control" name="comment" id="message-text<?php echo e($detail->id); ?>"><?php echo e($ratingData ? $ratingData->comment : ''); ?></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-secondary" data-bs-dismiss="modal">Post</button>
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
                ratingStars.forEach((star) => {
                    star.addEventListener('click', function() {
                        const value = star.getAttribute('star-value');
                        ratingInput.value = value;
                        ratingStars.forEach((s) => {
                            s.classList.remove('text-warning');
                        });
                        for (let i = 0; i < value; i++) {
                            ratingStars[i].classList.add('text-warning');
                        }
                    });
                });

            });
        });
    });

</script>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('user.user_dashboard', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\dinesxlng\resources\views/user/index.blade.php ENDPATH**/ ?>