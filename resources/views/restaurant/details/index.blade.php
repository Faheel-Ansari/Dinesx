@extends('restaurant.restaurant_dashboard')
@section('restaurant')
<!--start page wrapper -->
<div class="page-wrapper">
    <div class="page-content">
        <!--breadcrumb-->
        <div class="card-body">
            @if (session('success'))
            <div id="success-message" class="alert alert-success">
                {{ session('success') }}
            </div>

            <script>
                setTimeout(function() {
                    document.getElementById('success-message').style.display = 'none';
                }, 5000); // Hide after 5 seconds

            </script>
            @endif
            <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
                <div class="breadcrumb-title pe-3">Admin</div>
                <div class="ps-3">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0 p-0">
                            <li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-home-alt"></i></a>
                            </li>
                            <li class="breadcrumb-item active" aria-current="page">Resturent</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <!--end breadcrumb-->
            <div class="card">
                <div class="card-body">
                    <div class="d-lg-flex align-items-center mb-4 gap-3">
                        {{-- <form method="GET" action="{{ route('restaurants.search') }}">
                        <div class="d-lg-flex">
                            <div class="col-8">
                                <input type="search" name="search" class="form-control" placeholder="Search By Name">
                            </div>
                            <div class="ms-2">
                                <button type="submit" class="btn btn-success">Search</button>
                            </div>
                            <div class="ms-2">
                                <a href="{{ route('restaurants.index') }}">
                                    <button type="button" class="btn btn-danger">Reset</button>
                                </a>
                            </div>
                        </div>
                        </form> --}}


                        @if($Restaurants->approval == '1')
                        @if (!$Restaurants == $id)
                        <div class="ms-auto"><a href="{{ route('restaurants.create') }}" class="btn btn-primary radius-30 mt-2 mt-lg-0"><i class="bx bxs-plus-square"></i>Add Details</a></div>
                        @else
                        <div class="ms-auto"><a href="{{ route('restaurants.edit',$Restaurants->id) }}" class="btn btn-primary radius-30 mt-2 mt-lg-0"><i class="bx bxs-plus-square"></i>Edit Details</a></div>
                        @endif
                        @endif
                    </div>
                    @if (!$Restaurants == null)
                    <div class="table-responsive">
                        <table class="table mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Name</th>
                                    {{-- <th>Email</th> --}}
                                    <th>City</th>
                                    <th>Main Image</th>
                                    <th>Address</th>
                                    <th>Region</th>
                                    <th>Contact</th>
                                    <th>Max Seating</th>
                                    <th>Url</th>
                                    <th>Licence</th>
                                    <th>Other Details</th>
                                    <th>Approval</th>
                                    {{-- <th>Offer</th>
                                    <th>Paypal</th> --}}
                                </tr>

                            </thead>
                            <tbody>

                                <tr>
                                    <td style="vertical-align: middle">{{ $Restaurants->name }}</td>
                                    {{-- <td style="vertical-align: middle">{{ $Restaurants->email }}</td> --}}
                                    <td style="vertical-align: middle">{{ $Restaurants->city }}</td>
                                    <td style="vertical-align: middle; width: 8%;" class=" p-0"><img src="{{ asset('./uploads/restaurant_img/'.$Restaurants->main_img) }}" width="100%" alt=""></td>
                                    <td style="vertical-align: middle">{{ $Restaurants->b_address }}</td>
                                    <td style="vertical-align: middle">
                                        {{ ($Restaurants->region == 'northlondon')? 'North London' : '' }}
                                        {{ ($Restaurants->region == 'cityoflondon')? 'City of London' : '' }}
                                        {{ ($Restaurants->region == 'northwestlondon')? 'North West London' : '' }}
                                        {{ ($Restaurants->region == 'southeastlondon')? 'South East London' : '' }}
                                        {{ ($Restaurants->region == 'southwestlondon')? 'South West London' : '' }}
                                        {{ ($Restaurants->region == 'westendlondon')? 'West End London' : '' }}
                                    </td>
                                    <td style="vertical-align: middle">{{ $Restaurants->contact }}</td>
                                    <td style="vertical-align: middle">{{ $Restaurants->max_seating }}</td>
                                    {{-- <td style="vertical-align: middle">{{ $Restaurants->dpt_name }}</td> --}}
                                    <td style="vertical-align: middle">{{ $Restaurants->url }}</td>
                                    {{-- <td style="vertical-align: middle">{{ $Restaurants->qty_out }}</td> --}}
                                    {{-- <td style="vertical-align: middle">{{ $Restaurants->balance }}</td> --}}
                                    <td style="vertical-align: middle">{{ $Restaurants->license_no }}</td>
                                    <td style="vertical-align: middle"><button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="{{'#modal'.$Restaurants->id }}">Other Details</button></td>
                                    @if($Restaurants->approval == 1)
                                    <td style="vertical-align: middle"><button disabled="disabled" class="btn btn-square btn-success">Approved</button></td>
                                    @elseif($Restaurants->approval == 2)
                                    <td style="vertical-align: middle"><button disabled="disabled" class="btn btn-square btn-danger">Rejected</button></td>
                                    @else
                                    <td style="vertical-align: middle"><button disabled="disabled" class="btn btn-square btn-warning">Pending</button></td>
                                    @endif
                                    {{-- <td style="vertical-align: middle">{{ $Restaurants->offer }}</td> --}}
                                    {{-- <td style="vertical-align: middle">{{ $Restaurants->weight_out }}</td> --}}
                                    {{-- <td style="vertical-align: middle">{{ $Restaurants->paypal }}</td> --}}
                                    {{-- @if($Restaurants->approval == 1)
                                    <td style="vertical-align: middle">
                                        <div class="d-flex order-actions">
                                            <a href="{{ route('restaurants.edit', $Restaurants->id) }}" class=""><i class='bx bxs-edit'></i></a>

                                    <form method="post" action="{{ route('restaurants.destroy', $Restaurants->id) }}">
                                        @csrf
                                        {{ method_field('DELETE') }}
                                        <button type="submit" class="ms-2" style="padding: 9px 10px;outline:none;border:none;border-radius:5px;">
                                            <i class='bx bxs-trash'></i>
                                        </button>
                                    </form>
                    </div>
                    </td>
                    @endif --}}
                    </tr>

                    </tbody>
                    </table>
                </div>

                @else
                <div class="alert alert-warning">Please add your Restaurant details</div>
                @endif

            </div>


        </div>
    </div>
</div>
</div>
<div class="modal fade" id="{{ 'modal' . $Restaurants->id }}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <table class="table">
                    <tbody>
                        <tr>
                            <td class="text-dark">More Option :</td>
                            @if(isset($Restaurants->more_option_1))
                            <td>{{ isset($Restaurants->more_option_1) ? $Restaurants->more_option_1 : '--' }}</td>
                            @endif
                        </tr>
                        @if (isset($Restaurants->more_option_2))
                        <tr>
                            <td class="text-dark"></td>
                            <td>{{ isset($Restaurants->more_option_2) ? $Restaurants->more_option_2 : '--' }}</td>
                        </tr>
                        @endif
                        @if (isset($Restaurants->more_option_3))
                        <tr>
                            <td class="text-dark"></td>
                            <td>{{ isset($Restaurants->more_option_3) ? $Restaurants->more_option_3 : '--' }}</td>
                        </tr>
                        @endif
                        @if (isset($Restaurants->more_option_4))
                        <tr>
                            <td class="text-dark"></td>
                            <td>{{ isset($Restaurants->more_option_4) ? $Restaurants->more_option_4 : '--' }}</td>
                        </tr>
                        @endif
                        @if (isset($Restaurants->more_option_5))
                        <tr>
                            <td class="text-dark"></td>
                            <td>{{ isset($Restaurants->more_option_5) ? $Restaurants->more_option_5 : '--' }}</td>
                        </tr>
                        @endif
                        <tr>
                            <td class="text-dark">Cuisine Option :</td>
                            @if(isset($Restaurants->cuisine_option_1))
                            <td>{{ isset($Restaurants->cuisine_option_1) ? $Restaurants->cuisine_option_1 : '--' }}</td>
                            @endif
                        </tr>
                        @if (isset($Restaurants->cuisine_option_2))
                        <tr>
                            <td class="text-dark"></td>
                            <td>{{ isset($Restaurants->cuisine_option_2) ? $Restaurants->cuisine_option_2 : '--' }}</td>
                        </tr>
                        @endif
                        @if (isset($Restaurants->cuisine_option_3))
                        <tr>
                            <td class="text-dark"></td>
                            <td>{{ isset($Restaurants->cuisine_option_3) ? $Restaurants->cuisine_option_3 : '--' }}</td>
                        </tr>
                        @endif
                        @if (isset($Restaurants->cuisine_option_4))
                        <tr>
                            <td class="text-dark"></td>
                            <td>{{ isset($Restaurants->cuisine_option_4) ? $Restaurants->cuisine_option_4 : '--' }}</td>
                        </tr>
                        @endif
                        @if (isset($Restaurants->cuisine_option_5))
                        <tr>
                            <td class="text-dark"></td>
                            <td>{{ isset($Restaurants->cuisine_option_5) ? $Restaurants->cuisine_option_5 : '--' }}</td>
                        </tr>
                        @endif
                        @if (isset($Restaurants->cuisine_option_6))
                        <tr>
                            <td class="text-dark"></td>
                            <td>{{ isset($Restaurants->cuisine_option_6) ? $Restaurants->cuisine_option_6 : '--' }}</td>
                        </tr>
                        @endif
                        @if (isset($Restaurants->cuisine_option_7))
                        <tr>
                            <td class="text-dark"></td>
                            <td>{{ isset($Restaurants->cuisine_option_7) ? $Restaurants->cuisine_option_7 : '--' }}</td>
                        </tr>
                        @endif
                        @if (isset($Restaurants->cuisine_option_8))
                        <tr>
                            <td class="text-dark"></td>
                            <td>{{ isset($Restaurants->cuisine_option_8) ? $Restaurants->cuisine_option_8 : '--' }}</td>
                        </tr>
                        @endif
                        @if (isset($Restaurants->cuisine_option_9))
                        <tr>
                            <td class="text-dark"></td>
                            <td>{{ isset($Restaurants->cuisine_option_9) ? $Restaurants->cuisine_option_9 : '--' }}</td>
                        </tr>
                        @endif
                        @if (isset($Restaurants->cuisine_option_10))
                        <tr>
                            <td class="text-dark"></td>
                            <td>{{ isset($Restaurants->cuisine_option_10) ? $Restaurants->cuisine_option_10 : '--' }}</td>
                        </tr>
                        @endif
                        @if (isset($Restaurants->cuisine_option_11))
                        <tr>
                            <td class="text-dark"></td>
                            <td>{{ isset($Restaurants->cuisine_option_11) ? $Restaurants->cuisine_option_11 : '--' }}</td>
                        </tr>
                        @endif
                        @if (isset($Restaurants->cuisine_option_12))
                        <tr>
                            <td class="text-dark"></td>
                            <td>{{ isset($Restaurants->cuisine_option_12) ? $Restaurants->cuisine_option_12 : '--' }}</td>
                        </tr>
                        @endif
                        @if (isset($Restaurants->cuisine_option_13))
                        <tr>
                            <td class="text-dark"></td>
                            <td>{{ isset($Restaurants->cuisine_option_13) ? $Restaurants->cuisine_option_13 : '--' }}</td>
                        </tr>
                        @endif
                        @if (isset($Restaurants->cuisine_option_14))
                        <tr>
                            <td class="text-dark"></td>
                            <td>{{ isset($Restaurants->cuisine_option_14) ? $Restaurants->cuisine_option_14 : '--' }}</td>
                        </tr>
                        @endif
                    </tbody>
                </table>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
<!--end page wrapper -->
@endsection
