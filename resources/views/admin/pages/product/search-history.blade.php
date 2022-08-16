@extends('admin.layouts.master')
@section('title')
    Search History
@endsection
@section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="#">Home</a></li>
                <li><a href="#">Search History</a></li>
                <li class="active">Search History </li>
                <li class="right_log hidden-xs">
                    Your IP Address ::{{ \Request::ip() }} <span class="hidden-sm">( Last login at: 04/11/2021 15:11
                        )</span> </li>
            </ul>
        </div>
    </div>
    <div class="box search-history-table">
        <div class="box-header">
            <h2 class="blue">
                <i class="fa-fw fa fa-cubes"></i>Search History
            </h2>

            <div class="box-icon">
                <ul class="btn-tasks">
                    <li class="dropdown">
                    </li>
                </ul>
            </div>
            <div class="box-icon">
                <ul class="btn-tasks">
                    <li class="dropdown">
                        <a href="{{ route('admin.search_history.excel') }}" class="tip" title=""
                            data-original-title="Download as XLS">
                            <i class="icon fa fa-file-excel-o"></i>
                        </a>
                    </li>
                    <li class="dropdown">
                        <a href="{{ route('admin.search_history.pdf') }}" class="tip" title=""
                            data-original-title="Download as PDF">
                            <i class="icon fa fa-file-pdf-o"></i>
                        </a>
                    </li>
                    <li class="dropdown">
                        <a href="#" id="image" class="tip" title="" data-original-title="Save as Image">
                            <i class="icon fa fa-file-picture-o"></i>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
        <div class="box-content">
            <div class="row">
                <div class="col-lg-12">
                    <div class="table-responsive">
                        <table id="example" class="table table-bordered table-hover table-striped reports-table">
                            <thead>
                                <tr>
                                    <th>SL</th>
                                    <th>Key Word</th>
                                    <th>IP Address</th>
                                    <th>Country Name</th>
                                    <th>Browser Name</th>
                                    <th>Date & Time</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($data as $item)
                                    <tr>
                                        <td class="text-center">{{ $loop->iteration }}</td>
                                        <td>{{ $item->search_word }}</td>
                                        <td class="text-center">{{ $item->ip_address }}</td>
                                        <td class="text-center">{{ $item->country_name }}</td>
                                        <td class="text-center">{{ $item->browser_name }}</td>
                                        <td class="text-center">{{ date('d/m/Y H:i a ', strtotime($item->created_at)) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script type="text/javascript" src="{{ asset('admin/js/html2canvas.min.js') }}"></script>
    <script type="text/javascript">
        $('#image').click(function() {
            html2canvas($('.search-history-table'), {
                onrendered: function(canvas) {
                    var a = document.createElement('a');
                    // toDataURL defaults to png, so we need to request a jpeg, then convert for file download.
                    a.href = canvas.toDataURL("image/jpeg").replace("image/jpeg", "image/octet-stream");
                    a.download = 'search-history.jpg';
                    a.click();
                }
            });
        });
        $(document).ready(function() {
            var table = $('#example').DataTable({
                responsive: true
            });


        });
    </script>
@endpush
