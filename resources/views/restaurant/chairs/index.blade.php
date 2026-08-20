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
                            <li class="breadcrumb-item active" aria-current="page">Chairs</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <!--end breadcrumb-->
            <div class="card">
                <div class="card-body">
                    @if ($restaurant == null)
                    <div class="alert d-flex alert-warning">
                        <p> Please add your details first</p>
                        <div class="ms-auto"><a href="{{ route('restaurants.create') }}" class="btn btn-primary radius-30 mt-2 mt-lg-0">
                                <i class="bx bxs-plus-square"></i>Add Restaurant details</a>
                        </div>
                    </div>
                    @elseif($tables->count() == 0)
                    <div class="alert d-flex alert-warning">
                        <p> Please add table first</p>
                        <div class="ms-auto"><a href="{{ route('table.create') }}" class="btn btn-primary radius-30 mt-2 mt-lg-0">
                                <i class="bx bxs-plus-square"></i>Add Table</a>
                        </div>
                    </div>

                    @elseif ($chairs->count() > 0)
                    <div class="d-lg-flex align-items-center mb-4 gap-3">
                        <form method="GET" action="{{ route('chair.search') }}">
                            <div class="d-lg-flex">
                                <div class="col-8">
                                    <input type="search" name="search" class="form-control" placeholder="Search By Name">
                                </div>
                                <div class="ms-2">
                                    <button type="submit" class="btn btn-success">Search</button>
                                </div>
                                <div class="ms-2">
                                    <a href="{{ route('chair.index') }}">
                                        <button type="button" class="btn btn-danger">Reset</button>
                                    </a>
                                </div>
                            </div>
                        </form>
                        <div class="ms-auto"><a href="{{ route('chair.create') }}" class="btn btn-primary radius-30 mt-2 mt-lg-0"><i class="bx bxs-plus-square"></i>Add Chair</a></div>
                    </div>
                    <div class="table-responsive">
                        <table class="table mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Date</th>
                                    <th>Table Name</th>
                                    <th>Table Type</th>
                                    <th>Table Category</th>
                                    <th>Table Status</th>
                                    <th>No. of Chairs</th>
                                    <th>Actions</th>
                                </tr>

                            </thead>
                            <tbody>
                                @foreach ($chairs as $chair)
                                <tr>
                                    <td style="vertical-align: middle">{{ $chair->created_at }}</td>
                                    <td style="vertical-align: middle">{{ $chair->table_name }}</td>
                                    <td style="vertical-align: middle">{{ $chair->table_type }}</td>
                                    <td style="vertical-align: middle">{{ $chair->table_category }}</td>
                                    <td style="vertical-align: middle">{{ $chair->table_status }}</td>
                                    <td style="vertical-align: middle">{{ $chair->no_chairs }}</td>
                                    <td style="vertical-align: middle">
                                        <div class="d-flex order-actions">
                                            <a href="{{ route('chair.edit', $chair->id) }}" class=""><i class='bx bxs-edit'></i></a>

                                            <form method="post" action="{{ route('chair.destroy', $chair->id) }}">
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
                        {!! $chairs->withQueryString()->links('pagination::bootstrap-5') !!}
                    </div>
                    @else
                    <div class="alert alert-danger d-lg-flex align-items-center mb-4 gap-3">No chairs found <div class="ms-auto"><a href="{{ route('chair.create') }}" class="btn btn-primary radius-30 mt-2 mt-lg-0"><i class="bx bxs-plus-square"></i>Add Chair</a></div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
    <!--end page wrapper -->
    @endsection
