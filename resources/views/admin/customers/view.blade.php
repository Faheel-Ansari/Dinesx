@extends('admin.admin_dashboard')
@section('admin')
@php
use App\Models\TimeSlot;
use App\Models\SeatingOption;
use App\Models\Booking;
use App\Models\Restaurant;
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
                            <li class="breadcrumb-item active" aria-current="page">Customers</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <!--end breadcrumb-->
            <div class="card">
                <div class="card-body">
                    <div class="d-lg-flex align-items-center mb-4 gap-3">
                        <form method="GET" action="{{route('admin.customers.search')}}">
                            <div class="d-flex">
                                <div class="col-8">
                                    <input type="search" name="search" class="form-control" placeholder="Search by name, email" value="{{$query}}">
                                </div>
                                <div class="ms-2">
                                    <button type="submit" class="btn btn-success">Search</button>
                                </div>
                                <div class="ms-2">
                                    <a href="{{route('admin.customers.index')}}">
                                        <button type="button" class="btn btn-danger">Reset</button>
                                    </a>
                                </div>

                            </div>
                        </form>
                    </div>
                    @if ($customers->count() > 0)
                    <div class="table-responsive">
                        <table class="table mb-0">
                            <thead class="table-light text-center">
                                <tr>
                                    <th>Profile</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Restaurants</th>
                                    <th>Total Bookings</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody class="text-center">
                                @foreach ($customers as $row)
                                @php
                                $visit_rest = Booking::where('user_id', $row->id)->pluck('rest_id');
                                $total_bookings = Booking::where('user_id', $row->id)->count();
                                // Get distinct restaurant count
                                $visit_rest_count = Restaurant::whereIn('id', $visit_rest)->distinct()->count('id');
                                @endphp
                                <tr>
                                    <td style="vertical-align: middle">
                                        <div class="d-flex justify-content-center" style="overflow: hidden;">
                                            <img src="{{ !empty($row->photo) ? url('/uploads/user_img/' . $row->photo) : url('/uploads/no_profile.jpg') }}" class="rounded-circle" width="80" alt="User Profile Image">
                                        </div>
                                    </td>
                                    <td style="vertical-align: middle">{{ $row->name }}</td>
                                    <td style="vertical-align: middle">{{ $row->email }}</td>
                                    <td style="vertical-align: middle">{{ $visit_rest_count }}</td>
                                    <td style="vertical-align: middle">{{ $total_bookings }}</td>
                                    @if($row->status == '1')
                                    <td style="vertical-align: middle;"><a href="{{ route('admin.customers.status',$row->id) }}" class="btn btn-success px-4">Active</a></td>
                                    @else
                                    <td style="vertical-align: middle;"><a href="{{ route('admin.customers.status',$row->id) }}" class="btn btn-danger">De-active</a></td>
                                    @endif
                                </tr>

                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    {{-- <div class="mt-5">
                        {!! $customers->withQueryString()->links('pagination::bootstrap-5') !!}
                    </div> --}}
                    @else
                    <div class="alert alert-danger">No record found</div>
                    @endif

                </div>


            </div>
        </div>
    </div>
</div>
<!--end page wrapper -->
@endsection
