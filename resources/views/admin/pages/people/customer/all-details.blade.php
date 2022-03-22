@extends('admin.layouts.master')
@section('title')
    Customer Details
@endsection
@section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="">Home</a></li>
                <li><a href="">Reports</a></li>
                <li class="active">Customers Report</li>
                <li class="right_log hidden-xs">
                    Your IP Address ::1 <span class="hidden-sm">( Last login at: 20/03/2022 16:03 )</span> </li>
            </ul>
        </div>
    </div>
    <div class="row">
        <div class="col-lg-12">
            <div class="alerts-con"></div>
            <div class="row">
                <div class="col-sm-12">
                    <div class="row">
                        <div class="col-sm-6">
                            <div class="small-box padding1010 col-sm-4 bblue">
                                <h3>108,320.00</h3>

                                <p>Sales Amount</p>
                            </div>
                            <div class="small-box padding1010 col-sm-4 bdarkGreen">
                                <h3>50,000.00</h3>

                                <p>Total Paid</p>
                            </div>
                            <div class="small-box padding1010 col-sm-4 borange">
                                <h3>58,320.00</h3>

                                <p>Due Amount</p>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="row">
                                <div class="col-sm-4">
                                    <div class="small-box padding1010 bblue">
                                        <div class="inner clearfix">
                                            <a>
                                                <h3>2</h3>

                                                <p>Total Sales</p>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="small-box padding1010 blightBlue">
                                        <div class="inner clearfix">
                                            <a>
                                                <h3>0</h3>

                                                <p>Total Quotations</p>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="small-box padding1010 borange">
                                        <div class="inner clearfix">
                                            <a>
                                                <h3>0</h3>

                                                <p>Total Returns</p>
                                            </a>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <ul id="myTab" class="nav nav-tabs no-print">
                <li class="active"><a href="#sales-con" class="tab-grey">Sales</a></li>
                <li class=""><a href="#return-con" class="tab-grey">Return</a></li>
                <li class=""><a href="#payments-con" class="tab-grey">Payments</a></li>
                <li class=""><a href="#quotes-con" class="tab-grey">Quotations</a></li>
                <li class=""><a href="#deposits-con" class="tab-grey">Deposits</a></li>
            </ul>

            <div class="tab-content">
                <div id="sales-con" class="tab-pane active">


                    <script type="text/javascript">
                        $(document).ready(function() {
                            $('#form').hide();
                            $('.toggle_down').click(function() {
                                $("#form").slideDown();
                                return false;
                            });
                            $('.toggle_up').click(function() {
                                $("#form").slideUp();
                                return false;
                            });
                        });
                    </script>

                    <div class="box sales-table">
                        <div class="box-header">
                            <h2 class="blue"><i class="fa-fw fa fa-heart nb"></i>Customer Sales Report </h2>

                            <div class="box-icon">
                                <ul class="btn-tasks">
                                    <li class="dropdown">
                                        <a href="#" class="toggle_up tip" title="" data-original-title="Hide Form">
                                            <i class="icon fa fa-toggle-up"></i>
                                        </a>
                                    </li>
                                    <li class="dropdown">
                                        <a href="#" class="toggle_down tip" title="" data-original-title="Show Form">
                                            <i class="icon fa fa-toggle-down"></i>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                            <div class="box-icon">
                                <ul class="btn-tasks">
                                    <li class="dropdown">
                                        <a href="#" id="xls" class="tip" title=""
                                            data-original-title="Download as XLS">
                                            <i class="icon fa fa-file-excel-o"></i>
                                        </a>
                                    </li>
                                    <li class="dropdown">
                                        <a href="#" id="image" class="tip" title=""
                                            data-original-title="Save as Image">
                                            <i class="icon fa fa-file-picture-o"></i>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                        <div class="box-content">
                            <div class="row">
                                <div class="col-lg-12">
                                    <p class="introtext">Please customize the report below</p>

                                    <div id="form" style="display: none;">

                                        <form action="" method="post">
                                            <div class="row">

                                                <div class="col-sm-4">
                                                    
                                                </div>
                                                <div class="col-sm-4">
                                                </div>
                                                <div class="col-sm-4">
                                                    <div class="form-group">
                                                        <label class="control-label" for="warehouse">Warehouse</label>
                                                        <div class="select2-container form-control select input-xs"
                                                            id="s2id_warehouse"><a href="javascript:void(0)"
                                                                class="select2-choice" tabindex="-1"> <span
                                                                    class="select2-chosen" id="select2-chosen-3">Select
                                                                    Warehouse</span><abbr
                                                                    class="select2-search-choice-close"></abbr> <span
                                                                    class="select2-arrow" role="presentation"><b
                                                                        role="presentation"></b></span></a><label
                                                                for="s2id_autogen3"
                                                                class="select2-offscreen">Warehouse</label><input
                                                                class="select2-focusser select2-offscreen input-xs"
                                                                type="text" aria-haspopup="true" role="button"
                                                                aria-labelledby="select2-chosen-3" id="s2id_autogen3">
                                                            <div
                                                                class="select2-drop select2-display-none select2-with-searchbox">
                                                                <div class="select2-search"> <label
                                                                        for="s2id_autogen3_search"
                                                                        class="select2-offscreen">Warehouse</label>
                                                                    <input type="text" autocomplete="off" autocorrect="off"
                                                                        autocapitalize="off" spellcheck="false"
                                                                        class="select2-input input-xs" role="combobox"
                                                                        aria-expanded="true" aria-autocomplete="list"
                                                                        aria-owns="select2-results-3"
                                                                        id="s2id_autogen3_search" placeholder="">
                                                                </div>
                                                                <ul class="select2-results" role="listbox"
                                                                    id="select2-results-3"> </ul>
                                                            </div>
                                                        </div><select name="warehouse" class="form-control select input-xs"
                                                            id="warehouse" data-placeholder="Select Warehouse" tabindex="-1"
                                                            title="Warehouse" style="display: none;">
                                                            <option value="" selected="selected">Select Warehouse
                                                            </option>
                                                            <option value="6">Azan Wholesale</option>
                                                            <option value="7">Eurasia Supplies</option>
                                                            <option value="8">Shop Eurasia Supplies</option>
                                                            <option value="9">Eurasia SKS Shop</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-sm-4">
                                                    <div class="form-group">
                                                        <label for="serial">Serial Number</label> <input type="text"
                                                            name="serial" value="" class="form-control tip input-xs"
                                                            id="serial" data-original-title="" title="">
                                                    </div>
                                                </div>
                                                <div class="col-sm-4">
                                                    <div class="form-group">
                                                        <label for="start_date">Start Date</label> <input type="text"
                                                            name="start_date" value=""
                                                            class="form-control datetime input-xs" id="start_date">
                                                    </div>
                                                </div>
                                                <div class="col-sm-4">
                                                    <div class="form-group">
                                                        <label for="end_date">End Date</label> <input type="text"
                                                            name="end_date" value="" class="form-control datetime input-xs"
                                                            id="end_date">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <div class="controls"> <input type="submit" name="submit_sale_report"
                                                        value="Submit" class="btn btn-primary input-xs">
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                    <div class="clearfix"></div>

                                    <div class="table-responsive">
                                        <div>

                                            <table
                                                class="table table-bordered table-hover table-striped table-condensed reports-table reports-table ">
                                                <thead>
                                                    <tr role="row">
                                                        <th>Date</th>
                                                        <th>Reference No</th>
                                                        <th>Biller</th>
                                                        <th>Customer</th>
                                                        <th>Product (Qty)</th>
                                                        <th>Grand Total</th>
                                                        <th>Paid</th>
                                                        <th>Balance</th>
                                                        <th>Payment Status</th>
                                                    </tr>
                                                </thead>

                                                <tfoot class="dtFilter">
                                                    <tr class="active">
                                                        <th></th>
                                                        <th> </th>
                                                        <th></th>
                                                        <th></th>
                                                        <th>Product (Qty)</th>
                                                        <th>
                                                            <div class="text-right">108,320.00</div>
                                                        </th>
                                                        <th>
                                                            <div class="text-right">50,000.00</div>
                                                        </th>
                                                        <th>
                                                            <div class="text-right">58,320.00</div>
                                                        </th>
                                                        <th></th>
                                                    </tr>
                                                </tfoot>
                                                <tbody role="alert" aria-live="polite" aria-relevant="all">
                                                    <tr>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                    </tr>
                                                </tbody>
                                            </table>

                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>

                </div>
                <div id="return-con" class="tab-pane active">


                    <script type="text/javascript">
                        $(document).ready(function() {
                            $('#form').hide();
                            $('.toggle_down').click(function() {
                                $("#form").slideDown();
                                return false;
                            });
                            $('.toggle_up').click(function() {
                                $("#form").slideUp();
                                return false;
                            });
                        });
                    </script>

                    <div class="box sales-table">
                        <div class="box-header">
                            <h2 class="blue"><i class="fa-fw fa fa-heart nb"></i>Customer Return Report </h2>

                            <div class="box-icon">
                                <ul class="btn-tasks">
                                    <li class="dropdown">
                                        <a href="#" class="toggle_up tip" title="" data-original-title="Hide Form">
                                            <i class="icon fa fa-toggle-up"></i>
                                        </a>
                                    </li>
                                    <li class="dropdown">
                                        <a href="#" class="toggle_down tip" title="" data-original-title="Show Form">
                                            <i class="icon fa fa-toggle-down"></i>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                            <div class="box-icon">
                                <ul class="btn-tasks">
                                    <li class="dropdown">
                                        <a href="#" id="xls" class="tip" title=""
                                            data-original-title="Download as XLS">
                                            <i class="icon fa fa-file-excel-o"></i>
                                        </a>
                                    </li>
                                    <li class="dropdown">
                                        <a href="#" id="image" class="tip" title=""
                                            data-original-title="Save as Image">
                                            <i class="icon fa fa-file-picture-o"></i>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                        <div class="box-content">
                            <div class="row">
                                <div class="col-lg-12">
                                    <p class="introtext">Please customize the report below</p>

                                    <div id="form" style="display: none;">

                                        <form action="" method="post">
                                            <div class="row">

                                                <div class="col-sm-4">
                                                    
                                                </div>
                                                <div class="col-sm-4">
                                                </div>
                                                <div class="col-sm-4">
                                                    <div class="form-group">
                                                        <label class="control-label" for="warehouse">Warehouse</label>
                                                        <div class="select2-container form-control select input-xs"
                                                            id="s2id_warehouse"><a href="javascript:void(0)"
                                                                class="select2-choice" tabindex="-1"> <span
                                                                    class="select2-chosen" id="select2-chosen-3">Select
                                                                    Warehouse</span><abbr
                                                                    class="select2-search-choice-close"></abbr> <span
                                                                    class="select2-arrow" role="presentation"><b
                                                                        role="presentation"></b></span></a><label
                                                                for="s2id_autogen3"
                                                                class="select2-offscreen">Warehouse</label><input
                                                                class="select2-focusser select2-offscreen input-xs"
                                                                type="text" aria-haspopup="true" role="button"
                                                                aria-labelledby="select2-chosen-3" id="s2id_autogen3">
                                                            <div
                                                                class="select2-drop select2-display-none select2-with-searchbox">
                                                                <div class="select2-search"> <label
                                                                        for="s2id_autogen3_search"
                                                                        class="select2-offscreen">Warehouse</label>
                                                                    <input type="text" autocomplete="off" autocorrect="off"
                                                                        autocapitalize="off" spellcheck="false"
                                                                        class="select2-input input-xs" role="combobox"
                                                                        aria-expanded="true" aria-autocomplete="list"
                                                                        aria-owns="select2-results-3"
                                                                        id="s2id_autogen3_search" placeholder="">
                                                                </div>
                                                                <ul class="select2-results" role="listbox"
                                                                    id="select2-results-3"> </ul>
                                                            </div>
                                                        </div><select name="warehouse" class="form-control select input-xs"
                                                            id="warehouse" data-placeholder="Select Warehouse" tabindex="-1"
                                                            title="Warehouse" style="display: none;">
                                                            <option value="" selected="selected">Select Warehouse
                                                            </option>
                                                            <option value="6">Azan Wholesale</option>
                                                            <option value="7">Eurasia Supplies</option>
                                                            <option value="8">Shop Eurasia Supplies</option>
                                                            <option value="9">Eurasia SKS Shop</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-sm-4">
                                                    <div class="form-group">
                                                        <label for="serial">Serial Number</label> <input type="text"
                                                            name="serial" value="" class="form-control tip input-xs"
                                                            id="serial" data-original-title="" title="">
                                                    </div>
                                                </div>
                                                <div class="col-sm-4">
                                                    <div class="form-group">
                                                        <label for="start_date">Start Date</label> <input type="text"
                                                            name="start_date" value=""
                                                            class="form-control datetime input-xs" id="start_date">
                                                    </div>
                                                </div>
                                                <div class="col-sm-4">
                                                    <div class="form-group">
                                                        <label for="end_date">End Date</label> <input type="text"
                                                            name="end_date" value="" class="form-control datetime input-xs"
                                                            id="end_date">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <div class="controls"> <input type="submit" name="submit_sale_report"
                                                        value="Submit" class="btn btn-primary input-xs">
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                    <div class="clearfix"></div>

                                    <div class="table-responsive">
                                        <div>

                                            <table
                                                class="table table-bordered table-hover table-striped table-condensed reports-table reports-table ">
                                                <thead>
                                                    <tr role="row">
                                                        <th>Date</th>
                                                        <th>Reference No</th>
                                                        <th>Biller</th>
                                                        <th>Customer</th>
                                                        <th>Product (Qty)</th>
                                                        <th>Grand Total</th>
                                                        <th>Paid</th>
                                                        <th>Balance</th>
                                                        <th>Payment Status</th>
                                                    </tr>
                                                </thead>

                                                <tfoot class="dtFilter">
                                                    <tr class="active">
                                                        <th></th>
                                                        <th> </th>
                                                        <th></th>
                                                        <th></th>
                                                        <th>Product (Qty)</th>
                                                        <th>
                                                            <div class="text-right">108,320.00</div>
                                                        </th>
                                                        <th>
                                                            <div class="text-right">50,000.00</div>
                                                        </th>
                                                        <th>
                                                            <div class="text-right">58,320.00</div>
                                                        </th>
                                                        <th></th>
                                                    </tr>
                                                </tfoot>
                                                <tbody role="alert" aria-live="polite" aria-relevant="all">
                                                    <tr>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                    </tr>
                                                </tbody>
                                            </table>

                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>

                </div>
                <div id="payments-con" class="tab-pane">

                    {{-- <script>
                        $(document).ready(function() {
                            var pb = {
                                "cash": "Cash",
                                "CC": "Credit Card",
                                "Cheque": "Cheque",
                                "paypal_pro": "Paypal Pro",
                                "stripe": "Stripe",
                                "gift_card": "Gift Card",
                                "deposit": "Deposit",
                                "authorize": "Authorize.net"
                            };

                            function paid_by(x) {
                                return (x != null) ? (pb[x] ? pb[x] : x) : x;
                            }

                            oTable = $('#PayRData').dataTable({
                                "aaSorting": [
                                    [0, "desc"]
                                ],
                                "aLengthMenu": [
                                    [10, 25, 50, 100, -1],
                                    [10, 25, 50, 100, "All"]
                                ],
                                "iDisplayLength": 25,
                                'bProcessing': true,
                                'bServerSide': true,
                                'sAjaxSource': 'http://localhost/azanwholesale/admin/reports/getPaymentsReport/?v=1&customer=256',
                                'fnServerData': function(sSource, aoData, fnCallback) {
                                    aoData.push({
                                        "name": "token",
                                        "value": "b5debc447a2dc7e1b2e71ea5b849e36e"
                                    });
                                    $.ajax({
                                        'dataType': 'json',
                                        'type': 'POST',
                                        'url': sSource,
                                        'data': aoData,
                                        'success': fnCallback
                                    });
                                },
                                "aoColumns": [{
                                    "mRender": fld
                                }, null, null, {
                                    "bVisible": false
                                }, {
                                    "mRender": paid_by
                                }, {
                                    "mRender": currencyFormat
                                }, {
                                    "mRender": row_status
                                }],
                                'fnRowCallback': function(nRow, aData, iDisplayIndex) {
                                    nRow.id = aData[7];
                                    nRow.className = "payment_link";
                                    if (aData[6] == 'returned') {
                                        nRow.className = "payment_link danger";
                                    }
                                    return nRow;
                                },
                                "fnFooterCallback": function(nRow, aaData, iStart, iEnd, aiDisplay) {
                                    var total = 0;
                                    for (var i = 0; i < aaData.length; i++) {
                                        total += parseFloat(aaData[aiDisplay[i]][5]);
                                    }
                                    var nCells = nRow.getElementsByTagName('th');
                                    nCells[4].innerHTML = currencyFormat(parseFloat(total));
                                }
                            }).fnSetFilteringDelay().dtFilter([{
                                    column_number: 0,
                                    filter_default_label: "[Date (yyyy-mm-dd)]",
                                    filter_type: "text",
                                    data: []
                                },
                                {
                                    column_number: 1,
                                    filter_default_label: "[Payment Reference]",
                                    filter_type: "text",
                                    data: []
                                },
                                {
                                    column_number: 2,
                                    filter_default_label: "[Sale Reference]",
                                    filter_type: "text",
                                    data: []
                                },
                                {
                                    column_number: 4,
                                    filter_default_label: "[Paid by]",
                                    filter_type: "text",
                                    data: []
                                },
                                {
                                    column_number: 6,
                                    filter_default_label: "[Type]",
                                    filter_type: "text",
                                    data: []
                                },
                            ], "footer");
                        });
                    </script> --}}
                    <script type="text/javascript">
                        $(document).ready(function() {
                            $('#payform').hide();
                            $('.paytoggle_down').click(function() {
                                $("#payform").slideDown();
                                return false;
                            });
                            $('.paytoggle_up').click(function() {
                                $("#payform").slideUp();
                                return false;
                            });
                        });
                    </script>

                    <div class="box payments-table">
                        <div class="box-header">
                            <h2 class="blue"><i class="fa-fw fa fa-money nb"></i>Customer Payments Report
                            </h2>

                            <div class="box-icon">
                                <ul class="btn-tasks">
                                    <li class="dropdown">
                                        <a href="#" class="paytoggle_up tip" title="" data-original-title="Hide Form">
                                            <i class="icon fa fa-toggle-up"></i>
                                        </a>
                                    </li>
                                    <li class="dropdown">
                                        <a href="#" class="paytoggle_down tip" title="" data-original-title="Show Form">
                                            <i class="icon fa fa-toggle-down"></i>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                            <div class="box-icon">
                                <ul class="btn-tasks">
                                    <li class="dropdown">
                                        <a href="#" id="pdf1" class="tip" title=""
                                            data-original-title="Download as PDF">
                                            <i class="icon fa fa-file-pdf-o"></i>
                                        </a>
                                    </li>
                                    <li class="dropdown">
                                        <a href="#" id="xls1" class="tip" title=""
                                            data-original-title="Download as XLS">
                                            <i class="icon fa fa-file-excel-o"></i>
                                        </a>
                                    </li>
                                    <li class="dropdown">
                                        <a href="#" id="image1" class="tip" title=""
                                            data-original-title="Save as Image">
                                            <i class="icon fa fa-file-picture-o"></i>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                        <div class="box-content">
                            <div class="row">
                                <div class="col-lg-12">
                                    <p class="introtext">Please customize the report below</p>

                                    <div id="payform" style="display: none;">

                                        <form action="">
                                            <div class="row">
                                                <div class="col-sm-4">
                                                    <div class="form-group">
                                                        <label for="start_date">Start Date</label> <input type="text"
                                                            name="pay_start_date" value=""
                                                            class="form-control date input-xs" id="start_date">
                                                    </div>
                                                </div>
                                                <div class="col-sm-4">
                                                    <div class="form-group">
                                                        <label for="end_date">End Date</label> <input type="text"
                                                            name="pay_end_date" value="" class="form-control date input-xs"
                                                            id="end_date">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <div class="controls"> <input type="submit"
                                                        name="submit_payment_report" value="Submit"
                                                        class="btn btn-primary input-xs">
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                    <div class="clearfix"></div>

                                    <div class="table-responsive">
                                            <table id="PayRData"
                                                class="table table-bordered table-hover table-striped table-condensed reports-table reports-table dataTable"
                                                style="width: 100%;">

                                                <thead>
                                                    <tr role="row">
                                                        <th>Date</th>
                                                        <th>Payment Reference</th>
                                                        <th>Sale Reference</th>
                                                        <th>Paid by</th>
                                                        <th>Amount</th>
                                                        <th>Type</th>
                                                    </tr>
                                                </thead>

                                                <tfoot class="dtFilter">
                                                    <tr></tr>
                                                </tfoot>
                                                <tbody>
                                                    <tr>
                                                        <td class="">17/02/2021 15:33:00</td>
                                                        <td class="">IPAY2021/02/0776</td>
                                                        <td class="">SALE2021/02/0845</td>
                                                        <td class="">Cash</td>
                                                        <td class="">
                                                            <div class="text-right">50,000.00</div>
                                                        </td>
                                                        <td class="">
                                                            <div class="text-center"><span
                                                                    class="row_status label label-success">Received</span>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
                <div id="quotes-con" class="tab-pane">
                    {{-- <script type="text/javascript">
                        $(document).ready(function() {
                            oTable = $('#QuRData').dataTable({
                                "aaSorting": [
                                    [0, "desc"]
                                ],
                                "aLengthMenu": [
                                    [10, 25, 50, 100, -1],
                                    [10, 25, 50, 100, "All"]
                                ],
                                "iDisplayLength": 25,
                                'bProcessing': true,
                                'bServerSide': true,
                                'sAjaxSource': 'http://localhost/azanwholesale/admin/reports/getQuotesReport/?v=1&customer=256',
                                'fnServerData': function(sSource, aoData, fnCallback) {
                                    aoData.push({
                                        "name": "token",
                                        "value": "b5debc447a2dc7e1b2e71ea5b849e36e"
                                    });
                                    $.ajax({
                                        'dataType': 'json',
                                        'type': 'POST',
                                        'url': sSource,
                                        'data': aoData,
                                        'success': fnCallback
                                    });
                                },
                                "aoColumns": [{
                                    "mRender": fld
                                }, null, null, null, {
                                    "bSearchable": false,
                                    "mRender": pqFormat
                                }, {
                                    "mRender": currencyFormat
                                }, {
                                    "mRender": row_status
                                }],
                            }).fnSetFilteringDelay().dtFilter([{
                                    column_number: 0,
                                    filter_default_label: "[Date (yyyy-mm-dd)]",
                                    filter_type: "text",
                                    data: []
                                },
                                {
                                    column_number: 1,
                                    filter_default_label: "[Reference No]",
                                    filter_type: "text",
                                    data: []
                                },
                                {
                                    column_number: 2,
                                    filter_default_label: "[Biller]",
                                    filter_type: "text",
                                    data: []
                                },
                                {
                                    column_number: 3,
                                    filter_default_label: "[Customer]",
                                    filter_type: "text",
                                    data: []
                                },
                                {
                                    column_number: 5,
                                    filter_default_label: "[Grand Total]",
                                    filter_type: "text",
                                    data: []
                                },
                                {
                                    column_number: 6,
                                    filter_default_label: "[Status]",
                                    filter_type: "text",
                                    data: []
                                },
                            ], "footer");
                        });
                    </script> --}}
                    <div class="box">
                        <div class="box-header">
                            <h2 class="blue"><i class="fa-fw fa fa-heart-o nb"></i>Quotations </h2>

                            <div class="box-icon">
                                <ul class="btn-tasks">
                                    <li class="dropdown">
                                        <a href="#" id="pdf1" class="tip" title=""
                                            data-original-title="Download as PDF">
                                            <i class="icon fa fa-file-pdf-o"></i>
                                        </a>
                                    </li>
                                    <li class="dropdown">
                                        <a href="#" id="xls1" class="tip" title=""
                                            data-original-title="Download as XLS">
                                            <i class="icon fa fa-file-excel-o"></i>
                                        </a>
                                    </li>
                                    <li class="dropdown">
                                        <a href="#" id="image1" class="tip image" title=""
                                            data-original-title="Save as Image">
                                            <i class="icon fa fa-file-picture-o"></i>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                        <div class="box-content">
                            <div class="row">
                                <div class="col-lg-12">
                                    <p class="introtext">Please use the table below to navigate or filter the
                                        results. You can download the table as excel and pdf.</p>

                                    <div class="table-responsive">

                                        <table id="" class="table table-bordered table-hover table-striped">
                                            <thead>
                                                <tr role="row">
                                                    <th>Date</th>
                                                    <th>Reference No</th>
                                                    <th>Biller</th>
                                                    <th>Customer</th>
                                                    <th>Product (Qty)</th>
                                                    <th>Grand Total</th>
                                                    <th>Status</th>
                                                </tr>
                                            </thead>

                                            <tfoot class="">

                                            </tfoot>
                                            <tbody>
                                                <tr class="odd">
                                                    <td>No dataavailable in table</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div id="deposits-con" class="tab-pane">
                    {{-- <script type="text/javascript">
                        $(document).ready(function() {
                            oTable = $('#DepData').dataTable({
                                "aaSorting": [
                                    [0, "desc"]
                                ],
                                "aLengthMenu": [
                                    [10, 25, 50, 100, -1],
                                    [10, 25, 50, 100, "All"]
                                ],
                                "iDisplayLength": 25,
                                'bProcessing': true,
                                'bServerSide': true,
                                'sAjaxSource': 'http://localhost/azanwholesale/admin/reports/get_deposits/256',
                                'fnServerData': function(sSource, aoData, fnCallback) {
                                    aoData.push({
                                        "name": "token",
                                        "value": "b5debc447a2dc7e1b2e71ea5b849e36e"
                                    });
                                    $.ajax({
                                        'dataType': 'json',
                                        'type': 'POST',
                                        'url': sSource,
                                        'data': aoData,
                                        'success': fnCallback
                                    });
                                },
                                "aoColumns": [{
                                    "mRender": fld
                                }, {
                                    "mRender": currencyFormat
                                }, null, null, {
                                    "mRender": decode_html
                                }]
                            }).fnSetFilteringDelay().dtFilter([{
                                    column_number: 0,
                                    filter_default_label: "[Date (yyyy-mm-dd)]",
                                    filter_type: "text",
                                    data: []
                                },
                                {
                                    column_number: 1,
                                    filter_default_label: "[Amount]",
                                    filter_type: "text",
                                    data: []
                                },
                                {
                                    column_number: 2,
                                    filter_default_label: "[Paid by]",
                                    filter_type: "text",
                                    data: []
                                },
                                {
                                    column_number: 3,
                                    filter_default_label: "[Created by]",
                                    filter_type: "text",
                                    data: []
                                },
                                {
                                    column_number: 4,
                                    filter_default_label: "[Note]",
                                    filter_type: "text",
                                    data: []
                                },
                            ], "footer");
                        });
                    </script> --}}
                    <div class="box">
                        <div class="box-header">
                            <h2 class="blue"><i class="fa-fw fa fa-heart-o nb"></i>Quotations </h2>

                            <div class="box-icon">
                                <ul class="btn-tasks">
                                    <li class="dropdown">
                                        <a href="#" id="pdf1" class="tip" title=""
                                            data-original-title="Download as PDF">
                                            <i class="icon fa fa-file-pdf-o"></i>
                                        </a>
                                    </li>
                                    <li class="dropdown">
                                        <a href="#" id="xls1" class="tip" title=""
                                            data-original-title="Download as XLS">
                                            <i class="icon fa fa-file-excel-o"></i>
                                        </a>
                                    </li>
                                    <li class="dropdown">
                                        <a href="#" id="image1" class="tip image" title=""
                                            data-original-title="Save as Image">
                                            <i class="icon fa fa-file-picture-o"></i>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                        <div class="box-content">
                            <div class="row">
                                <div class="col-lg-12">
                                    <p class="introtext">Please use the table below to navigate or filter the
                                        results. You can download the table as excel and pdf.</p>

                                    <div class="table-responsive">
                                        <table id=""
                                            class="table table-bordered table-condensed table-hover table-striped">
                                            <thead>
                                                <tr class="primary">
                                                    <th>Date</th>
                                                    <th>Amount</th>
                                                    <th>Paid by</th>
                                                    <th>Created by</th>
                                                    <th>Note</th>
                                                </tr>
                                            </thead>

                                            <tfoot>
                                                <tr class="primary">
                                                </tr>
                                            </tfoot>
                                            <tbody>
                                                <tr class="odd">
                                                    <td>No data available in table</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <script type="text/javascript" src="{{ asset('admin/js/html2canvas.min.js') }}">
            </script>
            <script type="text/javascript">
                $(document).ready(function() {
                    $('#pdf').click(function(event) {
                        event.preventDefault();
                        window.location.href =
                            "http://localhost/azanwholesale/admin/reports/getSalesReport/pdf/?v=1&customer=256";
                        return false;
                    });
                    $('#xls').click(function(event) {
                        event.preventDefault();
                        window.location.href =
                            "http://localhost/azanwholesale/admin/reports/getSalesReport/0/xls/?v=1&customer=256";
                        return false;
                    });
                    $('#image').click(function(event) {
                        event.preventDefault();
                        html2canvas($('.sales-table'), {
                            onrendered: function(canvas) {
                                openImg(canvas.toDataURL());
                            }
                        });
                        return false;
                    });
                    $('#pdf1').click(function(event) {
                        event.preventDefault();
                        window.location.href =
                            "http://localhost/azanwholesale/admin/reports/getPaymentsReport/pdf/?v=1&customer=256";
                        return false;
                    });
                    $('#xls1').click(function(event) {
                        event.preventDefault();
                        window.location.href =
                            "http://localhost/azanwholesale/admin/reports/getPaymentsReport/0/xls/?v=1&customer=256";
                        return false;
                    });
                    $('#image1').click(function(event) {
                        event.preventDefault();
                        html2canvas($('.payments-table'), {
                            onrendered: function(canvas) {
                                openImg(canvas.toDataURL());
                            }
                        });
                        return false;
                    });
                });
            </script>
            <div class="clearfix"></div>
        </div>
    </div>
    </div>
    <div class="modal fade" id="customerModalView" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                    <button type="button" class="btn btn-xs btn-default no-print pull-right" style="margin-right:15px;"
                        onclick="window.print();">
                        <i class="fa fa-print"></i> Print </button>
                    <h4 class="modal-title" id="myModalLabel">Customer Details</h4>
                </div>
                <div class="modal-body">

                    <span id="details_content"></span>


                    <script type="text/javascript">
                        $(document).ready(function() {
                            $('.tip').tooltip();
                        });
                    </script>
                </div>
            </div>
        </div>
    </div>
    {{-- End Insert Modal --}}
@endsection

{{-- @push('select2_scripts')
    <script type="text/javascript" src="{{ asset('admin') }}/js/select2.min.js"></script>
@endpush --}}
