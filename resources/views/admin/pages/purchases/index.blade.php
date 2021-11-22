@extends('admin.layouts.master')
@section('title')
Add Product
@endsection
@section('content')
<div class="row">
  <div class="col-sm-12 col-md-12">
    <ul class="breadcrumb">
      <li>
        <a href="#">Home
        </a>
      </li>
      <li>
        <a href="#">purchases
        </a>
      </li>
      <li class="active">
      </li>
      <li class="right_log hidden-xs">
        Your IP Address ::1 
        <span class="hidden-sm">( Last login at: 04/11/2021 15:11  )
        </span>                            
      </li>
    </ul>
  </div>
</div>
<div class="box">
  <div class="box-header">
    <h2 class="blue">
      <i class="fa-fw fa fa-star">
      </i>Purchases (All Warehouses)        
    </h2>
    <div class="box-icon">
      <ul class="btn-tasks">
        <li class="dropdown">
          <a data-toggle="dropdown" class="dropdown-toggle" href="#">
            <i class="icon fa fa-tasks tip" data-placement="left" title="" data-original-title="Actions">
            </i>
          </a>
          <ul class="dropdown-menu pull-right tasks-menus" role="menu" aria-labelledby="dLabel">
            <li>
              <a href="http://localhost/azanholesale/admin/purchases/add">
                <i class="fa fa-plus-circle">
                </i> Add Purchase                            
              </a>
            </li>
            <li>
              <a href="#" id="excel" data-action="export_excel">
                <i class="fa fa-file-excel-o">
                </i> Export to Excel file                            
              </a>
            </li>
            <li>
              <a href="#" id="combine" data-action="combine">
                <i class="fa fa-file-pdf-o">
                </i> Combine to pdf                            
              </a>
            </li>
            <li class="divider">
            </li>
            <li>
              <a href="#" class="bpo" title="<b>Delete Purchases</b>" data-content="<p>Are you sure?</p><button type='button' class='btn btn-danger' id='delete' data-action='delete'>Yes I'm sure</a> <button class='btn bpo-close'>No</button>" data-html="true" data-placement="left">
                <i class="fa fa-trash-o">
                </i> Delete Purchases                            
              </a>
            </li>
          </ul>
        </li>
        <li class="dropdown">
          <a data-toggle="dropdown" class="dropdown-toggle" href="#">
            <i class="icon fa fa-building-o tip" data-placement="left" title="" data-original-title="Warehouses">
            </i>
          </a>
          <ul class="dropdown-menu pull-right tasks-menus" role="menu" aria-labelledby="dLabel">
            <li>
              <a href="http://localhost/azanholesale/admin/purchases">
                <i class="fa fa-building-o">
                </i> All Warehouses
              </a>
            </li>
            <li class="divider">
            </li>
            <li>
              <a href="http://localhost/azanholesale/admin/purchases/6">
                <i class="fa fa-building">
                </i>Azan Wholesale
              </a>
            </li>
            <li>
              <a href="http://localhost/azanholesale/admin/purchases/7">
                <i class="fa fa-building">
                </i>Eurasia Supplies
              </a>
            </li>
            <li>
              <a href="http://localhost/azanholesale/admin/purchases/8">
                <i class="fa fa-building">
                </i>Shop Eurasia Supplies
              </a>
            </li>
            <li>
              <a href="http://localhost/azanholesale/admin/purchases/9">
                <i class="fa fa-building">
                </i>Eurasia SKS Shop
              </a>
            </li>                        
          </ul>
        </li>
      </ul>
    </div>
  </div>
  <div class="box-content">
    <div class="row">
      <div class="col-lg-12">
        <p class="introtext">Please use the table below to navigate or filter the results. You can download the table as excel and pdf.
        </p>
        <div class="table-responsive">
          <div id="POData_wrapper" class="dataTables_wrapper form-inline" role="grid">
              <table id="example" cellpadding="0" cellspacing="0" border="0" class="table table-bordered table-hover table-striped dataTable" aria-describedby="POData_info">
              <thead>
                <tr class="active" role="row">
                  <th style="min-width: 30px; width: 12px; text-align: center;" class="sorting_disabled" role="columnheader" rowspan="1" colspan="1" aria-label="
">
                    <div class="icheckbox_square-blue" aria-checked="false" aria-disabled="false" style="position: relative;">
                      <input class="checkbox checkft input-xs" type="checkbox" name="check" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;">
                      <ins class="iCheck-helper" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;">
                      </ins>
                    </div>
                  </th>
                  <th class="sorting_desc" role="columnheader" tabindex="0" aria-controls="POData" rowspan="1" colspan="1" aria-label="Date: activate to sort column ascending" style="width: 135px;">Date
                  </th>
                  <th class="sorting_desc" role="columnheader" tabindex="0" aria-controls="POData" rowspan="1" colspan="1" aria-label="Reference No: activate to sort column ascending" style="width: 145px;">Reference No
                  </th>
                  <th class="sorting" role="columnheader" tabindex="0" aria-controls="POData" rowspan="1" colspan="1" aria-label="Supplier: activate to sort column ascending" style="width: 141px;">Supplier
                  </th>
                  <th class="sorting" role="columnheader" tabindex="0" aria-controls="POData" rowspan="1" colspan="1" aria-label="Purchase Status: activate to sort column ascending" style="width: 143px;">Purchase Status
                  </th>
                  <th class="sorting" role="columnheader" tabindex="0" aria-controls="POData" rowspan="1" colspan="1" aria-label="Grand Total: activate to sort column ascending" style="width: 138px;">Grand Total
                  </th>
                  <th class="sorting" role="columnheader" tabindex="0" aria-controls="POData" rowspan="1" colspan="1" aria-label="Paid: activate to sort column ascending" style="width: 134px;">Paid
                  </th>
                  <th class="sorting" role="columnheader" tabindex="0" aria-controls="POData" rowspan="1" colspan="1" aria-label="Balance: activate to sort column ascending" style="width: 94px;">Balance
                  </th>
                  <th class="sorting" role="columnheader" tabindex="0" aria-controls="POData" rowspan="1" colspan="1" aria-label="Payment Status: activate to sort column ascending" style="width: 58px;">Payment Status
                  </th>
                  <th style="min-width: 30px; width: 12px; text-align: center;" class="sorting_disabled" role="columnheader" rowspan="1" colspan="1" aria-label="">
                    <i class="fa fa-chain">
                    </i>
                  </th>
                  <th style="width: 50px;" class="sorting_disabled" role="columnheader" rowspan="1" colspan="1" aria-label="Actions">Actions
                  </th>
                </tr>
              </thead>
              <tfoot class="dtFilter">
                <tr class="active">
                  <th style="min-width:30px; width: 30px; text-align: center;" rowspan="1" colspan="1">
                    <div class="icheckbox_square-blue" aria-checked="false" aria-disabled="false" style="position: relative;">
                      <input class="checkbox checkft input-xs" type="checkbox" name="check" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;">
                      <ins class="iCheck-helper" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;">
                      </ins>
                    </div>
                  </th>
                  <th rowspan="1" colspan="1">
                    <div id="dtFilter-filter-wrapper--POData-1" class="dtFilter-filter-wrapper">
                      <input type="text" id="dtFilter-filter--POData-1" class="dtFilter-filter input-xs" onmousedown="dtFilter.stopPropagation(event);" onclick="dtFilter.stopPropagation(event);" placeholder="[Date (yyyy-mm-dd)]" filter_match_mode="contains" onkeyup="dtFilter.textKeyUP('-POData', '1');">
                      <button type="button" id="dtFilter-filter--POData-1-reset" onmousedown="dtFilter.stopPropagation(event);" onclick="dtFilter.stopPropagation(event);dtFilter.textKeyUP('-POData', '1', 'clear'); return false;" class="dtFilter-filter-reset-button">x
                      </button>
                    </div>
                  </th>
                  <th rowspan="1" colspan="1">
                    <div id="dtFilter-filter-wrapper--POData-2" class="dtFilter-filter-wrapper">
                      <input type="text" id="dtFilter-filter--POData-2" class="dtFilter-filter input-xs" onmousedown="dtFilter.stopPropagation(event);" onclick="dtFilter.stopPropagation(event);" placeholder="[Reference No]" filter_match_mode="contains" onkeyup="dtFilter.textKeyUP('-POData', '2');">
                      <button type="button" id="dtFilter-filter--POData-2-reset" onmousedown="dtFilter.stopPropagation(event);" onclick="dtFilter.stopPropagation(event);dtFilter.textKeyUP('-POData', '2', 'clear'); return false;" class="dtFilter-filter-reset-button">x
                      </button>
                    </div>
                  </th>
                  <th rowspan="1" colspan="1">
                    <div id="dtFilter-filter-wrapper--POData-3" class="dtFilter-filter-wrapper">
                      <input type="text" id="dtFilter-filter--POData-3" class="dtFilter-filter input-xs" onmousedown="dtFilter.stopPropagation(event);" onclick="dtFilter.stopPropagation(event);" placeholder="[Supplier]" filter_match_mode="contains" onkeyup="dtFilter.textKeyUP('-POData', '3');">
                      <button type="button" id="dtFilter-filter--POData-3-reset" onmousedown="dtFilter.stopPropagation(event);" onclick="dtFilter.stopPropagation(event);dtFilter.textKeyUP('-POData', '3', 'clear'); return false;" class="dtFilter-filter-reset-button">x
                      </button>
                    </div>
                  </th>
                  <th rowspan="1" colspan="1">
                    <div id="dtFilter-filter-wrapper--POData-4" class="dtFilter-filter-wrapper">
                      <input type="text" id="dtFilter-filter--POData-4" class="dtFilter-filter input-xs" onmousedown="dtFilter.stopPropagation(event);" onclick="dtFilter.stopPropagation(event);" placeholder="[Purchase Status]" filter_match_mode="contains" onkeyup="dtFilter.textKeyUP('-POData', '4');">
                      <button type="button" id="dtFilter-filter--POData-4-reset" onmousedown="dtFilter.stopPropagation(event);" onclick="dtFilter.stopPropagation(event);dtFilter.textKeyUP('-POData', '4', 'clear'); return false;" class="dtFilter-filter-reset-button">x
                      </button>
                    </div>
                  </th>
                  <th rowspan="1" colspan="1">
                    <div class="text-right">7,331,895.00
                    </div>
                  </th>
                  <th rowspan="1" colspan="1">
                    <div class="text-right">16,200.00
                    </div>
                  </th>
                  <th rowspan="1" colspan="1">
                    <div class="text-right">7,315,695.00
                    </div>
                  </th>
                  <th rowspan="1" colspan="1">
                    <div id="dtFilter-filter-wrapper--POData-8" class="dtFilter-filter-wrapper">
                      <input type="text" id="dtFilter-filter--POData-8" class="dtFilter-filter input-xs" onmousedown="dtFilter.stopPropagation(event);" onclick="dtFilter.stopPropagation(event);" placeholder="[Payment Status]" filter_match_mode="contains" onkeyup="dtFilter.textKeyUP('-POData', '8');">
                      <button type="button" id="dtFilter-filter--POData-8-reset" onmousedown="dtFilter.stopPropagation(event);" onclick="dtFilter.stopPropagation(event);dtFilter.textKeyUP('-POData', '8', 'clear'); return false;" class="dtFilter-filter-reset-button">x
                      </button>
                    </div>
                  </th>
                  <th style="min-width:30px; width: 30px; text-align: center;" rowspan="1" colspan="1">
                    <i class="fa fa-chain">
                    </i>
                  </th>
                  <th style="width:100px; text-align: center;" rowspan="1" colspan="1">Actions
                  </th>
                </tr>
              </tfoot>
              <tbody role="alert" aria-live="polite" aria-relevant="all">
                <tr class="purchase_link" id="2586">
                  <td class="">
                    <div class="text-center">
                      <div class="icheckbox_square-blue" aria-checked="false" aria-disabled="false" style="position: relative;">
                        <input class="checkbox multi-select input-xs" type="checkbox" name="val[]" value="2586" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;">
                        <ins class="iCheck-helper" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;">
                        </ins>
                      </div>
                    </div>
                  </td>
                  <td class=" sorting_1">27/09/2021 12:17:00
                  </td>
                  <td class=" sorting_2">PO2478
                  </td>
                  <td class="">Jasim Uddin
                  </td>
                  <td class="">
                    <div class="text-center">
                      <span class="row_status label label-success">Received
                      </span>
                    </div>
                  </td>
                  <td class="">
                    <div class="text-right">50.00
                    </div>
                  </td>
                  <td class="">
                    <div class="text-right">0.00
                    </div>
                  </td>
                  <td class="">
                    <div class="text-right">50.00
                    </div>
                  </td>
                  <td class="">
                    <div class="text-center">
                      <span class="payment_status label label-warning">Pending
                      </span>
                    </div>
                  </td>
                  <td class="">
                  </td>
                  <td class="">
                    <div class="text-center">
                      <div class="btn-group text-left">
                        <button type="button" class="btn btn-default btn-xs btn-primary dropdown-toggle" data-toggle="dropdown">Actions 
                          <span class="caret">
                          </span>
                        </button>
                        <ul class="dropdown-menu pull-right" role="menu">
                          <li>
                            <a href="http://localhost/azanholesale/admin/purchases/view/2586">
                              <i class="fa fa-file-text-o">
                              </i> Purchase Details
                            </a>
                          </li>
                          <li>
                            <a href="http://localhost/azanholesale/admin/purchases/payments/2586" data-toggle="modal" data-target="#myModal">
                              <i class="fa fa-money">
                              </i> View Payments
                            </a>
                          </li>
                          <li>
                            <a href="http://localhost/azanholesale/admin/purchases/add_payment/2586" data-toggle="modal" data-target="#myModal">
                              <i class="fa fa-money">
                              </i> Add Payment
                            </a>
                          </li>
                          <li>
                            <a href="http://localhost/azanholesale/admin/purchases/edit/2586">
                              <i class="fa fa-edit">
                              </i> Edit Purchase
                            </a>
                          </li>
                          <li>
                            <a href="http://localhost/azanholesale/admin/purchases/pdf/2586">
                              <i class="fa fa-file-pdf-o">
                              </i> Download as PDF
                            </a>
                          </li>
                          <li>
                            <a href="http://localhost/azanholesale/admin/purchases/email/2586" data-toggle="modal" data-target="#myModal">
                              <i class="fa fa-envelope">
                              </i> Email Purchase
                            </a>
                          </li>
                          <li>
                            <a href="http://localhost/azanholesale/admin/products/print_barcodes/?purchase=2586">
                              <i class="fa fa-print">
                              </i> Print Barcodes
                            </a>
                          </li>
                          <li>
                            <a href="http://localhost/azanholesale/admin/purchases/return_purchase/2586">
                              <i class="fa fa-angle-double-left">
                              </i> Return Purchase
                            </a>
                          </li>
                          <li>
                            <a href="#" class="po" title="<b>Delete Purchase</b>" data-content="<p>Are you sure?</p><a class='btn btn-danger po-delete' href='http://localhost/azanholesale/admin/purchases/delete/2586'>Yes I'm sure</a> <button class='btn po-close'>No</button>" rel="popover">
                              <i class="fa fa-trash-o">
                              </i> Delete Purchase
                            </a>
                          </li>
                        </ul>
                      </div>
                    </div>
                  </td>
                </tr>
                <tr class="purchase_link" id="2584">
                  <td class="">
                    <div class="text-center">
                      <div class="icheckbox_square-blue" aria-checked="false" aria-disabled="false" style="position: relative;">
                        <input class="checkbox multi-select input-xs" type="checkbox" name="val[]" value="2584" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;">
                        <ins class="iCheck-helper" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;">
                        </ins>
                      </div>
                    </div>
                  </td>
                  <td class=" sorting_1">26/09/2021 19:19:00
                  </td>
                  <td class=" sorting_2">PO2476
                  </td>
                  <td class="">Mohinur Bangladesh
                  </td>
                  <td class="">
                    <div class="text-center">
                      <span class="row_status label label-success">Received
                      </span>
                    </div>
                  </td>
                  <td class="">
                    <div class="text-right">249,500.00
                    </div>
                  </td>
                  <td class="">
                    <div class="text-right">0.00
                    </div>
                  </td>
                  <td class="">
                    <div class="text-right">249,500.00
                    </div>
                  </td>
                  <td class="">
                    <div class="text-center">
                      <span class="payment_status label label-warning">Pending
                      </span>
                    </div>
                  </td>
                  <td class="">
                  </td>
                  <td class="">
                    <div class="text-center">
                      <div class="btn-group text-left">
                        <button type="button" class="btn btn-default btn-xs btn-primary dropdown-toggle" data-toggle="dropdown">Actions 
                          <span class="caret">
                          </span>
                        </button>
                        <ul class="dropdown-menu pull-right" role="menu">
                          <li>
                            <a href="http://localhost/azanholesale/admin/purchases/view/2584">
                              <i class="fa fa-file-text-o">
                              </i> Purchase Details
                            </a>
                          </li>
                          <li>
                            <a href="http://localhost/azanholesale/admin/purchases/payments/2584" data-toggle="modal" data-target="#myModal">
                              <i class="fa fa-money">
                              </i> View Payments
                            </a>
                          </li>
                          <li>
                            <a href="http://localhost/azanholesale/admin/purchases/add_payment/2584" data-toggle="modal" data-target="#myModal">
                              <i class="fa fa-money">
                              </i> Add Payment
                            </a>
                          </li>
                          <li>
                            <a href="http://localhost/azanholesale/admin/purchases/edit/2584">
                              <i class="fa fa-edit">
                              </i> Edit Purchase
                            </a>
                          </li>
                          <li>
                            <a href="http://localhost/azanholesale/admin/purchases/pdf/2584">
                              <i class="fa fa-file-pdf-o">
                              </i> Download as PDF
                            </a>
                          </li>
                          <li>
                            <a href="http://localhost/azanholesale/admin/purchases/email/2584" data-toggle="modal" data-target="#myModal">
                              <i class="fa fa-envelope">
                              </i> Email Purchase
                            </a>
                          </li>
                          <li>
                            <a href="http://localhost/azanholesale/admin/products/print_barcodes/?purchase=2584">
                              <i class="fa fa-print">
                              </i> Print Barcodes
                            </a>
                          </li>
                          <li>
                            <a href="http://localhost/azanholesale/admin/purchases/return_purchase/2584">
                              <i class="fa fa-angle-double-left">
                              </i> Return Purchase
                            </a>
                          </li>
                          <li>
                            <a href="#" class="po" title="<b>Delete Purchase</b>" data-content="<p>Are you sure?</p><a class='btn btn-danger po-delete' href='http://localhost/azanholesale/admin/purchases/delete/2584'>Yes I'm sure</a> <button class='btn po-close'>No</button>" rel="popover">
                              <i class="fa fa-trash-o">
                              </i> Delete Purchase
                            </a>
                          </li>
                        </ul>
                      </div>
                    </div>
                  </td>
                </tr>
                <tr class="purchase_link" id="2585">
                  <td class="">
                    <div class="text-center">
                      <div class="icheckbox_square-blue" aria-checked="false" aria-disabled="false" style="position: relative;">
                        <input class="checkbox multi-select input-xs" type="checkbox" name="val[]" value="2585" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;">
                        <ins class="iCheck-helper" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;">
                        </ins>
                      </div>
                    </div>
                  </td>
                  <td class=" sorting_1">26/09/2021 18:11:00
                  </td>
                  <td class=" sorting_2">PO2477
                  </td>
                  <td class="">West Gate
                  </td>
                  <td class="">
                    <div class="text-center">
                      <span class="row_status label label-success">Received
                      </span>
                    </div>
                  </td>
                  <td class="">
                    <div class="text-right">1,543,020.00
                    </div>
                  </td>
                  <td class="">
                    <div class="text-right">0.00
                    </div>
                  </td>
                  <td class="">
                    <div class="text-right">1,543,020.00
                    </div>
                  </td>
                  <td class="">
                    <div class="text-center">
                      <span class="payment_status label label-warning">Pending
                      </span>
                    </div>
                  </td>
                  <td class="">
                  </td>
                  <td class="">
                    <div class="text-center">
                      <div class="btn-group text-left">
                        <button type="button" class="btn btn-default btn-xs btn-primary dropdown-toggle" data-toggle="dropdown">Actions 
                          <span class="caret">
                          </span>
                        </button>
                        <ul class="dropdown-menu pull-right" role="menu">
                          <li>
                            <a href="http://localhost/azanholesale/admin/purchases/view/2585">
                              <i class="fa fa-file-text-o">
                              </i> Purchase Details
                            </a>
                          </li>
                          <li>
                            <a href="http://localhost/azanholesale/admin/purchases/payments/2585" data-toggle="modal" data-target="#myModal">
                              <i class="fa fa-money">
                              </i> View Payments
                            </a>
                          </li>
                          <li>
                            <a href="http://localhost/azanholesale/admin/purchases/add_payment/2585" data-toggle="modal" data-target="#myModal">
                              <i class="fa fa-money">
                              </i> Add Payment
                            </a>
                          </li>
                          <li>
                            <a href="http://localhost/azanholesale/admin/purchases/edit/2585">
                              <i class="fa fa-edit">
                              </i> Edit Purchase
                            </a>
                          </li>
                          <li>
                            <a href="http://localhost/azanholesale/admin/purchases/pdf/2585">
                              <i class="fa fa-file-pdf-o">
                              </i> Download as PDF
                            </a>
                          </li>
                          <li>
                            <a href="http://localhost/azanholesale/admin/purchases/email/2585" data-toggle="modal" data-target="#myModal">
                              <i class="fa fa-envelope">
                              </i> Email Purchase
                            </a>
                          </li>
                          <li>
                            <a href="http://localhost/azanholesale/admin/products/print_barcodes/?purchase=2585">
                              <i class="fa fa-print">
                              </i> Print Barcodes
                            </a>
                          </li>
                          <li>
                            <a href="http://localhost/azanholesale/admin/purchases/return_purchase/2585">
                              <i class="fa fa-angle-double-left">
                              </i> Return Purchase
                            </a>
                          </li>
                          <li>
                            <a href="#" class="po" title="<b>Delete Purchase</b>" data-content="<p>Are you sure?</p><a class='btn btn-danger po-delete' href='http://localhost/azanholesale/admin/purchases/delete/2585'>Yes I'm sure</a> <button class='btn po-close'>No</button>" rel="popover">
                              <i class="fa fa-trash-o">
                              </i> Delete Purchase
                            </a>
                          </li>
                        </ul>
                      </div>
                    </div>
                  </td>
                </tr>
                <tr class="purchase_link" id="2582">
                  <td class="">
                    <div class="text-center">
                      <div class="icheckbox_square-blue" aria-checked="false" aria-disabled="false" style="position: relative;">
                        <input class="checkbox multi-select input-xs" type="checkbox" name="val[]" value="2582" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;">
                        <ins class="iCheck-helper" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;">
                        </ins>
                      </div>
                    </div>
                  </td>
                  <td class=" sorting_1">25/09/2021 20:19:00
                  </td>
                  <td class=" sorting_2">PO2474
                  </td>
                  <td class="">Jasim Uddin
                  </td>
                  <td class="">
                    <div class="text-center">
                      <span class="row_status label label-success">Received
                      </span>
                    </div>
                  </td>
                  <td class="">
                    <div class="text-right">70.00
                    </div>
                  </td>
                  <td class="">
                    <div class="text-right">0.00
                    </div>
                  </td>
                  <td class="">
                    <div class="text-right">70.00
                    </div>
                  </td>
                  <td class="">
                    <div class="text-center">
                      <span class="payment_status label label-warning">Pending
                      </span>
                    </div>
                  </td>
                  <td class="">
                  </td>
                  <td class="">
                    <div class="text-center">
                      <div class="btn-group text-left">
                        <button type="button" class="btn btn-default btn-xs btn-primary dropdown-toggle" data-toggle="dropdown">Actions 
                          <span class="caret">
                          </span>
                        </button>
                        <ul class="dropdown-menu pull-right" role="menu">
                          <li>
                            <a href="http://localhost/azanholesale/admin/purchases/view/2582">
                              <i class="fa fa-file-text-o">
                              </i> Purchase Details
                            </a>
                          </li>
                          <li>
                            <a href="http://localhost/azanholesale/admin/purchases/payments/2582" data-toggle="modal" data-target="#myModal">
                              <i class="fa fa-money">
                              </i> View Payments
                            </a>
                          </li>
                          <li>
                            <a href="http://localhost/azanholesale/admin/purchases/add_payment/2582" data-toggle="modal" data-target="#myModal">
                              <i class="fa fa-money">
                              </i> Add Payment
                            </a>
                          </li>
                          <li>
                            <a href="http://localhost/azanholesale/admin/purchases/edit/2582">
                              <i class="fa fa-edit">
                              </i> Edit Purchase
                            </a>
                          </li>
                          <li>
                            <a href="http://localhost/azanholesale/admin/purchases/pdf/2582">
                              <i class="fa fa-file-pdf-o">
                              </i> Download as PDF
                            </a>
                          </li>
                          <li>
                            <a href="http://localhost/azanholesale/admin/purchases/email/2582" data-toggle="modal" data-target="#myModal">
                              <i class="fa fa-envelope">
                              </i> Email Purchase
                            </a>
                          </li>
                          <li>
                            <a href="http://localhost/azanholesale/admin/products/print_barcodes/?purchase=2582">
                              <i class="fa fa-print">
                              </i> Print Barcodes
                            </a>
                          </li>
                          <li>
                            <a href="http://localhost/azanholesale/admin/purchases/return_purchase/2582">
                              <i class="fa fa-angle-double-left">
                              </i> Return Purchase
                            </a>
                          </li>
                          <li>
                            <a href="#" class="po" title="<b>Delete Purchase</b>" data-content="<p>Are you sure?</p><a class='btn btn-danger po-delete' href='http://localhost/azanholesale/admin/purchases/delete/2582'>Yes I'm sure</a> <button class='btn po-close'>No</button>" rel="popover">
                              <i class="fa fa-trash-o">
                              </i> Delete Purchase
                            </a>
                          </li>
                        </ul>
                      </div>
                    </div>
                  </td>
                </tr>
                <tr class="purchase_link" id="2580">
                  <td class="">
                    <div class="text-center">
                      <div class="icheckbox_square-blue" aria-checked="false" aria-disabled="false" style="position: relative;">
                        <input class="checkbox multi-select input-xs" type="checkbox" name="val[]" value="2580" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;">
                        <ins class="iCheck-helper" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;">
                        </ins>
                      </div>
                    </div>
                  </td>
                  <td class=" sorting_1">25/09/2021 19:39:00
                  </td>
                  <td class=" sorting_2">PO2472
                  </td>
                  <td class="">Jasim Uddin
                  </td>
                  <td class="">
                    <div class="text-center">
                      <span class="row_status label label-success">Received
                      </span>
                    </div>
                  </td>
                  <td class="">
                    <div class="text-right">100.00
                    </div>
                  </td>
                  <td class="">
                    <div class="text-right">0.00
                    </div>
                  </td>
                  <td class="">
                    <div class="text-right">100.00
                    </div>
                  </td>
                  <td class="">
                    <div class="text-center">
                      <span class="payment_status label label-warning">Pending
                      </span>
                    </div>
                  </td>
                  <td class="">
                  </td>
                  <td class="">
                    <div class="text-center">
                      <div class="btn-group text-left">
                        <button type="button" class="btn btn-default btn-xs btn-primary dropdown-toggle" data-toggle="dropdown">Actions 
                          <span class="caret">
                          </span>
                        </button>
                        <ul class="dropdown-menu pull-right" role="menu">
                          <li>
                            <a href="http://localhost/azanholesale/admin/purchases/view/2580">
                              <i class="fa fa-file-text-o">
                              </i> Purchase Details
                            </a>
                          </li>
                          <li>
                            <a href="http://localhost/azanholesale/admin/purchases/payments/2580" data-toggle="modal" data-target="#myModal">
                              <i class="fa fa-money">
                              </i> View Payments
                            </a>
                          </li>
                          <li>
                            <a href="http://localhost/azanholesale/admin/purchases/add_payment/2580" data-toggle="modal" data-target="#myModal">
                              <i class="fa fa-money">
                              </i> Add Payment
                            </a>
                          </li>
                          <li>
                            <a href="http://localhost/azanholesale/admin/purchases/edit/2580">
                              <i class="fa fa-edit">
                              </i> Edit Purchase
                            </a>
                          </li>
                          <li>
                            <a href="http://localhost/azanholesale/admin/purchases/pdf/2580">
                              <i class="fa fa-file-pdf-o">
                              </i> Download as PDF
                            </a>
                          </li>
                          <li>
                            <a href="http://localhost/azanholesale/admin/purchases/email/2580" data-toggle="modal" data-target="#myModal">
                              <i class="fa fa-envelope">
                              </i> Email Purchase
                            </a>
                          </li>
                          <li>
                            <a href="http://localhost/azanholesale/admin/products/print_barcodes/?purchase=2580">
                              <i class="fa fa-print">
                              </i> Print Barcodes
                            </a>
                          </li>
                          <li>
                            <a href="http://localhost/azanholesale/admin/purchases/return_purchase/2580">
                              <i class="fa fa-angle-double-left">
                              </i> Return Purchase
                            </a>
                          </li>
                          <li>
                            <a href="#" class="po" title="<b>Delete Purchase</b>" data-content="<p>Are you sure?</p><a class='btn btn-danger po-delete' href='http://localhost/azanholesale/admin/purchases/delete/2580'>Yes I'm sure</a> <button class='btn po-close'>No</button>" rel="popover">
                              <i class="fa fa-trash-o">
                              </i> Delete Purchase
                            </a>
                          </li>
                        </ul>
                      </div>
                    </div>
                  </td>
                </tr>
                <tr class="purchase_link" id="2578">
                  <td class="">
                    <div class="text-center">
                      <div class="icheckbox_square-blue" aria-checked="false" aria-disabled="false" style="position: relative;">
                        <input class="checkbox multi-select input-xs" type="checkbox" name="val[]" value="2578" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;">
                        <ins class="iCheck-helper" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;">
                        </ins>
                      </div>
                    </div>
                  </td>
                  <td class=" sorting_1">25/09/2021 19:34:00
                  </td>
                  <td class=" sorting_2">PO2470
                  </td>
                  <td class="">Jasim Uddin
                  </td>
                  <td class="">
                    <div class="text-center">
                      <span class="row_status label label-success">Received
                      </span>
                    </div>
                  </td>
                  <td class="">
                    <div class="text-right">100.00
                    </div>
                  </td>
                  <td class="">
                    <div class="text-right">0.00
                    </div>
                  </td>
                  <td class="">
                    <div class="text-right">100.00
                    </div>
                  </td>
                  <td class="">
                    <div class="text-center">
                      <span class="payment_status label label-warning">Pending
                      </span>
                    </div>
                  </td>
                  <td class="">
                  </td>
                  <td class="">
                    <div class="text-center">
                      <div class="btn-group text-left">
                        <button type="button" class="btn btn-default btn-xs btn-primary dropdown-toggle" data-toggle="dropdown">Actions 
                          <span class="caret">
                          </span>
                        </button>
                        <ul class="dropdown-menu pull-right" role="menu">
                          <li>
                            <a href="http://localhost/azanholesale/admin/purchases/view/2578">
                              <i class="fa fa-file-text-o">
                              </i> Purchase Details
                            </a>
                          </li>
                          <li>
                            <a href="http://localhost/azanholesale/admin/purchases/payments/2578" data-toggle="modal" data-target="#myModal">
                              <i class="fa fa-money">
                              </i> View Payments
                            </a>
                          </li>
                          <li>
                            <a href="http://localhost/azanholesale/admin/purchases/add_payment/2578" data-toggle="modal" data-target="#myModal">
                              <i class="fa fa-money">
                              </i> Add Payment
                            </a>
                          </li>
                          <li>
                            <a href="http://localhost/azanholesale/admin/purchases/edit/2578">
                              <i class="fa fa-edit">
                              </i> Edit Purchase
                            </a>
                          </li>
                          <li>
                            <a href="http://localhost/azanholesale/admin/purchases/pdf/2578">
                              <i class="fa fa-file-pdf-o">
                              </i> Download as PDF
                            </a>
                          </li>
                          <li>
                            <a href="http://localhost/azanholesale/admin/purchases/email/2578" data-toggle="modal" data-target="#myModal">
                              <i class="fa fa-envelope">
                              </i> Email Purchase
                            </a>
                          </li>
                          <li>
                            <a href="http://localhost/azanholesale/admin/products/print_barcodes/?purchase=2578">
                              <i class="fa fa-print">
                              </i> Print Barcodes
                            </a>
                          </li>
                          <li>
                            <a href="http://localhost/azanholesale/admin/purchases/return_purchase/2578">
                              <i class="fa fa-angle-double-left">
                              </i> Return Purchase
                            </a>
                          </li>
                          <li>
                            <a href="#" class="po" title="<b>Delete Purchase</b>" data-content="<p>Are you sure?</p><a class='btn btn-danger po-delete' href='http://localhost/azanholesale/admin/purchases/delete/2578'>Yes I'm sure</a> <button class='btn po-close'>No</button>" rel="popover">
                              <i class="fa fa-trash-o">
                              </i> Delete Purchase
                            </a>
                          </li>
                        </ul>
                      </div>
                    </div>
                  </td>
                </tr>
                <tr class="purchase_link" id="2577">
                  <td class="">
                    <div class="text-center">
                      <div class="icheckbox_square-blue" aria-checked="false" aria-disabled="false" style="position: relative;">
                        <input class="checkbox multi-select input-xs" type="checkbox" name="val[]" value="2577" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;">
                        <ins class="iCheck-helper" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;">
                        </ins>
                      </div>
                    </div>
                  </td>
                  <td class=" sorting_1">25/09/2021 19:19:00
                  </td>
                  <td class=" sorting_2">PO2469
                  </td>
                  <td class="">Jasim Uddin
                  </td>
                  <td class="">
                    <div class="text-center">
                      <span class="row_status label label-success">Received
                      </span>
                    </div>
                  </td>
                  <td class="">
                    <div class="text-right">100.00
                    </div>
                  </td>
                  <td class="">
                    <div class="text-right">0.00
                    </div>
                  </td>
                  <td class="">
                    <div class="text-right">100.00
                    </div>
                  </td>
                  <td class="">
                    <div class="text-center">
                      <span class="payment_status label label-warning">Pending
                      </span>
                    </div>
                  </td>
                  <td class="">
                  </td>
                  <td class="">
                    <div class="text-center">
                      <div class="btn-group text-left">
                        <button type="button" class="btn btn-default btn-xs btn-primary dropdown-toggle" data-toggle="dropdown">Actions 
                          <span class="caret">
                          </span>
                        </button>
                        <ul class="dropdown-menu pull-right" role="menu">
                          <li>
                            <a href="http://localhost/azanholesale/admin/purchases/view/2577">
                              <i class="fa fa-file-text-o">
                              </i> Purchase Details
                            </a>
                          </li>
                          <li>
                            <a href="http://localhost/azanholesale/admin/purchases/payments/2577" data-toggle="modal" data-target="#myModal">
                              <i class="fa fa-money">
                              </i> View Payments
                            </a>
                          </li>
                          <li>
                            <a href="http://localhost/azanholesale/admin/purchases/add_payment/2577" data-toggle="modal" data-target="#myModal">
                              <i class="fa fa-money">
                              </i> Add Payment
                            </a>
                          </li>
                          <li>
                            <a href="http://localhost/azanholesale/admin/purchases/edit/2577">
                              <i class="fa fa-edit">
                              </i> Edit Purchase
                            </a>
                          </li>
                          <li>
                            <a href="http://localhost/azanholesale/admin/purchases/pdf/2577">
                              <i class="fa fa-file-pdf-o">
                              </i> Download as PDF
                            </a>
                          </li>
                          <li>
                            <a href="http://localhost/azanholesale/admin/purchases/email/2577" data-toggle="modal" data-target="#myModal">
                              <i class="fa fa-envelope">
                              </i> Email Purchase
                            </a>
                          </li>
                          <li>
                            <a href="http://localhost/azanholesale/admin/products/print_barcodes/?purchase=2577">
                              <i class="fa fa-print">
                              </i> Print Barcodes
                            </a>
                          </li>
                          <li>
                            <a href="http://localhost/azanholesale/admin/purchases/return_purchase/2577">
                              <i class="fa fa-angle-double-left">
                              </i> Return Purchase
                            </a>
                          </li>
                          <li>
                            <a href="#" class="po" title="<b>Delete Purchase</b>" data-content="<p>Are you sure?</p><a class='btn btn-danger po-delete' href='http://localhost/azanholesale/admin/purchases/delete/2577'>Yes I'm sure</a> <button class='btn po-close'>No</button>" rel="popover">
                              <i class="fa fa-trash-o">
                              </i> Delete Purchase
                            </a>
                          </li>
                        </ul>
                      </div>
                    </div>
                  </td>
                </tr>
                <tr class="purchase_link" id="2576">
                  <td class="">
                    <div class="text-center">
                      <div class="icheckbox_square-blue" aria-checked="false" aria-disabled="false" style="position: relative;">
                        <input class="checkbox multi-select input-xs" type="checkbox" name="val[]" value="2576" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;">
                        <ins class="iCheck-helper" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;">
                        </ins>
                      </div>
                    </div>
                  </td>
                  <td class=" sorting_1">25/09/2021 19:19:00
                  </td>
                  <td class=" sorting_2">PO2468
                  </td>
                  <td class="">Jasim Uddin
                  </td>
                  <td class="">
                    <div class="text-center">
                      <span class="row_status label label-success">Received
                      </span>
                    </div>
                  </td>
                  <td class="">
                    <div class="text-right">100.00
                    </div>
                  </td>
                  <td class="">
                    <div class="text-right">0.00
                    </div>
                  </td>
                  <td class="">
                    <div class="text-right">100.00
                    </div>
                  </td>
                  <td class="">
                    <div class="text-center">
                      <span class="payment_status label label-warning">Pending
                      </span>
                    </div>
                  </td>
                  <td class="">
                  </td>
                  <td class="">
                    <div class="text-center">
                      <div class="btn-group text-left">
                        <button type="button" class="btn btn-default btn-xs btn-primary dropdown-toggle" data-toggle="dropdown">Actions 
                          <span class="caret">
                          </span>
                        </button>
                        <ul class="dropdown-menu pull-right" role="menu">
                          <li>
                            <a href="http://localhost/azanholesale/admin/purchases/view/2576">
                              <i class="fa fa-file-text-o">
                              </i> Purchase Details
                            </a>
                          </li>
                          <li>
                            <a href="http://localhost/azanholesale/admin/purchases/payments/2576" data-toggle="modal" data-target="#myModal">
                              <i class="fa fa-money">
                              </i> View Payments
                            </a>
                          </li>
                          <li>
                            <a href="http://localhost/azanholesale/admin/purchases/add_payment/2576" data-toggle="modal" data-target="#myModal">
                              <i class="fa fa-money">
                              </i> Add Payment
                            </a>
                          </li>
                          <li>
                            <a href="http://localhost/azanholesale/admin/purchases/edit/2576">
                              <i class="fa fa-edit">
                              </i> Edit Purchase
                            </a>
                          </li>
                          <li>
                            <a href="http://localhost/azanholesale/admin/purchases/pdf/2576">
                              <i class="fa fa-file-pdf-o">
                              </i> Download as PDF
                            </a>
                          </li>
                          <li>
                            <a href="http://localhost/azanholesale/admin/purchases/email/2576" data-toggle="modal" data-target="#myModal">
                              <i class="fa fa-envelope">
                              </i> Email Purchase
                            </a>
                          </li>
                          <li>
                            <a href="http://localhost/azanholesale/admin/products/print_barcodes/?purchase=2576">
                              <i class="fa fa-print">
                              </i> Print Barcodes
                            </a>
                          </li>
                          <li>
                            <a href="http://localhost/azanholesale/admin/purchases/return_purchase/2576">
                              <i class="fa fa-angle-double-left">
                              </i> Return Purchase
                            </a>
                          </li>
                          <li>
                            <a href="#" class="po" title="<b>Delete Purchase</b>" data-content="<p>Are you sure?</p><a class='btn btn-danger po-delete' href='http://localhost/azanholesale/admin/purchases/delete/2576'>Yes I'm sure</a> <button class='btn po-close'>No</button>" rel="popover">
                              <i class="fa fa-trash-o">
                              </i> Delete Purchase
                            </a>
                          </li>
                        </ul>
                      </div>
                    </div>
                  </td>
                </tr>
                <tr class="purchase_link" id="2575">
                  <td class="">
                    <div class="text-center">
                      <div class="icheckbox_square-blue" aria-checked="false" aria-disabled="false" style="position: relative;">
                        <input class="checkbox multi-select input-xs" type="checkbox" name="val[]" value="2575" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;">
                        <ins class="iCheck-helper" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;">
                        </ins>
                      </div>
                    </div>
                  </td>
                  <td class=" sorting_1">25/09/2021 19:13:00
                  </td>
                  <td class=" sorting_2">PO2467
                  </td>
                  <td class="">Jasim Uddin
                  </td>
                  <td class="">
                    <div class="text-center">
                      <span class="row_status label label-success">Received
                      </span>
                    </div>
                  </td>
                  <td class="">
                    <div class="text-right">200.00
                    </div>
                  </td>
                  <td class="">
                    <div class="text-right">0.00
                    </div>
                  </td>
                  <td class="">
                    <div class="text-right">200.00
                    </div>
                  </td>
                  <td class="">
                    <div class="text-center">
                      <span class="payment_status label label-warning">Pending
                      </span>
                    </div>
                  </td>
                  <td class="">
                  </td>
                  <td class="">
                    <div class="text-center">
                      <div class="btn-group text-left">
                        <button type="button" class="btn btn-default btn-xs btn-primary dropdown-toggle" data-toggle="dropdown">Actions 
                          <span class="caret">
                          </span>
                        </button>
                        <ul class="dropdown-menu pull-right" role="menu">
                          <li>
                            <a href="http://localhost/azanholesale/admin/purchases/view/2575">
                              <i class="fa fa-file-text-o">
                              </i> Purchase Details
                            </a>
                          </li>
                          <li>
                            <a href="http://localhost/azanholesale/admin/purchases/payments/2575" data-toggle="modal" data-target="#myModal">
                              <i class="fa fa-money">
                              </i> View Payments
                            </a>
                          </li>
                          <li>
                            <a href="http://localhost/azanholesale/admin/purchases/add_payment/2575" data-toggle="modal" data-target="#myModal">
                              <i class="fa fa-money">
                              </i> Add Payment
                            </a>
                          </li>
                          <li>
                            <a href="http://localhost/azanholesale/admin/purchases/edit/2575">
                              <i class="fa fa-edit">
                              </i> Edit Purchase
                            </a>
                          </li>
                          <li>
                            <a href="http://localhost/azanholesale/admin/purchases/pdf/2575">
                              <i class="fa fa-file-pdf-o">
                              </i> Download as PDF
                            </a>
                          </li>
                          <li>
                            <a href="http://localhost/azanholesale/admin/purchases/email/2575" data-toggle="modal" data-target="#myModal">
                              <i class="fa fa-envelope">
                              </i> Email Purchase
                            </a>
                          </li>
                          <li>
                            <a href="http://localhost/azanholesale/admin/products/print_barcodes/?purchase=2575">
                              <i class="fa fa-print">
                              </i> Print Barcodes
                            </a>
                          </li>
                          <li>
                            <a href="http://localhost/azanholesale/admin/purchases/return_purchase/2575">
                              <i class="fa fa-angle-double-left">
                              </i> Return Purchase
                            </a>
                          </li>
                          <li>
                            <a href="#" class="po" title="<b>Delete Purchase</b>" data-content="<p>Are you sure?</p><a class='btn btn-danger po-delete' href='http://localhost/azanholesale/admin/purchases/delete/2575'>Yes I'm sure</a> <button class='btn po-close'>No</button>" rel="popover">
                              <i class="fa fa-trash-o">
                              </i> Delete Purchase
                            </a>
                          </li>
                        </ul>
                      </div>
                    </div>
                  </td>
                </tr>
                <tr class="purchase_link" id="2574">
                  <td class="">
                    <div class="text-center">
                      <div class="icheckbox_square-blue" aria-checked="false" aria-disabled="false" style="position: relative;">
                        <input class="checkbox multi-select input-xs" type="checkbox" name="val[]" value="2574" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;">
                        <ins class="iCheck-helper" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;">
                        </ins>
                      </div>
                    </div>
                  </td>
                  <td class=" sorting_1">25/09/2021 19:09:00
                  </td>
                  <td class=" sorting_2">PO2466
                  </td>
                  <td class="">Jasim Uddin
                  </td>
                  <td class="">
                    <div class="text-center">
                      <span class="row_status label label-success">Received
                      </span>
                    </div>
                  </td>
                  <td class="">
                    <div class="text-right">100.00
                    </div>
                  </td>
                  <td class="">
                    <div class="text-right">0.00
                    </div>
                  </td>
                  <td class="">
                    <div class="text-right">100.00
                    </div>
                  </td>
                  <td class="">
                    <div class="text-center">
                      <span class="payment_status label label-warning">Pending
                      </span>
                    </div>
                  </td>
                  <td class="">
                  </td>
                  <td class="">
                    <div class="text-center">
                      <div class="btn-group text-left">
                        <button type="button" class="btn btn-default btn-xs btn-primary dropdown-toggle" data-toggle="dropdown">Actions 
                          <span class="caret">
                          </span>
                        </button>
                        <ul class="dropdown-menu pull-right" role="menu">
                          <li>
                            <a href="http://localhost/azanholesale/admin/purchases/view/2574">
                              <i class="fa fa-file-text-o">
                              </i> Purchase Details
                            </a>
                          </li>
                          <li>
                            <a href="http://localhost/azanholesale/admin/purchases/payments/2574" data-toggle="modal" data-target="#myModal">
                              <i class="fa fa-money">
                              </i> View Payments
                            </a>
                          </li>
                          <li>
                            <a href="http://localhost/azanholesale/admin/purchases/add_payment/2574" data-toggle="modal" data-target="#myModal">
                              <i class="fa fa-money">
                              </i> Add Payment
                            </a>
                          </li>
                          <li>
                            <a href="http://localhost/azanholesale/admin/purchases/edit/2574">
                              <i class="fa fa-edit">
                              </i> Edit Purchase
                            </a>
                          </li>
                          <li>
                            <a href="http://localhost/azanholesale/admin/purchases/pdf/2574">
                              <i class="fa fa-file-pdf-o">
                              </i> Download as PDF
                            </a>
                          </li>
                          <li>
                            <a href="http://localhost/azanholesale/admin/purchases/email/2574" data-toggle="modal" data-target="#myModal">
                              <i class="fa fa-envelope">
                              </i> Email Purchase
                            </a>
                          </li>
                          <li>
                            <a href="http://localhost/azanholesale/admin/products/print_barcodes/?purchase=2574">
                              <i class="fa fa-print">
                              </i> Print Barcodes
                            </a>
                          </li>
                          <li>
                            <a href="http://localhost/azanholesale/admin/purchases/return_purchase/2574">
                              <i class="fa fa-angle-double-left">
                              </i> Return Purchase
                            </a>
                          </li>
                          <li>
                            <a href="#" class="po" title="<b>Delete Purchase</b>" data-content="<p>Are you sure?</p><a class='btn btn-danger po-delete' href='http://localhost/azanholesale/admin/purchases/delete/2574'>Yes I'm sure</a> <button class='btn po-close'>No</button>" rel="popover">
                              <i class="fa fa-trash-o">
                              </i> Delete Purchase
                            </a>
                          </li>
                        </ul>
                      </div>
                    </div>
                  </td>
                </tr>
                <tr class="purchase_link" id="2573">
                  <td class="">
                    <div class="text-center">
                      <div class="icheckbox_square-blue" aria-checked="false" aria-disabled="false" style="position: relative;">
                        <input class="checkbox multi-select input-xs" type="checkbox" name="val[]" value="2573" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;">
                        <ins class="iCheck-helper" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;">
                        </ins>
                      </div>
                    </div>
                  </td>
                  <td class=" sorting_1">25/09/2021 12:32:00
                  </td>
                  <td class=" sorting_2">PO2465
                  </td>
                  <td class="">Bellal (London)
                  </td>
                  <td class="">
                    <div class="text-center">
                      <span class="row_status label label-success">Received
                      </span>
                    </div>
                  </td>
                  <td class="">
                    <div class="text-right">988,798.00
                    </div>
                  </td>
                  <td class="">
                    <div class="text-right">0.00
                    </div>
                  </td>
                  <td class="">
                    <div class="text-right">988,798.00
                    </div>
                  </td>
                  <td class="">
                    <div class="text-center">
                      <span class="payment_status label label-warning">Pending
                      </span>
                    </div>
                  </td>
                  <td class="">
                  </td>
                  <td class="">
                    <div class="text-center">
                      <div class="btn-group text-left">
                        <button type="button" class="btn btn-default btn-xs btn-primary dropdown-toggle" data-toggle="dropdown">Actions 
                          <span class="caret">
                          </span>
                        </button>
                        <ul class="dropdown-menu pull-right" role="menu">
                          <li>
                            <a href="http://localhost/azanholesale/admin/purchases/view/2573">
                              <i class="fa fa-file-text-o">
                              </i> Purchase Details
                            </a>
                          </li>
                          <li>
                            <a href="http://localhost/azanholesale/admin/purchases/payments/2573" data-toggle="modal" data-target="#myModal">
                              <i class="fa fa-money">
                              </i> View Payments
                            </a>
                          </li>
                          <li>
                            <a href="http://localhost/azanholesale/admin/purchases/add_payment/2573" data-toggle="modal" data-target="#myModal">
                              <i class="fa fa-money">
                              </i> Add Payment
                            </a>
                          </li>
                          <li>
                            <a href="http://localhost/azanholesale/admin/purchases/edit/2573">
                              <i class="fa fa-edit">
                              </i> Edit Purchase
                            </a>
                          </li>
                          <li>
                            <a href="http://localhost/azanholesale/admin/purchases/pdf/2573">
                              <i class="fa fa-file-pdf-o">
                              </i> Download as PDF
                            </a>
                          </li>
                          <li>
                            <a href="http://localhost/azanholesale/admin/purchases/email/2573" data-toggle="modal" data-target="#myModal">
                              <i class="fa fa-envelope">
                              </i> Email Purchase
                            </a>
                          </li>
                          <li>
                            <a href="http://localhost/azanholesale/admin/products/print_barcodes/?purchase=2573">
                              <i class="fa fa-print">
                              </i> Print Barcodes
                            </a>
                          </li>
                          <li>
                            <a href="http://localhost/azanholesale/admin/purchases/return_purchase/2573">
                              <i class="fa fa-angle-double-left">
                              </i> Return Purchase
                            </a>
                          </li>
                          <li>
                            <a href="#" class="po" title="<b>Delete Purchase</b>" data-content="<p>Are you sure?</p><a class='btn btn-danger po-delete' href='http://localhost/azanholesale/admin/purchases/delete/2573'>Yes I'm sure</a> <button class='btn po-close'>No</button>" rel="popover">
                              <i class="fa fa-trash-o">
                              </i> Delete Purchase
                            </a>
                          </li>
                        </ul>
                      </div>
                    </div>
                  </td>
                </tr>
                <tr class="purchase_link" id="2572">
                  <td class="">
                    <div class="text-center">
                      <div class="icheckbox_square-blue" aria-checked="false" aria-disabled="false" style="position: relative;">
                        <input class="checkbox multi-select input-xs" type="checkbox" name="val[]" value="2572" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;">
                        <ins class="iCheck-helper" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;">
                        </ins>
                      </div>
                    </div>
                  </td>
                  <td class=" sorting_1">25/09/2021 11:58:00
                  </td>
                  <td class=" sorting_2">PO2464
                  </td>
                  <td class="">Bellal (London)
                  </td>
                  <td class="">
                    <div class="text-center">
                      <span class="row_status label label-success">Received
                      </span>
                    </div>
                  </td>
                  <td class="">
                    <div class="text-right">518,640.00
                    </div>
                  </td>
                  <td class="">
                    <div class="text-right">0.00
                    </div>
                  </td>
                  <td class="">
                    <div class="text-right">518,640.00
                    </div>
                  </td>
                  <td class="">
                    <div class="text-center">
                      <span class="payment_status label label-warning">Pending
                      </span>
                    </div>
                  </td>
                  <td class="">
                  </td>
                  <td class="">
                    <div class="text-center">
                      <div class="btn-group text-left">
                        <button type="button" class="btn btn-default btn-xs btn-primary dropdown-toggle" data-toggle="dropdown">Actions 
                          <span class="caret">
                          </span>
                        </button>
                        <ul class="dropdown-menu pull-right" role="menu">
                          <li>
                            <a href="http://localhost/azanholesale/admin/purchases/view/2572">
                              <i class="fa fa-file-text-o">
                              </i> Purchase Details
                            </a>
                          </li>
                          <li>
                            <a href="http://localhost/azanholesale/admin/purchases/payments/2572" data-toggle="modal" data-target="#myModal">
                              <i class="fa fa-money">
                              </i> View Payments
                            </a>
                          </li>
                          <li>
                            <a href="http://localhost/azanholesale/admin/purchases/add_payment/2572" data-toggle="modal" data-target="#myModal">
                              <i class="fa fa-money">
                              </i> Add Payment
                            </a>
                          </li>
                          <li>
                            <a href="http://localhost/azanholesale/admin/purchases/edit/2572">
                              <i class="fa fa-edit">
                              </i> Edit Purchase
                            </a>
                          </li>
                          <li>
                            <a href="http://localhost/azanholesale/admin/purchases/pdf/2572">
                              <i class="fa fa-file-pdf-o">
                              </i> Download as PDF
                            </a>
                          </li>
                          <li>
                            <a href="http://localhost/azanholesale/admin/purchases/email/2572" data-toggle="modal" data-target="#myModal">
                              <i class="fa fa-envelope">
                              </i> Email Purchase
                            </a>
                          </li>
                          <li>
                            <a href="http://localhost/azanholesale/admin/products/print_barcodes/?purchase=2572">
                              <i class="fa fa-print">
                              </i> Print Barcodes
                            </a>
                          </li>
                          <li>
                            <a href="http://localhost/azanholesale/admin/purchases/return_purchase/2572">
                              <i class="fa fa-angle-double-left">
                              </i> Return Purchase
                            </a>
                          </li>
                          <li>
                            <a href="#" class="po" title="<b>Delete Purchase</b>" data-content="<p>Are you sure?</p><a class='btn btn-danger po-delete' href='http://localhost/azanholesale/admin/purchases/delete/2572'>Yes I'm sure</a> <button class='btn po-close'>No</button>" rel="popover">
                              <i class="fa fa-trash-o">
                              </i> Delete Purchase
                            </a>
                          </li>
                        </ul>
                      </div>
                    </div>
                  </td>
                </tr>
                <tr class="purchase_link" id="2583">
                  <td class="">
                    <div class="text-center">
                      <div class="icheckbox_square-blue" aria-checked="false" aria-disabled="false" style="position: relative;">
                        <input class="checkbox multi-select input-xs" type="checkbox" name="val[]" value="2583" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;">
                        <ins class="iCheck-helper" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;">
                        </ins>
                      </div>
                    </div>
                  </td>
                  <td class=" sorting_1">25/09/2021 10:06:00
                  </td>
                  <td class=" sorting_2">PO2475
                  </td>
                  <td class="">TM Rubel
                  </td>
                  <td class="">
                    <div class="text-center">
                      <span class="row_status label label-success">Received
                      </span>
                    </div>
                  </td>
                  <td class="">
                    <div class="text-right">4,050.00
                    </div>
                  </td>
                  <td class="">
                    <div class="text-right">0.00
                    </div>
                  </td>
                  <td class="">
                    <div class="text-right">4,050.00
                    </div>
                  </td>
                  <td class="">
                    <div class="text-center">
                      <span class="payment_status label label-warning">Pending
                      </span>
                    </div>
                  </td>
                  <td class="">
                  </td>
                  <td class="">
                    <div class="text-center">
                      <div class="btn-group text-left">
                        <button type="button" class="btn btn-default btn-xs btn-primary dropdown-toggle" data-toggle="dropdown">Actions 
                          <span class="caret">
                          </span>
                        </button>
                        <ul class="dropdown-menu pull-right" role="menu">
                          <li>
                            <a href="http://localhost/azanholesale/admin/purchases/view/2583">
                              <i class="fa fa-file-text-o">
                              </i> Purchase Details
                            </a>
                          </li>
                          <li>
                            <a href="http://localhost/azanholesale/admin/purchases/payments/2583" data-toggle="modal" data-target="#myModal">
                              <i class="fa fa-money">
                              </i> View Payments
                            </a>
                          </li>
                          <li>
                            <a href="http://localhost/azanholesale/admin/purchases/add_payment/2583" data-toggle="modal" data-target="#myModal">
                              <i class="fa fa-money">
                              </i> Add Payment
                            </a>
                          </li>
                          <li>
                            <a href="http://localhost/azanholesale/admin/purchases/edit/2583">
                              <i class="fa fa-edit">
                              </i> Edit Purchase
                            </a>
                          </li>
                          <li>
                            <a href="http://localhost/azanholesale/admin/purchases/pdf/2583">
                              <i class="fa fa-file-pdf-o">
                              </i> Download as PDF
                            </a>
                          </li>
                          <li>
                            <a href="http://localhost/azanholesale/admin/purchases/email/2583" data-toggle="modal" data-target="#myModal">
                              <i class="fa fa-envelope">
                              </i> Email Purchase
                            </a>
                          </li>
                          <li>
                            <a href="http://localhost/azanholesale/admin/products/print_barcodes/?purchase=2583">
                              <i class="fa fa-print">
                              </i> Print Barcodes
                            </a>
                          </li>
                          <li>
                            <a href="http://localhost/azanholesale/admin/purchases/return_purchase/2583">
                              <i class="fa fa-angle-double-left">
                              </i> Return Purchase
                            </a>
                          </li>
                          <li>
                            <a href="#" class="po" title="<b>Delete Purchase</b>" data-content="<p>Are you sure?</p><a class='btn btn-danger po-delete' href='http://localhost/azanholesale/admin/purchases/delete/2583'>Yes I'm sure</a> <button class='btn po-close'>No</button>" rel="popover">
                              <i class="fa fa-trash-o">
                              </i> Delete Purchase
                            </a>
                          </li>
                        </ul>
                      </div>
                    </div>
                  </td>
                </tr>
                <tr class="purchase_link" id="2571">
                  <td class="">
                    <div class="text-center">
                      <div class="icheckbox_square-blue" aria-checked="false" aria-disabled="false" style="position: relative;">
                        <input class="checkbox multi-select input-xs" type="checkbox" name="val[]" value="2571" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;">
                        <ins class="iCheck-helper" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;">
                        </ins>
                      </div>
                    </div>
                  </td>
                  <td class=" sorting_1">25/09/2021 09:14:00
                  </td>
                  <td class=" sorting_2">PO2463
                  </td>
                  <td class="">Bellal (London)
                  </td>
                  <td class="">
                    <div class="text-center">
                      <span class="row_status label label-success">Received
                      </span>
                    </div>
                  </td>
                  <td class="">
                    <div class="text-right">479,682.00
                    </div>
                  </td>
                  <td class="">
                    <div class="text-right">0.00
                    </div>
                  </td>
                  <td class="">
                    <div class="text-right">479,682.00
                    </div>
                  </td>
                  <td class="">
                    <div class="text-center">
                      <span class="payment_status label label-warning">Pending
                      </span>
                    </div>
                  </td>
                  <td class="">
                  </td>
                  <td class="">
                    <div class="text-center">
                      <div class="btn-group text-left">
                        <button type="button" class="btn btn-default btn-xs btn-primary dropdown-toggle" data-toggle="dropdown">Actions 
                          <span class="caret">
                          </span>
                        </button>
                        <ul class="dropdown-menu pull-right" role="menu">
                          <li>
                            <a href="http://localhost/azanholesale/admin/purchases/view/2571">
                              <i class="fa fa-file-text-o">
                              </i> Purchase Details
                            </a>
                          </li>
                          <li>
                            <a href="http://localhost/azanholesale/admin/purchases/payments/2571" data-toggle="modal" data-target="#myModal">
                              <i class="fa fa-money">
                              </i> View Payments
                            </a>
                          </li>
                          <li>
                            <a href="http://localhost/azanholesale/admin/purchases/add_payment/2571" data-toggle="modal" data-target="#myModal">
                              <i class="fa fa-money">
                              </i> Add Payment
                            </a>
                          </li>
                          <li>
                            <a href="http://localhost/azanholesale/admin/purchases/edit/2571">
                              <i class="fa fa-edit">
                              </i> Edit Purchase
                            </a>
                          </li>
                          <li>
                            <a href="http://localhost/azanholesale/admin/purchases/pdf/2571">
                              <i class="fa fa-file-pdf-o">
                              </i> Download as PDF
                            </a>
                          </li>
                          <li>
                            <a href="http://localhost/azanholesale/admin/purchases/email/2571" data-toggle="modal" data-target="#myModal">
                              <i class="fa fa-envelope">
                              </i> Email Purchase
                            </a>
                          </li>
                          <li>
                            <a href="http://localhost/azanholesale/admin/products/print_barcodes/?purchase=2571">
                              <i class="fa fa-print">
                              </i> Print Barcodes
                            </a>
                          </li>
                          <li>
                            <a href="http://localhost/azanholesale/admin/purchases/return_purchase/2571">
                              <i class="fa fa-angle-double-left">
                              </i> Return Purchase
                            </a>
                          </li>
                          <li>
                            <a href="#" class="po" title="<b>Delete Purchase</b>" data-content="<p>Are you sure?</p><a class='btn btn-danger po-delete' href='http://localhost/azanholesale/admin/purchases/delete/2571'>Yes I'm sure</a> <button class='btn po-close'>No</button>" rel="popover">
                              <i class="fa fa-trash-o">
                              </i> Delete Purchase
                            </a>
                          </li>
                        </ul>
                      </div>
                    </div>
                  </td>
                </tr>
                <tr class="purchase_link" id="2570">
                  <td class="">
                    <div class="text-center">
                      <div class="icheckbox_square-blue" aria-checked="false" aria-disabled="false" style="position: relative;">
                        <input class="checkbox multi-select input-xs" type="checkbox" name="val[]" value="2570" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;">
                        <ins class="iCheck-helper" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;">
                        </ins>
                      </div>
                    </div>
                  </td>
                  <td class=" sorting_1">24/09/2021 18:34:00
                  </td>
                  <td class=" sorting_2">PO2462
                  </td>
                  <td class="">Bellal (London)
                  </td>
                  <td class="">
                    <div class="text-center">
                      <span class="row_status label label-success">Received
                      </span>
                    </div>
                  </td>
                  <td class="">
                    <div class="text-right">1,180,035.00
                    </div>
                  </td>
                  <td class="">
                    <div class="text-right">0.00
                    </div>
                  </td>
                  <td class="">
                    <div class="text-right">1,180,035.00
                    </div>
                  </td>
                  <td class="">
                    <div class="text-center">
                      <span class="payment_status label label-warning">Pending
                      </span>
                    </div>
                  </td>
                  <td class="">
                  </td>
                  <td class="">
                    <div class="text-center">
                      <div class="btn-group text-left">
                        <button type="button" class="btn btn-default btn-xs btn-primary dropdown-toggle" data-toggle="dropdown">Actions 
                          <span class="caret">
                          </span>
                        </button>
                        <ul class="dropdown-menu pull-right" role="menu">
                          <li>
                            <a href="http://localhost/azanholesale/admin/purchases/view/2570">
                              <i class="fa fa-file-text-o">
                              </i> Purchase Details
                            </a>
                          </li>
                          <li>
                            <a href="http://localhost/azanholesale/admin/purchases/payments/2570" data-toggle="modal" data-target="#myModal">
                              <i class="fa fa-money">
                              </i> View Payments
                            </a>
                          </li>
                          <li>
                            <a href="http://localhost/azanholesale/admin/purchases/add_payment/2570" data-toggle="modal" data-target="#myModal">
                              <i class="fa fa-money">
                              </i> Add Payment
                            </a>
                          </li>
                          <li>
                            <a href="http://localhost/azanholesale/admin/purchases/edit/2570">
                              <i class="fa fa-edit">
                              </i> Edit Purchase
                            </a>
                          </li>
                          <li>
                            <a href="http://localhost/azanholesale/admin/purchases/pdf/2570">
                              <i class="fa fa-file-pdf-o">
                              </i> Download as PDF
                            </a>
                          </li>
                          <li>
                            <a href="http://localhost/azanholesale/admin/purchases/email/2570" data-toggle="modal" data-target="#myModal">
                              <i class="fa fa-envelope">
                              </i> Email Purchase
                            </a>
                          </li>
                          <li>
                            <a href="http://localhost/azanholesale/admin/products/print_barcodes/?purchase=2570">
                              <i class="fa fa-print">
                              </i> Print Barcodes
                            </a>
                          </li>
                          <li>
                            <a href="http://localhost/azanholesale/admin/purchases/return_purchase/2570">
                              <i class="fa fa-angle-double-left">
                              </i> Return Purchase
                            </a>
                          </li>
                          <li>
                            <a href="#" class="po" title="<b>Delete Purchase</b>" data-content="<p>Are you sure?</p><a class='btn btn-danger po-delete' href='http://localhost/azanholesale/admin/purchases/delete/2570'>Yes I'm sure</a> <button class='btn po-close'>No</button>" rel="popover">
                              <i class="fa fa-trash-o">
                              </i> Delete Purchase
                            </a>
                          </li>
                        </ul>
                      </div>
                    </div>
                  </td>
                </tr>
                <tr class="purchase_link" id="2569">
                  <td class="">
                    <div class="text-center">
                      <div class="icheckbox_square-blue" aria-checked="false" aria-disabled="false" style="position: relative;">
                        <input class="checkbox multi-select input-xs" type="checkbox" name="val[]" value="2569" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;">
                        <ins class="iCheck-helper" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;">
                        </ins>
                      </div>
                    </div>
                  </td>
                  <td class=" sorting_1">24/09/2021 18:34:00
                  </td>
                  <td class=" sorting_2">PO2461
                  </td>
                  <td class="">Bellal (London)
                  </td>
                  <td class="">
                    <div class="text-center">
                      <span class="row_status label label-success">Received
                      </span>
                    </div>
                  </td>
                  <td class="">
                    <div class="text-right">249,060.00
                    </div>
                  </td>
                  <td class="">
                    <div class="text-right">0.00
                    </div>
                  </td>
                  <td class="">
                    <div class="text-right">249,060.00
                    </div>
                  </td>
                  <td class="">
                    <div class="text-center">
                      <span class="payment_status label label-warning">Pending
                      </span>
                    </div>
                  </td>
                  <td class="">
                  </td>
                  <td class="">
                    <div class="text-center">
                      <div class="btn-group text-left">
                        <button type="button" class="btn btn-default btn-xs btn-primary dropdown-toggle" data-toggle="dropdown">Actions 
                          <span class="caret">
                          </span>
                        </button>
                        <ul class="dropdown-menu pull-right" role="menu">
                          <li>
                            <a href="http://localhost/azanholesale/admin/purchases/view/2569">
                              <i class="fa fa-file-text-o">
                              </i> Purchase Details
                            </a>
                          </li>
                          <li>
                            <a href="http://localhost/azanholesale/admin/purchases/payments/2569" data-toggle="modal" data-target="#myModal">
                              <i class="fa fa-money">
                              </i> View Payments
                            </a>
                          </li>
                          <li>
                            <a href="http://localhost/azanholesale/admin/purchases/add_payment/2569" data-toggle="modal" data-target="#myModal">
                              <i class="fa fa-money">
                              </i> Add Payment
                            </a>
                          </li>
                          <li>
                            <a href="http://localhost/azanholesale/admin/purchases/edit/2569">
                              <i class="fa fa-edit">
                              </i> Edit Purchase
                            </a>
                          </li>
                          <li>
                            <a href="http://localhost/azanholesale/admin/purchases/pdf/2569">
                              <i class="fa fa-file-pdf-o">
                              </i> Download as PDF
                            </a>
                          </li>
                          <li>
                            <a href="http://localhost/azanholesale/admin/purchases/email/2569" data-toggle="modal" data-target="#myModal">
                              <i class="fa fa-envelope">
                              </i> Email Purchase
                            </a>
                          </li>
                          <li>
                            <a href="http://localhost/azanholesale/admin/products/print_barcodes/?purchase=2569">
                              <i class="fa fa-print">
                              </i> Print Barcodes
                            </a>
                          </li>
                          <li>
                            <a href="http://localhost/azanholesale/admin/purchases/return_purchase/2569">
                              <i class="fa fa-angle-double-left">
                              </i> Return Purchase
                            </a>
                          </li>
                          <li>
                            <a href="#" class="po" title="<b>Delete Purchase</b>" data-content="<p>Are you sure?</p><a class='btn btn-danger po-delete' href='http://localhost/azanholesale/admin/purchases/delete/2569'>Yes I'm sure</a> <button class='btn po-close'>No</button>" rel="popover">
                              <i class="fa fa-trash-o">
                              </i> Delete Purchase
                            </a>
                          </li>
                        </ul>
                      </div>
                    </div>
                  </td>
                </tr>
                <tr class="purchase_link" id="2568">
                  <td class="">
                    <div class="text-center">
                      <div class="icheckbox_square-blue" aria-checked="false" aria-disabled="false" style="position: relative;">
                        <input class="checkbox multi-select input-xs" type="checkbox" name="val[]" value="2568" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;">
                        <ins class="iCheck-helper" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;">
                        </ins>
                      </div>
                    </div>
                  </td>
                  <td class=" sorting_1">24/09/2021 16:46:00
                  </td>
                  <td class=" sorting_2">PO2460
                  </td>
                  <td class="">Cosmetics World
                  </td>
                  <td class="">
                    <div class="text-center">
                      <span class="row_status label label-success">Received
                      </span>
                    </div>
                  </td>
                  <td class="">
                    <div class="text-right">25,440.00
                    </div>
                  </td>
                  <td class="">
                    <div class="text-right">0.00
                    </div>
                  </td>
                  <td class="">
                    <div class="text-right">25,440.00
                    </div>
                  </td>
                  <td class="">
                    <div class="text-center">
                      <span class="payment_status label label-warning">Pending
                      </span>
                    </div>
                  </td>
                  <td class="">
                  </td>
                  <td class="">
                    <div class="text-center">
                      <div class="btn-group text-left">
                        <button type="button" class="btn btn-default btn-xs btn-primary dropdown-toggle" data-toggle="dropdown">Actions 
                          <span class="caret">
                          </span>
                        </button>
                        <ul class="dropdown-menu pull-right" role="menu">
                          <li>
                            <a href="http://localhost/azanholesale/admin/purchases/view/2568">
                              <i class="fa fa-file-text-o">
                              </i> Purchase Details
                            </a>
                          </li>
                          <li>
                            <a href="http://localhost/azanholesale/admin/purchases/payments/2568" data-toggle="modal" data-target="#myModal">
                              <i class="fa fa-money">
                              </i> View Payments
                            </a>
                          </li>
                          <li>
                            <a href="http://localhost/azanholesale/admin/purchases/add_payment/2568" data-toggle="modal" data-target="#myModal">
                              <i class="fa fa-money">
                              </i> Add Payment
                            </a>
                          </li>
                          <li>
                            <a href="http://localhost/azanholesale/admin/purchases/edit/2568">
                              <i class="fa fa-edit">
                              </i> Edit Purchase
                            </a>
                          </li>
                          <li>
                            <a href="http://localhost/azanholesale/admin/purchases/pdf/2568">
                              <i class="fa fa-file-pdf-o">
                              </i> Download as PDF
                            </a>
                          </li>
                          <li>
                            <a href="http://localhost/azanholesale/admin/purchases/email/2568" data-toggle="modal" data-target="#myModal">
                              <i class="fa fa-envelope">
                              </i> Email Purchase
                            </a>
                          </li>
                          <li>
                            <a href="http://localhost/azanholesale/admin/products/print_barcodes/?purchase=2568">
                              <i class="fa fa-print">
                              </i> Print Barcodes
                            </a>
                          </li>
                          <li>
                            <a href="http://localhost/azanholesale/admin/purchases/return_purchase/2568">
                              <i class="fa fa-angle-double-left">
                              </i> Return Purchase
                            </a>
                          </li>
                          <li>
                            <a href="#" class="po" title="<b>Delete Purchase</b>" data-content="<p>Are you sure?</p><a class='btn btn-danger po-delete' href='http://localhost/azanholesale/admin/purchases/delete/2568'>Yes I'm sure</a> <button class='btn po-close'>No</button>" rel="popover">
                              <i class="fa fa-trash-o">
                              </i> Delete Purchase
                            </a>
                          </li>
                        </ul>
                      </div>
                    </div>
                  </td>
                </tr>
                <tr class="purchase_link" id="2567">
                  <td class="">
                    <div class="text-center">
                      <div class="icheckbox_square-blue" aria-checked="false" aria-disabled="false" style="position: relative;">
                        <input class="checkbox multi-select input-xs" type="checkbox" name="val[]" value="2567" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;">
                        <ins class="iCheck-helper" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;">
                        </ins>
                      </div>
                    </div>
                  </td>
                  <td class=" sorting_1">24/09/2021 15:40:00
                  </td>
                  <td class=" sorting_2">PO2459
                  </td>
                  <td class="">arfat bhaii sks
                  </td>
                  <td class="">
                    <div class="text-center">
                      <span class="row_status label label-success">Received
                      </span>
                    </div>
                  </td>
                  <td class="">
                    <div class="text-right">16,200.00
                    </div>
                  </td>
                  <td class="">
                    <div class="text-right">16,200.00
                    </div>
                  </td>
                  <td class="">
                    <div class="text-right">0.00
                    </div>
                  </td>
                  <td class="">
                    <div class="text-center">
                      <span class="payment_status label label-success">Paid
                      </span>
                    </div>
                  </td>
                  <td class="">
                  </td>
                  <td class="">
                    <div class="text-center">
                      <div class="btn-group text-left">
                        <button type="button" class="btn btn-default btn-xs btn-primary dropdown-toggle" data-toggle="dropdown">Actions 
                          <span class="caret">
                          </span>
                        </button>
                        <ul class="dropdown-menu pull-right" role="menu">
                          <li>
                            <a href="http://localhost/azanholesale/admin/purchases/view/2567">
                              <i class="fa fa-file-text-o">
                              </i> Purchase Details
                            </a>
                          </li>
                          <li>
                            <a href="http://localhost/azanholesale/admin/purchases/payments/2567" data-toggle="modal" data-target="#myModal">
                              <i class="fa fa-money">
                              </i> View Payments
                            </a>
                          </li>
                          <li>
                            <a href="http://localhost/azanholesale/admin/purchases/add_payment/2567" data-toggle="modal" data-target="#myModal">
                              <i class="fa fa-money">
                              </i> Add Payment
                            </a>
                          </li>
                          <li>
                            <a href="http://localhost/azanholesale/admin/purchases/edit/2567">
                              <i class="fa fa-edit">
                              </i> Edit Purchase
                            </a>
                          </li>
                          <li>
                            <a href="http://localhost/azanholesale/admin/purchases/pdf/2567">
                              <i class="fa fa-file-pdf-o">
                              </i> Download as PDF
                            </a>
                          </li>
                          <li>
                            <a href="http://localhost/azanholesale/admin/purchases/email/2567" data-toggle="modal" data-target="#myModal">
                              <i class="fa fa-envelope">
                              </i> Email Purchase
                            </a>
                          </li>
                          <li>
                            <a href="http://localhost/azanholesale/admin/products/print_barcodes/?purchase=2567">
                              <i class="fa fa-print">
                              </i> Print Barcodes
                            </a>
                          </li>
                          <li>
                            <a href="http://localhost/azanholesale/admin/purchases/return_purchase/2567">
                              <i class="fa fa-angle-double-left">
                              </i> Return Purchase
                            </a>
                          </li>
                          <li>
                            <a href="#" class="po" title="<b>Delete Purchase</b>" data-content="<p>Are you sure?</p><a class='btn btn-danger po-delete' href='http://localhost/azanholesale/admin/purchases/delete/2567'>Yes I'm sure</a> <button class='btn po-close'>No</button>" rel="popover">
                              <i class="fa fa-trash-o">
                              </i> Delete Purchase
                            </a>
                          </li>
                        </ul>
                      </div>
                    </div>
                  </td>
                </tr>
                <tr class="purchase_link" id="2566">
                  <td class="">
                    <div class="text-center">
                      <div class="icheckbox_square-blue" aria-checked="false" aria-disabled="false" style="position: relative;">
                        <input class="checkbox multi-select input-xs" type="checkbox" name="val[]" value="2566" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;">
                        <ins class="iCheck-helper" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;">
                        </ins>
                      </div>
                    </div>
                  </td>
                  <td class=" sorting_1">24/09/2021 10:05:00
                  </td>
                  <td class=" sorting_2">PO2458
                  </td>
                  <td class="">Ribana 
                  </td>
                  <td class="">
                    <div class="text-center">
                      <span class="row_status label label-success">Received
                      </span>
                    </div>
                  </td>
                  <td class="">
                    <div class="text-right">73,255.00
                    </div>
                  </td>
                  <td class="">
                    <div class="text-right">0.00
                    </div>
                  </td>
                  <td class="">
                    <div class="text-right">73,255.00
                    </div>
                  </td>
                  <td class="">
                    <div class="text-center">
                      <span class="payment_status label label-warning">Pending
                      </span>
                    </div>
                  </td>
                  <td class="">
                  </td>
                  <td class="">
                    <div class="text-center">
                      <div class="btn-group text-left">
                        <button type="button" class="btn btn-default btn-xs btn-primary dropdown-toggle" data-toggle="dropdown">Actions 
                          <span class="caret">
                          </span>
                        </button>
                        <ul class="dropdown-menu pull-right" role="menu">
                          <li>
                            <a href="http://localhost/azanholesale/admin/purchases/view/2566">
                              <i class="fa fa-file-text-o">
                              </i> Purchase Details
                            </a>
                          </li>
                          <li>
                            <a href="http://localhost/azanholesale/admin/purchases/payments/2566" data-toggle="modal" data-target="#myModal">
                              <i class="fa fa-money">
                              </i> View Payments
                            </a>
                          </li>
                          <li>
                            <a href="http://localhost/azanholesale/admin/purchases/add_payment/2566" data-toggle="modal" data-target="#myModal">
                              <i class="fa fa-money">
                              </i> Add Payment
                            </a>
                          </li>
                          <li>
                            <a href="http://localhost/azanholesale/admin/purchases/edit/2566">
                              <i class="fa fa-edit">
                              </i> Edit Purchase
                            </a>
                          </li>
                          <li>
                            <a href="http://localhost/azanholesale/admin/purchases/pdf/2566">
                              <i class="fa fa-file-pdf-o">
                              </i> Download as PDF
                            </a>
                          </li>
                          <li>
                            <a href="http://localhost/azanholesale/admin/purchases/email/2566" data-toggle="modal" data-target="#myModal">
                              <i class="fa fa-envelope">
                              </i> Email Purchase
                            </a>
                          </li>
                          <li>
                            <a href="http://localhost/azanholesale/admin/products/print_barcodes/?purchase=2566">
                              <i class="fa fa-print">
                              </i> Print Barcodes
                            </a>
                          </li>
                          <li>
                            <a href="http://localhost/azanholesale/admin/purchases/return_purchase/2566">
                              <i class="fa fa-angle-double-left">
                              </i> Return Purchase
                            </a>
                          </li>
                          <li>
                            <a href="#" class="po" title="<b>Delete Purchase</b>" data-content="<p>Are you sure?</p><a class='btn btn-danger po-delete' href='http://localhost/azanholesale/admin/purchases/delete/2566'>Yes I'm sure</a> <button class='btn po-close'>No</button>" rel="popover">
                              <i class="fa fa-trash-o">
                              </i> Delete Purchase
                            </a>
                          </li>
                        </ul>
                      </div>
                    </div>
                  </td>
                </tr>
                <tr class="purchase_link" id="2564">
                  <td class="">
                    <div class="text-center">
                      <div class="icheckbox_square-blue" aria-checked="false" aria-disabled="false" style="position: relative;">
                        <input class="checkbox multi-select input-xs" type="checkbox" name="val[]" value="2564" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;">
                        <ins class="iCheck-helper" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;">
                        </ins>
                      </div>
                    </div>
                  </td>
                  <td class=" sorting_1">23/09/2021 16:10:00
                  </td>
                  <td class=" sorting_2">PO2456
                  </td>
                  <td class="">M/S Nazim Store
                  </td>
                  <td class="">
                    <div class="text-center">
                      <span class="row_status label label-success">Received
                      </span>
                    </div>
                  </td>
                  <td class="">
                    <div class="text-right">51,000.00
                    </div>
                  </td>
                  <td class="">
                    <div class="text-right">0.00
                    </div>
                  </td>
                  <td class="">
                    <div class="text-right">51,000.00
                    </div>
                  </td>
                  <td class="">
                    <div class="text-center">
                      <span class="payment_status label label-warning">Pending
                      </span>
                    </div>
                  </td>
                  <td class="">
                  </td>
                  <td class="">
                    <div class="text-center">
                      <div class="btn-group text-left">
                        <button type="button" class="btn btn-default btn-xs btn-primary dropdown-toggle" data-toggle="dropdown">Actions 
                          <span class="caret">
                          </span>
                        </button>
                        <ul class="dropdown-menu pull-right" role="menu">
                          <li>
                            <a href="http://localhost/azanholesale/admin/purchases/view/2564">
                              <i class="fa fa-file-text-o">
                              </i> Purchase Details
                            </a>
                          </li>
                          <li>
                            <a href="http://localhost/azanholesale/admin/purchases/payments/2564" data-toggle="modal" data-target="#myModal">
                              <i class="fa fa-money">
                              </i> View Payments
                            </a>
                          </li>
                          <li>
                            <a href="http://localhost/azanholesale/admin/purchases/add_payment/2564" data-toggle="modal" data-target="#myModal">
                              <i class="fa fa-money">
                              </i> Add Payment
                            </a>
                          </li>
                          <li>
                            <a href="http://localhost/azanholesale/admin/purchases/edit/2564">
                              <i class="fa fa-edit">
                              </i> Edit Purchase
                            </a>
                          </li>
                          <li>
                            <a href="http://localhost/azanholesale/admin/purchases/pdf/2564">
                              <i class="fa fa-file-pdf-o">
                              </i> Download as PDF
                            </a>
                          </li>
                          <li>
                            <a href="http://localhost/azanholesale/admin/purchases/email/2564" data-toggle="modal" data-target="#myModal">
                              <i class="fa fa-envelope">
                              </i> Email Purchase
                            </a>
                          </li>
                          <li>
                            <a href="http://localhost/azanholesale/admin/products/print_barcodes/?purchase=2564">
                              <i class="fa fa-print">
                              </i> Print Barcodes
                            </a>
                          </li>
                          <li>
                            <a href="http://localhost/azanholesale/admin/purchases/return_purchase/2564">
                              <i class="fa fa-angle-double-left">
                              </i> Return Purchase
                            </a>
                          </li>
                          <li>
                            <a href="#" class="po" title="<b>Delete Purchase</b>" data-content="<p>Are you sure?</p><a class='btn btn-danger po-delete' href='http://localhost/azanholesale/admin/purchases/delete/2564'>Yes I'm sure</a> <button class='btn po-close'>No</button>" rel="popover">
                              <i class="fa fa-trash-o">
                              </i> Delete Purchase
                            </a>
                          </li>
                        </ul>
                      </div>
                    </div>
                  </td>
                </tr>
                <tr class="purchase_link" id="2563">
                  <td class="">
                    <div class="text-center">
                      <div class="icheckbox_square-blue" aria-checked="false" aria-disabled="false" style="position: relative;">
                        <input class="checkbox multi-select input-xs" type="checkbox" name="val[]" value="2563" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;">
                        <ins class="iCheck-helper" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;">
                        </ins>
                      </div>
                    </div>
                  </td>
                  <td class=" sorting_1">23/09/2021 14:51:00
                  </td>
                  <td class=" sorting_2">PO2455
                  </td>
                  <td class="">TM Rubel
                  </td>
                  <td class="">
                    <div class="text-center">
                      <span class="row_status label label-success">Received
                      </span>
                    </div>
                  </td>
                  <td class="">
                    <div class="text-right">52,365.00
                    </div>
                  </td>
                  <td class="">
                    <div class="text-right">0.00
                    </div>
                  </td>
                  <td class="">
                    <div class="text-right">52,365.00
                    </div>
                  </td>
                  <td class="">
                    <div class="text-center">
                      <span class="payment_status label label-warning">Pending
                      </span>
                    </div>
                  </td>
                  <td class="">
                  </td>
                  <td class="">
                    <div class="text-center">
                      <div class="btn-group text-left">
                        <button type="button" class="btn btn-default btn-xs btn-primary dropdown-toggle" data-toggle="dropdown">Actions 
                          <span class="caret">
                          </span>
                        </button>
                        <ul class="dropdown-menu pull-right" role="menu">
                          <li>
                            <a href="http://localhost/azanholesale/admin/purchases/view/2563">
                              <i class="fa fa-file-text-o">
                              </i> Purchase Details
                            </a>
                          </li>
                          <li>
                            <a href="http://localhost/azanholesale/admin/purchases/payments/2563" data-toggle="modal" data-target="#myModal">
                              <i class="fa fa-money">
                              </i> View Payments
                            </a>
                          </li>
                          <li>
                            <a href="http://localhost/azanholesale/admin/purchases/add_payment/2563" data-toggle="modal" data-target="#myModal">
                              <i class="fa fa-money">
                              </i> Add Payment
                            </a>
                          </li>
                          <li>
                            <a href="http://localhost/azanholesale/admin/purchases/edit/2563">
                              <i class="fa fa-edit">
                              </i> Edit Purchase
                            </a>
                          </li>
                          <li>
                            <a href="http://localhost/azanholesale/admin/purchases/pdf/2563">
                              <i class="fa fa-file-pdf-o">
                              </i> Download as PDF
                            </a>
                          </li>
                          <li>
                            <a href="http://localhost/azanholesale/admin/purchases/email/2563" data-toggle="modal" data-target="#myModal">
                              <i class="fa fa-envelope">
                              </i> Email Purchase
                            </a>
                          </li>
                          <li>
                            <a href="http://localhost/azanholesale/admin/products/print_barcodes/?purchase=2563">
                              <i class="fa fa-print">
                              </i> Print Barcodes
                            </a>
                          </li>
                          <li>
                            <a href="http://localhost/azanholesale/admin/purchases/return_purchase/2563">
                              <i class="fa fa-angle-double-left">
                              </i> Return Purchase
                            </a>
                          </li>
                          <li>
                            <a href="#" class="po" title="<b>Delete Purchase</b>" data-content="<p>Are you sure?</p><a class='btn btn-danger po-delete' href='http://localhost/azanholesale/admin/purchases/delete/2563'>Yes I'm sure</a> <button class='btn po-close'>No</button>" rel="popover">
                              <i class="fa fa-trash-o">
                              </i> Delete Purchase
                            </a>
                          </li>
                        </ul>
                      </div>
                    </div>
                  </td>
                </tr>
                <tr class="purchase_link" id="2565">
                  <td class="">
                    <div class="text-center">
                      <div class="icheckbox_square-blue" aria-checked="false" aria-disabled="false" style="position: relative;">
                        <input class="checkbox multi-select input-xs" type="checkbox" name="val[]" value="2565" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;">
                        <ins class="iCheck-helper" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;">
                        </ins>
                      </div>
                    </div>
                  </td>
                  <td class=" sorting_1">23/09/2021 14:19:00
                  </td>
                  <td class=" sorting_2">PO2457
                  </td>
                  <td class="">Polash London
                  </td>
                  <td class="">
                    <div class="text-center">
                      <span class="row_status label label-success">Received
                      </span>
                    </div>
                  </td>
                  <td class="">
                    <div class="text-right">111,345.00
                    </div>
                  </td>
                  <td class="">
                    <div class="text-right">0.00
                    </div>
                  </td>
                  <td class="">
                    <div class="text-right">111,345.00
                    </div>
                  </td>
                  <td class="">
                    <div class="text-center">
                      <span class="payment_status label label-warning">Pending
                      </span>
                    </div>
                  </td>
                  <td class="">
                  </td>
                  <td class="">
                    <div class="text-center">
                      <div class="btn-group text-left">
                        <button type="button" class="btn btn-default btn-xs btn-primary dropdown-toggle" data-toggle="dropdown">Actions 
                          <span class="caret">
                          </span>
                        </button>
                        <ul class="dropdown-menu pull-right" role="menu">
                          <li>
                            <a href="http://localhost/azanholesale/admin/purchases/view/2565">
                              <i class="fa fa-file-text-o">
                              </i> Purchase Details
                            </a>
                          </li>
                          <li>
                            <a href="http://localhost/azanholesale/admin/purchases/payments/2565" data-toggle="modal" data-target="#myModal">
                              <i class="fa fa-money">
                              </i> View Payments
                            </a>
                          </li>
                          <li>
                            <a href="http://localhost/azanholesale/admin/purchases/add_payment/2565" data-toggle="modal" data-target="#myModal">
                              <i class="fa fa-money">
                              </i> Add Payment
                            </a>
                          </li>
                          <li>
                            <a href="http://localhost/azanholesale/admin/purchases/edit/2565">
                              <i class="fa fa-edit">
                              </i> Edit Purchase
                            </a>
                          </li>
                          <li>
                            <a href="http://localhost/azanholesale/admin/purchases/pdf/2565">
                              <i class="fa fa-file-pdf-o">
                              </i> Download as PDF
                            </a>
                          </li>
                          <li>
                            <a href="http://localhost/azanholesale/admin/purchases/email/2565" data-toggle="modal" data-target="#myModal">
                              <i class="fa fa-envelope">
                              </i> Email Purchase
                            </a>
                          </li>
                          <li>
                            <a href="http://localhost/azanholesale/admin/products/print_barcodes/?purchase=2565">
                              <i class="fa fa-print">
                              </i> Print Barcodes
                            </a>
                          </li>
                          <li>
                            <a href="http://localhost/azanholesale/admin/purchases/return_purchase/2565">
                              <i class="fa fa-angle-double-left">
                              </i> Return Purchase
                            </a>
                          </li>
                          <li>
                            <a href="#" class="po" title="<b>Delete Purchase</b>" data-content="<p>Are you sure?</p><a class='btn btn-danger po-delete' href='http://localhost/azanholesale/admin/purchases/delete/2565'>Yes I'm sure</a> <button class='btn po-close'>No</button>" rel="popover">
                              <i class="fa fa-trash-o">
                              </i> Delete Purchase
                            </a>
                          </li>
                        </ul>
                      </div>
                    </div>
                  </td>
                </tr>
                <tr class="purchase_link" id="2562">
                  <td class="">
                    <div class="text-center">
                      <div class="icheckbox_square-blue" aria-checked="false" aria-disabled="false" style="position: relative;">
                        <input class="checkbox multi-select input-xs" type="checkbox" name="val[]" value="2562" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;">
                        <ins class="iCheck-helper" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;">
                        </ins>
                      </div>
                    </div>
                  </td>
                  <td class=" sorting_1">23/09/2021 11:47:00
                  </td>
                  <td class=" sorting_2">PO2454
                  </td>
                  <td class="">Polash London
                  </td>
                  <td class="">
                    <div class="text-center">
                      <span class="row_status label label-success">Received
                      </span>
                    </div>
                  </td>
                  <td class="">
                    <div class="text-right">60,400.00
                    </div>
                  </td>
                  <td class="">
                    <div class="text-right">0.00
                    </div>
                  </td>
                  <td class="">
                    <div class="text-right">60,400.00
                    </div>
                  </td>
                  <td class="">
                    <div class="text-center">
                      <span class="payment_status label label-warning">Pending
                      </span>
                    </div>
                  </td>
                  <td class="">
                  </td>
                  <td class="">
                    <div class="text-center">
                      <div class="btn-group text-left">
                        <button type="button" class="btn btn-default btn-xs btn-primary dropdown-toggle" data-toggle="dropdown">Actions 
                          <span class="caret">
                          </span>
                        </button>
                        <ul class="dropdown-menu pull-right" role="menu">
                          <li>
                            <a href="http://localhost/azanholesale/admin/purchases/view/2562">
                              <i class="fa fa-file-text-o">
                              </i> Purchase Details
                            </a>
                          </li>
                          <li>
                            <a href="http://localhost/azanholesale/admin/purchases/payments/2562" data-toggle="modal" data-target="#myModal">
                              <i class="fa fa-money">
                              </i> View Payments
                            </a>
                          </li>
                          <li>
                            <a href="http://localhost/azanholesale/admin/purchases/add_payment/2562" data-toggle="modal" data-target="#myModal">
                              <i class="fa fa-money">
                              </i> Add Payment
                            </a>
                          </li>
                          <li>
                            <a href="http://localhost/azanholesale/admin/purchases/edit/2562">
                              <i class="fa fa-edit">
                              </i> Edit Purchase
                            </a>
                          </li>
                          <li>
                            <a href="http://localhost/azanholesale/admin/purchases/pdf/2562">
                              <i class="fa fa-file-pdf-o">
                              </i> Download as PDF
                            </a>
                          </li>
                          <li>
                            <a href="http://localhost/azanholesale/admin/purchases/email/2562" data-toggle="modal" data-target="#myModal">
                              <i class="fa fa-envelope">
                              </i> Email Purchase
                            </a>
                          </li>
                          <li>
                            <a href="http://localhost/azanholesale/admin/products/print_barcodes/?purchase=2562">
                              <i class="fa fa-print">
                              </i> Print Barcodes
                            </a>
                          </li>
                          <li>
                            <a href="http://localhost/azanholesale/admin/purchases/return_purchase/2562">
                              <i class="fa fa-angle-double-left">
                              </i> Return Purchase
                            </a>
                          </li>
                          <li>
                            <a href="#" class="po" title="<b>Delete Purchase</b>" data-content="<p>Are you sure?</p><a class='btn btn-danger po-delete' href='http://localhost/azanholesale/admin/purchases/delete/2562'>Yes I'm sure</a> <button class='btn po-close'>No</button>" rel="popover">
                              <i class="fa fa-trash-o">
                              </i> Delete Purchase
                            </a>
                          </li>
                        </ul>
                      </div>
                    </div>
                  </td>
                </tr>
                <tr class="purchase_link" id="2561">
                  <td class="">
                    <div class="text-center">
                      <div class="icheckbox_square-blue" aria-checked="false" aria-disabled="false" style="position: relative;">
                        <input class="checkbox multi-select input-xs" type="checkbox" name="val[]" value="2561" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;">
                        <ins class="iCheck-helper" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;">
                        </ins>
                      </div>
                    </div>
                  </td>
                  <td class=" sorting_1">22/09/2021 17:34:00
                  </td>
                  <td class=" sorting_2">PO2453
                  </td>
                  <td class="">Polash London
                  </td>
                  <td class="">
                    <div class="text-center">
                      <span class="row_status label label-success">Received
                      </span>
                    </div>
                  </td>
                  <td class="">
                    <div class="text-right">1,683,260.00
                    </div>
                  </td>
                  <td class="">
                    <div class="text-right">0.00
                    </div>
                  </td>
                  <td class="">
                    <div class="text-right">1,683,260.00
                    </div>
                  </td>
                  <td class="">
                    <div class="text-center">
                      <span class="payment_status label label-warning">Pending
                      </span>
                    </div>
                  </td>
                  <td class="">
                  </td>
                  <td class="">
                    <div class="text-center">
                      <div class="btn-group text-left">
                        <button type="button" class="btn btn-default btn-xs btn-primary dropdown-toggle" data-toggle="dropdown">Actions 
                          <span class="caret">
                          </span>
                        </button>
                        <ul class="dropdown-menu pull-right" role="menu">
                          <li>
                            <a href="http://localhost/azanholesale/admin/purchases/view/2561">
                              <i class="fa fa-file-text-o">
                              </i> Purchase Details
                            </a>
                          </li>
                          <li>
                            <a href="http://localhost/azanholesale/admin/purchases/payments/2561" data-toggle="modal" data-target="#myModal">
                              <i class="fa fa-money">
                              </i> View Payments
                            </a>
                          </li>
                          <li>
                            <a href="http://localhost/azanholesale/admin/purchases/add_payment/2561" data-toggle="modal" data-target="#myModal">
                              <i class="fa fa-money">
                              </i> Add Payment
                            </a>
                          </li>
                          <li>
                            <a href="http://localhost/azanholesale/admin/purchases/edit/2561">
                              <i class="fa fa-edit">
                              </i> Edit Purchase
                            </a>
                          </li>
                          <li>
                            <a href="http://localhost/azanholesale/admin/purchases/pdf/2561">
                              <i class="fa fa-file-pdf-o">
                              </i> Download as PDF
                            </a>
                          </li>
                          <li>
                            <a href="http://localhost/azanholesale/admin/purchases/email/2561" data-toggle="modal" data-target="#myModal">
                              <i class="fa fa-envelope">
                              </i> Email Purchase
                            </a>
                          </li>
                          <li>
                            <a href="http://localhost/azanholesale/admin/products/print_barcodes/?purchase=2561">
                              <i class="fa fa-print">
                              </i> Print Barcodes
                            </a>
                          </li>
                          <li>
                            <a href="http://localhost/azanholesale/admin/purchases/return_purchase/2561">
                              <i class="fa fa-angle-double-left">
                              </i> Return Purchase
                            </a>
                          </li>
                          <li>
                            <a href="#" class="po" title="<b>Delete Purchase</b>" data-content="<p>Are you sure?</p><a class='btn btn-danger po-delete' href='http://localhost/azanholesale/admin/purchases/delete/2561'>Yes I'm sure</a> <button class='btn po-close'>No</button>" rel="popover">
                              <i class="fa fa-trash-o">
                              </i> Delete Purchase
                            </a>
                          </li>
                        </ul>
                      </div>
                    </div>
                  </td>
                </tr>
                <tr class="purchase_link" id="2560">
                  <td class="">
                    <div class="text-center">
                      <div class="icheckbox_square-blue" aria-checked="false" aria-disabled="false" style="position: relative;">
                        <input class="checkbox multi-select input-xs" type="checkbox" name="val[]" value="2560" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;">
                        <ins class="iCheck-helper" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;">
                        </ins>
                      </div>
                    </div>
                  </td>
                  <td class=" sorting_1">22/09/2021 13:22:00
                  </td>
                  <td class=" sorting_2">PO2452
                  </td>
                  <td class="">M/S Amdad Store
                  </td>
                  <td class="">
                    <div class="text-center">
                      <span class="row_status label label-success">Received
                      </span>
                    </div>
                  </td>
                  <td class="">
                    <div class="text-right">45,025.00
                    </div>
                  </td>
                  <td class="">
                    <div class="text-right">0.00
                    </div>
                  </td>
                  <td class="">
                    <div class="text-right">45,025.00
                    </div>
                  </td>
                  <td class="">
                    <div class="text-center">
                      <span class="payment_status label label-warning">Pending
                      </span>
                    </div>
                  </td>
                  <td class="">
                  </td>
                  <td class="">
                    <div class="text-center">
                      <div class="btn-group text-left">
                        <button type="button" class="btn btn-default btn-xs btn-primary dropdown-toggle" data-toggle="dropdown">Actions 
                          <span class="caret">
                          </span>
                        </button>
                        <ul class="dropdown-menu pull-right" role="menu">
                          <li>
                            <a href="http://localhost/azanholesale/admin/purchases/view/2560">
                              <i class="fa fa-file-text-o">
                              </i> Purchase Details
                            </a>
                          </li>
                          <li>
                            <a href="http://localhost/azanholesale/admin/purchases/payments/2560" data-toggle="modal" data-target="#myModal">
                              <i class="fa fa-money">
                              </i> View Payments
                            </a>
                          </li>
                          <li>
                            <a href="http://localhost/azanholesale/admin/purchases/add_payment/2560" data-toggle="modal" data-target="#myModal">
                              <i class="fa fa-money">
                              </i> Add Payment
                            </a>
                          </li>
                          <li>
                            <a href="http://localhost/azanholesale/admin/purchases/edit/2560">
                              <i class="fa fa-edit">
                              </i> Edit Purchase
                            </a>
                          </li>
                          <li>
                            <a href="http://localhost/azanholesale/admin/purchases/pdf/2560">
                              <i class="fa fa-file-pdf-o">
                              </i> Download as PDF
                            </a>
                          </li>
                          <li>
                            <a href="http://localhost/azanholesale/admin/purchases/email/2560" data-toggle="modal" data-target="#myModal">
                              <i class="fa fa-envelope">
                              </i> Email Purchase
                            </a>
                          </li>
                          <li>
                            <a href="http://localhost/azanholesale/admin/products/print_barcodes/?purchase=2560">
                              <i class="fa fa-print">
                              </i> Print Barcodes
                            </a>
                          </li>
                          <li>
                            <a href="http://localhost/azanholesale/admin/purchases/return_purchase/2560">
                              <i class="fa fa-angle-double-left">
                              </i> Return Purchase
                            </a>
                          </li>
                          <li>
                            <a href="#" class="po" title="<b>Delete Purchase</b>" data-content="<p>Are you sure?</p><a class='btn btn-danger po-delete' href='http://localhost/azanholesale/admin/purchases/delete/2560'>Yes I'm sure</a> <button class='btn po-close'>No</button>" rel="popover">
                              <i class="fa fa-trash-o">
                              </i> Delete Purchase
                            </a>
                          </li>
                        </ul>
                      </div>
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
@endsection
@push('scripts')
    <script>
          $(document).ready(function() {
            var table = $('#example').DataTable({
                responsive: true
            });

            // new $.fn.dataTable.FixedHeader(table);
        });
    </script>
    <script>
        (jQuery);    $.extend(true, $.fn.dataTable.defaults, {"oLanguage":{"sEmptyTable":"No data available in table","sInfo":"Showing _START_ to _END_ of _TOTAL_ entries","sInfoEmpty":"Showing 0 to 0 of 0 entries","sInfoFiltered":"(filtered from _MAX_ total entries)","sInfoPostFix":"","sInfoThousands":",","sLengthMenu":"Show _MENU_ ","sLoadingRecords":"Loading...","sProcessing":"Processing...","sSearch":"Search","sZeroRecords":"No matching records found","oAria":{"sSortAscending":": activate to sort column ascending","sSortDescending":": activate to sort column descending"},"oPaginate":{"sFirst":"<< First","sLast":"Last >>","sNext":"Next >","sPrevious":"< Previous"}}});
         // $.fn.modal.prototype.constructor.Constructor.DEFAULTS.backdrop = 'static';
     </script>
@endpush
