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
                        <li class="breadcrumb-item active" aria-current="page">Social Links</li>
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
                            <h5 class="mb-4">Social Links</h5>

                            <!-- Add New Button -->
                            <a href="{{ route('admin.sociallinks.add') }}" class="btn btn-primary mb-3">Add New Social Link</a>
                            @if($Sociallinks->count() > 0)
                            <!-- Table for listing social links -->
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th scope="col">#</th>
                                        <th scope="col">Name</th>
                                        <th scope="col">URL</th>
                                        <th scope="col">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($Sociallinks as $socialLink)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $socialLink->real_name }}</td>  <!-- Corrected the column name to 'name' -->
                                        <td><a href="{{ $socialLink->url }}" target="_blank">{{ $socialLink->url }}</a></td>
                                        <td>
                                            <a href="{{ route('admin.sociallinks.edit', $socialLink->id) }}" class="btn btn-sm btn-info">Edit</a>
                                            <form action="{{ route('admin.sociallinks.destroy', $socialLink->id) }}" method="POST" style="display:inline-block;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                            </form>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>

                            @else
                            <div class="alert alert-danger">No link found</div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


@endsection
