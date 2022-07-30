@extends('admin.layouts.master')
@section('title')
    Brand Report
@endsection
@section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="#">Home</a></li>
                <li><a href="#">Brand Report</a></li>
                <li class="active">Brand Report </li>
                <li class="right_log hidden-xs">
                    Your IP Address ::1 <span class="hidden-sm">( Last login at: 04/11/2021 15:11 )</span> </li>
            </ul>
        </div>
    </div>
    <div class="box">
        <div class="box-header">
            <h2 class="blue">
                <i class="fa-fw fa fa-cubes"></i>Brands Report
            </h2>

            <div class="box-icon">
                <ul class="btn-tasks">
                    <li class="dropdown">
                        <a href="#" class="toggle_up tip" title="" data-original-title="Hide Form">
                            <i class="icon fa fa-toggle-up"></i>
                        </a>
                    </li>
                    <li class="dropdown">
                        <a href="#" class="toggle_down tip" title="" data-original-title="Show Form">
                            <i class="icon fa fa-toggle-down"></i>
                        </a>
                    </li>
                </ul>
            </div>
            <div class="box-icon">
                <ul class="btn-tasks">
                    <li class="dropdown">
                        <a href="#" id="xls" class="tip" title=""
                            data-original-title="Download as XLS">
                            <i class="icon fa fa-file-excel-o"></i>
                        </a>
                    </li>
                    <li class="dropdown">
                        <a href="#" id="image" class="tip" title="" data-original-title="Save as Image">
                            <i class="icon fa fa-file-picture-o"></i>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
        <div class="box-content">
            <div class="row">
                <div class="col-lg-12">

                    <p class="introtext">Please customize the report below</p>

                    <div id="form" style="display: block;">

                        <form action="http://localhost/azanholesale/admin/reports/brands" method="post"
                            accept-charset="utf-8">
                            <input type="hidden" name="token" value="7a24556802f0b16a8a057b5d8c1a42fe" class="input-xs">
                            <div class="row">

                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label for="brand">Brand</label>
                                        <div class="select2-container form-control select input-xs" id="s2id_brand"
                                            style="width:100%"><a href="javascript:void(0)" class="select2-choice"
                                                tabindex="-1"> <span class="select2-chosen" id="select2-chosen-1">Select
                                                    Brand</span><abbr class="select2-search-choice-close"></abbr> <span
                                                    class="select2-arrow" role="presentation"><b
                                                        role="presentation"></b></span></a><label for="s2id_autogen1"
                                                class="select2-offscreen">Brand</label><input
                                                class="select2-focusser select2-offscreen input-xs" type="text"
                                                aria-haspopup="true" role="button" aria-labelledby="select2-chosen-1"
                                                id="s2id_autogen1">
                                            <div class="select2-drop select2-display-none select2-with-searchbox">
                                                <div class="select2-search"> <label for="s2id_autogen1_search"
                                                        class="select2-offscreen">Brand</label> <input type="text"
                                                        autocomplete="off" autocorrect="off" autocapitalize="off"
                                                        spellcheck="false" class="select2-input input-xs" role="combobox"
                                                        aria-expanded="true" aria-autocomplete="list"
                                                        aria-owns="select2-results-1" id="s2id_autogen1_search"
                                                        placeholder=""> </div>
                                                <ul class="select2-results" role="listbox" id="select2-results-1"> </ul>
                                            </div>
                                        </div><select name="brand" class="form-control select input-xs" id="brand"
                                            placeholder="Select Brand" style="width: 100%; display: none;" tabindex="-1"
                                            title="Brand">
                                            <option value="" selected="selected">Select Brand</option>
                                            <option value="1">Garnier</option>
                                            <option value="2">Cerave</option>
                                            <option value="4">The Body Shop</option>
                                            <option value="5">OGX</option>

                                        </select>
                                    </div>
                                </div>

                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label class="control-label" for="warehouse">Warehouse</label>
                                        <div class="select2-container form-control select input-xs" id="s2id_warehouse"><a
                                                href="javascript:void(0)" class="select2-choice" tabindex="-1"> <span
                                                    class="select2-chosen" id="select2-chosen-2">Select
                                                    Warehouse</span><abbr class="select2-search-choice-close"></abbr> <span
                                                    class="select2-arrow" role="presentation"><b
                                                        role="presentation"></b></span></a><label for="s2id_autogen2"
                                                class="select2-offscreen">Warehouse</label><input
                                                class="select2-focusser select2-offscreen input-xs" type="text"
                                                aria-haspopup="true" role="button" aria-labelledby="select2-chosen-2"
                                                id="s2id_autogen2">
                                            <div class="select2-drop select2-display-none select2-with-searchbox">
                                                <div class="select2-search"> <label for="s2id_autogen2_search"
                                                        class="select2-offscreen">Warehouse</label> <input type="text"
                                                        autocomplete="off" autocorrect="off" autocapitalize="off"
                                                        spellcheck="false" class="select2-input input-xs" role="combobox"
                                                        aria-expanded="true" aria-autocomplete="list"
                                                        aria-owns="select2-results-2" id="s2id_autogen2_search"
                                                        placeholder=""> </div>
                                                <ul class="select2-results" role="listbox" id="select2-results-2"> </ul>
                                            </div>
                                        </div><select name="warehouse" class="form-control select input-xs"
                                            id="warehouse" data-placeholder="Select Warehouse" tabindex="-1"
                                            title="Warehouse" style="display: none;">
                                            <option value="" selected="selected">Select Warehouse</option>
                                            <option value="6">Azan Wholesale</option>
                                            <option value="7">Eurasia Supplies</option>
                                            <option value="8">Shop Eurasia Supplies</option>
                                            <option value="9">Eurasia SKS Shop</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label for="start_date">Start Date</label> <input type="text"
                                            name="start_date" value="" class="form-control datetime input-xs"
                                            id="start_date">
                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label for="end_date">End Date</label> <input type="text" name="end_date"
                                            value="" class="form-control datetime input-xs" id="end_date">
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <div class="controls"> <input type="submit" name="submit_report" value="Submit"
                                        class="btn btn-primary input-xs">
                                </div>
                            </div>
                        </form>
                    </div>

                    <div class="clearfix"></div>

                    <div class="table-responsive">
                        <div id="PrRData_wrapper" class="dataTables_wrapper form-inline" role="grid">
                            <div class="row">
                                <div class="col-md-6 text-left">
                                    <div id="PrRData_length" class="dataTables_length"><label>Show <div
                                                class="select2-container select input-xs" id="s2id_autogen3"><a
                                                    href="javascript:void(0)" class="select2-choice" tabindex="-1">
                                                    <span class="select2-chosen" id="select2-chosen-4">25</span><abbr
                                                        class="select2-search-choice-close"></abbr> <span
                                                        class="select2-arrow" role="presentation"><b
                                                            role="presentation"></b></span></a><label for="s2id_autogen4"
                                                    class="select2-offscreen"></label><input
                                                    class="select2-focusser select2-offscreen input-xs" type="text"
                                                    aria-haspopup="true" role="button"
                                                    aria-labelledby="select2-chosen-4" id="s2id_autogen4">
                                                <div class="select2-drop select2-display-none select2-with-searchbox">
                                                    <div class="select2-search"> <label for="s2id_autogen4_search"
                                                            class="select2-offscreen"></label> <input type="text"
                                                            autocomplete="off" autocorrect="off" autocapitalize="off"
                                                            spellcheck="false" class="select2-input input-xs"
                                                            role="combobox" aria-expanded="true" aria-autocomplete="list"
                                                            aria-owns="select2-results-4" id="s2id_autogen4_search"
                                                            placeholder=""> </div>
                                                    <ul class="select2-results" role="listbox" id="select2-results-4">
                                                    </ul>
                                                </div>
                                            </div><select size="1" name="PrRData_length" aria-controls="PrRData"
                                                tabindex="-1" title="" class="select input-xs"
                                                style="display: none;">
                                                <option value="10">10</option>
                                                <option value="25" selected="selected">25</option>
                                                <option value="50">50</option>
                                                <option value="100">100</option>
                                                <option value="-1">All</option>
                                            </select> </label></div>
                                </div>
                                <div class="col-md-6 text-right">
                                    <div class="dataTables_filter" id="PrRData_filter"><label>Search <input
                                                type="text" aria-controls="PrRData" class="input-xs"></label></div>
                                </div>
                                <div id="PrRData_processing" class="dataTables_processing" style="visibility: hidden;">
                                    Processing...</div>
                            </div>
                            <table id="PrRData"
                                class="table table-striped table-bordered table-condensed table-hover dfTable reports-table dataTable"
                                style="margin-bottom:5px;" aria-describedby="PrRData_info">
                                <thead>
                                    <tr class="active" role="row">
                                        <th class="sorting_asc" role="columnheader" tabindex="0"
                                            aria-controls="PrRData" rowspan="1" colspan="1"
                                            aria-label="Brand: activate to sort column ascending" style="width: 163px;">
                                            Brand</th>
                                        <th class="sorting" role="columnheader" tabindex="0" aria-controls="PrRData"
                                            rowspan="1" colspan="1"
                                            aria-label="Purchased: activate to sort column ascending"
                                            style="width: 373px;">Purchased</th>
                                        <th class="sorting" role="columnheader" tabindex="0" aria-controls="PrRData"
                                            rowspan="1" colspan="1"
                                            aria-label="Sold: activate to sort column ascending" style="width: 163px;">
                                            Sold</th>
                                        <th class="sorting" role="columnheader" tabindex="0" aria-controls="PrRData"
                                            rowspan="1" colspan="1"
                                            aria-label="Purchased Amount: activate to sort column ascending"
                                            style="width: 163px;">Purchased Amount</th>
                                        <th class="sorting" role="columnheader" tabindex="0" aria-controls="PrRData"
                                            rowspan="1" colspan="1"
                                            aria-label="Sold Amount: activate to sort column ascending"
                                            style="width: 163px;">Sold Amount</th>
                                        <th class="sorting" role="columnheader" tabindex="0" aria-controls="PrRData"
                                            rowspan="1" colspan="1"
                                            aria-label="Profit and/or Loss: activate to sort column ascending"
                                            style="width: 163px;">Profit and/or Loss</th>
                                    </tr>
                                </thead>

                                <tfoot class="dtFilter">
                                    <tr class="active">
                                        <th rowspan="1" colspan="1">
                                            <div id="dtFilter-filter-wrapper--PrRData-0" class="dtFilter-filter-wrapper">
                                                <input type="text" id="dtFilter-filter--PrRData-0"
                                                    class="dtFilter-filter input-xs"
                                                    onmousedown="dtFilter.stopPropagation(event);"
                                                    onclick="dtFilter.stopPropagation(event);" placeholder="[Brand]"
                                                    filter_match_mode="contains"
                                                    onkeyup="dtFilter.textKeyUP('-PrRData', '0');"><button type="button"
                                                    id="dtFilter-filter--PrRData-0-reset"
                                                    onmousedown="dtFilter.stopPropagation(event);"
                                                    onclick="dtFilter.stopPropagation(event);dtFilter.textKeyUP('-PrRData', '0', 'clear'); return false;"
                                                    class="dtFilter-filter-reset-button">x</button>
                                            </div>
                                        </th>
                                        <th rowspan="1" colspan="1">
                                            <div class="text-center">20,968.00</div>
                                        </th>
                                        <th rowspan="1" colspan="1">
                                            <div class="text-center">3,835.00</div>
                                        </th>
                                        <th rowspan="1" colspan="1">
                                            <div class="text-right">11,299,405.00</div>
                                        </th>
                                        <th rowspan="1" colspan="1">
                                            <div class="text-right">2,519,928.00</div>
                                        </th>
                                        <th rowspan="1" colspan="1">
                                            <div class="text-right">-8,779,477.00</div>
                                        </th>
                                    </tr>
                                </tfoot>
                                <tbody role="alert" aria-live="polite" aria-relevant="all">
                                    <tr class="odd">
                                        <td class=" sorting_1">3DAMO</td>
                                        <td class="">
                                            <div class="text-center">5.00</div>
                                        </td>
                                        <td class="">
                                            <div class="text-center">2.00</div>
                                        </td>
                                        <td class="">
                                            <div class="text-right">3,550.00</div>
                                        </td>
                                        <td class="">
                                            <div class="text-right">2,450.00</div>
                                        </td>
                                        <td class="">
                                            <div class="text-right">-1,100.00</div>
                                        </td>
                                    </tr>
                                    <tr class="even">
                                        <td class=" sorting_1">3W Clinic</td>
                                        <td class="">
                                            <div class="text-center">361.00</div>
                                        </td>
                                        <td class="">
                                            <div class="text-center">72.00</div>
                                        </td>
                                        <td class="">
                                            <div class="text-right">201,910.00</div>
                                        </td>
                                        <td class="">
                                            <div class="text-right">42,630.00</div>
                                        </td>
                                        <td class="">
                                            <div class="text-right">-159,280.00</div>
                                        </td>
                                    </tr>

                                </tbody>
                            </table>
                            <div class="row">
                                <div class="col-md-6 text-left">
                                    <div class="dataTables_info" id="PrRData_info">Showing 1 to 25 of 452 entries</div>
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
@push('scripts')
@endpush
