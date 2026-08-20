@extends('restaurant.restaurant_dashboard')
@section('restaurant')
<div class="page-wrapper">
    <div class="page-content">
        <!--breadcrumb-->
        <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
            <div class="breadcrumb-title pe-3">Seating Option</div>
            <div class="ps-3">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0 p-0">
                        <li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-home-alt"></i></a></li>
                        <li class="breadcrumb-item active" aria-current="page">Edit Seating Option</li>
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
                    <form method="POST" action="{{ route('seating.update',$seating_option->id) }}">
                        @csrf
                        @method('put')
                        <div class="card">
                            <div class="card-body p-4">
                                <h5 class="mb-4">Edit Seating Option</h5>
                                <div class="row g-3">
                                    <input type="hidden" name="rest_id" value="{{ $restaurant->id }}">
                                    <input type="hidden" name="role_id" value="{{ $role_id }}">
                                    <input type="hidden" name="rest_name" value="{{ $restaurant->name }}">
                                    <div class="show_item">
                                        <div class="row mb-3 gap-4 d-flex align-items-end">
                                            <div class="col-md-9">
                                                <label for="seating_option" class="form-label mb-0">Time slot</label>
                                                <select class="form-control @error('seating_option') is-invalid @enderror" id="seating_option" name="seating_option">
                                                    <option value="null">-- please select --</option>
                                                    <option value="bar" {{ $seating_option->seating_option == 'bar' ? 'selected' : '' }}>Bar</option>
                                                    <option value="counter" {{ $seating_option->seating_option == 'counter' ? 'selected' : '' }}>Counter</option>
                                                    <option value="standard" {{ $seating_option->seating_option == 'standard' ? 'selected' : '' }}>Standard</option>
                                                    <option value="hightop" {{ $seating_option->seating_option == 'hightop' ? 'selected' : '' }}>High Top</option>
                                                    <option value="outdoor" {{ $seating_option->seating_option == 'outdoor' ? 'selected' : '' }}>Outdoor</option>

                                                </select>
                                                <span class="text-danger">{{ $errors->first('seating_option') }}</span>
                                            </div>
                                            <div class="col-md-9">
                                                <label for="price" class="form-label mb-0">Price</label>
                                                <input type="number" class="form-control @error('price') is-invalid @enderror" value="{{$seating_option->price}}" id="price" name="price">
                                                <span class="text-danger">{{ $errors->first('price') }}</span>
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
