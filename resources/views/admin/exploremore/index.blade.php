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
                            <li class="breadcrumb-item active" aria-current="page">Explore More Cards</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <!--end breadcrumb-->
            <div class="card">
                <div class="card-body">
                    @if ($explore_more->count() > 0)
                    <div class="table-responsive">
                        <table class="table mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Date</th>
                                    <th>Card Name</th>
                                    <th>Card Image</th>
                                    {{-- <th>Actions</th> --}}
                                </tr>

                            </thead>
                            <tbody>
                                @foreach ($explore_more as $card)
                                <tr>
                                    <td style="vertical-align: middle">
                                        {{ date('d M Y', strtotime($card->created_at)) }}</td>
                                    <td style="vertical-align: middle">{{ $card->explore_more_name }}</td>
                                    <td style="vertical-align: middle"><img src="{{ asset('./uploads/admin_images/'.$card->explore_more_img) }}" width="50" alt=""></td>
                                    <td style="vertical-align: middle">
                                        <div class="d-flex order-actions">
                                            <a href="{{ route('admin.explore.edit', $card->id) }}" class=""><i class='bx bxs-edit'></i></a>

                                            <form method="post" action="{{ route('admin.explore.destroy', $card->id) }}">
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
                        {!! $explore_more->withQueryString()->links('pagination::bootstrap-5') !!}
                    </div>
                    @else
                    <div class="alert alert-danger">No Cards found</div>
                    @endif

                </div>


            </div>
        </div>
    </div>
</div>
<!--end page wrapper -->
@endsection
