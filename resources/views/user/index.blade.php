@extends('user.user_dashboard')
@section('user')
@php
use App\Models\RatingAndReview;
@endphp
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
                                <h4 class="my-1 text-info">{{$bookingCount != null ? $bookingCount->count() : 0}}</h4>
                                {{-- <p class="mb-0 font-13">+2.5% from last week</p> --}}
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
                                <h4 class="my-1 text-danger">{{$restaurants != null ? $restaurants->count() : 0}}</h4>
                                {{-- <p class="mb-0 font-13">+5.4% from last week</p> --}}
                            </div>
                            <div class="widgets-icons-2 rounded-circle bg-gradient-burning text-white ms-auto"><i class='bx bxs-wallet'></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- <div class="col">
                <div class="card radius-10 border-start  border-4 border-warning">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div>
                                <a href="" class="mb-0 text-secondary"><strong>lorem</strong></a>
                                <h4 class="my-1 text-warning">8.4K</h4>
                                <p class="mb-0 font-13">+8.4% from last week</p>
                            </div>
                            <div class="widgets-icons-2 rounded-circle bg-gradient-orange text-white ms-auto"><i class='bx bxs-group'></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col">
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
                        <div class="d-flex align-items-center">
                            <div>
                                <h6 class="mb-0">Booking details</h6>
                            </div>
                        </div>
                    </div>
                    @if(session('time') && session('date')&& session('location')&& session('persons')&& session('book_name')&& session('book_email')&& session('book_phone')&& session('rest_name')&& session('rest_contact')&& session('rest_id')&& session('table_id')&& session('table_name'))
                    @if(session('occasion')&& session('special_req'))
                    @php
                    $occasion = session('occasion');
                    $special_req = session('special_req');
                    @endphp
                    @endif
                    @php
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
                    @endphp

                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table mb-0">
                                <tbody>
                                    <tr>
                                        <td>Booking date :</td>
                                        <td style="vertical-align: middle">{{ $date }}</td>
                                    </tr>
                                    <tr>
                                        <td>Name :</td>
                                        <td style="vertical-align: middle">{{ $book_name }}</td>
                                    </tr>
                                    <tr>
                                        <td>Table :</td>
                                        <td style="vertical-align: middle">{{ $table_name }}</td>
                                    </tr>
                                    {{-- <tr>
                                        <td>Price :</td>
                                        <td style="vertical-align: middle">£ {{ $price }}</td>
                                    </tr> --}}
                                    {{-- <tr>
                                        <td>No of Chairs :</td>
                                        <td style="vertical-align: middle">{{$no_chair }}</td>
                                    </tr> --}}
                                    {{-- <tr>
                                        <td>Table Description :</td>
                                        <td style="vertical-align: middle">{{$table_desc }}</td>
                                    </tr> --}}
                                    <tr>
                                        <td>Persons :</td>
                                        <td style="vertical-align: middle">{{ $persons }}</td>
                                    </tr>
                                    <tr>
                                        <td>Time :</td>
                                        <td style="vertical-align: middle">{{ $time }}</td>
                                    </tr>
                                    <tr>
                                        <td>Restaurant :</td>
                                        <td style="vertical-align: middle">{{ $rest_name }}</td>
                                    </tr>
                                    <tr>
                                        <td>Restaurant contact :</td>
                                        <td style="vertical-align: middle">{{ $rest_contact }}</td>
                                    </tr>
                                    <tr>
                                        <td>Special occasion :</td>
                                        <td style="vertical-align: middle">{{ isset($occasion) ? $occasion : '--' }}</td>
                                        {{-- <td style="vertical-align: middle">{{ $occasion }}</td> --}}
                                    </tr>
                                    <tr>
                                        <td>Special request :</td>
                                        <td style="vertical-align: middle">{{ isset($special_req) ? $special_req : '--' }}</td>
                                        {{-- <td style="vertical-align: middle">{{ $special_req }}</td> --}}
                                    </tr>
                                    <tr>
                                        <td>Email :</td>
                                        <td style="vertical-align: middle">{{ $book_email }}</td>
                                    </tr>
                                    <tr>
                                        <td>Phone :</td>
                                        <td style="vertical-align: middle">{{ $book_phone }}</td>
                                    </tr>
                                    <tr>
                                        <td>location :</td>
                                        <td style="vertical-align: middle">{{ $location }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <div class="row text-center p-4">
                            {{-- {!! $booking_detials->withQueryString()->links('pagination::bootstrap-5') !!} --}}
                            <form method="post" action="{{ route('user.payment') }}">
                                @csrf
                                <input type="hidden" name="location" value="{{ $location }}">
                                <input type="hidden" name="rest_name" value="{{ $rest_name }}">
                                <input type="hidden" name="rest_id" value="{{ $rest_id }}">
                                <input type="hidden" name="rest_contact" value="{{ $rest_contact }}">
                                <input type="hidden" name="time" value="{{ $time }}">
                                <input type="hidden" name="table_id" value="{{ $table_id }}">
                                <input type="hidden" name="table_name" value="{{ $table_name }}">
                                {{-- <input type="hidden" name="price" value="{{ $price }}"> --}}
                                {{-- <input type="hidden" name="table_desc" value="{{ $table_desc }}"> --}}
                                {{-- <input type="hidden" name="no_chair" value="{{ $no_chair }}"> --}}
                                <input type="hidden" name="date" value="{{ $date }}">
                                <input type="hidden" name="persons" value="{{ $persons }}">
                                {{-- <input type="hidden" name="option" value="{{ $option }}"> --}}
                                {{-- <input type="hidden" name="price" value="{{ $price }}"> --}}
                                <input type="hidden" name="book_name" value="{{ $book_name }}">
                                <input type="hidden" name="book_email" value="{{ $book_email }}">
                                <input type="hidden" name="book_phone" value="{{ $book_phone }}">
                                @if(isset($occasion))
                                <input type="hidden" name="occasion" value="{{ $occasion }}">
                                @else
                                <input type="hidden" name="occasion" value="{{ null }}">
                                @endif
                                @if(isset($special_req))
                                <input type="hidden" name="special_req" value="{{ $special_req }}">
                                @else
                                <input type="hidden" name="special_req" value="{{ null }}">
                                @endif
                                <input type="hidden" name="user_id" value="{{ $id }}">
                                <button type="submit" class="px-3 col-md-6 py-2 btn btn-square btn-primary">
                                    <i class="fa-regular fa-credit-card"></i> Pay</button>
                            </form>
                        </div>
                    </div>
                    @elseif($bookingDetails->count() > 0)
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
                                        {{-- <th>Price</th> --}}
                                        {{-- <th>No of Chairs</th> --}}
                                        <th>Other Details</th>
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
                                        <td style="vertical-align: middle">Table {{ $detail->table_name }}</td>
                                        {{-- <td style="vertical-align: middle">£ {{ $detail->price }}</td> --}}
                                        {{-- <td style="vertical-align: middle">{{ $detail->no_chair }}</td> --}}
                                        {{-- <td style="vertical-align: middle">{{ $detail->occasion ? $detail->occasion : 'None' }}</td> --}}
                                        <td style="vertical-align: middle"><button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="{{'#modal'.$detail->id }}">See details</button></td>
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
                        {{-- <tr>
                            <td class="text-primary">Table Description :</td>
                            <td>{{ isset($detail->table_desc) ? $detail->table_desc : '--' }}</td>
                        </tr> --}}
                        <tr>
                            <td class="text-primary">Special occasion :</td>
                            <td>{{ isset($detail->occasion) ? $detail->occasion : '--' }}</td>
                        </tr>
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
                        <textarea class="form-control" name="comment" id="message-text{{ $detail->id }}">{{ $ratingData ? $ratingData->comment : '' }}</textarea>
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
@endforeach
@endsection
