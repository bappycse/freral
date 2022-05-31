@extends('admin.layouts.master')
@section('title')
    Special Category List
@endsection
@section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="#">Home</a></li>
                <li><a href="#">Special Category</a></li>
                <li class="active">Special Category List</li>
                <li class="right_log hidden-xs">
                    Your IP Address ::1 <span class="hidden-sm">( Last login at: 04/11/2021 15:11 )</span> </li>
            </ul>
        </div>
    </div>
    <div class="box">
        <div class="box-header">
            <h2 class="blue"><i class="fa-fw fa fa-folder-open"></i>Special Categories
            </h2>
        </div>
        <div class="box-content">
            <div class="row">
                <div class="col-lg-12">
                    <p class="introtext">Please use the table below to navigate
                        or filter the results. You can download the table as
                        excel and pdf.</p>
                    @include('admin.alert_message')
                    <div class="table-responsive">
                        <table id="example" class="table table-bordered table-hover table-striped reports-table">
                            <thead>
                                <tr>
                                    <th>SL</th>
                                    <th>Image </th>
                                    <th>Name</th>
                                    {{-- <th>Status</th> --}}
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody role="alert" aria-live="polite" aria-relevant="all">
                                @foreach ($specials as $special)
                                    <tr>
                                        <div class="odd">
                                            <td class="text-center">
                                               {{$loop->iteration}}
                                            </td>
                                            <td class="">
                                                <div class="text-center">
                                                    <a href="{{ @App::make('url')->to('/') . $special->special_category_image }}"
                                                        data-toggle="lightbox"><img
                                                            src="{{ @App::make('url')->to('/') . $special->special_category_image }}"
                                                            alt="" style="width:30px; height:30px;"></a>
                                                </div>
                                            </td>
                                            <td class="">
                                                {{ $special->name }}
                                            </td>
                                            {{-- <td class="">
                                                {{ $special->status }}
                                            </td> --}}

                                            <td class="">
                                                <div class="text-center">
                                                    <a href="" title="" class="tip"
                                                        data-original-title="Print Barcodes"><i
                                                            class="fa fa-print"></i></a>
                                                    <a href="" onclick="editSpCatModal({{ $special->id }})"
                                                        data-toggle="modal" data-target="#modalEditForm"
                                                        class="tip"
                                                        data-original-title="Edit Special Category"><i
                                                            class="fa fa-edit"></i></a>


                                                </div>
                                            </td>
                                        </div>
                                    </tr>

                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Start Edit Modal --}}
    <div class="modal fade" id="modalEditForm" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">

            <div class="modal-content">

                <div class="modal-header">
                    <h4 class="modal-title w-100 font-weight-bold">Edit Special Category</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body mx-6">
                    <p>Please update the information below. The field labels marked with * are required input fields.</p>
                </div>

                <div id="UpdateSpCateFormModal">

                </div>

            </div>
        </div>
    </div>

    {{-- End Edit Modal --}}

@endsection
@push('scripts')

    <script>
        function editSpCatModal(specialId) {
            console.log(specialId);
            $.ajax({
                    url: '{{ URL::route('admin.special_edit', 'specialId') }}',
                    type: 'GET',
                    data: {
                        id: specialId
                    },

                })

                .done(function(data) {

                    // $("#slug").val(data.slug);
                    // $("#show_image").html(
                    //     `<img src="admin/images/brand/${data.image}" width="100" class="img-fluid img-thumbnail">`);

                    $("#UpdateSpCateFormModal").html(data.html);
                    //console.log(data);

                })
                .fail(function(jqXHR, ajaxOptions, thrownError) {
                    alert("server not responding....");
                })
        }

        $(document).ready(function() {
            var table = $('#example').DataTable({
                responsive: true
            });

        });
    </script>
@endpush
