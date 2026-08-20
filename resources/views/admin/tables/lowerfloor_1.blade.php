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
                        <li class="breadcrumb-item"><a href="{{route('admin.dashboard')}}"><i class="bx bx-home-alt"></i></a></li>
                        <li class="breadcrumb-item"><a href="{{route('admin.table.create',$restaurant->id)}}">Table Mapping</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Lower Floor</li>
                    </ol>
                </nav>
            </div>
        </div>
        <!--end breadcrumb-->
        <div class="row">
            <div class="col-lg-12">
                <div class="border border-3 p-4 rounded">
                    <div class="card">
                        <div class="card-body p-4">
                            <div class="row d-flex align-items-center justify-content-center">
                                <div class="col-lg-8 col-12 border rounded-4 border-dark d-flex align-items-center justify-content-center flex-wrap gap-3 p-4">
                                    <div class="col-5 py-5 rounded-4 text-center border border-dark fs-4">1</div>
                                    <div class="col-5 py-5 rounded-4 text-center border border-dark fs-4">2</div>
                                    <div class="col-5 py-5 rounded-4 text-center border border-dark fs-4">3</div>
                                    <div class="col-5 py-5 rounded-4 text-center border border-dark fs-4">4</div>
                                    <div class="col-5 py-5 rounded-4 text-center border border-dark fs-4">5</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
