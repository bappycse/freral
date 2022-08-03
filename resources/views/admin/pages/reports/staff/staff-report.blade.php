@extends('admin.layouts.master')
@section('title')
    Staff Report
@endsection
@section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="#">Home</a></li>
                <li><a href="#">Staff Report</a></li>
                <li class="active">Staff Report </li>
                <li class="right_log hidden-xs">
                    Your IP Address ::1 <span class="hidden-sm">( Last login at: 04/11/2021 15:11 )</span> </li>
            </ul>
        </div>
    </div>
    <div class="box">
        <div class="box-header">
            <h2 class="blue"><i class="fa-fw fa fa-users"></i>Users</h2>
        </div>
        <div class="box-content">
            <div class="row">
                <div class="col-lg-12">
                    <p class="introtext">Please click view report to check the staff report.</p>

                    <div class="table-responsive">
                        <div class="">
                            <table id="example"
                                class="table table-bordered table-hover table-striped reports-table dataTable">
                                <thead>
                                    <tr role="row">
                                        <th>Name</th>
                                        <th>Email</th>
                                        {{-- <th>Company</th>
                                        <th>Group</th> --}}
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody role="alert" aria-live="polite" aria-relevant="all">
                                    @foreach ($data['staff'] as $item)
                                    <tr>
                                        <td class="">{{$item->name}}</td>
                                        <td class="">{{$item->email}}</td>
                                        {{-- <td class="">azanwholesale </td>
                                        <td class="">owner</td> --}}
                                        <td class="">
                                            <a href="" data-toggle="modal" data-target="#myModal">
                                                <span class="label label-success"><i class="fa fa-check">
                                                    </i> Active</span>
                                            </a>
                                        </td>
                                        <td class="">
                                            <a class="tip" title="" href=""
                                                data-original-title="View Report"><span class="label label-primary">View
                                                    Report</span></a>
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
    </div>
    <div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title w-100 font-weight-bold">Deactive</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                {{-- Start  Deactive --}}
                <form action=""
                    method="post">
                    <div class="modal-body">
                        <p>Are you sure to deactivate the user?</p>

                        <div class="form-group">
                            <label class="checkbox" for="confirm">
                                <div class="icheckbox_square-blue"
                                    style="position: relative;">
                                    <input type="checkbox" name="confirm" value="yes">
                                </div> Yes
                            </label>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <input type="submit" name="deactivate" value="Deactivate" class="btn btn-primary">
                    </div>
                </form>
                {{-- End  Deactive --}}
            </div>
        </div>
    </div>
@endsection
@push('scripts')
    <script>
        $(document).ready(function() {
            var table = $('#example').DataTable({
                responsive: true
            });


        });
    </script>
@endpush
