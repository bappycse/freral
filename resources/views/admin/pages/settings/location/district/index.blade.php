@extends('admin.layouts.master')
@section('title')
    Customer List
@endsection
@section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="#">Home</a></li>
                <li><a href="#">District</a></li>
                <li class="active">List Districts</li>
                <li class="right_log hidden-xs">
                    Your IP Address ::1 <span class="hidden-sm">( Last login at: 04/11/2021 15:11 )</span> </li>
            </ul>
        </div>
    </div>
    <div class="box">
        <div class="box-header">
            <h2 class="blue"><i class="fa-fw fa fa-folder-open"></i>District
            </h2>
            <div class="box-icon">
                <ul class="btn-tasks">
                    <li class="dropdown">
                        <a data-toggle="dropdown" class="dropdown-toggle" href="#">
                            <i class="icon fa fa-tasks tip" data-placement="left" title="Actions"></i>
                        </a>
                        <ul class="dropdown-menu pull-right tasks-menus" role="menu" aria-labelledby="dLabel">
                            <li>
                                <a href="#" data-toggle="modal" data-target="#modalDistrictADD">
                                    <i class="fa fa-plus"></i> Add District </a>
                            </li>
                            <li>
                                <a href="#" data-toggle="modal" data-target="#">
                                    <i class="fa fa-plus"></i> Add/Update District by CSV </a>
                            </li>
                            <li>
                                <a href="#" id="excel" data-action="export_excel">
                                    <i class="fa fa-file-excel-o"></i> Export to
                                    Excel file </a>
                            </li>
                            <li class="divider"></li>
                            <li>
                                <a href="#" id="delete" data-action="delete">
                                    <i class="fa fa-trash-o"></i> Delete
                                    District </a>
                            </li>
                        </ul>
                    </li>
                </ul>
            </div>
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
                                    
                                    <th>SL</th>
                                    <th>Division Name</th>
                                    <th>District Name</th>
                                    <th>Bangla Name</th>
                                    <th>Latitude</th>
                                    <th>Longitude</th>
                                    <th>Url</th>
                                    <th style="width:100px;">Actions</th>
                                </tr>
                            </thead>
                            <tbody role="alert" aria-live="polite" aria-relevant="all">
                                @foreach ($districts as $district)
                                    <tr>
                                        <td class="">{{ $loop->iteration}}</td></a>
                                        <td class="">{{ $district->division->division_name }}</td></a>
                                        <td class="">{{ $district->district_name }}</td></a>
                                        <td class="">{{ $district->bn_name }}</td>
                                        <td class="">{{ $district->lat }}</td>
                                        <td class="">{{ $district->lon }}</td>
                                        <td class="">{{ $district->url }}</td>
                                        <td class="">
                                            <div class="text-center">
                                                <a href="" onClick="editDistrictModal({{$district->id}})" data-toggle="modal"
                                                    data-target="#editDistModalForm" class="tip"
                                                    data-original-title="Edit District"><i class="fa fa-edit"></i>
                                                </a>

                                                <a class="" href="#" onclick="
                                                var result = confirm('Are you sure you want to delete this record?');
                                                if(result){
                                                event.preventDefault();
                                                document.getElementById('delete-form-{{ $district->id }}').submit();
                                                }">
                                                    <i class="fa fa-trash-o"></i>
                                                </a>
                                                <form method="POST" id="delete-form-{{ $district->id }}"
                                                    action="{{ route('admin.districts.destroy', [$district->id]) }}">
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

    {{-- Start Insert Modal --}}
    <div class="modal fade" id="modalDistrictADD" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title w-100 font-weight-bold">Add District</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body mx-6">
                    <p>Please update the information below. The field labels marked with * are required input fields.</p>
                </div>
                <form action="{{route('admin.districts.store')}}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="modal-body mx-3 col-md-12">

                        <div class="md-form mb-4">
                            <label data-error="wrong" data-success="right" for="division_id">Division Name</label>
                            <select name="division_id" id="division_id" class="form-control" required>
                                @foreach ($divisions as $item)
                                <option value="{{ $item->id }}">{{ $item->division_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="md-form mb-4">
                            <label data-error="wrong" data-success="right" for="district_name">District Name</label>
                            <input type="text" name="district_name" id="district_name" class="form-control validate" required>
                        </div>
                        <div class="md-form mb-4">
                            <label data-error="wrong" data-success="right" for="bn_name">District Bangla Name</label>
                            <input type="text" name="bn_name" id="bn_name" class="form-control validate" required>
                        </div>
                        <div class="md-form mb-4">
                            <label data-error="wrong" data-success="right" for="url">Url</label>
                            <input type="text" name="url" id="url" class="form-control validate">
                        </div>

                    </div>
                    <div class="modal-footer">

                        <div class="modal-footer d-flex justify-content-center">
                            <button class="btn btn-primary">Add Division</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    {{-- End Insert Modal

{{-- Start Edit Modal --}}
<div class="modal fade" id="editDistModalForm" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
   aria-hidden="true">
   <div class="modal-dialog" role="document">
      <div class="modal-content">
         <div class="modal-header">
            <h4 class="modal-title w-100 font-weight-bold">Update Division</h4>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
            </button>
         </div>
         <div class="modal-body mx-6">
            <p>Please update the information below. The field labels marked with * are required input fields.</p>
         </div>

         {{-- Start Update Modal --}}
         <div id="UpdateDistModalForm">
         </div>

         {{-- End Update Modal --}}
      </div>
   </div>
</div>
{{-- End Edit Modal --}}

@endsection

@push('scripts')
<script>
   function editDistrictModal(districtId) {
       console.log(districtId);
       $.ajax({
               url: '{{ URL::route('admin.districts.edit', 'districtId') }}',
               type: 'GET',
               data: {
                   id: districtId
               },
   
           })
   
           .done(function(data) {
   
               $("#UpdateDistModalForm").html(data.html);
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

           
        });
</script>
@endpush
