@extends('user.user_dashboard')
@section('user')
<div class="page-wrapper">
    <div class="page-content">
        <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
            <div class="breadcrumb-title pe-3">User</div>
            <div class="ps-3">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0 p-0">
                        <li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-home-alt"></i></a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">Payment</li>
                    </ol>
                </nav>
            </div>
        </div>

        <!--end row-->

        <div class="row">
            <div class="card">
                <div class="card-body">
                    <div class=" col-12 col-lg-12 d-flex justify-content-center align-items-center" style="height: 76vh">
                        <div class="d-flex flex-column gap-3 ">
                            <h5>"yes" to confirm payment</h5>
                            <div class="d-flex align-items-center justify-content-around ">
                                <form action="{{ route('user.payment.done') }}" method="post">
                                    @csrf
                                    <input type="hidden" name="location" value="{{ $location }}">
                                    <input type="hidden" name="rest_name" value="{{ $rest_name }}">
                                    <input type="hidden" name="rest_id" value="{{ $rest_id }}">
                                    <input type="hidden" name="rest_contact" value="{{ $rest_contact }}">
                                    <input type="hidden" name="time" value="{{ $time }}">
                                    <input type="hidden" name="table_id" value="{{ $table_id }}">
                                    <input type="hidden" name="table_name" value="{{ $table_name }}">
                                    {{-- <input type="hidden" name="table_desc" value="{{ $table_desc }}"> --}}
                                    {{-- <input type="hidden" name="no_chair" value="{{ $no_chair }}"> --}}
                                    <input type="hidden" name="date" value="{{ $date }}">
                                    <input type="hidden" name="persons" value="{{ $persons }}">
                                    {{-- <input type="hidden" name="option" value="{{ $option }}"> --}}
                                    {{-- <input type="hidden" name="price" value="{{ $price }}"> --}}
                                    <input type="hidden" name="book_name" value="{{ $book_name }}">
                                    <input type="hidden" name="book_email" value="{{ $book_email }}">
                                    <input type="hidden" name="book_phone" value="{{ $book_phone }}">
                                    <input type="hidden" name="occasion" value="{{ $occasion }}">
                                    <input type="hidden" name="user_id" value="{{ $user_id }}">
                                    <input type="hidden" name="special_req" value="{{ $special_req }}">
                                    <button type="submit" class="btn btn-square px-4 btn-primary">Yes</button>
                                </form>
                                <button class="btn btn-square px-4 btn-danger">No</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!--end row-->

    </div>
</div>
@endsection
