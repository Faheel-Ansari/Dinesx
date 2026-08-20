@extends('admin.admin_dashboard')
@section('admin')
@php
use App\Models\RatingAndReview;
@endphp
<div class="page-wrapper">
    <div class="page-content">
        <div class="row">
            <div class="col">
                <h6>Admin Dashboard</h6>
            </div>
        </div>
        <div class="row ">
            <div class="col-12 col-sm-4">
                <div class="card radius-10 border-start  border-4 border-info">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div>
                                <p class="mb-0 text-secondary"><strong>Bookings this Month</strong></p>
                                <h4 class="my-1 text-info">{{$bookingCount != null ? $bookingCount->count() : 0}}</h4>
                                {{-- <p class="mb-0 font-13">+2.5% from last week</p> --}}
                            </div>
                            <div class="widgets-icons-2 rounded-circle bg-gradient-blues text-white ms-auto"><i class='bx bxs-cart'></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-12 col-sm-4">
                <div class="card radius-10 border-start  border-4 border-danger">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div>
                                <p class="mb-0 text-secondary"><strong>Total Customers</strong></p>
                                <h4 class="my-1 text-danger">{{$Customers != null ? $Customers->count() : 0}}</h4>
                                {{-- <p class="mb-0 font-13">+5.4% from last week</p> --}}
                            </div>
                            <div class="widgets-icons-2 rounded-circle bg-gradient-burning text-white ms-auto"><i class='bx bxs-wallet'></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

             <div class="col-12 col-sm-4">
                <div class="card radius-10 border-start  border-4 border-warning">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div>
                                <a href="" class="mb-0 text-secondary"><strong>Restaurants</strong></a>
                                <h4 class="my-1 text-warning">{{$restaurants != null ? $restaurants->count() : 0}}</h4>
                                {{-- <p class="mb-0 font-13">+8.4% from last week</p> --}}
                            </div>
                            <div class="widgets-icons-2 rounded-circle bg-gradient-orange text-white ms-auto"><i class='bx bxs-group'></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            {{--<div class="col">
                <div class="card radius-10 border-start  border-4 border-warning">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div>
                                <a href="" class="mb-0 text-secondary"><strong>Lorem</strong></a>
                                <h4 class="my-1 text-warning">8.4K</h4>
                                <p class="mb-0 font-13">+8.4% from last week</p>
                            </div>
                            <div class="widgets-icons-2 rounded-circle bg-gradient-orange text-white ms-auto"><i class='bx bxs-group'></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div> --}}

        </div>
        <!--end row-->

        <div class="row">
            <div class="col-12 col-lg-12 d-flex">
                <div class="card radius-10 w-100">
                    <div class="card-header">
                        <div class="d-flex flex-wrap align-items-center gap-5">
                            <div>
                                <h6 class="mb-0">Booking details</h6>
                            </div>
                            <form method="GET" action="{{route('admin.dashboard.search')}}">
                                <div class="d-flex">
                                    <div class="col-8">
                                        <input type="search" name="search" class="form-control" placeholder="Restaurant, Date, Location">
                                    </div>
                                    <div class="ms-2">
                                        <button type="submit" class="btn btn-success">Search</button>
                                    </div>
                                    <div class="ms-2">
                                        <a href="{{route('admin.dashboard')}}">
                                            <button type="button" class="btn btn-danger">Reset</button>
                                        </a>
                                    </div>

                                </div>
                            </form>
                        </div>
                    </div>

                    <div class="card-body">
                        @if($bookingDetails->count() > 0)
                        <div class="table-responsive">
                            <table class="table mb-0">
                                <thead class="table-light">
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
                                        <th>Special occasion</th>
                                        <th>Special request</th>
                                        <th>Paid</th>
                                    </tr>

                                </thead>
                                <tbody>
                                    @foreach ($bookingDetails as $detail)
                                    <tr>
                                        <td style="vertical-align: middle">{{ $detail->pay_date }}</td>
                                        <td style="vertical-align: middle"><button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="{{ '#ModalReview'.$detail->id }}">Review</button></td>
                                        <td style="vertical-align: middle">{{ $detail->restaurant }}</td>
                                        <td style="vertical-align: middle">{{ $detail->rest_location }}</td>
                                        <td style="vertical-align: middle">{{ $detail->rest_contact }}</td>
                                        <td style="vertical-align: middle">{{ $detail->date }}</td>
                                        <td style="vertical-align: middle">{{ $detail->name }}</td>
                                        <td style="vertical-align: middle">{{ $detail->persons }}</td>
                                        <td style="vertical-align: middle">{{ $detail->time }}</td>
                                        <td style="vertical-align: middle">{{ $detail->occasion ? $detail->occasion : 'None' }}</td>
                                        <td style="vertical-align: middle"><button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="{{'#modal'.$detail->id }}">See request</button></td>
                                        {{-- <td style="vertical-align: middle; width: 30%; overflow-x: scroll;">{{ $detail->special_request ? $detail->special_request : 'None' }}</td> --}}
                                        @if($detail->paid == '0')
                                        <td style="vertical-align: middle"><button class="btn btn-square btn-danger px-3 py-2 text-white" disabled="disabled">Un-Paid</button></td>
                                        @else
                                        <td style="vertical-align: middle"><button class="btn btn-square btn-success px-3 py-2 text-white" disabled="disabled">Paid</button></td>
                                        @endif
                                    </tr>

                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="mt-5">
                            {!! $bookingDetails->withQueryString()->links('pagination::bootstrap-5') !!}
                        </div>
                        @else
                        <p>No record found</p>
                    </div>
                    @endif

                </div>
            </div>
        </div>
        <!--end row-->

    </div>
</div>
<!-- Button trigger modal -->
@foreach ($bookingDetails as $detail)
<!-- Modal -->
<div class="modal fade" id="{{ 'modal' . $detail->id }}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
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
                            <td>{{ isset($detail->special_request) ? $detail->special_request : '--' }}</td>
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
<div class="modal fade review" id="ModalReview{{ $detail->id }}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="exampleModalLabel">Rate Review {{ $detail->id }}</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            @php
            $ratingData = RatingAndReview::where('book_id',$detail->id)->first()
            @endphp
            <form action="{{ route('rating',$detail->id) }}" method="post">
                @csrf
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
                        <input type="hidden" name="rating" class="form-control" id="ratingInput{{ $detail->id }}" value="{{ $ratingData ? $ratingData->rating : '' }}">
                        <input type="hidden" name="rest_id" class="form-control" value="{{ $detail->rest_id }}">
                        <input type="hidden" name="book_id" class="form-control" value="{{ $detail->id }}">
                        <input type="hidden" name="user_id" class="form-control" value="{{ $detail->user_id }}">
                    </div>
                    <div class="mb-3">
                        <label for="comment" class="col-form-label">Comment</label>
                        <textarea class="form-control" disabled name="comment" id="message-text{{ $detail->id }}">{{ $ratingData ? $ratingData->comment : '' }}</textarea>
                    </div>
                </div>
                {{-- <div class="modal-footer">
                    <button type="submit" class="btn btn-secondary" data-bs-dismiss="modal">Post</button>
                </div> --}}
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









@endforeach
@endsection
