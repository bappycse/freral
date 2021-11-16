@extends('admin.layouts.master')
@section('title')
Product List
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
      <h2 class="blue"><i class="fa-fw fa fa-heart"></i>Sales (All Warehouses)        </h2>
      <div class="box-icon">
         <ul class="btn-tasks">
            <li class="dropdown">
               <a data-toggle="dropdown" class="dropdown-toggle" href="#">
               <i class="icon fa fa-tasks tip" data-placement="left" title="" data-original-title="Actions"></i>
               </a>
               <ul class="dropdown-menu pull-right tasks-menus" role="menu" aria-labelledby="dLabel">
                  <li>
                     <a href="http://localhost/azanwholesale/admin/sales/add">
                     <i class="fa fa-plus-circle"></i> Add Sale                            </a>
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
                  <li><a href="http://localhost/azanwholesale/admin/sales"><i class="fa fa-building-o"></i> All Warehouses</a></li>
                  <li class="divider"></li>
                  <li><a href="http://localhost/azanwholesale/admin/sales/6"><i class="fa fa-building"></i>Azan Wholesale</a></li>
                  <li><a href="http://localhost/azanwholesale/admin/sales/7"><i class="fa fa-building"></i>Eurasia Supplies</a></li>
                  <li><a href="http://localhost/azanwholesale/admin/sales/8"><i class="fa fa-building"></i>Shop Eurasia Supplies</a></li>
                  <li><a href="http://localhost/azanwholesale/admin/sales/9"><i class="fa fa-building"></i>Eurasia SKS Shop</a></li>
               </ul>
            </li>
            <li class="dropdown">
               <a data-toggle="dropdown" class="dropdown-toggle" href="#"><i class="icon fa fa-list-alt tip" data-placement="left" title="" data-original-title="Sales"></i></a>
               <ul class="dropdown-menu pull-right tasks-menus" role="menu" aria-labelledby="dLabel">
                  <li><a href="http://localhost/azanwholesale/admin/sales?shop=yes"><i class="fa fa-shopping-cart"></i> Shop Sales</a></li>
                  <li><a href="http://localhost/azanwholesale/admin/sales?shop=no"><i class="fa fa-heart"></i> Staff Sales</a></li>
                  <li class="active"><a href="http://localhost/azanwholesale/admin/sales"><i class="fa fa-list-alt"></i> All Sales</a></li>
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
                  <div class="row">
                     <div class="col-md-6 text-left">
                        <div id="SLData_length" class="dataTables_length">
                           <label>
                              Show 
                              <div class="select2-container select input-xs" id="s2id_autogen1">
                                 <a href="javascript:void(0)" class="select2-choice" tabindex="-1">   <span class="select2-chosen" id="select2-chosen-2">25</span><abbr class="select2-search-choice-close"></abbr>   <span class="select2-arrow" role="presentation"><b role="presentation"></b></span></a>
                           <label for="s2id_autogen2" class="select2-offscreen"></label><input class="select2-focusser select2-offscreen input-xs" type="text" aria-haspopup="true" role="button" aria-labelledby="select2-chosen-2" id="s2id_autogen2"><div class="select2-drop select2-display-none select2-with-searchbox">   <div class="select2-search">       <label for="s2id_autogen2_search" class="select2-offscreen"></label>       <input type="text" autocomplete="off" autocorrect="off" autocapitalize="off" spellcheck="false" class="select2-input input-xs" role="combobox" aria-expanded="true" aria-autocomplete="list" aria-owns="select2-results-2" id="s2id_autogen2_search" placeholder="">   </div>   <ul class="select2-results" role="listbox" id="select2-results-2">   </ul></div></div>
                           <select size="1" name="SLData_length" aria-controls="SLData" tabindex="-1" title="" style="display: none;" class="select input-xs">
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
                        <div class="dataTables_filter" id="SLData_filter"><label>Search <input type="text" aria-controls="SLData" class="input-xs"></label></div>
                     </div>
                     <div id="SLData_processing" class="dataTables_processing" style="visibility: hidden;">Processing...</div>
                  </div>
                  <table id="SLData" class="table table-bordered table-hover table-striped dataTable" cellpadding="0" cellspacing="0" border="0" aria-describedby="SLData_info" style="width: 1197px;">
                     <thead>
                        <tr role="row">
                           <th style="min-width: 30px; width: 24px; text-align: center;" class="sorting_disabled" role="columnheader" rowspan="1" colspan="1" aria-label="
                              ">
                              <div class="icheckbox_square-blue" aria-checked="false" aria-disabled="false" style="position: relative;"><input class="checkbox checkft input-xs" type="checkbox" name="check" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"><ins class="iCheck-helper" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"></ins></div>
                           </th>
                           <th class="sorting_desc" role="columnheader" tabindex="0" aria-controls="SLData" rowspan="1" colspan="1" aria-label="Date: activate to sort column ascending" style="width: 52px;">Date</th>
                           <th class="sorting_desc" role="columnheader" tabindex="0" aria-controls="SLData" rowspan="1" colspan="1" aria-label="Reference No: activate to sort column ascending" style="width: 135px;">Reference No</th>
                           <th class="sorting" role="columnheader" tabindex="0" aria-controls="SLData" rowspan="1" colspan="1" aria-label="Biller: activate to sort column ascending" style="width: 57px;">Biller</th>
                           <th class="sorting" role="columnheader" tabindex="0" aria-controls="SLData" rowspan="1" colspan="1" aria-label="Customer: activate to sort column ascending" style="width: 98px;">Customer</th>
                           <th class="sorting" role="columnheader" tabindex="0" aria-controls="SLData" rowspan="1" colspan="1" aria-label="Sale Status: activate to sort column ascending" style="width: 112px;">Sale Status</th>
                           <th class="sorting" role="columnheader" tabindex="0" aria-controls="SLData" rowspan="1" colspan="1" aria-label="Grand Total: activate to sort column ascending" style="width: 116px;">Grand Total</th>
                           <th class="sorting" role="columnheader" tabindex="0" aria-controls="SLData" rowspan="1" colspan="1" aria-label="Paid: activate to sort column ascending" style="width: 48px;">Paid</th>
                           <th class="sorting" role="columnheader" tabindex="0" aria-controls="SLData" rowspan="1" colspan="1" aria-label="Balance: activate to sort column ascending" style="width: 80px;">Balance</th>
                           <th class="sorting" role="columnheader" tabindex="0" aria-controls="SLData" rowspan="1" colspan="1" aria-label="Payment Status: activate to sort column ascending" style="width: 156px;">Payment Status</th>
                           <th style="min-width: 30px; width: 24px; text-align: center;" class="sorting_disabled" role="columnheader" rowspan="1" colspan="1" aria-label=""><i class="fa fa-chain"></i></th>
                           <th style="width: 78px; text-align: center;" class="sorting_disabled" role="columnheader" rowspan="1" colspan="1" aria-label="Actions">Actions</th>
                        </tr>
                     </thead>
                     <tfoot class="dtFilter">
                        <tr class="active">
                           <th style="min-width:30px; width: 30px; text-align: center;" rowspan="1" colspan="1">
                              <div class="icheckbox_square-blue" aria-checked="false" aria-disabled="false" style="position: relative;"><input class="checkbox checkft input-xs" type="checkbox" name="check" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"><ins class="iCheck-helper" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"></ins></div>
                           </th>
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
                        <tr class="invoice_link renull" id="6456" data-return-id="null">
                           <td class="">
                              <div class="text-center">
                                 <div class="icheckbox_square-blue" aria-checked="false" aria-disabled="false" style="position: relative;"><input class="checkbox multi-select input-xs" type="checkbox" name="val[]" value="6456" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"><ins class="iCheck-helper" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"></ins></div>
                              </div>
                           </td>
                           <td class=" sorting_1">27/09/2021 08:58:00</td>
                           <td class=" sorting_2">SALE6009</td>
                           <td class="">Eshrafil ES</td>
                           <td class="">Fama Collection</td>
                           <td class="">
                              <div class="text-center"><span class="row_status label label-success">Completed</span></div>
                           </td>
                           <td class="">
                              <div class="text-right">3,500.00</div>
                           </td>
                           <td class="">
                              <div class="text-right">3,500.00</div>
                           </td>
                           <td class="">
                              <div class="text-right">0.00</div>
                           </td>
                           <td class="">
                              <div class="text-center"><span class="payment_status label label-success">Paid</span></div>
                           </td>
                           <td class=""></td>
                           <td class="">
                              <div class="text-center">
                                 <div class="btn-group text-left">
                                    <button type="button" class="btn btn-default btn-xs btn-primary dropdown-toggle" data-toggle="dropdown">Actions <span class="caret"></span></button>
                                    <ul class="dropdown-menu pull-right" role="menu">
                                       <li><a href="http://localhost/azanwholesale/admin/sales/view/6456"><i class="fa fa-file-text-o"></i> Sale Details</a></li>
                                       <li><a href="http://localhost/azanwholesale/admin/sales/add?sale_id=6456"><i class="fa fa-plus-circle"></i> Duplicate Sale</a></li>
                                       <li><a href="http://localhost/azanwholesale/admin/sales/payments/6456" data-toggle="modal" data-target="#myModal"><i class="fa fa-money"></i> View Payments</a></li>
                                       <li><a href="http://localhost/azanwholesale/admin/sales/add_payment/6456" data-toggle="modal" data-target="#myModal"><i class="fa fa-money"></i> Add Payment</a></li>
                                       <li><a href="http://localhost/azanwholesale/admin/sales/packaging/6456" data-toggle="modal" data-target="#myModal"><i class="fa fa-archive"></i> Packing List</a></li>
                                       <li><a href="http://localhost/azanwholesale/admin/sales/add_delivery/6456" data-toggle="modal" data-target="#myModal"><i class="fa fa-truck"></i> Add Delivery</a></li>
                                       <li><a href="http://localhost/azanwholesale/admin/sales/edit/6456" class="sledit"><i class="fa fa-edit"></i> Edit Sale</a></li>
                                       <li><a href="http://localhost/azanwholesale/admin/sales/pdf/6456"><i class="fa fa-file-pdf-o"></i> Download as PDF</a></li>
                                       <li><a href="http://localhost/azanwholesale/admin/sales/email/6456" data-toggle="modal" data-target="#myModal"><i class="fa fa-envelope"></i> Email Sale</a></li>
                                       <li><a href="http://localhost/azanwholesale/admin/sales/return_sale/6456"><i class="fa fa-angle-double-left"></i> Return Sale</a></li>
                                       <li><a href="#" class="po" title="<b>Delete Sale</b>" data-content="<p>Are you sure?</p><a class='btn btn-danger po-delete' href='http://localhost/azanwholesale/admin/sales/delete/6456'>Yes I'm sure</a> <button class='btn po-close'>No</button>" rel="popover"><i class="fa fa-trash-o"></i> Delete Sale</a></li>
                                    </ul>
                                 </div>
                              </div>
                           </td>
                        </tr>
                        <tr class="invoice_link renull" id="6455" data-return-id="null">
                           <td class="">
                              <div class="text-center">
                                 <div class="icheckbox_square-blue" aria-checked="false" aria-disabled="false" style="position: relative;"><input class="checkbox multi-select input-xs" type="checkbox" name="val[]" value="6455" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"><ins class="iCheck-helper" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"></ins></div>
                              </div>
                           </td>
                           <td class=" sorting_1">27/09/2021 08:34:00</td>
                           <td class=" sorting_2">SALE6008</td>
                           <td class="">Eshrafil ES</td>
                           <td class="">Retail Customer</td>
                           <td class="">
                              <div class="text-center"><span class="row_status label label-success">Completed</span></div>
                           </td>
                           <td class="">
                              <div class="text-right">720.00</div>
                           </td>
                           <td class="">
                              <div class="text-right">720.00</div>
                           </td>
                           <td class="">
                              <div class="text-right">0.00</div>
                           </td>
                           <td class="">
                              <div class="text-center"><span class="payment_status label label-success">Paid</span></div>
                           </td>
                           <td class=""></td>
                           <td class="">
                              <div class="text-center">
                                 <div class="btn-group text-left">
                                    <button type="button" class="btn btn-default btn-xs btn-primary dropdown-toggle" data-toggle="dropdown">Actions <span class="caret"></span></button>
                                    <ul class="dropdown-menu pull-right" role="menu">
                                       <li><a href="http://localhost/azanwholesale/admin/sales/view/6455"><i class="fa fa-file-text-o"></i> Sale Details</a></li>
                                       <li><a href="http://localhost/azanwholesale/admin/sales/add?sale_id=6455"><i class="fa fa-plus-circle"></i> Duplicate Sale</a></li>
                                       <li><a href="http://localhost/azanwholesale/admin/sales/payments/6455" data-toggle="modal" data-target="#myModal"><i class="fa fa-money"></i> View Payments</a></li>
                                       <li><a href="http://localhost/azanwholesale/admin/sales/add_payment/6455" data-toggle="modal" data-target="#myModal"><i class="fa fa-money"></i> Add Payment</a></li>
                                       <li><a href="http://localhost/azanwholesale/admin/sales/packaging/6455" data-toggle="modal" data-target="#myModal"><i class="fa fa-archive"></i> Packing List</a></li>
                                       <li><a href="http://localhost/azanwholesale/admin/sales/add_delivery/6455" data-toggle="modal" data-target="#myModal"><i class="fa fa-truck"></i> Add Delivery</a></li>
                                       <li><a href="http://localhost/azanwholesale/admin/sales/edit/6455" class="sledit"><i class="fa fa-edit"></i> Edit Sale</a></li>
                                       <li><a href="http://localhost/azanwholesale/admin/sales/pdf/6455"><i class="fa fa-file-pdf-o"></i> Download as PDF</a></li>
                                       <li><a href="http://localhost/azanwholesale/admin/sales/email/6455" data-toggle="modal" data-target="#myModal"><i class="fa fa-envelope"></i> Email Sale</a></li>
                                       <li><a href="http://localhost/azanwholesale/admin/sales/return_sale/6455"><i class="fa fa-angle-double-left"></i> Return Sale</a></li>
                                       <li><a href="#" class="po" title="<b>Delete Sale</b>" data-content="<p>Are you sure?</p><a class='btn btn-danger po-delete' href='http://localhost/azanwholesale/admin/sales/delete/6455'>Yes I'm sure</a> <button class='btn po-close'>No</button>" rel="popover"><i class="fa fa-trash-o"></i> Delete Sale</a></li>
                                    </ul>
                                 </div>
                              </div>
                           </td>
                        </tr>
                        <tr class="invoice_link renull" id="6436" data-return-id="null">
                           <td class="">
                              <div class="text-center">
                                 <div class="icheckbox_square-blue" aria-checked="false" aria-disabled="false" style="position: relative;"><input class="checkbox multi-select input-xs" type="checkbox" name="val[]" value="6436" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"><ins class="iCheck-helper" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"></ins></div>
                              </div>
                           </td>
                           <td class=" sorting_1">26/09/2021 08:07:00</td>
                           <td class=" sorting_2">SALE5989</td>
                           <td class="">Rasel Mahmud- ES</td>
                           <td class="">Retail Customer</td>
                           <td class="">
                              <div class="text-center"><span class="row_status label label-success">Completed</span></div>
                           </td>
                           <td class="">
                              <div class="text-right">1,750.00</div>
                           </td>
                           <td class="">
                              <div class="text-right">0.00</div>
                           </td>
                           <td class="">
                              <div class="text-right">1,750.00</div>
                           </td>
                           <td class="">
                              <div class="text-center"><span class="payment_status label label-warning">Pending</span></div>
                           </td>
                           <td class=""></td>
                           <td class="">
                              <div class="text-center">
                                 <div class="btn-group text-left">
                                    <button type="button" class="btn btn-default btn-xs btn-primary dropdown-toggle" data-toggle="dropdown">Actions <span class="caret"></span></button>
                                    <ul class="dropdown-menu pull-right" role="menu">
                                       <li><a href="http://localhost/azanwholesale/admin/sales/view/6436"><i class="fa fa-file-text-o"></i> Sale Details</a></li>
                                       <li><a href="http://localhost/azanwholesale/admin/sales/add?sale_id=6436"><i class="fa fa-plus-circle"></i> Duplicate Sale</a></li>
                                       <li><a href="http://localhost/azanwholesale/admin/sales/payments/6436" data-toggle="modal" data-target="#myModal"><i class="fa fa-money"></i> View Payments</a></li>
                                       <li><a href="http://localhost/azanwholesale/admin/sales/add_payment/6436" data-toggle="modal" data-target="#myModal"><i class="fa fa-money"></i> Add Payment</a></li>
                                       <li><a href="http://localhost/azanwholesale/admin/sales/packaging/6436" data-toggle="modal" data-target="#myModal"><i class="fa fa-archive"></i> Packing List</a></li>
                                       <li><a href="http://localhost/azanwholesale/admin/sales/add_delivery/6436" data-toggle="modal" data-target="#myModal"><i class="fa fa-truck"></i> Add Delivery</a></li>
                                       <li><a href="http://localhost/azanwholesale/admin/sales/edit/6436" class="sledit"><i class="fa fa-edit"></i> Edit Sale</a></li>
                                       <li><a href="http://localhost/azanwholesale/admin/sales/pdf/6436"><i class="fa fa-file-pdf-o"></i> Download as PDF</a></li>
                                       <li><a href="http://localhost/azanwholesale/admin/sales/email/6436" data-toggle="modal" data-target="#myModal"><i class="fa fa-envelope"></i> Email Sale</a></li>
                                       <li><a href="http://localhost/azanwholesale/admin/sales/return_sale/6436"><i class="fa fa-angle-double-left"></i> Return Sale</a></li>
                                       <li><a href="#" class="po" title="<b>Delete Sale</b>" data-content="<p>Are you sure?</p><a class='btn btn-danger po-delete' href='http://localhost/azanwholesale/admin/sales/delete/6436'>Yes I'm sure</a> <button class='btn po-close'>No</button>" rel="popover"><i class="fa fa-trash-o"></i> Delete Sale</a></li>
                                    </ul>
                                 </div>
                              </div>
                           </td>
                        </tr>
                     </tbody>
                  </table>
                  <div class="row">
                     <div class="col-md-6 text-left">
                        <div class="dataTables_info" id="SLData_info">Showing 1 to 25 of 6,032 entries</div>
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
@endsection
