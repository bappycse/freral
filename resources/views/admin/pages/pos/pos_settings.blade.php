@extends('admin.layouts.master')
@section('title')
Pos Settings
@endsection
@section('content')
<div class="row">
   <div class="col-sm-12 col-md-12">
      <ul class="breadcrumb">
         <li><a href="#">Home</a></li>
         <li><a href="active">Pos Settings</a></li>
         <li class="right_log hidden-xs">
            Your IP Address ::1 <span class="hidden-sm">( Last login at: 04/11/2021 15:11 )</span> 
         </li>
      </ul>
   </div>
</div>

<div class="col-lg-12">
    <div class="alerts-con"></div>
<div class="box">
<div class="box-header">
<h2 class="blue"><i class="fa-fw fa fa-cogs"></i>POS Settings</h2>
</div>
<div class="box-content">
<div class="row">
<div class="col-lg-12">

<p class="introtext">Please update the information below. The field labels marked with * are required input fields.</p>

<form action="http://localhost/azanwholesale/admin/pos/settings" data-toggle="validator" role="form" id="pos_setting" method="post" accept-charset="utf-8" novalidate="novalidate" class="bv-form"><button type="submit" class="bv-hidden-submit" style="display: none; width: 0px; height: 0px;" disabled="disabled"></button>
<input type="hidden" name="token" value="1d026e9b2ae2a06b25c405340fd4dd9d">

<fieldset class="scheduler-border">
<legend class="scheduler-border">POS Configuration</legend>
<div class="col-md-4 col-sm-4">
<div class="form-group has-feedback">
<label for="limit">Display Products *</label>                            <input type="text" name="pro_limit" value="20" class="form-control" id="limit" required="required" data-bv-field="pro_limit"><i class="form-control-feedback" data-bv-icon-for="pro_limit" style="display: none;"></i>
<small class="help-block" data-bv-validator="notEmpty" data-bv-for="pro_limit" data-bv-result="NOT_VALIDATED" style="display: none;">Please enter/select a value</small></div>
</div>
<div class="col-md-4 col-sm-4">
<div class="form-group has-feedback has-error">
<label for="pin_code">POS Pin Code</label>                            <input type="password" name="pin_code" value="" class="form-control" pattern="[0-9]{4,8}" id="pin_code" data-bv-field="pin_code"><i class="form-control-feedback fa fa-times" data-bv-icon-for="pin_code" style=""></i>
<small class="help-block" data-bv-validator="regexp" data-bv-for="pin_code" data-bv-result="INVALID" style="">Please enter/select a value matching the pattern</small></div>
</div>
<div class="col-md-4 col-sm-4">
<div class="form-group has-feedback">
<label for="default_category">Default Category *</label>                            <div class="select2-container form-control" id="s2id_default_category" style="width:100%;"><a href="javascript:void(0)" class="select2-choice" tabindex="-1">   <span class="select2-chosen" id="select2-chosen-3">Baby Care</span><abbr class="select2-search-choice-close"></abbr>   <span class="select2-arrow" role="presentation"><b role="presentation"></b></span></a><label for="s2id_autogen3" class="select2-offscreen">Default Category</label><input class="select2-focusser select2-offscreen" type="text" aria-haspopup="true" role="button" aria-labelledby="select2-chosen-3" id="s2id_autogen3"><div class="select2-drop select2-display-none select2-with-searchbox">   <div class="select2-search">       <label for="s2id_autogen3_search" class="select2-offscreen">Default Category</label>       <input type="text" autocomplete="off" autocorrect="off" autocapitalize="off" spellcheck="false" class="select2-input" role="combobox" aria-expanded="true" aria-autocomplete="list" aria-owns="select2-results-3" id="s2id_autogen3_search" placeholder="">   </div>   <ul class="select2-results" role="listbox" id="select2-results-3">   </ul></div></div><select name="category" class="form-control" id="default_category" required="required" style="width: 100%; display: none;" data-bv-field="category" tabindex="-1" title="Default Category">
<option value="">Select Default Category</option>
<option value="167" selected="selected">Baby Care</option>
<option value="173">Beauty Care</option>
<option value="170">Body Care</option>
<option value="176">Dental Care</option>
<option value="171">Eye Care</option>
<option value="172">Face Care</option>
<option value="178">Female Hygiene</option>
<option value="133">Food Supplement</option>
<option value="177">Food's</option>
<option value="136">Gift Set</option>
<option value="168">Hair Care</option>
<option value="191">Hand Care</option>
<option value="197">Home &amp; Lifestyle</option>
<option value="175">Lip's</option>
<option value="174">Men's</option>
<option value="179">Personal Care</option>
</select><i class="form-control-feedback" data-bv-icon-for="category" style="display: none;"></i>
<small class="help-block" data-bv-validator="notEmpty" data-bv-for="category" data-bv-result="NOT_VALIDATED" style="display: none;">Please enter/select a value</small></div>
</div>
<div class="col-md-4 col-sm-4">
<div class="form-group has-feedback">
<label for="default_biller">Default Biller *</label>                            <div class="select2-container form-control" id="s2id_default_biller" style="width:100%;"><a href="javascript:void(0)" class="select2-choice" tabindex="-1">   <span class="select2-chosen" id="select2-chosen-4">Rasel Mahmud- Azan</span><abbr class="select2-search-choice-close"></abbr>   <span class="select2-arrow" role="presentation"><b role="presentation"></b></span></a><label for="s2id_autogen4" class="select2-offscreen">Default Biller</label><input class="select2-focusser select2-offscreen" type="text" aria-haspopup="true" role="button" aria-labelledby="select2-chosen-4" id="s2id_autogen4"><div class="select2-drop select2-display-none select2-with-searchbox">   <div class="select2-search">       <label for="s2id_autogen4_search" class="select2-offscreen">Default Biller</label>       <input type="text" autocomplete="off" autocorrect="off" autocapitalize="off" spellcheck="false" class="select2-input" role="combobox" aria-expanded="true" aria-autocomplete="list" aria-owns="select2-results-4" id="s2id_autogen4_search" placeholder="">   </div>   <ul class="select2-results" role="listbox" id="select2-results-4">   </ul></div></div><select name="biller" class="form-control" id="default_biller" required="required" style="width: 100%; display: none;" data-bv-field="biller" tabindex="-1" title="Default Biller">
<option value="0"></option>
<option value="24" selected="selected">Rasel Mahmud- Azan</option>
<option value="142">Rasel Mahmud- ES</option>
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
</select><i class="form-control-feedback" data-bv-icon-for="biller" style="display: none;"></i>
<small class="help-block" data-bv-validator="notEmpty" data-bv-for="biller" data-bv-result="NOT_VALIDATED" style="display: none;">Please enter/select a value</small></div>
</div>
<div class="col-md-4 col-sm-4">
<div class="form-group has-feedback">
<label for="customer1">Default Customer *</label>                            <div class="select2-container form-control" id="s2id_customer1" style="width:100%;"><a href="javascript:void(0)" class="select2-choice" tabindex="-1">   <span class="select2-chosen" id="select2-chosen-2">Walk in Customer </span><abbr class="select2-search-choice-close"></abbr>   <span class="select2-arrow" role="presentation"><b role="presentation"></b></span></a><label for="s2id_autogen2" class="select2-offscreen">Default Customer</label><input class="select2-focusser select2-offscreen" type="text" aria-haspopup="true" role="button" aria-labelledby="select2-chosen-2" id="s2id_autogen2"><div class="select2-drop select2-display-none select2-with-searchbox">   <div class="select2-search">       <label for="s2id_autogen2_search" class="select2-offscreen">Default Customer</label>       <input type="text" autocomplete="off" autocorrect="off" autocapitalize="off" spellcheck="false" class="select2-input" role="combobox" aria-expanded="true" aria-autocomplete="list" aria-owns="select2-results-2" id="s2id_autogen2_search" placeholder="">   </div>   <ul class="select2-results" role="listbox" id="select2-results-2">   </ul></div></div><input type="text" name="customer" value="318" id="customer1" data-placeholder="Select Customer" required="required" class="form-control" style="width: 100%; display: none;" data-bv-field="customer" tabindex="-1" title="Default Customer"><i class="form-control-feedback" data-bv-icon-for="customer" style="display: none;"></i>
<small class="help-block" data-bv-validator="notEmpty" data-bv-for="customer" data-bv-result="NOT_VALIDATED" style="display: none;">Please enter/select a value</small></div>
</div>

<div class="col-md-4 col-sm-4">
<div class="form-group has-feedback">
<label for="display_time">Display Time *</label>                            <div class="select2-container form-control" id="s2id_display_time"><a href="javascript:void(0)" class="select2-choice" tabindex="-1">   <span class="select2-chosen" id="select2-chosen-5">Yes</span><abbr class="select2-search-choice-close"></abbr>   <span class="select2-arrow" role="presentation"><b role="presentation"></b></span></a><label for="s2id_autogen5" class="select2-offscreen">Display Time</label><input class="select2-focusser select2-offscreen" type="text" aria-haspopup="true" role="button" aria-labelledby="select2-chosen-5" id="s2id_autogen5"><div class="select2-drop select2-display-none select2-with-searchbox">   <div class="select2-search">       <label for="s2id_autogen5_search" class="select2-offscreen">Display Time</label>       <input type="text" autocomplete="off" autocorrect="off" autocapitalize="off" spellcheck="false" class="select2-input" role="combobox" aria-expanded="true" aria-autocomplete="list" aria-owns="select2-results-5" id="s2id_autogen5_search" placeholder="">   </div>   <ul class="select2-results" role="listbox" id="select2-results-5">   </ul></div></div><select name="display_time" class="form-control" id="display_time" required="required" data-bv-field="display_time" tabindex="-1" title="Display Time" style="display: none;">
<option value="1" selected="selected">Yes</option>
<option value="0">No</option>
</select><i class="form-control-feedback" data-bv-icon-for="display_time" style="display: none;"></i>
<small class="help-block" data-bv-validator="notEmpty" data-bv-for="display_time" data-bv-result="NOT_VALIDATED" style="display: none;">Please enter/select a value</small></div>
</div>

<div class="col-md-4 col-sm-4">
<div class="form-group has-feedback">
<label for="keyboard">On-Screen Keyboard *</label>                            <div class="select2-container form-control" id="s2id_keyboard"><a href="javascript:void(0)" class="select2-choice" tabindex="-1">   <span class="select2-chosen" id="select2-chosen-6">Yes</span><abbr class="select2-search-choice-close"></abbr>   <span class="select2-arrow" role="presentation"><b role="presentation"></b></span></a><label for="s2id_autogen6" class="select2-offscreen">On-Screen Keyboard</label><input class="select2-focusser select2-offscreen" type="text" aria-haspopup="true" role="button" aria-labelledby="select2-chosen-6" id="s2id_autogen6"><div class="select2-drop select2-display-none select2-with-searchbox">   <div class="select2-search">       <label for="s2id_autogen6_search" class="select2-offscreen">On-Screen Keyboard</label>       <input type="text" autocomplete="off" autocorrect="off" autocapitalize="off" spellcheck="false" class="select2-input" role="combobox" aria-expanded="true" aria-autocomplete="list" aria-owns="select2-results-6" id="s2id_autogen6_search" placeholder="">   </div>   <ul class="select2-results" role="listbox" id="select2-results-6">   </ul></div></div><select name="keyboard" class="form-control" id="keyboard" required="required" data-bv-field="keyboard" tabindex="-1" title="On-Screen Keyboard" style="display: none;">
<option value="1" selected="selected">Yes</option>
<option value="0">No</option>
</select><i class="form-control-feedback" data-bv-icon-for="keyboard" style="display: none;"></i>
<small class="help-block" data-bv-validator="notEmpty" data-bv-for="keyboard" data-bv-result="NOT_VALIDATED" style="display: none;">Please enter/select a value</small></div>
</div>
<div class="col-md-4 col-sm-4">
<div class="form-group has-feedback">
<label for="product_button_color">Product Button Color *</label>                            <div class="select2-container form-control" id="s2id_product_button_color"><a href="javascript:void(0)" class="select2-choice" tabindex="-1">   <span class="select2-chosen" id="select2-chosen-7">Default</span><abbr class="select2-search-choice-close"></abbr>   <span class="select2-arrow" role="presentation"><b role="presentation"></b></span></a><label for="s2id_autogen7" class="select2-offscreen">Product Button Color</label><input class="select2-focusser select2-offscreen" type="text" aria-haspopup="true" role="button" aria-labelledby="select2-chosen-7" id="s2id_autogen7"><div class="select2-drop select2-display-none select2-with-searchbox">   <div class="select2-search">       <label for="s2id_autogen7_search" class="select2-offscreen">Product Button Color</label>       <input type="text" autocomplete="off" autocorrect="off" autocapitalize="off" spellcheck="false" class="select2-input" role="combobox" aria-expanded="true" aria-autocomplete="list" aria-owns="select2-results-7" id="s2id_autogen7_search" placeholder="">   </div>   <ul class="select2-results" role="listbox" id="select2-results-7">   </ul></div></div><select name="product_button_color" class="form-control" id="product_button_color" required="required" data-bv-field="product_button_color" tabindex="-1" title="Product Button Color" style="display: none;">
<option value="default" selected="selected">Default</option>
<option value="primary">Primary</option>
<option value="info">Info</option>
<option value="warning">Warning</option>
<option value="danger">Danger</option>
</select><i class="form-control-feedback" data-bv-icon-for="product_button_color" style="display: none;"></i>
<small class="help-block" data-bv-validator="notEmpty" data-bv-for="product_button_color" data-bv-result="NOT_VALIDATED" style="display: none;">Please enter/select a value</small></div>
</div>
<div class="col-md-4 col-sm-4">
<div class="form-group has-feedback">
<label for="tooltips">Tool tips *</label>                            <div class="select2-container form-control" id="s2id_tooltips"><a href="javascript:void(0)" class="select2-choice" tabindex="-1">   <span class="select2-chosen" id="select2-chosen-8">Yes</span><abbr class="select2-search-choice-close"></abbr>   <span class="select2-arrow" role="presentation"><b role="presentation"></b></span></a><label for="s2id_autogen8" class="select2-offscreen">Tool tips</label><input class="select2-focusser select2-offscreen" type="text" aria-haspopup="true" role="button" aria-labelledby="select2-chosen-8" id="s2id_autogen8"><div class="select2-drop select2-display-none select2-with-searchbox">   <div class="select2-search">       <label for="s2id_autogen8_search" class="select2-offscreen">Tool tips</label>       <input type="text" autocomplete="off" autocorrect="off" autocapitalize="off" spellcheck="false" class="select2-input" role="combobox" aria-expanded="true" aria-autocomplete="list" aria-owns="select2-results-8" id="s2id_autogen8_search" placeholder="">   </div>   <ul class="select2-results" role="listbox" id="select2-results-8">   </ul></div></div><select name="tooltips" class="form-control" id="tooltips" required="required" data-bv-field="tooltips" tabindex="-1" title="Tool tips" style="display: none;">
<option value="1" selected="selected">Yes</option>
<option value="0">No</option>
</select><i class="form-control-feedback" data-bv-icon-for="tooltips" style="display: none;"></i>
<small class="help-block" data-bv-validator="notEmpty" data-bv-for="tooltips" data-bv-result="NOT_VALIDATED" style="display: none;">Please enter/select a value</small></div>
</div>
<div class="col-md-4 col-sm-4">
<div class="form-group has-feedback">
<label for="rounding">Rounding *</label>                            <div class="select2-container form-control" id="s2id_rounding"><a href="javascript:void(0)" class="select2-choice" tabindex="-1">   <span class="select2-chosen" id="select2-chosen-9">Disable</span><abbr class="select2-search-choice-close"></abbr>   <span class="select2-arrow" role="presentation"><b role="presentation"></b></span></a><label for="s2id_autogen9" class="select2-offscreen">Rounding</label><input class="select2-focusser select2-offscreen" type="text" aria-haspopup="true" role="button" aria-labelledby="select2-chosen-9" id="s2id_autogen9"><div class="select2-drop select2-display-none select2-with-searchbox">   <div class="select2-search">       <label for="s2id_autogen9_search" class="select2-offscreen">Rounding</label>       <input type="text" autocomplete="off" autocorrect="off" autocapitalize="off" spellcheck="false" class="select2-input" role="combobox" aria-expanded="true" aria-autocomplete="list" aria-owns="select2-results-9" id="s2id_autogen9_search" placeholder="">   </div>   <ul class="select2-results" role="listbox" id="select2-results-9">   </ul></div></div><select name="rounding" class="form-control" id="rounding" required="required" data-bv-field="rounding" tabindex="-1" title="Rounding" style="display: none;">
<option value="0" selected="selected">Disable</option>
<option value="1">To nearest 0.05</option>
<option value="2">To nearest 0.50</option>
<option value="3">To nearest number (integer)</option>
<option value="4">To next number (integer)</option>
</select><i class="form-control-feedback" data-bv-icon-for="rounding" style="display: none;"></i>
<small class="help-block" data-bv-validator="notEmpty" data-bv-for="rounding" data-bv-result="NOT_VALIDATED" style="display: none;">Please enter/select a value</small></div>
</div>
<div class="col-md-4 col-sm-4">
<div class="form-group has-feedback">
<label for="item_order">Item Order *</label>                                                        <div class="select2-container form-control" id="s2id_item_order"><a href="javascript:void(0)" class="select2-choice" tabindex="-1">   <span class="select2-chosen" id="select2-chosen-10">Default</span><abbr class="select2-search-choice-close"></abbr>   <span class="select2-arrow" role="presentation"><b role="presentation"></b></span></a><label for="s2id_autogen10" class="select2-offscreen">Item Order</label><input class="select2-focusser select2-offscreen" type="text" aria-haspopup="true" role="button" aria-labelledby="select2-chosen-10" id="s2id_autogen10"><div class="select2-drop select2-display-none select2-with-searchbox">   <div class="select2-search">       <label for="s2id_autogen10_search" class="select2-offscreen">Item Order</label>       <input type="text" autocomplete="off" autocorrect="off" autocapitalize="off" spellcheck="false" class="select2-input" role="combobox" aria-expanded="true" aria-autocomplete="list" aria-owns="select2-results-10" id="s2id_autogen10_search" placeholder="">   </div>   <ul class="select2-results" role="listbox" id="select2-results-10">   </ul></div></div><select name="item_order" class="form-control" id="item_order" required="required" data-bv-field="item_order" tabindex="-1" title="Item Order" style="display: none;">
<option value="0" selected="selected">Default</option>
<option value="1">Category</option>
</select><i class="form-control-feedback" data-bv-icon-for="item_order" style="display: none;"></i>
<small class="help-block" data-bv-validator="notEmpty" data-bv-for="item_order" data-bv-result="NOT_VALIDATED" style="display: none;">Please enter/select a value</small></div>
</div>
<div class="col-md-4 col-sm-4">
<div class="form-group has-feedback">
<label for="after_sale_page">After Sale Page *</label>                                                        <div class="select2-container form-control" id="s2id_after_sale_page"><a href="javascript:void(0)" class="select2-choice" tabindex="-1">   <span class="select2-chosen" id="select2-chosen-11">Receipt</span><abbr class="select2-search-choice-close"></abbr>   <span class="select2-arrow" role="presentation"><b role="presentation"></b></span></a><label for="s2id_autogen11" class="select2-offscreen">After Sale Page</label><input class="select2-focusser select2-offscreen" type="text" aria-haspopup="true" role="button" aria-labelledby="select2-chosen-11" id="s2id_autogen11"><div class="select2-drop select2-display-none select2-with-searchbox">   <div class="select2-search">       <label for="s2id_autogen11_search" class="select2-offscreen">After Sale Page</label>       <input type="text" autocomplete="off" autocorrect="off" autocapitalize="off" spellcheck="false" class="select2-input" role="combobox" aria-expanded="true" aria-autocomplete="list" aria-owns="select2-results-11" id="s2id_autogen11_search" placeholder="">   </div>   <ul class="select2-results" role="listbox" id="select2-results-11">   </ul></div></div><select name="after_sale_page" class="form-control" id="after_sale_page" required="required" data-bv-field="after_sale_page" tabindex="-1" title="After Sale Page" style="display: none;">
<option value="0" selected="selected">Receipt</option>
<option value="1">POS</option>
</select><i class="form-control-feedback" data-bv-icon-for="after_sale_page" style="display: none;"></i>
<small class="help-block" data-bv-validator="notEmpty" data-bv-for="after_sale_page" data-bv-result="NOT_VALIDATED" style="display: none;">Please enter/select a value</small></div>
</div>
<div class="col-md-4 col-sm-4">
<div class="form-group has-feedback">
<label for="customer_details">Display Customer Details on Receipt *</label>                                                        <div class="select2-container form-control" id="s2id_customer_details"><a href="javascript:void(0)" class="select2-choice" tabindex="-1">   <span class="select2-chosen" id="select2-chosen-12">No</span><abbr class="select2-search-choice-close"></abbr>   <span class="select2-arrow" role="presentation"><b role="presentation"></b></span></a><label for="s2id_autogen12" class="select2-offscreen">Display Customer Details on Receipt</label><input class="select2-focusser select2-offscreen" type="text" aria-haspopup="true" role="button" aria-labelledby="select2-chosen-12" id="s2id_autogen12"><div class="select2-drop select2-display-none select2-with-searchbox">   <div class="select2-search">       <label for="s2id_autogen12_search" class="select2-offscreen">Display Customer Details on Receipt</label>       <input type="text" autocomplete="off" autocorrect="off" autocapitalize="off" spellcheck="false" class="select2-input" role="combobox" aria-expanded="true" aria-autocomplete="list" aria-owns="select2-results-12" id="s2id_autogen12_search" placeholder="">   </div>   <ul class="select2-results" role="listbox" id="select2-results-12">   </ul></div></div><select name="customer_details" class="form-control" id="customer_details" required="required" data-bv-field="customer_details" tabindex="-1" title="Display Customer Details on Receipt" style="display: none;">
<option value="0" selected="selected">No</option>
<option value="1">Yes</option>
</select><i class="form-control-feedback" data-bv-icon-for="customer_details" style="display: none;"></i>
<small class="help-block" data-bv-validator="notEmpty" data-bv-for="customer_details" data-bv-result="NOT_VALIDATED" style="display: none;">Please enter/select a value</small></div>
</div>
</fieldset>
<fieldset class="scheduler-border">
<legend class="scheduler-border">POS Printing</legend>

<div class="col-md-12">
<div class="form-group has-feedback">
<label for="remote_printing">Printing *</label>                                                        <div class="select2-container form-control select2" id="s2id_remote_printing" style="width:100%;"><a href="javascript:void(0)" class="select2-choice" tabindex="-1">   <span class="select2-chosen" id="select2-chosen-13">Web Browser</span><abbr class="select2-search-choice-close"></abbr>   <span class="select2-arrow" role="presentation"><b role="presentation"></b></span></a><label for="s2id_autogen13" class="select2-offscreen">Printing</label><input class="select2-focusser select2-offscreen" type="text" aria-haspopup="true" role="button" aria-labelledby="select2-chosen-13" id="s2id_autogen13"><div class="select2-drop select2-display-none select2-with-searchbox">   <div class="select2-search">       <label for="s2id_autogen13_search" class="select2-offscreen">Printing</label>       <input type="text" autocomplete="off" autocorrect="off" autocapitalize="off" spellcheck="false" class="select2-input" role="combobox" aria-expanded="true" aria-autocomplete="list" aria-owns="select2-results-13" id="s2id_autogen13_search" placeholder="">   </div>   <ul class="select2-results" role="listbox" id="select2-results-13">   </ul></div></div><select name="remote_printing" class="form-control select2" id="remote_printing" style="width: 100%; display: none;" required="required" data-bv-field="remote_printing" tabindex="-1" title="Printing">
<option value="0">PHP Server (only for local installation)</option>
<option value="1" selected="selected">Web Browser</option>
<option value="3">PHP POS Print Server (live or local server)</option>
</select><i class="form-control-feedback" data-bv-icon-for="remote_printing" style="display: none;"></i>
<span class="help-block">For local single machine installation: <strong>PHP Server</strong> will be the best choice and for live server or local server setup (LAN): you can install <strong>PHP Pos Print Server</strong> locally on each machine (recommended) or use web browser printing feature.</span>
<span class="help-block">Download: <a href="https://github.com/Tecdiary/ppp" target="_blank">PHP Pos Print Server</a></span>
<small class="help-block" data-bv-validator="notEmpty" data-bv-for="remote_printing" data-bv-result="NOT_VALIDATED" style="display: none;">Please enter/select a value</small></div>
</div>
<div class="clearfix"></div>

<div class="printers" style="display: none;">

<div class="col-md-6">
<div class="form-group">
<label for="auto_print">Auto Print Receipt</label> <strong>*</strong>
<div class="select2-container form-control select2" id="s2id_auto_print" style="width:100%;"><a href="javascript:void(0)" class="select2-choice" tabindex="-1">   <span class="select2-chosen" id="select2-chosen-14">No</span><abbr class="select2-search-choice-close"></abbr>   <span class="select2-arrow" role="presentation"><b role="presentation"></b></span></a><label for="s2id_autogen14" class="select2-offscreen">Auto Print Receipt</label><input class="select2-focusser select2-offscreen" type="text" aria-haspopup="true" role="button" aria-labelledby="select2-chosen-14" id="s2id_autogen14"><div class="select2-drop select2-display-none select2-with-searchbox">   <div class="select2-search">       <label for="s2id_autogen14_search" class="select2-offscreen">Auto Print Receipt</label>       <input type="text" autocomplete="off" autocorrect="off" autocapitalize="off" spellcheck="false" class="select2-input" role="combobox" aria-expanded="true" aria-autocomplete="list" aria-owns="select2-results-14" id="s2id_autogen14_search" placeholder="">   </div>   <ul class="select2-results" role="listbox" id="select2-results-14">   </ul></div></div><select name="auto_print" class="form-control select2" id="auto_print" style="width: 100%; display: none;" tabindex="-1" title="Auto Print Receipt">
<option value="1">Yes</option>
<option value="0" selected="selected">No</option>
</select>
</div>
</div>

<div class="ppp">
<div class="col-md-6">
<div class="form-group has-feedback">
<label for="local_printers">Use local printer setup (POS Print Server) *</label>                                    <div class="select2-container form-control tip" id="s2id_local_printers" data-original-title="" title=""><a href="javascript:void(0)" class="select2-choice" tabindex="-1">   <span class="select2-chosen" id="select2-chosen-15">Yes</span><abbr class="select2-search-choice-close"></abbr>   <span class="select2-arrow" role="presentation"><b role="presentation"></b></span></a><label for="s2id_autogen15" class="select2-offscreen">Use local printer setup (POS Print Server)</label><input class="select2-focusser select2-offscreen" type="text" aria-haspopup="true" role="button" aria-labelledby="select2-chosen-15" id="s2id_autogen15"><div class="select2-drop select2-display-none select2-with-searchbox">   <div class="select2-search">       <label for="s2id_autogen15_search" class="select2-offscreen">Use local printer setup (POS Print Server)</label>       <input type="text" autocomplete="off" autocorrect="off" autocapitalize="off" spellcheck="false" class="select2-input" role="combobox" aria-expanded="true" aria-autocomplete="list" aria-owns="select2-results-15" id="s2id_autogen15_search" placeholder="">   </div>   <ul class="select2-results" role="listbox" id="select2-results-15">   </ul></div></div><select name="local_printers" class="form-control tip" id="local_printers" required="required" data-bv-field="local_printers" tabindex="-1" title="" style="display: none;" data-original-title="Use local printer setup (POS Print Server)">
<option value="1" selected="selected">Yes</option>
<option value="0">No</option>
</select><i class="form-control-feedback" data-bv-icon-for="local_printers" style="display: none;"></i>
<small class="help-block" data-bv-validator="notEmpty" data-bv-for="local_printers" data-bv-result="NOT_VALIDATED" style="display: none;">Please enter/select a value</small></div>
</div>
</div>

<div class="lp">
<div class="col-md-6">
<div class="form-group">
<label for="receipt_printer">Receipt Printer</label> <strong>*</strong>
<div class="select2-container form-control select2" id="s2id_receipt_printer" style="width:100%;"><a href="javascript:void(0)" class="select2-choice" tabindex="-1">   <span class="select2-chosen" id="select2-chosen-16">&nbsp;</span><abbr class="select2-search-choice-close"></abbr>   <span class="select2-arrow" role="presentation"><b role="presentation"></b></span></a><label for="s2id_autogen16" class="select2-offscreen">Receipt Printer</label><input class="select2-focusser select2-offscreen" type="text" aria-haspopup="true" role="button" aria-labelledby="select2-chosen-16" id="s2id_autogen16"><div class="select2-drop select2-display-none select2-with-searchbox">   <div class="select2-search">       <label for="s2id_autogen16_search" class="select2-offscreen">Receipt Printer</label>       <input type="text" autocomplete="off" autocorrect="off" autocapitalize="off" spellcheck="false" class="select2-input" role="combobox" aria-expanded="true" aria-autocomplete="list" aria-owns="select2-results-16" id="s2id_autogen16_search" placeholder="">   </div>   <ul class="select2-results" role="listbox" id="select2-results-16">   </ul></div></div><select name="receipt_printer" class="form-control select2" id="receipt_printer" style="width: 100%; display: none;" tabindex="-1" title="Receipt Printer">
</select>
</div>
</div>
<div class="col-md-6">
<div class="form-group">
<label for="order_printers">Order Printers</label> <strong>*</strong>
<div class="select2-container select2-container-multi form-control select2" id="s2id_order_printers" style="width: 100%; display: block;"><ul class="select2-choices">  <li class="select2-search-field">    <label for="s2id_autogen17" class="select2-offscreen">Order Printers</label>    <input type="text" autocomplete="off" autocorrect="off" autocapitalize="off" spellcheck="false" class="select2-input" id="s2id_autogen17" placeholder="" style="width: 20px;">  </li></ul><div class="select2-drop select2-drop-multi select2-display-none">   <ul class="select2-results">   <li class="select2-no-results">No matches found</li></ul></div></div><select name="order_printers[]" multiple="" class="form-control select2" id="order_printers" style="width: 100%; display: none;" tabindex="-1">
</select>
</div>
</div>
<div class="col-md-6">
<div class="form-group">
<label for="cash_drawer_codes">Open Cash Drawer Code</label>                                    <input type="text" name="cash_drawer_codes" value="x1C" class="form-control" id="cash_drawer_codes" placeholder="\x1C">
</div>
</div>
</div>

</div>
</fieldset>
<fieldset class="scheduler-border">
<legend class="scheduler-border">Custom fields for receipt</legend>
<div class="col-md-6 col-sm-6">
<div class="form-group">
<label for="tcf1">Custom Field 1 Title</label>                            <input type="text" name="cf_title1" value="GST Reg" class="form-control tip" id="tcf1" data-original-title="" title="">
</div>
</div>
<div class="col-md-6 col-sm-6">
<div class="form-group">
<label for="vcf1">Custom Field 1 Value</label>                            <input type="text" name="cf_value1" value="123456789" class="form-control tip" id="vcf1" data-original-title="" title="">
</div>
</div>
<div class="col-md-6 col-sm-6">
<div class="form-group">
<label for="tcf2">Custom Field 2 Title</label>                            <input type="text" name="cf_title2" value="VAT Reg" class="form-control tip" id="tcf2" data-original-title="" title="">
</div>
</div>
<div class="col-md-6 col-sm-6">
<div class="form-group">
<label for="vcf2">Custom Field 2 Value</label>                            <input type="text" name="cf_value2" value="987654321" class="form-control tip" id="vcf2" data-original-title="" title="">
</div>
</div>
</fieldset>
<fieldset class="scheduler-border">
<legend class="scheduler-border">Shortcuts</legend>
<p>Ctrl, Shift and Alt with any other letter (Ctrl+Shift+A). Function keys (F1 - F12) are supported too.</p>

<div class="col-md-4 col-sm-4">
<div class="form-group">
<label for="focus_add_item">Focus Add Item Input</label>                            <input type="text" name="focus_add_item" value="Ctrl+F3" class="form-control tip" id="focus_add_item" data-original-title="" title="">
</div>
</div>
<div class="col-md-4 col-sm-4">
<div class="form-group">
<label for="add_manual_product">Add Manual Item to Sale</label>                            <input type="text" name="add_manual_product" value="Ctrl+Shift+M" class="form-control tip" id="add_manual_product" data-original-title="" title="">
</div>
</div>
<div class="col-md-4 col-sm-4">
<div class="form-group">
<label for="customer_selection">Customer Input</label>                            <input type="text" name="customer_selection" value="Ctrl+Shift+C" class="form-control tip" id="customer_selection" data-original-title="" title="">
</div>
</div>
<div class="col-md-4 col-sm-4">
<div class="form-group">
<label for="add_customer">Add Customer</label>                            <input type="text" name="add_customer" value="Ctrl+Shift+A" class="form-control tip" id="add_customer" data-original-title="" title="">
</div>
</div>
<div class="col-md-4 col-sm-4">
<div class="form-group">
<label for="toggle_category_slider">Toggle Categories Slider</label>                            <input type="text" name="toggle_category_slider" value="Ctrl+F11" class="form-control tip" id="toggle_category_slider" data-original-title="" title="">
</div>
</div>
<div class="col-md-4 col-sm-4">
<div class="form-group">
<label for="toggle_subcategory_slider">Toggle Subcategories Slider</label>                            <input type="text" name="toggle_subcategory_slider" value="Ctrl+F12" class="form-control tip" id="toggle_subcategory_slider" data-original-title="" title="">
</div>
</div>
<div class="col-md-4 col-sm-4">
<div class="form-group">
<label for="toggle_brands_slider">Toggle Brands Slider</label>                            <input type="text" name="toggle_brands_slider" value="" class="form-control tip" id="toggle_brands_slider" data-original-title="" title="">
</div>
</div>
<div class="col-md-4 col-sm-4">
<div class="form-group">
<label for="cancel_sale">Cancel Sale</label>                            <input type="text" name="cancel_sale" value="F4" class="form-control tip" id="cancel_sale" data-original-title="" title="">
</div>
</div>
<div class="col-md-4 col-sm-4">
<div class="form-group">
<label for="suspend_sale">Suspend Sale</label>                            <input type="text" name="suspend_sale" value="F7" class="form-control tip" id="suspend_sale" data-original-title="" title="">
</div>
</div>
<div class="col-md-4 col-sm-4">
<div class="form-group">
<label for="print_items_list">Print items list</label>                            <input type="text" name="print_items_list" value="F9" class="form-control tip" id="print_items_list" data-original-title="" title="">
</div>
</div>
<div class="col-md-4 col-sm-4">
<div class="form-group">
<label for="finalize_sale">Finalize Sale</label>                            <input type="text" name="finalize_sale" value="F8" class="form-control tip" id="finalize_sale" data-original-title="" title="">
</div>
</div>
<div class="col-md-4 col-sm-4">
<div class="form-group">
<label for="today_sale">Today's Sale</label>                            <input type="text" name="today_sale" value="Ctrl+F1" class="form-control tip" id="today_sale" data-original-title="" title="">
</div>
</div>
<div class="col-md-4 col-sm-4">
<div class="form-group">
<label for="open_hold_bills">Open Suspended Sales</label>                            <input type="text" name="open_hold_bills" value="Ctrl+F2" class="form-control tip" id="open_hold_bills" data-original-title="" title="">
</div>
</div>
<div class="col-md-4 col-sm-4">
<div class="form-group">
<label for="close_register">Close Register</label>                            <input type="text" name="close_register" value="Ctrl+F10" class="form-control tip" id="close_register" data-original-title="" title="">
</div>
</div>
</fieldset>

<fieldset class="scheduler-border">
<legend class="scheduler-border">Payment Gateways</legend>
<div class="col-md-4 col-sm-4">
<div class="form-group has-feedback">
<label for="paypal_pro">Paypal Pro *</label>                            <div class="select2-container form-control" id="s2id_paypal_pro"><a href="javascript:void(0)" class="select2-choice" tabindex="-1">   <span class="select2-chosen" id="select2-chosen-18">No</span><abbr class="select2-search-choice-close"></abbr>   <span class="select2-arrow" role="presentation"><b role="presentation"></b></span></a><label for="s2id_autogen18" class="select2-offscreen">Paypal Pro</label><input class="select2-focusser select2-offscreen" type="text" aria-haspopup="true" role="button" aria-labelledby="select2-chosen-18" id="s2id_autogen18"><div class="select2-drop select2-display-none select2-with-searchbox">   <div class="select2-search">       <label for="s2id_autogen18_search" class="select2-offscreen">Paypal Pro</label>       <input type="text" autocomplete="off" autocorrect="off" autocapitalize="off" spellcheck="false" class="select2-input" role="combobox" aria-expanded="true" aria-autocomplete="list" aria-owns="select2-results-18" id="s2id_autogen18_search" placeholder="">   </div>   <ul class="select2-results" role="listbox" id="select2-results-18">   </ul></div></div><select name="paypal_pro" class="form-control" id="paypal_pro" required="required" data-bv-field="paypal_pro" tabindex="-1" title="Paypal Pro" style="display: none;">
<option value="1">Yes</option>
<option value="0" selected="selected">No</option>
</select><i class="form-control-feedback" data-bv-icon-for="paypal_pro" style="display: none;"></i>
<small class="help-block" data-bv-validator="notEmpty" data-bv-for="paypal_pro" data-bv-result="NOT_VALIDATED" style="display: none;">Please enter/select a value</small></div>
</div>
<div class="clearfix"></div>
<div id="paypal_pro_con" style="display: none;">
<div class="col-md-3 col-sm-3">
<div class="form-group">
<label for="APIUsername">Paypal Pro API Username</label>                                <input type="text" name="APIUsername" value="" class="form-control tip" id="APIUsername" data-original-title="" title="">
</div>
</div>
<div class="col-md-3 col-sm-3">
<div class="form-group">
<label for="APIPassword">Paypal Pro API Password</label>                                <input type="text" name="APIPassword" value="" class="form-control tip" id="APIPassword" data-original-title="" title="">
</div>
</div>
<div class="col-md-6 col-sm-6">
<div class="form-group">
<label for="APISignature">Paypal Pro API Signature</label>                                <input type="text" name="APISignature" value="" class="form-control tip" id="APISignature" data-original-title="" title="">
</div>
</div>
<div class="clearfix"></div>
</div>
<div class="col-md-4 col-sm-4">
<div class="form-group has-feedback">
<label for="stripe">Stripe *</label>                            <div class="select2-container form-control" id="s2id_stripe"><a href="javascript:void(0)" class="select2-choice" tabindex="-1">   <span class="select2-chosen" id="select2-chosen-19">No</span><abbr class="select2-search-choice-close"></abbr>   <span class="select2-arrow" role="presentation"><b role="presentation"></b></span></a><label for="s2id_autogen19" class="select2-offscreen">Stripe</label><input class="select2-focusser select2-offscreen" type="text" aria-haspopup="true" role="button" aria-labelledby="select2-chosen-19" id="s2id_autogen19"><div class="select2-drop select2-display-none select2-with-searchbox">   <div class="select2-search">       <label for="s2id_autogen19_search" class="select2-offscreen">Stripe</label>       <input type="text" autocomplete="off" autocorrect="off" autocapitalize="off" spellcheck="false" class="select2-input" role="combobox" aria-expanded="true" aria-autocomplete="list" aria-owns="select2-results-19" id="s2id_autogen19_search" placeholder="">   </div>   <ul class="select2-results" role="listbox" id="select2-results-19">   </ul></div></div><select name="stripe" class="form-control" id="stripe" required="required" data-bv-field="stripe" tabindex="-1" title="Stripe" style="display: none;">
<option value="1">Yes</option>
<option value="0" selected="selected">No</option>
</select><i class="form-control-feedback" data-bv-icon-for="stripe" style="display: none;"></i>
<small class="help-block" data-bv-validator="notEmpty" data-bv-for="stripe" data-bv-result="NOT_VALIDATED" style="display: none;">Please enter/select a value</small></div>
</div>
<div class="clearfix"></div>
<div id="stripe_con" style="display: none;">
<div class="col-md-6 col-sm-6">
<div class="form-group">
<label for="stripe_secret_key">Stripe Secret Key</label>                                <input type="text" name="stripe_secret_key" value="" class="form-control tip" id="stripe_secret_key" data-original-title="" title="">
</div>
</div>
<div class="col-md-6 col-sm-6">
<div class="form-group">
<label for="stripe_publishable_key">Stripe Publishable Key</label>                                <input type="text" name="stripe_publishable_key" value="" class="form-control tip" id="stripe_publishable_key" data-original-title="" title="">
</div>
</div>
<div class="clearfix"></div>
</div>
<div class="clearfix"></div>
<div class="col-md-4 col-sm-4">
<div class="form-group has-feedback">
<label for="authorize">Authorize.net *</label>                            <div class="select2-container form-control" id="s2id_authorize"><a href="javascript:void(0)" class="select2-choice" tabindex="-1">   <span class="select2-chosen" id="select2-chosen-20">No</span><abbr class="select2-search-choice-close"></abbr>   <span class="select2-arrow" role="presentation"><b role="presentation"></b></span></a><label for="s2id_autogen20" class="select2-offscreen">Authorize.net</label><input class="select2-focusser select2-offscreen" type="text" aria-haspopup="true" role="button" aria-labelledby="select2-chosen-20" id="s2id_autogen20"><div class="select2-drop select2-display-none select2-with-searchbox">   <div class="select2-search">       <label for="s2id_autogen20_search" class="select2-offscreen">Authorize.net</label>       <input type="text" autocomplete="off" autocorrect="off" autocapitalize="off" spellcheck="false" class="select2-input" role="combobox" aria-expanded="true" aria-autocomplete="list" aria-owns="select2-results-20" id="s2id_autogen20_search" placeholder="">   </div>   <ul class="select2-results" role="listbox" id="select2-results-20">   </ul></div></div><select name="authorize" class="form-control" id="authorize" required="required" data-bv-field="authorize" tabindex="-1" title="Authorize.net" style="display: none;">
<option value="1">Yes</option>
<option value="0" selected="selected">No</option>
</select><i class="form-control-feedback" data-bv-icon-for="authorize" style="display: none;"></i>
<small class="help-block" data-bv-validator="notEmpty" data-bv-for="authorize" data-bv-result="NOT_VALIDATED" style="display: none;">Please enter/select a value</small></div>
</div>
<div class="clearfix"></div>
<div id="authorize_con" style="display: none;">
<div class="col-md-6 col-sm-6">
<div class="form-group">
<label for="api_login_id">API Login ID</label>                                <input type="text" name="api_login_id" value="" class="form-control tip" id="api_login_id" data-original-title="" title="">
</div>
</div>
<div class="col-md-6 col-sm-6">
<div class="form-group">
<label for="api_transaction_key">API Transaction Key</label>                                <input type="text" name="api_transaction_key" value="" class="form-control tip" id="api_transaction_key" data-original-title="" title="">
</div>
</div>
<div class="clearfix"></div>
</div>
</fieldset>

<input type="submit" name="update_settings" value="Update Settings" class="btn btn-primary" disabled="disabled">

</form>            </div>

</div>
</div>
</div>

<script type="text/javascript">
$(document).ready(function (e) {
$("#order_printers").select2().select2('val', null);
if ($('#remote_printing').val() == 1) {
$('.printers').slideUp();
} else if ($('#remote_printing').val() == 0) {
$('.printers').slideDown();
$('.ppp').slideUp();
$('.lp').slideDown();
} else {
$('.printers').slideDown();
$('.ppp').slideDown();
if ($('#local_printers').val() == 1) {
$('.lp').slideUp();
} else {
$('.lp').slideDown();
}
}
$('#remote_printing').change(function () {
if ($(this).val() == 1) {
$('.printers').slideUp();
} else if ($(this).val() == 0) {
$('.printers').slideDown();
$('.ppp').slideUp();
$('.lp').slideDown();
} else {
$('.printers').slideDown();
$('.ppp').slideDown();
if ($('#local_printers').val() == 1) {
$('.lp').slideUp();
} else {
$('.lp').slideDown();
}
}
});
$('#local_printers').change(function () {
if ($(this).val() == 1) {
$('.lp').slideUp();
} else {
$('.lp').slideDown();
}
});


$('#pos_setting').bootstrapValidator({
feedbackIcons: {
valid: 'fa fa-check',
invalid: 'fa fa-times',
validating: 'fa fa-refresh'
}, excluded: [':disabled']
});
$('select.select').select2({minimumResultsForSearch: 7});
$('input[type="checkbox"],[type="radio"]').not('.skip').iCheck({
checkboxClass: 'icheckbox_square-blue',
radioClass: 'iradio_square-blue',
increaseArea: '20%' // optional
});

$('#customer1').val('318').select2({
minimumInputLength: 1,
data: [],
initSelection: function (element, callback) {
$.ajax({
type: "get", async: false,
url: site.base_url+"customers/getCustomer/" + $(element).val(),
dataType: "json",
success: function (data) {
callback(data[0]);
}
});
},
ajax: {
url: site.base_url + "customers/suggestions",
dataType: 'json',
quietMillis: 15,
data: function (term, page) {
return {
term: term,
limit: 10
};
},
results: function (data, page) {
if (data.results != null) {
return {results: data.results};
} else {
return {results: [{id: '', text: 'No Match Found'}]};
}
}
}
});

$('#paypal_pro').change(function () {
var pp = $(this).val();
if (pp == 1) {
$('#paypal_pro_con').slideDown();
} else {
$('#paypal_pro_con').slideUp();
}
});
$('#stripe').change(function () {
var st = $(this).val();
if (st == 1) {
$('#stripe_con').slideDown();
} else {
$('#stripe_con').slideUp();
}
});
$('#authorize').change(function () {
var st = $(this).val();
if (st == 1) {
$('#authorize_con').slideDown();
} else {
$('#authorize_con').slideUp();
}
});
var st = '0';
var pp = '0';
var az = '0';
if (st == 1) {
$('#stripe_con').slideDown();
} else {
$('#stripe_con').slideUp();
}
if (pp == 1) {
$('#paypal_pro_con').slideDown();
} else {
$('#paypal_pro_con').slideUp();
}
if (st == 1) {
$('#authorize_con').slideDown();
} else {
$('#authorize_con').slideUp();
}

});
</script>
<div class="clearfix"></div>
</div>

    
@endsection