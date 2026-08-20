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
                            <li class="breadcrumb-item active" aria-current="page">Main Web Image</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <!--end breadcrumb-->
            <div class="card">
                <div class="card-body">
                    <div class="d-lg-flex align-items-center mb-4 gap-3">
                        {{-- <form method="GET" action="{{ route('admin.main.image.search') }}">
                        <div class="d-lg-flex">
                            <div class="col-8">
                                <input type="search" name="search" class="form-control" placeholder="Search By Name">
                            </div>
                            <div class="ms-2">
                                <button type="submit" class="btn btn-success">Search</button>
                            </div>
                            <div class="ms-2">
                                <a href="{{ route('admin.cuisine.index') }}">
                                    <button type="button" class="btn btn-danger">Reset</button>
                                </a>
                            </div>
                        </div>
                        </form> --}}
                        @if($main_img != null)
                        <div class="ms-auto"><a href="{{ route('admin.main.image.edit',$main_img->id) }}" class="btn btn-primary radius-30 mt-2 mt-lg-0"><i class="bx bxs-plus-square"></i>Edit Main Image</a></div>
                        @else
                        <div class="ms-auto"><a href="{{ route('admin.main.image.create') }}" class="btn btn-primary radius-30 mt-2 mt-lg-0"><i class="bx bxs-plus-square"></i>Add Main Image</a></div>
                        @endif
                    </div>
                    @if ($main_img != null)
                    <div class="table-responsive">
                        <table class="table mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Date</th>
                                    <th>Main Image</th>
                                    <th>Actions</th>
                                </tr>

                            </thead>
                            <tbody>

                                <tr>
                                    <td style="vertical-align: middle">
                                        {{ date('d M Y', strtotime($main_img->created_at)) }}</td>
                                    <td style="vertical-align: middle"><img width="30%" src="{{ asset('uploads/admin_images/'.$main_img->main_web_img) }}" alt=""></td>
                                    <td style="vertical-align: middle">
                                        <div class="d-flex order-actions">
                                            <a href="{{ route('admin.main.image.edit', $main_img->id) }}" class=""><i class='bx bxs-edit'></i></a>

                                            <form method="post" action="{{ route('admin.main.image.destroy', $main_img->id) }}">
                                                @csrf
                                                {{ method_field('DELETE') }}
                                                <button type="submit" class="ms-2" style="padding: 9px 10px;outline:none;border:none;border-radius:5px;">
                                                    <i class='bx bxs-trash'></i>
                                                </button>
                                            </form>
                                        </div>

                                    </td>
                                </tr>

                            </tbody>
                        </table>
                    </div>
                    @else
                    <div class="alert alert-danger">No Image found</div>
                    @endif

                </div>


            </div>
        </div>
    </div>
</div>
<!--end page wrapper -->
@endsection
