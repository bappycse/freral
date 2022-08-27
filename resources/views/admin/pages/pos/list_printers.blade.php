@extends('admin.layouts.master')
@section('title')
Pos Sales
@endsection
@section('content')
<div class="row">
    <div class="col-lg-12">
        <div class="alerts-con"></div>
        {{-- <script>
           $(document).ready(function () {
               $('#PData').dataTable({
                   "aLengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, 'All']],
                   "aaSorting": [[ 0, "asc" ]], "iDisplayLength": 25,
                   'bProcessing': true, 'bServerSide': true,
                   'sAjaxSource': 'http://localhost/azanwholesale/admin/pos/get_printers',
                   'fnServerData': function (sSource, aoData, fnCallback) {
                       aoData.push({
                           "name": "token",
                           "value": "a866e43bdcf7bce73e99527f3dd95459"
                       });
                       $.ajax({'dataType': 'json', 'type': 'POST', 'url': sSource, 'data': aoData, 'success': fnCallback});
                   },
                   "aoColumns": [null, null, null, null, null, null, {"bSortable":false, "bSearchable": false}]
               }).fnSetFilteringDelay();
           });
        </script> --}}
        <div class="box">
           <div class="box-header">
              <h2 class="blue"><i class="fa-fw fa fa-print"></i>Printers</h2>
           </div>
           <div class="box-content">
              <div class="row">
                 <div class="col-lg-12">
                    <p>Please use the table below to navigate or filter the results. You can download the table as excel and pdf.</p>
                    <div class="table-responsive">
                       <div id="PData_wrapper" class="dataTables_wrapper form-inline" role="grid">
                          <div class="row">
                             <div class="col-md-6 text-left">
                                <div id="PData_length" class="dataTables_length">
                                   <label>
                                      Show 
                                      <div class="select2-container select input-xs" id="s2id_autogen1">
                                         <a href="javascript:void(0)" class="select2-choice" tabindex="-1">   <span class="select2-chosen" id="select2-chosen-2">25</span><abbr class="select2-search-choice-close"></abbr>   <span class="select2-arrow" role="presentation"><b role="presentation"></b></span></a>
                                   <label for="s2id_autogen2" class="select2-offscreen"></label><input class="select2-focusser select2-offscreen input-xs" type="text" aria-haspopup="true" role="button" aria-labelledby="select2-chosen-2" id="s2id_autogen2"><div class="select2-drop select2-display-none select2-with-searchbox">   <div class="select2-search">       <label for="s2id_autogen2_search" class="select2-offscreen"></label>       <input type="text" autocomplete="off" autocorrect="off" autocapitalize="off" spellcheck="false" class="select2-input input-xs" role="combobox" aria-expanded="true" aria-autocomplete="list" aria-owns="select2-results-2" id="s2id_autogen2_search" placeholder="">   </div>   <ul class="select2-results" role="listbox" id="select2-results-2">   </ul></div></div>
                                   <select size="1" name="PData_length" aria-controls="PData" tabindex="-1" title="" style="display: none;" class="select input-xs">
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
                                <div class="dataTables_filter" id="PData_filter"><label>Search <input type="text" aria-controls="PData" class="input-xs"></label></div>
                             </div>
                             <div id="PData_processing" class="dataTables_processing" style="visibility: hidden;">Processing...</div>
                          </div>
                          <table id="PData" class="table table-bordered table-hover table-striped dataTable" aria-describedby="PData_info">
                             <thead>
                                <tr role="row">
                                   <th class="col-xs-2 sorting_asc" role="columnheader" tabindex="0" aria-controls="PData" rowspan="1" colspan="1" aria-label="Title: activate to sort column ascending" style="width: 152px;">Title</th>
                                   <th class="col-xs-1 sorting" role="columnheader" tabindex="0" aria-controls="PData" rowspan="1" colspan="1" aria-label="Type: activate to sort column ascending" style="width: 67px;">Type</th>
                                   <th class="col-xs-2 sorting" role="columnheader" tabindex="0" aria-controls="PData" rowspan="1" colspan="1" aria-label="Profile: activate to sort column ascending" style="width: 152px;">Profile</th>
                                   <th class="col-xs-3 sorting" role="columnheader" tabindex="0" aria-controls="PData" rowspan="1" colspan="1" aria-label="Path: activate to sort column ascending" style="width: 237px;">Path</th>
                                   <th class="col-xs-2 sorting" role="columnheader" tabindex="0" aria-controls="PData" rowspan="1" colspan="1" aria-label="IP Address: activate to sort column ascending" style="width: 152px;">IP Address</th>
                                   <th class="col-xs-1 sorting" role="columnheader" tabindex="0" aria-controls="PData" rowspan="1" colspan="1" aria-label="Port: activate to sort column ascending" style="width: 67px;">Port</th>
                                   <th style="width: 67px;" class="sorting_disabled" role="columnheader" rowspan="1" colspan="1" aria-label="Actions">Actions</th>
                                </tr>
                             </thead>
                             <tbody role="alert" aria-live="polite" aria-relevant="all">
                                <tr class="odd">
                                   <td valign="top" colspan="7" class="dataTables_empty">No data available in table</td>
                                </tr>
                             </tbody>
                          </table>
                          <div class="row">
                             <div class="col-md-6 text-left">
                                <div class="dataTables_info" id="PData_info">Showing 0 to 0 of 0 entries</div>
                             </div>
                             <div class="col-md-6 text-right">
                                <div class="dataTables_paginate paging_bootstrap">
                                   <ul class="pagination pagination-sm">
                                      <li class="prev disabled"><a href="#"> &lt; Previous</a></li>
                                      <li class="next disabled"><a href="#">Next &gt; </a></li>
                                   </ul>
                                </div>
                             </div>
                          </div>
                       </div>
                    </div>
                    <div class="clearfix"></div>
                 </div>
              </div>
           </div>
        </div>
        <div class="clearfix"></div>
     </div>
     
@endsection
