@extends('admin.layouts.master')
@section('title')
Add Product
@endsection
@section('content')
<div class="row">
   <div class="col-sm-12 col-md-12">
      <ul class="breadcrumb">
         <li><a href="#">Home</a></li>
         <li><a href="#">Transfers</a></li>
         <li class="right_log hidden-xs">
            Your IP Address ::1 <span class="hidden-sm">( Last login at: 04/11/2021 15:11 )</span> 
         </li>
      </ul>
   </div>
</div>
<div class="box">
   <div class="box-header">
      <h2 class="blue"><i class="fa-fw fa fa-star-o"></i>Transfers</h2>
      <div class="box-icon">
         <ul class="btn-tasks">
            <li class="dropdown">
               <a data-toggle="dropdown" class="dropdown-toggle" href="#">
               <i class="icon fa fa-tasks tip" data-placement="left" title="" data-original-title="Actions"></i>
               </a>
               <ul class="dropdown-menu pull-right tasks-menus" role="menu" aria-labelledby="dLabel">
                  <li>
                     <a href="http://localhost/azanholesale/admin/transfers/add">
                     <i class="fa fa-plus-circle"></i> Add Transfer                            </a>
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
                     <a href="#" class="bpo" title="<b>Delete Transfers</b>" data-content="<p>Are you sure?</p><button type='button' class='btn btn-danger' id='delete' data-action='delete'>Yes I'm sure</a> <button class='btn bpo-close'>No</button>" data-html="true" data-placement="left">
                     <i class="fa fa-trash-o"></i> Delete Transfers                         </a>
                  </li>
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
               <div id="TOData_wrapper" class="dataTables_wrapper form-inline" role="grid">
                  <table id="example" cellpadding="0" cellspacing="0" border="0" class="table table-bordered table-condensed table-hover table-striped dataTable" aria-describedby="TOData_info">
                     <thead>
                        <tr class="active" role="row">
                           <th style="min-width: 30px; width: 18px; text-align: center;" class="sorting_disabled" role="columnheader" rowspan="1" colspan="1" aria-label="
                              ">
                              <div class="icheckbox_square-blue" aria-checked="false" aria-disabled="false" style="position: relative;"><input class="checkbox checkft input-xs" type="checkbox" name="check" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"><ins class="iCheck-helper" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"></ins></div>
                           </th>
                           <th class="sorting_desc" role="columnheader" tabindex="0" aria-controls="TOData" rowspan="1" colspan="1" aria-label="Date: activate to sort column ascending" style="width: 145px;">Date</th>
                           <th class="sorting_desc" role="columnheader" tabindex="0" aria-controls="TOData" rowspan="1" colspan="1" aria-label="Reference No: activate to sort column ascending" style="width: 153px;">Reference No</th>
                           <th class="sorting" role="columnheader" tabindex="0" aria-controls="TOData" rowspan="1" colspan="1" aria-label="Warehouse (From): activate to sort column ascending" style="width: 154px;">Warehouse (From)</th>
                           <th class="sorting" role="columnheader" tabindex="0" aria-controls="TOData" rowspan="1" colspan="1" aria-label="Warehouse (To): activate to sort column ascending" style="width: 155px;">Warehouse (To)</th>
                           <th class="sorting" role="columnheader" tabindex="0" aria-controls="TOData" rowspan="1" colspan="1" aria-label="Total: activate to sort column ascending" style="width: 145px;">Total</th>
                           <th class="sorting" role="columnheader" tabindex="0" aria-controls="TOData" rowspan="1" colspan="1" aria-label="Product Tax: activate to sort column ascending" style="width: 150px;">Product Tax</th>
                           <th class="sorting" role="columnheader" tabindex="0" aria-controls="TOData" rowspan="1" colspan="1" aria-label="Grand Total: activate to sort column ascending" style="width: 98px;">Grand Total</th>
                           <th class="sorting" role="columnheader" tabindex="0" aria-controls="TOData" rowspan="1" colspan="1" aria-label="Status: activate to sort column ascending" style="width: 42px;">Status</th>
                           <th style="min-width: 30px; width: 18px; text-align: center;" class="sorting_disabled" role="columnheader" rowspan="1" colspan="1" aria-label=""><i class="fa fa-chain"></i></th>
                           <th style="width: 50px;" class="sorting_disabled" role="columnheader" rowspan="1" colspan="1" aria-label="Actions">Actions</th>
                        </tr>
                     </thead>
                     <tfoot class="dtFilter">
                        <tr class="active">
                           <th style="min-width:30px; width: 30px; text-align: center;" rowspan="1" colspan="1">
                              <div class="icheckbox_square-blue" aria-checked="false" aria-disabled="false" style="position: relative;"><input class="checkbox checkft input-xs" type="checkbox" name="check" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"><ins class="iCheck-helper" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"></ins></div>
                           </th>
                           <th rowspan="1" colspan="1">
                              <div id="dtFilter-filter-wrapper--TOData-1" class="dtFilter-filter-wrapper"><input type="text" id="dtFilter-filter--TOData-1" class="dtFilter-filter input-xs" onmousedown="dtFilter.stopPropagation(event);" onclick="dtFilter.stopPropagation(event);" placeholder="[Date (yyyy-mm-dd)]" filter_match_mode="contains" onkeyup="dtFilter.textKeyUP('-TOData', '1');"><button type="button" id="dtFilter-filter--TOData-1-reset" onmousedown="dtFilter.stopPropagation(event);" onclick="dtFilter.stopPropagation(event);dtFilter.textKeyUP('-TOData', '1', 'clear'); return false;" class="dtFilter-filter-reset-button">x</button></div>
                           </th>
                           <th rowspan="1" colspan="1">
                              <div id="dtFilter-filter-wrapper--TOData-2" class="dtFilter-filter-wrapper"><input type="text" id="dtFilter-filter--TOData-2" class="dtFilter-filter input-xs" onmousedown="dtFilter.stopPropagation(event);" onclick="dtFilter.stopPropagation(event);" placeholder="[Reference No]" filter_match_mode="contains" onkeyup="dtFilter.textKeyUP('-TOData', '2');"><button type="button" id="dtFilter-filter--TOData-2-reset" onmousedown="dtFilter.stopPropagation(event);" onclick="dtFilter.stopPropagation(event);dtFilter.textKeyUP('-TOData', '2', 'clear'); return false;" class="dtFilter-filter-reset-button">x</button></div>
                           </th>
                           <th rowspan="1" colspan="1">
                              <div id="dtFilter-filter-wrapper--TOData-3" class="dtFilter-filter-wrapper"><input type="text" id="dtFilter-filter--TOData-3" class="dtFilter-filter input-xs" onmousedown="dtFilter.stopPropagation(event);" onclick="dtFilter.stopPropagation(event);" placeholder="[Warehouse (From)]" filter_match_mode="contains" onkeyup="dtFilter.textKeyUP('-TOData', '3');"><button type="button" id="dtFilter-filter--TOData-3-reset" onmousedown="dtFilter.stopPropagation(event);" onclick="dtFilter.stopPropagation(event);dtFilter.textKeyUP('-TOData', '3', 'clear'); return false;" class="dtFilter-filter-reset-button">x</button></div>
                           </th>
                           <th rowspan="1" colspan="1">
                              <div id="dtFilter-filter-wrapper--TOData-4" class="dtFilter-filter-wrapper"><input type="text" id="dtFilter-filter--TOData-4" class="dtFilter-filter input-xs" onmousedown="dtFilter.stopPropagation(event);" onclick="dtFilter.stopPropagation(event);" placeholder="[Warehouse (To)]" filter_match_mode="contains" onkeyup="dtFilter.textKeyUP('-TOData', '4');"><button type="button" id="dtFilter-filter--TOData-4-reset" onmousedown="dtFilter.stopPropagation(event);" onclick="dtFilter.stopPropagation(event);dtFilter.textKeyUP('-TOData', '4', 'clear'); return false;" class="dtFilter-filter-reset-button">x</button></div>
                           </th>
                           <th rowspan="1" colspan="1">
                              <div class="text-right">2,565,594.00</div>
                           </th>
                           <th rowspan="1" colspan="1">
                              <div class="text-right">0.00</div>
                           </th>
                           <th rowspan="1" colspan="1">
                              <div class="text-right">2,565,594.00</div>
                           </th>
                           <th rowspan="1" colspan="1">
                              <div id="dtFilter-filter-wrapper--TOData-8" class="dtFilter-filter-wrapper"><input type="text" id="dtFilter-filter--TOData-8" class="dtFilter-filter input-xs" onmousedown="dtFilter.stopPropagation(event);" onclick="dtFilter.stopPropagation(event);" placeholder="[Status]" filter_match_mode="contains" onkeyup="dtFilter.textKeyUP('-TOData', '8');"><button type="button" id="dtFilter-filter--TOData-8-reset" onmousedown="dtFilter.stopPropagation(event);" onclick="dtFilter.stopPropagation(event);dtFilter.textKeyUP('-TOData', '8', 'clear'); return false;" class="dtFilter-filter-reset-button">x</button></div>
                           </th>
                           <th style="min-width:30px; width: 30px; text-align: center;" rowspan="1" colspan="1"><i class="fa fa-chain"></i></th>
                           <th style="width:100px; text-align: center;" rowspan="1" colspan="1">Actions</th>
                        </tr>
                     </tfoot>
                     <tbody role="alert" aria-live="polite" aria-relevant="all">
                        <tr class="transfer_link" id="1741">
                           <td class="">
                              <div class="text-center">
                                 <div class="icheckbox_square-blue" aria-checked="false" aria-disabled="false" style="position: relative;"><input class="checkbox multi-select input-xs" type="checkbox" name="val[]" value="1741" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"><ins class="iCheck-helper" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"></ins></div>
                              </div>
                           </td>
                           <td class=" sorting_1">26/09/2021 18:52:00</td>
                           <td class=" sorting_2">TR1738</td>
                           <td class="">Eurasia Supplies (2)</td>
                           <td class="">Shop Eurasia Supplies (3)</td>
                           <td class="">
                              <div class="text-right">162,710.00</div>
                           </td>
                           <td class="">
                              <div class="text-right">0.00</div>
                           </td>
                           <td class="">
                              <div class="text-right">162,710.00</div>
                           </td>
                           <td class="">
                              <div class="text-center"><span class="row_status label label-success">Completed</span></div>
                           </td>
                           <td class=""></td>
                           <td class="">
                              <div class="text-center">
                                 <div class="btn-group text-left">
                                    <button type="button" class="btn btn-default btn-xs btn-primary dropdown-toggle" data-toggle="dropdown">Actions <span class="caret"></span></button>
                                    <ul class="dropdown-menu pull-right" role="menu">
                                       <li><a href="http://localhost/azanholesale/admin/transfers/view/1741" data-toggle="modal" data-target="#myModal"><i class="fa fa-file-text-o"></i> Transfer Details</a></li>
                                       <li><a href="http://localhost/azanholesale/admin/transfers/edit/1741"><i class="fa fa-edit"></i> Edit Transfer</a></li>
                                       <li><a href="http://localhost/azanholesale/admin/transfers/pdf/1741"><i class="fa fa-file-pdf-o"></i> Download as PDF</a></li>
                                       <li><a href="http://localhost/azanholesale/admin/transfers/email/1741" data-toggle="modal" data-target="#myModal"><i class="fa fa-envelope"></i> Email Transfer</a></li>
                                       <li><a href="http://localhost/azanholesale/admin/products/print_barcodes/?transfer=1741"><i class="fa fa-print"></i> Print Barcodes</a></li>
                                       <li><a href="#" class="tip po" title="" data-content="<p>Are you sure?</p><a class='btn btn-danger po-delete' id='a__1741' href='http://localhost/azanholesale/admin/transfers/delete/1741'>Yes I'm sure</a> <button class='btn po-close'>No</button>" rel="popover" data-original-title="<b>Delete Transfer</b>"><i class="fa fa-trash-o"></i> Delete Transfer</a></li>
                                    </ul>
                                 </div>
                              </div>
                           </td>
                        </tr>
                        <tr class="transfer_link" id="1740">
                           <td class="">
                              <div class="text-center">
                                 <div class="icheckbox_square-blue" aria-checked="false" aria-disabled="false" style="position: relative;"><input class="checkbox multi-select input-xs" type="checkbox" name="val[]" value="1740" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"><ins class="iCheck-helper" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"></ins></div>
                              </div>
                           </td>
                           <td class=" sorting_1">26/09/2021 13:20:00</td>
                           <td class=" sorting_2">TR1737</td>
                           <td class="">Eurasia Supplies (2)</td>
                           <td class="">Shop Eurasia Supplies (3)</td>
                           <td class="">
                              <div class="text-right">1,650.00</div>
                           </td>
                           <td class="">
                              <div class="text-right">0.00</div>
                           </td>
                           <td class="">
                              <div class="text-right">1,650.00</div>
                           </td>
                           <td class="">
                              <div class="text-center"><span class="row_status label label-success">Completed</span></div>
                           </td>
                           <td class=""></td>
                           <td class="">
                              <div class="text-center">
                                 <div class="btn-group text-left">
                                    <button type="button" class="btn btn-default btn-xs btn-primary dropdown-toggle" data-toggle="dropdown">Actions <span class="caret"></span></button>
                                    <ul class="dropdown-menu pull-right" role="menu">
                                       <li><a href="http://localhost/azanholesale/admin/transfers/view/1740" data-toggle="modal" data-target="#myModal"><i class="fa fa-file-text-o"></i> Transfer Details</a></li>
                                       <li><a href="http://localhost/azanholesale/admin/transfers/edit/1740"><i class="fa fa-edit"></i> Edit Transfer</a></li>
                                       <li><a href="http://localhost/azanholesale/admin/transfers/pdf/1740"><i class="fa fa-file-pdf-o"></i> Download as PDF</a></li>
                                       <li><a href="http://localhost/azanholesale/admin/transfers/email/1740" data-toggle="modal" data-target="#myModal"><i class="fa fa-envelope"></i> Email Transfer</a></li>
                                       <li><a href="http://localhost/azanholesale/admin/products/print_barcodes/?transfer=1740"><i class="fa fa-print"></i> Print Barcodes</a></li>
                                       <li><a href="#" class="tip po" title="" data-content="<p>Are you sure?</p><a class='btn btn-danger po-delete' id='a__1740' href='http://localhost/azanholesale/admin/transfers/delete/1740'>Yes I'm sure</a> <button class='btn po-close'>No</button>" rel="popover" data-original-title="<b>Delete Transfer</b>"><i class="fa fa-trash-o"></i> Delete Transfer</a></li>
                                    </ul>
                                 </div>
                              </div>
                           </td>
                        </tr>
                        <tr class="transfer_link" id="1739">
                           <td class="">
                              <div class="text-center">
                                 <div class="icheckbox_square-blue" aria-checked="false" aria-disabled="false" style="position: relative;"><input class="checkbox multi-select input-xs" type="checkbox" name="val[]" value="1739" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"><ins class="iCheck-helper" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"></ins></div>
                              </div>
                           </td>
                           <td class=" sorting_1">26/09/2021 11:35:00</td>
                           <td class=" sorting_2">TR1736</td>
                           <td class="">Eurasia Supplies (2)</td>
                           <td class="">Shop Eurasia Supplies (3)</td>
                           <td class="">
                              <div class="text-right">63,930.00</div>
                           </td>
                           <td class="">
                              <div class="text-right">0.00</div>
                           </td>
                           <td class="">
                              <div class="text-right">63,930.00</div>
                           </td>
                           <td class="">
                              <div class="text-center"><span class="row_status label label-success">Completed</span></div>
                           </td>
                           <td class=""></td>
                           <td class="">
                              <div class="text-center">
                                 <div class="btn-group text-left">
                                    <button type="button" class="btn btn-default btn-xs btn-primary dropdown-toggle" data-toggle="dropdown">Actions <span class="caret"></span></button>
                                    <ul class="dropdown-menu pull-right" role="menu">
                                       <li><a href="http://localhost/azanholesale/admin/transfers/view/1739" data-toggle="modal" data-target="#myModal"><i class="fa fa-file-text-o"></i> Transfer Details</a></li>
                                       <li><a href="http://localhost/azanholesale/admin/transfers/edit/1739"><i class="fa fa-edit"></i> Edit Transfer</a></li>
                                       <li><a href="http://localhost/azanholesale/admin/transfers/pdf/1739"><i class="fa fa-file-pdf-o"></i> Download as PDF</a></li>
                                       <li><a href="http://localhost/azanholesale/admin/transfers/email/1739" data-toggle="modal" data-target="#myModal"><i class="fa fa-envelope"></i> Email Transfer</a></li>
                                       <li><a href="http://localhost/azanholesale/admin/products/print_barcodes/?transfer=1739"><i class="fa fa-print"></i> Print Barcodes</a></li>
                                       <li><a href="#" class="tip po" title="" data-content="<p>Are you sure?</p><a class='btn btn-danger po-delete' id='a__1739' href='http://localhost/azanholesale/admin/transfers/delete/1739'>Yes I'm sure</a> <button class='btn po-close'>No</button>" rel="popover" data-original-title="<b>Delete Transfer</b>"><i class="fa fa-trash-o"></i> Delete Transfer</a></li>
                                    </ul>
                                 </div>
                              </div>
                           </td>
                        </tr>
                        <tr class="transfer_link" id="1738">
                           <td class="">
                              <div class="text-center">
                                 <div class="icheckbox_square-blue" aria-checked="false" aria-disabled="false" style="position: relative;"><input class="checkbox multi-select input-xs" type="checkbox" name="val[]" value="1738" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"><ins class="iCheck-helper" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"></ins></div>
                              </div>
                           </td>
                           <td class=" sorting_1">25/09/2021 15:12:00</td>
                           <td class=" sorting_2">TR1735</td>
                           <td class="">Eurasia Supplies (2)</td>
                           <td class="">Eurasia SKS Shop (4)</td>
                           <td class="">
                              <div class="text-right">1,202,285.00</div>
                           </td>
                           <td class="">
                              <div class="text-right">0.00</div>
                           </td>
                           <td class="">
                              <div class="text-right">1,202,285.00</div>
                           </td>
                           <td class="">
                              <div class="text-center"><span class="row_status label label-success">Completed</span></div>
                           </td>
                           <td class=""></td>
                           <td class="">
                              <div class="text-center">
                                 <div class="btn-group text-left">
                                    <button type="button" class="btn btn-default btn-xs btn-primary dropdown-toggle" data-toggle="dropdown">Actions <span class="caret"></span></button>
                                    <ul class="dropdown-menu pull-right" role="menu">
                                       <li><a href="http://localhost/azanholesale/admin/transfers/view/1738" data-toggle="modal" data-target="#myModal"><i class="fa fa-file-text-o"></i> Transfer Details</a></li>
                                       <li><a href="http://localhost/azanholesale/admin/transfers/edit/1738"><i class="fa fa-edit"></i> Edit Transfer</a></li>
                                       <li><a href="http://localhost/azanholesale/admin/transfers/pdf/1738"><i class="fa fa-file-pdf-o"></i> Download as PDF</a></li>
                                       <li><a href="http://localhost/azanholesale/admin/transfers/email/1738" data-toggle="modal" data-target="#myModal"><i class="fa fa-envelope"></i> Email Transfer</a></li>
                                       <li><a href="http://localhost/azanholesale/admin/products/print_barcodes/?transfer=1738"><i class="fa fa-print"></i> Print Barcodes</a></li>
                                       <li><a href="#" class="tip po" title="" data-content="<p>Are you sure?</p><a class='btn btn-danger po-delete' id='a__1738' href='http://localhost/azanholesale/admin/transfers/delete/1738'>Yes I'm sure</a> <button class='btn po-close'>No</button>" rel="popover" data-original-title="<b>Delete Transfer</b>"><i class="fa fa-trash-o"></i> Delete Transfer</a></li>
                                    </ul>
                                 </div>
                              </div>
                           </td>
                        </tr>
                        <tr class="transfer_link" id="1736">
                           <td class="">
                              <div class="text-center">
                                 <div class="icheckbox_square-blue" aria-checked="false" aria-disabled="false" style="position: relative;"><input class="checkbox multi-select input-xs" type="checkbox" name="val[]" value="1736" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"><ins class="iCheck-helper" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"></ins></div>
                              </div>
                           </td>
                           <td class=" sorting_1">25/09/2021 14:38:00</td>
                           <td class=" sorting_2">TR1733</td>
                           <td class="">Eurasia Supplies (2)</td>
                           <td class="">Azan Wholesale (1)</td>
                           <td class="">
                              <div class="text-right">1,150.00</div>
                           </td>
                           <td class="">
                              <div class="text-right">0.00</div>
                           </td>
                           <td class="">
                              <div class="text-right">1,150.00</div>
                           </td>
                           <td class="">
                              <div class="text-center"><span class="row_status label label-success">Completed</span></div>
                           </td>
                           <td class=""></td>
                           <td class="">
                              <div class="text-center">
                                 <div class="btn-group text-left">
                                    <button type="button" class="btn btn-default btn-xs btn-primary dropdown-toggle" data-toggle="dropdown">Actions <span class="caret"></span></button>
                                    <ul class="dropdown-menu pull-right" role="menu">
                                       <li><a href="http://localhost/azanholesale/admin/transfers/view/1736" data-toggle="modal" data-target="#myModal"><i class="fa fa-file-text-o"></i> Transfer Details</a></li>
                                       <li><a href="http://localhost/azanholesale/admin/transfers/edit/1736"><i class="fa fa-edit"></i> Edit Transfer</a></li>
                                       <li><a href="http://localhost/azanholesale/admin/transfers/pdf/1736"><i class="fa fa-file-pdf-o"></i> Download as PDF</a></li>
                                       <li><a href="http://localhost/azanholesale/admin/transfers/email/1736" data-toggle="modal" data-target="#myModal"><i class="fa fa-envelope"></i> Email Transfer</a></li>
                                       <li><a href="http://localhost/azanholesale/admin/products/print_barcodes/?transfer=1736"><i class="fa fa-print"></i> Print Barcodes</a></li>
                                       <li><a href="#" class="tip po" title="" data-content="<p>Are you sure?</p><a class='btn btn-danger po-delete' id='a__1736' href='http://localhost/azanholesale/admin/transfers/delete/1736'>Yes I'm sure</a> <button class='btn po-close'>No</button>" rel="popover" data-original-title="<b>Delete Transfer</b>"><i class="fa fa-trash-o"></i> Delete Transfer</a></li>
                                    </ul>
                                 </div>
                              </div>
                           </td>
                        </tr>
                        <tr class="transfer_link" id="1735">
                           <td class="">
                              <div class="text-center">
                                 <div class="icheckbox_square-blue" aria-checked="false" aria-disabled="false" style="position: relative;"><input class="checkbox multi-select input-xs" type="checkbox" name="val[]" value="1735" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"><ins class="iCheck-helper" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"></ins></div>
                              </div>
                           </td>
                           <td class=" sorting_1">25/09/2021 14:06:00</td>
                           <td class=" sorting_2">TR1732</td>
                           <td class="">Eurasia Supplies (2)</td>
                           <td class="">Azan Wholesale (1)</td>
                           <td class="">
                              <div class="text-right">2,580.00</div>
                           </td>
                           <td class="">
                              <div class="text-right">0.00</div>
                           </td>
                           <td class="">
                              <div class="text-right">2,580.00</div>
                           </td>
                           <td class="">
                              <div class="text-center"><span class="row_status label label-success">Completed</span></div>
                           </td>
                           <td class=""></td>
                           <td class="">
                              <div class="text-center">
                                 <div class="btn-group text-left">
                                    <button type="button" class="btn btn-default btn-xs btn-primary dropdown-toggle" data-toggle="dropdown">Actions <span class="caret"></span></button>
                                    <ul class="dropdown-menu pull-right" role="menu">
                                       <li><a href="http://localhost/azanholesale/admin/transfers/view/1735" data-toggle="modal" data-target="#myModal"><i class="fa fa-file-text-o"></i> Transfer Details</a></li>
                                       <li><a href="http://localhost/azanholesale/admin/transfers/edit/1735"><i class="fa fa-edit"></i> Edit Transfer</a></li>
                                       <li><a href="http://localhost/azanholesale/admin/transfers/pdf/1735"><i class="fa fa-file-pdf-o"></i> Download as PDF</a></li>
                                       <li><a href="http://localhost/azanholesale/admin/transfers/email/1735" data-toggle="modal" data-target="#myModal"><i class="fa fa-envelope"></i> Email Transfer</a></li>
                                       <li><a href="http://localhost/azanholesale/admin/products/print_barcodes/?transfer=1735"><i class="fa fa-print"></i> Print Barcodes</a></li>
                                       <li><a href="#" class="tip po" title="" data-content="<p>Are you sure?</p><a class='btn btn-danger po-delete' id='a__1735' href='http://localhost/azanholesale/admin/transfers/delete/1735'>Yes I'm sure</a> <button class='btn po-close'>No</button>" rel="popover" data-original-title="<b>Delete Transfer</b>"><i class="fa fa-trash-o"></i> Delete Transfer</a></li>
                                    </ul>
                                 </div>
                              </div>
                           </td>
                        </tr>
                        <tr class="transfer_link" id="1734">
                           <td class="">
                              <div class="text-center">
                                 <div class="icheckbox_square-blue" aria-checked="false" aria-disabled="false" style="position: relative;"><input class="checkbox multi-select input-xs" type="checkbox" name="val[]" value="1734" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"><ins class="iCheck-helper" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"></ins></div>
                              </div>
                           </td>
                           <td class=" sorting_1">25/09/2021 14:04:00</td>
                           <td class=" sorting_2">TR1731</td>
                           <td class="">Eurasia Supplies (2)</td>
                           <td class="">Azan Wholesale (1)</td>
                           <td class="">
                              <div class="text-right">420.00</div>
                           </td>
                           <td class="">
                              <div class="text-right">0.00</div>
                           </td>
                           <td class="">
                              <div class="text-right">420.00</div>
                           </td>
                           <td class="">
                              <div class="text-center"><span class="row_status label label-success">Completed</span></div>
                           </td>
                           <td class=""></td>
                           <td class="">
                              <div class="text-center">
                                 <div class="btn-group text-left">
                                    <button type="button" class="btn btn-default btn-xs btn-primary dropdown-toggle" data-toggle="dropdown">Actions <span class="caret"></span></button>
                                    <ul class="dropdown-menu pull-right" role="menu">
                                       <li><a href="http://localhost/azanholesale/admin/transfers/view/1734" data-toggle="modal" data-target="#myModal"><i class="fa fa-file-text-o"></i> Transfer Details</a></li>
                                       <li><a href="http://localhost/azanholesale/admin/transfers/edit/1734"><i class="fa fa-edit"></i> Edit Transfer</a></li>
                                       <li><a href="http://localhost/azanholesale/admin/transfers/pdf/1734"><i class="fa fa-file-pdf-o"></i> Download as PDF</a></li>
                                       <li><a href="http://localhost/azanholesale/admin/transfers/email/1734" data-toggle="modal" data-target="#myModal"><i class="fa fa-envelope"></i> Email Transfer</a></li>
                                       <li><a href="http://localhost/azanholesale/admin/products/print_barcodes/?transfer=1734"><i class="fa fa-print"></i> Print Barcodes</a></li>
                                       <li><a href="#" class="tip po" title="" data-content="<p>Are you sure?</p><a class='btn btn-danger po-delete' id='a__1734' href='http://localhost/azanholesale/admin/transfers/delete/1734'>Yes I'm sure</a> <button class='btn po-close'>No</button>" rel="popover" data-original-title="<b>Delete Transfer</b>"><i class="fa fa-trash-o"></i> Delete Transfer</a></li>
                                    </ul>
                                 </div>
                              </div>
                           </td>
                        </tr>
                        <tr class="transfer_link" id="1733">
                           <td class="">
                              <div class="text-center">
                                 <div class="icheckbox_square-blue" aria-checked="false" aria-disabled="false" style="position: relative;"><input class="checkbox multi-select input-xs" type="checkbox" name="val[]" value="1733" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"><ins class="iCheck-helper" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"></ins></div>
                              </div>
                           </td>
                           <td class=" sorting_1">25/09/2021 13:51:00</td>
                           <td class=" sorting_2">TR1730</td>
                           <td class="">Shop Eurasia Supplies (3)</td>
                           <td class="">Eurasia SKS Shop (4)</td>
                           <td class="">
                              <div class="text-right">7,200.00</div>
                           </td>
                           <td class="">
                              <div class="text-right">0.00</div>
                           </td>
                           <td class="">
                              <div class="text-right">7,200.00</div>
                           </td>
                           <td class="">
                              <div class="text-center"><span class="row_status label label-success">Completed</span></div>
                           </td>
                           <td class=""></td>
                           <td class="">
                              <div class="text-center">
                                 <div class="btn-group text-left">
                                    <button type="button" class="btn btn-default btn-xs btn-primary dropdown-toggle" data-toggle="dropdown">Actions <span class="caret"></span></button>
                                    <ul class="dropdown-menu pull-right" role="menu">
                                       <li><a href="http://localhost/azanholesale/admin/transfers/view/1733" data-toggle="modal" data-target="#myModal"><i class="fa fa-file-text-o"></i> Transfer Details</a></li>
                                       <li><a href="http://localhost/azanholesale/admin/transfers/edit/1733"><i class="fa fa-edit"></i> Edit Transfer</a></li>
                                       <li><a href="http://localhost/azanholesale/admin/transfers/pdf/1733"><i class="fa fa-file-pdf-o"></i> Download as PDF</a></li>
                                       <li><a href="http://localhost/azanholesale/admin/transfers/email/1733" data-toggle="modal" data-target="#myModal"><i class="fa fa-envelope"></i> Email Transfer</a></li>
                                       <li><a href="http://localhost/azanholesale/admin/products/print_barcodes/?transfer=1733"><i class="fa fa-print"></i> Print Barcodes</a></li>
                                       <li><a href="#" class="tip po" title="" data-content="<p>Are you sure?</p><a class='btn btn-danger po-delete' id='a__1733' href='http://localhost/azanholesale/admin/transfers/delete/1733'>Yes I'm sure</a> <button class='btn po-close'>No</button>" rel="popover" data-original-title="<b>Delete Transfer</b>"><i class="fa fa-trash-o"></i> Delete Transfer</a></li>
                                    </ul>
                                 </div>
                              </div>
                           </td>
                        </tr>
                        <tr class="transfer_link" id="1737">
                           <td class="">
                              <div class="text-center">
                                 <div class="icheckbox_square-blue" aria-checked="false" aria-disabled="false" style="position: relative;"><input class="checkbox multi-select input-xs" type="checkbox" name="val[]" value="1737" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"><ins class="iCheck-helper" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"></ins></div>
                              </div>
                           </td>
                           <td class=" sorting_1">25/09/2021 13:44:00</td>
                           <td class=" sorting_2">TR1734</td>
                           <td class="">Eurasia Supplies (2)</td>
                           <td class="">Shop Eurasia Supplies (3)</td>
                           <td class="">
                              <div class="text-right">977,635.00</div>
                           </td>
                           <td class="">
                              <div class="text-right">0.00</div>
                           </td>
                           <td class="">
                              <div class="text-right">977,635.00</div>
                           </td>
                           <td class="">
                              <div class="text-center"><span class="row_status label label-success">Completed</span></div>
                           </td>
                           <td class=""></td>
                           <td class="">
                              <div class="text-center">
                                 <div class="btn-group text-left">
                                    <button type="button" class="btn btn-default btn-xs btn-primary dropdown-toggle" data-toggle="dropdown">Actions <span class="caret"></span></button>
                                    <ul class="dropdown-menu pull-right" role="menu">
                                       <li><a href="http://localhost/azanholesale/admin/transfers/view/1737" data-toggle="modal" data-target="#myModal"><i class="fa fa-file-text-o"></i> Transfer Details</a></li>
                                       <li><a href="http://localhost/azanholesale/admin/transfers/edit/1737"><i class="fa fa-edit"></i> Edit Transfer</a></li>
                                       <li><a href="http://localhost/azanholesale/admin/transfers/pdf/1737"><i class="fa fa-file-pdf-o"></i> Download as PDF</a></li>
                                       <li><a href="http://localhost/azanholesale/admin/transfers/email/1737" data-toggle="modal" data-target="#myModal"><i class="fa fa-envelope"></i> Email Transfer</a></li>
                                       <li><a href="http://localhost/azanholesale/admin/products/print_barcodes/?transfer=1737"><i class="fa fa-print"></i> Print Barcodes</a></li>
                                       <li><a href="#" class="tip po" title="" data-content="<p>Are you sure?</p><a class='btn btn-danger po-delete' id='a__1737' href='http://localhost/azanholesale/admin/transfers/delete/1737'>Yes I'm sure</a> <button class='btn po-close'>No</button>" rel="popover" data-original-title="<b>Delete Transfer</b>"><i class="fa fa-trash-o"></i> Delete Transfer</a></li>
                                    </ul>
                                 </div>
                              </div>
                           </td>
                        </tr>
                        <tr class="transfer_link" id="1731">
                           <td class="">
                              <div class="text-center">
                                 <div class="icheckbox_square-blue" aria-checked="false" aria-disabled="false" style="position: relative;"><input class="checkbox multi-select input-xs" type="checkbox" name="val[]" value="1731" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"><ins class="iCheck-helper" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"></ins></div>
                              </div>
                           </td>
                           <td class=" sorting_1">25/09/2021 09:33:00</td>
                           <td class=" sorting_2">TR1728</td>
                           <td class="">Eurasia Supplies (2)</td>
                           <td class="">Eurasia SKS Shop (4)</td>
                           <td class="">
                              <div class="text-right">10,908.00</div>
                           </td>
                           <td class="">
                              <div class="text-right">0.00</div>
                           </td>
                           <td class="">
                              <div class="text-right">10,908.00</div>
                           </td>
                           <td class="">
                              <div class="text-center"><span class="row_status label label-success">Completed</span></div>
                           </td>
                           <td class=""></td>
                           <td class="">
                              <div class="text-center">
                                 <div class="btn-group text-left">
                                    <button type="button" class="btn btn-default btn-xs btn-primary dropdown-toggle" data-toggle="dropdown">Actions <span class="caret"></span></button>
                                    <ul class="dropdown-menu pull-right" role="menu">
                                       <li><a href="http://localhost/azanholesale/admin/transfers/view/1731" data-toggle="modal" data-target="#myModal"><i class="fa fa-file-text-o"></i> Transfer Details</a></li>
                                       <li><a href="http://localhost/azanholesale/admin/transfers/edit/1731"><i class="fa fa-edit"></i> Edit Transfer</a></li>
                                       <li><a href="http://localhost/azanholesale/admin/transfers/pdf/1731"><i class="fa fa-file-pdf-o"></i> Download as PDF</a></li>
                                       <li><a href="http://localhost/azanholesale/admin/transfers/email/1731" data-toggle="modal" data-target="#myModal"><i class="fa fa-envelope"></i> Email Transfer</a></li>
                                       <li><a href="http://localhost/azanholesale/admin/products/print_barcodes/?transfer=1731"><i class="fa fa-print"></i> Print Barcodes</a></li>
                                       <li><a href="#" class="tip po" title="" data-content="<p>Are you sure?</p><a class='btn btn-danger po-delete' id='a__1731' href='http://localhost/azanholesale/admin/transfers/delete/1731'>Yes I'm sure</a> <button class='btn po-close'>No</button>" rel="popover" data-original-title="<b>Delete Transfer</b>"><i class="fa fa-trash-o"></i> Delete Transfer</a></li>
                                    </ul>
                                 </div>
                              </div>
                           </td>
                        </tr>
                        <tr class="transfer_link" id="1730">
                           <td class="">
                              <div class="text-center">
                                 <div class="icheckbox_square-blue" aria-checked="false" aria-disabled="false" style="position: relative;"><input class="checkbox multi-select input-xs" type="checkbox" name="val[]" value="1730" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"><ins class="iCheck-helper" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"></ins></div>
                              </div>
                           </td>
                           <td class=" sorting_1">25/09/2021 08:43:00</td>
                           <td class=" sorting_2">TR1727</td>
                           <td class="">Eurasia Supplies (2)</td>
                           <td class="">Azan Wholesale (1)</td>
                           <td class="">
                              <div class="text-right">4,600.00</div>
                           </td>
                           <td class="">
                              <div class="text-right">0.00</div>
                           </td>
                           <td class="">
                              <div class="text-right">4,600.00</div>
                           </td>
                           <td class="">
                              <div class="text-center"><span class="row_status label label-success">Completed</span></div>
                           </td>
                           <td class=""></td>
                           <td class="">
                              <div class="text-center">
                                 <div class="btn-group text-left">
                                    <button type="button" class="btn btn-default btn-xs btn-primary dropdown-toggle" data-toggle="dropdown">Actions <span class="caret"></span></button>
                                    <ul class="dropdown-menu pull-right" role="menu">
                                       <li><a href="http://localhost/azanholesale/admin/transfers/view/1730" data-toggle="modal" data-target="#myModal"><i class="fa fa-file-text-o"></i> Transfer Details</a></li>
                                       <li><a href="http://localhost/azanholesale/admin/transfers/edit/1730"><i class="fa fa-edit"></i> Edit Transfer</a></li>
                                       <li><a href="http://localhost/azanholesale/admin/transfers/pdf/1730"><i class="fa fa-file-pdf-o"></i> Download as PDF</a></li>
                                       <li><a href="http://localhost/azanholesale/admin/transfers/email/1730" data-toggle="modal" data-target="#myModal"><i class="fa fa-envelope"></i> Email Transfer</a></li>
                                       <li><a href="http://localhost/azanholesale/admin/products/print_barcodes/?transfer=1730"><i class="fa fa-print"></i> Print Barcodes</a></li>
                                       <li><a href="#" class="tip po" title="" data-content="<p>Are you sure?</p><a class='btn btn-danger po-delete' id='a__1730' href='http://localhost/azanholesale/admin/transfers/delete/1730'>Yes I'm sure</a> <button class='btn po-close'>No</button>" rel="popover" data-original-title="<b>Delete Transfer</b>"><i class="fa fa-trash-o"></i> Delete Transfer</a></li>
                                    </ul>
                                 </div>
                              </div>
                           </td>
                        </tr>
                        <tr class="transfer_link" id="1729">
                           <td class="">
                              <div class="text-center">
                                 <div class="icheckbox_square-blue" aria-checked="false" aria-disabled="false" style="position: relative;"><input class="checkbox multi-select input-xs" type="checkbox" name="val[]" value="1729" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"><ins class="iCheck-helper" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"></ins></div>
                              </div>
                           </td>
                           <td class=" sorting_1">24/09/2021 17:21:00</td>
                           <td class=" sorting_2">TR1726</td>
                           <td class="">Eurasia SKS Shop (4)</td>
                           <td class="">Eurasia Supplies (2)</td>
                           <td class="">
                              <div class="text-right">900.00</div>
                           </td>
                           <td class="">
                              <div class="text-right">0.00</div>
                           </td>
                           <td class="">
                              <div class="text-right">900.00</div>
                           </td>
                           <td class="">
                              <div class="text-center"><span class="row_status label label-success">Completed</span></div>
                           </td>
                           <td class=""></td>
                           <td class="">
                              <div class="text-center">
                                 <div class="btn-group text-left">
                                    <button type="button" class="btn btn-default btn-xs btn-primary dropdown-toggle" data-toggle="dropdown">Actions <span class="caret"></span></button>
                                    <ul class="dropdown-menu pull-right" role="menu">
                                       <li><a href="http://localhost/azanholesale/admin/transfers/view/1729" data-toggle="modal" data-target="#myModal"><i class="fa fa-file-text-o"></i> Transfer Details</a></li>
                                       <li><a href="http://localhost/azanholesale/admin/transfers/edit/1729"><i class="fa fa-edit"></i> Edit Transfer</a></li>
                                       <li><a href="http://localhost/azanholesale/admin/transfers/pdf/1729"><i class="fa fa-file-pdf-o"></i> Download as PDF</a></li>
                                       <li><a href="http://localhost/azanholesale/admin/transfers/email/1729" data-toggle="modal" data-target="#myModal"><i class="fa fa-envelope"></i> Email Transfer</a></li>
                                       <li><a href="http://localhost/azanholesale/admin/products/print_barcodes/?transfer=1729"><i class="fa fa-print"></i> Print Barcodes</a></li>
                                       <li><a href="#" class="tip po" title="" data-content="<p>Are you sure?</p><a class='btn btn-danger po-delete' id='a__1729' href='http://localhost/azanholesale/admin/transfers/delete/1729'>Yes I'm sure</a> <button class='btn po-close'>No</button>" rel="popover" data-original-title="<b>Delete Transfer</b>"><i class="fa fa-trash-o"></i> Delete Transfer</a></li>
                                    </ul>
                                 </div>
                              </div>
                           </td>
                        </tr>
                        <tr class="transfer_link" id="1728">
                           <td class="">
                              <div class="text-center">
                                 <div class="icheckbox_square-blue" aria-checked="false" aria-disabled="false" style="position: relative;"><input class="checkbox multi-select input-xs" type="checkbox" name="val[]" value="1728" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"><ins class="iCheck-helper" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"></ins></div>
                              </div>
                           </td>
                           <td class=" sorting_1">24/09/2021 15:59:00</td>
                           <td class=" sorting_2">TR1725</td>
                           <td class="">Eurasia Supplies (2)</td>
                           <td class="">Eurasia SKS Shop (4)</td>
                           <td class="">
                              <div class="text-right">4,947.00</div>
                           </td>
                           <td class="">
                              <div class="text-right">0.00</div>
                           </td>
                           <td class="">
                              <div class="text-right">4,947.00</div>
                           </td>
                           <td class="">
                              <div class="text-center"><span class="row_status label label-success">Completed</span></div>
                           </td>
                           <td class=""></td>
                           <td class="">
                              <div class="text-center">
                                 <div class="btn-group text-left">
                                    <button type="button" class="btn btn-default btn-xs btn-primary dropdown-toggle" data-toggle="dropdown">Actions <span class="caret"></span></button>
                                    <ul class="dropdown-menu pull-right" role="menu">
                                       <li><a href="http://localhost/azanholesale/admin/transfers/view/1728" data-toggle="modal" data-target="#myModal"><i class="fa fa-file-text-o"></i> Transfer Details</a></li>
                                       <li><a href="http://localhost/azanholesale/admin/transfers/edit/1728"><i class="fa fa-edit"></i> Edit Transfer</a></li>
                                       <li><a href="http://localhost/azanholesale/admin/transfers/pdf/1728"><i class="fa fa-file-pdf-o"></i> Download as PDF</a></li>
                                       <li><a href="http://localhost/azanholesale/admin/transfers/email/1728" data-toggle="modal" data-target="#myModal"><i class="fa fa-envelope"></i> Email Transfer</a></li>
                                       <li><a href="http://localhost/azanholesale/admin/products/print_barcodes/?transfer=1728"><i class="fa fa-print"></i> Print Barcodes</a></li>
                                       <li><a href="#" class="tip po" title="" data-content="<p>Are you sure?</p><a class='btn btn-danger po-delete' id='a__1728' href='http://localhost/azanholesale/admin/transfers/delete/1728'>Yes I'm sure</a> <button class='btn po-close'>No</button>" rel="popover" data-original-title="<b>Delete Transfer</b>"><i class="fa fa-trash-o"></i> Delete Transfer</a></li>
                                    </ul>
                                 </div>
                              </div>
                           </td>
                        </tr>
                        <tr class="transfer_link" id="1727">
                           <td class="">
                              <div class="text-center">
                                 <div class="icheckbox_square-blue" aria-checked="false" aria-disabled="false" style="position: relative;"><input class="checkbox multi-select input-xs" type="checkbox" name="val[]" value="1727" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"><ins class="iCheck-helper" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"></ins></div>
                              </div>
                           </td>
                           <td class=" sorting_1">24/09/2021 14:18:00</td>
                           <td class=" sorting_2">TR1724</td>
                           <td class="">Shop Eurasia Supplies (3)</td>
                           <td class="">Eurasia SKS Shop (4)</td>
                           <td class="">
                              <div class="text-right">17,370.00</div>
                           </td>
                           <td class="">
                              <div class="text-right">0.00</div>
                           </td>
                           <td class="">
                              <div class="text-right">17,370.00</div>
                           </td>
                           <td class="">
                              <div class="text-center"><span class="row_status label label-success">Completed</span></div>
                           </td>
                           <td class=""></td>
                           <td class="">
                              <div class="text-center">
                                 <div class="btn-group text-left">
                                    <button type="button" class="btn btn-default btn-xs btn-primary dropdown-toggle" data-toggle="dropdown">Actions <span class="caret"></span></button>
                                    <ul class="dropdown-menu pull-right" role="menu">
                                       <li><a href="http://localhost/azanholesale/admin/transfers/view/1727" data-toggle="modal" data-target="#myModal"><i class="fa fa-file-text-o"></i> Transfer Details</a></li>
                                       <li><a href="http://localhost/azanholesale/admin/transfers/edit/1727"><i class="fa fa-edit"></i> Edit Transfer</a></li>
                                       <li><a href="http://localhost/azanholesale/admin/transfers/pdf/1727"><i class="fa fa-file-pdf-o"></i> Download as PDF</a></li>
                                       <li><a href="http://localhost/azanholesale/admin/transfers/email/1727" data-toggle="modal" data-target="#myModal"><i class="fa fa-envelope"></i> Email Transfer</a></li>
                                       <li><a href="http://localhost/azanholesale/admin/products/print_barcodes/?transfer=1727"><i class="fa fa-print"></i> Print Barcodes</a></li>
                                       <li><a href="#" class="tip po" title="" data-content="<p>Are you sure?</p><a class='btn btn-danger po-delete' id='a__1727' href='http://localhost/azanholesale/admin/transfers/delete/1727'>Yes I'm sure</a> <button class='btn po-close'>No</button>" rel="popover" data-original-title="<b>Delete Transfer</b>"><i class="fa fa-trash-o"></i> Delete Transfer</a></li>
                                    </ul>
                                 </div>
                              </div>
                           </td>
                        </tr>
                        <tr class="transfer_link" id="1726">
                           <td class="">
                              <div class="text-center">
                                 <div class="icheckbox_square-blue" aria-checked="false" aria-disabled="false" style="position: relative;"><input class="checkbox multi-select input-xs" type="checkbox" name="val[]" value="1726" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"><ins class="iCheck-helper" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"></ins></div>
                              </div>
                           </td>
                           <td class=" sorting_1">24/09/2021 12:49:00</td>
                           <td class=" sorting_2">TR1723</td>
                           <td class="">Eurasia Supplies (2)</td>
                           <td class="">Azan Wholesale (1)</td>
                           <td class="">
                              <div class="text-right">700.00</div>
                           </td>
                           <td class="">
                              <div class="text-right">0.00</div>
                           </td>
                           <td class="">
                              <div class="text-right">700.00</div>
                           </td>
                           <td class="">
                              <div class="text-center"><span class="row_status label label-success">Completed</span></div>
                           </td>
                           <td class=""></td>
                           <td class="">
                              <div class="text-center">
                                 <div class="btn-group text-left">
                                    <button type="button" class="btn btn-default btn-xs btn-primary dropdown-toggle" data-toggle="dropdown">Actions <span class="caret"></span></button>
                                    <ul class="dropdown-menu pull-right" role="menu">
                                       <li><a href="http://localhost/azanholesale/admin/transfers/view/1726" data-toggle="modal" data-target="#myModal"><i class="fa fa-file-text-o"></i> Transfer Details</a></li>
                                       <li><a href="http://localhost/azanholesale/admin/transfers/edit/1726"><i class="fa fa-edit"></i> Edit Transfer</a></li>
                                       <li><a href="http://localhost/azanholesale/admin/transfers/pdf/1726"><i class="fa fa-file-pdf-o"></i> Download as PDF</a></li>
                                       <li><a href="http://localhost/azanholesale/admin/transfers/email/1726" data-toggle="modal" data-target="#myModal"><i class="fa fa-envelope"></i> Email Transfer</a></li>
                                       <li><a href="http://localhost/azanholesale/admin/products/print_barcodes/?transfer=1726"><i class="fa fa-print"></i> Print Barcodes</a></li>
                                       <li><a href="#" class="tip po" title="" data-content="<p>Are you sure?</p><a class='btn btn-danger po-delete' id='a__1726' href='http://localhost/azanholesale/admin/transfers/delete/1726'>Yes I'm sure</a> <button class='btn po-close'>No</button>" rel="popover" data-original-title="<b>Delete Transfer</b>"><i class="fa fa-trash-o"></i> Delete Transfer</a></li>
                                    </ul>
                                 </div>
                              </div>
                           </td>
                        </tr>
                        <tr class="transfer_link" id="1725">
                           <td class="">
                              <div class="text-center">
                                 <div class="icheckbox_square-blue" aria-checked="false" aria-disabled="false" style="position: relative;"><input class="checkbox multi-select input-xs" type="checkbox" name="val[]" value="1725" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"><ins class="iCheck-helper" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"></ins></div>
                              </div>
                           </td>
                           <td class=" sorting_1">24/09/2021 11:48:00</td>
                           <td class=" sorting_2">TR1722</td>
                           <td class="">Eurasia Supplies (2)</td>
                           <td class="">Azan Wholesale (1)</td>
                           <td class="">
                              <div class="text-right">1,820.00</div>
                           </td>
                           <td class="">
                              <div class="text-right">0.00</div>
                           </td>
                           <td class="">
                              <div class="text-right">1,820.00</div>
                           </td>
                           <td class="">
                              <div class="text-center"><span class="row_status label label-success">Completed</span></div>
                           </td>
                           <td class=""></td>
                           <td class="">
                              <div class="text-center">
                                 <div class="btn-group text-left">
                                    <button type="button" class="btn btn-default btn-xs btn-primary dropdown-toggle" data-toggle="dropdown">Actions <span class="caret"></span></button>
                                    <ul class="dropdown-menu pull-right" role="menu">
                                       <li><a href="http://localhost/azanholesale/admin/transfers/view/1725" data-toggle="modal" data-target="#myModal"><i class="fa fa-file-text-o"></i> Transfer Details</a></li>
                                       <li><a href="http://localhost/azanholesale/admin/transfers/edit/1725"><i class="fa fa-edit"></i> Edit Transfer</a></li>
                                       <li><a href="http://localhost/azanholesale/admin/transfers/pdf/1725"><i class="fa fa-file-pdf-o"></i> Download as PDF</a></li>
                                       <li><a href="http://localhost/azanholesale/admin/transfers/email/1725" data-toggle="modal" data-target="#myModal"><i class="fa fa-envelope"></i> Email Transfer</a></li>
                                       <li><a href="http://localhost/azanholesale/admin/products/print_barcodes/?transfer=1725"><i class="fa fa-print"></i> Print Barcodes</a></li>
                                       <li><a href="#" class="tip po" title="" data-content="<p>Are you sure?</p><a class='btn btn-danger po-delete' id='a__1725' href='http://localhost/azanholesale/admin/transfers/delete/1725'>Yes I'm sure</a> <button class='btn po-close'>No</button>" rel="popover" data-original-title="<b>Delete Transfer</b>"><i class="fa fa-trash-o"></i> Delete Transfer</a></li>
                                    </ul>
                                 </div>
                              </div>
                           </td>
                        </tr>
                        <tr class="transfer_link" id="1724">
                           <td class="">
                              <div class="text-center">
                                 <div class="icheckbox_square-blue" aria-checked="false" aria-disabled="false" style="position: relative;"><input class="checkbox multi-select input-xs" type="checkbox" name="val[]" value="1724" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"><ins class="iCheck-helper" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"></ins></div>
                              </div>
                           </td>
                           <td class=" sorting_1">24/09/2021 11:06:00</td>
                           <td class=" sorting_2">TR1721</td>
                           <td class="">Eurasia Supplies (2)</td>
                           <td class="">Shop Eurasia Supplies (3)</td>
                           <td class="">
                              <div class="text-right">14,994.00</div>
                           </td>
                           <td class="">
                              <div class="text-right">0.00</div>
                           </td>
                           <td class="">
                              <div class="text-right">14,994.00</div>
                           </td>
                           <td class="">
                              <div class="text-center"><span class="row_status label label-success">Completed</span></div>
                           </td>
                           <td class=""></td>
                           <td class="">
                              <div class="text-center">
                                 <div class="btn-group text-left">
                                    <button type="button" class="btn btn-default btn-xs btn-primary dropdown-toggle" data-toggle="dropdown">Actions <span class="caret"></span></button>
                                    <ul class="dropdown-menu pull-right" role="menu">
                                       <li><a href="http://localhost/azanholesale/admin/transfers/view/1724" data-toggle="modal" data-target="#myModal"><i class="fa fa-file-text-o"></i> Transfer Details</a></li>
                                       <li><a href="http://localhost/azanholesale/admin/transfers/edit/1724"><i class="fa fa-edit"></i> Edit Transfer</a></li>
                                       <li><a href="http://localhost/azanholesale/admin/transfers/pdf/1724"><i class="fa fa-file-pdf-o"></i> Download as PDF</a></li>
                                       <li><a href="http://localhost/azanholesale/admin/transfers/email/1724" data-toggle="modal" data-target="#myModal"><i class="fa fa-envelope"></i> Email Transfer</a></li>
                                       <li><a href="http://localhost/azanholesale/admin/products/print_barcodes/?transfer=1724"><i class="fa fa-print"></i> Print Barcodes</a></li>
                                       <li><a href="#" class="tip po" title="" data-content="<p>Are you sure?</p><a class='btn btn-danger po-delete' id='a__1724' href='http://localhost/azanholesale/admin/transfers/delete/1724'>Yes I'm sure</a> <button class='btn po-close'>No</button>" rel="popover" data-original-title="<b>Delete Transfer</b>"><i class="fa fa-trash-o"></i> Delete Transfer</a></li>
                                    </ul>
                                 </div>
                              </div>
                           </td>
                        </tr>
                        <tr class="transfer_link" id="1723">
                           <td class="">
                              <div class="text-center">
                                 <div class="icheckbox_square-blue" aria-checked="false" aria-disabled="false" style="position: relative;"><input class="checkbox multi-select input-xs" type="checkbox" name="val[]" value="1723" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"><ins class="iCheck-helper" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"></ins></div>
                              </div>
                           </td>
                           <td class=" sorting_1">24/09/2021 10:39:00</td>
                           <td class=" sorting_2">TR1720</td>
                           <td class="">Eurasia Supplies (2)</td>
                           <td class="">Shop Eurasia Supplies (3)</td>
                           <td class="">
                              <div class="text-right">81,325.00</div>
                           </td>
                           <td class="">
                              <div class="text-right">0.00</div>
                           </td>
                           <td class="">
                              <div class="text-right">81,325.00</div>
                           </td>
                           <td class="">
                              <div class="text-center"><span class="row_status label label-success">Completed</span></div>
                           </td>
                           <td class=""></td>
                           <td class="">
                              <div class="text-center">
                                 <div class="btn-group text-left">
                                    <button type="button" class="btn btn-default btn-xs btn-primary dropdown-toggle" data-toggle="dropdown">Actions <span class="caret"></span></button>
                                    <ul class="dropdown-menu pull-right" role="menu">
                                       <li><a href="http://localhost/azanholesale/admin/transfers/view/1723" data-toggle="modal" data-target="#myModal"><i class="fa fa-file-text-o"></i> Transfer Details</a></li>
                                       <li><a href="http://localhost/azanholesale/admin/transfers/edit/1723"><i class="fa fa-edit"></i> Edit Transfer</a></li>
                                       <li><a href="http://localhost/azanholesale/admin/transfers/pdf/1723"><i class="fa fa-file-pdf-o"></i> Download as PDF</a></li>
                                       <li><a href="http://localhost/azanholesale/admin/transfers/email/1723" data-toggle="modal" data-target="#myModal"><i class="fa fa-envelope"></i> Email Transfer</a></li>
                                       <li><a href="http://localhost/azanholesale/admin/products/print_barcodes/?transfer=1723"><i class="fa fa-print"></i> Print Barcodes</a></li>
                                       <li><a href="#" class="tip po" title="" data-content="<p>Are you sure?</p><a class='btn btn-danger po-delete' id='a__1723' href='http://localhost/azanholesale/admin/transfers/delete/1723'>Yes I'm sure</a> <button class='btn po-close'>No</button>" rel="popover" data-original-title="<b>Delete Transfer</b>"><i class="fa fa-trash-o"></i> Delete Transfer</a></li>
                                    </ul>
                                 </div>
                              </div>
                           </td>
                        </tr>
                        <tr class="transfer_link" id="1722">
                           <td class="">
                              <div class="text-center">
                                 <div class="icheckbox_square-blue" aria-checked="false" aria-disabled="false" style="position: relative;"><input class="checkbox multi-select input-xs" type="checkbox" name="val[]" value="1722" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"><ins class="iCheck-helper" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"></ins></div>
                              </div>
                           </td>
                           <td class=" sorting_1">24/09/2021 09:44:00</td>
                           <td class=" sorting_2">TR1719</td>
                           <td class="">Shop Eurasia Supplies (3)</td>
                           <td class="">Azan Wholesale (1)</td>
                           <td class="">
                              <div class="text-right">960.00</div>
                           </td>
                           <td class="">
                              <div class="text-right">0.00</div>
                           </td>
                           <td class="">
                              <div class="text-right">960.00</div>
                           </td>
                           <td class="">
                              <div class="text-center"><span class="row_status label label-success">Completed</span></div>
                           </td>
                           <td class=""></td>
                           <td class="">
                              <div class="text-center">
                                 <div class="btn-group text-left">
                                    <button type="button" class="btn btn-default btn-xs btn-primary dropdown-toggle" data-toggle="dropdown">Actions <span class="caret"></span></button>
                                    <ul class="dropdown-menu pull-right" role="menu">
                                       <li><a href="http://localhost/azanholesale/admin/transfers/view/1722" data-toggle="modal" data-target="#myModal"><i class="fa fa-file-text-o"></i> Transfer Details</a></li>
                                       <li><a href="http://localhost/azanholesale/admin/transfers/edit/1722"><i class="fa fa-edit"></i> Edit Transfer</a></li>
                                       <li><a href="http://localhost/azanholesale/admin/transfers/pdf/1722"><i class="fa fa-file-pdf-o"></i> Download as PDF</a></li>
                                       <li><a href="http://localhost/azanholesale/admin/transfers/email/1722" data-toggle="modal" data-target="#myModal"><i class="fa fa-envelope"></i> Email Transfer</a></li>
                                       <li><a href="http://localhost/azanholesale/admin/products/print_barcodes/?transfer=1722"><i class="fa fa-print"></i> Print Barcodes</a></li>
                                       <li><a href="#" class="tip po" title="" data-content="<p>Are you sure?</p><a class='btn btn-danger po-delete' id='a__1722' href='http://localhost/azanholesale/admin/transfers/delete/1722'>Yes I'm sure</a> <button class='btn po-close'>No</button>" rel="popover" data-original-title="<b>Delete Transfer</b>"><i class="fa fa-trash-o"></i> Delete Transfer</a></li>
                                    </ul>
                                 </div>
                              </div>
                           </td>
                        </tr>
                        <tr class="transfer_link" id="1721">
                           <td class="">
                              <div class="text-center">
                                 <div class="icheckbox_square-blue" aria-checked="false" aria-disabled="false" style="position: relative;"><input class="checkbox multi-select input-xs" type="checkbox" name="val[]" value="1721" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"><ins class="iCheck-helper" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"></ins></div>
                              </div>
                           </td>
                           <td class=" sorting_1">24/09/2021 09:43:00</td>
                           <td class=" sorting_2">TR1718</td>
                           <td class="">Eurasia SKS Shop (4)</td>
                           <td class="">Azan Wholesale (1)</td>
                           <td class="">
                              <div class="text-right">960.00</div>
                           </td>
                           <td class="">
                              <div class="text-right">0.00</div>
                           </td>
                           <td class="">
                              <div class="text-right">960.00</div>
                           </td>
                           <td class="">
                              <div class="text-center"><span class="row_status label label-success">Completed</span></div>
                           </td>
                           <td class=""></td>
                           <td class="">
                              <div class="text-center">
                                 <div class="btn-group text-left">
                                    <button type="button" class="btn btn-default btn-xs btn-primary dropdown-toggle" data-toggle="dropdown">Actions <span class="caret"></span></button>
                                    <ul class="dropdown-menu pull-right" role="menu">
                                       <li><a href="http://localhost/azanholesale/admin/transfers/view/1721" data-toggle="modal" data-target="#myModal"><i class="fa fa-file-text-o"></i> Transfer Details</a></li>
                                       <li><a href="http://localhost/azanholesale/admin/transfers/edit/1721"><i class="fa fa-edit"></i> Edit Transfer</a></li>
                                       <li><a href="http://localhost/azanholesale/admin/transfers/pdf/1721"><i class="fa fa-file-pdf-o"></i> Download as PDF</a></li>
                                       <li><a href="http://localhost/azanholesale/admin/transfers/email/1721" data-toggle="modal" data-target="#myModal"><i class="fa fa-envelope"></i> Email Transfer</a></li>
                                       <li><a href="http://localhost/azanholesale/admin/products/print_barcodes/?transfer=1721"><i class="fa fa-print"></i> Print Barcodes</a></li>
                                       <li><a href="#" class="tip po" title="" data-content="<p>Are you sure?</p><a class='btn btn-danger po-delete' id='a__1721' href='http://localhost/azanholesale/admin/transfers/delete/1721'>Yes I'm sure</a> <button class='btn po-close'>No</button>" rel="popover" data-original-title="<b>Delete Transfer</b>"><i class="fa fa-trash-o"></i> Delete Transfer</a></li>
                                    </ul>
                                 </div>
                              </div>
                           </td>
                        </tr>
                        <tr class="transfer_link" id="1720">
                           <td class="">
                              <div class="text-center">
                                 <div class="icheckbox_square-blue" aria-checked="false" aria-disabled="false" style="position: relative;"><input class="checkbox multi-select input-xs" type="checkbox" name="val[]" value="1720" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"><ins class="iCheck-helper" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"></ins></div>
                              </div>
                           </td>
                           <td class=" sorting_1">24/09/2021 09:41:00</td>
                           <td class=" sorting_2">TR1717</td>
                           <td class="">Shop Eurasia Supplies (3)</td>
                           <td class="">Azan Wholesale (1)</td>
                           <td class="">
                              <div class="text-right">3,500.00</div>
                           </td>
                           <td class="">
                              <div class="text-right">0.00</div>
                           </td>
                           <td class="">
                              <div class="text-right">3,500.00</div>
                           </td>
                           <td class="">
                              <div class="text-center"><span class="row_status label label-success">Completed</span></div>
                           </td>
                           <td class=""></td>
                           <td class="">
                              <div class="text-center">
                                 <div class="btn-group text-left">
                                    <button type="button" class="btn btn-default btn-xs btn-primary dropdown-toggle" data-toggle="dropdown">Actions <span class="caret"></span></button>
                                    <ul class="dropdown-menu pull-right" role="menu">
                                       <li><a href="http://localhost/azanholesale/admin/transfers/view/1720" data-toggle="modal" data-target="#myModal"><i class="fa fa-file-text-o"></i> Transfer Details</a></li>
                                       <li><a href="http://localhost/azanholesale/admin/transfers/edit/1720"><i class="fa fa-edit"></i> Edit Transfer</a></li>
                                       <li><a href="http://localhost/azanholesale/admin/transfers/pdf/1720"><i class="fa fa-file-pdf-o"></i> Download as PDF</a></li>
                                       <li><a href="http://localhost/azanholesale/admin/transfers/email/1720" data-toggle="modal" data-target="#myModal"><i class="fa fa-envelope"></i> Email Transfer</a></li>
                                       <li><a href="http://localhost/azanholesale/admin/products/print_barcodes/?transfer=1720"><i class="fa fa-print"></i> Print Barcodes</a></li>
                                       <li><a href="#" class="tip po" title="" data-content="<p>Are you sure?</p><a class='btn btn-danger po-delete' id='a__1720' href='http://localhost/azanholesale/admin/transfers/delete/1720'>Yes I'm sure</a> <button class='btn po-close'>No</button>" rel="popover" data-original-title="<b>Delete Transfer</b>"><i class="fa fa-trash-o"></i> Delete Transfer</a></li>
                                    </ul>
                                 </div>
                              </div>
                           </td>
                        </tr>
                        <tr class="transfer_link" id="1719">
                           <td class="">
                              <div class="text-center">
                                 <div class="icheckbox_square-blue" aria-checked="false" aria-disabled="false" style="position: relative;"><input class="checkbox multi-select input-xs" type="checkbox" name="val[]" value="1719" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"><ins class="iCheck-helper" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"></ins></div>
                              </div>
                           </td>
                           <td class=" sorting_1">23/09/2021 16:35:00</td>
                           <td class=" sorting_2">TR1716</td>
                           <td class="">Eurasia Supplies (2)</td>
                           <td class="">Azan Wholesale (1)</td>
                           <td class="">
                              <div class="text-right">880.00</div>
                           </td>
                           <td class="">
                              <div class="text-right">0.00</div>
                           </td>
                           <td class="">
                              <div class="text-right">880.00</div>
                           </td>
                           <td class="">
                              <div class="text-center"><span class="row_status label label-success">Completed</span></div>
                           </td>
                           <td class=""></td>
                           <td class="">
                              <div class="text-center">
                                 <div class="btn-group text-left">
                                    <button type="button" class="btn btn-default btn-xs btn-primary dropdown-toggle" data-toggle="dropdown">Actions <span class="caret"></span></button>
                                    <ul class="dropdown-menu pull-right" role="menu">
                                       <li><a href="http://localhost/azanholesale/admin/transfers/view/1719" data-toggle="modal" data-target="#myModal"><i class="fa fa-file-text-o"></i> Transfer Details</a></li>
                                       <li><a href="http://localhost/azanholesale/admin/transfers/edit/1719"><i class="fa fa-edit"></i> Edit Transfer</a></li>
                                       <li><a href="http://localhost/azanholesale/admin/transfers/pdf/1719"><i class="fa fa-file-pdf-o"></i> Download as PDF</a></li>
                                       <li><a href="http://localhost/azanholesale/admin/transfers/email/1719" data-toggle="modal" data-target="#myModal"><i class="fa fa-envelope"></i> Email Transfer</a></li>
                                       <li><a href="http://localhost/azanholesale/admin/products/print_barcodes/?transfer=1719"><i class="fa fa-print"></i> Print Barcodes</a></li>
                                       <li><a href="#" class="tip po" title="" data-content="<p>Are you sure?</p><a class='btn btn-danger po-delete' id='a__1719' href='http://localhost/azanholesale/admin/transfers/delete/1719'>Yes I'm sure</a> <button class='btn po-close'>No</button>" rel="popover" data-original-title="<b>Delete Transfer</b>"><i class="fa fa-trash-o"></i> Delete Transfer</a></li>
                                    </ul>
                                 </div>
                              </div>
                           </td>
                        </tr>
                        <tr class="transfer_link" id="1718">
                           <td class="">
                              <div class="text-center">
                                 <div class="icheckbox_square-blue" aria-checked="false" aria-disabled="false" style="position: relative;"><input class="checkbox multi-select input-xs" type="checkbox" name="val[]" value="1718" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"><ins class="iCheck-helper" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"></ins></div>
                              </div>
                           </td>
                           <td class=" sorting_1">23/09/2021 16:30:00</td>
                           <td class=" sorting_2">TR1715</td>
                           <td class="">Eurasia Supplies (2)</td>
                           <td class="">Azan Wholesale (1)</td>
                           <td class="">
                              <div class="text-right">460.00</div>
                           </td>
                           <td class="">
                              <div class="text-right">0.00</div>
                           </td>
                           <td class="">
                              <div class="text-right">460.00</div>
                           </td>
                           <td class="">
                              <div class="text-center"><span class="row_status label label-success">Completed</span></div>
                           </td>
                           <td class=""></td>
                           <td class="">
                              <div class="text-center">
                                 <div class="btn-group text-left">
                                    <button type="button" class="btn btn-default btn-xs btn-primary dropdown-toggle" data-toggle="dropdown">Actions <span class="caret"></span></button>
                                    <ul class="dropdown-menu pull-right" role="menu">
                                       <li><a href="http://localhost/azanholesale/admin/transfers/view/1718" data-toggle="modal" data-target="#myModal"><i class="fa fa-file-text-o"></i> Transfer Details</a></li>
                                       <li><a href="http://localhost/azanholesale/admin/transfers/edit/1718"><i class="fa fa-edit"></i> Edit Transfer</a></li>
                                       <li><a href="http://localhost/azanholesale/admin/transfers/pdf/1718"><i class="fa fa-file-pdf-o"></i> Download as PDF</a></li>
                                       <li><a href="http://localhost/azanholesale/admin/transfers/email/1718" data-toggle="modal" data-target="#myModal"><i class="fa fa-envelope"></i> Email Transfer</a></li>
                                       <li><a href="http://localhost/azanholesale/admin/products/print_barcodes/?transfer=1718"><i class="fa fa-print"></i> Print Barcodes</a></li>
                                       <li><a href="#" class="tip po" title="" data-content="<p>Are you sure?</p><a class='btn btn-danger po-delete' id='a__1718' href='http://localhost/azanholesale/admin/transfers/delete/1718'>Yes I'm sure</a> <button class='btn po-close'>No</button>" rel="popover" data-original-title="<b>Delete Transfer</b>"><i class="fa fa-trash-o"></i> Delete Transfer</a></li>
                                    </ul>
                                 </div>
                              </div>
                           </td>
                        </tr>
                        <tr class="transfer_link" id="1717">
                           <td class="">
                              <div class="text-center">
                                 <div class="icheckbox_square-blue" aria-checked="false" aria-disabled="false" style="position: relative;"><input class="checkbox multi-select input-xs" type="checkbox" name="val[]" value="1717" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"><ins class="iCheck-helper" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"></ins></div>
                              </div>
                           </td>
                           <td class=" sorting_1">23/09/2021 16:29:00</td>
                           <td class=" sorting_2">TR1714</td>
                           <td class="">Eurasia Supplies (2)</td>
                           <td class="">Azan Wholesale (1)</td>
                           <td class="">
                              <div class="text-right">460.00</div>
                           </td>
                           <td class="">
                              <div class="text-right">0.00</div>
                           </td>
                           <td class="">
                              <div class="text-right">460.00</div>
                           </td>
                           <td class="">
                              <div class="text-center"><span class="row_status label label-success">Completed</span></div>
                           </td>
                           <td class=""></td>
                           <td class="">
                              <div class="text-center">
                                 <div class="btn-group text-left">
                                    <button type="button" class="btn btn-default btn-xs btn-primary dropdown-toggle" data-toggle="dropdown">Actions <span class="caret"></span></button>
                                    <ul class="dropdown-menu pull-right" role="menu">
                                       <li><a href="http://localhost/azanholesale/admin/transfers/view/1717" data-toggle="modal" data-target="#myModal"><i class="fa fa-file-text-o"></i> Transfer Details</a></li>
                                       <li><a href="http://localhost/azanholesale/admin/transfers/edit/1717"><i class="fa fa-edit"></i> Edit Transfer</a></li>
                                       <li><a href="http://localhost/azanholesale/admin/transfers/pdf/1717"><i class="fa fa-file-pdf-o"></i> Download as PDF</a></li>
                                       <li><a href="http://localhost/azanholesale/admin/transfers/email/1717" data-toggle="modal" data-target="#myModal"><i class="fa fa-envelope"></i> Email Transfer</a></li>
                                       <li><a href="http://localhost/azanholesale/admin/products/print_barcodes/?transfer=1717"><i class="fa fa-print"></i> Print Barcodes</a></li>
                                       <li><a href="#" class="tip po" title="" data-content="<p>Are you sure?</p><a class='btn btn-danger po-delete' id='a__1717' href='http://localhost/azanholesale/admin/transfers/delete/1717'>Yes I'm sure</a> <button class='btn po-close'>No</button>" rel="popover" data-original-title="<b>Delete Transfer</b>"><i class="fa fa-trash-o"></i> Delete Transfer</a></li>
                                    </ul>
                                 </div>
                              </div>
                           </td>
                        </tr>
                        <tr class="transfer_link" id="1716">
                           <td class="">
                              <div class="text-center">
                                 <div class="icheckbox_square-blue" aria-checked="false" aria-disabled="false" style="position: relative;"><input class="checkbox multi-select input-xs" type="checkbox" name="val[]" value="1716" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"><ins class="iCheck-helper" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"></ins></div>
                              </div>
                           </td>
                           <td class=" sorting_1">23/09/2021 16:27:00</td>
                           <td class=" sorting_2">TR1713</td>
                           <td class="">Eurasia Supplies (2)</td>
                           <td class="">Azan Wholesale (1)</td>
                           <td class="">
                              <div class="text-right">1,250.00</div>
                           </td>
                           <td class="">
                              <div class="text-right">0.00</div>
                           </td>
                           <td class="">
                              <div class="text-right">1,250.00</div>
                           </td>
                           <td class="">
                              <div class="text-center"><span class="row_status label label-success">Completed</span></div>
                           </td>
                           <td class=""></td>
                           <td class="">
                              <div class="text-center">
                                 <div class="btn-group text-left">
                                    <button type="button" class="btn btn-default btn-xs btn-primary dropdown-toggle" data-toggle="dropdown">Actions <span class="caret"></span></button>
                                    <ul class="dropdown-menu pull-right" role="menu">
                                       <li><a href="http://localhost/azanholesale/admin/transfers/view/1716" data-toggle="modal" data-target="#myModal"><i class="fa fa-file-text-o"></i> Transfer Details</a></li>
                                       <li><a href="http://localhost/azanholesale/admin/transfers/edit/1716"><i class="fa fa-edit"></i> Edit Transfer</a></li>
                                       <li><a href="http://localhost/azanholesale/admin/transfers/pdf/1716"><i class="fa fa-file-pdf-o"></i> Download as PDF</a></li>
                                       <li><a href="http://localhost/azanholesale/admin/transfers/email/1716" data-toggle="modal" data-target="#myModal"><i class="fa fa-envelope"></i> Email Transfer</a></li>
                                       <li><a href="http://localhost/azanholesale/admin/products/print_barcodes/?transfer=1716"><i class="fa fa-print"></i> Print Barcodes</a></li>
                                       <li><a href="#" class="tip po" title="" data-content="<p>Are you sure?</p><a class='btn btn-danger po-delete' id='a__1716' href='http://localhost/azanholesale/admin/transfers/delete/1716'>Yes I'm sure</a> <button class='btn po-close'>No</button>" rel="popover" data-original-title="<b>Delete Transfer</b>"><i class="fa fa-trash-o"></i> Delete Transfer</a></li>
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
@endpush