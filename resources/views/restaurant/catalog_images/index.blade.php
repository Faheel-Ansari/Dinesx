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
                    @elseif ($catalog_images != null && $catalog_images->count() > 0)
                    <div class="table-responsive">
                        <table class="table mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Date</th>
                                    <th>Catalog Image</th>
                                    {{-- <th>Catalog Image 2</th>
                                    <th>Catalog Image 3</th>
                                    <th>Catalog Image 4</th>
                                    <th>Catalog Image 5</th> --}}
                                    <th>Actions</th>
                                </tr>

                            </thead>
                            <tbody>
                                @foreach($catalog_images as $catalog_image)
                                <tr>
                                    <td style="vertical-align: middle">{{ $catalog_image->created_at }}</td>
                                    <td style="vertical-align: middle"><img src="{{ asset('./uploads/restaurant_img/'.$catalog_image->catalog_img) }}" width="120" alt=""></td>
                                    {{-- <td style="vertical-align: middle"><img src="{{ asset('./uploads/restaurant_img/'.$catalog_image->catalog_img_2) }}" width="120" alt=""></td>
                                    <td style="vertical-align: middle"><img src="{{ asset('./uploads/restaurant_img/'.$catalog_image->catalog_img_3) }}" width="120" alt=""></td>
                                    <td style="vertical-align: middle"><img src="{{ asset('./uploads/restaurant_img/'.$catalog_image->catalog_img_4) }}" width="120" alt=""></td>
                                    <td style="vertical-align: middle"><img src="{{ asset('./uploads/restaurant_img/'.$catalog_image->catalog_img_5) }}" width="120" alt=""></td> --}}
                                    <td style="vertical-align: middle">
                                        <div class="d-flex order-actions">
                                            <a href="{{ route('catalog.image.edit', $catalog_image->id) }}" class=""><i class='bx bxs-edit'></i></a>
                                            <form method="post" action="{{ route('catalog.image.destroy', $catalog_image->id) }}">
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
                        {{-- {!! $restaurant->withQueryString()->links('pagination::bootstrap-5') !!} --}}
                    </div>
                    @else
                    <div class="alert d-flex alert-danger">No Images found
                        <div class="ms-auto"><a href="{{ route('catalog.image.create') }}" class="btn btn-primary radius-30 mt-2 mt-lg-0"><i class="bx bxs-plus-square"></i>Add Catalog Images</a></div>
                    </div>
                    @endif
                </div>


            </div>
        </div>
    </div>
</div>
<!--end page wrapper -->
@endsection
