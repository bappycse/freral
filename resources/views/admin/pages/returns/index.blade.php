@extends('admin.layouts.master')
@section('title')
Product List
@endsection
@section('content')
<div class="row">
    <div class="col-sm-12 col-md-12">
        <ul class="breadcrumb">
            <li><a href="#">Home</a></li>
            <li class="active">List Returns</li>
            <li class="right_log hidden-xs">
                Your IP Address ::1 <span class="hidden-sm">( Last login at: 04/11/2021 15:11  )</span>                            
            </li>
        </ul>
    </div>
 </div>

 <div class="box">
    <div class="box-header">
       <h2 class="blue"><i class="fa-fw fa fa-random"></i>Returns (All Warehouses)        </h2>
       <div class="box-icon">
          <ul class="btn-tasks">
             <li class="dropdown">
                <a data-toggle="dropdown" class="dropdown-toggle" href="#">
                <i class="icon fa fa-tasks tip" data-placement="left" title="" data-original-title="Actions"></i>
                </a>
                <ul class="dropdown-menu pull-right tasks-menus" role="menu" aria-labelledby="dLabel">
                   <li>
                      <a href="http://localhost/azanwholesale/admin/returns/add">
                      <i class="fa fa-plus-circle"></i> Add Return                            </a>
                   </li>
                   <!-- <li>
                      <a href="#" id="excel" data-action="export_excel">
                          <i class="fa fa-file-excel-o"></i> Export to Excel file                            </a>
                      </li>
                      <li class="divider"></li>
                      <li>
                      <a href="#" class="bpo" title="<b>Delete Returns</b>" data-content="<p>Are you sure?</p><button type='button' class='btn btn-danger' id='delete' data-action='delete'>Yes I'm sure</a> <button class='btn bpo-close'>No</button>" data-html="true" data-placement="left">
                          <i class="fa fa-trash-o"></i> Delete Returns                            </a>
                      </li> -->
                </ul>
             </li>
             <li class="dropdown">
                <a data-toggle="dropdown" class="dropdown-toggle" href="#"><i class="icon fa fa-building-o tip" data-placement="left" title="" data-original-title="Warehouses"></i></a>
                <ul class="dropdown-menu pull-right tasks-menus" role="menu" aria-labelledby="dLabel">
                   <li><a href="http://localhost/azanwholesale/admin/returns"><i class="fa fa-building-o"></i> All Warehouses</a></li>
                   <li class="divider"></li>
                   <li><a href="http://localhost/azanwholesale/admin/returns/6"><i class="fa fa-building"></i>Azan Wholesale</a></li>
                   <li><a href="http://localhost/azanwholesale/admin/returns/7"><i class="fa fa-building"></i>Eurasia Supplies</a></li>
                   <li><a href="http://localhost/azanwholesale/admin/returns/8"><i class="fa fa-building"></i>Shop Eurasia Supplies</a></li>
                   <li><a href="http://localhost/azanwholesale/admin/returns/9"><i class="fa fa-building"></i>Eurasia SKS Shop</a></li>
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
                <div id="REData_wrapper" class="dataTables_wrapper form-inline" role="grid">
                   <div class="row">
                     
                   <table id="example" class="table table-bordered table-hover table-striped dataTable" aria-describedby="REData_info">
                      <thead>
                         <tr role="row">
                            <th style="min-width: 30px; width: 12px; text-align: center;" class="sorting_disabled" role="columnheader" rowspan="1" colspan="1" aria-label="
                               ">
                               <div class="icheckbox_square-blue" aria-checked="false" aria-disabled="false" style="position: relative;"><input class="checkbox checkft input-xs" type="checkbox" name="check" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"><ins class="iCheck-helper" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"></ins></div>
                            </th>
                            <th class="sorting_desc" role="columnheader" tabindex="0" aria-controls="REData" rowspan="1" colspan="1" aria-label="Date: activate to sort column ascending" style="width: 116px;">Date</th>
                            <th class="sorting_desc" role="columnheader" tabindex="0" aria-controls="REData" rowspan="1" colspan="1" aria-label="Reference No: activate to sort column ascending" style="width: 276px;">Reference No</th>
                            <th class="sorting" role="columnheader" tabindex="0" aria-controls="REData" rowspan="1" colspan="1" aria-label="Biller: activate to sort column ascending" style="width: 128px;">Biller</th>
                            <th class="sorting" role="columnheader" tabindex="0" aria-controls="REData" rowspan="1" colspan="1" aria-label="Customer: activate to sort column ascending" style="width: 204px;">Customer</th>
                            <th class="sorting" role="columnheader" tabindex="0" aria-controls="REData" rowspan="1" colspan="1" aria-label="Grand Total: activate to sort column ascending" style="width: 240px;">Grand Total</th>
                            <th style="min-width: 30px; width: 12px; text-align: center;" class="sorting_disabled" role="columnheader" rowspan="1" colspan="1" aria-label=""><i class="fa fa-chain"></i></th>
                            <th style="width: 62px; text-align: center;" class="sorting_disabled" role="columnheader" rowspan="1" colspan="1" aria-label="Actions">Actions</th>
                         </tr>
                      </thead>
                      <tfoot class="dtFilter">
                         <tr class="active">
                            <th style="min-width:30px; width: 30px; text-align: center;" rowspan="1" colspan="1">
                               <div class="icheckbox_square-blue" aria-checked="false" aria-disabled="false" style="position: relative;"><input class="checkbox checkft input-xs" type="checkbox" name="check" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"><ins class="iCheck-helper" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"></ins></div>
                            </th>
                            <th rowspan="1" colspan="1">
                               <div id="dtFilter-filter-wrapper--REData-1" class="dtFilter-filter-wrapper"><input type="text" id="dtFilter-filter--REData-1" class="dtFilter-filter input-xs" onmousedown="dtFilter.stopPropagation(event);" onclick="dtFilter.stopPropagation(event);" placeholder="[Date (yyyy-mm-dd)]" filter_match_mode="contains" onkeyup="dtFilter.textKeyUP('-REData', '1');"><button type="button" id="dtFilter-filter--REData-1-reset" onmousedown="dtFilter.stopPropagation(event);" onclick="dtFilter.stopPropagation(event);dtFilter.textKeyUP('-REData', '1', 'clear'); return false;" class="dtFilter-filter-reset-button">x</button></div>
                            </th>
                            <th rowspan="1" colspan="1">
                               <div id="dtFilter-filter-wrapper--REData-2" class="dtFilter-filter-wrapper"><input type="text" id="dtFilter-filter--REData-2" class="dtFilter-filter input-xs" onmousedown="dtFilter.stopPropagation(event);" onclick="dtFilter.stopPropagation(event);" placeholder="[Reference No]" filter_match_mode="contains" onkeyup="dtFilter.textKeyUP('-REData', '2');"><button type="button" id="dtFilter-filter--REData-2-reset" onmousedown="dtFilter.stopPropagation(event);" onclick="dtFilter.stopPropagation(event);dtFilter.textKeyUP('-REData', '2', 'clear'); return false;" class="dtFilter-filter-reset-button">x</button></div>
                            </th>
                            <th rowspan="1" colspan="1">
                               <div id="dtFilter-filter-wrapper--REData-3" class="dtFilter-filter-wrapper"><input type="text" id="dtFilter-filter--REData-3" class="dtFilter-filter input-xs" onmousedown="dtFilter.stopPropagation(event);" onclick="dtFilter.stopPropagation(event);" placeholder="[Biller]" filter_match_mode="contains" onkeyup="dtFilter.textKeyUP('-REData', '3');"><button type="button" id="dtFilter-filter--REData-3-reset" onmousedown="dtFilter.stopPropagation(event);" onclick="dtFilter.stopPropagation(event);dtFilter.textKeyUP('-REData', '3', 'clear'); return false;" class="dtFilter-filter-reset-button">x</button></div>
                            </th>
                            <th rowspan="1" colspan="1">
                               <div id="dtFilter-filter-wrapper--REData-4" class="dtFilter-filter-wrapper"><input type="text" id="dtFilter-filter--REData-4" class="dtFilter-filter input-xs" onmousedown="dtFilter.stopPropagation(event);" onclick="dtFilter.stopPropagation(event);" placeholder="[Customer]" filter_match_mode="contains" onkeyup="dtFilter.textKeyUP('-REData', '4');"><button type="button" id="dtFilter-filter--REData-4-reset" onmousedown="dtFilter.stopPropagation(event);" onclick="dtFilter.stopPropagation(event);dtFilter.textKeyUP('-REData', '4', 'clear'); return false;" class="dtFilter-filter-reset-button">x</button></div>
                            </th>
                            <th rowspan="1" colspan="1">
                               <div class="text-right">66,162.00</div>
                            </th>
                            <th style="min-width:30px; width: 30px; text-align: center;" rowspan="1" colspan="1"><i class="fa fa-chain"></i></th>
                            <th style="width:80px; text-align:center;" rowspan="1" colspan="1">Actions</th>
                         </tr>
                      </tfoot>
                      <tbody role="alert" aria-live="polite" aria-relevant="all">
                         <tr class="oreturn_link" id="246">
                            <td class="">
                               <div class="text-center">
                                  <div class="icheckbox_square-blue" aria-checked="false" aria-disabled="false" style="position: relative;"><input class="checkbox multi-select input-xs" type="checkbox" name="val[]" value="246" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"><ins class="iCheck-helper" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"></ins></div>
                               </div>
                            </td>
                            <td class=" sorting_1">24/09/2021 04:15:00</td>
                            <td class=" sorting_2">SR0244</td>
                            <td class="">Nazmul Hasan- ES</td>
                            <td class="">Retail Customer</td>
                            <td class="">
                               <div class="text-right">550.00</div>
                            </td>
                            <td class=""></td>
                            <td class="">
                               <div class="text-center"><a href="http://localhost/azanwholesale/admin/returns/edit/246" class="tip" title="" data-original-title="Edit Return"><i class="fa fa-edit"></i></a> <a href="#" class="tip po" title="" data-content="<p>Are you sure?</p><a class='btn btn-danger po-delete' href='http://localhost/azanwholesale/admin/returns/delete/246'>Yes I'm sure</a> <button class='btn po-close'>No</button>" rel="popover" data-original-title="<b>Delete Return</b>"><i class="fa fa-trash-o"></i></a></div>
                            </td>
                         </tr>
                         <tr class="oreturn_link" id="243">
                            <td class="">
                               <div class="text-center">
                                  <div class="icheckbox_square-blue" aria-checked="false" aria-disabled="false" style="position: relative;"><input class="checkbox multi-select input-xs" type="checkbox" name="val[]" value="243" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"><ins class="iCheck-helper" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"></ins></div>
                               </div>
                            </td>
                            <td class=" sorting_1">18/09/2021 02:20:00</td>
                            <td class=" sorting_2">SR0241</td>
                            <td class="">Nazmul Hasan- ES</td>
                            <td class="">Retail Customer</td>
                            <td class="">
                               <div class="text-right">390.00</div>
                            </td>
                            <td class=""></td>
                            <td class="">
                               <div class="text-center"><a href="http://localhost/azanwholesale/admin/returns/edit/243" class="tip" title="" data-original-title="Edit Return"><i class="fa fa-edit"></i></a> <a href="#" class="tip po" title="" data-content="<p>Are you sure?</p><a class='btn btn-danger po-delete' href='http://localhost/azanwholesale/admin/returns/delete/243'>Yes I'm sure</a> <button class='btn po-close'>No</button>" rel="popover" data-original-title="<b>Delete Return</b>"><i class="fa fa-trash-o"></i></a></div>
                            </td>
                         </tr>   <tr class="oreturn_link" id="243">
                           <td class="">
                              <div class="text-center">
                                 <div class="icheckbox_square-blue" aria-checked="false" aria-disabled="false" style="position: relative;"><input class="checkbox multi-select input-xs" type="checkbox" name="val[]" value="243" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"><ins class="iCheck-helper" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"></ins></div>
                              </div>
                           </td>
                           <td class=" sorting_1">18/09/2021 02:20:00</td>
                           <td class=" sorting_2">SR0241</td>
                           <td class="">Nazmul Hasan- ES</td>
                           <td class="">Retail Customer</td>
                           <td class="">
                              <div class="text-right">390.00</div>
                           </td>
                           <td class=""></td>
                           <td class="">
                              <div class="text-center"><a href="http://localhost/azanwholesale/admin/returns/edit/243" class="tip" title="" data-original-title="Edit Return"><i class="fa fa-edit"></i></a> <a href="#" class="tip po" title="" data-content="<p>Are you sure?</p><a class='btn btn-danger po-delete' href='http://localhost/azanwholesale/admin/returns/delete/243'>Yes I'm sure</a> <button class='btn po-close'>No</button>" rel="popover" data-original-title="<b>Delete Return</b>"><i class="fa fa-trash-o"></i></a></div>
                           </td>
                        </tr>   <tr class="oreturn_link" id="243">
                            <td class="">
                               <div class="text-center">
                                  <div class="icheckbox_square-blue" aria-checked="false" aria-disabled="false" style="position: relative;"><input class="checkbox multi-select input-xs" type="checkbox" name="val[]" value="243" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"><ins class="iCheck-helper" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"></ins></div>
                               </div>
                            </td>
                            <td class=" sorting_1">18/09/2021 02:20:00</td>
                            <td class=" sorting_2">SR0241</td>
                            <td class="">Nazmul Hasan- ES</td>
                            <td class="">Retail Customer</td>
                            <td class="">
                               <div class="text-right">390.00</div>
                            </td>
                            <td class=""></td>
                            <td class="">
                               <div class="text-center"><a href="http://localhost/azanwholesale/admin/returns/edit/243" class="tip" title="" data-original-title="Edit Return"><i class="fa fa-edit"></i></a> <a href="#" class="tip po" title="" data-content="<p>Are you sure?</p><a class='btn btn-danger po-delete' href='http://localhost/azanwholesale/admin/returns/delete/243'>Yes I'm sure</a> <button class='btn po-close'>No</button>" rel="popover" data-original-title="<b>Delete Return</b>"><i class="fa fa-trash-o"></i></a></div>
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