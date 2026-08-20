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
                <div class="breadcrumb-title pe-3">Restaurant</div>
                <div class="ps-3">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0 p-0">
                            <li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-home-alt"></i></a>
                            </li>
                            <li class="breadcrumb-item active" aria-current="page">Seating Option</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <!--end breadcrumb-->
            <div class="card">
                <div class="card-body">
                    @if($restaurant == NULL)
                    <div class="alert d-flex alert-warning">
                        <p> Please add your details first</p>
                        <div class="ms-auto"><a href="{{ route('restaurants.create') }}" class="btn btn-primary radius-30 mt-2 mt-lg-0">
                                <i class="bx bxs-plus-square"></i>Add Restaurant details</a>
                        </div>
                    </div>
                    @else

                    @if ($seating_options->count() > 0)
                    <div class="d-lg-flex align-items-center mb-4 gap-3">
                        <div class="ms-auto"><a href="{{ route('seating.create') }}" class="btn btn-primary radius-30 mt-2 mt-lg-0"><i class="bx bxs-plus-square"></i>Add Seating Option</a></div>
                    </div>
                    <div class="table-responsive">
                        <table class="table mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Restaurant Name</th>
                                    <th>Seating Option</th>
                                    <th>Price</th>
                                    <th>Actions</th>
                                </tr>

                            </thead>
                            <tbody>
                                @foreach ($seating_options as $option)
                                <tr>
                                    <td style="vertical-align: middle">{{ $option->rest_name }}</td>
                                    <td style="vertical-align: middle">{{ $option->seating_option }}</td>
                                    <td style="vertical-align: middle">${{ $option->price }}</td>
                                    <td style="vertical-align: middle">
                                        <div class="d-flex order-actions">
                                            <a href="{{ route('seating.edit', $option->id) }}" class=""><i class='bx bxs-edit'></i></a>

                                            <form method="post" action="{{ route('seating.destroy', $option->id) }}">
                                                @csrf
                                                {{ method_field('DELETE') }}
                                                <button type="submit" class="ms-2" style="padding: 9px 10px;outline:none;border:none;border-radius:5px;">
                                                    <i class='bx bxs-trash'></i>
                                                </button>
                                            </form>
                                        </div>

                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-5">
                        {{-- {!! $timeSlots->withQueryString()->links('pagination::bootstrap-5') !!} --}}
                    </div>
                    @else
                    <div class="alert alert-danger">No option found</div>
                    <div class="ms-auto"><a href="{{ route('seating.create') }}" class="btn btn-primary radius-30 mt-2 mt-lg-0"><i class="bx bxs-plus-square"></i>Add Seating Option</a></div>
                    @endif
                    @endif
                </div>


            </div>
        </div>
    </div>
</div>
<!--end page wrapper -->
@endsection
