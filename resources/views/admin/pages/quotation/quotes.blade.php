@extends('admin.layouts.master')

@section('title')
    Add Product
@endsection
@section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="#">Home</a></li>
                <li><a href="#">Quotation</a></li>
                <li class="right_log hidden-xs">
                    Your IP Address ::1 <span class="hidden-sm">( Last login at: 04/11/2021 15:11 )</span> </li>
            </ul>
        </div>
    </div>
    <div class="box">
        <div class="box-header">
            <h2 class="blue"><i class="fa-fw fa fa-heart-o"></i>Quotations (All Warehouses)        </h2>
    
            <div class="box-icon">
                <ul class="btn-tasks">
                    <li class="dropdown">
                        <a data-toggle="dropdown" class="dropdown-toggle" href="#"><i class="icon fa fa-tasks tip" data-placement="left" title="" data-original-title="Actions"></i></a>
                        <ul class="dropdown-menu pull-right" role="menu" aria-labelledby="dLabel">
                            <li>
                                <a href="http://localhost/azanholesale/admin/quotes/add">
                                    <i class="fa fa-plus-circle"></i> Add Quotation                            </a>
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
                                <a href="#" class="bpo" title="<b>Delete Quotations</b>" data-content="<p>Are you sure?</p><button type='button' class='btn btn-danger' id='delete' data-action='delete'>Yes I'm sure</a> <button class='btn bpo-close'>No</button>" data-html="true" data-placement="left"><i class="fa fa-trash-o"></i> Delete Quotations                            </a>
                            </li>
                        </ul>
                    </li>
                                        <li class="dropdown">
                            <a data-toggle="dropdown" class="dropdown-toggle" href="#"><i class="icon fa fa-building-o tip" data-placement="left" title="" data-original-title="Warehouses"></i></a>
                            <ul class="dropdown-menu pull-right" role="menu" aria-labelledby="dLabel">
                                <li><a href="http://localhost/azanholesale/admin/quotes"><i class="fa fa-building-o"></i> All Warehouses</a></li>
                                <li class="divider"></li>
                                <li><a href="http://localhost/azanholesale/admin/quotes/6"><i class="fa fa-building"></i>Azan Wholesale</a></li><li><a href="http://localhost/azanholesale/admin/quotes/7"><i class="fa fa-building"></i>Eurasia Supplies</a></li><li><a href="http://localhost/azanholesale/admin/quotes/8"><i class="fa fa-building"></i>Shop Eurasia Supplies</a></li><li><a href="http://localhost/azanholesale/admin/quotes/9"><i class="fa fa-building"></i>Eurasia SKS Shop</a></li>                        </ul>
                        </li>
                                </ul>
            </div>
        </div>
        <div class="box-content">
            <div class="row">
                <div class="col-lg-12">
    
                    <p class="introtext">Please use the table below to navigate or filter the results. You can download the table as excel and pdf.</p>
    
                    <div class="table-responsive">
                        <div id="QUData_wrapper" class="dataTables_wrapper form-inline" role="grid"><div class="row"><div class="col-md-6 text-left"><div id="QUData_length" class="dataTables_length"><label>Show <div class="select2-container select input-xs" id="s2id_autogen1"><a href="javascript:void(0)" class="select2-choice" tabindex="-1">   <span class="select2-chosen" id="select2-chosen-2">25</span><abbr class="select2-search-choice-close"></abbr>   <span class="select2-arrow" role="presentation"><b role="presentation"></b></span></a><label for="s2id_autogen2" class="select2-offscreen"></label><input class="select2-focusser select2-offscreen input-xs" type="text" aria-haspopup="true" role="button" aria-labelledby="select2-chosen-2" id="s2id_autogen2"><div class="select2-drop select2-display-none select2-with-searchbox">   <div class="select2-search">       <label for="s2id_autogen2_search" class="select2-offscreen"></label>       <input type="text" autocomplete="off" autocorrect="off" autocapitalize="off" spellcheck="false" class="select2-input input-xs" role="combobox" aria-expanded="true" aria-autocomplete="list" aria-owns="select2-results-2" id="s2id_autogen2_search" placeholder="">   </div>   <ul class="select2-results" role="listbox" id="select2-results-2">   </ul></div></div><select size="1" name="QUData_length" aria-controls="QUData" tabindex="-1" title="" class="select input-xs" style="display: none;"><option value="10">10</option><option value="25" selected="selected">25</option><option value="50">50</option><option value="100">100</option><option value="-1">All</option></select> </label></div></div><div class="col-md-6 text-right"><div class="dataTables_filter" id="QUData_filter"><label>Search <input type="text" aria-controls="QUData" class="input-xs"></label></div></div><div id="QUData_processing" class="dataTables_processing" style="visibility: hidden;">Processing...</div></div><table id="QUData" class="table table-bordered table-hover table-striped dataTable" aria-describedby="QUData_info">
                            <thead>
                            <tr class="active" role="row"><th style="min-width: 30px; width: 12px; text-align: center;" class="sorting_disabled" role="columnheader" rowspan="1" colspan="1" aria-label="
                                    
                                ">
                                    <div class="icheckbox_square-blue" aria-checked="false" aria-disabled="false" style="position: relative;"><input class="checkbox checkft input-xs" type="checkbox" name="check" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"><ins class="iCheck-helper" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"></ins></div>
                                </th><th class="sorting_desc" role="columnheader" tabindex="0" aria-controls="QUData" rowspan="1" colspan="1" aria-label="Date: activate to sort column ascending" style="width: 148px;">Date</th><th class="sorting_desc" role="columnheader" tabindex="0" aria-controls="QUData" rowspan="1" colspan="1" aria-label="Reference No: activate to sort column ascending" style="width: 155px;">Reference No</th><th class="sorting" role="columnheader" tabindex="0" aria-controls="QUData" rowspan="1" colspan="1" aria-label="Biller: activate to sort column ascending" style="width: 149px;">Biller</th><th class="sorting" role="columnheader" tabindex="0" aria-controls="QUData" rowspan="1" colspan="1" aria-label="Customer: activate to sort column ascending" style="width: 154px;">Customer</th><th class="sorting" role="columnheader" tabindex="0" aria-controls="QUData" rowspan="1" colspan="1" aria-label="Supplier: activate to sort column ascending" style="width: 153px;">Supplier</th><th class="sorting" role="columnheader" tabindex="0" aria-controls="QUData" rowspan="1" colspan="1" aria-label="Total: activate to sort column ascending" style="width: 149px;">Total</th><th class="sorting" role="columnheader" tabindex="0" aria-controls="QUData" rowspan="1" colspan="1" aria-label="Status: activate to sort column ascending" style="width: 98px;">Status</th><th style="min-width: 30px; width: 12px; text-align: center;" class="sorting_disabled" role="columnheader" rowspan="1" colspan="1" aria-label=""><i class="fa fa-chain"></i></th><th style="width: 50px; text-align: center;" class="sorting_disabled" role="columnheader" rowspan="1" colspan="1" aria-label="Actions">Actions</th></tr>
                            </thead>
                            
                            <tfoot class="dtFilter">
                            <tr class="active"><th style="min-width:30px; width: 30px; text-align: center;" rowspan="1" colspan="1">
                                    <div class="icheckbox_square-blue" aria-checked="false" aria-disabled="false" style="position: relative;"><input class="checkbox checkft input-xs" type="checkbox" name="check" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"><ins class="iCheck-helper" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"></ins></div>
                                </th><th rowspan="1" colspan="1"><div id="dtFilter-filter-wrapper--QUData-1" class="dtFilter-filter-wrapper"><input type="text" id="dtFilter-filter--QUData-1" class="dtFilter-filter input-xs" onmousedown="dtFilter.stopPropagation(event);" onclick="dtFilter.stopPropagation(event);" placeholder="[Date (yyyy-mm-dd)]" filter_match_mode="contains" onkeyup="dtFilter.textKeyUP('-QUData', '1');"><button type="button" id="dtFilter-filter--QUData-1-reset" onmousedown="dtFilter.stopPropagation(event);" onclick="dtFilter.stopPropagation(event);dtFilter.textKeyUP('-QUData', '1', 'clear'); return false;" class="dtFilter-filter-reset-button">x</button></div></th><th rowspan="1" colspan="1"><div id="dtFilter-filter-wrapper--QUData-2" class="dtFilter-filter-wrapper"><input type="text" id="dtFilter-filter--QUData-2" class="dtFilter-filter input-xs" onmousedown="dtFilter.stopPropagation(event);" onclick="dtFilter.stopPropagation(event);" placeholder="[Reference No]" filter_match_mode="contains" onkeyup="dtFilter.textKeyUP('-QUData', '2');"><button type="button" id="dtFilter-filter--QUData-2-reset" onmousedown="dtFilter.stopPropagation(event);" onclick="dtFilter.stopPropagation(event);dtFilter.textKeyUP('-QUData', '2', 'clear'); return false;" class="dtFilter-filter-reset-button">x</button></div></th><th rowspan="1" colspan="1"><div id="dtFilter-filter-wrapper--QUData-3" class="dtFilter-filter-wrapper"><input type="text" id="dtFilter-filter--QUData-3" class="dtFilter-filter input-xs" onmousedown="dtFilter.stopPropagation(event);" onclick="dtFilter.stopPropagation(event);" placeholder="[Biller]" filter_match_mode="contains" onkeyup="dtFilter.textKeyUP('-QUData', '3');"><button type="button" id="dtFilter-filter--QUData-3-reset" onmousedown="dtFilter.stopPropagation(event);" onclick="dtFilter.stopPropagation(event);dtFilter.textKeyUP('-QUData', '3', 'clear'); return false;" class="dtFilter-filter-reset-button">x</button></div></th><th rowspan="1" colspan="1"><div id="dtFilter-filter-wrapper--QUData-4" class="dtFilter-filter-wrapper"><input type="text" id="dtFilter-filter--QUData-4" class="dtFilter-filter input-xs" onmousedown="dtFilter.stopPropagation(event);" onclick="dtFilter.stopPropagation(event);" placeholder="[Customer]" filter_match_mode="contains" onkeyup="dtFilter.textKeyUP('-QUData', '4');"><button type="button" id="dtFilter-filter--QUData-4-reset" onmousedown="dtFilter.stopPropagation(event);" onclick="dtFilter.stopPropagation(event);dtFilter.textKeyUP('-QUData', '4', 'clear'); return false;" class="dtFilter-filter-reset-button">x</button></div></th><th rowspan="1" colspan="1"><div id="dtFilter-filter-wrapper--QUData-5" class="dtFilter-filter-wrapper"><input type="text" id="dtFilter-filter--QUData-5" class="dtFilter-filter input-xs" onmousedown="dtFilter.stopPropagation(event);" onclick="dtFilter.stopPropagation(event);" placeholder="[Supplier]" filter_match_mode="contains" onkeyup="dtFilter.textKeyUP('-QUData', '5');"><button type="button" id="dtFilter-filter--QUData-5-reset" onmousedown="dtFilter.stopPropagation(event);" onclick="dtFilter.stopPropagation(event);dtFilter.textKeyUP('-QUData', '5', 'clear'); return false;" class="dtFilter-filter-reset-button">x</button></div></th><th rowspan="1" colspan="1"><div id="dtFilter-filter-wrapper--QUData-6" class="dtFilter-filter-wrapper"><input type="text" id="dtFilter-filter--QUData-6" class="dtFilter-filter input-xs" onmousedown="dtFilter.stopPropagation(event);" onclick="dtFilter.stopPropagation(event);" placeholder="[Total]" filter_match_mode="contains" onkeyup="dtFilter.textKeyUP('-QUData', '6');"><button type="button" id="dtFilter-filter--QUData-6-reset" onmousedown="dtFilter.stopPropagation(event);" onclick="dtFilter.stopPropagation(event);dtFilter.textKeyUP('-QUData', '6', 'clear'); return false;" class="dtFilter-filter-reset-button">x</button></div></th><th rowspan="1" colspan="1"><div id="dtFilter-filter-wrapper--QUData-7" class="dtFilter-filter-wrapper"><input type="text" id="dtFilter-filter--QUData-7" class="dtFilter-filter input-xs" onmousedown="dtFilter.stopPropagation(event);" onclick="dtFilter.stopPropagation(event);" placeholder="[Status]" filter_match_mode="contains" onkeyup="dtFilter.textKeyUP('-QUData', '7');"><button type="button" id="dtFilter-filter--QUData-7-reset" onmousedown="dtFilter.stopPropagation(event);" onclick="dtFilter.stopPropagation(event);dtFilter.textKeyUP('-QUData', '7', 'clear'); return false;" class="dtFilter-filter-reset-button">x</button></div></th><th style="min-width:30px; width: 30px; text-align: center;" rowspan="1" colspan="1"><i class="fa fa-chain"></i></th><th style="width:115px; text-align:center;" rowspan="1" colspan="1">Actions</th></tr>
                            </tfoot>
                        <tbody role="alert" aria-live="polite" aria-relevant="all"><tr class="odd"><td valign="top" colspan="10" class="dataTables_empty">No data available in table</td></tr></tbody></table><div class="row"><div class="col-md-6 text-left"><div class="dataTables_info" id="QUData_info">Showing 0 to 0 of 0 entries</div></div><div class="col-md-6 text-right"><div class="dataTables_paginate paging_bootstrap"><ul class="pagination pagination-sm"><li class="prev disabled"><a href="#"> &lt; Previous</a></li><li class="next disabled"><a href="#">Next &gt; </a></li></ul></div></div></div></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
