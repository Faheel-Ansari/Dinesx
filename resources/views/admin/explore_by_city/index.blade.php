@extends('admin.admin_dashboard')
@section('admin')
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
                                <li class="breadcrumb-item active" aria-current="page">Explore by City Widgets</li>
                            </ol>
                        </nav>
                    </div>
                </div>
                <!--end breadcrumb-->
                <div class="card">
                    <div class="card-body">
                        <div class="d-lg-flex align-items-center mb-4 gap-3">
                            <div class="ms-auto"><a href="{{ route('admin.explore.city.create') }}" class="btn btn-primary radius-30 mt-2 mt-lg-0"><i class="bx bxs-plus-square"></i>Add City Widgets</a></div>
                        </div>
                        @if ($cities_widgets->count() > 0)
                            <div class="table-responsive">
                                <table class="table mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Date</th>
                                            <th>City Name</th>
                                            <th>Actions</th>
                                        </tr>

                                    </thead>
                                    <tbody>
                                        @foreach ($cities_widgets as $city)
                                            <tr>
                                                <td style="vertical-align: middle">
                                                    {{ date('d M Y', strtotime($city->created_at)) }}</td>
                                                <td style="vertical-align: middle">{{ $city->city_name }}</td>
                                                <td style="vertical-align: middle">
                                                    <div class="d-flex order-actions">
                                                        <a href="{{ route('admin.explore.city.edit', $city->id) }}"
                                                            class=""><i class='bx bxs-edit'></i></a>

                                                        <form method="post"
                                                            action="{{ route('admin.explore.city.destroy', $city->id) }}">
                                                            @csrf
                                                            {{ method_field('DELETE') }}
                                                            <button type="submit" class="ms-2"
                                                                style="padding: 9px 10px;outline:none;border:none;border-radius:5px;">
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
                                {!! $cities_widgets->withQueryString()->links('pagination::bootstrap-5') !!}
                            </div>
                        @else
                            <div class="alert alert-danger">No city found</div>
                        @endif

                    </div>


                </div>
            </div>
        </div>
    </div>
    <!--end page wrapper -->
@endsection
