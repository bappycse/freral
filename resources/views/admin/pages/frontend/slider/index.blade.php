@extends('admin.layouts.master')
@section('title')
    Sliders List
@endsection
@section('content')
    <div class="box">
        <div class="box-header">
            <h2 class="blue"><i class="fa-fw fa fa-sliders"></i>Slider</h2>
            <div class="box-icon">
                <ul class="btn-tasks">
                    <li class="dropdown">
                        <a data-toggle="dropdown" class="dropdown-toggle" href="#">
                            <i class="icon fa fa-tasks tip" data-placement="left" title="Actions"></i>
                        </a>
                        <ul class="dropdown-menu pull-right tasks-menus" role="menu" aria-labelledby="dLabel">
                            <li>
                                <a href="" data-toggle="modal" data-target="#modalSliderADD">
                                    <i class="fa fa-plus"></i> Add Slider </a>
                            </li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
        <div class="box-content">
            <div class="row">
                <div class="col-lg-12">
                    <p class="introtext">Please update the information below. The field labels marked with * are
                        required input fields.
                    </p>
                    @include('admin.alert_message')
                    <div class="table-responsive">
                        <table id="example" class="table table-bordered table-hover table-striped reports-table">
                            <thead>
                                <tr>
                                    <th style="min-width:30px; width: 30px; text-align: center;">
                                        <input class="checkbox checkth" type="checkbox" name="check" />
                                    </th>
                                    <th>Title</th>
                                    <th>Image</th>
                                    <th>Link</th>
                                    <th>Caption</th>
                                    <th>Description</th>
                                    <th>Status</th>
                                    <th style="width:100px;">Actions</th>
                                </tr>
                            </thead>
                            <tbody role="alert" aria-live="polite" aria-relevant="all">
                                @foreach ($sliders as $slider)
                                    <tr>
                                        <td class="">
                                            <div class="text-center">
                                                <div class="icheckbox_square-blue" style="position: relative;"
                                                    aria-checked="false" aria-disabled="false">
                                                    <input class="checkbox multi-select input-xs" type="checkbox"
                                                        name="val[]" value="110"
                                                        style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255) none repeat scroll 0% 0%; border: 0px none; opacity: 0;">
                                                    <ins class="iCheck-helper"
                                                        style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255) none repeat scroll 0% 0%; border: 0px none; opacity: 0;">
                                                    </ins>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="">{{ $slider->title }}</td></a>
                                        <td class="">
                                            <div class="text-center">
                                                <a href="{{ asset('storage/images/slider') }}/{{ $slider->photo }}"
                                                    data-toggle="lightbox"><img
                                                        src="{{ asset('storage/images/slider') }}/{{ $slider->photo }}"
                                                        alt="" style="width:30px; height:30px;"></a>
                                            </div>
                                        </td>
                                        <td class="">{{ $slider->url }}</td>
                                        <td class="">{{ $slider->photo_alt }}</td>
                                        <td class="">{{ $slider->photo_description }}</td>
                                        <td class="">{{ $slider->status }}</td>
                                        <td class="">
                                            <div class="text-center">
                                                <a href="" onclick="editSliderModal({{ $slider->id }})"
                                                    data-toggle="modal" data-target="#modalEditForm" class="tip"
                                                    data-original-title="Edit Category"><i class="fa fa-edit"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        {{-- Start Insert Modal --}}
        <div class="modal fade" id="modalSliderADD" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
            aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title w-100 font-weight-bold">Add Slider</h4>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body mx-6">
                        <p>Please update the information below. The field labels marked with * are required input fields.
                        </p>
                    </div>
                    <form action="#" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="modal-body mx-3 col-md-12">

                            <div class="md-form mb-4">
                                <label for="title1">Title 1</label>
                                <input type="text" name="title" id="title1" class="form-control validate" required>
                            </div>
                            <div class="md-form mb-4">
                                <label for="photo_1">Image 1</label>
                                <input type="file" id="photo_1" name="photo" class="form-control">
                            </div>
                            <div class="md-form mb-4">
                                <label for="url1">Link 1</label>
                                <input type="text" name="url" id="url1" class="form-control validate" required>
                            </div>
                            <div class="md-form mb-4">
                                <label for="photo_alt1">Caption 1</label>
                                <input type="text" name="photo_alt" id="photo_alt2" class="form-control validate" required>
                            </div>
                            <div class="md-form mb-4">
                                <label for="photo_description1">Description 1</label>
                                <input type="text" name="photo_description" id="photo_description1"
                                    class="form-control validate" required>
                            </div>

                        </div>

                        <div class="modal-footer">

                            <div class="modal-footer d-flex justify-content-center">
                                <button class="btn btn-primary">Add Slider</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        {{-- End Insert Modal --}}


        {{-- Start Edit Modal --}}
        <div class="modal fade" id="modalEditForm" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
            aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title w-100 font-weight-bold">Update Slider</h4>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>

                    {{-- Start Update Modal --}}
                    <div id="UpdateFormModal">
                    </div>

                    {{-- End Update Modal --}}
                </div>
            </div>
        </div>
        {{-- End Edit Modal --}}

    @endsection

    @push('scripts')
        <script>
            function editSliderModal(sliderId) {
                // console.log(brandId);
                $.ajax({
                        url: '{{ URL::route('admin.sliders.edit', 'sliderId') }}',
                        type: 'GET',
                        data: {
                            id: sliderId
                        },

                    })

                    .done(function(data) {

                        $("#UpdateFormModal").html(data.html);
                        // console.log(data);

                    })
                    .fail(function(jqXHR, ajaxOptions, thrownError) {
                        alert("server not responding....");
                    })
            }
            $(document).ready(function() {
            var table = $('#example').DataTable({
                responsive: true
            });

            new $.fn.dataTable.FixedHeader(table);
        });
        </script>
    @endpush
