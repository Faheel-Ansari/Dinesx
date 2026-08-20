@extends('restaurant.restaurant_dashboard')
@section('restaurant')
<div class="page-wrapper">
    <div class="page-content">
        <!--breadcrumb-->
        <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
            <div class="breadcrumb-title pe-3">Timing</div>
            <div class="ps-3">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0 p-0">
                        <li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-home-alt"></i></a></li>
                        <li class="breadcrumb-item active" aria-current="page">Edit Timing</li>
                    </ol>
                </nav>
            </div>
        </div>
        <!--end breadcrumb-->
        <div class="row">
            <div class="col-lg-12">
                <div class="border border-3 p-4 rounded">
                    @if($restaurant == NULL)
                    <div class="alert d-flex alert-warning">
                        <p> Please add your details first</p>
                        <div class="ms-auto"><a href="{{ route('restaurants.create') }}" class="btn btn-primary radius-30 mt-2 mt-lg-0">
                                <i class="bx bxs-plus-square"></i>Add Restaurant details</a>
                        </div>
                    </div>
                    @else
                    <form method="POST" action="{{ route('time.update',$timeSlot->id) }}">
                        @csrf
                        @method('put')
                        <div class="card">
                            <div class="card-body p-4">
                                <h5 class="mb-4">Edit Timing</h5>
                                <div class="row g-3">
                                    <input type="hidden" name="rest_id" value="{{ $restaurant->id }}">
                                    <input type="hidden" name="role_id" value="{{ $role_id }}">
                                    <input type="hidden" name="rest_name" value="{{ $restaurant->name }}">
                                    <div class="show_item">
                                        <div class="row mb-3 d-flex align-items-end">
                                            <div class="col-md-9">
                                                <label for="time_slot" class="form-label mb-0">Time slot</label>
                                                <select type="time" value="{{ old('time_slot') }}" class="form-control @error('time_slot') is-invalid @enderror" id="time_slot" name="time_slot" placeholder="Enter time slot">
                                                    <option value="null">-- please select --</option>
                                                    <option value="12:00 PM" {{ $timeSlot->time_slot == '12:00 PM' ? 'selected' : '' }}>12:00 PM</option>
                                                    <option value="12:15 PM" {{ $timeSlot->time_slot == '12:15 PM' ? 'selected' : '' }}>12:15 PM</option>
                                                    <option value="12:30 PM" {{ $timeSlot->time_slot == '12:30 PM' ? 'selected' : '' }}>12:30 PM</option>
                                                    <option value="12:45 PM" {{ $timeSlot->time_slot == '12:45 PM' ? 'selected' : '' }}>12:45 PM</option>
                                                    <option value="1:00 PM" {{ $timeSlot->time_slot == '1:00 PM' ? 'selected' : '' }}>1:00 PM</option>
                                                    <option value="1:15 PM" {{ $timeSlot->time_slot == '1:15 PM' ? 'selected' : '' }}>1:15 PM</option>
                                                    <option value="1:30 PM" {{ $timeSlot->time_slot == '1:30 PM' ? 'selected' : '' }}>1:30 PM</option>
                                                    <option value="1:45 PM" {{ $timeSlot->time_slot == '1:45 PM' ? 'selected' : '' }}>1:45 PM</option>
                                                    <option value="2:00 PM" {{ $timeSlot->time_slot == '2:00 PM' ? 'selected' : '' }}>2:00 PM</option>
                                                    <option value="2:15 PM" {{ $timeSlot->time_slot == '2:15 PM' ? 'selected' : '' }}>2:15 PM</option>
                                                    <option value="2:30 PM" {{ $timeSlot->time_slot == '2:30 PM' ? 'selected' : '' }}>2:30 PM</option>
                                                    <option value="2:45 PM" {{ $timeSlot->time_slot == '2:45 PM' ? 'selected' : '' }}>2:45 PM</option>
                                                    <option value="3:00 PM" {{ $timeSlot->time_slot == '3:00 PM' ? 'selected' : '' }}>3:00 PM</option>
                                                    <option value="3:15 PM" {{ $timeSlot->time_slot == '3:15 PM' ? 'selected' : '' }}>3:15 PM</option>
                                                    <option value="3:30 PM" {{ $timeSlot->time_slot == '3:30 PM' ? 'selected' : '' }}>3:30 PM</option>
                                                    <option value="3:45 PM" {{ $timeSlot->time_slot == '3:45 PM' ? 'selected' : '' }}>3:45 PM</option>
                                                    <option value="4:00 PM" {{ $timeSlot->time_slot == '4:00 PM' ? 'selected' : '' }}>4:00 PM</option>
                                                    <option value="4:15 PM" {{ $timeSlot->time_slot == '4:15 PM' ? 'selected' : '' }}>4:15 PM</option>
                                                    <option value="4:30 PM" {{ $timeSlot->time_slot == '4:30 PM' ? 'selected' : '' }}>4:30 PM</option>
                                                    <option value="4:45 PM" {{ $timeSlot->time_slot == '4:45 PM' ? 'selected' : '' }}>4:45 PM</option>
                                                    <option value="5:00 PM" {{ $timeSlot->time_slot == '5:00 PM' ? 'selected' : '' }}>5:00 PM</option>
                                                    <option value="5:15 PM" {{ $timeSlot->time_slot == '5:15 PM' ? 'selected' : '' }}>5:15 PM</option>
                                                    <option value="5:30 PM" {{ $timeSlot->time_slot == '5:30 PM' ? 'selected' : '' }}>5:30 PM</option>
                                                    <option value="5:45 PM" {{ $timeSlot->time_slot == '5:45 PM' ? 'selected' : '' }}>5:45 PM</option>
                                                    <option value="6:00 PM" {{ $timeSlot->time_slot == '6:00 PM' ? 'selected' : '' }}>6:00 PM</option>
                                                    <option value="6:15 PM" {{ $timeSlot->time_slot == '6:15 PM' ? 'selected' : '' }}>6:15 PM</option>
                                                    <option value="6:30 PM" {{ $timeSlot->time_slot == '6:30 PM' ? 'selected' : '' }}>6:30 PM</option>
                                                    <option value="6:45 PM" {{ $timeSlot->time_slot == '6:45 PM' ? 'selected' : '' }}>6:45 PM</option>
                                                    <option value="7:00 PM" {{ $timeSlot->time_slot == '7:00 PM' ? 'selected' : '' }}>7:00 PM</option>
                                                    <option value="7:15 PM" {{ $timeSlot->time_slot == '7:15 PM' ? 'selected' : '' }}>7:15 PM</option>
                                                    <option value="7:30 PM" {{ $timeSlot->time_slot == '7:30 PM' ? 'selected' : '' }}>7:30 PM</option>
                                                    <option value="7:45 PM" {{ $timeSlot->time_slot == '7:45 PM' ? 'selected' : '' }}>7:45 PM</option>
                                                    <option value="8:00 PM" {{ $timeSlot->time_slot == '8:00 PM' ? 'selected' : '' }}>8:00 PM</option>
                                                    <option value="8:15 PM" {{ $timeSlot->time_slot == '8:15 PM' ? 'selected' : '' }}>8:15 PM</option>
                                                    <option value="8:30 PM" {{ $timeSlot->time_slot == '8:30 PM' ? 'selected' : '' }}>8:30 PM</option>
                                                    <option value="8:45 PM" {{ $timeSlot->time_slot == '8:45 PM' ? 'selected' : '' }}>8:45 PM</option>
                                                    <option value="9:00 PM" {{ $timeSlot->time_slot == '9:00 PM' ? 'selected' : '' }}>9:00 PM</option>
                                                    <option value="9:15 PM" {{ $timeSlot->time_slot == '9:15 PM' ? 'selected' : '' }}>9:15 PM</option>
                                                    <option value="9:30 PM" {{ $timeSlot->time_slot == '9:30 PM' ? 'selected' : '' }}>9:30 PM</option>
                                                    <option value="9:45 PM" {{ $timeSlot->time_slot == '9:45 PM' ? 'selected' : '' }}>9:45 PM</option>
                                                    <option value="10:00 PM" {{ $timeSlot->time_slot == '10:00 PM' ? 'selected' : '' }}>10:00 PM</option>
                                                    <option value="10:15 PM" {{ $timeSlot->time_slot == '10:15 PM' ? 'selected' : '' }}>10:15 PM</option>
                                                    <option value="10:30 PM" {{ $timeSlot->time_slot == '10:30 PM' ? 'selected' : '' }}>10:30 PM</option>
                                                    <option value="10:45 PM" {{ $timeSlot->time_slot == '10:45 PM' ? 'selected' : '' }}>10:45 PM</option>
                                                    <option value="11:00 PM" {{ $timeSlot->time_slot == '11:00 PM' ? 'selected' : '' }}>11:00 PM</option>
                                                    <option value="11:15 PM" {{ $timeSlot->time_slot == '11:15 PM' ? 'selected' : '' }}>11:15 PM</option>
                                                    <option value="11:30 PM" {{ $timeSlot->time_slot == '11:30 PM' ? 'selected' : '' }}>11:30 PM</option>
                                                    <option value="11:45 PM" {{ $timeSlot->time_slot == '11:45 PM' ? 'selected' : '' }}>11:45 PM</option>
                                                    <option value="12:00 AM" {{ $timeSlot->time_slot == '12:00 AM' ? 'selected' : '' }}>12:00 AM</option>
                                                    <option value="12:15 AM" {{ $timeSlot->time_slot == '12:15 AM' ? 'selected' : '' }}>12:15 AM</option>
                                                    <option value="12:30 AM" {{ $timeSlot->time_slot == '12:30 AM' ? 'selected' : '' }}>12:30 AM</option>
                                                    <option value="12:45 AM" {{ $timeSlot->time_slot == '12:45 AM' ? 'selected' : '' }}>12:45 AM</option>
                                                    <option value="1:00 AM" {{ $timeSlot->time_slot == '1:00 AM' ? 'selected' : '' }}>1:00 AM</option>
                                                    <option value="1:15 AM" {{ $timeSlot->time_slot == '1:15 AM' ? 'selected' : '' }}>1:15 AM</option>
                                                    <option value="1:30 AM" {{ $timeSlot->time_slot == '1:30 AM' ? 'selected' : '' }}>1:30 AM</option>
                                                    <option value="1:45 AM" {{ $timeSlot->time_slot == '1:45 AM' ? 'selected' : '' }}>1:45 AM</option>
                                                    <option value="2:00 AM" {{ $timeSlot->time_slot == '2:00 AM' ? 'selected' : '' }}>2:00 AM</option>
                                                    <option value="2:15 AM" {{ $timeSlot->time_slot == '2:15 AM' ? 'selected' : '' }}>2:15 AM</option>
                                                    <option value="2:30 AM" {{ $timeSlot->time_slot == '2:30 AM' ? 'selected' : '' }}>2:30 AM</option>
                                                    <option value="2:45 AM" {{ $timeSlot->time_slot == '2:45 AM' ? 'selected' : '' }}>2:45 AM</option>
                                                    <option value="3:00 AM" {{ $timeSlot->time_slot == '3:00 AM' ? 'selected' : '' }}>3:00 AM</option>
                                                    <option value="3:15 AM" {{ $timeSlot->time_slot == '3:15 AM' ? 'selected' : '' }}>3:15 AM</option>
                                                    <option value="3:30 AM" {{ $timeSlot->time_slot == '3:30 AM' ? 'selected' : '' }}>3:30 AM</option>
                                                    <option value="3:45 AM" {{ $timeSlot->time_slot == '3:45 AM' ? 'selected' : '' }}>3:45 AM</option>
                                                    <option value="4:00 AM" {{ $timeSlot->time_slot == '4:00 AM' ? 'selected' : '' }}>4:00 AM</option>
                                                    <option value="4:15 AM" {{ $timeSlot->time_slot == '4:15 AM' ? 'selected' : '' }}>4:15 AM</option>
                                                    <option value="4:30 AM" {{ $timeSlot->time_slot == '4:30 AM' ? 'selected' : '' }}>4:30 AM</option>
                                                    <option value="4:45 AM" {{ $timeSlot->time_slot == '4:45 AM' ? 'selected' : '' }}>4:45 AM</option>
                                                    <option value="5:00 AM" {{ $timeSlot->time_slot == '5:00 AM' ? 'selected' : '' }}>5:00 AM</option>
                                                    <option value="5:15 AM" {{ $timeSlot->time_slot == '5:15 AM' ? 'selected' : '' }}>5:15 AM</option>
                                                    <option value="5:30 AM" {{ $timeSlot->time_slot == '5:30 AM' ? 'selected' : '' }}>5:30 AM</option>
                                                    <option value="5:45 AM" {{ $timeSlot->time_slot == '5:45 AM' ? 'selected' : '' }}>5:45 AM</option>
                                                    <option value="6:00 AM" {{ $timeSlot->time_slot == '6:00 AM' ? 'selected' : '' }}>6:00 AM</option>
                                                    <option value="6:15 AM" {{ $timeSlot->time_slot == '6:15 AM' ? 'selected' : '' }}>6:15 AM</option>
                                                    <option value="6:30 AM" {{ $timeSlot->time_slot == '6:30 AM' ? 'selected' : '' }}>6:30 AM</option>
                                                    <option value="6:45 AM" {{ $timeSlot->time_slot == '6:45 AM' ? 'selected' : '' }}>6:45 AM</option>
                                                    <option value="7:00 AM" {{ $timeSlot->time_slot == '7:00 AM' ? 'selected' : '' }}>7:00 AM</option>
                                                    <option value="7:15 AM" {{ $timeSlot->time_slot == '7:15 AM' ? 'selected' : '' }}>7:15 AM</option>
                                                    <option value="7:30 AM" {{ $timeSlot->time_slot == '7:30 AM' ? 'selected' : '' }}>7:30 AM</option>
                                                    <option value="7:45 AM" {{ $timeSlot->time_slot == '7:45 AM' ? 'selected' : '' }}>7:45 AM</option>
                                                    <option value="8:00 AM" {{ $timeSlot->time_slot == '8:00 AM' ? 'selected' : '' }}>8:00 AM</option>
                                                    <option value="8:15 AM" {{ $timeSlot->time_slot == '8:15 AM' ? 'selected' : '' }}>8:15 AM</option>
                                                    <option value="8:30 AM" {{ $timeSlot->time_slot == '8:30 AM' ? 'selected' : '' }}>8:30 AM</option>
                                                    <option value="8:45 AM" {{ $timeSlot->time_slot == '8:45 AM' ? 'selected' : '' }}>8:45 AM</option>
                                                    <option value="9:00 AM" {{ $timeSlot->time_slot == '9:00 AM' ? 'selected' : '' }}>9:00 AM</option>
                                                    <option value="9:15 AM" {{ $timeSlot->time_slot == '9:15 AM' ? 'selected' : '' }}>9:15 AM</option>
                                                    <option value="9:30 AM" {{ $timeSlot->time_slot == '9:30 AM' ? 'selected' : '' }}>9:30 AM</option>
                                                    <option value="9:45 AM" {{ $timeSlot->time_slot == '9:45 AM' ? 'selected' : '' }}>9:45 AM</option>
                                                    <option value="10:00 AM" {{ $timeSlot->time_slot == '10:00 AM' ? 'selected' : '' }}>10:00 AM</option>
                                                    <option value="10:15 AM" {{ $timeSlot->time_slot == '10:15 AM' ? 'selected' : '' }}>10:15 AM</option>
                                                    <option value="10:30 AM" {{ $timeSlot->time_slot == '10:30 AM' ? 'selected' : '' }}>10:30 AM</option>
                                                    <option value="10:45 AM" {{ $timeSlot->time_slot == '10:45 AM' ? 'selected' : '' }}>10:45 AM</option>
                                                    <option value="11:00 AM" {{ $timeSlot->time_slot == '11:00 AM' ? 'selected' : '' }}>11:00 AM</option>
                                                    <option value="11:15 AM" {{ $timeSlot->time_slot == '11:15 AM' ? 'selected' : '' }}>11:15 AM</option>
                                                    <option value="11:30 AM" {{ $timeSlot->time_slot == '11:30 AM' ? 'selected' : '' }}>11:30 AM</option>
                                                    <option value="11:45 AM" {{ $timeSlot->time_slot == '11:45 AM' ? 'selected' : '' }}>11:45 AM</option>
                                                </select>
                                                <span class="text-danger">{{ $errors->first('time_slot') }}</span>
                                            </div>
                                            <div class="col-md-3">
                                                {{-- <button class="btn btn-success waves-effect waves-light add_time_btn">Add More</button> --}}
                                            </div>
                                        </div>
                                        {{-- append elements..  --}}

                                    </div>

                                    <div class="col-md-12">
                                        <div class="d-md-flex d-grid align-items-center gap-3">
                                            <button type="submit" class="btn btn-primary px-4">Submit</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>

                    @endif
                </div>


            </div>

        </div>
    </div>
</div>
<div id="show_item_add" style="visibility: hidden">

    <div class="row mb-3">
        <div class="col-md-9">

            <input type="text" value="{{ old('time_slots') }}" class="form-control @error('time_slots') is-invalid @enderror" id="time_slots" name="time_slots[]" placeholder="Enter time slots">
            <span class="text-danger">{{ $errors->first('time_slots') }}</span>
        </div>
        <div class="col-sm-3">
            <button class="btn btn-danger waves-effect waves-light remove_time_btn">Remove</button>
        </div>
    </div>
</div>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js" integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

<script>
    $(document).ready(function() {
        let add_subject = $('#show_item_add').html();
        $('.add_time_btn').click(function(e) {
            e.preventDefault();
            $('.show_item').append(add_subject);
        });

        $(document).on('click', '.remove_time_btn', function(e) {
            e.preventDefault();
            let element = $(this).parent().parent();
            $(element).remove();
        });
    });

</script>
@endsection
