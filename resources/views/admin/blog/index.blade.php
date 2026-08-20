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
                        <li class="breadcrumb-item active" aria-current="page">Blog Category</li>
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
                            <a href="{{ route('admin.blog.create') }}" class="btn btn-primary mb-3">New Blog</a>
                            @if($blogs->count() > 0)
                            <!-- Table for listing social links -->
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th scope="col">#</th>
                                        <th scope="col">Category</th>
                                        <th scope="col">Title</th>
                                        <th scope="col">Image</th>
                                        {{-- <th scope="col">Details</th> --}}
                                        <th scope="col">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($blogs as $blog)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $blog->category->category }}</td>
                                        <td>{{ $blog->title }}</td>
                                        <td><img src="{{ asset('./uploads/admin_images/'.$blog->img) }}" width="100" alt=""></td>
                                        {{-- <td><button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="{{'#modal'.$blog->id }}">View Details</button></td> --}}
                                        <td>
                                            <a href="{{ route('admin.blog.edit', $blog->id) }}" class="btn btn-sm btn-info">Edit</a>
                                            <form action="{{ route('admin.blog.destroy', $blog->id) }}" method="POST" style="display:inline-block;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                            </form>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            <div class="mt-5">
                                {!! $blogs->withQueryString()->links('pagination::bootstrap-5') !!}
                            </div>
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
{{-- @foreach ($blogs as $blog)
<div class="modal fade" id="{{ 'modal' . $blog->id }}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <table class="table">
                    <tbody>
                        <td><p>{!! strip_tags($blog->descp, '<h1><h2><h3><h4><h5><h6><p><ul><ol><li><strong><br><i><em><u>') !!}</p></td>
                    </tbody>
                </table>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
@endforeach --}}
@endsection
