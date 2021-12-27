@extends('admin.layouts.master')
@section('title')
Sales List
@endsection
@section('content')
<div class="row">
   <div class="col-sm-12 col-md-12">
      <ul class="breadcrumb">
         <li><a href="#">Home</a></li>
         <li class="active">List Sales</li>
         <li class="right_log hidden-xs">
            Your IP Address ::1 <span class="hidden-sm">( Last login at: 04/11/2021 15:11  )</span>                            
         </li>
      </ul>
   </div>
</div>
<div class="box">
   <div class="box-header">
      <h2 class="blue">
         <i class="fa-fw fa fa-heart">
            </i>Sales (All Warehouses)        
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
                     <a href="{{ route('admin.sales.add') }}">
                     <i class="fa fa-plus-circle"></i> Add Sale                           
                   </a>
                  </li>
                  <li>
                     <a href="#" id="excel" data-action="export_excel">
                     <i class="fa fa-file-excel-o"></i> Export to Excel file                            </a>
                  </li>
                  <li>
                     <a href="#" id="combine" data-action="combine">
                     <i class="fa fa-file-pdf-o"></i> Combine to pdf                            </a>
                  </li>
                  <li class="divider"></li>
                  <li>
                     <a href="#" class="bpo" title="<b>Delete Sales</b>" data-content="<p>Are you sure?</p><button type='button' class='btn btn-danger' id='delete' data-action='delete'>Yes I'm sure</a> <button class='btn bpo-close'>No</button>" data-html="true" data-placement="left">
                     <i class="fa fa-trash-o"></i> Delete Sales                            </a>
                  </li>
               </ul>
            </li>
            <li class="dropdown">
               <a data-toggle="dropdown" class="dropdown-toggle" href="#"><i class="icon fa fa-building-o tip" data-placement="left" title="" data-original-title="Warehouses"></i></a>
               <ul class="dropdown-menu pull-right tasks-menus" role="menu" aria-labelledby="dLabel">
                  <li><a href=""><i class="fa fa-building-o"></i> All Warehouses</a></li>
                  <li class="divider"></li>
                  <li><a href="/6"><i class="fa fa-building"></i>Azan Wholesale</a></li>
                  <li><a href="/7"><i class="fa fa-building"></i>Eurasia Supplies</a></li>
                  <li><a href="/8"><i class="fa fa-building"></i>Shop Eurasia Supplies</a></li>
                  <li><a href="/9"><i class="fa fa-building"></i>Eurasia SKS Shop</a></li>
               </ul>
            </li>
            <li class="dropdown">
               <a data-toggle="dropdown" class="dropdown-toggle" href="#"><i class="icon fa fa-list-alt tip" data-placement="left" title="" data-original-title="Sales"></i></a>
               <ul class="dropdown-menu pull-right tasks-menus" role="menu" aria-labelledby="dLabel">
                  <li><a href="?shop=yes"><i class="fa fa-shopping-cart"></i> Shop Sales</a></li>
                  <li><a href="?shop=no"><i class="fa fa-heart"></i> Staff Sales</a></li>
                  <li class="active"><a href=""><i class="fa fa-list-alt"></i> All Sales</a></li>
               </ul>
            </li>
         </ul>
      </div>
   </div>
   <div class="box-content">
      <div class="row">
         <div class="col-lg-12">
            <p class="introtext">Please use the table below to navigate or filter the results. You can download the table as excel and pdf.</p>
            <div class="table-responsive">
               <div id="SLData_wrapper" class="dataTables_wrapper form-inline" role="grid">
                  <table id="example" class="table table-bordered table-hover table-striped dataTable">
                     <thead>
                        <tr role="row">
                           <th style="width: 52px;">Date</th>
                           <th style="width: 135px;">Reference No</th>
                           <th style="width: 57px;">Biller</th>
                           <th style="width: 98px;">Customer</th>
                           <th style="width: 112px;">Sale Status</th>
                           <th style="width: 116px;">Grand Total</th>
                           <th style="width: 48px;">Paid</th>
                           <th style="width: 80px;">Balance</th>
                           <th style="width: 156px;">Payment Status</th>
                           <th style="min-width: 30px; width: 24px; text-align: center;" ><i class="fa fa-chain"></i></th>
                           <th style="width: 78px; text-align: center;">Actions</th>
                        </tr>
                     </thead>
                     <tfoot class="dtFilter">
                        <tr class="active">
                           
                           <th rowspan="1" colspan="1">
                              <div id="dtFilter-filter-wrapper--SLData-1" class="dtFilter-filter-wrapper"><input type="text" id="dtFilter-filter--SLData-1" class="dtFilter-filter input-xs" onmousedown="dtFilter.stopPropagation(event);" onclick="dtFilter.stopPropagation(event);" placeholder="[Date (yyyy-mm-dd)]" filter_match_mode="contains" onkeyup="dtFilter.textKeyUP('-SLData', '1');"><button type="button" id="dtFilter-filter--SLData-1-reset" onmousedown="dtFilter.stopPropagation(event);" onclick="dtFilter.stopPropagation(event);dtFilter.textKeyUP('-SLData', '1', 'clear'); return false;" class="dtFilter-filter-reset-button">x</button></div>
                           </th>
                           <th rowspan="1" colspan="1">
                              <div id="dtFilter-filter-wrapper--SLData-2" class="dtFilter-filter-wrapper"><input type="text" id="dtFilter-filter--SLData-2" class="dtFilter-filter input-xs" onmousedown="dtFilter.stopPropagation(event);" onclick="dtFilter.stopPropagation(event);" placeholder="[Reference No]" filter_match_mode="contains" onkeyup="dtFilter.textKeyUP('-SLData', '2');"><button type="button" id="dtFilter-filter--SLData-2-reset" onmousedown="dtFilter.stopPropagation(event);" onclick="dtFilter.stopPropagation(event);dtFilter.textKeyUP('-SLData', '2', 'clear'); return false;" class="dtFilter-filter-reset-button">x</button></div>
                           </th>
                           <th rowspan="1" colspan="1">
                              <div id="dtFilter-filter-wrapper--SLData-3" class="dtFilter-filter-wrapper"><input type="text" id="dtFilter-filter--SLData-3" class="dtFilter-filter input-xs" onmousedown="dtFilter.stopPropagation(event);" onclick="dtFilter.stopPropagation(event);" placeholder="[Biller]" filter_match_mode="contains" onkeyup="dtFilter.textKeyUP('-SLData', '3');"><button type="button" id="dtFilter-filter--SLData-3-reset" onmousedown="dtFilter.stopPropagation(event);" onclick="dtFilter.stopPropagation(event);dtFilter.textKeyUP('-SLData', '3', 'clear'); return false;" class="dtFilter-filter-reset-button">x</button></div>
                           </th>
                           <th rowspan="1" colspan="1">
                              <div id="dtFilter-filter-wrapper--SLData-4" class="dtFilter-filter-wrapper"><input type="text" id="dtFilter-filter--SLData-4" class="dtFilter-filter input-xs" onmousedown="dtFilter.stopPropagation(event);" onclick="dtFilter.stopPropagation(event);" placeholder="[Customer]" filter_match_mode="contains" onkeyup="dtFilter.textKeyUP('-SLData', '4');"><button type="button" id="dtFilter-filter--SLData-4-reset" onmousedown="dtFilter.stopPropagation(event);" onclick="dtFilter.stopPropagation(event);dtFilter.textKeyUP('-SLData', '4', 'clear'); return false;" class="dtFilter-filter-reset-button">x</button></div>
                           </th>
                           <th rowspan="1" colspan="1">
                              <div id="dtFilter-filter-wrapper--SLData-5" class="dtFilter-filter-wrapper"><input type="text" id="dtFilter-filter--SLData-5" class="dtFilter-filter input-xs" onmousedown="dtFilter.stopPropagation(event);" onclick="dtFilter.stopPropagation(event);" placeholder="[Sale Status]" filter_match_mode="contains" onkeyup="dtFilter.textKeyUP('-SLData', '5');"><button type="button" id="dtFilter-filter--SLData-5-reset" onmousedown="dtFilter.stopPropagation(event);" onclick="dtFilter.stopPropagation(event);dtFilter.textKeyUP('-SLData', '5', 'clear'); return false;" class="dtFilter-filter-reset-button">x</button></div>
                           </th>
                           <th rowspan="1" colspan="1">
                              <div class="text-right">1,252,538.00</div>
                           </th>
                           <th rowspan="1" colspan="1">
                              <div class="text-right">38,100.00</div>
                           </th>
                           <th rowspan="1" colspan="1">
                              <div class="text-right">1,214,438.00</div>
                           </th>
                           <th rowspan="1" colspan="1">
                              <div id="dtFilter-filter-wrapper--SLData-9" class="dtFilter-filter-wrapper"><input type="text" id="dtFilter-filter--SLData-9" class="dtFilter-filter input-xs" onmousedown="dtFilter.stopPropagation(event);" onclick="dtFilter.stopPropagation(event);" placeholder="[Payment Status]" filter_match_mode="contains" onkeyup="dtFilter.textKeyUP('-SLData', '9');"><button type="button" id="dtFilter-filter--SLData-9-reset" onmousedown="dtFilter.stopPropagation(event);" onclick="dtFilter.stopPropagation(event);dtFilter.textKeyUP('-SLData', '9', 'clear'); return false;" class="dtFilter-filter-reset-button">x</button></div>
                           </th>
                           <th style="min-width:30px; width: 30px; text-align: center;" rowspan="1" colspan="1"><i class="fa fa-chain"></i></th>
                           <th style="width:80px; text-align:center;" rowspan="1" colspan="1">Actions</th>
                        </tr>
                     </tfoot>
                     <tbody role="alert" aria-live="polite" aria-relevant="all">
                        @forelse ($orders as $order)
                        <tr class="invoice_link renull" id="6456" data-return-id="null">
                           <td >{{ $order->created_at }}</td>
                           <td >{{  $order->reference_no }}</td>
                           <td class="">
                              @if ($order->user)
                                  {{ $order->user->name }}
                              @endif
                           </td>
                           <td class="">{{ $order->customer->name }}</td>
                           <td class="">
                              <div class="text-center"><span class="row_status label label-success">{{ $order->sale_status }}</span></div>
                           </td>
                           <td class="">
                              <div class="text-right">{{ $order->grand_total }}</div>
                           </td>
                           <td class="">
                              <div class="text-right">{{ $order->paid }}</div>
                           </td>
                           <td class="">
                              <div class="text-right">0.00</div>
                           </td>
                           <td class="">
                              <div class="text-center"><span class="payment_status label label-success">{{ $order->payment_status }}</span></div>
                           </td>
                           <td class=""></td>
                           <td class="">
                              <div class="text-center">
                                 <div class="btn-group text-left">
                                    <button type="button" class="btn btn-default btn-xs btn-primary dropdown-toggle" data-toggle="dropdown">Actions <span class="caret"></span></button>
                                    <ul class="dropdown-menu pull-right" role="menu">
                                       <li><a href="{{ route('admin.sales.view',$order->id) }}"><i class="fa fa-file-text-o"></i> Sale Details</a></li>
                                       <li><a href=""><i class="fa fa-plus-circle"></i> Duplicate Sale</a></li>
                                       <li><a href="" data-toggle="modal" data-target="#myModal"><i class="fa fa-money"></i> View Payments</a></li>
                                       <li><a href="" data-toggle="modal" data-target="#myModal"><i class="fa fa-money"></i> Add Payment</a></li>
                                       <li><a href="" data-toggle="modal" data-target="#myModal"><i class="fa fa-archive"></i> Packing List</a></li>
                                       <li><a href="" data-toggle="modal" data-target="#myModal"><i class="fa fa-truck"></i> Add Delivery</a></li>
                                       <li><a href="{{ route('admin.sales.edit',$order->id) }}" class="sledit"><i class="fa fa-edit"></i> Edit Sale</a></li>
                                       <li><a href=""><i class="fa fa-file-pdf-o"></i> Download as PDF</a></li>
                                       <li><a href="" data-toggle="modal" data-target="#myModal"><i class="fa fa-envelope"></i> Email Sale</a></li>
                                       <li><a href=""><i class="fa fa-angle-double-left"></i> Return Sale</a></li>
                                       <li><a href="#" class="po" title="<b>Delete Sale</b>" data-content="<p>Are you sure?</p><a class='btn btn-danger po-delete' href='/delete/6456'>Yes I'm sure</a> <button class='btn po-close'>No</button>" rel="popover"><i class="fa fa-trash-o"></i> Delete Sale</a></li>
                                    </ul>
                                 </div>
                              </div>
                           </td>
                        </tr>
                        @empty
                            
                        @endforelse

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
