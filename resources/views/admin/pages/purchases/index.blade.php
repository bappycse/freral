@extends('admin.layouts.master')
@section('title')
Purchase List
@endsection
@section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="http://localhost/azanwholesale/">Home</a></li>
                <li class="active">Purchases</li>
                <li class="right_log hidden-xs">
                    Your IP Address ::1 <span class="hidden-sm">( Last login at: 14/11/2021 18:13 )</span> </li>
            </ul>
        </div>
    </div>
    <div class="row">
        <div class="col-lg-12">
            <div class="alerts-con"></div>
            <script>
                $(document).ready(function() {
                    oTable = $('#POData').dataTable({
                        "aaSorting": [
                            [1, "desc"],
                            [2, "desc"]
                        ],
                        "aLengthMenu": [
                            [10, 25, 50, 100, -1],
                            [10, 25, 50, 100, "All"]
                        ],
                        "iDisplayLength": 25,
                        'bProcessing': true,
                        'bServerSide': true,
                        'sAjaxSource': 'http://localhost/azanwholesale/admin/purchases/getPurchases',
                        'fnServerData': function(sSource, aoData, fnCallback) {
                            aoData.push({
                                "name": "token",
                                "value": "fa9ea494c5ea19c72d9cf1a4d6ce4074"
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
                            "bSortable": false,
                            "mRender": checkbox
                        }, {
                            "mRender": fld
                        }, null, null, {
                            "mRender": row_status
                        }, {
                            "mRender": currencyFormat
                        }, {
                            "mRender": currencyFormat
                        }, {
                            "mRender": currencyFormat
                        }, {
                            "mRender": pay_status
                        }, {
                            "bSortable": false,
                            "mRender": attachment
                        }, {
                            "bSortable": false
                        }],
                        'fnRowCallback': function(nRow, aData, iDisplayIndex) {
                            var oSettings = oTable.fnSettings();
                            nRow.id = aData[0];
                            nRow.className = "purchase_link";
                            return nRow;
                        },
                        "fnFooterCallback": function(nRow, aaData, iStart, iEnd, aiDisplay) {
                            var total = 0,
                                paid = 0,
                                balance = 0;
                            for (var i = 0; i < aaData.length; i++) {
                                total += parseFloat(aaData[aiDisplay[i]][5]);
                                paid += parseFloat(aaData[aiDisplay[i]][6]);
                                balance += parseFloat(aaData[aiDisplay[i]][7]);
                            }
                            var nCells = nRow.getElementsByTagName('th');
                            nCells[5].innerHTML = currencyFormat(total);
                            nCells[6].innerHTML = currencyFormat(paid);
                            nCells[7].innerHTML = currencyFormat(balance);
                        }
                    }).fnSetFilteringDelay().dtFilter([{
                            column_number: 1,
                            filter_default_label: "[Date (yyyy-mm-dd)]",
                            filter_type: "text",
                            data: []
                        },
                        {
                            column_number: 2,
                            filter_default_label: "[Reference No]",
                            filter_type: "text",
                            data: []
                        },
                        {
                            column_number: 3,
                            filter_default_label: "[Supplier]",
                            filter_type: "text",
                            data: []
                        },
                        {
                            column_number: 4,
                            filter_default_label: "[Purchase Status]",
                            filter_type: "text",
                            data: []
                        },
                        {
                            column_number: 8,
                            filter_default_label: "[Payment Status]",
                            filter_type: "text",
                            data: []
                        },
                    ], "footer");

                });
            </script>

            <form action="http://localhost/azanwholesale/admin/purchases/purchase_actions" id="action-form" method="post"
                accept-charset="utf-8">
                <input type="hidden" name="token" value="fa9ea494c5ea19c72d9cf1a4d6ce4074" class="input-xs">
                <div class="box">
                    <div class="box-header">
                        <h2 class="blue"><i class="fa-fw fa fa-star"></i>Purchases (All Warehouses) </h2>

                        <div class="box-icon">
                            <ul class="btn-tasks">
                                <li class="dropdown">
                                    <a data-toggle="dropdown" class="dropdown-toggle" href="#"><i
                                            class="icon fa fa-tasks tip" data-placement="left" title=""
                                            data-original-title="Actions"></i></a>
                                    <ul class="dropdown-menu pull-right tasks-menus" role="menu" aria-labelledby="dLabel">
                                        <li>
                                            <a href="http://localhost/azanwholesale/admin/purchases/add">
                                                <i class="fa fa-plus-circle"></i> Add Purchase </a>
                                        </li>
                                        <li>
                                            <a href="#" id="excel" data-action="export_excel">
                                                <i class="fa fa-file-excel-o"></i> Export to Excel file </a>
                                        </li>
                                        <li>
                                            <a href="#" id="combine" data-action="combine">
                                                <i class="fa fa-file-pdf-o"></i> Combine to pdf </a>
                                        </li>
                                        <li class="divider"></li>
                                        <li>
                                            <a href="#" class="bpo" title="<b>Delete Purchases</b>"
                                                data-content="<p>Are you sure?</p><button type='button' class='btn btn-danger' id='delete' data-action='delete'>Yes I'm sure</a> <button class='btn bpo-close'>No</button>"
                                                data-html="true" data-placement="left">
                                                <i class="fa fa-trash-o"></i> Delete Purchases </a>
                                        </li>
                                    </ul>
                                </li>
                                <li class="dropdown">
                                    <a data-toggle="dropdown" class="dropdown-toggle" href="#"><i
                                            class="icon fa fa-building-o tip" data-placement="left" title=""
                                            data-original-title="Warehouses"></i></a>
                                    <ul class="dropdown-menu pull-right tasks-menus" role="menu" aria-labelledby="dLabel">
                                        <li><a href="http://localhost/azanwholesale/admin/purchases"><i
                                                    class="fa fa-building-o"></i> All Warehouses</a></li>
                                        <li class="divider"></li>
                                        <li><a href="http://localhost/azanwholesale/admin/purchases/6"><i
                                                    class="fa fa-building"></i>Azan Wholesale</a></li>
                                        <li><a href="http://localhost/azanwholesale/admin/purchases/7"><i
                                                    class="fa fa-building"></i>Eurasia Supplies</a></li>
                                        <li><a href="http://localhost/azanwholesale/admin/purchases/8"><i
                                                    class="fa fa-building"></i>Shop Eurasia Supplies</a></li>
                                        <li><a href="http://localhost/azanwholesale/admin/purchases/9"><i
                                                    class="fa fa-building"></i>Eurasia SKS Shop</a></li>
                                    </ul>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="box-content">
                        <div class="row">
                            <div class="col-lg-12">

                                <p class="introtext">Please use the table below to navigate or filter the results.
                                    You can download the table as excel and pdf.</p>

                                <div class="table-responsive">
                                    <div id="POData_wrapper" class="dataTables_wrapper form-inline" role="grid">
                                        <div class="row">
                                            <div class="col-md-6 text-left">
                                                <div id="POData_length" class="dataTables_length"><label>Show <div
                                                            class="select2-container select input-xs" id="s2id_autogen1"><a
                                                                href="javascript:void(0)" class="select2-choice"
                                                                tabindex="-1"> <span class="select2-chosen"
                                                                    id="select2-chosen-2">25</span><abbr
                                                                    class="select2-search-choice-close"></abbr> <span
                                                                    class="select2-arrow" role="presentation"><b
                                                                        role="presentation"></b></span></a><label
                                                                for="s2id_autogen2" class="select2-offscreen"></label><input
                                                                class="select2-focusser select2-offscreen input-xs"
                                                                type="text" aria-haspopup="true" role="button"
                                                                aria-labelledby="select2-chosen-2" id="s2id_autogen2">
                                                            <div
                                                                class="select2-drop select2-display-none select2-with-searchbox">
                                                                <div class="select2-search"> <label
                                                                        for="s2id_autogen2_search"
                                                                        class="select2-offscreen"></label> <input
                                                                        type="text" autocomplete="off" autocorrect="off"
                                                                        autocapitalize="off" spellcheck="false"
                                                                        class="select2-input input-xs" role="combobox"
                                                                        aria-expanded="true" aria-autocomplete="list"
                                                                        aria-owns="select2-results-2"
                                                                        id="s2id_autogen2_search" placeholder=""> </div>
                                                                <ul class="select2-results" role="listbox"
                                                                    id="select2-results-2"> </ul>
                                                            </div>
                                                        </div><select size="1" name="POData_length" aria-controls="POData"
                                                            tabindex="-1" title="" class="select input-xs"
                                                            style="display: none;">
                                                            <option value="10">10</option>
                                                            <option value="25" selected="selected">25</option>
                                                            <option value="50">50</option>
                                                            <option value="100">100</option>
                                                            <option value="-1">All</option>
                                                        </select> </label></div>
                                            </div>
                                            <div class="col-md-6 text-right">
                                                <div class="dataTables_filter" id="POData_filter"><label>Search <input
                                                            type="text" aria-controls="POData"
                                                            class="input-xs"></label></div>
                                            </div>
                                            <div id="POData_processing" class="dataTables_processing"
                                                style="visibility: hidden;">Processing...</div>
                                        </div>
                                        <table id="POData" cellpadding="0" cellspacing="0" border="0"
                                            class="table table-bordered table-hover table-striped dataTable"
                                            aria-describedby="POData_info">
                                            <thead>
                                                <tr class="active" role="row">
                                                    <th style="min-width: 30px; width: 12px; text-align: center;"
                                                        class="sorting_disabled" role="columnheader" rowspan="1" colspan="1"
                                                        aria-label="
                            
                        ">
                                                        <div class="icheckbox_square-blue" aria-checked="false"
                                                            aria-disabled="false" style="position: relative;"><input
                                                                class="checkbox checkft input-xs" type="checkbox"
                                                                name="check"
                                                                style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"><ins
                                                                class="iCheck-helper"
                                                                style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"></ins>
                                                        </div>
                                                    </th>
                                                    <th class="sorting_desc" role="columnheader" tabindex="0"
                                                        aria-controls="POData" rowspan="1" colspan="1"
                                                        aria-label="Date: activate to sort column ascending"
                                                        style="width: 184px;">Date</th>
                                                    <th class="sorting_desc" role="columnheader" tabindex="0"
                                                        aria-controls="POData" rowspan="1" colspan="1"
                                                        aria-label="Reference No: activate to sort column ascending"
                                                        style="width: 192px;">Reference No</th>
                                                    <th class="sorting" role="columnheader" tabindex="0"
                                                        aria-controls="POData" rowspan="1" colspan="1"
                                                        aria-label="Supplier: activate to sort column ascending"
                                                        style="width: 189px;">Supplier</th>
                                                    <th class="sorting" role="columnheader" tabindex="0"
                                                        aria-controls="POData" rowspan="1" colspan="1"
                                                        aria-label="Purchase Status: activate to sort column ascending"
                                                        style="width: 190px;">Purchase Status</th>
                                                    <th class="sorting" role="columnheader" tabindex="0"
                                                        aria-controls="POData" rowspan="1" colspan="1"
                                                        aria-label="Grand Total: activate to sort column ascending"
                                                        style="width: 187px;">Grand Total</th>
                                                    <th class="sorting" role="columnheader" tabindex="0"
                                                        aria-controls="POData" rowspan="1" colspan="1"
                                                        aria-label="Paid: activate to sort column ascending"
                                                        style="width: 184px;">Paid</th>
                                                    <th class="sorting" role="columnheader" tabindex="0"
                                                        aria-controls="POData" rowspan="1" colspan="1"
                                                        aria-label="Balance: activate to sort column ascending"
                                                        style="width: 124px;">Balance</th>
                                                    <th class="sorting" role="columnheader" tabindex="0"
                                                        aria-controls="POData" rowspan="1" colspan="1"
                                                        aria-label="Payment Status: activate to sort column ascending"
                                                        style="width: 58px;">Payment Status</th>
                                                    <th style="min-width: 30px; width: 12px; text-align: center;"
                                                        class="sorting_disabled" role="columnheader" rowspan="1" colspan="1"
                                                        aria-label=""><i class="fa fa-chain"></i></th>
                                                    <th style="width: 50px;" class="sorting_disabled" role="columnheader"
                                                        rowspan="1" colspan="1" aria-label="Actions">Actions</th>
                                                </tr>
                                            </thead>

                                            <tfoot class="dtFilter">
                                                <tr class="active">
                                                    <th style="min-width:30px; width: 30px; text-align: center;" rowspan="1"
                                                        colspan="1">
                                                        <div class="icheckbox_square-blue" aria-checked="false"
                                                            aria-disabled="false" style="position: relative;"><input
                                                                class="checkbox checkft input-xs" type="checkbox"
                                                                name="check"
                                                                style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"><ins
                                                                class="iCheck-helper"
                                                                style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"></ins>
                                                        </div>
                                                    </th>
                                                    <th rowspan="1" colspan="1">
                                                        <div id="dtFilter-filter-wrapper--POData-1"
                                                            class="dtFilter-filter-wrapper"><input type="text"
                                                                id="dtFilter-filter--POData-1"
                                                                class="dtFilter-filter input-xs"
                                                                onmousedown="dtFilter.stopPropagation(event);"
                                                                onclick="dtFilter.stopPropagation(event);"
                                                                placeholder="[Date (yyyy-mm-dd)]"
                                                                filter_match_mode="contains"
                                                                onkeyup="dtFilter.textKeyUP('-POData', '1');"><button
                                                                type="button" id="dtFilter-filter--POData-1-reset"
                                                                onmousedown="dtFilter.stopPropagation(event);"
                                                                onclick="dtFilter.stopPropagation(event);dtFilter.textKeyUP('-POData', '1', 'clear'); return false;"
                                                                class="dtFilter-filter-reset-button">x</button></div>
                                                    </th>
                                                    <th rowspan="1" colspan="1">
                                                        <div id="dtFilter-filter-wrapper--POData-2"
                                                            class="dtFilter-filter-wrapper"><input type="text"
                                                                id="dtFilter-filter--POData-2"
                                                                class="dtFilter-filter input-xs"
                                                                onmousedown="dtFilter.stopPropagation(event);"
                                                                onclick="dtFilter.stopPropagation(event);"
                                                                placeholder="[Reference No]" filter_match_mode="contains"
                                                                onkeyup="dtFilter.textKeyUP('-POData', '2');"><button
                                                                type="button" id="dtFilter-filter--POData-2-reset"
                                                                onmousedown="dtFilter.stopPropagation(event);"
                                                                onclick="dtFilter.stopPropagation(event);dtFilter.textKeyUP('-POData', '2', 'clear'); return false;"
                                                                class="dtFilter-filter-reset-button">x</button></div>
                                                    </th>
                                                    <th rowspan="1" colspan="1">
                                                        <div id="dtFilter-filter-wrapper--POData-3"
                                                            class="dtFilter-filter-wrapper"><input type="text"
                                                                id="dtFilter-filter--POData-3"
                                                                class="dtFilter-filter input-xs"
                                                                onmousedown="dtFilter.stopPropagation(event);"
                                                                onclick="dtFilter.stopPropagation(event);"
                                                                placeholder="[Supplier]" filter_match_mode="contains"
                                                                onkeyup="dtFilter.textKeyUP('-POData', '3');"><button
                                                                type="button" id="dtFilter-filter--POData-3-reset"
                                                                onmousedown="dtFilter.stopPropagation(event);"
                                                                onclick="dtFilter.stopPropagation(event);dtFilter.textKeyUP('-POData', '3', 'clear'); return false;"
                                                                class="dtFilter-filter-reset-button">x</button></div>
                                                    </th>
                                                    <th rowspan="1" colspan="1">
                                                        <div id="dtFilter-filter-wrapper--POData-4"
                                                            class="dtFilter-filter-wrapper"><input type="text"
                                                                id="dtFilter-filter--POData-4"
                                                                class="dtFilter-filter input-xs"
                                                                onmousedown="dtFilter.stopPropagation(event);"
                                                                onclick="dtFilter.stopPropagation(event);"
                                                                placeholder="[Purchase Status]" filter_match_mode="contains"
                                                                onkeyup="dtFilter.textKeyUP('-POData', '4');"><button
                                                                type="button" id="dtFilter-filter--POData-4-reset"
                                                                onmousedown="dtFilter.stopPropagation(event);"
                                                                onclick="dtFilter.stopPropagation(event);dtFilter.textKeyUP('-POData', '4', 'clear'); return false;"
                                                                class="dtFilter-filter-reset-button">x</button></div>
                                                    </th>
                                                    <th rowspan="1" colspan="1">
                                                        <div class="text-right">7,331,895.00</div>
                                                    </th>
                                                    <th rowspan="1" colspan="1">
                                                        <div class="text-right">16,200.00</div>
                                                    </th>
                                                    <th rowspan="1" colspan="1">
                                                        <div class="text-right">7,315,695.00</div>
                                                    </th>
                                                    <th rowspan="1" colspan="1">
                                                        <div id="dtFilter-filter-wrapper--POData-8"
                                                            class="dtFilter-filter-wrapper"><input type="text"
                                                                id="dtFilter-filter--POData-8"
                                                                class="dtFilter-filter input-xs"
                                                                onmousedown="dtFilter.stopPropagation(event);"
                                                                onclick="dtFilter.stopPropagation(event);"
                                                                placeholder="[Payment Status]" filter_match_mode="contains"
                                                                onkeyup="dtFilter.textKeyUP('-POData', '8');"><button
                                                                type="button" id="dtFilter-filter--POData-8-reset"
                                                                onmousedown="dtFilter.stopPropagation(event);"
                                                                onclick="dtFilter.stopPropagation(event);dtFilter.textKeyUP('-POData', '8', 'clear'); return false;"
                                                                class="dtFilter-filter-reset-button">x</button></div>
                                                    </th>
                                                    <th style="min-width:30px; width: 30px; text-align: center;" rowspan="1"
                                                        colspan="1"><i class="fa fa-chain"></i></th>
                                                    <th style="width:100px; text-align: center;" rowspan="1" colspan="1">
                                                        Actions</th>
                                                </tr>
                                            </tfoot>
                                            <tbody role="alert" aria-live="polite" aria-relevant="all">
                                                <tr class="purchase_link" id="2586">
                                                    <td class="">
                                                        <div class="text-center">
                                                            <div class="icheckbox_square-blue" aria-checked="false"
                                                                aria-disabled="false" style="position: relative;"><input
                                                                    class="checkbox multi-select input-xs" type="checkbox"
                                                                    name="val[]" value="2586"
                                                                    style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"><ins
                                                                    class="iCheck-helper"
                                                                    style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"></ins>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td class=" sorting_1">27/09/2021 12:17:00</td>
                                                    <td class=" sorting_2">PO2478</td>
                                                    <td class="">Jasim Uddin</td>
                                                    <td class="">
                                                        <div class="text-center"><span
                                                                class="row_status label label-success">Received</span>
                                                        </div>
                                                    </td>
                                                    <td class="">
                                                        <div class="text-right">50.00</div>
                                                    </td>
                                                    <td class="">
                                                        <div class="text-right">0.00</div>
                                                    </td>
                                                    <td class="">
                                                        <div class="text-right">50.00</div>
                                                    </td>
                                                    <td class="">
                                                        <div class="text-center"><span
                                                                class="payment_status label label-warning">Pending</span>
                                                        </div>
                                                    </td>
                                                    <td class=""></td>
                                                    <td class="">
                                                        <div class="text-center">
                                                            <div class="btn-group text-left"><button type="button"
                                                                    class="btn btn-default btn-xs btn-primary dropdown-toggle"
                                                                    data-toggle="dropdown">Actions <span
                                                                        class="caret"></span></button>
                                                                <ul class="dropdown-menu pull-right" role="menu">
                                                                    <li><a
                                                                            href="http://localhost/azanwholesale/admin/purchases/view/2586"><i
                                                                                class="fa fa-file-text-o"></i> Purchase
                                                                            Details</a></li>
                                                                    <li><a href="http://localhost/azanwholesale/admin/purchases/payments/2586"
                                                                            data-toggle="modal" data-target="#myModal"><i
                                                                                class="fa fa-money"></i> View
                                                                            Payments</a></li>
                                                                    <li><a href="http://localhost/azanwholesale/admin/purchases/add_payment/2586"
                                                                            data-toggle="modal" data-target="#myModal"><i
                                                                                class="fa fa-money"></i> Add
                                                                            Payment</a></li>
                                                                    <li><a
                                                                            href="http://localhost/azanwholesale/admin/purchases/edit/2586"><i
                                                                                class="fa fa-edit"></i> Edit
                                                                            Purchase</a></li>
                                                                    <li><a
                                                                            href="http://localhost/azanwholesale/admin/purchases/pdf/2586"><i
                                                                                class="fa fa-file-pdf-o"></i> Download
                                                                            as PDF</a></li>
                                                                    <li><a href="http://localhost/azanwholesale/admin/purchases/email/2586"
                                                                            data-toggle="modal" data-target="#myModal"><i
                                                                                class="fa fa-envelope"></i> Email
                                                                            Purchase</a></li>
                                                                    <li><a
                                                                            href="http://localhost/azanwholesale/admin/products/print_barcodes/?purchase=2586"><i
                                                                                class="fa fa-print"></i> Print
                                                                            Barcodes</a></li>
                                                                    <li><a
                                                                            href="http://localhost/azanwholesale/admin/purchases/return_purchase/2586"><i
                                                                                class="fa fa-angle-double-left"></i>
                                                                            Return Purchase</a></li>
                                                                    <li><a href="#" class="po"
                                                                            title="<b>Delete Purchase</b>"
                                                                            data-content="<p>Are you sure?</p><a class='btn btn-danger po-delete' href='http://localhost/azanwholesale/admin/purchases/delete/2586'>Yes I'm sure</a> <button class='btn po-close'>No</button>"
                                                                            rel="popover"><i class="fa fa-trash-o"></i>
                                                                            Delete
                                                                            Purchase</a></li>
                                                                </ul>
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>

                                            </tbody>
                                        </table>
                                        <div class="row">
                                            <div class="col-md-6 text-left">
                                                <div class="dataTables_info" id="POData_info">Showing 1 to 25 of 2,505
                                                    entries</div>
                                            </div>
                                            <div class="col-md-6 text-right">
                                                <div class="dataTables_paginate paging_bootstrap">
                                                    <ul class="pagination pagination-sm">
                                                        <li class="prev disabled"><a href="#"> &lt; Previous</a></li>
                                                        <li class="active"><a href="#">1</a></li>
                                                        <li><a href="#">2</a></li>
                                                        <li><a href="#">3</a></li>
                                                        <li><a href="#">4</a></li>
                                                        <li><a href="#">5</a></li>
                                                        <li class="next"><a href="#">Next &gt; </a></li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div style="display: none;">
                    <input type="hidden" name="form_action" value="" id="form_action" class="input-xs">
                    <input type="submit" name="performAction" value="performAction" id="action-form-submit"
                        class="input-xs">
                </div>
            </form>
            <div class="clearfix"></div>
        </div>
    </div>
@endsection
