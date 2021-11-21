@extends('admin.layouts.master')
<<<<<<< HEAD

@section('title')
Expenses
@endsection
@section('content')
<div class="row">
    <div class="col-sm-12 col-md-12">
        <ul class="breadcrumb">
            <li><a href="#">Home</a></li><li><a href="#">Expenses</a></li><li class="active"></li><li class="right_log hidden-xs">
                Your IP Address ::1 <span class="hidden-sm">( Last login at: 04/11/2021 15:11  )</span>                            </li>
        </ul>
    </div>
</div><div class="box">
    <div class="box-header">
        <h2 class="blue"><i class="fa-fw fa fa-dollar"></i>Expenses</h2>

        <div class="box-icon">
            <ul class="btn-tasks">
                <li class="dropdown">
                    <a data-toggle="dropdown" class="dropdown-toggle" href="#">
                        <i class="icon fa fa-tasks tip" data-placement="left" title="" data-original-title="Actions"></i>
                    </a>
                    <ul class="dropdown-menu pull-right tasks-menus" role="menu" aria-labelledby="dLabel">
                        <li>
                            <a href="#" data-toggle="modal" data-target="#modalSubscriptionForm">
                                <i class="fa fa-plus-circle"></i> Add Expense                            </a>
                        </li>
                        <li>
                            <a href="#" id="excel" data-action="export_excel">
                                <i class="fa fa-file-excel-o"></i> Export to Excel file                            </a>
                        </li>
                        <li class="divider"></li>
                        <li>
                            <a href="#" class="bpo" title="<b>Delete Expenses</b>" data-content="<p>Are you sure?</p><button type='button' class='btn btn-danger' id='delete' data-action='delete'>Yes I'm sure</a> <button class='btn bpo-close'>No</button>" data-html="true" data-placement="left">
                                <i class="fa fa-trash-o"></i> Delete Expenses                            </a>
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
                    <div id="EXPData_wrapper" class="dataTables_wrapper form-inline" role="grid"><div class="row"><div class="col-md-6 text-left"><div id="EXPData_length" class="dataTables_length"><label>Show <div class="select2-container select input-xs" id="s2id_autogen1"><a href="javascript:void(0)" class="select2-choice" tabindex="-1">   <span class="select2-chosen" id="select2-chosen-2">25</span><abbr class="select2-search-choice-close"></abbr>   <span class="select2-arrow" role="presentation"><b role="presentation"></b></span></a><label for="s2id_autogen2" class="select2-offscreen"></label><input class="select2-focusser select2-offscreen input-xs" type="text" aria-haspopup="true" role="button" aria-labelledby="select2-chosen-2" id="s2id_autogen2"><div class="select2-drop select2-display-none select2-with-searchbox">   <div class="select2-search">       <label for="s2id_autogen2_search" class="select2-offscreen"></label>       <input type="text" autocomplete="off" autocorrect="off" autocapitalize="off" spellcheck="false" class="select2-input input-xs" role="combobox" aria-expanded="true" aria-autocomplete="list" aria-owns="select2-results-2" id="s2id_autogen2_search" placeholder="">   </div>   <ul class="select2-results" role="listbox" id="select2-results-2">   </ul></div></div><select size="1" name="EXPData_length" aria-controls="EXPData" tabindex="-1" title="" class="select input-xs" style="display: none;"><option value="10">10</option><option value="25" selected="selected">25</option><option value="50">50</option><option value="100">100</option><option value="-1">All</option></select> </label></div></div><div class="col-md-6 text-right"><div class="dataTables_filter" id="EXPData_filter"><label>Search <input type="text" aria-controls="EXPData" class="input-xs"></label></div></div><div id="EXPData_processing" class="dataTables_processing" style="visibility: hidden;">Processing...</div></div><table id="EXPData" cellpadding="0" cellspacing="0" border="0" class="table table-bordered table-hover table-striped dataTable" aria-describedby="EXPData_info">
                        <thead>
                        <tr class="active" role="row"><th style="min-width: 30px; width: 12px; text-align: center;" class="sorting_disabled" role="columnheader" rowspan="1" colspan="1" aria-label="
                                
                            ">
                                <div class="icheckbox_square-blue" aria-checked="false" aria-disabled="false" style="position: relative;"><input class="checkbox checkft input-xs" type="checkbox" name="check" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"><ins class="iCheck-helper" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"></ins></div>
                            </th><th class="col-xs-2 sorting_desc" role="columnheader" tabindex="0" aria-controls="EXPData" rowspan="1" colspan="1" aria-label="Date: activate to sort column ascending" style="width: 167px;">Date</th><th class="col-xs-2 sorting" role="columnheader" tabindex="0" aria-controls="EXPData" rowspan="1" colspan="1" aria-label="Reference: activate to sort column ascending" style="width: 174px;">Reference</th><th class="col-xs-2 sorting" role="columnheader" tabindex="0" aria-controls="EXPData" rowspan="1" colspan="1" aria-label="Category: activate to sort column ascending" style="width: 172px;">Category</th><th class="col-xs-1 sorting" role="columnheader" tabindex="0" aria-controls="EXPData" rowspan="1" colspan="1" aria-label="Amount: activate to sort column ascending" style="width: 82px;">Amount</th><th class="col-xs-3 sorting" role="columnheader" tabindex="0" aria-controls="EXPData" rowspan="1" colspan="1" aria-label="Note: activate to sort column ascending" style="width: 258px;">Note</th><th class="col-xs-2 sorting" role="columnheader" tabindex="0" aria-controls="EXPData" rowspan="1" colspan="1" aria-label="Created by: activate to sort column ascending" style="width: 171px;">Created by</th><th style="min-width: 30px; width: 12px; text-align: center;" class="sorting_disabled" role="columnheader" rowspan="1" colspan="1" aria-label="
                            "><i class="fa fa-chain"></i>
                            </th><th style="width: 50px;" class="sorting_disabled" role="columnheader" rowspan="1" colspan="1" aria-label="Actions">Actions</th></tr>
                        </thead>
                        
                        <tfoot class="dtFilter">
                        <tr class="active"><th style="min-width:30px; width: 30px; text-align: center;" rowspan="1" colspan="1">
                                <div class="icheckbox_square-blue" aria-checked="false" aria-disabled="false" style="position: relative;"><input class="checkbox checkft input-xs" type="checkbox" name="check" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"><ins class="iCheck-helper" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"></ins></div>
                            </th><th rowspan="1" colspan="1"><div id="dtFilter-filter-wrapper--EXPData-1" class="dtFilter-filter-wrapper"><input type="text" id="dtFilter-filter--EXPData-1" class="dtFilter-filter input-xs" onmousedown="dtFilter.stopPropagation(event);" onclick="dtFilter.stopPropagation(event);" placeholder="[Date (yyyy-mm-dd)]" filter_match_mode="contains" onkeyup="dtFilter.textKeyUP('-EXPData', '1');"><button type="button" id="dtFilter-filter--EXPData-1-reset" onmousedown="dtFilter.stopPropagation(event);" onclick="dtFilter.stopPropagation(event);dtFilter.textKeyUP('-EXPData', '1', 'clear'); return false;" class="dtFilter-filter-reset-button">x</button></div></th><th rowspan="1" colspan="1"><div id="dtFilter-filter-wrapper--EXPData-2" class="dtFilter-filter-wrapper"><input type="text" id="dtFilter-filter--EXPData-2" class="dtFilter-filter input-xs" onmousedown="dtFilter.stopPropagation(event);" onclick="dtFilter.stopPropagation(event);" placeholder="[Reference]" filter_match_mode="contains" onkeyup="dtFilter.textKeyUP('-EXPData', '2');"><button type="button" id="dtFilter-filter--EXPData-2-reset" onmousedown="dtFilter.stopPropagation(event);" onclick="dtFilter.stopPropagation(event);dtFilter.textKeyUP('-EXPData', '2', 'clear'); return false;" class="dtFilter-filter-reset-button">x</button></div></th><th rowspan="1" colspan="1"><div id="dtFilter-filter-wrapper--EXPData-3" class="dtFilter-filter-wrapper"><input type="text" id="dtFilter-filter--EXPData-3" class="dtFilter-filter input-xs" onmousedown="dtFilter.stopPropagation(event);" onclick="dtFilter.stopPropagation(event);" placeholder="[Category]" filter_match_mode="contains" onkeyup="dtFilter.textKeyUP('-EXPData', '3');"><button type="button" id="dtFilter-filter--EXPData-3-reset" onmousedown="dtFilter.stopPropagation(event);" onclick="dtFilter.stopPropagation(event);dtFilter.textKeyUP('-EXPData', '3', 'clear'); return false;" class="dtFilter-filter-reset-button">x</button></div></th><th rowspan="1" colspan="1"><div class="text-right">10,445.00</div></th><th rowspan="1" colspan="1"><div id="dtFilter-filter-wrapper--EXPData-5" class="dtFilter-filter-wrapper"><input type="text" id="dtFilter-filter--EXPData-5" class="dtFilter-filter input-xs" onmousedown="dtFilter.stopPropagation(event);" onclick="dtFilter.stopPropagation(event);" placeholder="[Note]" filter_match_mode="contains" onkeyup="dtFilter.textKeyUP('-EXPData', '5');"><button type="button" id="dtFilter-filter--EXPData-5-reset" onmousedown="dtFilter.stopPropagation(event);" onclick="dtFilter.stopPropagation(event);dtFilter.textKeyUP('-EXPData', '5', 'clear'); return false;" class="dtFilter-filter-reset-button">x</button></div></th><th rowspan="1" colspan="1"><div id="dtFilter-filter-wrapper--EXPData-6" class="dtFilter-filter-wrapper"><input type="text" id="dtFilter-filter--EXPData-6" class="dtFilter-filter input-xs" onmousedown="dtFilter.stopPropagation(event);" onclick="dtFilter.stopPropagation(event);" placeholder="[Created by]" filter_match_mode="contains" onkeyup="dtFilter.textKeyUP('-EXPData', '6');"><button type="button" id="dtFilter-filter--EXPData-6-reset" onmousedown="dtFilter.stopPropagation(event);" onclick="dtFilter.stopPropagation(event);dtFilter.textKeyUP('-EXPData', '6', 'clear'); return false;" class="dtFilter-filter-reset-button">x</button></div></th><th style="min-width:30px; width: 30px; text-align: center;" rowspan="1" colspan="1"><i class="fa fa-chain"></i>
                            </th><th style="width:100px; text-align: center;" rowspan="1" colspan="1">Actions</th></tr>
                        </tfoot>
                    <tbody role="alert" aria-live="polite" aria-relevant="all"><tr class="expense_link" id="168"><td class=""><div class="text-center"><div class="icheckbox_square-blue" aria-checked="false" aria-disabled="false" style="position: relative;"><input class="checkbox multi-select input-xs" type="checkbox" name="val[]" value="168" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"><ins class="iCheck-helper" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"></ins></div></div></td><td class=" sorting_1">23/09/2021 16:25:00</td><td class="">0106</td><td class="">Laborer</td><td class=""><div class="text-right">460.00</div></td><td class=""></td><td class="">Jasim Uddin</td><td class=""></td><td class=""><div class="text-center"><div class="btn-group text-left"><button type="button" class="btn btn-default btn-xs btn-primary dropdown-toggle" data-toggle="dropdown">Actions <span class="caret"></span></button>
        <ul class="dropdown-menu pull-right" role="menu">
            <li><a href="http://localhost/azanholesale/admin/purchases/expense_note/168" data-toggle="modal" data-target="#myModal2"><i class="fa fa-file-text-o"></i> Expense Note</a></li>
            <li><a href="http://localhost/azanholesale/admin/purchases/edit_expense/168" data-toggle="modal" data-target="#myModal"><i class="fa fa-edit"></i> Edit Expense</a></li>
            <li><a href="#" class="po" title="<b>Delete Expense</b>" data-content="<p>Are you sure?</p><a class='btn btn-danger po-delete' href='http://localhost/azanholesale/admin/purchases/delete_expense/168'>Yes I'm sure</a> <button class='btn po-close'>No</button>" rel="popover"><i class="fa fa-trash-o"></i> Delete Expense</a></li>
        </ul>
    </div></div></td></tr><tr class="expense_link" id="167"><td class=""><div class="text-center"><div class="icheckbox_square-blue" aria-checked="false" aria-disabled="false" style="position: relative;"><input class="checkbox multi-select input-xs" type="checkbox" name="val[]" value="167" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"><ins class="iCheck-helper" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"></ins></div></div></td><td class=" sorting_1">23/09/2021 16:24:00</td><td class="">0105</td><td class="">Tea &amp; Coffee</td><td class=""><div class="text-right">140.00</div></td><td class=""></td><td class="">Jasim Uddin</td><td class=""></td><td class=""><div class="text-center"><div class="btn-group text-left"><button type="button" class="btn btn-default btn-xs btn-primary dropdown-toggle" data-toggle="dropdown">Actions <span class="caret"></span></button>
        <ul class="dropdown-menu pull-right" role="menu">
            <li><a href="http://localhost/azanholesale/admin/purchases/expense_note/167" data-toggle="modal" data-target="#myModal2"><i class="fa fa-file-text-o"></i> Expense Note</a></li>
            <li><a href="http://localhost/azanholesale/admin/purchases/edit_expense/167" data-toggle="modal" data-target="#myModal"><i class="fa fa-edit"></i> Edit Expense</a></li>
            <li><a href="#" class="po" title="<b>Delete Expense</b>" data-content="<p>Are you sure?</p><a class='btn btn-danger po-delete' href='http://localhost/azanholesale/admin/purchases/delete_expense/167'>Yes I'm sure</a> <button class='btn po-close'>No</button>" rel="popover"><i class="fa fa-trash-o"></i> Delete Expense</a></li>
        </ul>
    </div></div></td></tr><tr class="expense_link" id="166"><td class=""><div class="text-center"><div class="icheckbox_square-blue" aria-checked="false" aria-disabled="false" style="position: relative;"><input class="checkbox multi-select input-xs" type="checkbox" name="val[]" value="166" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"><ins class="iCheck-helper" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"></ins></div></div></td><td class=" sorting_1">23/09/2021 16:23:00</td><td class="">0104</td><td class="">Courier Booking</td><td class=""><div class="text-right">150.00</div></td><td class=""></td><td class="">Jasim Uddin</td><td class=""></td><td class=""><div class="text-center"><div class="btn-group text-left"><button type="button" class="btn btn-default btn-xs btn-primary dropdown-toggle" data-toggle="dropdown">Actions <span class="caret"></span></button>
        <ul class="dropdown-menu pull-right" role="menu">
            <li><a href="http://localhost/azanholesale/admin/purchases/expense_note/166" data-toggle="modal" data-target="#myModal2"><i class="fa fa-file-text-o"></i> Expense Note</a></li>
            <li><a href="http://localhost/azanholesale/admin/purchases/edit_expense/166" data-toggle="modal" data-target="#myModal"><i class="fa fa-edit"></i> Edit Expense</a></li>
            <li><a href="#" class="po" title="<b>Delete Expense</b>" data-content="<p>Are you sure?</p><a class='btn btn-danger po-delete' href='http://localhost/azanholesale/admin/purchases/delete_expense/166'>Yes I'm sure</a> <button class='btn po-close'>No</button>" rel="popover"><i class="fa fa-trash-o"></i> Delete Expense</a></li>
        </ul>
    </div></div></td></tr><tr class="expense_link" id="189"><td class=""><div class="text-center"><div class="icheckbox_square-blue" aria-checked="false" aria-disabled="false" style="position: relative;"><input class="checkbox multi-select input-xs" type="checkbox" name="val[]" value="189" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"><ins class="iCheck-helper" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"></ins></div></div></td><td class=" sorting_1">23/09/2021 09:35:00</td><td class="">Parvez</td><td class="">Fuel &amp; Mobil</td><td class=""><div class="text-right">200.00</div></td><td class=""></td><td class="">Jasim Uddin</td><td class=""></td><td class=""><div class="text-center"><div class="btn-group text-left"><button type="button" class="btn btn-default btn-xs btn-primary dropdown-toggle" data-toggle="dropdown">Actions <span class="caret"></span></button>
        <ul class="dropdown-menu pull-right" role="menu">
            <li><a href="http://localhost/azanholesale/admin/purchases/expense_note/189" data-toggle="modal" data-target="#myModal2"><i class="fa fa-file-text-o"></i> Expense Note</a></li>
            <li><a href="http://localhost/azanholesale/admin/purchases/edit_expense/189" data-toggle="modal" data-target="#myModal"><i class="fa fa-edit"></i> Edit Expense</a></li>
            <li><a href="#" class="po" title="<b>Delete Expense</b>" data-content="<p>Are you sure?</p><a class='btn btn-danger po-delete' href='http://localhost/azanholesale/admin/purchases/delete_expense/189'>Yes I'm sure</a> <button class='btn po-close'>No</button>" rel="popover"><i class="fa fa-trash-o"></i> Delete Expense</a></li>
        </ul>
    </div></div></td></tr><tr class="expense_link" id="186"><td class=""><div class="text-center"><div class="icheckbox_square-blue" aria-checked="false" aria-disabled="false" style="position: relative;"><input class="checkbox multi-select input-xs" type="checkbox" name="val[]" value="186" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"><ins class="iCheck-helper" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"></ins></div></div></td><td class=" sorting_1">23/09/2021 09:30:00</td><td class="">0117</td><td class="">Damage product</td><td class=""><div class="text-right">350.00</div></td><td class=""><p>Customer Less</p></td><td class="">Jasim Uddin</td><td class=""></td><td class=""><div class="text-center"><div class="btn-group text-left"><button type="button" class="btn btn-default btn-xs btn-primary dropdown-toggle" data-toggle="dropdown">Actions <span class="caret"></span></button>
        <ul class="dropdown-menu pull-right" role="menu">
            <li><a href="http://localhost/azanholesale/admin/purchases/expense_note/186" data-toggle="modal" data-target="#myModal2"><i class="fa fa-file-text-o"></i> Expense Note</a></li>
            <li><a href="http://localhost/azanholesale/admin/purchases/edit_expense/186" data-toggle="modal" data-target="#myModal"><i class="fa fa-edit"></i> Edit Expense</a></li>
            <li><a href="#" class="po" title="<b>Delete Expense</b>" data-content="<p>Are you sure?</p><a class='btn btn-danger po-delete' href='http://localhost/azanholesale/admin/purchases/delete_expense/186'>Yes I'm sure</a> <button class='btn po-close'>No</button>" rel="popover"><i class="fa fa-trash-o"></i> Delete Expense</a></li>
        </ul>
    </div></div></td></tr><tr class="expense_link" id="185"><td class=""><div class="text-center"><div class="icheckbox_square-blue" aria-checked="false" aria-disabled="false" style="position: relative;"><input class="checkbox multi-select input-xs" type="checkbox" name="val[]" value="185" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"><ins class="iCheck-helper" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"></ins></div></div></td><td class=" sorting_1">23/09/2021 09:30:00</td><td class="">0116</td><td class="">Damage product</td><td class=""><div class="text-right">10.00</div></td><td class=""><p>Less</p></td><td class="">Jasim Uddin</td><td class=""></td><td class=""><div class="text-center"><div class="btn-group text-left"><button type="button" class="btn btn-default btn-xs btn-primary dropdown-toggle" data-toggle="dropdown">Actions <span class="caret"></span></button>
        <ul class="dropdown-menu pull-right" role="menu">
            <li><a href="http://localhost/azanholesale/admin/purchases/expense_note/185" data-toggle="modal" data-target="#myModal2"><i class="fa fa-file-text-o"></i> Expense Note</a></li>
            <li><a href="http://localhost/azanholesale/admin/purchases/edit_expense/185" data-toggle="modal" data-target="#myModal"><i class="fa fa-edit"></i> Edit Expense</a></li>
            <li><a href="#" class="po" title="<b>Delete Expense</b>" data-content="<p>Are you sure?</p><a class='btn btn-danger po-delete' href='http://localhost/azanholesale/admin/purchases/delete_expense/185'>Yes I'm sure</a> <button class='btn po-close'>No</button>" rel="popover"><i class="fa fa-trash-o"></i> Delete Expense</a></li>
        </ul>
    </div></div></td></tr><tr class="expense_link" id="188"><td class=""><div class="text-center"><div class="icheckbox_square-blue" aria-checked="false" aria-disabled="false" style="position: relative;"><input class="checkbox multi-select input-xs" type="checkbox" name="val[]" value="188" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"><ins class="iCheck-helper" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"></ins></div></div></td><td class=" sorting_1">23/09/2021 09:30:00</td><td class="">0118</td><td class="">Tea &amp; Coffee</td><td class=""><div class="text-right">50.00</div></td><td class=""><p>Lemon</p></td><td class="">Jasim Uddin</td><td class=""></td><td class=""><div class="text-center"><div class="btn-group text-left"><button type="button" class="btn btn-default btn-xs btn-primary dropdown-toggle" data-toggle="dropdown">Actions <span class="caret"></span></button>
        <ul class="dropdown-menu pull-right" role="menu">
            <li><a href="http://localhost/azanholesale/admin/purchases/expense_note/188" data-toggle="modal" data-target="#myModal2"><i class="fa fa-file-text-o"></i> Expense Note</a></li>
            <li><a href="http://localhost/azanholesale/admin/purchases/edit_expense/188" data-toggle="modal" data-target="#myModal"><i class="fa fa-edit"></i> Edit Expense</a></li>
            <li><a href="#" class="po" title="<b>Delete Expense</b>" data-content="<p>Are you sure?</p><a class='btn btn-danger po-delete' href='http://localhost/azanholesale/admin/purchases/delete_expense/188'>Yes I'm sure</a> <button class='btn po-close'>No</button>" rel="popover"><i class="fa fa-trash-o"></i> Delete Expense</a></li>
        </ul>
    </div></div></td></tr><tr class="expense_link" id="187"><td class=""><div class="text-center"><div class="icheckbox_square-blue" aria-checked="false" aria-disabled="false" style="position: relative;"><input class="checkbox multi-select input-xs" type="checkbox" name="val[]" value="187" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"><ins class="iCheck-helper" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"></ins></div></div></td><td class=" sorting_1">23/09/2021 09:30:00</td><td class="">Rasel</td><td class="">Fuel &amp; Mobil</td><td class=""><div class="text-right">300.00</div></td><td class=""></td><td class="">Jasim Uddin</td><td class=""></td><td class=""><div class="text-center"><div class="btn-group text-left"><button type="button" class="btn btn-default btn-xs btn-primary dropdown-toggle" data-toggle="dropdown">Actions <span class="caret"></span></button>
        <ul class="dropdown-menu pull-right" role="menu">
            <li><a href="http://localhost/azanholesale/admin/purchases/expense_note/187" data-toggle="modal" data-target="#myModal2"><i class="fa fa-file-text-o"></i> Expense Note</a></li>
            <li><a href="http://localhost/azanholesale/admin/purchases/edit_expense/187" data-toggle="modal" data-target="#myModal"><i class="fa fa-edit"></i> Edit Expense</a></li>
            <li><a href="#" class="po" title="<b>Delete Expense</b>" data-content="<p>Are you sure?</p><a class='btn btn-danger po-delete' href='http://localhost/azanholesale/admin/purchases/delete_expense/187'>Yes I'm sure</a> <button class='btn po-close'>No</button>" rel="popover"><i class="fa fa-trash-o"></i> Delete Expense</a></li>
        </ul>
    </div></div></td></tr><tr class="expense_link" id="184"><td class=""><div class="text-center"><div class="icheckbox_square-blue" aria-checked="false" aria-disabled="false" style="position: relative;"><input class="checkbox multi-select input-xs" type="checkbox" name="val[]" value="184" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"><ins class="iCheck-helper" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"></ins></div></div></td><td class=" sorting_1">23/09/2021 09:25:00</td><td class="">Polash</td><td class="">Fuel &amp; Mobil</td><td class=""><div class="text-right">300.00</div></td><td class=""></td><td class="">Jasim Uddin</td><td class=""></td><td class=""><div class="text-center"><div class="btn-group text-left"><button type="button" class="btn btn-default btn-xs btn-primary dropdown-toggle" data-toggle="dropdown">Actions <span class="caret"></span></button>
        <ul class="dropdown-menu pull-right" role="menu">
            <li><a href="http://localhost/azanholesale/admin/purchases/expense_note/184" data-toggle="modal" data-target="#myModal2"><i class="fa fa-file-text-o"></i> Expense Note</a></li>
            <li><a href="http://localhost/azanholesale/admin/purchases/edit_expense/184" data-toggle="modal" data-target="#myModal"><i class="fa fa-edit"></i> Edit Expense</a></li>
            <li><a href="#" class="po" title="<b>Delete Expense</b>" data-content="<p>Are you sure?</p><a class='btn btn-danger po-delete' href='http://localhost/azanholesale/admin/purchases/delete_expense/184'>Yes I'm sure</a> <button class='btn po-close'>No</button>" rel="popover"><i class="fa fa-trash-o"></i> Delete Expense</a></li>
        </ul>
    </div></div></td></tr><tr class="expense_link" id="183"><td class=""><div class="text-center"><div class="icheckbox_square-blue" aria-checked="false" aria-disabled="false" style="position: relative;"><input class="checkbox multi-select input-xs" type="checkbox" name="val[]" value="183" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"><ins class="iCheck-helper" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"></ins></div></div></td><td class=" sorting_1">23/09/2021 09:25:00</td><td class="">0115</td><td class="">Afternoon Snack</td><td class=""><div class="text-right">330.00</div></td><td class=""></td><td class="">Jasim Uddin</td><td class=""></td><td class=""><div class="text-center"><div class="btn-group text-left"><button type="button" class="btn btn-default btn-xs btn-primary dropdown-toggle" data-toggle="dropdown">Actions <span class="caret"></span></button>
        <ul class="dropdown-menu pull-right" role="menu">
            <li><a href="http://localhost/azanholesale/admin/purchases/expense_note/183" data-toggle="modal" data-target="#myModal2"><i class="fa fa-file-text-o"></i> Expense Note</a></li>
            <li><a href="http://localhost/azanholesale/admin/purchases/edit_expense/183" data-toggle="modal" data-target="#myModal"><i class="fa fa-edit"></i> Edit Expense</a></li>
            <li><a href="#" class="po" title="<b>Delete Expense</b>" data-content="<p>Are you sure?</p><a class='btn btn-danger po-delete' href='http://localhost/azanholesale/admin/purchases/delete_expense/183'>Yes I'm sure</a> <button class='btn po-close'>No</button>" rel="popover"><i class="fa fa-trash-o"></i> Delete Expense</a></li>
        </ul>
    </div></div></td></tr><tr class="expense_link" id="165"><td class=""><div class="text-center"><div class="icheckbox_square-blue" aria-checked="false" aria-disabled="false" style="position: relative;"><input class="checkbox multi-select input-xs" type="checkbox" name="val[]" value="165" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"><ins class="iCheck-helper" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"></ins></div></div></td><td class=" sorting_1">22/09/2021 19:19:00</td><td class="">0103</td><td class="">Bag</td><td class=""><div class="text-right">440.00</div></td><td class=""></td><td class="">Jasim Uddin</td><td class=""></td><td class=""><div class="text-center"><div class="btn-group text-left"><button type="button" class="btn btn-default btn-xs btn-primary dropdown-toggle" data-toggle="dropdown">Actions <span class="caret"></span></button>
        <ul class="dropdown-menu pull-right" role="menu">
            <li><a href="http://localhost/azanholesale/admin/purchases/expense_note/165" data-toggle="modal" data-target="#myModal2"><i class="fa fa-file-text-o"></i> Expense Note</a></li>
            <li><a href="http://localhost/azanholesale/admin/purchases/edit_expense/165" data-toggle="modal" data-target="#myModal"><i class="fa fa-edit"></i> Edit Expense</a></li>
            <li><a href="#" class="po" title="<b>Delete Expense</b>" data-content="<p>Are you sure?</p><a class='btn btn-danger po-delete' href='http://localhost/azanholesale/admin/purchases/delete_expense/165'>Yes I'm sure</a> <button class='btn po-close'>No</button>" rel="popover"><i class="fa fa-trash-o"></i> Delete Expense</a></li>
        </ul>
    </div></div></td></tr><tr class="expense_link" id="164"><td class=""><div class="text-center"><div class="icheckbox_square-blue" aria-checked="false" aria-disabled="false" style="position: relative;"><input class="checkbox multi-select input-xs" type="checkbox" name="val[]" value="164" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"><ins class="iCheck-helper" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"></ins></div></div></td><td class=" sorting_1">22/09/2021 19:18:00</td><td class="">0102</td><td class="">Afternoon Snack</td><td class=""><div class="text-right">640.00</div></td><td class=""></td><td class="">Jasim Uddin</td><td class=""></td><td class=""><div class="text-center"><div class="btn-group text-left"><button type="button" class="btn btn-default btn-xs btn-primary dropdown-toggle" data-toggle="dropdown">Actions <span class="caret"></span></button>
        <ul class="dropdown-menu pull-right" role="menu">
            <li><a href="http://localhost/azanholesale/admin/purchases/expense_note/164" data-toggle="modal" data-target="#myModal2"><i class="fa fa-file-text-o"></i> Expense Note</a></li>
            <li><a href="http://localhost/azanholesale/admin/purchases/edit_expense/164" data-toggle="modal" data-target="#myModal"><i class="fa fa-edit"></i> Edit Expense</a></li>
            <li><a href="#" class="po" title="<b>Delete Expense</b>" data-content="<p>Are you sure?</p><a class='btn btn-danger po-delete' href='http://localhost/azanholesale/admin/purchases/delete_expense/164'>Yes I'm sure</a> <button class='btn po-close'>No</button>" rel="popover"><i class="fa fa-trash-o"></i> Delete Expense</a></li>
        </ul>
    </div></div></td></tr><tr class="expense_link" id="182"><td class=""><div class="text-center"><div class="icheckbox_square-blue" aria-checked="false" aria-disabled="false" style="position: relative;"><input class="checkbox multi-select input-xs" type="checkbox" name="val[]" value="182" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"><ins class="iCheck-helper" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"></ins></div></div></td><td class=" sorting_1">22/09/2021 09:25:00</td><td class="">Polash</td><td class="">Car Service</td><td class=""><div class="text-right">1,170.00</div></td><td class=""></td><td class="">Jasim Uddin</td><td class=""></td><td class=""><div class="text-center"><div class="btn-group text-left"><button type="button" class="btn btn-default btn-xs btn-primary dropdown-toggle" data-toggle="dropdown">Actions <span class="caret"></span></button>
        <ul class="dropdown-menu pull-right" role="menu">
            <li><a href="http://localhost/azanholesale/admin/purchases/expense_note/182" data-toggle="modal" data-target="#myModal2"><i class="fa fa-file-text-o"></i> Expense Note</a></li>
            <li><a href="http://localhost/azanholesale/admin/purchases/edit_expense/182" data-toggle="modal" data-target="#myModal"><i class="fa fa-edit"></i> Edit Expense</a></li>
            <li><a href="#" class="po" title="<b>Delete Expense</b>" data-content="<p>Are you sure?</p><a class='btn btn-danger po-delete' href='http://localhost/azanholesale/admin/purchases/delete_expense/182'>Yes I'm sure</a> <button class='btn po-close'>No</button>" rel="popover"><i class="fa fa-trash-o"></i> Delete Expense</a></li>
        </ul>
    </div></div></td></tr><tr class="expense_link" id="181"><td class=""><div class="text-center"><div class="icheckbox_square-blue" aria-checked="false" aria-disabled="false" style="position: relative;"><input class="checkbox multi-select input-xs" type="checkbox" name="val[]" value="181" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"><ins class="iCheck-helper" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"></ins></div></div></td><td class=" sorting_1">22/09/2021 09:25:00</td><td class="">Younus</td><td class="">Car Gash</td><td class=""><div class="text-right">500.00</div></td><td class=""></td><td class="">Jasim Uddin</td><td class=""></td><td class=""><div class="text-center"><div class="btn-group text-left"><button type="button" class="btn btn-default btn-xs btn-primary dropdown-toggle" data-toggle="dropdown">Actions <span class="caret"></span></button>
        <ul class="dropdown-menu pull-right" role="menu">
            <li><a href="http://localhost/azanholesale/admin/purchases/expense_note/181" data-toggle="modal" data-target="#myModal2"><i class="fa fa-file-text-o"></i> Expense Note</a></li>
            <li><a href="http://localhost/azanholesale/admin/purchases/edit_expense/181" data-toggle="modal" data-target="#myModal"><i class="fa fa-edit"></i> Edit Expense</a></li>
            <li><a href="#" class="po" title="<b>Delete Expense</b>" data-content="<p>Are you sure?</p><a class='btn btn-danger po-delete' href='http://localhost/azanholesale/admin/purchases/delete_expense/181'>Yes I'm sure</a> <button class='btn po-close'>No</button>" rel="popover"><i class="fa fa-trash-o"></i> Delete Expense</a></li>
        </ul>
    </div></div></td></tr><tr class="expense_link" id="180"><td class=""><div class="text-center"><div class="icheckbox_square-blue" aria-checked="false" aria-disabled="false" style="position: relative;"><input class="checkbox multi-select input-xs" type="checkbox" name="val[]" value="180" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"><ins class="iCheck-helper" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"></ins></div></div></td><td class=" sorting_1">22/09/2021 09:20:00</td><td class="">0114</td><td class="">Car Rant</td><td class=""><div class="text-right">200.00</div></td><td class=""><p>Gate Pash</p></td><td class="">Jasim Uddin</td><td class=""></td><td class=""><div class="text-center"><div class="btn-group text-left"><button type="button" class="btn btn-default btn-xs btn-primary dropdown-toggle" data-toggle="dropdown">Actions <span class="caret"></span></button>
        <ul class="dropdown-menu pull-right" role="menu">
            <li><a href="http://localhost/azanholesale/admin/purchases/expense_note/180" data-toggle="modal" data-target="#myModal2"><i class="fa fa-file-text-o"></i> Expense Note</a></li>
            <li><a href="http://localhost/azanholesale/admin/purchases/edit_expense/180" data-toggle="modal" data-target="#myModal"><i class="fa fa-edit"></i> Edit Expense</a></li>
            <li><a href="#" class="po" title="<b>Delete Expense</b>" data-content="<p>Are you sure?</p><a class='btn btn-danger po-delete' href='http://localhost/azanholesale/admin/purchases/delete_expense/180'>Yes I'm sure</a> <button class='btn po-close'>No</button>" rel="popover"><i class="fa fa-trash-o"></i> Delete Expense</a></li>
        </ul>
    </div></div></td></tr><tr class="expense_link" id="179"><td class=""><div class="text-center"><div class="icheckbox_square-blue" aria-checked="false" aria-disabled="false" style="position: relative;"><input class="checkbox multi-select input-xs" type="checkbox" name="val[]" value="179" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"><ins class="iCheck-helper" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"></ins></div></div></td><td class=" sorting_1">22/09/2021 09:20:00</td><td class="">0113</td><td class="">Laborer</td><td class=""><div class="text-right">300.00</div></td><td class=""></td><td class="">Jasim Uddin</td><td class=""></td><td class=""><div class="text-center"><div class="btn-group text-left"><button type="button" class="btn btn-default btn-xs btn-primary dropdown-toggle" data-toggle="dropdown">Actions <span class="caret"></span></button>
        <ul class="dropdown-menu pull-right" role="menu">
            <li><a href="http://localhost/azanholesale/admin/purchases/expense_note/179" data-toggle="modal" data-target="#myModal2"><i class="fa fa-file-text-o"></i> Expense Note</a></li>
            <li><a href="http://localhost/azanholesale/admin/purchases/edit_expense/179" data-toggle="modal" data-target="#myModal"><i class="fa fa-edit"></i> Edit Expense</a></li>
            <li><a href="#" class="po" title="<b>Delete Expense</b>" data-content="<p>Are you sure?</p><a class='btn btn-danger po-delete' href='http://localhost/azanholesale/admin/purchases/delete_expense/179'>Yes I'm sure</a> <button class='btn po-close'>No</button>" rel="popover"><i class="fa fa-trash-o"></i> Delete Expense</a></li>
        </ul>
    </div></div></td></tr><tr class="expense_link" id="178"><td class=""><div class="text-center"><div class="icheckbox_square-blue" aria-checked="false" aria-disabled="false" style="position: relative;"><input class="checkbox multi-select input-xs" type="checkbox" name="val[]" value="178" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"><ins class="iCheck-helper" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"></ins></div></div></td><td class=" sorting_1">22/09/2021 09:20:00</td><td class="">0112</td><td class="">Car Rant</td><td class=""><div class="text-right">100.00</div></td><td class=""><p>Gate Pash</p></td><td class="">Jasim Uddin</td><td class=""></td><td class=""><div class="text-center"><div class="btn-group text-left"><button type="button" class="btn btn-default btn-xs btn-primary dropdown-toggle" data-toggle="dropdown">Actions <span class="caret"></span></button>
        <ul class="dropdown-menu pull-right" role="menu">
            <li><a href="http://localhost/azanholesale/admin/purchases/expense_note/178" data-toggle="modal" data-target="#myModal2"><i class="fa fa-file-text-o"></i> Expense Note</a></li>
            <li><a href="http://localhost/azanholesale/admin/purchases/edit_expense/178" data-toggle="modal" data-target="#myModal"><i class="fa fa-edit"></i> Edit Expense</a></li>
            <li><a href="#" class="po" title="<b>Delete Expense</b>" data-content="<p>Are you sure?</p><a class='btn btn-danger po-delete' href='http://localhost/azanholesale/admin/purchases/delete_expense/178'>Yes I'm sure</a> <button class='btn po-close'>No</button>" rel="popover"><i class="fa fa-trash-o"></i> Delete Expense</a></li>
        </ul>
    </div></div></td></tr><tr class="expense_link" id="177"><td class=""><div class="text-center"><div class="icheckbox_square-blue" aria-checked="false" aria-disabled="false" style="position: relative;"><input class="checkbox multi-select input-xs" type="checkbox" name="val[]" value="177" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"><ins class="iCheck-helper" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"></ins></div></div></td><td class=" sorting_1">22/09/2021 09:20:00</td><td class="">0111</td><td class="">Laborer</td><td class=""><div class="text-right">500.00</div></td><td class=""></td><td class="">Jasim Uddin</td><td class=""></td><td class=""><div class="text-center"><div class="btn-group text-left"><button type="button" class="btn btn-default btn-xs btn-primary dropdown-toggle" data-toggle="dropdown">Actions <span class="caret"></span></button>
        <ul class="dropdown-menu pull-right" role="menu">
            <li><a href="http://localhost/azanholesale/admin/purchases/expense_note/177" data-toggle="modal" data-target="#myModal2"><i class="fa fa-file-text-o"></i> Expense Note</a></li>
            <li><a href="http://localhost/azanholesale/admin/purchases/edit_expense/177" data-toggle="modal" data-target="#myModal"><i class="fa fa-edit"></i> Edit Expense</a></li>
            <li><a href="#" class="po" title="<b>Delete Expense</b>" data-content="<p>Are you sure?</p><a class='btn btn-danger po-delete' href='http://localhost/azanholesale/admin/purchases/delete_expense/177'>Yes I'm sure</a> <button class='btn po-close'>No</button>" rel="popover"><i class="fa fa-trash-o"></i> Delete Expense</a></li>
        </ul>
    </div></div></td></tr><tr class="expense_link" id="176"><td class=""><div class="text-center"><div class="icheckbox_square-blue" aria-checked="false" aria-disabled="false" style="position: relative;"><input class="checkbox multi-select input-xs" type="checkbox" name="val[]" value="176" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"><ins class="iCheck-helper" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"></ins></div></div></td><td class=" sorting_1">22/09/2021 09:15:00</td><td class="">0110</td><td class="">Afternoon Snack</td><td class=""><div class="text-right">500.00</div></td><td class=""></td><td class="">Jasim Uddin</td><td class=""></td><td class=""><div class="text-center"><div class="btn-group text-left"><button type="button" class="btn btn-default btn-xs btn-primary dropdown-toggle" data-toggle="dropdown">Actions <span class="caret"></span></button>
        <ul class="dropdown-menu pull-right" role="menu">
            <li><a href="http://localhost/azanholesale/admin/purchases/expense_note/176" data-toggle="modal" data-target="#myModal2"><i class="fa fa-file-text-o"></i> Expense Note</a></li>
            <li><a href="http://localhost/azanholesale/admin/purchases/edit_expense/176" data-toggle="modal" data-target="#myModal"><i class="fa fa-edit"></i> Edit Expense</a></li>
            <li><a href="#" class="po" title="<b>Delete Expense</b>" data-content="<p>Are you sure?</p><a class='btn btn-danger po-delete' href='http://localhost/azanholesale/admin/purchases/delete_expense/176'>Yes I'm sure</a> <button class='btn po-close'>No</button>" rel="popover"><i class="fa fa-trash-o"></i> Delete Expense</a></li>
        </ul>
    </div></div></td></tr><tr class="expense_link" id="163"><td class=""><div class="text-center"><div class="icheckbox_square-blue" aria-checked="false" aria-disabled="false" style="position: relative;"><input class="checkbox multi-select input-xs" type="checkbox" name="val[]" value="163" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"><ins class="iCheck-helper" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"></ins></div></div></td><td class=" sorting_1">21/09/2021 20:08:00</td><td class="">0101</td><td class="">Laborer</td><td class=""><div class="text-right">360.00</div></td><td class=""></td><td class="">Jasim Uddin</td><td class=""></td><td class=""><div class="text-center"><div class="btn-group text-left"><button type="button" class="btn btn-default btn-xs btn-primary dropdown-toggle" data-toggle="dropdown">Actions <span class="caret"></span></button>
        <ul class="dropdown-menu pull-right" role="menu">
            <li><a href="http://localhost/azanholesale/admin/purchases/expense_note/163" data-toggle="modal" data-target="#myModal2"><i class="fa fa-file-text-o"></i> Expense Note</a></li>
            <li><a href="http://localhost/azanholesale/admin/purchases/edit_expense/163" data-toggle="modal" data-target="#myModal"><i class="fa fa-edit"></i> Edit Expense</a></li>
            <li><a href="#" class="po" title="<b>Delete Expense</b>" data-content="<p>Are you sure?</p><a class='btn btn-danger po-delete' href='http://localhost/azanholesale/admin/purchases/delete_expense/163'>Yes I'm sure</a> <button class='btn po-close'>No</button>" rel="popover"><i class="fa fa-trash-o"></i> Delete Expense</a></li>
        </ul>
    </div></div></td></tr><tr class="expense_link" id="162"><td class=""><div class="text-center"><div class="icheckbox_square-blue" aria-checked="false" aria-disabled="false" style="position: relative;"><input class="checkbox multi-select input-xs" type="checkbox" name="val[]" value="162" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"><ins class="iCheck-helper" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"></ins></div></div></td><td class=" sorting_1">21/09/2021 20:07:00</td><td class="">0100</td><td class="">Afternoon Snack</td><td class=""><div class="text-right">1,050.00</div></td><td class=""></td><td class="">Jasim Uddin</td><td class=""></td><td class=""><div class="text-center"><div class="btn-group text-left"><button type="button" class="btn btn-default btn-xs btn-primary dropdown-toggle" data-toggle="dropdown">Actions <span class="caret"></span></button>
        <ul class="dropdown-menu pull-right" role="menu">
            <li><a href="http://localhost/azanholesale/admin/purchases/expense_note/162" data-toggle="modal" data-target="#myModal2"><i class="fa fa-file-text-o"></i> Expense Note</a></li>
            <li><a href="http://localhost/azanholesale/admin/purchases/edit_expense/162" data-toggle="modal" data-target="#myModal"><i class="fa fa-edit"></i> Edit Expense</a></li>
            <li><a href="#" class="po" title="<b>Delete Expense</b>" data-content="<p>Are you sure?</p><a class='btn btn-danger po-delete' href='http://localhost/azanholesale/admin/purchases/delete_expense/162'>Yes I'm sure</a> <button class='btn po-close'>No</button>" rel="popover"><i class="fa fa-trash-o"></i> Delete Expense</a></li>
        </ul>
    </div></div></td></tr><tr class="expense_link" id="175"><td class=""><div class="text-center"><div class="icheckbox_square-blue" aria-checked="false" aria-disabled="false" style="position: relative;"><input class="checkbox multi-select input-xs" type="checkbox" name="val[]" value="175" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"><ins class="iCheck-helper" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"></ins></div></div></td><td class=" sorting_1">21/09/2021 09:15:00</td><td class="">Younus</td><td class="">Car Gash</td><td class=""><div class="text-right">505.00</div></td><td class=""></td><td class="">Jasim Uddin</td><td class=""></td><td class=""><div class="text-center"><div class="btn-group text-left"><button type="button" class="btn btn-default btn-xs btn-primary dropdown-toggle" data-toggle="dropdown">Actions <span class="caret"></span></button>
        <ul class="dropdown-menu pull-right" role="menu">
            <li><a href="http://localhost/azanholesale/admin/purchases/expense_note/175" data-toggle="modal" data-target="#myModal2"><i class="fa fa-file-text-o"></i> Expense Note</a></li>
            <li><a href="http://localhost/azanholesale/admin/purchases/edit_expense/175" data-toggle="modal" data-target="#myModal"><i class="fa fa-edit"></i> Edit Expense</a></li>
            <li><a href="#" class="po" title="<b>Delete Expense</b>" data-content="<p>Are you sure?</p><a class='btn btn-danger po-delete' href='http://localhost/azanholesale/admin/purchases/delete_expense/175'>Yes I'm sure</a> <button class='btn po-close'>No</button>" rel="popover"><i class="fa fa-trash-o"></i> Delete Expense</a></li>
        </ul>
    </div></div></td></tr><tr class="expense_link" id="174"><td class=""><div class="text-center"><div class="icheckbox_square-blue" aria-checked="false" aria-disabled="false" style="position: relative;"><input class="checkbox multi-select input-xs" type="checkbox" name="val[]" value="174" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"><ins class="iCheck-helper" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"></ins></div></div></td><td class=" sorting_1">21/09/2021 09:15:00</td><td class="">0109</td><td class="">Buy Accossories</td><td class=""><div class="text-right">840.00</div></td><td class=""><p>A4 Paper</p></td><td class="">Jasim Uddin</td><td class=""></td><td class=""><div class="text-center"><div class="btn-group text-left"><button type="button" class="btn btn-default btn-xs btn-primary dropdown-toggle" data-toggle="dropdown">Actions <span class="caret"></span></button>
        <ul class="dropdown-menu pull-right" role="menu">
            <li><a href="http://localhost/azanholesale/admin/purchases/expense_note/174" data-toggle="modal" data-target="#myModal2"><i class="fa fa-file-text-o"></i> Expense Note</a></li>
            <li><a href="http://localhost/azanholesale/admin/purchases/edit_expense/174" data-toggle="modal" data-target="#myModal"><i class="fa fa-edit"></i> Edit Expense</a></li>
            <li><a href="#" class="po" title="<b>Delete Expense</b>" data-content="<p>Are you sure?</p><a class='btn btn-danger po-delete' href='http://localhost/azanholesale/admin/purchases/delete_expense/174'>Yes I'm sure</a> <button class='btn po-close'>No</button>" rel="popover"><i class="fa fa-trash-o"></i> Delete Expense</a></li>
        </ul>
    </div></div></td></tr><tr class="expense_link" id="173"><td class=""><div class="text-center"><div class="icheckbox_square-blue" aria-checked="false" aria-disabled="false" style="position: relative;"><input class="checkbox multi-select input-xs" type="checkbox" name="val[]" value="173" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"><ins class="iCheck-helper" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"></ins></div></div></td><td class=" sorting_1">21/09/2021 09:15:00</td><td class="">Rasel</td><td class="">Car Service</td><td class=""><div class="text-right">750.00</div></td><td class=""><p>Bike Service + Fuel</p></td><td class="">Jasim Uddin</td><td class=""></td><td class=""><div class="text-center"><div class="btn-group text-left"><button type="button" class="btn btn-default btn-xs btn-primary dropdown-toggle" data-toggle="dropdown">Actions <span class="caret"></span></button>
        <ul class="dropdown-menu pull-right" role="menu">
            <li><a href="http://localhost/azanholesale/admin/purchases/expense_note/173" data-toggle="modal" data-target="#myModal2"><i class="fa fa-file-text-o"></i> Expense Note</a></li>
            <li><a href="http://localhost/azanholesale/admin/purchases/edit_expense/173" data-toggle="modal" data-target="#myModal"><i class="fa fa-edit"></i> Edit Expense</a></li>
            <li><a href="#" class="po" title="<b>Delete Expense</b>" data-content="<p>Are you sure?</p><a class='btn btn-danger po-delete' href='http://localhost/azanholesale/admin/purchases/delete_expense/173'>Yes I'm sure</a> <button class='btn po-close'>No</button>" rel="popover"><i class="fa fa-trash-o"></i> Delete Expense</a></li>
        </ul>
    </div></div></td></tr><tr class="expense_link" id="172"><td class=""><div class="text-center"><div class="icheckbox_square-blue" aria-checked="false" aria-disabled="false" style="position: relative;"><input class="checkbox multi-select input-xs" type="checkbox" name="val[]" value="172" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"><ins class="iCheck-helper" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"></ins></div></div></td><td class=" sorting_1">21/09/2021 09:10:00</td><td class="">Rasel</td><td class="">Fuel &amp; Mobil</td><td class=""><div class="text-right">300.00</div></td><td class=""></td><td class="">Jasim Uddin</td><td class=""></td><td class=""><div class="text-center"><div class="btn-group text-left"><button type="button" class="btn btn-default btn-xs btn-primary dropdown-toggle" data-toggle="dropdown">Actions <span class="caret"></span></button>
        <ul class="dropdown-menu pull-right" role="menu">
            <li><a href="http://localhost/azanholesale/admin/purchases/expense_note/172" data-toggle="modal" data-target="#myModal2"><i class="fa fa-file-text-o"></i> Expense Note</a></li>
            <li><a href="http://localhost/azanholesale/admin/purchases/edit_expense/172" data-toggle="modal" data-target="#myModal"><i class="fa fa-edit"></i> Edit Expense</a></li>
            <li><a href="#" class="po" title="<b>Delete Expense</b>" data-content="<p>Are you sure?</p><a class='btn btn-danger po-delete' href='http://localhost/azanholesale/admin/purchases/delete_expense/172'>Yes I'm sure</a> <button class='btn po-close'>No</button>" rel="popover"><i class="fa fa-trash-o"></i> Delete Expense</a></li>
        </ul>
    </div></div></td></tr></tbody></table><div class="row"><div class="col-md-6 text-left"><div class="dataTables_info" id="EXPData_info">Showing 1 to 25 of 189 entries</div></div><div class="col-md-6 text-right"><div class="dataTables_paginate paging_bootstrap"><ul class="pagination pagination-sm"><li class="prev disabled"><a href="#"> &lt; Previous</a></li><li class="active"><a href="#">1</a></li><li><a href="#">2</a></li><li><a href="#">3</a></li><li><a href="#">4</a></li><li><a href="#">5</a></li><li class="next"><a href="#">Next &gt; </a></li></ul></div></div></div></div>
                </div>
            </div>
        </div>
    </div>
</div>
<div style="display: none;">
    <input type="hidden" name="form_action" value="" id="form_action" />
    <input type="submit" name="submit" value="submit" id="action-form-submit" />
</div>


<div class="modal fade" id="modalSubscriptionForm" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title w-100 font-weight-bold">Add  EXPENSE</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body mx-6">
                <p>Please fill in the information below. The field labels marked with * are required input fields.
                </p>
            </div>
            <form action="#" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body mx-3">
                    <div class="md-form mb-4">
                        <label data-error="wrong" data-success="right" for="date" >Date</label>
                        <input type="date" id="date" name="date" class="form-control validate" required>
                    </div>

                    <div class="md-form mb-4">
                        <label data-error="wrong" data-success="right" for="reference">Reference</label>
                        <input type="text" id="reference" name="reference" class="form-control validate" required>
                    </div>

                    <div class="md-form mb-4">
                        <label for="parent_id">Parent Category</label>
                        <select id="parent_id" name="parent_id" class="form-control">
                            <option >Select Category</option>
                            <option >Select Category</option>
                            <option >Select Category</option>
                            <option >Select Category</option>
                            {{-- @foreach ($parent_categories as $parent_category)
                                <option value="{{ $parent_category->id }}">{{ $parent_category->name }}
                                </option>
                            @endforeach --}}

                        </select>
                     </div>
                     <div class="md-form mb-4">
                        <label for="parent_id">Warehouse</label>
                        <select id="parent_id" name="parent_id" class="form-control">
                            <option >Select Warehouse</option>
                            <option >Select Warehouse</option>
                            <option >Select Warehouse</option>
                            <option >Select Warehouse</option>
                            {{-- @foreach ($parent_categories as $parent_category)
                                <option value="{{ $parent_category->id }}">{{ $parent_category->name }}
                                </option>
                            @endforeach --}}

                        </select>
                     </div>
                     <div class="md-form mb-4">
                        <label data-error="wrong" data-success="right" for="amount">Amount</label>
                        <input type="text" id="amount" name="amount" class="form-control validate" required>
                    </div>
                    <div class="md-form mb-4">
                        <label data-error="wrong" data-success="right" for="attachment">Attachment</label>
                        <input type="file" value="" id="attachment" name="attachment" class="form-control validate">
                    </div>
                    <label data-error="wrong" data-success="right" for="note">Note</label>
                    <div class="md-form mb-4">
                            <textarea class="form-control" name="note" id="note" cols="75" rows="10"></textarea>
                    </div>

                </div>
                <div class="modal-footer d-flex justify-content-center">
                    <button class="btn btn-primary">Add Category</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
=======
@section('title')
    Expenses
@endsection
@push('styles')

@endpush
@section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="http://localhost/azanwholesale/">Home</a></li>
                <li class="active">Expenses</li>
                <li class="right_log hidden-xs">
                    Your IP Address ::1 <span class="hidden-sm">( Last login at: 14/11/2021 18:13 )</span> </li>
            </ul>
        </div>
    </div>
    <div class="row">
        <div class="col-lg-12">
            <div class="alerts-con"></div>

            <div class="box">
                <div class="box-header">
                    <h2 class="blue"><i class="fa-fw fa fa-dollar"></i>Expenses</h2>

                    <div class="box-icon">
                        <ul class="btn-tasks">
                            <li class="dropdown">
                                <a data-toggle="dropdown" class="dropdown-toggle" href="#">
                                    <i class="icon fa fa-tasks tip" data-placement="left" title=""
                                        data-original-title="Actions"></i>
                                </a>
                                <ul class="dropdown-menu pull-right tasks-menus" role="menu" aria-labelledby="dLabel">
                                    <li>
                                        <a href="http://localhost/azanwholesale/admin/purchases/add_expense"
                                            data-toggle="modal" data-target="#myModal">
                                            <i class="fa fa-plus-circle"></i> Add Expense </a>
                                    </li>
                                    <li>
                                        <a href="#" id="excel" data-action="export_excel">
                                            <i class="fa fa-file-excel-o"></i> Export to Excel file </a>
                                    </li>
                                    <li class="divider"></li>
                                    <li>
                                        <a href="#" class="bpo" title="<b>Delete Expenses</b>"
                                            data-content="<p>Are you sure?</p><button type='button' class='btn btn-danger' id='delete' data-action='delete'>Yes I'm sure</a> <button class='btn bpo-close'>No</button>"
                                            data-html="true" data-placement="left">
                                            <i class="fa fa-trash-o"></i> Delete Expenses </a>
                                    </li>
                                </ul>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="box-content">
                    <div class="row">
                        <div class="col-lg-12">

                            <p class="introtext">Please use the table below to navigate or filter the results. You
                                can download the table as excel and pdf.</p>

                            <div class="table-responsive">
                                <table class="table table-bordered table-hover table-striped" id="myTable">
                                    <thead>
                                        <tr>
                                            <th>Date</th>
                                            <th>Reference No</th>
                                            <th>Supplier</th>
                                            <th>Purchase Status</th>
                                            <th>Grand Total</th>
                                            <th>Paid</th>
                                            <th>Balance</th>
                                            <th>Payment Status</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>Date</td>
                                            <td>Reference No</td>
                                            <td>Supplier</td>
                                            <td>Purchase Status</td>
                                            <td>Grand Total</td>
                                            <td>Paid</td>
                                            <td>Balance</td>
                                            <td>Payment Status</td>
                                            <td>Actions</td>
                                        </tr>
                                        <tr>
                                            <td>Date</td>
                                            <td>Reference No</td>
                                            <td>Supplier</td>
                                            <td>Purchase Status</td>
                                            <td>Grand Total</td>
                                            <td>Paid</td>
                                            <td>Balance</td>
                                            <td>Payment Status</td>
                                            <td>Actions</td>
                                        </tr>
                                        <tr>
                                            <td>Date</td>
                                            <td>Reference No</td>
                                            <td>Supplier</td>
                                            <td>Purchase Status</td>
                                            <td>Grand Total</td>
                                            <td>Paid</td>
                                            <td>Balance</td>
                                            <td>Payment Status</td>
                                            <td>Actions</td>
                                        </tr>
                                        <tr>
                                            <td>Date</td>
                                            <td>Reference No</td>
                                            <td>Supplier</td>
                                            <td>Purchase Status</td>
                                            <td>Grand Total</td>
                                            <td>Paid</td>
                                            <td>Balance</td>
                                            <td>Payment Status</td>
                                            <td>Actions</td>
                                        </tr>
                                        <tr>
                                            <td>Date</td>
                                            <td>Reference No</td>
                                            <td>Supplier</td>
                                            <td>Purchase Status</td>
                                            <td>Grand Total</td>
                                            <td>Paid</td>
                                            <td>Balance</td>
                                            <td>Payment Status</td>
                                            <td>Actions</td>
                                        </tr>
                                        <tr>
                                            <td>Date</td>
                                            <td>Reference No</td>
                                            <td>Supplier</td>
                                            <td>Purchase Status</td>
                                            <td>Grand Total</td>
                                            <td>Paid</td>
                                            <td>Balance</td>
                                            <td>Payment Status</td>
                                            <td>Actions</td>
                                        </tr>
                                        <tr>
                                            <td>Date</td>
                                            <td>Reference No</td>
                                            <td>Supplier</td>
                                            <td>Purchase Status</td>
                                            <td>Grand Total</td>
                                            <td>Paid</td>
                                            <td>Balance</td>
                                            <td>Payment Status</td>
                                            <td>Actions</td>
                                        </tr>
                                        <tr>
                                            <td>Date</td>
                                            <td>Reference No</td>
                                            <td>Supplier</td>
                                            <td>Purchase Status</td>
                                            <td>Grand Total</td>
                                            <td>Paid</td>
                                            <td>Balance</td>
                                            <td>Payment Status</td>
                                            <td>Actions</td>
                                        </tr>
                                        <tr>
                                            <td>Date</td>
                                            <td>Reference No</td>
                                            <td>Supplier</td>
                                            <td>Purchase Status</td>
                                            <td>Grand Total</td>
                                            <td>Paid</td>
                                            <td>Balance</td>
                                            <td>Payment Status</td>
                                            <td>Actions</td>
                                        </tr>
                                        <tr>
                                            <td>Date</td>
                                            <td>Reference No</td>
                                            <td>Supplier</td>
                                            <td>Purchase Status</td>
                                            <td>Grand Total</td>
                                            <td>Paid</td>
                                            <td>Balance</td>
                                            <td>Payment Status</td>
                                            <td>Actions</td>
                                        </tr>
                                        <tr>
                                            <td>Date</td>
                                            <td>Reference No</td>
                                            <td>Supplier</td>
                                            <td>Purchase Status</td>
                                            <td>Grand Total</td>
                                            <td>Paid</td>
                                            <td>Balance</td>
                                            <td>Payment Status</td>
                                            <td>Actions</td>
                                        </tr>
                                        <tr>
                                            <td>Date</td>
                                            <td>Reference No</td>
                                            <td>Supplier</td>
                                            <td>Purchase Status</td>
                                            <td>Grand Total</td>
                                            <td>Paid</td>
                                            <td>Balance</td>
                                            <td>Payment Status</td>
                                            <td>Actions</td>
                                        </tr>
                                        <tr>
                                            <td>Date</td>
                                            <td>Reference No</td>
                                            <td>Supplier</td>
                                            <td>Purchase Status</td>
                                            <td>Grand Total</td>
                                            <td>Paid</td>
                                            <td>Balance</td>
                                            <td>Payment Status</td>
                                            <td>Actions</td>
                                        </tr>
                                        <tr>
                                            <td>Date</td>
                                            <td>Reference No</td>
                                            <td>Supplier</td>
                                            <td>Purchase Status</td>
                                            <td>Grand Total</td>
                                            <td>Paid</td>
                                            <td>Balance</td>
                                            <td>Payment Status</td>
                                            <td>Actions</td>
                                        </tr>
                                        <tr>
                                            <td>Date</td>
                                            <td>Reference No</td>
                                            <td>Supplier</td>
                                            <td>Purchase Status</td>
                                            <td>Grand Total</td>
                                            <td>Paid</td>
                                            <td>Balance</td>
                                            <td>Payment Status</td>
                                            <td>Actions</td>
                                        </tr>
                                        <tr>
                                            <td>Date</td>
                                            <td>Reference No</td>
                                            <td>Supplier</td>
                                            <td>Purchase Status</td>
                                            <td>Grand Total</td>
                                            <td>Paid</td>
                                            <td>Balance</td>
                                            <td>Payment Status</td>
                                            <td>Actions</td>
                                        </tr>
                                        <tr>
                                            <td>Date</td>
                                            <td>Reference No</td>
                                            <td>Supplier</td>
                                            <td>Purchase Status</td>
                                            <td>Grand Total</td>
                                            <td>Paid</td>
                                            <td>Balance</td>
                                            <td>Payment Status</td>
                                            <td>Actions</td>
                                        </tr>
                                        <tr>
                                            <td>Date</td>
                                            <td>Reference No</td>
                                            <td>Supplier</td>
                                            <td>Purchase Status</td>
                                            <td>Grand Total</td>
                                            <td>Paid</td>
                                            <td>Balance</td>
                                            <td>Payment Status</td>
                                            <td>Actions</td>
                                        </tr>
                                        <tr>
                                            <td>Date</td>
                                            <td>Reference No</td>
                                            <td>Supplier</td>
                                            <td>Purchase Status</td>
                                            <td>Grand Total</td>
                                            <td>Paid</td>
                                            <td>Balance</td>
                                            <td>Payment Status</td>
                                            <td>Actions</td>
                                        </tr>
                                        <tr>
                                            <td>Date</td>
                                            <td>Reference No</td>
                                            <td>Supplier</td>
                                            <td>Purchase Status</td>
                                            <td>Grand Total</td>
                                            <td>Paid</td>
                                            <td>Balance</td>
                                            <td>Payment Status</td>
                                            <td>Actions</td>
                                        </tr>
                                        <tr>
                                            <td>Date</td>
                                            <td>Reference No</td>
                                            <td>Supplier</td>
                                            <td>Purchase Status</td>
                                            <td>Grand Total</td>
                                            <td>Paid</td>
                                            <td>Balance</td>
                                            <td>Payment Status</td>
                                            <td>Actions</td>
                                        </tr>
                                        <tr>
                                            <td>Date</td>
                                            <td>Reference No</td>
                                            <td>Supplier</td>
                                            <td>Purchase Status</td>
                                            <td>Grand Total</td>
                                            <td>Paid</td>
                                            <td>Balance</td>
                                            <td>Payment Status</td>
                                            <td>Actions</td>
                                        </tr>
                                        <tr>
                                            <td>Date</td>
                                            <td>Reference No</td>
                                            <td>Supplier</td>
                                            <td>Purchase Status</td>
                                            <td>Grand Total</td>
                                            <td>Paid</td>
                                            <td>Balance</td>
                                            <td>Payment Status</td>
                                            <td>Actions</td>
                                        </tr>
                                        <tr>
                                            <td>Date</td>
                                            <td>Reference No</td>
                                            <td>Supplier</td>
                                            <td>Purchase Status</td>
                                            <td>Grand Total</td>
                                            <td>Paid</td>
                                            <td>Balance</td>
                                            <td>Payment Status</td>
                                            <td>Actions</td>
                                        </tr>
                                        <tr>
                                            <td>Date</td>
                                            <td>Reference No</td>
                                            <td>Supplier</td>
                                            <td>Purchase Status</td>
                                            <td>Grand Total</td>
                                            <td>Paid</td>
                                            <td>Balance</td>
                                            <td>Payment Status</td>
                                            <td>Actions</td>
                                        </tr>
                                        <tr>
                                            <td>Date</td>
                                            <td>Reference No</td>
                                            <td>Supplier</td>
                                            <td>Purchase Status</td>
                                            <td>Grand Total</td>
                                            <td>Paid</td>
                                            <td>Balance</td>
                                            <td>Payment Status</td>
                                            <td>Actions</td>
                                        </tr>
                                        <tr>
                                            <td>Date</td>
                                            <td>Reference No</td>
                                            <td>Supplier</td>
                                            <td>Purchase Status</td>
                                            <td>Grand Total</td>
                                            <td>Paid</td>
                                            <td>Balance</td>
                                            <td>Payment Status</td>
                                            <td>Actions</td>
                                        </tr>
                                    </tbody>
                                </table>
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
            <div class="clearfix"></div>
        </div>
    </div>
@endsection
@push('scripts')

    <script>
        $(document).ready(function() {
            $('#myTable').DataTable();
        });
    </script>
@endpush
>>>>>>> dd94d5e8ffe188ef8a1b692781d78a4761a17a4b
