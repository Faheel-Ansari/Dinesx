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
                        <li class="breadcrumb-item active" aria-current="page">Blog Main Page</li>
                    </ol>
                </nav>
            </div>
        </div>
        <!--end breadcrumb-->
        <div class="row mt-2">
            <div class="col-lg-12">
                <div class="border border-1 p-4 rounded">
                    <div class="card">
                        <div class="card-body p-4">
                            <!-- Table for listing social links -->
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th scope="col">Heading</th>
                                        <th scope="col">Title</th>
                                        <th scope="col">Image</th>
                                        <th scope="col">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>{{ $data->heading }}</td>
                                        <td>{{ $data->title }}</td>
                                        <td><img src="{{ asset('./uploads/admin_images/'.$data->image) }}" width="100" alt=""></td>
                                        <td><a href="{{ route('admin.blog.main.page.edit', $data->id) }}" class="btn btn-sm btn-info">Edit</a></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
