@extends('admin.layouts.master')
@section('title')
    Customer Report
@endsection
@section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="#">Home</a></li>
                <li><a href="#">Customer Report</a></li>
                <li class="active">Customer Report </li>
                <li class="right_log hidden-xs">
                    Your IP Address ::1 <span class="hidden-sm">( Last login at: 04/11/2021 15:11 )</span> </li>
            </ul>
        </div>
    </div>
    <div class="box">
        <div class="box-header">
            <h2 class="blue"><i class="fa-fw fa fa-users"></i>Customers</h2>

            <div class="box-icon">
                <ul class="btn-tasks">
                    <li class="dropdown"><a href="#" id="xls" class="tip" title=""
                            data-original-title="Download as XLS"><i class="icon fa fa-file-excel-o"></i></a></li>
                    <li class="dropdown"><a href="#" id="image" class="tip" title=""
                            data-original-title="Save as Image"><i class="icon fa fa-file-picture-o"></i></a></li>
                </ul>
            </div>
        </div>
        <div class="box-content">
            <div class="row">
                <div class="col-lg-12">

                    <p class="introtext">Please click view report to check the customer report.</p>

                    <div class="table-responsive">
                        <div id="CusData_wrapper" class="dataTables_wrapper form-inline" role="grid">
                            <div class="row">
                                <div class="col-md-6 text-left">
                                    <div id="CusData_length" class="dataTables_length"><label>Show <div
                                                class="select2-container select input-xs" id="s2id_autogen1"><a
                                                    href="javascript:void(0)" class="select2-choice" tabindex="-1"> <span
                                                        class="select2-chosen" id="select2-chosen-2">25</span><abbr
                                                        class="select2-search-choice-close"></abbr> <span
                                                        class="select2-arrow" role="presentation"><b
                                                            role="presentation"></b></span></a><label for="s2id_autogen2"
                                                    class="select2-offscreen"></label><input
                                                    class="select2-focusser select2-offscreen input-xs" type="text"
                                                    aria-haspopup="true" role="button" aria-labelledby="select2-chosen-2"
                                                    id="s2id_autogen2">
                                                <div class="select2-drop select2-display-none select2-with-searchbox">
                                                    <div class="select2-search"> <label for="s2id_autogen2_search"
                                                            class="select2-offscreen"></label> <input type="text"
                                                            autocomplete="off" autocorrect="off" autocapitalize="off"
                                                            spellcheck="false" class="select2-input input-xs"
                                                            role="combobox" aria-expanded="true" aria-autocomplete="list"
                                                            aria-owns="select2-results-2" id="s2id_autogen2_search"
                                                            placeholder=""> </div>
                                                    <ul class="select2-results" role="listbox" id="select2-results-2"> </ul>
                                                </div>
                                            </div><select size="1" name="CusData_length" aria-controls="CusData"
                                                tabindex="-1" title="" style="display: none;"
                                                class="select input-xs">
                                                <option value="10">10</option>
                                                <option value="25" selected="selected">25</option>
                                                <option value="50">50</option>
                                                <option value="100">100</option>
                                                <option value="-1">All</option>
                                            </select> </label></div>
                                </div>
                                <div class="col-md-6 text-right">
                                    <div class="dataTables_filter" id="CusData_filter"><label>Search <input type="text"
                                                aria-controls="CusData" class="input-xs"></label></div>
                                </div>
                                <div id="CusData_processing" class="dataTables_processing" style="visibility: hidden;">
                                    Processing...</div>
                            </div>
                            <table id="CusData" cellpadding="0" cellspacing="0" border="0"
                                class="table table-bordered table-condensed table-hover table-striped reports-table dataTable"
                                aria-describedby="CusData_info">
                                <thead>
                                    <tr class="primary" role="row">
                                        <th class="sorting_asc" role="columnheader" tabindex="0"
                                            aria-controls="CusData" rowspan="1" colspan="1"
                                            aria-label="Company: activate to sort column ascending" style="width: 114px;">
                                            Company</th>
                                        <th class="sorting_asc" role="columnheader" tabindex="0"
                                            aria-controls="CusData" rowspan="1" colspan="1"
                                            aria-label="Name: activate to sort column ascending" style="width: 152px;">
                                            Name</th>
                                        <th class="sorting" role="columnheader" tabindex="0" aria-controls="CusData"
                                            rowspan="1" colspan="1"
                                            aria-label="Phone: activate to sort column ascending" style="width: 152px;">
                                            Phone</th>
                                        <th class="sorting" role="columnheader" tabindex="0" aria-controls="CusData"
                                            rowspan="1" colspan="1"
                                            aria-label="Email Address: activate to sort column ascending"
                                            style="width: 152px;">Email Address</th>
                                        <th class="sorting" role="columnheader" tabindex="0" aria-controls="CusData"
                                            rowspan="1" colspan="1"
                                            aria-label="Total Sales: activate to sort column ascending"
                                            style="width: 114px;">Total Sales</th>
                                        <th class="sorting" role="columnheader" tabindex="0" aria-controls="CusData"
                                            rowspan="1" colspan="1"
                                            aria-label="Total Amount: activate to sort column ascending"
                                            style="width: 114px;">Total Amount</th>
                                        <th class="sorting" role="columnheader" tabindex="0" aria-controls="CusData"
                                            rowspan="1" colspan="1"
                                            aria-label="Paid: activate to sort column ascending" style="width: 114px;">
                                            Paid</th>
                                        <th class="sorting" role="columnheader" tabindex="0" aria-controls="CusData"
                                            rowspan="1" colspan="1"
                                            aria-label="Balance: activate to sort column ascending" style="width: 114px;">
                                            Balance</th>
                                        <th style="width: 127px;" class="sorting_disabled" role="columnheader"
                                            rowspan="1" colspan="1" aria-label="Actions">Actions</th>
                                    </tr>
                                </thead>

                                <tfoot class="dtFilter">
                                    <tr class="active">
                                        <th rowspan="1" colspan="1">
                                            <div id="dtFilter-filter-wrapper--CusData-0" class="dtFilter-filter-wrapper">
                                                <input type="text" id="dtFilter-filter--CusData-0"
                                                    class="dtFilter-filter input-xs"
                                                    onmousedown="dtFilter.stopPropagation(event);"
                                                    onclick="dtFilter.stopPropagation(event);" placeholder="[Company]"
                                                    filter_match_mode="contains"
                                                    onkeyup="dtFilter.textKeyUP('-CusData', '0');"><button type="button"
                                                    id="dtFilter-filter--CusData-0-reset"
                                                    onmousedown="dtFilter.stopPropagation(event);"
                                                    onclick="dtFilter.stopPropagation(event);dtFilter.textKeyUP('-CusData', '0', 'clear'); return false;"
                                                    class="dtFilter-filter-reset-button">x</button>
                                            </div>
                                        </th>
                                        <th rowspan="1" colspan="1">
                                            <div id="dtFilter-filter-wrapper--CusData-1" class="dtFilter-filter-wrapper">
                                                <input type="text" id="dtFilter-filter--CusData-1"
                                                    class="dtFilter-filter input-xs"
                                                    onmousedown="dtFilter.stopPropagation(event);"
                                                    onclick="dtFilter.stopPropagation(event);" placeholder="[Name]"
                                                    filter_match_mode="contains"
                                                    onkeyup="dtFilter.textKeyUP('-CusData', '1');"><button type="button"
                                                    id="dtFilter-filter--CusData-1-reset"
                                                    onmousedown="dtFilter.stopPropagation(event);"
                                                    onclick="dtFilter.stopPropagation(event);dtFilter.textKeyUP('-CusData', '1', 'clear'); return false;"
                                                    class="dtFilter-filter-reset-button">x</button>
                                            </div>
                                        </th>
                                        <th rowspan="1" colspan="1">
                                            <div id="dtFilter-filter-wrapper--CusData-2" class="dtFilter-filter-wrapper">
                                                <input type="text" id="dtFilter-filter--CusData-2"
                                                    class="dtFilter-filter input-xs"
                                                    onmousedown="dtFilter.stopPropagation(event);"
                                                    onclick="dtFilter.stopPropagation(event);" placeholder="[Phone]"
                                                    filter_match_mode="contains"
                                                    onkeyup="dtFilter.textKeyUP('-CusData', '2');"><button type="button"
                                                    id="dtFilter-filter--CusData-2-reset"
                                                    onmousedown="dtFilter.stopPropagation(event);"
                                                    onclick="dtFilter.stopPropagation(event);dtFilter.textKeyUP('-CusData', '2', 'clear'); return false;"
                                                    class="dtFilter-filter-reset-button">x</button>
                                            </div>
                                        </th>
                                        <th rowspan="1" colspan="1">
                                            <div id="dtFilter-filter-wrapper--CusData-3" class="dtFilter-filter-wrapper">
                                                <input type="text" id="dtFilter-filter--CusData-3"
                                                    class="dtFilter-filter input-xs"
                                                    onmousedown="dtFilter.stopPropagation(event);"
                                                    onclick="dtFilter.stopPropagation(event);"
                                                    placeholder="[Email Address]" filter_match_mode="contains"
                                                    onkeyup="dtFilter.textKeyUP('-CusData', '3');"><button type="button"
                                                    id="dtFilter-filter--CusData-3-reset"
                                                    onmousedown="dtFilter.stopPropagation(event);"
                                                    onclick="dtFilter.stopPropagation(event);dtFilter.textKeyUP('-CusData', '3', 'clear'); return false;"
                                                    class="dtFilter-filter-reset-button">x</button>
                                            </div>
                                        </th>
                                        <th class="text-center" rowspan="1" colspan="1">
                                            <div class="text-center">101.00</div>
                                        </th>
                                        <th class="text-center" rowspan="1" colspan="1">
                                            <div class="text-right">2,998,241.00</div>
                                        </th>
                                        <th class="text-center" rowspan="1" colspan="1">
                                            <div class="text-right">2,357,911.00</div>
                                        </th>
                                        <th class="text-center" rowspan="1" colspan="1">
                                            <div class="text-right">640,330.00</div>
                                        </th>
                                        <th style="width:85px;" rowspan="1" colspan="1">Actions</th>
                                    </tr>
                                </tfoot>
                                <tbody role="alert" aria-live="polite" aria-relevant="all">
                                    <tr class="odd">
                                        <td class=" sorting_1"></td>
                                        <td class=" sorting_2"> Aparna Mahmud</td>
                                        <td class="">01688899203</td>
                                        <td class=""></td>
                                        <td class="">
                                            <div class="text-center">1.00</div>
                                        </td>
                                        <td class="">
                                            <div class="text-right">5,890.00</div>
                                        </td>
                                        <td class="">
                                            <div class="text-right">5,890.00</div>
                                        </td>
                                        <td class="">
                                            <div class="text-right">0.00</div>
                                        </td>
                                        <td class="">
                                            <div class="text-center"><a class="tip" title=""
                                                    href="http://localhost/azanholesale/admin/reports/customer_report/516"
                                                    data-original-title="View Report"><span
                                                        class="label label-primary">View Report</span></a></div>
                                        </td>
                                    </tr>
                                    <tr class="even">
                                        <td class=" sorting_1"></td>
                                        <td class=" sorting_2"> Fatema Akter</td>
                                        <td class="">01620249770</td>
                                        <td class=""></td>
                                        <td class="">
                                            <div class="text-center">4.00</div>
                                        </td>
                                        <td class="">
                                            <div class="text-right">15,890.00</div>
                                        </td>
                                        <td class="">
                                            <div class="text-right">14,000.00</div>
                                        </td>
                                        <td class="">
                                            <div class="text-right">1,890.00</div>
                                        </td>
                                        <td class="">
                                            <div class="text-center"><a class="tip" title=""
                                                    href="http://localhost/azanholesale/admin/reports/customer_report/420"
                                                    data-original-title="View Report"><span
                                                        class="label label-primary">View Report</span></a></div>
                                        </td>
                                    </tr>
                                    <tr class="odd">
                                        <td class=" sorting_1"></td>
                                        <td class=" sorting_2"> Iffat Jahan</td>
                                        <td class="">01786137700</td>
                                        <td class=""></td>
                                        <td class="">
                                            <div class="text-center">1.00</div>
                                        </td>
                                        <td class="">
                                            <div class="text-right">900.00</div>
                                        </td>
                                        <td class="">
                                            <div class="text-right">900.00</div>
                                        </td>
                                        <td class="">
                                            <div class="text-right">0.00</div>
                                        </td>
                                        <td class="">
                                            <div class="text-center"><a class="tip" title=""
                                                    href="http://localhost/azanholesale/admin/reports/customer_report/546"
                                                    data-original-title="View Report"><span
                                                        class="label label-primary">View Report</span></a></div>
                                        </td>
                                    </tr>
                                    <tr class="even">
                                        <td class=" sorting_1"></td>
                                        <td class=" sorting_2"> Najnin Rima</td>
                                        <td class="">01841206065</td>
                                        <td class=""></td>
                                        <td class="">
                                            <div class="text-center">2.00</div>
                                        </td>
                                        <td class="">
                                            <div class="text-right">7,520.00</div>
                                        </td>
                                        <td class="">
                                            <div class="text-right">7,520.00</div>
                                        </td>
                                        <td class="">
                                            <div class="text-right">0.00</div>
                                        </td>
                                        <td class="">
                                            <div class="text-center"><a class="tip" title=""
                                                    href="http://localhost/azanholesale/admin/reports/customer_report/519"
                                                    data-original-title="View Report"><span
                                                        class="label label-primary">View Report</span></a></div>
                                        </td>
                                    </tr>
                                    <tr class="odd">
                                        <td class=" sorting_1"></td>
                                        <td class=" sorting_2"> Rahatur Rahman</td>
                                        <td class="">01521326083</td>
                                        <td class=""></td>
                                        <td class="">
                                            <div class="text-center">1.00</div>
                                        </td>
                                        <td class="">
                                            <div class="text-right">7,845.00</div>
                                        </td>
                                        <td class="">
                                            <div class="text-right">0.00</div>
                                        </td>
                                        <td class="">
                                            <div class="text-right">7,845.00</div>
                                        </td>
                                        <td class="">
                                            <div class="text-center"><a class="tip" title=""
                                                    href="http://localhost/azanholesale/admin/reports/customer_report/726"
                                                    data-original-title="View Report"><span
                                                        class="label label-primary">View Report</span></a></div>
                                        </td>
                                    </tr>
                                    <tr class="even">
                                        <td class=" sorting_1"></td>
                                        <td class=" sorting_2"> Tahrina Chowdhury Humaira</td>
                                        <td class="">01793696536</td>
                                        <td class=""></td>
                                        <td class="">
                                            <div class="text-center">1.00</div>
                                        </td>
                                        <td class="">
                                            <div class="text-right">4,300.00</div>
                                        </td>
                                        <td class="">
                                            <div class="text-right">0.00</div>
                                        </td>
                                        <td class="">
                                            <div class="text-right">4,300.00</div>
                                        </td>
                                        <td class="">
                                            <div class="text-center"><a class="tip" title=""
                                                    href="http://localhost/azanholesale/admin/reports/customer_report/838"
                                                    data-original-title="View Report"><span
                                                        class="label label-primary">View Report</span></a></div>
                                        </td>
                                    </tr>
                                    <tr class="odd">
                                        <td class=" sorting_1"></td>
                                        <td class=" sorting_2">(Khomini) Chock bazar</td>
                                        <td class="">01712731321</td>
                                        <td class=""></td>
                                        <td class="">
                                            <div class="text-center">4.00</div>
                                        </td>
                                        <td class="">
                                            <div class="text-right">33,510.00</div>
                                        </td>
                                        <td class="">
                                            <div class="text-right">33,510.00</div>
                                        </td>
                                        <td class="">
                                            <div class="text-right">0.00</div>
                                        </td>
                                        <td class="">
                                            <div class="text-center"><a class="tip" title=""
                                                    href="http://localhost/azanholesale/admin/reports/customer_report/379"
                                                    data-original-title="View Report"><span
                                                        class="label label-primary">View Report</span></a></div>
                                        </td>
                                    </tr>
                                    <tr class="even">
                                        <td class=" sorting_1"></td>
                                        <td class=" sorting_2">(Odyssey)</td>
                                        <td class="">01840945004</td>
                                        <td class=""></td>
                                        <td class="">
                                            <div class="text-center">1.00</div>
                                        </td>
                                        <td class="">
                                            <div class="text-right">55,160.00</div>
                                        </td>
                                        <td class="">
                                            <div class="text-right">55,160.00</div>
                                        </td>
                                        <td class="">
                                            <div class="text-right">0.00</div>
                                        </td>
                                        <td class="">
                                            <div class="text-center"><a class="tip" title=""
                                                    href="http://localhost/azanholesale/admin/reports/customer_report/380"
                                                    data-original-title="View Report"><span
                                                        class="label label-primary">View Report</span></a></div>
                                        </td>
                                    </tr>
                                    <tr class="odd">
                                        <td class=" sorting_1"></td>
                                        <td class=" sorting_2">A1 Traders</td>
                                        <td class="">01641151742</td>
                                        <td class=""></td>
                                        <td class="">
                                            <div class="text-center">10.00</div>
                                        </td>
                                        <td class="">
                                            <div class="text-right">59,130.00</div>
                                        </td>
                                        <td class="">
                                            <div class="text-right">45,480.00</div>
                                        </td>
                                        <td class="">
                                            <div class="text-right">13,650.00</div>
                                        </td>
                                        <td class="">
                                            <div class="text-center"><a class="tip" title=""
                                                    href="http://localhost/azanholesale/admin/reports/customer_report/753"
                                                    data-original-title="View Report"><span
                                                        class="label label-primary">View Report</span></a></div>
                                        </td>
                                    </tr>
                                    <tr class="even">
                                        <td class=" sorting_1"></td>
                                        <td class=" sorting_2">Afif Mirpur</td>
                                        <td class="">01814930198</td>
                                        <td class=""></td>
                                        <td class="">
                                            <div class="text-center">1.00</div>
                                        </td>
                                        <td class="">
                                            <div class="text-right">13,820.00</div>
                                        </td>
                                        <td class="">
                                            <div class="text-right">13,825.00</div>
                                        </td>
                                        <td class="">
                                            <div class="text-right">-5.00</div>
                                        </td>
                                        <td class="">
                                            <div class="text-center"><a class="tip" title=""
                                                    href="http://localhost/azanholesale/admin/reports/customer_report/215"
                                                    data-original-title="View Report"><span
                                                        class="label label-primary">View Report</span></a></div>
                                        </td>
                                    </tr>
                                    <tr class="odd">
                                        <td class=" sorting_1"></td>
                                        <td class=" sorting_2">Afrin Sadia</td>
                                        <td class="">01926662965</td>
                                        <td class=""></td>
                                        <td class="">
                                            <div class="text-center">1.00</div>
                                        </td>
                                        <td class="">
                                            <div class="text-right">510.00</div>
                                        </td>
                                        <td class="">
                                            <div class="text-right">510.00</div>
                                        </td>
                                        <td class="">
                                            <div class="text-right">0.00</div>
                                        </td>
                                        <td class="">
                                            <div class="text-center"><a class="tip" title=""
                                                    href="http://localhost/azanholesale/admin/reports/customer_report/532"
                                                    data-original-title="View Report"><span
                                                        class="label label-primary">View Report</span></a></div>
                                        </td>
                                    </tr>
                                    <tr class="even">
                                        <td class=" sorting_1"></td>
                                        <td class=" sorting_2">Afroja Arman</td>
                                        <td class="">০১৭৭৪৪৭৬৯৯৭</td>
                                        <td class=""></td>
                                        <td class="">
                                            <div class="text-center">1.00</div>
                                        </td>
                                        <td class="">
                                            <div class="text-right">2,680.00</div>
                                        </td>
                                        <td class="">
                                            <div class="text-right">0.00</div>
                                        </td>
                                        <td class="">
                                            <div class="text-right">2,680.00</div>
                                        </td>
                                        <td class="">
                                            <div class="text-center"><a class="tip" title=""
                                                    href="http://localhost/azanholesale/admin/reports/customer_report/725"
                                                    data-original-title="View Report"><span
                                                        class="label label-primary">View Report</span></a></div>
                                        </td>
                                    </tr>
                                    <tr class="odd">
                                        <td class=" sorting_1"></td>
                                        <td class=" sorting_2">Aftertu Nazneen Tithee</td>
                                        <td class="">01646747598</td>
                                        <td class=""></td>
                                        <td class="">
                                            <div class="text-center">2.00</div>
                                        </td>
                                        <td class="">
                                            <div class="text-right">7,455.00</div>
                                        </td>
                                        <td class="">
                                            <div class="text-right">0.00</div>
                                        </td>
                                        <td class="">
                                            <div class="text-right">7,455.00</div>
                                        </td>
                                        <td class="">
                                            <div class="text-center"><a class="tip" title=""
                                                    href="http://localhost/azanholesale/admin/reports/customer_report/709"
                                                    data-original-title="View Report"><span
                                                        class="label label-primary">View Report</span></a></div>
                                        </td>
                                    </tr>
                                    <tr class="even">
                                        <td class=" sorting_1"></td>
                                        <td class=" sorting_2">Akhi</td>
                                        <td class="">01778897687</td>
                                        <td class=""></td>
                                        <td class="">
                                            <div class="text-center">1.00</div>
                                        </td>
                                        <td class="">
                                            <div class="text-right">75,730.00</div>
                                        </td>
                                        <td class="">
                                            <div class="text-right">74,030.00</div>
                                        </td>
                                        <td class="">
                                            <div class="text-right">1,700.00</div>
                                        </td>
                                        <td class="">
                                            <div class="text-center"><a class="tip" title=""
                                                    href="http://localhost/azanholesale/admin/reports/customer_report/293"
                                                    data-original-title="View Report"><span
                                                        class="label label-primary">View Report</span></a></div>
                                        </td>
                                    </tr>
                                    <tr class="odd">
                                        <td class=" sorting_1"></td>
                                        <td class=" sorting_2">Akhi Sarkar</td>
                                        <td class="">01949605709</td>
                                        <td class=""></td>
                                        <td class="">
                                            <div class="text-center">3.00</div>
                                        </td>
                                        <td class="">
                                            <div class="text-right">6,080.00</div>
                                        </td>
                                        <td class="">
                                            <div class="text-right">1,740.00</div>
                                        </td>
                                        <td class="">
                                            <div class="text-right">4,340.00</div>
                                        </td>
                                        <td class="">
                                            <div class="text-center"><a class="tip" title=""
                                                    href="http://localhost/azanholesale/admin/reports/customer_report/391"
                                                    data-original-title="View Report"><span
                                                        class="label label-primary">View Report</span></a></div>
                                        </td>
                                    </tr>
                                    <tr class="even">
                                        <td class=" sorting_1"></td>
                                        <td class=" sorting_2">Al Amin Vai</td>
                                        <td class="">01872542507</td>
                                        <td class=""></td>
                                        <td class="">
                                            <div class="text-center">6.00</div>
                                        </td>
                                        <td class="">
                                            <div class="text-right">284,230.00</div>
                                        </td>
                                        <td class="">
                                            <div class="text-right">204,220.00</div>
                                        </td>
                                        <td class="">
                                            <div class="text-right">80,010.00</div>
                                        </td>
                                        <td class="">
                                            <div class="text-center"><a class="tip" title=""
                                                    href="http://localhost/azanholesale/admin/reports/customer_report/279"
                                                    data-original-title="View Report"><span
                                                        class="label label-primary">View Report</span></a></div>
                                        </td>
                                    </tr>
                                    <tr class="odd">
                                        <td class=" sorting_1"></td>
                                        <td class=" sorting_2">Al Amin Vai Online</td>
                                        <td class="">01700000000</td>
                                        <td class=""></td>
                                        <td class="">
                                            <div class="text-center">2.00</div>
                                        </td>
                                        <td class="">
                                            <div class="text-right">16,570.00</div>
                                        </td>
                                        <td class="">
                                            <div class="text-right">16,570.00</div>
                                        </td>
                                        <td class="">
                                            <div class="text-right">0.00</div>
                                        </td>
                                        <td class="">
                                            <div class="text-center"><a class="tip" title=""
                                                    href="http://localhost/azanholesale/admin/reports/customer_report/599"
                                                    data-original-title="View Report"><span
                                                        class="label label-primary">View Report</span></a></div>
                                        </td>
                                    </tr>
                                    <tr class="even">
                                        <td class=" sorting_1"></td>
                                        <td class=" sorting_2">Al Cosmetics</td>
                                        <td class="">01641151742</td>
                                        <td class=""></td>
                                        <td class="">
                                            <div class="text-center">1.00</div>
                                        </td>
                                        <td class="">
                                            <div class="text-right">11,290.00</div>
                                        </td>
                                        <td class="">
                                            <div class="text-right">11,290.00</div>
                                        </td>
                                        <td class="">
                                            <div class="text-right">0.00</div>
                                        </td>
                                        <td class="">
                                            <div class="text-center"><a class="tip" title=""
                                                    href="http://localhost/azanholesale/admin/reports/customer_report/787"
                                                    data-original-title="View Report"><span
                                                        class="label label-primary">View Report</span></a></div>
                                        </td>
                                    </tr>
                                    <tr class="odd">
                                        <td class=" sorting_1"></td>
                                        <td class=" sorting_2">Al Madina</td>
                                        <td class="">01518367825</td>
                                        <td class=""></td>
                                        <td class="">
                                            <div class="text-center">1.00</div>
                                        </td>
                                        <td class="">
                                            <div class="text-right">1,650.00</div>
                                        </td>
                                        <td class="">
                                            <div class="text-right">1,650.00</div>
                                        </td>
                                        <td class="">
                                            <div class="text-right">0.00</div>
                                        </td>
                                        <td class="">
                                            <div class="text-center"><a class="tip" title=""
                                                    href="http://localhost/azanholesale/admin/reports/customer_report/232"
                                                    data-original-title="View Report"><span
                                                        class="label label-primary">View Report</span></a></div>
                                        </td>
                                    </tr>
                                    <tr class="even">
                                        <td class=" sorting_1"></td>
                                        <td class=" sorting_2">Alamin Vai</td>
                                        <td class="">01859182727</td>
                                        <td class=""></td>
                                        <td class="">
                                            <div class="text-center">21.00</div>
                                        </td>
                                        <td class="">
                                            <div class="text-right">424,590.00</div>
                                        </td>
                                        <td class="">
                                            <div class="text-right">225,290.00</div>
                                        </td>
                                        <td class="">
                                            <div class="text-right">199,300.00</div>
                                        </td>
                                        <td class="">
                                            <div class="text-center"><a class="tip" title=""
                                                    href="http://localhost/azanholesale/admin/reports/customer_report/475"
                                                    data-original-title="View Report"><span
                                                        class="label label-primary">View Report</span></a></div>
                                        </td>
                                    </tr>
                                    <tr class="odd">
                                        <td class=" sorting_1"></td>
                                        <td class=" sorting_2">Ali Vai</td>
                                        <td class="">01816467642</td>
                                        <td class=""></td>
                                        <td class="">
                                            <div class="text-center">1.00</div>
                                        </td>
                                        <td class="">
                                            <div class="text-right">10,165.00</div>
                                        </td>
                                        <td class="">
                                            <div class="text-right">10,165.00</div>
                                        </td>
                                        <td class="">
                                            <div class="text-right">0.00</div>
                                        </td>
                                        <td class="">
                                            <div class="text-center"><a class="tip" title=""
                                                    href="http://localhost/azanholesale/admin/reports/customer_report/270"
                                                    data-original-title="View Report"><span
                                                        class="label label-primary">View Report</span></a></div>
                                        </td>
                                    </tr>
                                    <tr class="even">
                                        <td class=" sorting_1"></td>
                                        <td class=" sorting_2">Alifa Akter</td>
                                        <td class="">01914507930</td>
                                        <td class=""></td>
                                        <td class="">
                                            <div class="text-center">1.00</div>
                                        </td>
                                        <td class="">
                                            <div class="text-right">960.00</div>
                                        </td>
                                        <td class="">
                                            <div class="text-right">960.00</div>
                                        </td>
                                        <td class="">
                                            <div class="text-right">0.00</div>
                                        </td>
                                        <td class="">
                                            <div class="text-center"><a class="tip" title=""
                                                    href="http://localhost/azanholesale/admin/reports/customer_report/453"
                                                    data-original-title="View Report"><span
                                                        class="label label-primary">View Report</span></a></div>
                                        </td>
                                    </tr>
                                    <tr class="odd">
                                        <td class=" sorting_1"></td>
                                        <td class=" sorting_2">Almas Barishal</td>
                                        <td class="">01735149898</td>
                                        <td class=""></td>
                                        <td class="">
                                            <div class="text-center">1.00</div>
                                        </td>
                                        <td class="">
                                            <div class="text-right">20,110.00</div>
                                        </td>
                                        <td class="">
                                            <div class="text-right">20,110.00</div>
                                        </td>
                                        <td class="">
                                            <div class="text-right">0.00</div>
                                        </td>
                                        <td class="">
                                            <div class="text-center"><a class="tip" title=""
                                                    href="http://localhost/azanholesale/admin/reports/customer_report/351"
                                                    data-original-title="View Report"><span
                                                        class="label label-primary">View Report</span></a></div>
                                        </td>
                                    </tr>
                                    <tr class="even">
                                        <td class=" sorting_1"></td>
                                        <td class=" sorting_2">Almas D-5</td>
                                        <td class="">01761609945</td>
                                        <td class=""></td>
                                        <td class="">
                                            <div class="text-center">9.00</div>
                                        </td>
                                        <td class="">
                                            <div class="text-right">367,840.00</div>
                                        </td>
                                        <td class="">
                                            <div class="text-right">212,400.00</div>
                                        </td>
                                        <td class="">
                                            <div class="text-right">155,440.00</div>
                                        </td>
                                        <td class="">
                                            <div class="text-center"><a class="tip" title=""
                                                    href="http://localhost/azanholesale/admin/reports/customer_report/375"
                                                    data-original-title="View Report"><span
                                                        class="label label-primary">View Report</span></a></div>
                                        </td>
                                    </tr>
                                    <tr class="odd">
                                        <td class=" sorting_1"></td>
                                        <td class=" sorting_2">Almas Uncle</td>
                                        <td class="">01771540399</td>
                                        <td class=""></td>
                                        <td class="">
                                            <div class="text-center">24.00</div>
                                        </td>
                                        <td class="">
                                            <div class="text-right">1,564,416.00</div>
                                        </td>
                                        <td class="">
                                            <div class="text-right">1,402,691.00</div>
                                        </td>
                                        <td class="">
                                            <div class="text-right">161,725.00</div>
                                        </td>
                                        <td class="">
                                            <div class="text-center"><a class="tip" title=""
                                                    href="http://localhost/azanholesale/admin/reports/customer_report/120"
                                                    data-original-title="View Report"><span
                                                        class="label label-primary">View Report</span></a></div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                            <div class="row">
                                <div class="col-md-6 text-left">
                                    <div class="dataTables_info" id="CusData_info">Showing 1 to 25 of 632 entries</div>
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
