@extends('admin.layouts.master')
@section('title')
Product List
@endsection
@section('content')
<div class="row">
<div class="col-sm-12 col-md-12">
<ul class="breadcrumb">
<li><a href="#">Home</a></li>
<li class="active">Returns</li>
<li class="right_log hidden-xs">
Your IP Address ::1 <span class="hidden-sm">( Last login at: 04/11/2021 15:11 )</span>
</li>
</ul>
</div>
</div>

{{-- <script type="text/javascript">
var count = 1,
an = 1,
product_variant = 0,
DT = 1,
product_tax = 0,
invoice_tax = 0,
product_discount = 0,
order_discount = 0,
total_discount = 0,
total = 0,
allow_discount = 1,
tax_rates = [{
"id": "1",
"name": "No Tax",
"code": "NT",
"rate": "0.0000",
"type": "2"
}, {
"id": "2",
"name": "VAT @10%",
"code": "VAT10",
"rate": "10.0000",
"type": "1"
}, {
"id": "3",
"name": "GST @6%",
"code": "GST",
"rate": "6.0000",
"type": "1"
}, {
"id": "4",
"name": "VAT @20%",
"code": "VT20",
"rate": "20.0000",
"type": "1"
}, {
"id": "5",
"name": "VAT@2",
"code": "VAT2",
"rate": "2.0000",
"type": "1"
}];

$(document).ready(function() {
ItemnTotals();
$('.bootbox').on('hidden.bs.modal', function(e) {
$('#add_item').focus();
});
$("#add_item").autocomplete({
source: function(request, response) {
      $.ajax({
         type: 'get',
         url: 'http://localhost/azanwholesale/admin/returns/suggestions',
         dataType: "json",
         data: {
            term: request.term
         },
         success: function(data) {
            $(this).removeClass('ui-autocomplete-loading');
            response(data);
         }
      });
},
minLength: 1,
autoFocus: false,
delay: 250,
response: function(event, ui) {
      if ($(this).val().length >= 16 && ui.content[0].id == 0) {
         bootbox.alert(
            'No matching result found! Product might be out of stock in the selected warehouse.',
            function() {
                  $('#add_item').focus();
            });
         $(this).removeClass('ui-autocomplete-loading');
         $(this).removeClass('ui-autocomplete-loading');
         $(this).val('');
      } else if (ui.content.length == 1 && ui.content[0].id != 0) {
         ui.item = ui.content[0];
         $(this).data('ui-autocomplete')._trigger('select', 'autocompleteselect', ui);
         $(this).autocomplete('close');
         $(this).removeClass('ui-autocomplete-loading');
      } else if (ui.content.length == 1 && ui.content[0].id == 0) {
         bootbox.alert(
            'No matching result found! Product might be out of stock in the selected warehouse.',
            function() {
                  $('#add_item').focus();
            });
         $(this).removeClass('ui-autocomplete-loading');
         $(this).val('');
      }
},
select: function(event, ui) {
      event.preventDefault();
      if (ui.item.id !== 0) {
         var row = add_return_item(ui.item);
         if (row)
            $(this).val('');
      } else {
         bootbox.alert(
            'No matching result found! Product might be out of stock in the selected warehouse.'
            );
      }
}
});
});
</script> --}}

<div class="box">
<div class="box-header">
<h2 class="blue"><i class="fa-fw fa fa-plus"></i>Add Return</h2>
</div>
<div class="box-content">
<div class="row">
<div class="col-lg-12">

      <p class="introtext">Please fill in the information below. The
         field labels marked with * are required input fields.</p>
      <form action="http://localhost/azanwholesale/admin/returns/add"
         data-toggle="validator" role="form" enctype="multipart/form-data"
         method="post" accept-charset="utf-8" novalidate="novalidate"
         class="bv-form"><button type="submit"
            class="bv-hidden-submit"
            style="display: none; width: 0px; height: 0px;"
            tabindex="-1"></button>
         <input type="hidden" name="token"
            value="1d026e9b2ae2a06b25c405340fd4dd9d">
         <div class="row">
            <div class="col-lg-12">
                  <div class="col-md-4">
                     <div class="form-group">
                        <label for="redate">Date *</label> <input
                              type="text" name="date" value=""
                              class="form-control input-tip datetime"
                              id="redate" required="required"
                              data-original-title="" title=""
                              data-bv-field="date">
                        <small class="help-block"
                              data-bv-validator="notEmpty" data-bv-for="date"
                              data-bv-result="NOT_VALIDATED"
                              style="display: none;">Please enter/select a
                              value</small>
                     </div>
                  </div>

                  <div class="col-md-4">
                     <div class="form-group">
                        <label for="reref">Reference No</label> <input
                              type="text" name="reference_no" value=""
                              class="form-control input-tip" id="reref"
                              data-original-title="" title="">
                     </div>
                  </div>
                  <div class="col-md-4">
                     <div class="form-group">
                        <label for="rebiller">Biller *</label>
                        <div class="select2-container form-control input-tip select"
                              id="s2id_rebiller" style="width:100%;"
                              data-original-title="" title=""><a
                                 href="javascript:void(0)"
                                 class="select2-choice" tabindex="-1"> <span
                                    class="select2-chosen"
                                    id="select2-chosen-1">Rasel Mahmud-
                                    ES</span><abbr
                                    class="select2-search-choice-close"></abbr>
                                 <span class="select2-arrow"
                                    role="presentation"><b
                                          role="presentation"></b></span></a><label
                                 for="s2id_autogen1"
                                 class="select2-offscreen">Biller</label><input
                                 class="select2-focusser select2-offscreen"
                                 type="text" aria-haspopup="true"
                                 role="button"
                                 aria-labelledby="select2-chosen-1"
                                 id="s2id_autogen1">
                              <div
                                 class="select2-drop select2-display-none select2-with-searchbox">
                                 <div class="select2-search"> <label
                                          for="s2id_autogen1_search"
                                          class="select2-offscreen">Biller</label>
                                    <input type="text" autocomplete="off"
                                          autocorrect="off"
                                          autocapitalize="off"
                                          spellcheck="false"
                                          class="select2-input"
                                          role="combobox" aria-expanded="true"
                                          aria-autocomplete="list"
                                          aria-owns="select2-results-1"
                                          id="s2id_autogen1_search"
                                          placeholder=""> </div>
                                 <ul class="select2-results" role="listbox"
                                    id="select2-results-1"> </ul>
                              </div>
                        </div><select name="biller" id="rebiller"
                              data-placeholder="Select Biller"
                              required="required"
                              class="form-control input-tip select"
                              style="width: 100%; display: none;"
                              tabindex="-1" title=""
                              data-original-title="Biller"
                              data-bv-field="biller">
                              <option value=""></option>
                              <option value="24">Rasel Mahmud- Azan</option>
                              <option value="142" selected="selected">Rasel
                                 Mahmud- ES</option>
                              <option value="143">Nazmul Hasan- Azan</option>
                              <option value="144">Bristy - ES</option>
                              <option value="145">Nazmul Hasan- ES</option>
                              <option value="146">Jehad - ES</option>
                              <option value="149">Bristy- Azan</option>
                              <option value="333">Eshrafil ES</option>
                              <option value="577">Rubina- ES</option>
                              <option value="592">Kanta - ES</option>
                              <option value="739">Euraisa Supplies</option>
                              <option value="742">Zakir- ES</option>
                        </select>
                        <small class="help-block"
                              data-bv-validator="notEmpty"
                              data-bv-for="biller"
                              data-bv-result="NOT_VALIDATED"
                              style="display: none;">Please enter/select a
                              value</small>
                     </div>
                  </div>

                  <div class="col-md-4">
                     <div class="form-group">
                        <label for="rewarehouse">Warehouse *</label>
                        <div class="select2-container form-control input-tip select"
                              id="s2id_rewarehouse" style="width:100%;"
                              data-original-title="" title=""><a
                                 href="javascript:void(0)"
                                 class="select2-choice" tabindex="-1"> <span
                                    class="select2-chosen"
                                    id="select2-chosen-2">Eurasia
                                    Supplies</span><abbr
                                    class="select2-search-choice-close"></abbr>
                                 <span class="select2-arrow"
                                    role="presentation"><b
                                          role="presentation"></b></span></a><label
                                 for="s2id_autogen2"
                                 class="select2-offscreen">Warehouse</label><input
                                 class="select2-focusser select2-offscreen"
                                 type="text" aria-haspopup="true"
                                 role="button"
                                 aria-labelledby="select2-chosen-2"
                                 id="s2id_autogen2">
                              <div
                                 class="select2-drop select2-display-none select2-with-searchbox">
                                 <div class="select2-search"> <label
                                          for="s2id_autogen2_search"
                                          class="select2-offscreen">Warehouse</label>
                                    <input type="text" autocomplete="off"
                                          autocorrect="off"
                                          autocapitalize="off"
                                          spellcheck="false"
                                          class="select2-input"
                                          role="combobox" aria-expanded="true"
                                          aria-autocomplete="list"
                                          aria-owns="select2-results-2"
                                          id="s2id_autogen2_search"
                                          placeholder=""> </div>
                                 <ul class="select2-results" role="listbox"
                                    id="select2-results-2"> </ul>
                              </div>
                        </div><select name="warehouse" id="rewarehouse"
                              class="form-control input-tip select"
                              data-placeholder="Select Warehouse"
                              required="required"
                              style="width: 100%; display: none;"
                              tabindex="-1" title=""
                              data-original-title="Warehouse"
                              data-bv-field="warehouse">
                              <option value=""></option>
                              <option value="6">Azan Wholesale</option>
                              <option value="7" selected="selected">Eurasia
                                 Supplies</option>
                              <option value="8">Shop Eurasia Supplies</option>
                              <option value="9">Eurasia SKS Shop</option>
                        </select>
                        <small class="help-block"
                              data-bv-validator="notEmpty"
                              data-bv-for="warehouse"
                              data-bv-result="NOT_VALIDATED"
                              style="display: none;">Please enter/select a
                              value</small>
                     </div>
                  </div>

                  <div class="col-md-4">
                     <div class="form-group">
                        <label for="recustomer">Customer *</label>
                        <div class="select2-container form-control ssr-customer input-tip"
                              id="s2id_recustomer" style="width:100%;"
                              data-original-title="" title=""><a
                                 href="javascript:void(0)"
                                 class="select2-choice select2-default"
                                 tabindex="-1"> <span class="select2-chosen"
                                    id="select2-chosen-7">Select
                                    Customer</span><abbr
                                    class="select2-search-choice-close"></abbr>
                                 <span class="select2-arrow"
                                    role="presentation"><b
                                          role="presentation"></b></span></a><label
                                 for="s2id_autogen7"
                                 class="select2-offscreen">Customer</label><input
                                 class="select2-focusser select2-offscreen"
                                 type="text" aria-haspopup="true"
                                 role="button"
                                 aria-labelledby="select2-chosen-7"
                                 id="s2id_autogen7">
                              <div
                                 class="select2-drop select2-display-none select2-with-searchbox">
                                 <div class="select2-search"> <label
                                          for="s2id_autogen7_search"
                                          class="select2-offscreen">Customer</label>
                                    <input type="text" autocomplete="off"
                                          autocorrect="off"
                                          autocapitalize="off"
                                          spellcheck="false"
                                          class="select2-input"
                                          role="combobox" aria-expanded="true"
                                          aria-autocomplete="list"
                                          aria-owns="select2-results-7"
                                          id="s2id_autogen7_search"
                                          placeholder=""> </div>
                                 <ul class="select2-results" role="listbox"
                                    id="select2-results-7"> </ul>
                              </div>
                        </div><input type="text" name="customer" value=""
                              id="recustomer"
                              data-placeholder="Select Customer"
                              required="required"
                              class="form-control ssr-customer input-tip"
                              style="width: 100%; display: none;"
                              tabindex="-1" title=""
                              data-original-title="Customer"
                              data-bv-field="customer">
                        <small class="help-block"
                              data-bv-validator="notEmpty"
                              data-bv-for="customer"
                              data-bv-result="NOT_VALIDATED"
                              style="display: none;">Please enter/select a
                              value</small>
                     </div>
                  </div>

                  <div class="col-md-4">
                     <div class="form-group">
                        <label for="retax2">Order Tax</label>
                        <div class="select2-container form-control input-tip select"
                              id="s2id_retax2" style="width:100%;"
                              data-original-title="" title=""><a
                                 href="javascript:void(0)"
                                 class="select2-choice" tabindex="-1"> <span
                                    class="select2-chosen"
                                    id="select2-chosen-3">No Tax</span><abbr
                                    class="select2-search-choice-close"></abbr>
                                 <span class="select2-arrow"
                                    role="presentation"><b
                                          role="presentation"></b></span></a><label
                                 for="s2id_autogen3"
                                 class="select2-offscreen">Order
                                 Tax</label><input
                                 class="select2-focusser select2-offscreen"
                                 type="text" aria-haspopup="true"
                                 role="button"
                                 aria-labelledby="select2-chosen-3"
                                 id="s2id_autogen3">
                              <div
                                 class="select2-drop select2-display-none select2-with-searchbox">
                                 <div class="select2-search"> <label
                                          for="s2id_autogen3_search"
                                          class="select2-offscreen">Order
                                          Tax</label> <input type="text"
                                          autocomplete="off" autocorrect="off"
                                          autocapitalize="off"
                                          spellcheck="false"
                                          class="select2-input"
                                          role="combobox" aria-expanded="true"
                                          aria-autocomplete="list"
                                          aria-owns="select2-results-3"
                                          id="s2id_autogen3_search"
                                          placeholder=""> </div>
                                 <ul class="select2-results" role="listbox"
                                    id="select2-results-3"> </ul>
                              </div>
                        </div><select name="order_tax" id="retax2"
                              data-placeholder="Select Order Tax"
                              class="form-control input-tip select"
                              style="width: 100%; display: none;"
                              tabindex="-1" title=""
                              data-original-title="Order Tax">
                              <option value=""></option>
                              <option value="1" selected="selected">No Tax
                              </option>
                              <option value="2">VAT @10%</option>
                              <option value="3">GST @6%</option>
                              <option value="4">VAT @20%</option>
                              <option value="5">VAT@2</option>
                        </select>
                     </div>
                  </div>

                  <div class="col-md-4">
                     <div class="form-group">
                        <label for="rediscount">Order Discount</label>
                        <input type="text" name="order_discount" value=""
                              class="form-control input-tip" id="rediscount"
                              data-original-title="" title="">
                     </div>
                  </div>
                  <div class="col-md-4">
                     <div class="form-group">
                        <label for="reshipping">Shipping</label> <input
                              type="text" name="shipping" value=""
                              class="form-control input-tip" id="reshipping"
                              data-original-title="" title="">
                     </div>
                  </div>

                  <div class="col-md-4">
                     <div class="form-group">
                        <label for="document">Attach Document</label> <span
                              class="file-input file-input-new">
                              <div class="input-group ">
                                 <div tabindex="-1"
                                    class="form-control file-caption  kv-fileinput-caption">
                                    <div class="file-caption-name"></div>
                                 </div>
                                 <div class="input-group-btn">
                                    <div class="btn btn-primary btn-file">
                                          <i class="fa fa-folder-open"></i>
                                          &nbsp;Browse ... 
                                          <input type="file" class="form-control">
                                    </div>
                                 </div>
                              </div>
                        </span>
                     </div>
                  </div>
                  <div class="clearfix"></div>

                  <div class="col-md-12" id="sticker"
                     style="width: 1021px; z-index: 2;">
                     <div class="well well-sm">
                        <div class="form-group"
                              style="margin-bottom:0;">
                              <div class="input-group wide-tip">
                                 <div class="input-group-addon"
                                    style="padding-left: 10px; padding-right: 10px;">
                                    <i
                                          class="fa fa-2x fa-barcode addIcon"></i>
                                 </div>
                                 <input type="text" name="add_item" value=""
                                    class="form-control input-lg ui-autocomplete-input"
                                    id="add_item"
                                    placeholder="Please add products to order list"
                                    autocomplete="off" tabindex="1">
                                 <div class="input-group-addon"
                                    style="padding-left: 10px; padding-right: 10px;">
                                    <a href="#" id="addManually"
                                          class="tip" title=""
                                          data-original-title="Add Product Manually"
                                          tabindex="-1">
                                          <i class="fa fa-2x fa-plus-circle addIcon"
                                             id="addIcon"></i>
                                    </a>
                                 </div>
                              </div>
                        </div>
                        <div class="clearfix"></div>
                     </div>
                  </div>

                  <div class="col-md-12">
                     <div class="control-group table-group">
                        <label class="table-label">Order Items *</label>

                        <div class="controls table-controls">
                              <table id="reTable"
                                 class="table items table-striped table-bordered table-condensed table-hover sortable_table">
                                 <thead>
                                    <tr>
                                          <th class="col-md-4">Product
                                             (Code - Name)</th>
                                          <th class="col-md-2">Serial
                                             Number</th>
                                          <th class="col-md-1">Net Unit
                                             Price</th>
                                          <th class="col-md-1">Quantity
                                          </th>
                                          <th class="col-md-1">Discount
                                          </th>
                                          <th class="col-md-1">Product
                                             Tax</th>
                                          <th>
                                             Subtotal (<span
                                                class="currency">BDT</span>)
                                          </th>
                                          <th
                                             style="width: 30px !important; text-align: center;">
                                             <i class="fa fa-trash-o"
                                                style="opacity:0.5; filter:alpha(opacity=50);"></i>
                                          </th>
                                    </tr>
                                 </thead>
                                 <tbody class="ui-sortable">
                                    <tr id="row_6468165"
                                          class="row_6468165"
                                          data-item-id="6468165">
                                          <td><input name="product_id[]"
                                                type="hidden"
                                                class="rid"
                                                value="5781"><input
                                                name="product_type[]"
                                                type="hidden"
                                                class="rtype"
                                                value="standard"><input
                                                name="product_code[]"
                                                type="hidden"
                                                class="rcode"
                                                value="00000000000"><input
                                                name="product_name[]"
                                                type="hidden"
                                                class="rname"
                                                value="Test Product "><input
                                                name="product_option[]"
                                                type="hidden"
                                                class="roption"
                                                value=""><span
                                                class="sname"
                                                id="name_6468165">00000000000
                                                - Test Product </span> <i
                                                class="pull-right fa fa-edit tip pointer edit"
                                                id="6468165"
                                                data-item="6468165"
                                                title="Edit"
                                                style="cursor:pointer;"></i>
                                          </td>
                                          <td class="text-right"><input
                                                class="form-control input-sm rserial"
                                                name="serial[]" type="text"
                                                id="serial_6468165"
                                                value="undefined"></td>
                                          <td class="text-right"><input
                                                class="form-control input-sm text-right rprice"
                                                name="net_price[]"
                                                type="hidden"
                                                id="price_6468165"
                                                value="0"><input
                                                class="ruprice"
                                                name="unit_price[]"
                                                type="hidden"
                                                value="0"><input
                                                class="realuprice"
                                                name="real_unit_price[]"
                                                type="hidden"
                                                value="undefined"><span
                                                class="text-right sprice"
                                                id="sprice_6468165">0.00</span>
                                          </td>
                                          <td><input
                                                class="form-control text-center rquantity"
                                                tabindex="2"
                                                name="quantity[]"
                                                type="text" value="5"
                                                data-id="6468165"
                                                data-item="6468165"
                                                id="quantity_6468165"
                                                onclick="this.select();"><input
                                                name="product_unit[]"
                                                type="hidden"
                                                class="runit"
                                                value="5"><input
                                                name="product_base_quantity[]"
                                                type="hidden"
                                                class="rbase_quantity"
                                                value="5.0000"></td>
                                          <td class="text-right"><input
                                                class="form-control input-sm rdiscount"
                                                name="product_discount[]"
                                                type="hidden"
                                                id="discount_6468165"
                                                value="0"><span
                                                class="text-right sdiscount text-danger"
                                                id="sdiscount_6468165">0.00</span>
                                          </td>
                                          <td class="text-right"><input
                                                class="form-control input-sm text-right rproduct_tax"
                                                name="product_tax[]"
                                                type="hidden"
                                                id="product_tax_6468165"
                                                value="1"><span
                                                class="text-right sproduct_tax"
                                                id="sproduct_tax_6468165">
                                                0.00</span></td>
                                          <td class="text-right"><span
                                                class="text-right ssubtotal"
                                                id="subtotal_6468165">0.00</span>
                                          </td>
                                          <td class="text-center"><i
                                                class="fa fa-times tip pointer redel"
                                                id="6468165" title="Remove"
                                                style="cursor:pointer;"></i>
                                          </td>
                                    </tr>
                                 </tbody>
                                 <tfoot>
                                    <tr id="tfoot" class="tfoot active">
                                          <th colspan="3">Total</th>
                                          <th class="text-center">5.00
                                          </th>
                                          <th class="text-right">0.00
                                          </th>
                                          <th class="text-right">0.00
                                          </th>
                                          <th class="text-right">0.00
                                          </th>
                                          <th class="text-center"><i
                                                class="fa fa-trash-o"
                                                style="opacity:0.5; filter:alpha(opacity=50);"></i>
                                          </th>
                                    </tr>
                                 </tfoot>
                              </table>
                        </div>
                     </div>
                  </div>
                  <div class="clearfix"></div>
                  <input type="hidden" name="total_items" value="5"
                     id="total_items" required="required"
                     data-bv-field="total_items">

                  <div class="row" id="bt">
                     <div class="col-md-12">
                        <div class="col-md-6">
                              <div class="form-group">
                                 <label for="renote">Return Note</label>
                                 <div class="redactor_box">
                                    <ul class="redactor_toolbar"
                                          id="redactor_toolbar_2">
                                          <div class="redactor_dropdown redactor_dropdown_box_formatting"
                                             style="display: none;"><a
                                                href="#"
                                                class=" redactor_dropdown_p"
                                                tabindex="-1">Normal
                                                text</a><a href="#"
                                                class="redactor_format_pre redactor_dropdown_pre"
                                                tabindex="-1">Code</a><a
                                                href="#"
                                                class="redactor_format_h3 redactor_dropdown_h3"
                                                tabindex="-1">Header 3</a><a
                                                href="#"
                                                class="redactor_format_h4 redactor_dropdown_h4"
                                                tabindex="-1">Header 4</a>
                                          </div>
                                          <li><a href="javascript:;"
                                                title="Formatting"
                                                tabindex="-1"
                                                class="redactor_btn redactor_btn_formatting"></a>
                                          </li>
                                          <li class="redactor_separator">
                                          </li>
                                          <li><a href="javascript:;"
                                                title="Align text to the left"
                                                tabindex="-1"
                                                class="redactor_btn redactor_btn_alignleft"></a>
                                          </li>
                                          <li><a href="javascript:;"
                                                title="Center text"
                                                tabindex="-1"
                                                class="redactor_btn redactor_btn_aligncenter"></a>
                                          </li>
                                          <li><a href="javascript:;"
                                                title="Align text to the right"
                                                tabindex="-1"
                                                class="redactor_btn redactor_btn_alignright"></a>
                                          </li>
                                          <li><a href="javascript:;"
                                                title="Justify text"
                                                tabindex="-1"
                                                class="redactor_btn redactor_btn_justify"></a>
                                          </li>
                                          <li class="redactor_separator">
                                          </li>
                                          <li><a href="javascript:;"
                                                title="Bold" tabindex="-1"
                                                class="redactor_btn redactor_btn_bold"></a>
                                          </li>
                                          <li><a href="javascript:;"
                                                title="Italic" tabindex="-1"
                                                class="redactor_btn redactor_btn_italic"></a>
                                          </li>
                                          <li><a href="javascript:;"
                                                title="Underline"
                                                tabindex="-1"
                                                class="redactor_btn redactor_btn_underline"></a>
                                          </li>
                                          <li class="redactor_separator">
                                          </li>
                                          <li><a href="javascript:;"
                                                title="• Unordered List"
                                                tabindex="-1"
                                                class="redactor_btn redactor_btn_unorderedlist"></a>
                                          </li>
                                          <li><a href="javascript:;"
                                                title="1. Ordered List"
                                                tabindex="-1"
                                                class="redactor_btn redactor_btn_orderedlist"></a>
                                          </li>
                                          <li class="redactor_separator">
                                          </li>
                                          <div class="redactor_dropdown redactor_dropdown_box_link"
                                             style="display: none;"><a
                                                href="#"
                                                class=" redactor_dropdown_link"
                                                tabindex="-1">Insert
                                                link</a><a href="#"
                                                class=" redactor_dropdown_unlink"
                                                tabindex="-1">Unlink</a>
                                          </div>
                                          <li><a href="javascript:;"
                                                title="Link" tabindex="-1"
                                                class="redactor_btn redactor_btn_link"></a>
                                          </li>
                                          <li class="redactor_separator">
                                          </li>
                                          <li><a href="javascript:;"
                                                title="HTML" tabindex="-1"
                                                class="redactor_btn redactor_btn_html"></a>
                                          </li>
                                    </ul>
                                    <div class="redactor_form-control redactor_editor"
                                          contenteditable="true" dir="ltr"
                                          style="min-height: 100px;">
                                          <p>​</p>
                                    </div><textarea name="note" cols="40"
                                          rows="10" class="form-control"
                                          id="renote"
                                          style="margin-top: 10px; height: 100px; display: none;"
                                          dir="ltr"></textarea>
                                 </div>
                              </div>
                        </div>
                        <div class="col-md-6">
                              <div class="form-group">
                                 <label for="reinnote">Staff Note</label>
                                 <div class="redactor_box">
                                    <ul class="redactor_toolbar"
                                          id="redactor_toolbar_3">
                                          <div class="redactor_dropdown redactor_dropdown_box_formatting"
                                             style="display: none;"><a
                                                href="#"
                                                class=" redactor_dropdown_p"
                                                tabindex="-1">Normal
                                                text</a><a href="#"
                                                class="redactor_format_pre redactor_dropdown_pre"
                                                tabindex="-1">Code</a><a
                                                href="#"
                                                class="redactor_format_h3 redactor_dropdown_h3"
                                                tabindex="-1">Header 3</a><a
                                                href="#"
                                                class="redactor_format_h4 redactor_dropdown_h4"
                                                tabindex="-1">Header 4</a>
                                          </div>
                                          <li><a href="javascript:;"
                                                title="Formatting"
                                                tabindex="-1"
                                                class="redactor_btn redactor_btn_formatting"></a>
                                          </li>
                                          <li class="redactor_separator">
                                          </li>
                                          <li><a href="javascript:;"
                                                title="Align text to the left"
                                                tabindex="-1"
                                                class="redactor_btn redactor_btn_alignleft"></a>
                                          </li>
                                          <li><a href="javascript:;"
                                                title="Center text"
                                                tabindex="-1"
                                                class="redactor_btn redactor_btn_aligncenter"></a>
                                          </li>
                                          <li><a href="javascript:;"
                                                title="Align text to the right"
                                                tabindex="-1"
                                                class="redactor_btn redactor_btn_alignright"></a>
                                          </li>
                                          <li><a href="javascript:;"
                                                title="Justify text"
                                                tabindex="-1"
                                                class="redactor_btn redactor_btn_justify"></a>
                                          </li>
                                          <li class="redactor_separator">
                                          </li>
                                          <li><a href="javascript:;"
                                                title="Bold" tabindex="-1"
                                                class="redactor_btn redactor_btn_bold"></a>
                                          </li>
                                          <li><a href="javascript:;"
                                                title="Italic" tabindex="-1"
                                                class="redactor_btn redactor_btn_italic"></a>
                                          </li>
                                          <li><a href="javascript:;"
                                                title="Underline"
                                                tabindex="-1"
                                                class="redactor_btn redactor_btn_underline"></a>
                                          </li>
                                          <li class="redactor_separator">
                                          </li>
                                          <li><a href="javascript:;"
                                                title="• Unordered List"
                                                tabindex="-1"
                                                class="redactor_btn redactor_btn_unorderedlist"></a>
                                          </li>
                                          <li><a href="javascript:;"
                                                title="1. Ordered List"
                                                tabindex="-1"
                                                class="redactor_btn redactor_btn_orderedlist"></a>
                                          </li>
                                          <li class="redactor_separator">
                                          </li>
                                          <div class="redactor_dropdown redactor_dropdown_box_link"
                                             style="display: none;"><a
                                                href="#"
                                                class=" redactor_dropdown_link"
                                                tabindex="-1">Insert
                                                link</a><a href="#"
                                                class=" redactor_dropdown_unlink"
                                                tabindex="-1">Unlink</a>
                                          </div>
                                          <li><a href="javascript:;"
                                                title="Link" tabindex="-1"
                                                class="redactor_btn redactor_btn_link"></a>
                                          </li>
                                          <li class="redactor_separator">
                                          </li>
                                          <li><a href="javascript:;"
                                                title="HTML" tabindex="-1"
                                                class="redactor_btn redactor_btn_html"></a>
                                          </li>
                                    </ul>
                                    <div class="redactor_form-control redactor_editor"
                                          contenteditable="true" dir="ltr"
                                          style="min-height: 100px;">
                                          <p>​</p>
                                    </div><textarea name="staff_note"
                                          cols="40" rows="10"
                                          class="form-control"
                                          id="reinnote"
                                          style="margin-top: 10px; height: 100px; display: none;"
                                          dir="ltr"></textarea>
                                 </div>

                              </div>
                        </div>
                     </div>
                  </div>
                  <div class="col-md-12">
                     <div class="fprom-group"><input type="submit"
                              name="add_return" value="Submit" id="add_return"
                              class="btn btn-primary"
                              style="padding: 6px 15px; margin:15px 0;">
                        <button type="button" class="btn btn-danger"
                              id="reset" tabindex="-1">Reset</button>
                     </div>
                  </div>
                  <small class="help-block" data-bv-validator="notEmpty"
                     data-bv-for="total_items" data-bv-result="NOT_VALIDATED"
                     style="display: none;">Please enter/select a
                     value</small>
            </div>
         </div>
         <div id="bottom-total" class="well well-sm"
            style="margin-bottom: 0px; position: fixed; bottom: 0px; width: 1021px; z-index: 2;">
            <table class="table table-bordered table-condensed totals"
                  style="margin-bottom:0;">
                  <tbody>
                     <tr class="warning">
                        <td>Items <span class="totals_val pull-right"
                                 id="titems">1 (5.00)</span></td>
                        <td>Total <span class="totals_val pull-right"
                                 id="total">0.00</span></td>
                        <td>Order Discount <span
                                 class="totals_val pull-right"
                                 id="tds">0.00</span></td>
                        <td>Order Tax <span class="totals_val pull-right"
                                 id="ttax2">0.00</span></td>
                        <td>Grand Total <span class="totals_val pull-right"
                                 id="gtotal">0.00</span></td>
                     </tr>
                  </tbody>
            </table>
         </div>

      </form>
</div>

</div>
</div>
</div>

<div class="modal" id="prModal" tabindex="-1" role="dialog"
aria-labelledby="prModalLabel" aria-hidden="true">
<div class="modal-dialog">
<div class="modal-content">
<div class="modal-header">
      <button type="button" class="close" data-dismiss="modal"
         tabindex="-1"><span aria-hidden="true"><i
                  class="fa fa-2x">×</i></span><span
            class="sr-only">Close</span></button>
      <h4 class="modal-title" id="prModalLabel"></h4>
</div>
<div class="modal-body" id="pr_popover_content">
      <form class="form-horizontal" role="form">
         <div class="form-group">
            <label class="col-sm-4 control-label">Product Tax</label>
            <div class="col-sm-8">
                  <div class="select2-container form-control pos-input-tip"
                     id="s2id_ptax" style="width:100%;"><a
                        href="javascript:void(0)"
                        class="select2-choice select2-default"
                        tabindex="-1"> <span class="select2-chosen"
                              id="select2-chosen-4"></span><abbr
                              class="select2-search-choice-close"></abbr>
                        <span class="select2-arrow" role="presentation"><b
                                 role="presentation"></b></span></a><label
                        for="s2id_autogen4"
                        class="select2-offscreen"></label><input
                        class="select2-focusser select2-offscreen"
                        type="text" aria-haspopup="true" role="button"
                        aria-labelledby="select2-chosen-4"
                        id="s2id_autogen4">
                     <div
                        class="select2-drop select2-display-none select2-with-searchbox">
                        <div class="select2-search"> <label
                                 for="s2id_autogen4_search"
                                 class="select2-offscreen"></label> <input
                                 type="text" autocomplete="off"
                                 autocorrect="off" autocapitalize="off"
                                 spellcheck="false" class="select2-input"
                                 role="combobox" aria-expanded="true"
                                 aria-autocomplete="list"
                                 aria-owns="select2-results-4"
                                 id="s2id_autogen4_search" placeholder="">
                        </div>
                        <ul class="select2-results" role="listbox"
                              id="select2-results-4"> </ul>
                     </div>
                  </div><select name="ptax" id="ptax"
                     class="form-control pos-input-tip"
                     style="width: 100%; display: none;" tabindex="-1"
                     title="">
                     <option value="" selected="selected"></option>
                     <option value="1">No Tax</option>
                     <option value="2">VAT @10%</option>
                     <option value="3">GST @6%</option>
                     <option value="4">VAT @20%</option>
                     <option value="5">VAT@2</option>
                  </select>
            </div>
         </div>
         <div class="form-group">
            <label for="pserial" class="col-sm-4 control-label">Serial
                  Number</label>

            <div class="col-sm-8">
                  <input type="text" class="form-control" id="pserial">
            </div>
         </div>
         <div class="form-group">
            <label for="pquantity"
                  class="col-sm-4 control-label">Quantity</label>

            <div class="col-sm-8">
                  <input type="text" class="form-control" id="pquantity">
            </div>
         </div>
         <div class="form-group">
            <label for="punit" class="col-sm-4 control-label">Product
                  Unit</label>
            <div class="col-sm-8">
                  <div id="punits-div"></div>
            </div>
         </div>
         <div class="form-group">
            <label for="poption" class="col-sm-4 control-label">Product
                  Variant</label>
            <div class="col-sm-8">
                  <div id="poptions-div"></div>
            </div>
         </div>
         <div class="form-group">
            <label for="pdiscount" class="col-sm-4 control-label">Product
                  Discount</label>

            <div class="col-sm-8">
                  <input type="text" class="form-control" id="pdiscount">
            </div>
         </div>
         <div class="form-group">
            <label for="pprice" class="col-sm-4 control-label">Unit
                  Price</label>

            <div class="col-sm-8">
                  <input type="text" class="form-control" id="pprice">
            </div>
         </div>
         <table class="table table-bordered table-striped">
            <tbody>
                  <tr>
                     <th style="width:25%;">Net Unit Price</th>
                     <th style="width:25%;"><span id="net_price"></span></th>
                     <th style="width:25%;">Product Tax</th>
                     <th style="width:25%;"><span id="pro_tax"></span></th>
                  </tr>
            </tbody>
         </table>
         <input type="hidden" id="punit_price" value="">
         <input type="hidden" id="old_tax" value="">
         <input type="hidden" id="old_qty" value="">
         <input type="hidden" id="old_price" value="">
         <input type="hidden" id="row_id" value="">
      </form>
</div>
<div class="modal-footer">
      <button type="button" class="btn btn-primary" id="editItem"
         tabindex="-1">Submit</button>
</div>
</div>
</div>
</div>

<div class="modal" id="mModal" tabindex="-1" role="dialog"
aria-labelledby="mModalLabel" aria-hidden="true">
<div class="modal-dialog">
<div class="modal-content">
<div class="modal-header">
      <button type="button" class="close" data-dismiss="modal"
         tabindex="-1"><span aria-hidden="true"><i
                  class="fa fa-2x">×</i></span><span
            class="sr-only">Close</span></button>
      <h4 class="modal-title" id="mModalLabel">Add Product Manually</h4>
</div>
<div class="modal-body" id="pr_popover_content">
      <form class="form-horizontal" role="form">
         <div class="form-group">
            <label for="mcode" class="col-sm-4 control-label">Product Code
                  *</label>

            <div class="col-sm-8">
                  <input type="text" class="form-control" id="mcode">
            </div>
         </div>
         <div class="form-group">
            <label for="mname" class="col-sm-4 control-label">Product Name
                  *</label>

            <div class="col-sm-8">
                  <input type="text" class="form-control" id="mname">
            </div>
         </div>
         <div class="form-group">
            <label for="mtax" class="col-sm-4 control-label">Product Tax
                  *</label>

            <div class="col-sm-8">
                  <div class="select2-container form-control input-tip select"
                     id="s2id_mtax" style="width:100%;"
                     data-original-title="" title=""><a
                        href="javascript:void(0)"
                        class="select2-choice select2-default"
                        tabindex="-1"> <span class="select2-chosen"
                              id="select2-chosen-5"></span><abbr
                              class="select2-search-choice-close"></abbr>
                        <span class="select2-arrow" role="presentation"><b
                                 role="presentation"></b></span></a><label
                        for="s2id_autogen5"
                        class="select2-offscreen">Product Tax
                        *</label><input
                        class="select2-focusser select2-offscreen"
                        type="text" aria-haspopup="true" role="button"
                        aria-labelledby="select2-chosen-5"
                        id="s2id_autogen5">
                     <div
                        class="select2-drop select2-display-none select2-with-searchbox">
                        <div class="select2-search"> <label
                                 for="s2id_autogen5_search"
                                 class="select2-offscreen">Product Tax
                                 *</label> <input type="text"
                                 autocomplete="off" autocorrect="off"
                                 autocapitalize="off" spellcheck="false"
                                 class="select2-input" role="combobox"
                                 aria-expanded="true"
                                 aria-autocomplete="list"
                                 aria-owns="select2-results-5"
                                 id="s2id_autogen5_search" placeholder="">
                        </div>
                        <ul class="select2-results" role="listbox"
                              id="select2-results-5"> </ul>
                     </div>
                  </div><select name="mtax" id="mtax"
                     class="form-control input-tip select"
                     style="width: 100%; display: none;" tabindex="-1"
                     title="" data-original-title="Product Tax *">
                     <option value="" selected="selected"></option>
                     <option value="1">No Tax</option>
                     <option value="2">VAT @10%</option>
                     <option value="3">GST @6%</option>
                     <option value="4">VAT @20%</option>
                     <option value="5">VAT@2</option>
                  </select>
            </div>
         </div>
         <div class="form-group">
            <label for="mquantity" class="col-sm-4 control-label">Quantity
                  *</label>

            <div class="col-sm-8">
                  <input type="text" class="form-control" id="mquantity">
            </div>
         </div>
         <div class="form-group">
            <label for="munit" class="col-sm-4 control-label">Unit
                  *</label>

            <div class="col-sm-8">
                  <div class="select2-container form-control input-tip select"
                     id="s2id_munit" style="width:100%;"
                     data-original-title="" title=""><a
                        href="javascript:void(0)"
                        class="select2-choice select2-default"
                        tabindex="-1"> <span class="select2-chosen"
                              id="select2-chosen-6"></span><abbr
                              class="select2-search-choice-close"></abbr>
                        <span class="select2-arrow" role="presentation"><b
                                 role="presentation"></b></span></a><label
                        for="s2id_autogen6" class="select2-offscreen">Unit
                        *</label><input
                        class="select2-focusser select2-offscreen"
                        type="text" aria-haspopup="true" role="button"
                        aria-labelledby="select2-chosen-6"
                        id="s2id_autogen6">
                     <div
                        class="select2-drop select2-display-none select2-with-searchbox">
                        <div class="select2-search"> <label
                                 for="s2id_autogen6_search"
                                 class="select2-offscreen">Unit *</label>
                              <input type="text" autocomplete="off"
                                 autocorrect="off" autocapitalize="off"
                                 spellcheck="false" class="select2-input"
                                 role="combobox" aria-expanded="true"
                                 aria-autocomplete="list"
                                 aria-owns="select2-results-6"
                                 id="s2id_autogen6_search" placeholder="">
                        </div>
                        <ul class="select2-results" role="listbox"
                              id="select2-results-6"> </ul>
                     </div>
                  </div><select name="munit" id="munit"
                     class="form-control input-tip select"
                     style="width: 100%; display: none;" tabindex="-1"
                     title="" data-original-title="Unit *">
                     <option value="" selected="selected"></option>
                     <option value="5">Pcs</option>
                  </select>
            </div>
         </div>
         <div class="form-group">
            <label for="mdiscount" class="col-sm-4 control-label">Product
                  Discount</label>

            <div class="col-sm-8">
                  <input type="text" class="form-control" id="mdiscount">
            </div>
         </div>
         <div class="form-group">
            <label for="mprice" class="col-sm-4 control-label">Unit Price
                  *</label>

            <div class="col-sm-8">
                  <input type="text" class="form-control" id="mprice">
            </div>
         </div>
         <table class="table table-bordered table-striped">
            <tbody>
                  <tr>
                     <th style="width:25%;">Net Unit Price</th>
                     <th style="width:25%;"><span id="mnet_price"></span>
                     </th>
                     <th style="width:25%;">Product Tax</th>
                     <th style="width:25%;"><span id="mpro_tax"></span></th>
                  </tr>
            </tbody>
         </table>
      </form>
</div>
<div class="modal-footer">
      <button type="button" class="btn btn-primary" id="addItemManually"
         tabindex="-1">Submit</button>
</div>
</div>
</div>
</div>
<div class="clearfix"></div>
</div>

@endsection
