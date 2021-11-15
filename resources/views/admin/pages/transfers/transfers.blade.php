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
                           <th style="width: 145px;">Date</th>
                           <th style="width: 153px;">Reference No</th>
                           <th style="width: 154px;">Warehouse (From)</th>
                           <th style="width: 155px;">Warehouse (To)</th>
                           <th style="width: 145px;">Total</th>
                           <th style="width: 150px;">Product Tax</th>
                           <th style="width: 98px;">Grand Total</th>
                           <th style="width: 42px;">Status</th>
                           <th style="min-width: 30px; width: 18px; text-align: center;"><i class="fa fa-chain"></i></th>
                           <th style="width: 50px;" >Actions</th>
                        </tr>
                        
                     </thead>
                     <tfoot class="dtFilter">
                        <tr class="active">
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
                           <td>26/09/2021 18:52:00</td>
                           <td>TR1738</td>
                           <td>Eurasia Supplies (2)</td>
                           <td>Shop Eurasia Supplies (3)</td>
                           <td>
                              <div class="text-right">162,710.00</div>
                           </td>
                           <td>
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
                                       <li><a href="#" data-toggle="modal" data-target="#myModal"><i class="fa fa-file-text-o"></i> Transfer Details</a></li>
                                       <li><a href="#"><i class="fa fa-edit"></i> Edit Transfer</a></li>
                                       <li><a href=#"><i class="fa fa-file-pdf-o"></i> Download as PDF</a></li>
                                       <li><a href="#" data-toggle="modal" data-target="#myModal"><i class="fa fa-envelope"></i> Email Transfer</a></li>
                                       <li><a href="#"><i class="fa fa-print"></i> Print Barcodes</a></li>
                                       <li><a href="#" class="tip po" title="" data-content="<p>Are you sure?</p><a class='btn btn-danger po-delete' id='a__1741' href='#'>Yes I'm sure</a> <button class='btn po-close'>No</button>" rel="popover" data-original-title="<b>Delete Transfer</b>"><i class="fa fa-trash-o"></i> Delete Transfer</a></li>
                                    </ul>
                                 </div>
                              </div>
                           </td>
                        </tr>
                        <tr class="transfer_link" id="1741">
                           <td>26/09/2021 18:52:00</td>
                           <td>TR1738</td>
                           <td>Eurasia Supplies (2)</td>
                           <td>Shop Eurasia Supplies (3)</td>
                           <td>
                              <div class="text-right">162,710.00</div>
                           </td>
                           <td>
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
                                       <li><a href="#" data-toggle="modal" data-target="#myModal"><i class="fa fa-file-text-o"></i> Transfer Details</a></li>
                                       <li><a href="#"><i class="fa fa-edit"></i> Edit Transfer</a></li>
                                       <li><a href=#"><i class="fa fa-file-pdf-o"></i> Download as PDF</a></li>
                                       <li><a href="#" data-toggle="modal" data-target="#myModal"><i class="fa fa-envelope"></i> Email Transfer</a></li>
                                       <li><a href="#"><i class="fa fa-print"></i> Print Barcodes</a></li>
                                       <li><a href="#" class="tip po" title="" data-content="<p>Are you sure?</p><a class='btn btn-danger po-delete' id='a__1741' href='#'>Yes I'm sure</a> <button class='btn po-close'>No</button>" rel="popover" data-original-title="<b>Delete Transfer</b>"><i class="fa fa-trash-o"></i> Delete Transfer</a></li>
                                    </ul>
                                 </div>
                              </div>
                           </td>
                        </tr>
                        <tr class="transfer_link" id="1741">
                           <td>26/09/2021 18:52:00</td>
                           <td>TR1738</td>
                           <td>Eurasia Supplies (2)</td>
                           <td>Shop Eurasia Supplies (3)</td>
                           <td>
                              <div class="text-right">162,710.00</div>
                           </td>
                           <td>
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
                                       <li><a href="#" data-toggle="modal" data-target="#myModal"><i class="fa fa-file-text-o"></i> Transfer Details</a></li>
                                       <li><a href="#"><i class="fa fa-edit"></i> Edit Transfer</a></li>
                                       <li><a href=#"><i class="fa fa-file-pdf-o"></i> Download as PDF</a></li>
                                       <li><a href="#" data-toggle="modal" data-target="#myModal"><i class="fa fa-envelope"></i> Email Transfer</a></li>
                                       <li><a href="#"><i class="fa fa-print"></i> Print Barcodes</a></li>
                                       <li><a href="#" class="tip po" title="" data-content="<p>Are you sure?</p><a class='btn btn-danger po-delete' id='a__1741' href='#'>Yes I'm sure</a> <button class='btn po-close'>No</button>" rel="popover" data-original-title="<b>Delete Transfer</b>"><i class="fa fa-trash-o"></i> Delete Transfer</a></li>
                                    </ul>
                                 </div>
                              </div>
                           </td>
                        </tr>
                        <tr class="transfer_link" id="1741">
                           <td>26/09/2021 18:52:00</td>
                           <td>TR1738</td>
                           <td>Eurasia Supplies (2)</td>
                           <td>Shop Eurasia Supplies (3)</td>
                           <td>
                              <div class="text-right">162,710.00</div>
                           </td>
                           <td>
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
                                       <li><a href="#" data-toggle="modal" data-target="#myModal"><i class="fa fa-file-text-o"></i> Transfer Details</a></li>
                                       <li><a href="#"><i class="fa fa-edit"></i> Edit Transfer</a></li>
                                       <li><a href=#"><i class="fa fa-file-pdf-o"></i> Download as PDF</a></li>
                                       <li><a href="#" data-toggle="modal" data-target="#myModal"><i class="fa fa-envelope"></i> Email Transfer</a></li>
                                       <li><a href="#"><i class="fa fa-print"></i> Print Barcodes</a></li>
                                       <li><a href="#" class="tip po" title="" data-content="<p>Are you sure?</p><a class='btn btn-danger po-delete' id='a__1741' href='#'>Yes I'm sure</a> <button class='btn po-close'>No</button>" rel="popover" data-original-title="<b>Delete Transfer</b>"><i class="fa fa-trash-o"></i> Delete Transfer</a></li>
                                    </ul>
                                 </div>
                              </div>
                           </td>
                        </tr>
                        <tr class="transfer_link" id="1741">
                           <td>26/09/2021 18:52:00</td>
                           <td>TR1738</td>
                           <td>Eurasia Supplies (2)</td>
                           <td>Shop Eurasia Supplies (3)</td>
                           <td>
                              <div class="text-right">162,710.00</div>
                           </td>
                           <td>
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
                                       <li><a href="#" data-toggle="modal" data-target="#myModal"><i class="fa fa-file-text-o"></i> Transfer Details</a></li>
                                       <li><a href="#"><i class="fa fa-edit"></i> Edit Transfer</a></li>
                                       <li><a href=#"><i class="fa fa-file-pdf-o"></i> Download as PDF</a></li>
                                       <li><a href="#" data-toggle="modal" data-target="#myModal"><i class="fa fa-envelope"></i> Email Transfer</a></li>
                                       <li><a href="#"><i class="fa fa-print"></i> Print Barcodes</a></li>
                                       <li><a href="#" class="tip po" title="" data-content="<p>Are you sure?</p><a class='btn btn-danger po-delete' id='a__1741' href='#'>Yes I'm sure</a> <button class='btn po-close'>No</button>" rel="popover" data-original-title="<b>Delete Transfer</b>"><i class="fa fa-trash-o"></i> Delete Transfer</a></li>
                                    </ul>
                                 </div>
                              </div>
                           </td>
                        </tr>
                        <tr class="transfer_link" id="1741">
                           <td>26/09/2021 18:52:00</td>
                           <td>TR1738</td>
                           <td>Eurasia Supplies (2)</td>
                           <td>Shop Eurasia Supplies (3)</td>
                           <td>
                              <div class="text-right">162,710.00</div>
                           </td>
                           <td>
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
                                       <li><a href="#" data-toggle="modal" data-target="#myModal"><i class="fa fa-file-text-o"></i> Transfer Details</a></li>
                                       <li><a href="#"><i class="fa fa-edit"></i> Edit Transfer</a></li>
                                       <li><a href=#"><i class="fa fa-file-pdf-o"></i> Download as PDF</a></li>
                                       <li><a href="#" data-toggle="modal" data-target="#myModal"><i class="fa fa-envelope"></i> Email Transfer</a></li>
                                       <li><a href="#"><i class="fa fa-print"></i> Print Barcodes</a></li>
                                       <li><a href="#" class="tip po" title="" data-content="<p>Are you sure?</p><a class='btn btn-danger po-delete' id='a__1741' href='#'>Yes I'm sure</a> <button class='btn po-close'>No</button>" rel="popover" data-original-title="<b>Delete Transfer</b>"><i class="fa fa-trash-o"></i> Delete Transfer</a></li>
                                    </ul>
                                 </div>
                              </div>
                           </td>
                        </tr>
                        <tr class="transfer_link" id="1741">
                           <td>26/09/2021 18:52:00</td>
                           <td>TR1738</td>
                           <td>Eurasia Supplies (2)</td>
                           <td>Shop Eurasia Supplies (3)</td>
                           <td>
                              <div class="text-right">162,710.00</div>
                           </td>
                           <td>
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
                                       <li><a href="#" data-toggle="modal" data-target="#myModal"><i class="fa fa-file-text-o"></i> Transfer Details</a></li>
                                       <li><a href="#"><i class="fa fa-edit"></i> Edit Transfer</a></li>
                                       <li><a href=#"><i class="fa fa-file-pdf-o"></i> Download as PDF</a></li>
                                       <li><a href="#" data-toggle="modal" data-target="#myModal"><i class="fa fa-envelope"></i> Email Transfer</a></li>
                                       <li><a href="#"><i class="fa fa-print"></i> Print Barcodes</a></li>
                                       <li><a href="#" class="tip po" title="" data-content="<p>Are you sure?</p><a class='btn btn-danger po-delete' id='a__1741' href='#'>Yes I'm sure</a> <button class='btn po-close'>No</button>" rel="popover" data-original-title="<b>Delete Transfer</b>"><i class="fa fa-trash-o"></i> Delete Transfer</a></li>
                                    </ul>
                                 </div>
                              </div>
                           </td>
                        </tr>
                        <tr class="transfer_link" id="1741">
                           <td>26/09/2021 18:52:00</td>
                           <td>TR1738</td>
                           <td>Eurasia Supplies (2)</td>
                           <td>Shop Eurasia Supplies (3)</td>
                           <td>
                              <div class="text-right">162,710.00</div>
                           </td>
                           <td>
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
                                       <li><a href="#" data-toggle="modal" data-target="#myModal"><i class="fa fa-file-text-o"></i> Transfer Details</a></li>
                                       <li><a href="#"><i class="fa fa-edit"></i> Edit Transfer</a></li>
                                       <li><a href=#"><i class="fa fa-file-pdf-o"></i> Download as PDF</a></li>
                                       <li><a href="#" data-toggle="modal" data-target="#myModal"><i class="fa fa-envelope"></i> Email Transfer</a></li>
                                       <li><a href="#"><i class="fa fa-print"></i> Print Barcodes</a></li>
                                       <li><a href="#" class="tip po" title="" data-content="<p>Are you sure?</p><a class='btn btn-danger po-delete' id='a__1741' href='#'>Yes I'm sure</a> <button class='btn po-close'>No</button>" rel="popover" data-original-title="<b>Delete Transfer</b>"><i class="fa fa-trash-o"></i> Delete Transfer</a></li>
                                    </ul>
                                 </div>
                              </div>
                           </td>
                        </tr>
                        <tr class="transfer_link" id="1741">
                           <td>26/09/2021 18:52:00</td>
                           <td>TR1738</td>
                           <td>Eurasia Supplies (2)</td>
                           <td>Shop Eurasia Supplies (3)</td>
                           <td>
                              <div class="text-right">162,710.00</div>
                           </td>
                           <td>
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
                                       <li><a href="#" data-toggle="modal" data-target="#myModal"><i class="fa fa-file-text-o"></i> Transfer Details</a></li>
                                       <li><a href="#"><i class="fa fa-edit"></i> Edit Transfer</a></li>
                                       <li><a href=#"><i class="fa fa-file-pdf-o"></i> Download as PDF</a></li>
                                       <li><a href="#" data-toggle="modal" data-target="#myModal"><i class="fa fa-envelope"></i> Email Transfer</a></li>
                                       <li><a href="#"><i class="fa fa-print"></i> Print Barcodes</a></li>
                                       <li><a href="#" class="tip po" title="" data-content="<p>Are you sure?</p><a class='btn btn-danger po-delete' id='a__1741' href='#'>Yes I'm sure</a> <button class='btn po-close'>No</button>" rel="popover" data-original-title="<b>Delete Transfer</b>"><i class="fa fa-trash-o"></i> Delete Transfer</a></li>
                                    </ul>
                                 </div>
                              </div>
                           </td>
                        </tr>
                        <tr class="transfer_link" id="1741">
                           <td>26/09/2021 18:52:00</td>
                           <td>TR1738</td>
                           <td>Eurasia Supplies (2)</td>
                           <td>Shop Eurasia Supplies (3)</td>
                           <td>
                              <div class="text-right">162,710.00</div>
                           </td>
                           <td>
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
                                       <li><a href="#" data-toggle="modal" data-target="#myModal"><i class="fa fa-file-text-o"></i> Transfer Details</a></li>
                                       <li><a href="#"><i class="fa fa-edit"></i> Edit Transfer</a></li>
                                       <li><a href=#"><i class="fa fa-file-pdf-o"></i> Download as PDF</a></li>
                                       <li><a href="#" data-toggle="modal" data-target="#myModal"><i class="fa fa-envelope"></i> Email Transfer</a></li>
                                       <li><a href="#"><i class="fa fa-print"></i> Print Barcodes</a></li>
                                       <li><a href="#" class="tip po" title="" data-content="<p>Are you sure?</p><a class='btn btn-danger po-delete' id='a__1741' href='#'>Yes I'm sure</a> <button class='btn po-close'>No</button>" rel="popover" data-original-title="<b>Delete Transfer</b>"><i class="fa fa-trash-o"></i> Delete Transfer</a></li>
                                    </ul>
                                 </div>
                              </div>
                           </td>
                        </tr>
                        <tr class="transfer_link" id="1741">
                           <td>26/09/2021 18:52:00</td>
                           <td>TR1738</td>
                           <td>Eurasia Supplies (2)</td>
                           <td>Shop Eurasia Supplies (3)</td>
                           <td>
                              <div class="text-right">162,710.00</div>
                           </td>
                           <td>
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
                                       <li><a href="#" data-toggle="modal" data-target="#myModal"><i class="fa fa-file-text-o"></i> Transfer Details</a></li>
                                       <li><a href="#"><i class="fa fa-edit"></i> Edit Transfer</a></li>
                                       <li><a href=#"><i class="fa fa-file-pdf-o"></i> Download as PDF</a></li>
                                       <li><a href="#" data-toggle="modal" data-target="#myModal"><i class="fa fa-envelope"></i> Email Transfer</a></li>
                                       <li><a href="#"><i class="fa fa-print"></i> Print Barcodes</a></li>
                                       <li><a href="#" class="tip po" title="" data-content="<p>Are you sure?</p><a class='btn btn-danger po-delete' id='a__1741' href='#'>Yes I'm sure</a> <button class='btn po-close'>No</button>" rel="popover" data-original-title="<b>Delete Transfer</b>"><i class="fa fa-trash-o"></i> Delete Transfer</a></li>
                                    </ul>
                                 </div>
                              </div>
                           </td>
                        </tr>
                        <tr class="transfer_link" id="1741">
                           <td>26/09/2021 18:52:00</td>
                           <td>TR1738</td>
                           <td>Eurasia Supplies (2)</td>
                           <td>Shop Eurasia Supplies (3)</td>
                           <td>
                              <div class="text-right">162,710.00</div>
                           </td>
                           <td>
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
                                       <li><a href="#" data-toggle="modal" data-target="#myModal"><i class="fa fa-file-text-o"></i> Transfer Details</a></li>
                                       <li><a href="#"><i class="fa fa-edit"></i> Edit Transfer</a></li>
                                       <li><a href=#"><i class="fa fa-file-pdf-o"></i> Download as PDF</a></li>
                                       <li><a href="#" data-toggle="modal" data-target="#myModal"><i class="fa fa-envelope"></i> Email Transfer</a></li>
                                       <li><a href="#"><i class="fa fa-print"></i> Print Barcodes</a></li>
                                       <li><a href="#" class="tip po" title="" data-content="<p>Are you sure?</p><a class='btn btn-danger po-delete' id='a__1741' href='#'>Yes I'm sure</a> <button class='btn po-close'>No</button>" rel="popover" data-original-title="<b>Delete Transfer</b>"><i class="fa fa-trash-o"></i> Delete Transfer</a></li>
                                    </ul>
                                 </div>
                              </div>
                           </td>
                        </tr>
                        <tr class="transfer_link" id="1741">
                           <td>26/09/2021 18:52:00</td>
                           <td>TR1738</td>
                           <td>Eurasia Supplies (2)</td>
                           <td>Shop Eurasia Supplies (3)</td>
                           <td>
                              <div class="text-right">162,710.00</div>
                           </td>
                           <td>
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
                                       <li><a href="#" data-toggle="modal" data-target="#myModal"><i class="fa fa-file-text-o"></i> Transfer Details</a></li>
                                       <li><a href="#"><i class="fa fa-edit"></i> Edit Transfer</a></li>
                                       <li><a href=#"><i class="fa fa-file-pdf-o"></i> Download as PDF</a></li>
                                       <li><a href="#" data-toggle="modal" data-target="#myModal"><i class="fa fa-envelope"></i> Email Transfer</a></li>
                                       <li><a href="#"><i class="fa fa-print"></i> Print Barcodes</a></li>
                                       <li><a href="#" class="tip po" title="" data-content="<p>Are you sure?</p><a class='btn btn-danger po-delete' id='a__1741' href='#'>Yes I'm sure</a> <button class='btn po-close'>No</button>" rel="popover" data-original-title="<b>Delete Transfer</b>"><i class="fa fa-trash-o"></i> Delete Transfer</a></li>
                                    </ul>
                                 </div>
                              </div>
                           </td>
                        </tr>
                        <tr class="transfer_link" id="1741">
                           <td>26/09/2021 18:52:00</td>
                           <td>TR1738</td>
                           <td>Eurasia Supplies (2)</td>
                           <td>Shop Eurasia Supplies (3)</td>
                           <td>
                              <div class="text-right">162,710.00</div>
                           </td>
                           <td>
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
                                       <li><a href="#" data-toggle="modal" data-target="#myModal"><i class="fa fa-file-text-o"></i> Transfer Details</a></li>
                                       <li><a href="#"><i class="fa fa-edit"></i> Edit Transfer</a></li>
                                       <li><a href=#"><i class="fa fa-file-pdf-o"></i> Download as PDF</a></li>
                                       <li><a href="#" data-toggle="modal" data-target="#myModal"><i class="fa fa-envelope"></i> Email Transfer</a></li>
                                       <li><a href="#"><i class="fa fa-print"></i> Print Barcodes</a></li>
                                       <li><a href="#" class="tip po" title="" data-content="<p>Are you sure?</p><a class='btn btn-danger po-delete' id='a__1741' href='#'>Yes I'm sure</a> <button class='btn po-close'>No</button>" rel="popover" data-original-title="<b>Delete Transfer</b>"><i class="fa fa-trash-o"></i> Delete Transfer</a></li>
                                    </ul>
                                 </div>
                              </div>
                           </td>
                        </tr>
                        <tr class="transfer_link" id="1741">
                           <td>26/09/2021 18:52:00</td>
                           <td>TR1738</td>
                           <td>Eurasia Supplies (2)</td>
                           <td>Shop Eurasia Supplies (3)</td>
                           <td>
                              <div class="text-right">162,710.00</div>
                           </td>
                           <td>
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
                                       <li><a href="#" data-toggle="modal" data-target="#myModal"><i class="fa fa-file-text-o"></i> Transfer Details</a></li>
                                       <li><a href="#"><i class="fa fa-edit"></i> Edit Transfer</a></li>
                                       <li><a href=#"><i class="fa fa-file-pdf-o"></i> Download as PDF</a></li>
                                       <li><a href="#" data-toggle="modal" data-target="#myModal"><i class="fa fa-envelope"></i> Email Transfer</a></li>
                                       <li><a href="#"><i class="fa fa-print"></i> Print Barcodes</a></li>
                                       <li><a href="#" class="tip po" title="" data-content="<p>Are you sure?</p><a class='btn btn-danger po-delete' id='a__1741' href='#'>Yes I'm sure</a> <button class='btn po-close'>No</button>" rel="popover" data-original-title="<b>Delete Transfer</b>"><i class="fa fa-trash-o"></i> Delete Transfer</a></li>
                                    </ul>
                                 </div>
                              </div>
                           </td>
                        </tr>
                        <tr class="transfer_link" id="1741">
                           <td>26/09/2021 18:52:00</td>
                           <td>TR1738</td>
                           <td>Eurasia Supplies (2)</td>
                           <td>Shop Eurasia Supplies (3)</td>
                           <td>
                              <div class="text-right">162,710.00</div>
                           </td>
                           <td>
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
                                       <li><a href="#" data-toggle="modal" data-target="#myModal"><i class="fa fa-file-text-o"></i> Transfer Details</a></li>
                                       <li><a href="#"><i class="fa fa-edit"></i> Edit Transfer</a></li>
                                       <li><a href=#"><i class="fa fa-file-pdf-o"></i> Download as PDF</a></li>
                                       <li><a href="#" data-toggle="modal" data-target="#myModal"><i class="fa fa-envelope"></i> Email Transfer</a></li>
                                       <li><a href="#"><i class="fa fa-print"></i> Print Barcodes</a></li>
                                       <li><a href="#" class="tip po" title="" data-content="<p>Are you sure?</p><a class='btn btn-danger po-delete' id='a__1741' href='#'>Yes I'm sure</a> <button class='btn po-close'>No</button>" rel="popover" data-original-title="<b>Delete Transfer</b>"><i class="fa fa-trash-o"></i> Delete Transfer</a></li>
                                    </ul>
                                 </div>
                              </div>
                           </td>
                        </tr>
                        <tr class="transfer_link" id="1741">
                           <td>26/09/2021 18:52:00</td>
                           <td>TR1738</td>
                           <td>Eurasia Supplies (2)</td>
                           <td>Shop Eurasia Supplies (3)</td>
                           <td>
                              <div class="text-right">162,710.00</div>
                           </td>
                           <td>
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
                                       <li><a href="#" data-toggle="modal" data-target="#myModal"><i class="fa fa-file-text-o"></i> Transfer Details</a></li>
                                       <li><a href="#"><i class="fa fa-edit"></i> Edit Transfer</a></li>
                                       <li><a href=#"><i class="fa fa-file-pdf-o"></i> Download as PDF</a></li>
                                       <li><a href="#" data-toggle="modal" data-target="#myModal"><i class="fa fa-envelope"></i> Email Transfer</a></li>
                                       <li><a href="#"><i class="fa fa-print"></i> Print Barcodes</a></li>
                                       <li><a href="#" class="tip po" title="" data-content="<p>Are you sure?</p><a class='btn btn-danger po-delete' id='a__1741' href='#'>Yes I'm sure</a> <button class='btn po-close'>No</button>" rel="popover" data-original-title="<b>Delete Transfer</b>"><i class="fa fa-trash-o"></i> Delete Transfer</a></li>
                                    </ul>
                                 </div>
                              </div>
                           </td>
                        </tr>
                        <tr class="transfer_link" id="1741">
                           <td>26/09/2021 18:52:00</td>
                           <td>TR1738</td>
                           <td>Eurasia Supplies (2)</td>
                           <td>Shop Eurasia Supplies (3)</td>
                           <td>
                              <div class="text-right">162,710.00</div>
                           </td>
                           <td>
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
                                       <li><a href="#" data-toggle="modal" data-target="#myModal"><i class="fa fa-file-text-o"></i> Transfer Details</a></li>
                                       <li><a href="#"><i class="fa fa-edit"></i> Edit Transfer</a></li>
                                       <li><a href=#"><i class="fa fa-file-pdf-o"></i> Download as PDF</a></li>
                                       <li><a href="#" data-toggle="modal" data-target="#myModal"><i class="fa fa-envelope"></i> Email Transfer</a></li>
                                       <li><a href="#"><i class="fa fa-print"></i> Print Barcodes</a></li>
                                       <li><a href="#" class="tip po" title="" data-content="<p>Are you sure?</p><a class='btn btn-danger po-delete' id='a__1741' href='#'>Yes I'm sure</a> <button class='btn po-close'>No</button>" rel="popover" data-original-title="<b>Delete Transfer</b>"><i class="fa fa-trash-o"></i> Delete Transfer</a></li>
                                    </ul>
                                 </div>
                              </div>
                           </td>
                        </tr>
                        <tr class="transfer_link" id="1741">
                           <td>26/09/2021 18:52:00</td>
                           <td>TR1738</td>
                           <td>Eurasia Supplies (2)</td>
                           <td>Shop Eurasia Supplies (3)</td>
                           <td>
                              <div class="text-right">162,710.00</div>
                           </td>
                           <td>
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
                                       <li><a href="#" data-toggle="modal" data-target="#myModal"><i class="fa fa-file-text-o"></i> Transfer Details</a></li>
                                       <li><a href="#"><i class="fa fa-edit"></i> Edit Transfer</a></li>
                                       <li><a href=#"><i class="fa fa-file-pdf-o"></i> Download as PDF</a></li>
                                       <li><a href="#" data-toggle="modal" data-target="#myModal"><i class="fa fa-envelope"></i> Email Transfer</a></li>
                                       <li><a href="#"><i class="fa fa-print"></i> Print Barcodes</a></li>
                                       <li><a href="#" class="tip po" title="" data-content="<p>Are you sure?</p><a class='btn btn-danger po-delete' id='a__1741' href='#'>Yes I'm sure</a> <button class='btn po-close'>No</button>" rel="popover" data-original-title="<b>Delete Transfer</b>"><i class="fa fa-trash-o"></i> Delete Transfer</a></li>
                                    </ul>
                                 </div>
                              </div>
                           </td>
                        </tr>
                        <tr class="transfer_link" id="1741">
                           <td>26/09/2021 18:52:00</td>
                           <td>TR1738</td>
                           <td>Eurasia Supplies (2)</td>
                           <td>Shop Eurasia Supplies (3)</td>
                           <td>
                              <div class="text-right">162,710.00</div>
                           </td>
                           <td>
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
                                       <li><a href="#" data-toggle="modal" data-target="#myModal"><i class="fa fa-file-text-o"></i> Transfer Details</a></li>
                                       <li><a href="#"><i class="fa fa-edit"></i> Edit Transfer</a></li>
                                       <li><a href=#"><i class="fa fa-file-pdf-o"></i> Download as PDF</a></li>
                                       <li><a href="#" data-toggle="modal" data-target="#myModal"><i class="fa fa-envelope"></i> Email Transfer</a></li>
                                       <li><a href="#"><i class="fa fa-print"></i> Print Barcodes</a></li>
                                       <li><a href="#" class="tip po" title="" data-content="<p>Are you sure?</p><a class='btn btn-danger po-delete' id='a__1741' href='#'>Yes I'm sure</a> <button class='btn po-close'>No</button>" rel="popover" data-original-title="<b>Delete Transfer</b>"><i class="fa fa-trash-o"></i> Delete Transfer</a></li>
                                    </ul>
                                 </div>
                              </div>
                           </td>
                        </tr>
                        <tr class="transfer_link" id="1741">
                           <td>26/09/2021 18:52:00</td>
                           <td>TR1738</td>
                           <td>Eurasia Supplies (2)</td>
                           <td>Shop Eurasia Supplies (3)</td>
                           <td>
                              <div class="text-right">162,710.00</div>
                           </td>
                           <td>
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
                                       <li><a href="#" data-toggle="modal" data-target="#myModal"><i class="fa fa-file-text-o"></i> Transfer Details</a></li>
                                       <li><a href="#"><i class="fa fa-edit"></i> Edit Transfer</a></li>
                                       <li><a href=#"><i class="fa fa-file-pdf-o"></i> Download as PDF</a></li>
                                       <li><a href="#" data-toggle="modal" data-target="#myModal"><i class="fa fa-envelope"></i> Email Transfer</a></li>
                                       <li><a href="#"><i class="fa fa-print"></i> Print Barcodes</a></li>
                                       <li><a href="#" class="tip po" title="" data-content="<p>Are you sure?</p><a class='btn btn-danger po-delete' id='a__1741' href='#'>Yes I'm sure</a> <button class='btn po-close'>No</button>" rel="popover" data-original-title="<b>Delete Transfer</b>"><i class="fa fa-trash-o"></i> Delete Transfer</a></li>
                                    </ul>
                                 </div>
                              </div>
                           </td>
                        </tr>
                        <tr class="transfer_link" id="1741">
                           <td>26/09/2021 18:52:00</td>
                           <td>TR1738</td>
                           <td>Eurasia Supplies (2)</td>
                           <td>Shop Eurasia Supplies (3)</td>
                           <td>
                              <div class="text-right">162,710.00</div>
                           </td>
                           <td>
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
                                       <li><a href="#" data-toggle="modal" data-target="#myModal"><i class="fa fa-file-text-o"></i> Transfer Details</a></li>
                                       <li><a href="#"><i class="fa fa-edit"></i> Edit Transfer</a></li>
                                       <li><a href=#"><i class="fa fa-file-pdf-o"></i> Download as PDF</a></li>
                                       <li><a href="#" data-toggle="modal" data-target="#myModal"><i class="fa fa-envelope"></i> Email Transfer</a></li>
                                       <li><a href="#"><i class="fa fa-print"></i> Print Barcodes</a></li>
                                       <li><a href="#" class="tip po" title="" data-content="<p>Are you sure?</p><a class='btn btn-danger po-delete' id='a__1741' href='#'>Yes I'm sure</a> <button class='btn po-close'>No</button>" rel="popover" data-original-title="<b>Delete Transfer</b>"><i class="fa fa-trash-o"></i> Delete Transfer</a></li>
                                    </ul>
                                 </div>
                              </div>
                           </td>
                        </tr>
                        <tr class="transfer_link" id="1741">
                           <td>26/09/2021 18:52:00</td>
                           <td>TR1738</td>
                           <td>Eurasia Supplies (2)</td>
                           <td>Shop Eurasia Supplies (3)</td>
                           <td>
                              <div class="text-right">162,710.00</div>
                           </td>
                           <td>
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
                                       <li><a href="#" data-toggle="modal" data-target="#myModal"><i class="fa fa-file-text-o"></i> Transfer Details</a></li>
                                       <li><a href="#"><i class="fa fa-edit"></i> Edit Transfer</a></li>
                                       <li><a href=#"><i class="fa fa-file-pdf-o"></i> Download as PDF</a></li>
                                       <li><a href="#" data-toggle="modal" data-target="#myModal"><i class="fa fa-envelope"></i> Email Transfer</a></li>
                                       <li><a href="#"><i class="fa fa-print"></i> Print Barcodes</a></li>
                                       <li><a href="#" class="tip po" title="" data-content="<p>Are you sure?</p><a class='btn btn-danger po-delete' id='a__1741' href='#'>Yes I'm sure</a> <button class='btn po-close'>No</button>" rel="popover" data-original-title="<b>Delete Transfer</b>"><i class="fa fa-trash-o"></i> Delete Transfer</a></li>
                                    </ul>
                                 </div>
                              </div>
                           </td>
                        </tr>
                        <tr class="transfer_link" id="1741">
                           <td>26/09/2021 18:52:00</td>
                           <td>TR1738</td>
                           <td>Eurasia Supplies (2)</td>
                           <td>Shop Eurasia Supplies (3)</td>
                           <td>
                              <div class="text-right">162,710.00</div>
                           </td>
                           <td>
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
                                       <li><a href="#" data-toggle="modal" data-target="#myModal"><i class="fa fa-file-text-o"></i> Transfer Details</a></li>
                                       <li><a href="#"><i class="fa fa-edit"></i> Edit Transfer</a></li>
                                       <li><a href=#"><i class="fa fa-file-pdf-o"></i> Download as PDF</a></li>
                                       <li><a href="#" data-toggle="modal" data-target="#myModal"><i class="fa fa-envelope"></i> Email Transfer</a></li>
                                       <li><a href="#"><i class="fa fa-print"></i> Print Barcodes</a></li>
                                       <li><a href="#" class="tip po" title="" data-content="<p>Are you sure?</p><a class='btn btn-danger po-delete' id='a__1741' href='#'>Yes I'm sure</a> <button class='btn po-close'>No</button>" rel="popover" data-original-title="<b>Delete Transfer</b>"><i class="fa fa-trash-o"></i> Delete Transfer</a></li>
                                    </ul>
                                 </div>
                              </div>
                           </td>
                        </tr>
                        <tr class="transfer_link" id="1741">
                           <td>26/09/2021 18:52:00</td>
                           <td>TR1738</td>
                           <td>Eurasia Supplies (2)</td>
                           <td>Shop Eurasia Supplies (3)</td>
                           <td>
                              <div class="text-right">162,710.00</div>
                           </td>
                           <td>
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
                                       <li><a href="#" data-toggle="modal" data-target="#myModal"><i class="fa fa-file-text-o"></i> Transfer Details</a></li>
                                       <li><a href="#"><i class="fa fa-edit"></i> Edit Transfer</a></li>
                                       <li><a href=#"><i class="fa fa-file-pdf-o"></i> Download as PDF</a></li>
                                       <li><a href="#" data-toggle="modal" data-target="#myModal"><i class="fa fa-envelope"></i> Email Transfer</a></li>
                                       <li><a href="#"><i class="fa fa-print"></i> Print Barcodes</a></li>
                                       <li><a href="#" class="tip po" title="" data-content="<p>Are you sure?</p><a class='btn btn-danger po-delete' id='a__1741' href='#'>Yes I'm sure</a> <button class='btn po-close'>No</button>" rel="popover" data-original-title="<b>Delete Transfer</b>"><i class="fa fa-trash-o"></i> Delete Transfer</a></li>
                                    </ul>
                                 </div>
                              </div>
                           </td>
                        </tr>
                        <tr class="transfer_link" id="1741">
                           <td>26/09/2021 18:52:00</td>
                           <td>TR1738</td>
                           <td>Eurasia Supplies (2)</td>
                           <td>Shop Eurasia Supplies (3)</td>
                           <td>
                              <div class="text-right">162,710.00</div>
                           </td>
                           <td>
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
                                       <li><a href="#" data-toggle="modal" data-target="#myModal"><i class="fa fa-file-text-o"></i> Transfer Details</a></li>
                                       <li><a href="#"><i class="fa fa-edit"></i> Edit Transfer</a></li>
                                       <li><a href=#"><i class="fa fa-file-pdf-o"></i> Download as PDF</a></li>
                                       <li><a href="#" data-toggle="modal" data-target="#myModal"><i class="fa fa-envelope"></i> Email Transfer</a></li>
                                       <li><a href="#"><i class="fa fa-print"></i> Print Barcodes</a></li>
                                       <li><a href="#" class="tip po" title="" data-content="<p>Are you sure?</p><a class='btn btn-danger po-delete' id='a__1741' href='#'>Yes I'm sure</a> <button class='btn po-close'>No</button>" rel="popover" data-original-title="<b>Delete Transfer</b>"><i class="fa fa-trash-o"></i> Delete Transfer</a></li>
                                    </ul>
                                 </div>
                              </div>
                           </td>
                        </tr>
                        <tr class="transfer_link" id="1741">
                           <td>26/09/2021 18:52:00</td>
                           <td>TR1738</td>
                           <td>Eurasia Supplies (2)</td>
                           <td>Shop Eurasia Supplies (3)</td>
                           <td>
                              <div class="text-right">162,710.00</div>
                           </td>
                           <td>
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
                                       <li><a href="#" data-toggle="modal" data-target="#myModal"><i class="fa fa-file-text-o"></i> Transfer Details</a></li>
                                       <li><a href="#"><i class="fa fa-edit"></i> Edit Transfer</a></li>
                                       <li><a href=#"><i class="fa fa-file-pdf-o"></i> Download as PDF</a></li>
                                       <li><a href="#" data-toggle="modal" data-target="#myModal"><i class="fa fa-envelope"></i> Email Transfer</a></li>
                                       <li><a href="#"><i class="fa fa-print"></i> Print Barcodes</a></li>
                                       <li><a href="#" class="tip po" title="" data-content="<p>Are you sure?</p><a class='btn btn-danger po-delete' id='a__1741' href='#'>Yes I'm sure</a> <button class='btn po-close'>No</button>" rel="popover" data-original-title="<b>Delete Transfer</b>"><i class="fa fa-trash-o"></i> Delete Transfer</a></li>
                                    </ul>
                                 </div>
                              </div>
                           </td>
                        </tr>
                        <tr class="transfer_link" id="1741">
                           <td>26/09/2021 18:52:00</td>
                           <td>TR1738</td>
                           <td>Eurasia Supplies (2)</td>
                           <td>Shop Eurasia Supplies (3)</td>
                           <td>
                              <div class="text-right">162,710.00</div>
                           </td>
                           <td>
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
                                       <li><a href="#" data-toggle="modal" data-target="#myModal"><i class="fa fa-file-text-o"></i> Transfer Details</a></li>
                                       <li><a href="#"><i class="fa fa-edit"></i> Edit Transfer</a></li>
                                       <li><a href=#"><i class="fa fa-file-pdf-o"></i> Download as PDF</a></li>
                                       <li><a href="#" data-toggle="modal" data-target="#myModal"><i class="fa fa-envelope"></i> Email Transfer</a></li>
                                       <li><a href="#"><i class="fa fa-print"></i> Print Barcodes</a></li>
                                       <li><a href="#" class="tip po" title="" data-content="<p>Are you sure?</p><a class='btn btn-danger po-delete' id='a__1741' href='#'>Yes I'm sure</a> <button class='btn po-close'>No</button>" rel="popover" data-original-title="<b>Delete Transfer</b>"><i class="fa fa-trash-o"></i> Delete Transfer</a></li>
                                    </ul>
                                 </div>
                              </div>
                           </td>
                        </tr>
                        <tr class="transfer_link" id="1741">
                           <td>26/09/2021 18:52:00</td>
                           <td>TR1738</td>
                           <td>Eurasia Supplies (2)</td>
                           <td>Shop Eurasia Supplies (3)</td>
                           <td>
                              <div class="text-right">162,710.00</div>
                           </td>
                           <td>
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
                                       <li><a href="#" data-toggle="modal" data-target="#myModal"><i class="fa fa-file-text-o"></i> Transfer Details</a></li>
                                       <li><a href="#"><i class="fa fa-edit"></i> Edit Transfer</a></li>
                                       <li><a href=#"><i class="fa fa-file-pdf-o"></i> Download as PDF</a></li>
                                       <li><a href="#" data-toggle="modal" data-target="#myModal"><i class="fa fa-envelope"></i> Email Transfer</a></li>
                                       <li><a href="#"><i class="fa fa-print"></i> Print Barcodes</a></li>
                                       <li><a href="#" class="tip po" title="" data-content="<p>Are you sure?</p><a class='btn btn-danger po-delete' id='a__1741' href='#'>Yes I'm sure</a> <button class='btn po-close'>No</button>" rel="popover" data-original-title="<b>Delete Transfer</b>"><i class="fa fa-trash-o"></i> Delete Transfer</a></li>
                                    </ul>
                                 </div>
                              </div>
                           </td>
                        </tr>
                        <tr class="transfer_link" id="1741">
                           <td>26/09/2021 18:52:00</td>
                           <td>TR1738</td>
                           <td>Eurasia Supplies (2)</td>
                           <td>Shop Eurasia Supplies (3)</td>
                           <td>
                              <div class="text-right">162,710.00</div>
                           </td>
                           <td>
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
                                       <li><a href="#" data-toggle="modal" data-target="#myModal"><i class="fa fa-file-text-o"></i> Transfer Details</a></li>
                                       <li><a href="#"><i class="fa fa-edit"></i> Edit Transfer</a></li>
                                       <li><a href=#"><i class="fa fa-file-pdf-o"></i> Download as PDF</a></li>
                                       <li><a href="#" data-toggle="modal" data-target="#myModal"><i class="fa fa-envelope"></i> Email Transfer</a></li>
                                       <li><a href="#"><i class="fa fa-print"></i> Print Barcodes</a></li>
                                       <li><a href="#" class="tip po" title="" data-content="<p>Are you sure?</p><a class='btn btn-danger po-delete' id='a__1741' href='#'>Yes I'm sure</a> <button class='btn po-close'>No</button>" rel="popover" data-original-title="<b>Delete Transfer</b>"><i class="fa fa-trash-o"></i> Delete Transfer</a></li>
                                    </ul>
                                 </div>
                              </div>
                           </td>
                        </tr>
                        <tr class="transfer_link" id="1741">
                           <td>26/09/2021 18:52:00</td>
                           <td>TR1738</td>
                           <td>Eurasia Supplies (2)</td>
                           <td>Shop Eurasia Supplies (3)</td>
                           <td>
                              <div class="text-right">162,710.00</div>
                           </td>
                           <td>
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
                                       <li><a href="#" data-toggle="modal" data-target="#myModal"><i class="fa fa-file-text-o"></i> Transfer Details</a></li>
                                       <li><a href="#"><i class="fa fa-edit"></i> Edit Transfer</a></li>
                                       <li><a href=#"><i class="fa fa-file-pdf-o"></i> Download as PDF</a></li>
                                       <li><a href="#" data-toggle="modal" data-target="#myModal"><i class="fa fa-envelope"></i> Email Transfer</a></li>
                                       <li><a href="#"><i class="fa fa-print"></i> Print Barcodes</a></li>
                                       <li><a href="#" class="tip po" title="" data-content="<p>Are you sure?</p><a class='btn btn-danger po-delete' id='a__1741' href='#'>Yes I'm sure</a> <button class='btn po-close'>No</button>" rel="popover" data-original-title="<b>Delete Transfer</b>"><i class="fa fa-trash-o"></i> Delete Transfer</a></li>
                                    </ul>
                                 </div>
                              </div>
                           </td>
                        </tr>
                        <tr class="transfer_link" id="1741">
                           <td>26/09/2021 18:52:00</td>
                           <td>TR1738</td>
                           <td>Eurasia Supplies (2)</td>
                           <td>Shop Eurasia Supplies (3)</td>
                           <td>
                              <div class="text-right">162,710.00</div>
                           </td>
                           <td>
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
                                       <li><a href="#" data-toggle="modal" data-target="#myModal"><i class="fa fa-file-text-o"></i> Transfer Details</a></li>
                                       <li><a href="#"><i class="fa fa-edit"></i> Edit Transfer</a></li>
                                       <li><a href=#"><i class="fa fa-file-pdf-o"></i> Download as PDF</a></li>
                                       <li><a href="#" data-toggle="modal" data-target="#myModal"><i class="fa fa-envelope"></i> Email Transfer</a></li>
                                       <li><a href="#"><i class="fa fa-print"></i> Print Barcodes</a></li>
                                       <li><a href="#" class="tip po" title="" data-content="<p>Are you sure?</p><a class='btn btn-danger po-delete' id='a__1741' href='#'>Yes I'm sure</a> <button class='btn po-close'>No</button>" rel="popover" data-original-title="<b>Delete Transfer</b>"><i class="fa fa-trash-o"></i> Delete Transfer</a></li>
                                    </ul>
                                 </div>
                              </div>
                           </td>
                        </tr>
                        <tr class="transfer_link" id="1741">
                           <td>26/09/2021 18:52:00</td>
                           <td>TR1738</td>
                           <td>Eurasia Supplies (2)</td>
                           <td>Shop Eurasia Supplies (3)</td>
                           <td>
                              <div class="text-right">162,710.00</div>
                           </td>
                           <td>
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
                                       <li><a href="#" data-toggle="modal" data-target="#myModal"><i class="fa fa-file-text-o"></i> Transfer Details</a></li>
                                       <li><a href="#"><i class="fa fa-edit"></i> Edit Transfer</a></li>
                                       <li><a href=#"><i class="fa fa-file-pdf-o"></i> Download as PDF</a></li>
                                       <li><a href="#" data-toggle="modal" data-target="#myModal"><i class="fa fa-envelope"></i> Email Transfer</a></li>
                                       <li><a href="#"><i class="fa fa-print"></i> Print Barcodes</a></li>
                                       <li><a href="#" class="tip po" title="" data-content="<p>Are you sure?</p><a class='btn btn-danger po-delete' id='a__1741' href='#'>Yes I'm sure</a> <button class='btn po-close'>No</button>" rel="popover" data-original-title="<b>Delete Transfer</b>"><i class="fa fa-trash-o"></i> Delete Transfer</a></li>
                                    </ul>
                                 </div>
                              </div>
                           </td>
                        </tr>
                        <tr class="transfer_link" id="1741">
                           <td>26/09/2021 18:52:00</td>
                           <td>TR1738</td>
                           <td>Eurasia Supplies (2)</td>
                           <td>Shop Eurasia Supplies (3)</td>
                           <td>
                              <div class="text-right">162,710.00</div>
                           </td>
                           <td>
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
                                       <li><a href="#" data-toggle="modal" data-target="#myModal"><i class="fa fa-file-text-o"></i> Transfer Details</a></li>
                                       <li><a href="#"><i class="fa fa-edit"></i> Edit Transfer</a></li>
                                       <li><a href=#"><i class="fa fa-file-pdf-o"></i> Download as PDF</a></li>
                                       <li><a href="#" data-toggle="modal" data-target="#myModal"><i class="fa fa-envelope"></i> Email Transfer</a></li>
                                       <li><a href="#"><i class="fa fa-print"></i> Print Barcodes</a></li>
                                       <li><a href="#" class="tip po" title="" data-content="<p>Are you sure?</p><a class='btn btn-danger po-delete' id='a__1741' href='#'>Yes I'm sure</a> <button class='btn po-close'>No</button>" rel="popover" data-original-title="<b>Delete Transfer</b>"><i class="fa fa-trash-o"></i> Delete Transfer</a></li>
                                    </ul>
                                 </div>
                              </div>
                           </td>
                        </tr>
                        <tr class="transfer_link" id="1741">
                           <td>26/09/2021 18:52:00</td>
                           <td>TR1738</td>
                           <td>Eurasia Supplies (2)</td>
                           <td>Shop Eurasia Supplies (3)</td>
                           <td>
                              <div class="text-right">162,710.00</div>
                           </td>
                           <td>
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
                                       <li><a href="#" data-toggle="modal" data-target="#myModal"><i class="fa fa-file-text-o"></i> Transfer Details</a></li>
                                       <li><a href="#"><i class="fa fa-edit"></i> Edit Transfer</a></li>
                                       <li><a href=#"><i class="fa fa-file-pdf-o"></i> Download as PDF</a></li>
                                       <li><a href="#" data-toggle="modal" data-target="#myModal"><i class="fa fa-envelope"></i> Email Transfer</a></li>
                                       <li><a href="#"><i class="fa fa-print"></i> Print Barcodes</a></li>
                                       <li><a href="#" class="tip po" title="" data-content="<p>Are you sure?</p><a class='btn btn-danger po-delete' id='a__1741' href='#'>Yes I'm sure</a> <button class='btn po-close'>No</button>" rel="popover" data-original-title="<b>Delete Transfer</b>"><i class="fa fa-trash-o"></i> Delete Transfer</a></li>
                                    </ul>
                                 </div>
                              </div>
                           </td>
                        </tr>
                        <tr class="transfer_link" id="1741">
                           <td>26/09/2021 18:52:00</td>
                           <td>TR1738</td>
                           <td>Eurasia Supplies (2)</td>
                           <td>Shop Eurasia Supplies (3)</td>
                           <td>
                              <div class="text-right">162,710.00</div>
                           </td>
                           <td>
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
                                       <li><a href="#" data-toggle="modal" data-target="#myModal"><i class="fa fa-file-text-o"></i> Transfer Details</a></li>
                                       <li><a href="#"><i class="fa fa-edit"></i> Edit Transfer</a></li>
                                       <li><a href=#"><i class="fa fa-file-pdf-o"></i> Download as PDF</a></li>
                                       <li><a href="#" data-toggle="modal" data-target="#myModal"><i class="fa fa-envelope"></i> Email Transfer</a></li>
                                       <li><a href="#"><i class="fa fa-print"></i> Print Barcodes</a></li>
                                       <li><a href="#" class="tip po" title="" data-content="<p>Are you sure?</p><a class='btn btn-danger po-delete' id='a__1741' href='#'>Yes I'm sure</a> <button class='btn po-close'>No</button>" rel="popover" data-original-title="<b>Delete Transfer</b>"><i class="fa fa-trash-o"></i> Delete Transfer</a></li>
                                    </ul>
                                 </div>
                              </div>
                           </td>
                        </tr>
                        <tr class="transfer_link" id="1741">
                           <td>26/09/2021 18:52:00</td>
                           <td>TR1738</td>
                           <td>Eurasia Supplies (2)</td>
                           <td>Shop Eurasia Supplies (3)</td>
                           <td>
                              <div class="text-right">162,710.00</div>
                           </td>
                           <td>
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
                                       <li><a href="#" data-toggle="modal" data-target="#myModal"><i class="fa fa-file-text-o"></i> Transfer Details</a></li>
                                       <li><a href="#"><i class="fa fa-edit"></i> Edit Transfer</a></li>
                                       <li><a href=#"><i class="fa fa-file-pdf-o"></i> Download as PDF</a></li>
                                       <li><a href="#" data-toggle="modal" data-target="#myModal"><i class="fa fa-envelope"></i> Email Transfer</a></li>
                                       <li><a href="#"><i class="fa fa-print"></i> Print Barcodes</a></li>
                                       <li><a href="#" class="tip po" title="" data-content="<p>Are you sure?</p><a class='btn btn-danger po-delete' id='a__1741' href='#'>Yes I'm sure</a> <button class='btn po-close'>No</button>" rel="popover" data-original-title="<b>Delete Transfer</b>"><i class="fa fa-trash-o"></i> Delete Transfer</a></li>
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