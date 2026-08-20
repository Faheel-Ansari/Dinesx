 @foreach ($tableData as $data)
                                @php
                                    $isAvailable = true;
                                @endphp
                                @foreach ($bookingData as $booking)
                                    @if (
                                        $booking->date == $date &&
                                            $booking->time == $time &&
                                            $booking->date == $date &&
                                            $booking->rest_id == $data->rest_id &&
                                            $booking->table_name == $data->table_name)
                                        @php
                                            $isAvailable = false;
                                        @endphp
                                    @endif
                                @endforeach
                                @if ($isAvailable)
                                    <form name="booking_form" id="contact_form"
                                        class="position-relative z1000 col-lg-5 col-12 d-flex  border-1 gap-2 rounded-4"
                                        method="post" action="{{ route('dinesX.booking', $data->id) }}">
                                        @csrf
                                        <input type="hidden" name="location" value="{{ $location }}">
                                        <input type="hidden" name="rest_name" value="{{ $restaurantData->name }}">
                                        <input type="hidden" name="rest_id" value="{{ $restaurantData->id }}">
                                        <input type="hidden" name="rest_contact" value="{{ $restaurantData->contact }}">
                                        <input type="hidden" name="time" value="{{ $time }}">
                                        <input type="hidden" name="date" value="{{ $date }}">
                                        <input type="hidden" name="persons" value="{{ $persons }}">
                                        {{-- <input type="hidden" name="option" value="{{ $option }}">
                            <input type="hidden" name="price" value="{{ $price }}"> --}}
                                        <button type="submit" class="col-12 p-4 d-flex flex-wrap no-bg border-0">

                                            <div class="col-md-8 col-12 p-3 text-wrap">
                                                <h3 class="mb-0">Table {{ $data->table_name }}</h3>
                                                <p class="mb-0">Chairs {{ $data->no_chair }}</p>
                                                <p class="mb-0">Price $ {{ $data->price }}</p>
                                                <p class="mb-0">{{ $data->table_desc }}</p>
                                            </div>
                                            <div class="col-md-4 col-12 d-flex overflow-hidden rounded-end-4 rounded-start-2">
                                                <img src="{{ asset('uploads/restaurant_img/' . $data->table_img) }}"
                                                    height="250" width="100%" alt="">
                                            </div>
                                        </button>
                                    </form>
                                    @else
                                    <form name="booking_form" id="contact_form"
                                        class="position-relative z1000 col-lg-5 col-12 d-flex border-1 overflow-hidden border-danger gap-2 rounded-4">
                                        <button disabled class="col-12 p-4 d-flex flex-wrap border-0">

                                            <div class="col-md-8 col-12 p-3 text-wrap">
                                                <h3>Table {{ $data->table_name }}</h3>
                                                <h5 class="text-danger">Booked for {{$time}} slot</h5>
                                                <p>{{ $data->table_desc }}</p>
                                            </div>
                                            <div class="col-md-4 col-12 d-flex overflow-hidden object-fit-none rounded-end-4 rounded-start-2">
                                                <img src="{{ asset('uploads/restaurant_img/' . $data->table_img) }}"
                                                    height="250" width="100%" alt="">
                                            </div>
                                        </button>
                                    </form>

                                @endif
                            @endforeach