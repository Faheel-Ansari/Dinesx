@extends('restaurant.restaurant_dashboard')
@section('restaurant')
<div class="page-wrapper">
    <div class="page-content">
        <!--breadcrumb-->
        <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
            <div class="breadcrumb-title pe-3">Table</div>
            <div class="ps-3">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0 p-0">
                        <li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-home-alt"></i></a></li>
                        <li class="breadcrumb-item active" aria-current="page">Add Tables and Chairs</li>
                    </ol>
                </nav>
            </div>
        </div>
        <!--end breadcrumb-->
        <div class="row">
            <div class="col-lg-12">
                <div class="border border-3 p-4 rounded">
                    @if($restaurant == NULL)
                    <div class="alert d-flex alert-warning">
                        <p> Please add your details first</p>
                        <div class="ms-auto"><a href="{{ route('restaurants.create') }}" class="btn btn-primary radius-30 mt-2 mt-lg-0">
                                <i class="bx bxs-plus-square"></i>Add Restaurant details</a>
                        </div>
                    </div>
                    @else
                    <form method="POST" action="{{ route('table.store') }}" enctype="multipart/form-data">
                        @csrf
                        <div class="card">
                            <div class="card-body p-4">
                                <h5 class="mb-4">Add Table and Chairs</h5>
                                <div class="row g-3">
                                    <input type="hidden" name="role_id" value="{{ $role_id }}">
                                    <input type="hidden" name="rest_id" value="{{ $restaurant->id }}">
                                    <!-- Restaurant Name -->
                                    <div class="col-md-12 mb-3">
                                        <label for="table_name" class="form-label mb-0">Table Name</label>
                                        <input type="text" value="{{ old('table_name') }}" class="form-control @error('table_name') is-invalid @enderror" id="table_name" name="table_name" placeholder="Enter table name">
                                        <span class="text-danger">{{ $errors->first('table_name') }}</span>
                                    </div>

                                    <!-- Table Capacity -->
                                    {{-- <div class="col-md-12 mb-3">
                                        <label for="price" class="form-label mb-0">Price</label>
                                        <input type="text" value="{{old('price')}}" id="price" name="price" class="form-control @error('price') is-invalid @enderror" placeholder="Enter Table Pricing">
                                        <span class="text-danger">{{ $errors->first('price') }}</span>
                                    </div>
                                    <div class="col-md-12 mb-3">
                                        <label for="no_chair" class="form-label mb-0">Number of Chairs</label>
                                        <input type="text" value="{{old('no_chair')}}" id="no_chair" name="no_chair" class="form-control @error('no_chair') is-invalid @enderror" placeholder="Enter number of chairs">
                                        <span class="text-danger">{{ $errors->first('no_chair') }}</span>
                                    </div>
                                    <div class="col-md-12 mb-3">
                                        <label for="table_desc" class="form-label mb-0">Table Description</label>
                                        <input type="text" value="{{old('table_desc')}}" id="table_desc" name="table_desc" class="form-control @error('table_desc') is-invalid @enderror" placeholder="Enter Table Description">
                                        <span class="text-danger">{{ $errors->first('table_desc') }}</span>
                                    </div>
                                    <div class="col-md-12 mb-3">
                                        <label for="table_img" class="form-label mb-0">Table Image</label>
                                        <input type="file" value="{{old('table_img')}}" id="table_img" name="table_img" class="form-control @error('table_img') is-invalid @enderror">
                                        <span class="text-danger">{{ $errors->first('table_img') }}</span>
                                    </div> --}}


                                    <div class="col-md-12">
                                        <div class="d-md-flex d-grid align-items-center gap-3">
                                            <button type="submit" class="btn btn-primary px-4">Submit</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
{{-- <div class="draggable d-flex align-items-center justify-content-center text-center text-white" id="draggableDiv" style="width: 60px; height: 60px; position: absolute; background-color: #0000008c; border: 1px solid #000; opacity: 0;" data-id="1">
</div> --}}
{{-- <script>
    let wrap = document.querySelector('.wrap');
    // let currentId = {{($tables -> max('id') ?? 0) + 1}};

    let addTable = document.getElementById('add-table').addEventListener('click', () => {
        console.log('helloo');

        let original = document.getElementById('draggableDiv');
        let clone = original.cloneNode(true);
        clone.style.opacity = 1;
        clone.style.top = '0px';
        clone.style.left = '0px';
        console.log(clone);

        wrap.appendChild(clone);
        makeDraggable(clone);
    });

    function makeDraggable(el) {


        $(el).draggable({
            containment: 'parent'
            , stop: function(event, ui) {
                let position = ui.position;
                let id = $(this).data('id');
                $.ajax({
                    url: '/table'
                    , type: 'POST'
                    , data: {
                        left: position.left
                        , top: position.top
                        , _token: '{{ csrf_token() }}'
                    }
                    , success: function(res) {
                        console.log('Saved', res);
                    }
                });
            }
        });
    };

    let removeMode = false;

    document.getElementById('remove-table').addEventListener('click', () => {
        removeMode = !removeMode;
        alert(removeMode ? 'Click a table to remove it' : 'Remove mode off');
    });

    function makeDraggable(el) {
        $(el).draggable({
            containment: 'parent'
            , stop: function(event, ui) {
                if (removeMode) return; // Don't save position in remove mode
                let position = ui.position;
                let id = $(this).data('id');

                $.ajax({
                    url: '/table'
                    , type: 'POST'
                    , data: {
                        id: id
                        , left: position.left
                        , top: position.top
                        , _token: '{{ csrf_token() }}'
                    }
                    , success: function(res) {
                        console.log('Saved', res);
                    }
                });
            }
        });

        // Add click event for remove
        el.addEventListener('click', function(e) {
            if (removeMode) {
                e.stopPropagation();
                e.preventDefault();

                const id = this.getAttribute('data-id');

                // Send DELETE request to backend
                fetch(`/table/${id}`, {
                    method: 'DELETE'
                    , headers: {
                        'Content-Type': 'application/json'
                        , 'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    }
                }).then(response => {
                    if (response.ok) {
                        this.remove(); // Remove from DOM only if deleted from DB
                    } else {
                        console.error('Failed to delete');
                    }
                });
            }
        });
    }
    // Make all initially loaded divs draggable
    document.querySelectorAll('.draggable').forEach(makeDraggable);

</script> --}}

@endsection
