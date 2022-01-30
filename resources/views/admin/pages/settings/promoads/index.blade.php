@extends('admin.layouts.master')
@section('title')
    Promo Ads List
@endsection
@section('content')
<div class="row">
    <div class="col-sm-12 col-md-12">
        <ul class="breadcrumb">
            <li><a href="#">Home</a></li><li><a href="#">Promo Adds</a></li><li class="active">Promo Adds List</li><li class="right_log hidden-xs">
                Your IP Address ::1 <span class="hidden-sm">( Last login at: 04/11/2021 15:11  )</span>                            </li>
        </ul>
    </div>
</div>
    <div class="box">
        <div class="box-header">
            <h2 class="blue"><i class="fa-fw fa fa-folder-open"></i>Promo Ads
            </h2>
        </div>
        <div class="box-content">
            <div class="row">
                <div class="col-lg-12">
                    <p class="introtext">Please use the table below to navigate
                        or filter the results. You can download the table as
                        excel and pdf.
                    </p>
                    @include('admin.alert_message')
                    <div class="table-responsive">
                        <table id="example" class="table table-bordered table-hover table-striped reports-table">
                            <thead>
                                <tr>
                                    <th style="min-width:30px; width: 30px; text-align: center;">
                                        <input class="checkbox checkth" type="checkbox" name="check" />
                                    </th>
                                    <th style="min-width:40px; width: 40px; text-align: center;">
                                        image
                                    </th>
                                    <th>Name</th>
                                    <th>Short Description</th>
                                    <th>url</th>
                                    <th>Title Image</th>
                                    <th>Position</th>
                                    <th style="width:100px;">Actions</th>
                                </tr>
                            </thead>
                            <tbody role="alert" aria-live="polite" aria-relevant="all">
                                @php
                                    $segment = Request::segment(3);
                                @endphp
                                @foreach ($promoads as $promoad)
                                    <tr>
                                        <td class="">
                                            <div class="text-center">
                                                <div class="icheckbox_square-blue" style="position: relative;"
                                                    aria-checked="false" aria-disabled="false"><input
                                                        class="checkbox multi-select input-xs" type="checkbox" name="val[]"
                                                        value="110"
                                                        style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255) none repeat scroll 0% 0%; border: 0px none; opacity: 0;">
                                                    <ins class="iCheck-helper"
                                                        style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255) none repeat scroll 0% 0%; border: 0px none; opacity: 0;"></ins>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="">
                                            <div class="text-center">
                                                <a href="{{ asset('storage/images/offerproduct') }}/{{ $promoad->image }}"
                                                    data-toggle="lightbox"><img
                                                        src="{{ asset('storage/images/offerproduct') }}/{{ $promoad->image }}"
                                                        alt="" style="width:30px; height:30px;"></a>
                                            </div>
                                        </td>
                                        <td class=" sorting_1">{{ $promoad->name }}</td>
                                        <td class="">{{ $promoad->short_description }}</td>
                                        <td class="">{{ $promoad->url }}</td>
                                        <td class="">
                                            @if ($promoad->title_image)
                                                
                                          
                                            <div class="text-center">
                                                <a href="{{ asset('storage/images/offerproduct') }}/{{ $promoad->title_image }}"
                                                    data-toggle="lightbox"><img
                                                        src="{{ asset('storage/images/offerproduct') }}/{{ $promoad->title_image }}"
                                                        alt="" style="width:30px; height:30px;"></a>
                                            </div>
                                            @endif
                                        </td>
                                        <td>{{$promoad->position_in_column}}</td>
                                        <td class="">
                                                <a href="" onclick="editPromoAdsModal({{ $promoad->id }})"
                                                    data-toggle="modal" data-target="#modalEditForm" class="tip"
                                                    data-original-title="Edit Promo Ads"><i class="fa fa-edit"></i>
                                                </a>
                                                <a class="" href="#" onclick="
                                     var result = confirm('Are you sure you want to delete this record?');
                                     if(result){
                                     event.preventDefault();
                                     document.getElementById('delete-form-{{ $promoad->id }}').submit();
                                     }">
                                                    <i class="fa fa-trash-o"></i>
                                                </a>
                                                <form method="POST" id="delete-form-{{ $promoad->id }}"
                                                    action="{{ route('admin.brands.destroy', [$promoad->id]) }}">
                                                    {{ csrf_field() }}
                                                    <input type="hidden" name="_method" value="DELETE">
                                                </form>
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
    </div>

    {{-- Start Edit Modal --}}
    <div class="modal fade" id="modalEditForm" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title w-100 font-weight-bold">Edit Promo Ads</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body mx-6">
                    <p>Please update the information below. The field labels marked with * are required input fields.</p>
                </div>

                {{-- Start Update Modal --}}
                <div id="UpdatePromoAddMoadalForm">
                </div>

                {{-- End Update Modal --}}
            </div>
        </div>
    </div>
    {{-- End Edit Modal --}}

@endsection
@push('scripts')
    <script>
        function editPromoAdsModal(promoId) {
            //console.log(promoId);
            $.ajax({
                    url: '{{ URL::route('admin.promo.edit', 'promoId') }}',
                    type: 'GET',
                    data: {
                        id: promoId
                    },

                })

                .done(function(data) {

                    $("#UpdatePromoAddMoadalForm").html(data.html);
                       console.log(data);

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
