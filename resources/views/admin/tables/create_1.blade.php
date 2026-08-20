@extends('admin.admin_dashboard')
@section('admin')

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
                    @php
                    $table_names = [];
                    @endphp
                    @foreach($tables as $table)
                    @php
                    $table_names[] = $table->table_name
                    @endphp
                    @endforeach
                    <div class="card">
                        <div class="card-body p-4">
                            <div class="row rounded-3 pt-4 px-0 border border-2 border-dark">
                                <div class="row p-0 m-0">
                                    <div class="col-lg-6 col-md-12 border-end border-dark">
                                        <div class="col-lg-12 col-md-10 d-flex col-12 rounded-top-3 border border-2 border-bottom border-dark overflow-hidden">
                                            <div class="col-3 py-2 text-center border-end border-dark">Level 1</div>
                                            <div class="col-3 py-2 text-center border-end border-dark">
                                                <a href="{{route('admin.table.lowerfloor',$restaurant->id)}}" class="col-12 text-secondary">
                                                    <p>Lower Floor</p>
                                                </a>
                                            </div>
                                            <div class="col-3 py-2 text-center border-end border-dark">
                                                <a href="{{route('admin.table.rooftop',$restaurant->id)}}" class="col-12 text-secondary">
                                                    <p>Roof Top</p>
                                                </a>
                                            </div>
                                            <div class="col-3 py-2 text-center ">
                                                <a href="{{route('admin.table.outdoor',$restaurant->id)}}" class="col-12 text-secondary">
                                                    <p>Out Door</p>
                                                </a>
                                            </div>
                                        </div>
                                        <div class="col-lg-11 col-md-11 col-11  border-bottom border-2 border-dark p-4"></div>
                                        <div class="col-lg-11 d-flex justify-content-evenly align-items-center p-3">
                                            <span class="col-lg-3 col-md-4 col-5 text-center">
                                                <div class="col-12 rounded-3 border border-2 border-dark p-4">{{$table_names[0]}}</div>
                                                <p>4 Paks</p>
                                            </span>
                                            <span class="col-lg-3 col-md-4 col-5 text-center">
                                                <div class="col-12 rounded-3 border border-2 border-dark p-4">{{$table_names[1]}}</div>
                                                <p>6 Paks</p>
                                            </span>
                                        </div>
                                        <div class="col-lg-11 d-flex justify-content-evenly align-items-center p-3">
                                            <span class="col-lg-3 col-md-4 col-5 text-center">
                                                <div class="col-12 rounded-3 border border-2 border-dark p-4">{{$table_names[2]}}</div>
                                                <p>4 Paks</p>
                                            </span>
                                            <span class="col-lg-3 col-md-4 col-5 text-center">
                                                <div class="col-12 rounded-3 border border-2 border-dark p-4">{{$table_names[3]}}</div>
                                                <p>8 Paks</p>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-12">
                                        <div class="col-lg-11 d-flex justify-content-evenly align-items-center p-3">
                                            <span class="col-lg-3 col-md-4 col-5 text-center">
                                                <div class="col-12 rounded-3 border border-2 border-dark p-4">{{$table_names[4]}}</div>
                                                <p>10 Paks</p>
                                            </span>
                                            <div class="col-lg-3 col-md-4 col-5 rounded-3 border border-2 border-dark p-4">{{$table_names[5]}}</div>
                                        </div>
                                        <div class="col-lg-11 d-flex justify-content-evenly align-items-center p-3">
                                            <div class="col-lg-3 col-md-4 col-5 rounded-3 border border-2 border-dark p-4">{{$table_names[6]}}</div>
                                            <div class="col-lg-3 col-md-4 col-5 rounded-3 border border-2 border-dark p-4">{{$table_names[7]}}</div>
                                        </div>
                                        <div class="col-lg-11 d-flex justify-content-evenly align-items-center p-3">
                                            <div class="col-lg-3 col-md-4 col-5 rounded-3 border border-2 border-dark p-4">{{$table_names[8]}}</div>
                                            <div class="col-lg-3 col-md-4 col-5 rounded-3 border border-2 border-dark p-4">{{$table_names[9]}}</div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row m-0 p-0">
                                    <div class="col-lg-4 col-md-4 col-6 d-flex align-items-center justify-content-center pe-5">
                                        <span class="col-lg-4 col-md-10 col-12 text-center">
                                            <div class="col-12 rounded-3 border border-2 border-dark p-4">{{$table_names[10]}}</div>
                                            <p>2 Paks</p>
                                        </span>
                                    </div>
                                    <div class="col-lg-8 col-md-7 col-6 p-0">
                                        <div class="col-lg-8 rounded-3 border border-2 border-dark m-0 p-4">BAR</div>
                                    </div>
                                </div>
                                <div class="row m-0 mt-3 p-0">
                                    <div class="col-lg-4 col-md-4 col-6 d-flex align-items-center justify-content-center pe-5">
                                        <span class="col-lg-4 col-md-10 col-12 text-center">
                                            <div class="col-12 rounded-3 border border-2 border-dark p-4">
                                                {{$table_names[11]}}
                                            </div>
                                            <p>2 Paks</p>
                                        </span>
                                    </div>
                                    <div class="col-lg-8 col-md-7 col-6 p-0">
                                        <div class="col-lg-8 rounded-3 border border-2 border-dark m-0 p-4">Down Stairs</div>
                                    </div>
                                </div>
                                <div class="row d-flex align-items-center justify-content-center mt-5 pt-5">
                                    <div class="col-lg-2 col-md-3 col-5 rounded-top-3 border border-2 border-bottom-0 border-dark p-3">Enterance</div>
                                    <div class="col-lg-2 col-md-3 col-5 rounded-top-3 border border-2 border-bottom-0 border-dark p-3">Enterance</div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
{{-- <button id="add-table" class="btn btn-primary mb-4">Add Table</button>
<button id="remove-table" class="btn btn-outline-danger mb-4">Remove</button> --}}
{{-- <div class="wrap">
    <img src="{{ asset('uploads/restaurant_img/'.$image->sturcture_image) }}" alt="background" class="bg-img" width="100%" />
@foreach($tables as $table)
<div class="draggable d-flex align-items-center justify-content-center text-center text-white" data-id="{{ $table->id }}" style="width: 60px; height: 60px; position: absolute; background-color: #0000008c; border: 1px solid #000; top: {{ $table->pos_top }}px; left: {{ $table->pos_left }}px;">
    {{$table->id}}
</div>
@endforeach
</div> --}}
{{-- <div class="draggable d-flex align-items-center justify-content-center text-center text-white" id="draggableDiv" style="width: 60px; height: 60px; position: absolute; background-color: #0000008c; border: 1px solid #000; opacity: 0;" data-id="1">

</div> --}}
{{-- <script>
    let wrap = document.querySelector('.wrap');
    let currentId = {{($tables -> max('id') ?? 0) + 1}};
let rest_id = {{$restaurant->id}}
let addTable = document.getElementById('add-table').addEventListener('click', () => {
console.log('hio');

let original = document.getElementById('draggableDiv');
let clone = original.cloneNode(true);
clone.style.opacity = 1;
clone.textContent = currentId;
clone.setAttribute('data-id', currentId++);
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
table_id: id
, restaurant_id: rest_id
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
url: `/table${rest_id}`
, type: 'POST'
, data: {
table_id: id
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
