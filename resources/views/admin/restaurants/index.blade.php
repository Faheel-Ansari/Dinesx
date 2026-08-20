@extends('admin.admin_dashboard')
@section('admin')
@php
use App\Models\TimeSlot;
use App\Models\SeatingOption;
@endphp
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
                            <li class="breadcrumb-item active" aria-current="page">Restaurant</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <!--end breadcrumb-->
            <div class="card">
                <div class="card-body">
                    <div class="d-lg-flex align-items-center mb-4 gap-3">
                        <form method="GET" action="{{route('admin.restaurants.search')}}">
                            <div class="d-flex">
                                <div class="col-8">
                                    <input type="search" name="search" class="form-control" placeholder="Search by Restaurant name">
                                </div>
                                <div class="ms-2">
                                    <button type="submit" class="btn btn-success">Search</button>
                                </div>
                                <div class="ms-2">
                                    <a href="{{route('admin.restaurants.index')}}">
                                        <button type="button" class="btn btn-danger">Reset</button>
                                    </a>
                                </div>

                            </div>
                        </form>
                        <div class="ms-auto"><a href="{{ route('admin.restaurants.create') }}" class="btn btn-primary radius-30 mt-2 mt-lg-0"><i class="bx bxs-plus-square"></i>Add
                                Restaurants</a></div>
                    </div>
                    @if ($Restaurants->count() > 0)

                    <div class="table-responsive">
                        <table class="table mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Date</th>
                                    <th>Name</th>
                                    {{-- <th>Email</th> --}}
                                    <th>Cover Image</th>
                                    <th>City</th>
                                    <th>Region</th>
                                    {{-- <th>Structure Image</th> --}}
                                    <th>Tables Mapping</th>
                                    <th>Other Details</th>
                                    @php
                                    $isStatus = true;
                                    @endphp
                                    @foreach ($Restaurants as $rest)
                                    @if($rest->approval == '0' || $rest->approval == '2')
                                    @php
                                    $isStatus = false;
                                    @endphp
                                    @endif
                                    @endforeach
                                    @if($isStatus)
                                    <th>Current Status</th>
                                    @endif
                                    <th>Approval</th>
                                    {{-- <th></th> --}}
                                    <th>Actions</th>
                                </tr>

                            </thead>
                            <tbody>
                                @foreach ($Restaurants as $row)

                                <tr>
                                    <td style="vertical-align: middle">
                                        {{ date('d M Y', strtotime($row->created_at)) }}</td>
                                    <td style="vertical-align: middle">{{ $row->name }}</td>
                                    {{-- <td style="vertical-align: middle">{{ $row->email }}</td> --}}
                                    <td style="vertical-align: middle"><img src="{{ asset('./uploads/restaurant_img/'.$row->main_img) }}" width="100" alt=""></td>
                                    <td style="vertical-align: middle">{{ $row->city }}</td>
                                    <td style="vertical-align: middle">
                                        {{ ($row->region == 'northlondon')? 'North London' : '' }}
                                        {{ ($row->region == 'cityoflondon')? 'City of London' : '' }}
                                        {{ ($row->region == 'northwestlondon')? 'North West London' : '' }}
                                        {{ ($row->region == 'southeastlondon')? 'South East London' : '' }}
                                        {{ ($row->region == 'southwestlondon')? 'South West London' : '' }}
                                        {{ ($row->region == 'westendlondon')? 'West End London' : '' }}
                                    </td>
                                    {{-- <td style="vertical-align: middle;"><a href="{{ route('admin.restaurant.structure.image',$row->id) }}" class="btn btn-primary px-4">View Image</a></td> --}}
                                    @if($row->mapping == 1)
                                    <td style="vertical-align: middle;"><a href="{{ route('admin.table.create',$row->id) }}" class="btn btn-primary px-4">Table Mapping</a></td>
                                    @else
                                    <td style="vertical-align: middle;"><button class="btn btn-primary px-4" disabled>Table Mapping</button></td>
                                    @endif
                                    <td style="vertical-align: middle"><button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="{{'#modal'.$row->id }}">Other Details</button></td>

                                    @if($row->approval == '1')
                                    @if($row->status == '1')
                                    <td style="vertical-align: middle;"><a href="{{ route('admin.restaurants.status',$row->id) }}" class="btn btn-success px-4">Active</a></td>
                                    @else
                                    <td style="vertical-align: middle;"><a href="{{ route('admin.restaurants.status',$row->id) }}" class="btn btn-danger">De-Active</a></td>
                                    @endif
                                    <td style="vertical-align: middle;"><a href="javascript:;" class="btn disabled btn-success px-4">Approved</a></td>
                                    @elseif($row->approval == '2')
                                    <td style="vertical-align: middle;">
                                        <form action="{{ route('admin.restaurants.approval',$row->id) }}">
                                            <input type="hidden" name="approvalinput" value="re-approve">
                                            <button type="submit" class="btn btn-danger">Re-Approve</button>
                                        </form>
                                    </td>
                                    @else
                                    <td style="vertical-align: middle;">
                                        <div class="d-flex gap-3">

                                            <form action="{{ route('admin.restaurants.approval',$row->id) }}">
                                                <input type="hidden" name="approvalinput" value="pending">
                                                <button type="submit" class="btn btn-warning">Approve</button>
                                            </form>
                                            <form action="{{ route('admin.restaurants.approval',$row->id) }}">
                                                <input type="hidden" name="approvalinput" value="reject">
                                                <button type="submit" class="btn btn-danger">Reject</button>
                                            </form>
                                        </div>
                                    </td>
                                    @endif
                                    {{-- <td style="vertical-align: middle">{{ $row->weight_out }}</td> --}}
                                    <td style="vertical-align: middle">
                                        <div class="d-flex order-actions">
                                            <a href="{{ route('admin.restaurants.edit', $row->id) }}" class=""><i class='bx bxs-edit'></i></a>

                                            {{-- <form method="post" action="{{ route('admin.restaurants.destroy', $row->id) }}">
                                            @csrf
                                            {{ method_field('DELETE') }}
                                            <button type="submit" class="ms-2" style="padding: 9px 10px;outline:none;border:none;border-radius:5px;">
                                                <i class='bx bxs-trash'></i>
                                            </button>
                                            </form> --}}
                                        </div>

                                    </td>
                                </tr>

                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-5">
                        {!! $Restaurants->withQueryString()->links('pagination::bootstrap-5') !!}
                    </div>
                    @else
                    <div class="alert alert-danger">No record found</div>
                    @endif

                </div>


            </div>
        </div>
    </div>
</div>
@foreach ($Restaurants as $rest)
<!-- Modal -->
@php
$restTimes = TimeSlot::where('rest_id',$rest->id)->get();
$restOptions = SeatingOption::where('rest_id',$rest->id)->get();

@endphp
<div class="modal fade" id="{{ 'modal' . $rest->id }}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <table class="table">
                    <tbody>
                        <tr>
                            <td class="text-dark">Business Address :</td>
                            <td>{{ isset($rest->b_address) ? $rest->b_address : '--' }}</td>
                        </tr>
                        <tr>
                            <td class="text-dark">Contact :</td>
                            <td>{{ isset($rest->contact) ? $rest->contact : '--' }}</td>
                        </tr>
                        <tr>
                            <td class="text-dark">URL :</td>
                            <td>{!! isset($rest->contact) ? '<a href="' . $rest->url . '" target="_blank">' . $rest->url . '</a>' : '--' !!}</td>
                        </tr>
                        <tr>
                            <td class="text-dark">License Number :</td>
                            <td>{{ isset($rest->license_no) ? $rest->license_no : '--' }}</td>
                        </tr>
                        {{-- <tr>
                            <td class="text-dark">Paypal :</td>
                            <td>{{ isset($rest->paypal) ? $rest->paypal : '--' }}</td>
                        </tr> --}}
                        <tr>
                            <td class="text-dark">Max Seating :</td>
                            <td>{{ isset($rest->max_seating) ? $rest->max_seating.' Persons' : '--' }}</td>
                        </tr>
                        {{-- <tr>
                            <td class="text-dark">Offer :</td>
                            <td>{{ isset($rest->offer) ? $rest->offer : '--' }}</td>
                        </tr> --}}
                        {{-- @foreach ($restOptions as $option)
                        @if($option->id == $rest->id)

                        <tr>
                            <td class="text-dark">Seating Option :</td>
                            <td>{{ isset($option->seating_option) ? $option->seating_option : '--' }}</td>
                        </tr>
                        @endif
                        @endforeach --}}
                        @foreach ($restTimes as $time)
                        <tr>
                            <td class="text-dark">Timing :</td>
                            <td>{{ isset($time->time_slot) ? $time->time_slot : '--' }}</td>
                        </tr>
                        @endforeach
                        <tr>
                            <td class="text-dark">More Option :</td>
                            @if(isset($rest->more_option_1))
                            <td>{{ isset($rest->more_option_1) ? $rest->more_option_1 : '--' }}</td>
                            @endif
                        </tr>
                        @if (isset($rest->more_option_2))
                        <tr>
                            <td class="text-dark"></td>
                            <td>{{ isset($rest->more_option_2) ? $rest->more_option_2 : '--' }}</td>
                        </tr>
                        @endif
                        @if (isset($rest->more_option_3))
                        <tr>
                            <td class="text-dark"></td>
                            <td>{{ isset($rest->more_option_3) ? $rest->more_option_3 : '--' }}</td>
                        </tr>
                        @endif
                        @if (isset($rest->more_option_4))
                        <tr>
                            <td class="text-dark"></td>
                            <td>{{ isset($rest->more_option_4) ? $rest->more_option_4 : '--' }}</td>
                        </tr>
                        @endif
                        @if (isset($rest->more_option_5))
                        <tr>
                            <td class="text-dark"></td>
                            <td>{{ isset($rest->more_option_5) ? $rest->more_option_5 : '--' }}</td>
                        </tr>
                        @endif
                        <tr>
                            <td class="text-dark">Cuisine Option :</td>
                            @if(isset($rest->cuisine_option_1))
                            <td>{{ isset($rest->cuisine_option_1) ? $rest->cuisine_option_1 : '--' }}</td>
                            @endif
                        </tr>
                        @if (isset($rest->cuisine_option_2))
                        <tr>
                            <td class="text-dark"></td>
                            <td>{{ isset($rest->cuisine_option_2) ? $rest->cuisine_option_2 : '--' }}</td>
                        </tr>
                        @endif
                        @if (isset($rest->cuisine_option_3))
                        <tr>
                            <td class="text-dark"></td>
                            <td>{{ isset($rest->cuisine_option_3) ? $rest->cuisine_option_3 : '--' }}</td>
                        </tr>
                        @endif
                        @if (isset($rest->cuisine_option_4))
                        <tr>
                            <td class="text-dark"></td>
                            <td>{{ isset($rest->cuisine_option_4) ? $rest->cuisine_option_4 : '--' }}</td>
                        </tr>
                        @endif
                        @if (isset($rest->cuisine_option_5))
                        <tr>
                            <td class="text-dark"></td>
                            <td>{{ isset($rest->cuisine_option_5) ? $rest->cuisine_option_5 : '--' }}</td>
                        </tr>
                        @endif
                        @if (isset($rest->cuisine_option_6))
                        <tr>
                            <td class="text-dark"></td>
                            <td>{{ isset($rest->cuisine_option_6) ? $rest->cuisine_option_6 : '--' }}</td>
                        </tr>
                        @endif
                        @if (isset($rest->cuisine_option_7))
                        <tr>
                            <td class="text-dark"></td>
                            <td>{{ isset($rest->cuisine_option_7) ? $rest->cuisine_option_7 : '--' }}</td>
                        </tr>
                        @endif
                        @if (isset($rest->cuisine_option_8))
                        <tr>
                            <td class="text-dark"></td>
                            <td>{{ isset($rest->cuisine_option_8) ? $rest->cuisine_option_8 : '--' }}</td>
                        </tr>
                        @endif
                        @if (isset($rest->cuisine_option_9))
                        <tr>
                            <td class="text-dark"></td>
                            <td>{{ isset($rest->cuisine_option_9) ? $rest->cuisine_option_9 : '--' }}</td>
                        </tr>
                        @endif
                        @if (isset($rest->cuisine_option_10))
                        <tr>
                            <td class="text-dark"></td>
                            <td>{{ isset($rest->cuisine_option_10) ? $rest->cuisine_option_10 : '--' }}</td>
                        </tr>
                        @endif
                        @if (isset($rest->cuisine_option_11))
                        <tr>
                            <td class="text-dark"></td>
                            <td>{{ isset($rest->cuisine_option_11) ? $rest->cuisine_option_11 : '--' }}</td>
                        </tr>
                        @endif
                        @if (isset($rest->cuisine_option_12))
                        <tr>
                            <td class="text-dark"></td>
                            <td>{{ isset($rest->cuisine_option_12) ? $rest->cuisine_option_12 : '--' }}</td>
                        </tr>
                        @endif
                        @if (isset($rest->cuisine_option_13))
                        <tr>
                            <td class="text-dark"></td>
                            <td>{{ isset($rest->cuisine_option_13) ? $rest->cuisine_option_13 : '--' }}</td>
                        </tr>
                        @endif
                        @if (isset($rest->cuisine_option_14))
                        <tr>
                            <td class="text-dark"></td>
                            <td>{{ isset($rest->cuisine_option_14) ? $rest->cuisine_option_14 : '--' }}</td>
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
@endforeach
<!--end page wrapper -->
@endsection
