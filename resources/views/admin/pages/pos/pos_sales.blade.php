@extends('admin.layouts.master')
@section('title')
Pos Sales
@endsection
@section('content')
<div class="row">
<div class="col-sm-12 col-md-12">
    <ul class="breadcrumb">
        <li><a href="#">Home</a></li>
        <li><a href="#">POS</a></li>
        <li class="active">Pos Sales</li>
        <li class="right_log hidden-xs">
            Your IP Address ::1 <span class="hidden-sm">( Last login at: 04/11/2021 15:11 )</span>
        </li>
    </ul>
</div>
</div>
<div class="box">
<div class="box-header">
    <h2 class="blue"><i class="fa-fw fa fa-folder-open"></i>Pos Sales (All Warehouses)</h2>
    <div class="box-icon">
        <ul class="btn-tasks">
            <li class="dropdown">
                <a data-toggle="dropdown" class="dropdown-toggle" href="#">
                    <i class="icon fa fa-tasks tip" data-placement="left" title="Actions"></i>
                </a>
                <ul class="dropdown-menu pull-right tasks-menus" role="menu" aria-labelledby="dLabel">
                    <li>
                        <a href="#" data-toggle="modal" data-target="#modalSubscriptionForm">
                            <i class="fa fa-plus"></i> Add Sale </a>
                    </li>
                    <li>
                        <a href="#" id="excel" data-action="export_excel">
                            <i class="fa fa-file-excel-o"></i> Export to Excel file </a>
                    </li>
                    <li class="divider"></li>
                    <li>
                        <a href="#" id="delete" data-action="delete">
                            <i class="fa fa-trash-o"></i> Delete Quotation </a>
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
                        <div id="POSData_wrapper" class="dataTables_wrapper form-inline" role="grid">
                            <div class="row">
                                <div class="col-md-6 text-left">
                                    <div id="POSData_length" class="dataTables_length">
                                        <label>
                                            Show
                                            <div class="select2-container select input-xs" id="s2id_autogen1">
                                                <a href="javascript:void(0)" class="select2-choice" tabindex="-1">
                                                    <span class="select2-chosen"
                                                        id="select2-chosen-2">25</span><abbr
                                                        class="select2-search-choice-close"></abbr> <span
                                                        class="select2-arrow" role="presentation"><b
                                                            role="presentation"></b></span></a>
                                                <label for="s2id_autogen2" class="select2-offscreen"></label>
                                                <input
                                                    class="select2-focusser select2-offscreen input-xs" type="text"
                                                    aria-haspopup="true" role="button"
                                                    aria-labelledby="select2-chosen-2" id="s2id_autogen2">
                                                <div
                                                    class="select2-drop select2-display-none select2-with-searchbox">
                                                    <div class="select2-search"> <label for="s2id_autogen2_search"
                                                            class="select2-offscreen"></label> <input type="text"
                                                            autocomplete="off" autocorrect="off"
                                                            autocapitalize="off" spellcheck="false"
                                                            class="select2-input input-xs" role="combobox"
                                                            aria-expanded="true" aria-autocomplete="list"
                                                            aria-owns="select2-results-2" id="s2id_autogen2_search"
                                                            placeholder=""> </div>
                                                    <ul class="select2-results" role="listbox"
                                                        id="select2-results-2"> </ul>
                                                </div>
                                            </div>
                                            <select size="1" name="POSData_length" aria-controls="POSData"
                                                tabindex="-1" title="" style="display: none;"
                                                class="select input-xs">
                                                <option value="10">10</option>
                                                <option value="25" selected="selected">25</option>
                                                <option value="50">50</option>
                                                <option value="100">100</option>
                                                <option value="-1">All</option>
                                            </select>
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-6 text-right">
                                    <div class="dataTables_filter" id="POSData_filter"><label>Search <input
                                                type="text" aria-controls="POSData" class="input-xs"></label>
                                    </div>
                                </div>
                                <div id="POSData_processing" class="dataTables_processing"
                                    style="visibility: hidden;">Processing...</div>
                            </div>
                            <table id="POSData" class="table table-bordered table-hover table-striped dataTable"
                                aria-describedby="POSData_info">
                                <thead>
                                    <tr role="row">
                                        <th>
                                            <div class="icheckbox_square-blue">
                                                <input
                                                    class="checkbox checkft input-xs" type="checkbox" name="check"
                                                    style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"><ins
                                                    class="iCheck-helper"
                                                    style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"></ins>
                                            </div>
                                        </th>
                                        <th class="sorting">Date</th>
                                        <th class="sorting">Reference No</th>
                                        <th class="sorting">Biller</th>
                                        <th class="sorting">Customer</th>
                                        <th class="sorting">Grand Total</th>
                                        <th class="sorting">Paid</th>
                                        <th class="sorting">Balance</th>
                                        <th class="sorting">Sale Status</th>
                                        <th class="sorting">Payment Status</th>
                                        <th> Actions </th>
                                    </tr>
                                </thead>
                                <tfoot class="dtFilter">
                                    <tr class="active">
                                        <th style="min-width:30px; width: 30px; text-align: center;" rowspan="1" colspan="1">
                                            <div class="icheckbox_square-blue" aria-checked="false"
                                                aria-disabled="false" style="position: relative;">
                                                <input
                                                    class="checkbox checkft input-xs" type="checkbox" name="check"
                                                    style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"><ins
                                                    class="iCheck-helper"
                                                    style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"></ins>
                                            </div>
                                        </th>
                                        <th rowspan="1" colspan="1">
                                            <div id="dtFilter-filter-wrapper--POSData-1"
                                                class="dtFilter-filter-wrapper"><input type="text"
                                                    id="dtFilter-filter--POSData-1" class="dtFilter-filter input-xs"
                                                    onmousedown="dtFilter.stopPropagation(event);"
                                                    onclick="dtFilter.stopPropagation(event);"
                                                    placeholder="[Date (yyyy-mm-dd)]" filter_match_mode="contains"
                                                    onkeyup="dtFilter.textKeyUP('-POSData', '1');"><button
                                                    type="button" id="dtFilter-filter--POSData-1-reset"
                                                    onmousedown="dtFilter.stopPropagation(event);"
                                                    onclick="dtFilter.stopPropagation(event);dtFilter.textKeyUP('-POSData', '1', 'clear'); return false;"
                                                    class="dtFilter-filter-reset-button">x</button></div>
                                        </th>
                                        <th rowspan="1" colspan="1">
                                            <div id="dtFilter-filter-wrapper--POSData-2"
                                                class="dtFilter-filter-wrapper"><input type="text"
                                                    id="dtFilter-filter--POSData-2" class="dtFilter-filter input-xs"
                                                    onmousedown="dtFilter.stopPropagation(event);"
                                                    onclick="dtFilter.stopPropagation(event);"
                                                    placeholder="[Reference No]" filter_match_mode="contains"
                                                    onkeyup="dtFilter.textKeyUP('-POSData', '2');"><button
                                                    type="button" id="dtFilter-filter--POSData-2-reset"
                                                    onmousedown="dtFilter.stopPropagation(event);"
                                                    onclick="dtFilter.stopPropagation(event);dtFilter.textKeyUP('-POSData', '2', 'clear'); return false;"
                                                    class="dtFilter-filter-reset-button">x</button></div>
                                        </th>
                                        <th rowspan="1" colspan="1">
                                            <div id="dtFilter-filter-wrapper--POSData-3"
                                                class="dtFilter-filter-wrapper"><input type="text"
                                                    id="dtFilter-filter--POSData-3" class="dtFilter-filter input-xs"
                                                    onmousedown="dtFilter.stopPropagation(event);"
                                                    onclick="dtFilter.stopPropagation(event);"
                                                    placeholder="[Biller]" filter_match_mode="contains"
                                                    onkeyup="dtFilter.textKeyUP('-POSData', '3');"><button
                                                    type="button" id="dtFilter-filter--POSData-3-reset"
                                                    onmousedown="dtFilter.stopPropagation(event);"
                                                    onclick="dtFilter.stopPropagation(event);dtFilter.textKeyUP('-POSData', '3', 'clear'); return false;"
                                                    class="dtFilter-filter-reset-button">x</button></div>
                                        </th>
                                        <th rowspan="1" colspan="1">
                                            <div id="dtFilter-filter-wrapper--POSData-4"
                                                class="dtFilter-filter-wrapper"><input type="text"
                                                    id="dtFilter-filter--POSData-4" class="dtFilter-filter input-xs"
                                                    onmousedown="dtFilter.stopPropagation(event);"
                                                    onclick="dtFilter.stopPropagation(event);"
                                                    placeholder="[Customer]" filter_match_mode="contains"
                                                    onkeyup="dtFilter.textKeyUP('-POSData', '4');"><button
                                                    type="button" id="dtFilter-filter--POSData-4-reset"
                                                    onmousedown="dtFilter.stopPropagation(event);"
                                                    onclick="dtFilter.stopPropagation(event);dtFilter.textKeyUP('-POSData', '4', 'clear'); return false;"
                                                    class="dtFilter-filter-reset-button">x</button></div>
                                        </th>
                                        <th rowspan="1" colspan="1">
                                            <div class="text-right">132,190.00</div>
                                        </th>
                                        <th rowspan="1" colspan="1">
                                            <div class="text-right">132,190.00</div>
                                        </th>
                                        <th rowspan="1" colspan="1">
                                            <div class="text-right">0.00</div>
                                        </th>
                                        <th class="defaul-color" rowspan="1" colspan="1">
                                            <div id="dtFilter-filter-wrapper--POSData-8"
                                                class="dtFilter-filter-wrapper"><input type="text"
                                                    id="dtFilter-filter--POSData-8" class="dtFilter-filter input-xs"
                                                    onmousedown="dtFilter.stopPropagation(event);"
                                                    onclick="dtFilter.stopPropagation(event);"
                                                    placeholder="[Sale Status]" filter_match_mode="contains"
                                                    onkeyup="dtFilter.textKeyUP('-POSData', '8');"><button
                                                    type="button" id="dtFilter-filter--POSData-8-reset"
                                                    onmousedown="dtFilter.stopPropagation(event);"
                                                    onclick="dtFilter.stopPropagation(event);dtFilter.textKeyUP('-POSData', '8', 'clear'); return false;"
                                                    class="dtFilter-filter-reset-button">x</button></div>
                                        </th>
                                        <th class="defaul-color" rowspan="1" colspan="1">
                                            <div id="dtFilter-filter-wrapper--POSData-9"
                                                class="dtFilter-filter-wrapper"><input type="text"
                                                    id="dtFilter-filter--POSData-9" class="dtFilter-filter input-xs"
                                                    onmousedown="dtFilter.stopPropagation(event);"
                                                    onclick="dtFilter.stopPropagation(event);"
                                                    placeholder="[Payment Status]" filter_match_mode="contains"
                                                    onkeyup="dtFilter.textKeyUP('-POSData', '9');"><button
                                                    type="button" id="dtFilter-filter--POSData-9-reset"
                                                    onmousedown="dtFilter.stopPropagation(event);"
                                                    onclick="dtFilter.stopPropagation(event);dtFilter.textKeyUP('-POSData', '9', 'clear'); return false;"
                                                    class="dtFilter-filter-reset-button">x</button></div>
                                        </th>
                                        <th style="width:80px; text-align:center;" rowspan="1" colspan="1">Actions
                                        </th>
                                    </tr>
                                </tfoot>
                                <tbody role="alert" aria-live="polite" aria-relevant="all">
                                    <tr class="receipt_link" id="2277">
                                        <td class="">
                                            <div class="text-center">
                                                <div class="icheckbox_square-blue" aria-checked="false"
                                                    aria-disabled="false" style="position: relative;"><input
                                                        class="checkbox multi-select input-xs" type="checkbox"
                                                        name="val[]" value="2277"
                                                        style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"><ins
                                                        class="iCheck-helper"
                                                        style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"></ins>
                                                </div>
                                            </div>
                                        </td>
                                        <td class=" sorting_1">07/04/2021 16:04:26</td>
                                        <td class=" sorting_2">SALE/POS2021/04/0066</td>
                                        <td class="">Eurasia Supplies</td>
                                        <td class="">Walk in Customer </td>
                                        <td class="">
                                            <div class="text-right">830.00</div>
                                        </td>
                                        <td class="">
                                            <div class="text-right">830.00</div>
                                        </td>
                                        <td class="">
                                            <div class="text-right">0.00</div>
                                        </td>
                                        <td class="">
                                            <div class="text-center"><span
                                                    class="row_status label label-success">Completed</span></div>
                                        </td>
                                        <td class="">
                                            <div class="text-center"><span
                                                    class="payment_status label label-success">Paid</span></div>
                                        </td>
                                        <td class="">
                                            <div class="text-center">
                                                <div class="btn-group text-left">
                                                    <button type="button"
                                                        class="btn btn-default btn-xs btn-primary dropdown-toggle"
                                                        data-toggle="dropdown">Actions <span
                                                            class="caret"></span></button>
                                                    <ul class="dropdown-menu pull-right" role="menu">
                                                        <li><a href="http://localhost/azanwholesale/admin/pos/?duplicate=2277"
                                                                class="duplicate_pos"><i
                                                                    class="fa fa-plus-square"></i> Duplicate
                                                                Sale</a></li>
                                                        <li><a
                                                                href="http://localhost/azanwholesale/admin/pos/view/2277"><i
                                                                    class="fa fa-file-text-o"></i> View Receipt</a>
                                                        </li>
                                                        <li><a href="http://localhost/azanwholesale/admin/sales/modal_view/2277"
                                                                data-toggle="modal" data-target="#myModal"><i
                                                                    class="fa fa-file-text-o"></i> Sale Details
                                                                Modal</a></li>
                                                        <li><a
                                                                href="http://localhost/azanwholesale/admin/sales/view/2277"><i
                                                                    class="fa fa-file-text-o"></i> Sale Details</a>
                                                        </li>
                                                        <li><a href="http://localhost/azanwholesale/admin/sales/payments/2277"
                                                                data-toggle="modal" data-target="#myModal"><i
                                                                    class="fa fa-money"></i> View Payments</a>
                                                        </li>
                                                        <li><a href="http://localhost/azanwholesale/admin/pos/add_payment/2277"
                                                                data-toggle="modal" data-target="#myModal"><i
                                                                    class="fa fa-money"></i> Add Payment</a>
                                                        </li>
                                                        <li><a href="http://localhost/azanwholesale/admin/sales/packaging/2277"
                                                                data-toggle="modal" data-target="#myModal"><i
                                                                    class="fa fa-archive"></i> Packing List</a>
                                                        </li>
                                                        <li><a href="http://localhost/azanwholesale/admin/sales/add_delivery/2277"
                                                                data-toggle="modal" data-target="#myModal"><i
                                                                    class="fa fa-truck"></i> Add Delivery</a>
                                                        </li>
                                                        <li><a href="http://localhost/azanwholesale/admin/sales/edit/2277"
                                                                class="sledit"><i
                                                                    class="fa fa-edit"></i> Edit Sale</a></li>
                                                        <li><a href="http://localhost/azanwholesale/admin/#"
                                                                class="email_receipt" data-id="2277"
                                                                data-email-address=""><i
                                                                    class="fa fa-envelope"></i> Email Sale</a></li>
                                                        <li><a
                                                                href="http://localhost/azanwholesale/admin/sales/return_sale/2277"><i
                                                                    class="fa fa-angle-double-left"></i> Return
                                                                Sale</a></li>
                                                        <li><a href="#" class="po"
                                                                title="<b>Delete Sale</b>"
                                                                data-content="<p>Are you sure?</p><a class='btn btn-danger po-delete' href='http://localhost/azanwholesale/admin/sales/delete/2277'>Yes I'm sure</a> <button class='btn po-close'>No</button>"
                                                                rel="popover"><i class="fa fa-trash-o"></i> Delete
                                                                Sale</a></li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr class="receipt_link" id="363">
                                        <td class="">
                                            <div class="text-center">
                                                <div class="icheckbox_square-blue" aria-checked="false"
                                                    aria-disabled="false" style="position: relative;"><input
                                                        class="checkbox multi-select input-xs" type="checkbox"
                                                        name="val[]" value="363"
                                                        style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"><ins
                                                        class="iCheck-helper"
                                                        style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"></ins>
                                                </div>
                                            </div>
                                        </td>
                                        <td class=" sorting_1">31/01/2021 11:27:06</td>
                                        <td class=" sorting_2">SALE/POS2021/01/0037</td>
                                        <td class="">Eurasia Supplies </td>
                                        <td class="">Guest Customer</td>
                                        <td class="">
                                            <div class="text-right">1,200.00</div>
                                        </td>
                                        <td class="">
                                            <div class="text-right">1,200.00</div>
                                        </td>
                                        <td class="">
                                            <div class="text-right">0.00</div>
                                        </td>
                                        <td class="">
                                            <div class="text-center"><span
                                                    class="row_status label label-success">Completed</span></div>
                                        </td>
                                        <td class="">
                                            <div class="text-center"><span
                                                    class="payment_status label label-success">Paid</span></div>
                                        </td>
                                        <td class="">
                                            <div class="text-center">
                                                <div class="btn-group text-left">
                                                    <button type="button"
                                                        class="btn btn-default btn-xs btn-primary dropdown-toggle"
                                                        data-toggle="dropdown">Actions <span
                                                            class="caret"></span></button>
                                                    <ul class="dropdown-menu pull-right" role="menu">
                                                        <li><a href="http://localhost/azanwholesale/admin/pos/?duplicate=363"
                                                                class="duplicate_pos"><i
                                                                    class="fa fa-plus-square"></i> Duplicate
                                                                Sale</a></li>
                                                        <li><a
                                                                href="http://localhost/azanwholesale/admin/pos/view/363"><i
                                                                    class="fa fa-file-text-o"></i> View
                                                                Receipt</a></li>
                                                        <li><a href="http://localhost/azanwholesale/admin/sales/modal_view/363"
                                                                data-toggle="modal" data-target="#myModal"><i
                                                                    class="fa fa-file-text-o"></i> Sale Details
                                                                Modal</a></li>
                                                        <li><a
                                                                href="http://localhost/azanwholesale/admin/sales/view/363"><i
                                                                    class="fa fa-file-text-o"></i> Sale
                                                                Details</a></li>
                                                        <li><a href="http://localhost/azanwholesale/admin/sales/payments/363"
                                                                data-toggle="modal" data-target="#myModal"><i
                                                                    class="fa fa-money"></i> View Payments</a>
                                                        </li>
                                                        <li><a href="http://localhost/azanwholesale/admin/pos/add_payment/363"
                                                                data-toggle="modal" data-target="#myModal"><i
                                                                    class="fa fa-money"></i> Add Payment</a>
                                                        </li>
                                                        <li><a href="http://localhost/azanwholesale/admin/sales/packaging/363"
                                                                data-toggle="modal" data-target="#myModal"><i
                                                                    class="fa fa-archive"></i> Packing List</a>
                                                        </li>
                                                        <li><a href="http://localhost/azanwholesale/admin/sales/add_delivery/363"
                                                                data-toggle="modal" data-target="#myModal"><i
                                                                    class="fa fa-truck"></i> Add Delivery</a>
                                                        </li>
                                                        <li><a href="http://localhost/azanwholesale/admin/sales/edit/363"
                                                                class="sledit"><i
                                                                    class="fa fa-edit"></i> Edit Sale</a></li>
                                                        <li><a href="http://localhost/azanwholesale/admin/#"
                                                                class="email_receipt" data-id="363"
                                                                data-email-address=""><i
                                                                    class="fa fa-envelope"></i> Email Sale</a>
                                                        </li>
                                                        <li><a
                                                                href="http://localhost/azanwholesale/admin/sales/return_sale/363"><i
                                                                    class="fa fa-angle-double-left"></i> Return
                                                                Sale</a></li>
                                                        <li><a href="#" class="po"
                                                                title="<b>Delete Sale</b>"
                                                                data-content="<p>Are you sure?</p><a class='btn btn-danger po-delete' href='http://localhost/azanwholesale/admin/sales/delete/363'>Yes I'm sure</a> <button class='btn po-close'>No</button>"
                                                                rel="popover"><i class="fa fa-trash-o"></i>
                                                                Delete Sale</a></li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                            <div class="row">
                                <div class="col-md-6 text-left">
                                    <div class="dataTables_info" id="POSData_info">Showing 1 to 25 of 61 entries
                                    </div>
                                </div>
                                <div class="col-md-6 text-right">
                                    <div class="dataTables_paginate paging_bootstrap">
                                        <ul class="pagination pagination-sm">
                                            <li class="prev disabled"><a href="#"> &lt; Previous</a></li>
                                            <li class="active"><a href="#">1</a></li>
                                            <li><a href="#">2</a></li>
                                            <li><a href="#">3</a></li>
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
@endsection
