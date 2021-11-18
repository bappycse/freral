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

    <div class="box">
        <div class="box-header">
           <h2 class="blue"><i class="fa-fw fa fa-plus"></i>Add Return</h2>
        </div>
        <div class="box-content">
        <div class="row">
        <div class="col-lg-12">
        <p class="introtext">Please fill in the information below. The field labels marked with * are required input fields.</p>
        <form action="http://localhost/azanwholesale/admin/returns/add" data-toggle="validator" role="form" enctype="multipart/form-data" method="post" accept-charset="utf-8" novalidate="novalidate" class="bv-form">
        <button type="submit" class="bv-hidden-submit" style="display: none; width: 0px; height: 0px;" tabindex="-1"></button>
        <input type="hidden" name="token" value="9a3c433dc3415c75f18a81c7d5c3ce01">
        <div class="row">
        <div class="col-lg-12">
        <div class="col-md-4">
           <div class="form-group">
              <label for="redate">Date *</label>                                    <input type="text" name="date" value="" class="form-control input-tip datetime" id="redate" required="required" data-original-title="" title="" data-bv-field="date">
              <small class="help-block" data-bv-validator="notEmpty" data-bv-for="date" data-bv-result="NOT_VALIDATED" style="display: none;">Please enter/select a value</small>
           </div>
        </div>
        <div class="col-md-4">
           <div class="form-group">
              <label for="reref">Reference No</label>                                <input type="text" name="reference_no" value="" class="form-control input-tip" id="reref" data-original-title="" title="">
           </div>
        </div>
        <div class="col-md-4">
           <div class="form-group">
              <label for="rebiller">Biller *</label>                                    
              <div >
                 <a href="javascript:void(0)">   <span>Rasel Mahmud- ES</span>
                  <abbr></abbr>   
                  <span ><b role="presentation"></b></span></a><label for="s2id_autogen1" class="select2-offscreen">Biller</label><input class="select2-focusser select2-offscreen" type="text" aria-haspopup="true" role="button" aria-labelledby="select2-chosen-1" id="s2id_autogen1">
                 <div class="select2-drop select2-display-none select2-with-searchbox">
                    <div class="select2-search">       <label for="s2id_autogen1_search" class="select2-offscreen">Biller</label>       <input type="text" autocomplete="off" autocorrect="off" autocapitalize="off" spellcheck="false" class="select2-input" role="combobox" aria-expanded="true" aria-autocomplete="list" aria-owns="select2-results-1" id="s2id_autogen1_search" placeholder="">   </div>
                    <ul class="select2-results" role="listbox" id="select2-results-1">   </ul>
                 </div>
              </div>
              <select name="biller" id="rebiller" data-placeholder="Select Biller" required="required" class="form-control input-tip select" style="width: 100%; display: none;" tabindex="-1" title="" data-original-title="Biller" data-bv-field="biller">
                 <option value=""></option>
                 <option value="24">Rasel Mahmud- Azan</option>
                 <option value="142" selected="selected">Rasel Mahmud- ES</option>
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
              <small class="help-block" data-bv-validator="notEmpty" data-bv-for="biller" data-bv-result="NOT_VALIDATED" style="display: none;">Please enter/select a value</small>
           </div>
        </div>

@endsection


