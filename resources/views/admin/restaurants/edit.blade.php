@extends('admin.admin_dashboard')

@section('admin')
<div class="page-wrapper">
    <div class="page-content">
        <!--breadcrumb-->
        <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
            <div class="breadcrumb-title pe-3">Admin</div>
            <div class="ps-3">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0 p-0">
                        <li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-home-alt"></i></a></li>
                        <li class="breadcrumb-item active" aria-current="page">Edit Restaurant</li>
                    </ol>
                </nav>
            </div>
        </div>
        <!--end breadcrumb-->
        <div class="row">
            <div class="col-lg-12">
                <div class="border border-3 p-4 rounded">
                    <form method="POST" action="{{ route('admin.restaurants.update',$restaurant->id) }}" enctype="multipart/form-data">
                        @csrf
                        @method('put')
                        <input type="hidden" name="rest_role_id" value="{{ $restaurant->rest_role_id }}">
                        <div class="card">
                            <div class="card-body p-4">
                                <h5 class="mb-4">Edit Restaurant Details</h5>
                                <div class="row g-3">
                                    <!-- Restaurant Name -->
                                    {{-- <h5>Account Details</h5>
                                    <div class="col-md-12 mb-3">
                                        <label for="f_name" class="form-label mb-0">Full Name</label>
                                        <input type="text" value="{{ old('f_name') }}" class="form-control @error('f_name') is-invalid @enderror" id="f_name" name="f_name" placeholder="Enter your full name">
                                    <span class="text-danger">{{ $errors->first('f_name') }}</span>
                                </div>
                                <div class="col-md-12 mb-3">
                                    <label for="phone" class="form-label mb-0">Your Phone Number</label>
                                    <input type="text" value="{{ old('phone') }}" oninput="updatePhoneNumber()" class="form-control @error('phone') is-invalid @enderror" id="phone" name="phone" placeholder="Enter your phone number">
                                    <span class="text-danger">{{ $errors->first('phone') }}</span>
                                </div>
                                <div class="col-md-12 mb-3">
                                    <label for="email" class="form-label mb-0">Email Address</label>
                                    <input type="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" id="email" name="email" placeholder="Enter your email address">
                                    <span class="text-danger">{{ $errors->first('email') }}</span>
                                </div>
                                <div class="col-md-12 mb-3">
                                    <label for="password" class="form-label mb-0">Account Password</label>
                                    <input type="password" value="{{ old('password') }}" class="form-control @error('password') is-invalid @enderror" id="password" name="password" placeholder="Enter your account password">
                                    <span class="text-danger">{{ $errors->first('password') }}</span>
                                </div>

                                <hr> --}}
                                {{-- <h5>Restaurant Details</h5> --}}
                                <div class="col-md-12 mb-3">
                                    <label for="name" class="form-label mb-0">Restaurant Name</label>
                                    <input type="text" value="{{ old('name',$restaurant->name) }}" class="form-control @error('name') is-invalid @enderror" id="name" name="name" placeholder="Restaurant Name">
                                    <span class="text-danger">{{ $errors->first('name') }}</span>
                                </div>
                                {{-- <div class="col-md-12 mb-3">
                                    <label for="email" class="form-label mb-0">Restaurant email</label>
                                    <input type="email" value="{{ old('email',$restaurant->email) }}" class="form-control @error('email') is-invalid @enderror" id="email" name="email" placeholder="Restaurant email">
                                <span class="text-danger">{{ $errors->first('email') }}</span>
                            </div> --}}
                            <!-- city -->
                            <div class="col-md-12 mb-3">
                                <label for="city" class="form-label mb-0">City</label>
                                <input type="text" value="{{ old('city',$restaurant->city) }}" class="form-control @error('city') is-invalid @enderror" id="city" name="city" placeholder="Restaurant city">
                                <span class="text-danger">{{ $errors->first('city') }}</span>
                            </div>

                            <!-- Business Address -->
                            <div class="col-md-12 mb-3">
                                <label for="b_address" class="form-label mb-0">Business Address</label>
                                <input type="text" value="{{ old('b_address',$restaurant->b_address) }}" class="form-control @error('b_address') is-invalid @enderror" id="b_address" name="b_address" placeholder="Business Address">
                                <span class="text-danger">{{ $errors->first('b_address') }}</span>
                            </div>
                            <div class="col-md-12 mb-3">
                                <label for="region" class="form-label mb-0">Region</label>
                                <select type="text" class="form-control @error('region') is-invalid @enderror" id="region" name="region">
                                    <option value="null">-- please select --</option>
                                    <option value="cityoflondon" {{ $restaurant->region == 'cityoflondon' ? 'selected' : '' }}>City of London</option>
                                    <option value="northlondon" {{ $restaurant->region == 'northlondon' ? 'selected' : '' }}>North London</option>
                                    <option value="northwestlondon" {{ $restaurant->region == 'northwestlondon' ? 'selected' : '' }}>North West London</option>
                                    <option value="southeastlondon" {{ $restaurant->region == 'southeastlondon' ? 'selected' : '' }}>South East London</option>
                                    <option value="southwestlondon" {{ $restaurant->region == 'southwestlondon' ? 'selected' : '' }}>South West London</option>
                                    <option value="westendlondon" {{ $restaurant->region == 'westendlondon' ? 'selected' : '' }}>West End London</option>
                                </select>
                                <span class="text-danger">{{ $errors->first('region') }}</span>
                            </div>
                            <!-- Main image -->
                            <div class="col-md-12 mb-3">
                                <label for="main_img" class="form-label mb-0">Cover Image</label>
                                <input type="file" value="{{ old('main_img',$restaurant->main_img) }}" class="form-control @error('main_img') is-invalid @enderror" id="main_img" name="main_img" placeholder="Business Address">
                                <span class="text-danger">{{ $errors->first('main_img') }}</span>
                            </div>

                            <!-- Contact Number -->
                            <div class="col-md-12 mb-3">
                                <label for="contact" class="form-label mb-0">Contact Number</label>
                                <input type="text" value="{{ old('contact',$restaurant->contact) }}" class="form-control @error('contact') is-invalid @enderror" id="contact" name="contact" placeholder="Contact Number">
                                <span class="text-danger">{{ $errors->first('contact') }}</span>
                            </div>

                            <!-- URL -->
                            <div class="col-md-12 mb-3">
                                <label for="url" class="form-label mb-0">URL</label>
                                <input type="url" value="{{ old('url',$restaurant->url) }}" class="form-control @error('url') is-invalid @enderror" id="url" name="url" placeholder="Restaurant Website URL">
                                <span class="text-danger">{{ $errors->first('url') }}</span>
                            </div>

                            <div class="col-md-12 mb-3">
                                <label class="form-label mb-0">More on DinesX Options</label>
                                <div class="d-flex gap-4 form-control">
                                    <span class="d-flex gap-2">
                                        <label for="Pubs&Bars" class="form-label mb-0">Pubs & Bar</label>
                                        <input type="checkbox" class="form-check-input" name="more_option_1" id="Pubs&Bars" value="Pubs & Bars" @if(isset($restaurant->more_option_1)) checked @endif>
                                    </span>
                                    <span class="d-flex gap-2">
                                        <label for="Buffets" class="form-label mb-0">Buffets</label>
                                        <input type="checkbox" class="form-check-input" name="more_option_2" id="Buffets" value="Buffets" @if(isset($restaurant->more_option_2)) checked @endif>
                                    </span>
                                    <span class="d-flex gap-2">
                                        <label for="PetFriendly" class="form-label mb-0">Pet Friendly</label>
                                        <input type="checkbox" class="form-check-input" name="more_option_3" id="PetFriendly" value="Pet Friendly" @if(isset($restaurant->more_option_3)) checked @endif>
                                    </span>
                                    <span class="d-flex gap-2">
                                        <label for="SheeshaLoungue" class="form-label mb-0">Sheesha Loungue</label>
                                        <input type="checkbox" class="form-check-input" name="more_option_4" id="SheeshaLoungue" value="Sheesha Loungue" @if(isset($restaurant->more_option_4)) checked @endif>
                                    </span>
                                    <span class="d-flex gap-2">
                                        <label for="Rooftop&Outdoors" class="form-label mb-0">Rooftop & Outdoors</label>
                                        <input type="checkbox" class="form-check-input" name="more_option_5" id="Rooftop&Outdoors" value="Rooftop & Outdoors" @if(isset($restaurant->more_option_5)) checked @endif>
                                    </span>
                                </div>
                            </div>

                            <div class="col-md-12 mb-3">
                                <label class="form-label mb-0">Explore by Cuisines Options</label>
                                <div class="d-flex gap-5 flex-wrap form-control">
                                    <span class="d-flex gap-2">
                                        <label for="Vegan" class="form-label mb-0">Vegan</label>
                                        <input type="checkbox" class="form-check-input" name="cuisine_option_1" id="Vegan" value="Vegan" @if(isset($restaurant->cuisine_option_1)) checked @endif>
                                    </span>
                                    <span class="d-flex gap-2">
                                        <label for="Halal" class="form-label mb-0">Halal</label>
                                        <input type="checkbox" class="form-check-input" name="cuisine_option_2" id="Halal" value="Halal" @if(isset($restaurant->cuisine_option_2)) checked @endif>
                                    </span>
                                    <span class="d-flex gap-2">
                                        <label for="British" class="form-label mb-0">British</label>
                                        <input type="checkbox" class="form-check-input" name="cuisine_option_3" id="British" value="British" @if(isset($restaurant->cuisine_option_3)) checked @endif>
                                    </span>
                                    <span class="d-flex gap-2">
                                        <label for="European" class="form-label mb-0">European</label>
                                        <input type="checkbox" class="form-check-input" name="cuisine_option_4" id="European" value="European" @if(isset($restaurant->cuisine_option_4)) checked @endif>
                                    </span>
                                    <span class="d-flex gap-2">
                                        <label for="Indian" class="form-label mb-0">Indian</label>
                                        <input type="checkbox" class="form-check-input" name="cuisine_option_5" id="Indian" value="Indian" @if(isset($restaurant->cuisine_option_5)) checked @endif>
                                    </span>
                                    <span class="d-flex gap-2">
                                        <label for="Chinese" class="form-label mb-0">Chinese</label>
                                        <input type="checkbox" class="form-check-input" name="cuisine_option_6" id="Chinese" value="Chinese" @if(isset($restaurant->cuisine_option_6)) checked @endif>
                                    </span>
                                    <span class="d-flex gap-2">
                                        <label for="Japanese" class="form-label mb-0">Japanese</label>
                                        <input type="checkbox" class="form-check-input" name="cuisine_option_7" id="Japanese" value="Japanese" @if(isset($restaurant->cuisine_option_7)) checked @endif>
                                    </span>
                                    <span class="d-flex gap-2">
                                        <label for="Italian" class="form-label mb-0">Italian</label>
                                        <input type="checkbox" class="form-check-input" name="cuisine_option_8" id="Italian" value="Italian" @if(isset($restaurant->cuisine_option_8)) checked @endif>
                                    </span>
                                    <span class="d-flex gap-2">
                                        <label for="Turkish" class="form-label mb-0">Turkish</label>
                                        <input type="checkbox" class="form-check-input" name="cuisine_option_9" id="Turkish" value="Turkish" @if(isset($restaurant->cuisine_option_9)) checked @endif>
                                    </span>
                                    <span class="d-flex gap-2">
                                        <label for="American" class="form-label mb-0">American</label>
                                        <input type="checkbox" class="form-check-input" name="cuisine_option_10" id="American" value="American" @if(isset($restaurant->cuisine_option_10)) checked @endif>
                                    </span>
                                    <span class="d-flex gap-2">
                                        <label for="Mediterranean" class="form-label mb-0">Mediterranean</label>
                                        <input type="checkbox" class="form-check-input" name="cuisine_option_11" id="Mediterranean" value="Mediterranean" @if(isset($restaurant->cuisine_option_11)) checked @endif>
                                    </span>
                                    <span class="d-flex gap-2">
                                        <label for="African" class="form-label mb-0">African</label>
                                        <input type="checkbox" class="form-check-input" name="cuisine_option_12" id="African" value="African" @if(isset($restaurant->cuisine_option_12)) checked @endif>
                                    </span>
                                    <span class="d-flex gap-2">
                                        <label for="Caribbean" class="form-label mb-0">Caribbean</label>
                                        <input type="checkbox" class="form-check-input" name="cuisine_option_13" id="Caribbean" value="Caribbean" @if(isset($restaurant->cuisine_option_13)) checked @endif>
                                    </span>
                                    <span class="d-flex gap-2">
                                        <label for="PureVeg" class="form-label mb-0">Pure Veg</label>
                                        <input type="checkbox" class="form-check-input" name="cuisine_option_14" id="PureVeg" value="Pure Veg" @if(isset($restaurant->cuisine_option_14)) checked @endif>
                                    </span>
                                </div>
                            </div>

                            <!-- License Number -->
                            <div class="col-md-12 mb-3">
                                <label for="license_no" class="form-label mb-0">License Number</label>
                                <input type="text" value="{{ old('license_no',$restaurant->license_no) }}" class="form-control @error('license_no') is-invalid @enderror" id="license_no" name="license_no" placeholder="License Number">
                                <span class="text-danger">{{ $errors->first('license_no') }}</span>
                            </div>

                            <!-- Table Capacity -->
                            <div class="col-md-12 mb-3">
                                <label for="max_seating" class="form-label mb-0">Max Seating</label>
                                <select type="number" value="{{ old('max_seating') }}" class="form-control @error('max_seating') is-invalid @enderror" id="max_seating" name="max_seating" placeholder="Table Capacity">
                                    <option value="null">-- please select --</option>
                                    <option value="1" {{ $restaurant->max_seating == '1' ? 'selected' : '' }}>1 person</option>
                                    <option value="2" {{ $restaurant->max_seating == '2' ? 'selected' : '' }}>2 persons</option>
                                    <option value="3" {{ $restaurant->max_seating == '3' ? 'selected' : '' }}>3 persons</option>
                                    <option value="4" {{ $restaurant->max_seating == '4' ? 'selected' : '' }}>4 persons</option>
                                    <option value="5" {{ $restaurant->max_seating == '5' ? 'selected' : '' }}>5 persons</option>
                                    <option value="6" {{ $restaurant->max_seating == '6' ? 'selected' : '' }}>6 persons</option>
                                    <option value="7" {{ $restaurant->max_seating == '7' ? 'selected' : '' }}>7 persons</option>
                                    <option value="8" {{ $restaurant->max_seating == '8' ? 'selected' : '' }}>8 persons</option>
                                    <option value="9" {{ $restaurant->max_seating == '9' ? 'selected' : '' }}>9 persons</option>
                                    <option value="10" {{ $restaurant->max_seating == '10' ? 'selected' : '' }}>10 persons</option>
                                    <option value="11" {{ $restaurant->max_seating == '11' ? 'selected' : '' }}>11 persons</option>
                                    <option value="12" {{ $restaurant->max_seating == '12' ? 'selected' : '' }}>12 persons</option>
                                    <option value="13" {{ $restaurant->max_seating == '13' ? 'selected' : '' }}>13 persons</option>
                                    <option value="14" {{ $restaurant->max_seating == '14' ? 'selected' : '' }}>14 persons</option>
                                    <option value="15" {{ $restaurant->max_seating == '15' ? 'selected' : '' }}>15 persons</option>
                                    <option value="16" {{ $restaurant->max_seating == '16' ? 'selected' : '' }}>16 persons</option>
                                    <option value="17" {{ $restaurant->max_seating == '17' ? 'selected' : '' }}>17 persons</option>
                                    <option value="18" {{ $restaurant->max_seating == '18' ? 'selected' : '' }}>18 persons</option>
                                    <option value="19" {{ $restaurant->max_seating == '19' ? 'selected' : '' }}>19 persons</option>
                                    <option value="20" {{ $restaurant->max_seating == '20' ? 'selected' : '' }}>20 persons</option>
                                    <option value="larger_party" {{ $restaurant->max_seating == 'larger_party' ? 'selected' : '' }}>larger party</option>
                                </select>
                                <span class="text-danger">{{ $errors->first('max_seating') }}</span>
                            </div>

                            <!-- Offer -->
                            {{-- <div class="col-md-12 mb-3">
                                <label for="offer" class="form-label mb-0">Offer</label>
                                <input type="text" value="{{ old('offer',$restaurant->offer) }}" class="form-control @error('offer') is-invalid @enderror" id="offer" name="offer" placeholder="Current Offer">
                                <span class="text-danger">{{ $errors->first('offer') }}</span>
                            </div> --}}

                            <!-- PayPal -->
                            {{-- <div class="col-md-12 mb-3">
                                    <label for="paypal" class="form-label mb-0">PayPal</label>
                                    <input type="text" value="{{ old('paypal',$restaurant->paypal) }}" class="form-control @error('paypal') is-invalid @enderror" id="paypal" name="paypal" placeholder="PayPal Account">
                            <span class="text-danger">{{ $errors->first('paypal') }}</span>
                        </div> --}}

                        <div class="col-md-12">
                            <div class="d-md-flex d-grid align-items-center gap-3">
                                <button type="submit" class="btn btn-primary px-4">Submit</button>
                            </div>
                        </div>
                </div>
            </div>
        </div>
        </form>
    </div>

</div>


</div>
</div>

</div>
<script>
    function formatUKMobileNumber(phoneNumber) {
        // Remove all non-numeric characters
        phoneNumber = phoneNumber.replace(/\D/g, '');

        // Limit the number of digits to 11 (UK mobile numbers are 11 digits)
        if (phoneNumber.length > 11) {
            phoneNumber = phoneNumber.slice(0, 11); // Slice to 11 digits
        }

        // Check if the phone number has 11 digits and starts with '07' (Mobile number)
        if (phoneNumber.length === 11 && phoneNumber.startsWith('0')) {
            // Format as 07xxx xxxxxx
            return phoneNumber.replace(/^(\d{5})(\d{6})$/, '$1 $2');
        }

        return phoneNumber; // Return the formatted number without error message yet
    }

    function updateContactNumber() {
        const phoneInput = document.getElementById('contact');
        const rawInput = phoneInput.value;

        // Format the phone number as the user types, with a limit of 11 digits
        const formattedNumber = formatUKMobileNumber(rawInput);

        // Update the input field with the formatted number
        phoneInput.value = formattedNumber;

        // Validation: only when the user has typed 11 digits
    }

</script>
<script>
    function formatUKphoneNumber(phoneNumber) {
        // Remove all non-numeric characters
        phoneNumber = phoneNumber.replace(/\D/g, '');

        // Limit the number of digits to 11 (UK mobile numbers are 11 digits)
        if (phoneNumber.length > 11) {
            phoneNumber = phoneNumber.slice(0, 11); // Slice to 11 digits
        }

        // Check if the phone number has 11 digits and starts with '07' (Mobile number)
        if (phoneNumber.length === 11 && phoneNumber.startsWith('0')) {
            // Format as 07xxx xxxxxx
            return phoneNumber.replace(/^(\d{5})(\d{6})$/, '$1 $2');
        }

        return phoneNumber; // Return the formatted number without error message yet
    }

    function updatePhoneNumber() {
        const phoneInput = document.getElementById('phone');
        const rawInput = phoneInput.value;

        // Format the phone number as the user types, with a limit of 11 digits
        const formattedNumber = formatUKphoneNumber(rawInput);

        // Update the input field with the formatted number
        phoneInput.value = formattedNumber;

        // Validation: only when the user has typed 11 digits
    }

</script>
@endsection
