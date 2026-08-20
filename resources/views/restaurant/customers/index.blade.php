@extends('resturent.resturent_dashboard')
@section('resturent')
    <!--start page wrapper -->
    <div class="page-wrapper">
        <div class="page-content">
            <!--breadcrumb-->
            <div class="card-body">
                @if(session('success'))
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
                            <li class="breadcrumb-item active" aria-current="page">Resturent</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <!--end breadcrumb-->
            <div class="card">
                <div class="card-body">
                    <div class="d-lg-flex align-items-center mb-4 gap-3">
                        <form method="GET"  action="{{ route('resturent.customers.search') }}">
                            <div class="d-lg-flex">
                                <div class="col-8">
                                    <input type="search" name="search" class="form-control" placeholder="Search By  Name" >
                               </div>
                               <div class="ms-2">
                                     <button type="submit" class="btn btn-success">Search</button>
                               </div>
                               <div class="ms-2">
                                     <a href="{{ route('resturent.customers.index') }}">
                                        <button type="button" class="btn btn-danger">Reset</button>
                                     </a>
                               </div>
                           </div>
                            </form>

                        <div class="ms-auto"><a href="{{ route('resturent.customers.create') }}"
                            class="btn btn-primary radius-30 mt-2 mt-lg-0"><i class="bx bxs-plus-square"></i>Add
                            Customer</a></div>
                        </div>
                        @if ($customers->count() > 0)
                        <div class="table-responsive">
                            <table class="table mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Date</th>
                                        <th>Name</th>
                                        <th>Address</th>
                                        <th>Contact</th>
                                        <th>Time</th>
                                        <th>Table</th>
                                        <th>Chairs</th>
                                        <th>Day</th>
                                        <th>Actions</th>
                                    </tr>

                                </thead>
                                <tbody>
                                    @foreach ($customers as $row)
                                        <tr>
                                            <td style="vertical-align: middle">{{ date('d M Y', strtotime($row->date)) }}</td>
                                            <td style="vertical-align: middle">{{ $row->name }}</td>
                                            <td style="vertical-align: middle">{{ $row->address }}</td>
                                            <td style="vertical-align: middle">{{ $row->contact_no }}</td>
                                            <td style="vertical-align: middle">{{ $row->time }}</td>

                                            @php
                                                $date=$row->date;
                                            @endphp
                                            <td style="vertical-align: middle">{{ $row->table }}</td>
                                            <td style="vertical-align: middle">{{ $row->chairs }}</td>
                                            <td style="vertical-align: middle">{{ $row->day }}</td>

                                            <td style="vertical-align: middle">
                                                <div class="d-flex order-actions">
                                                    <a href="{{ route('resturent.customers.edit', $row->id) }}"
                                                        class=""><i class='bx bxs-edit'></i></a>

                                                    <form method="post"
                                                        action="{{ route('resturent.customers.destroy', $row->id) }}">
                                                        @csrf
                                                        {{ method_field('DELETE') }}
                                                        <button type="submit" onclick="alert('Are You Sure.You Want to Delete This Record')" class="ms-2"
                                                            style="padding: 9px 10px;outline:none;border:none;border-radius:5px;">
                                                            <i class='bx bxs-trash'></i>
                                                        </button>
                                                    </form>
                                                </div>
                        </div>
                        </td>
                        </tr>
            @endforeach
            </tbody>
            </table>
        </div>
        <div class="mt-5">
            {!! $customers->withQueryString()->links('pagination::bootstrap-5') !!}
        </div>
    </div>
@else
    <div class="alert alert-danger">No record found</div>
    @endif

    </div>


    </div>
    </div>
    <!--end page wrapper -->
@endsection
