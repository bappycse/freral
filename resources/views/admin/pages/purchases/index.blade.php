@extends('admin.layouts.master')
@section('title')
Add Purchase
@endsection
@section('content')
<div class="row">
  <div class="col-sm-12 col-md-12">
  <ul class="breadcrumb">
      <li><a href="#">Home</a></li>
      <li><a href="#">Purchases</a></li>
      <li class="active">Purchase List</li>
      <li class="right_log hidden-xs">
          Your IP Address ::1 <span class="hidden-sm">( Last login at: 04/11/2021 15:11 )</span>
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
          <a data-toggle="dropdown" class="dropdown-toggle" href="#"><i class="icon fa fa-tasks tip"
                  data-placement="left" title="" data-original-title="Actions"></i></a>
          <ul class="dropdown-menu pull-right tasks-menus" role="menu" aria-labelledby="dLabel">
              <li><a href="" data-toggle="modal" data-target="#modalSubscriptionForm"><i class="fa fa-plus"></i>Add Purchase</a>
              </li>
              <li><a href="#" id="excel" data-action="export_excel"><i class="fa fa-file-excel-o"></i> Export to Excel file </a>
              </li>
              <li><a href="#" id="excel" data-action="export_excel"><i class="fa fa-file-excel-o"></i> Combine to pdf </a>
              </li>
              <li class="divider"></li>
              <li><a href="#" id="delete" data-action="delete"><i class="fa fa-trash-o"></i>Delete Purchases</a>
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
            <table id="example" class="table table-bordered table-hover table-striped reports-table dataTable">
              <thead>
                <tr class="active" role="row">
                  <th class="sorting"> Date </th>
                  <th class="sorting"> Reference No </th>
                  <th class="sorting"> Supplier </th>
                  <th class="sorting"> Purchase Status </th>
                  <th class="sorting"> Grand Total </th>
                  <th class="sorting"> Paid </th>
                  <th class="sorting"> Balance </th>
                  <th class="sorting"> Payment Status </th>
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

        new $.fn.dataTable.FixedHeader(table);
    });
    </script>
    <script>
        (jQuery);    $.extend(true, $.fn.dataTable.defaults, {"oLanguage":{"sEmptyTable":"No data available in table","sInfo":"Showing _START_ to _END_ of _TOTAL_ entries","sInfoEmpty":"Showing 0 to 0 of 0 entries","sInfoFiltered":"(filtered from _MAX_ total entries)","sInfoPostFix":"","sInfoThousands":",","sLengthMenu":"Show _MENU_ ","sLoadingRecords":"Loading...","sProcessing":"Processing...","sSearch":"Search","sZeroRecords":"No matching records found","oAria":{"sSortAscending":": activate to sort column ascending","sSortDescending":": activate to sort column descending"},"oPaginate":{"sFirst":"<< First","sLast":"Last >>","sNext":"Next >","sPrevious":"< Previous"}}});
         // $.fn.modal.prototype.constructor.Constructor.DEFAULTS.backdrop = 'static';
     </script>
@endpush
