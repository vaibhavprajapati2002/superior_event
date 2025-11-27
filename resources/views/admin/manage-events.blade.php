@extends('layouts.app')
@section('csscontent')
@endsection
@section('content')
@if($errors->any())
    @foreach($errors->all() as $error)
    {{ $error }}
    @endforeach
@endif
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-10">
                <div class="card">
                    <div class="card-header"
                        style="background-color: #131517; color:white; display: flex; justify-content: space-between; align-items: center;">
                        <h3>Manage Events</h3>
                        <a data-bs-toggle="modal" href="#add_event" class="btn btn-dark btn-rounded float-end">Add Event</a>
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
                                        <th>Title</th>
                                        <th>Type</th>
                                        <th>Images</th>
                                        <th>location</th>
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
        <div style="width:100%;" class="modal fade twm-sign-up" id="add_event" aria-hidden="true"
            aria-labelledby="sign_up_popupLabel2" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">

                    <div class="modal-header">
                        <h2 class="modal-title" id="sign_up_popupLabel2">Add Event</h2>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="twm-tabs-style-2">
                            <form id="f" action="{{ 'saveevent' }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <div class="tab-content" id="myTab2Content">
                                    <!--Login Candidate Content-->
                                    <div class="tab-pane fade show active" id="login-candidate">
                                        <div class="row">

                                            <div class="col-lg-12">
                                                <div class="form-group mb-3">
                                                    <label for="title"><b>Title<span class="text-danger">
                                                                *</span></b></label>
                                                    <input name="title" type="text" id="title" class="form-control"
                                                        placeholder="Enter Title" required>
                                                </div>
                                            </div>
                                            <div class="col-lg-12">
                                                <div class="form-group mb-3">
                                                    <label for="description"><b>Description<span class="text-danger">
                                                                *</span></b></label>
                                                    <textarea type="text" class="form-control" name="description" id="edescription" placeholder="Enter event description"
                                                        rows="5"></textarea>
                                                </div>
                                            </div>
                                            {{-- <div class="col-lg-12">
                                                <div class="form-group mb-3">
                                                    <label for="service_id"><b>service_id<span class="text-danger">
                                                                *</span></b></label>
                                                    <input type="text" name="service_id" id="service_id"
                                                        placeholder="Enter venue starting price" class="form-control"
                                                        required>
                                                </div>
                                            </div> --}}
                                            <div class="col-lg-12">
                                                <div class="form-group mb-3">
                                                    <label for="service_id"><b>Service_id</b></label>
                                                    <select class="form-control" name="service_id" id="service_id">
                                                        @foreach ($services as $service)
                                                            <option value="{{ $service->id }}">{{ $service->name }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                            
                                            <div class="col-lg-12">
                                                <div class="form-group mb-3">
                                                    <label for="type"><b>Featured&nbsp;&nbsp;&nbsp;</b></label>
                                                    <input type="checkbox" name="type" id="type">
                                                </div>
                                            </div>
                                            
                                            {{-- <div class="col-lg-12">
                                                <div class="form-group mb-3">
                                                    <label for="image"><b>Images<span class="text-danger">
                                                                *</span></b></label>
                                                    <input name="images" type="file" id="images"
                                                        class="form-control my-1" required>
                                                    <input name="image2" type="file" id="image"
                                                        class="form-control my-1">
                                                    <input name="image3" type="file" id="image"
                                                        class="form-control my-1">
                                                    <input name="image4" type="file" id="image"
                                                        class="form-control my-1">
                                                    <input name="image5" type="file" id="image"
                                                        class="form-control my-1">
                                                </div>
                                            </div> --}}
                                            <div class="col-lg-12">
                                                <div class="form-group mb-3">
                                                    <label for="images"><b>Images<span class="text-danger">*</span></b></label>
                                                    <input name="images[]" type="file" class="form-control my-1" required>
                                                    <input name="images[]" type="file" class="form-control my-1">
                                                    <input name="images[]" type="file" class="form-control my-1">
                                                    <input name="images[]" type="file" class="form-control my-1">
                                                    <input name="images[]" type="file" class="form-control my-1">
                                                </div>
                                            </div>

                                            <div class="col-lg-12">
                                                <div class="form-group mb-3">
                                                    <label for="location"><b>Location<span class="text-danger">
                                                                *</span></b></label>
                                                    <input name="location" type="text" id="location" class="form-control"
                                                        placeholder="Enter Title" required>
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
    @foreach ($data as $event)
        <div style="width:100%;" class="modal fade twm-sign-up" id="editModal{{ $event->id }}" tabindex="-1"
            role="dialog" aria-labelledby="exampleModalLabel{{ $event->id }}" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel{{ $event->id }}">Edit Event</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <!-- Form for editing blog -->
                        <form id="editForm{{ $event->id }}" action="{{ route('update-event', ['id' => $event->id]) }}"
                            method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="tab-content" id="myTab2Content">
                                <!--Login Candidate Content-->
                                <div class="tab-pane fade show active" id="login-candidate">
                                    <div class="row">

                                        <div class="col-lg-12">
                                            <div class="form-group mb-3">
                                                <label for="title"><b>Title<span class="text-danger">
                                                            *</span></b></label>
                                                <input name="title" type="text" id="title" class="form-control"
                                                    value="{{ $event->title }}" required>
                                            </div>
                                        </div>
                                        <div class="col-lg-12">
                                            <div class="form-group mb-3">
                                                <label for="description"><b>Description<span class="text-danger">
                                                            *</span></b></label>
                                                <textarea type="text" class="form-control" name="description" id="description"
                                                    rows="5">{{ $event->description }}</textarea>
                                            </div>
                                        </div>
                                        <div class="col-lg-12">
                                            <div class="form-group mb-3">
                                                <label for="type"><b>Featured&nbsp;&nbsp;&nbsp;</b></label>
                                                <input type="checkbox" name="type" id="type" @if($event->type == 'featured') checked @endif>
                                            </div>
                                        </div>
                                        {{-- <div class="col-lg-12">
                                            <div class="form-group mb-3">
                                                <label for="image"><b>Images<span class="text-danger">
                                                            *</span></b></label>
                                                <input name="image1" type="file" id="image"
                                                    class="form-control my-1" required>
                                                <input name="image2" type="file" id="image"
                                                    class="form-control my-1">
                                                <input name="image3" type="file" id="image"
                                                    class="form-control my-1">
                                                <input name="image4" type="file" id="image"
                                                    class="form-control my-1">
                                                <input name="image5" type="file" id="image"
                                                    class="form-control my-1">
                                            </div>
                                        </div> --}}
                                        <div class="col-lg-12">
                                            <div class="form-group mb-3">
                                                <label for="images"><b>Images<span class="text-danger">*</span></b></label>
                                                <input name="images[]" type="file" class="form-control my-1">
                                                <input name="images[]" type="file" class="form-control my-1">
                                                <input name="images[]" type="file" class="form-control my-1">
                                                <input name="images[]" type="file" class="form-control my-1">
                                                <input name="images[]" type="file" class="form-control my-1">
                                            </div>
                                        </div>
                                        <div class="col-lg-12">
                                            <div class="form-group mb-3">
                                                <label for="location"><b>Location<span class="text-danger">
                                                            *</span></b></label>
                                                <input name="location" type="text" id="location" class="form-control"
                                                    value="{{ $event->location }}" required>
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
                ajax: "{{ route('manage-events') }}",
                columns: [{
                        data: 'id',
                        name: 'id'
                    },
                    {
                        data: 'title',
                        name: 'title'
                    },
                    {
                        data: 'type',
                        name: 'type'
                    },
                    {
                        data: 'image',
                        name: 'image'
                    },
                    {
                        data: 'location',
                        name: 'location'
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
            var url = "{{ route('delete-event') }}";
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
    <script src="https://cdn.ckeditor.com/ckeditor5/38.1.1/classic/ckeditor.js"></script>
    <script>
        ClassicEditor.create(document.querySelector('#shortdescription')).catch(error => {
            console.error(error);
        });

        document.querySelectorAll('#edescription').forEach(textarea => {
            ClassicEditor.create(textarea).catch(error => {
                console.error(error);
            });
        });
        document.querySelectorAll('#eshortdescription').forEach(textarea => {
            ClassicEditor.create(textarea).catch(error => {
                console.error(error);
            });
        });


        ClassicEditor.create(document.querySelector('#description')).catch(error => {
            console.error(error);
        });
    </script>
@endsection
