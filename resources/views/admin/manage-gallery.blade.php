@extends('layouts.app')
@section('csscontent')
    
@endsection
@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card">
                <div class="card-header"
                    style="background-color: #131517; color:white; display: flex; justify-content: space-between; align-items: center;">
                    <h3>Manage Gallery</h3>
                    <a data-bs-toggle="modal" href="#add_venue" class="btn btn-dark btn-rounded float-end">Add Photo</a>
                </div>

                <div class="card-body" style="background-color: #212529; color:white;">
                    @if (session('status'))
                        <div class="alert alert-success" role="alert">
                            {{ session('status') }}
                        </div>
                    @endif
                    <div class="table-responsive">
                        <table class="table table-striped table-bordered yajra_datatable">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Type</th>
                                    <th>Event</th>
                                    <th>Image</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>

                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div style="width:100%;" class="modal fade twm-sign-up" id="add_venue" aria-hidden="true"
        aria-labelledby="sign_up_popupLabel2" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">

                <div class="modal-header">
                    <h2 class="modal-title" id="sign_up_popupLabel2">Add Gallery</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="twm-tabs-style-2">
                        <form id="f" action="{{ 'save-gallery' }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="tab-content" id="myTab2Content">
                                <!--Login Candidate Content-->
                                <div class="tab-pane fade show active" id="login-candidate">
                                    <div class="row">

                                        <div class="col-lg-12">
                                            <div class="form-group mb-3">
                                                <label for="type"><b>Type<span class="text-danger">
                                                            *</span></b></label>
                                                <input name="type" type="text" id="type" class="form-control"
                                                    placeholder="Enter type" required>
                                            </div>
                                        </div>
                                        <div class="col-lg-12">
                                            <div class="form-group mb-3">
                                                <label for="event"><b>Event<span class="text-danger">
                                                            *</span></b></label>
                                                <input type="text" name="event" id="event" class="form-control"
                                                    placeholder="Enter event" required>
                                            </div>
                                        </div>
                                        <div class="col-lg-12">
                                            <div class="form-group mb-3">
                                                <label for="image"><b>Image<span class="text-danger">
                                                            *</span></b></label>
                                                <input name="image" type="file" id="image"
                                                    class="form-control my-1" required>
                                            </div>
                                        </div>
                                        <div class="col-md-12" style="text-align: center;">
                                            <button id="submit" type="submit" class="btn btn-outline-dark"><i
                                                    class="fa fa-upload"></i>&nbsp;&nbsp;&nbsp;Save</button>
                                        </div>

                                    </div>
                                </div>

                            </div>

                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@foreach ($data as $gallery)
<div style="width:100%;" class="modal fade twm-sign-up" id="editModal{{ $gallery->id }}" tabindex="-1"
    role="dialog" aria-labelledby="exampleModalLabel{{ $gallery->id }}" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel{{ $gallery->id }}">Edit gallery</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <!-- Form for editing blog -->
                <form id="editForm{{ $gallery->id }}" action="{{ route('update-gallery', ['id' => $gallery->id]) }}"
                    method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="tab-content" id="myTab2Content">
                        <!--Login Candidate Content-->
                        <div class="tab-pane fade show active" id="login-candidate">
                            <div class="row">

                                <div class="col-lg-12">
                                    <div class="form-group mb-3">
                                        <label for="type"><b>Type<span class="text-danger">
                                                    *</span></b></label>
                                        <input name="type" type="text" id="type" class="form-control"
                                            value="{{ $gallery->type }}" >
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="form-group mb-3">
                                        <label for="event"><b>Event<span class="text-danger">
                                                    *</span></b></label>
                                        <input type="text" name="event" id="event" class="form-control"
                                            value="{{ $gallery->event }}">
                                    </div>
                                </div>

                                <div class="col-lg-12">
                                    <div class="form-group mb-3">
                                        <label for="image"><b>Images<span class="text-danger">
                                                    *</span></b></label>
                                        {{-- <img src="{{ asset('GalleryImages/'.$gallery->image) }}" alt=""> --}}
                                        <input name="image" type="file" id="image"
                                            class="form-control my-1">
                                    </div>
                                </div>
                                <div class="col-md-12" style="text-align: center;">
                                    <button id="submit" type="submit" class="btn btn-outline-dark"><i
                                            class="fa fa-upload"></i>&nbsp;&nbsp;&nbsp;Update</button>
                                </div>

                            </div>
                        </div>

                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endforeach
@endsection
@section('jscontent')
<script type="text/css" src="https://cdn.datatables.net/1.13.5/css/jquery.dataTables.min.css"></script>
<script src="https://cdn.datatables.net/1.13.5/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.5/js/dataTables.bootstrap5.min.js"></script>
<script type="text/javascript">
    $(function() {
        var table = $('.yajra_datatable').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ route('manage-gallery') }}",
            columns: [{
                    data: 'id',
                    name: 'id'
                },
                {
                    data: 'type',
                    name: 'type'
                },
                {
                    data: 'event',
                    name: 'event'
                },
                {
                    data: 'image',
                    name: 'image'
                },
                {
                    data: 'action',
                    name: 'action',
                    orderable: false,
                    searchable: false
                },
            ]
        });
    });
</script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.20/dist/sweetalert2.all.min.js"></script>
<script type="text/javascript">
    $(document).on('click', '.delete', function() {
        var row_id = $(this).attr('id');
        var table_row = $(this).closest('tr');
        var url = "{{ route('delete-gallery') }}";
        swal.fire({
            title: "Are you Sure?",
            text: "You won't be able to revert this!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, Delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    type: 'get',
                    url: url.replace(':id', row_id),
                    data: {
                        _token: '{{ csrf_token() }}',
                        id: row_id,
                    },
                    success: function(data) {
                        swal.fire({
                            title: 'Deleted!',
                            text: 'Your product has been deleted.',
                            icon: 'success',
                            confirmButtonText: 'OK'
                        }).then((result) => {
                            table_row.remove();
                        });
                    }
                });
            }
        })
    });
</script>
@endsection