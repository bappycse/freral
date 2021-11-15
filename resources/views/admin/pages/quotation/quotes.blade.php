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
          Your IP Address ::1 <span class="hidden-sm">( Last login at: 04/11/2021 15:11 )</span> 
        </li>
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
              <li><a href="http://localhost/azanholesale/admin/quotes/6"><i class="fa fa-building"></i>Azan Wholesale</a></li>
              <li><a href="http://localhost/azanholesale/admin/quotes/7"><i class="fa fa-building"></i>Eurasia Supplies</a></li>
              <li><a href="http://localhost/azanholesale/admin/quotes/8"><i class="fa fa-building"></i>Shop Eurasia Supplies</a></li>
              <li><a href="http://localhost/azanholesale/admin/quotes/9"><i class="fa fa-building"></i>Eurasia SKS Shop</a></li>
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
            <div>
              <table id="example" class="table table-bordered table-hover table-striped dataTable">
                <thead>
                  <tr class="active" role="row">
                    <th style="width: 148px;">Date</th>
                    <th style="width: 155px;">Reference No</th>
                    <th style="width: 149px;">Biller</th>
                    <th style="width: 154px;">Customer</th>
                    <th style="width: 153px;">Supplier</th>
                    <th style="width: 149px;">Total</th>
                    <th style="width: 98px;">Status</th>
                    <th style="min-width: 30px; width: 12px; text-align: center;"><i class="fa fa-chain"></i></th>
                    <th style="width: 50px; text-align: center;">Actions</th>
                  </tr>
                </thead>
                <tfoot class="dtFilter">
                  <tr class="active">
                    <th rowspan="1" colspan="1">
                      <div id="dtFilter-filter-wrapper--QUData-1" class="dtFilter-filter-wrapper"><input type="text" id="dtFilter-filter--QUData-1" class="dtFilter-filter input-xs" onmousedown="dtFilter.stopPropagation(event);" onclick="dtFilter.stopPropagation(event);" placeholder="[Date (yyyy-mm-dd)]" filter_match_mode="contains" onkeyup="dtFilter.textKeyUP('-QUData', '1');"><button type="button" id="dtFilter-filter--QUData-1-reset" onmousedown="dtFilter.stopPropagation(event);" onclick="dtFilter.stopPropagation(event);dtFilter.textKeyUP('-QUData', '1', 'clear'); return false;" class="dtFilter-filter-reset-button">x</button></div>
                    </th>
                    <th rowspan="1" colspan="1">
                      <div id="dtFilter-filter-wrapper--QUData-2" class="dtFilter-filter-wrapper"><input type="text" id="dtFilter-filter--QUData-2" class="dtFilter-filter input-xs" onmousedown="dtFilter.stopPropagation(event);" onclick="dtFilter.stopPropagation(event);" placeholder="[Reference No]" filter_match_mode="contains" onkeyup="dtFilter.textKeyUP('-QUData', '2');"><button type="button" id="dtFilter-filter--QUData-2-reset" onmousedown="dtFilter.stopPropagation(event);" onclick="dtFilter.stopPropagation(event);dtFilter.textKeyUP('-QUData', '2', 'clear'); return false;" class="dtFilter-filter-reset-button">x</button></div>
                    </th>
                    <th rowspan="1" colspan="1">
                      <div id="dtFilter-filter-wrapper--QUData-3" class="dtFilter-filter-wrapper"><input type="text" id="dtFilter-filter--QUData-3" class="dtFilter-filter input-xs" onmousedown="dtFilter.stopPropagation(event);" onclick="dtFilter.stopPropagation(event);" placeholder="[Biller]" filter_match_mode="contains" onkeyup="dtFilter.textKeyUP('-QUData', '3');"><button type="button" id="dtFilter-filter--QUData-3-reset" onmousedown="dtFilter.stopPropagation(event);" onclick="dtFilter.stopPropagation(event);dtFilter.textKeyUP('-QUData', '3', 'clear'); return false;" class="dtFilter-filter-reset-button">x</button></div>
                    </th>
                    <th rowspan="1" colspan="1">
                      <div id="dtFilter-filter-wrapper--QUData-4" class="dtFilter-filter-wrapper"><input type="text" id="dtFilter-filter--QUData-4" class="dtFilter-filter input-xs" onmousedown="dtFilter.stopPropagation(event);" onclick="dtFilter.stopPropagation(event);" placeholder="[Customer]" filter_match_mode="contains" onkeyup="dtFilter.textKeyUP('-QUData', '4');"><button type="button" id="dtFilter-filter--QUData-4-reset" onmousedown="dtFilter.stopPropagation(event);" onclick="dtFilter.stopPropagation(event);dtFilter.textKeyUP('-QUData', '4', 'clear'); return false;" class="dtFilter-filter-reset-button">x</button></div>
                    </th>
                    <th rowspan="1" colspan="1">
                      <div id="dtFilter-filter-wrapper--QUData-5" class="dtFilter-filter-wrapper"><input type="text" id="dtFilter-filter--QUData-5" class="dtFilter-filter input-xs" onmousedown="dtFilter.stopPropagation(event);" onclick="dtFilter.stopPropagation(event);" placeholder="[Supplier]" filter_match_mode="contains" onkeyup="dtFilter.textKeyUP('-QUData', '5');"><button type="button" id="dtFilter-filter--QUData-5-reset" onmousedown="dtFilter.stopPropagation(event);" onclick="dtFilter.stopPropagation(event);dtFilter.textKeyUP('-QUData', '5', 'clear'); return false;" class="dtFilter-filter-reset-button">x</button></div>
                    </th>
                    <th rowspan="1" colspan="1">
                      <div id="dtFilter-filter-wrapper--QUData-6" class="dtFilter-filter-wrapper"><input type="text" id="dtFilter-filter--QUData-6" class="dtFilter-filter input-xs" onmousedown="dtFilter.stopPropagation(event);" onclick="dtFilter.stopPropagation(event);" placeholder="[Total]" filter_match_mode="contains" onkeyup="dtFilter.textKeyUP('-QUData', '6');"><button type="button" id="dtFilter-filter--QUData-6-reset" onmousedown="dtFilter.stopPropagation(event);" onclick="dtFilter.stopPropagation(event);dtFilter.textKeyUP('-QUData', '6', 'clear'); return false;" class="dtFilter-filter-reset-button">x</button></div>
                    </th>
                    <th rowspan="1" colspan="1">
                      <div id="dtFilter-filter-wrapper--QUData-7" class="dtFilter-filter-wrapper"><input type="text" id="dtFilter-filter--QUData-7" class="dtFilter-filter input-xs" onmousedown="dtFilter.stopPropagation(event);" onclick="dtFilter.stopPropagation(event);" placeholder="[Status]" filter_match_mode="contains" onkeyup="dtFilter.textKeyUP('-QUData', '7');"><button type="button" id="dtFilter-filter--QUData-7-reset" onmousedown="dtFilter.stopPropagation(event);" onclick="dtFilter.stopPropagation(event);dtFilter.textKeyUP('-QUData', '7', 'clear'); return false;" class="dtFilter-filter-reset-button">x</button></div>
                    </th>
                    <th style="min-width:30px; width: 30px; text-align: center;" rowspan="1" colspan="1"><i class="fa fa-chain"></i></th>
                    <th style="width:115px; text-align:center;" rowspan="1" colspan="1">Actions</th>
                  </tr>
                </tfoot>
                <tbody role="alert" aria-live="polite" aria-relevant="all">
                    <tr>
                        <td></td>
                    </tr>
                  <tr class="odd">
                    <td valign="top" colspan="10" class="dataTables_empty">No data available in table</td>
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
