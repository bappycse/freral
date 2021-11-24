@extends('admin.layouts.master')

@section('title')
    Add Adjustment
@endsection
@section('content')
<div class="row">
    <div class="col-sm-12 col-md-12">
      <ul class="breadcrumb">
        <li>
          <a href="#">Home
          </a>
        </li>
        <li>
          <a href="#">Products
          </a>
        </li>
        <li class="active">Add Adjustment
        </li>
        <li class="right_log hidden-xs">
          Your IP Address ::1 
          <span class="hidden-sm">( Last login at: 04/11/2021 15:11  )
          </span>                            
        </li>
      </ul>
    </div>
  </div>
  <div class="box">
    <div class="box-header">
      <h2 class="blue">
        <i class="fa-fw fa fa-plus">
        </i>Add Adjustment
      </h2>
    </div>
    <div class="box-content">
      <div class="row">
        <div class="col-lg-12">
          <p class="introtext">Please fill in the information below. The field labels marked with * are required input fields.
          </p>
          <form action="http://localhost/azanholesale/admin/products/add_adjustment" data-toggle="validator" role="form" enctype="multipart/form-data" method="post" accept-charset="utf-8" novalidate="novalidate" class="bv-form">
            <button type="submit" class="bv-hidden-submit" style="display: none; width: 0px; height: 0px;" tabindex="-1">
            </button>
            <input type="hidden" name="token" value="a87bb44939469f870da2265662b35dba">
            <div class="row">
              <div class="col-lg-12">
                <div class="col-md-4">
                  <div class="form-group">
                    <label for="qadate">Date *
                    </label>                                    
                    <input type="text" name="date" value="" class="form-control input-tip datetime" id="qadate" required="required" data-original-title="" title="" data-bv-field="date">
                    <small class="help-block" data-bv-validator="notEmpty" data-bv-for="date" data-bv-result="NOT_VALIDATED" style="display: none;">Please enter/select a value
                    </small>
                  </div>
                </div>
                <div class="col-md-4">
                  <div class="form-group">
                    <label for="qaref">Reference No
                    </label>                                
                    <input type="text" name="reference_no" value="" class="form-control input-tip" id="qaref" data-original-title="" title="">
                  </div>
                </div>
                <input type="hidden" name="count_id" value="">
                <div class="col-md-4">
                  <div class="form-group">
                    <label for="qawarehouse">Warehouse *
                    </label>                                    
                    <div class="select2-container form-control input-tip select" id="s2id_qawarehouse" style="width:100%;" data-original-title="" title="">
                      <a href="javascript:void(0)" class="select2-choice" tabindex="-1">   
                        <span class="select2-chosen" id="select2-chosen-1">Eurasia Supplies
                        </span>
                        <abbr class="select2-search-choice-close">
                        </abbr>   
                        <span class="select2-arrow" role="presentation">
                          <b role="presentation">
                          </b>
                        </span>
                      </a>
                      <label for="s2id_autogen1" class="select2-offscreen">Warehouse
                      </label>
                      <input class="select2-focusser select2-offscreen" type="text" aria-haspopup="true" role="button" aria-labelledby="select2-chosen-1" id="s2id_autogen1">
                      <div class="select2-drop select2-display-none select2-with-searchbox">   
                        <div class="select2-search">       
                          <label for="s2id_autogen1_search" class="select2-offscreen">Warehouse
                          </label>       
                          <input type="text" autocomplete="off" autocorrect="off" autocapitalize="off" spellcheck="false" class="select2-input" role="combobox" aria-expanded="true" aria-autocomplete="list" aria-owns="select2-results-1" id="s2id_autogen1_search" placeholder="">   
                        </div>   
                        <ul class="select2-results" role="listbox" id="select2-results-1">   
                        </ul>
                      </div>
                    </div>
                    <select name="warehouse" id="qawarehouse" class="form-control input-tip select" data-placeholder="Select Warehouse" required="required" style="width: 100%; display: none;" tabindex="-1" title="" data-original-title="Warehouse" data-bv-field="warehouse">
                      <option value="">
                      </option>
                      <option value="6">Azan Wholesale
                      </option>
                      <option value="7" selected="selected">Eurasia Supplies
                      </option>
                      <option value="8">Shop Eurasia Supplies
                      </option>
                      <option value="9">Eurasia SKS Shop
                      </option>
                    </select>
                    <small class="help-block" data-bv-validator="notEmpty" data-bv-for="warehouse" data-bv-result="NOT_VALIDATED" style="display: none;">Please enter/select a value
                    </small>
                  </div>
                </div>
                <div class="col-md-4">
                  <div class="form-group">
                    <label for="document">Attach Document
                    </label>                                
                    <span class="file-input file-input-new">
                      <div class="input-group ">
                        {{-- <div tabindex="-1" class="form-control file-caption  kv-fileinput-caption">
                          <div class="file-caption-name">
                          </div>
                        </div> --}}
                        <div class="input-group-btn">
                          {{-- <div class="btn btn-primary btn-file"> 
                            <i class="fa fa-folder-open">
                            </i> &nbsp;Browse ...  --}}
                            <input id="document" type="file" data-browse-label="Browse ..." name="document" data-show-upload="false" data-show-preview="false" class="form-control file">
                          {{-- </div> --}}
                        </div>
                      </div>
                    </span>
                  </div>
                </div>
                <div class="clearfix">
                </div>
                <div class="col-md-12" id="sticker" style="z-index: 2;">
                  <div class="well well-sm">
                    <div class="form-group" style="margin-bottom:0;">
                      <div class="input-group wide-tip">
                        <div class="input-group-addon" style="padding-left: 10px; padding-right: 10px;">
                          <i class="fa fa-2x fa-barcode addIcon">
                          </i>
                        </div>
                        <input type="text" name="add_item" value="" class="form-control input-lg ui-autocomplete-input" id="add_item" placeholder="Please add products to order list" autocomplete="off">
                      </div>
                    </div>
                    <div class="clearfix">
                    </div>
                  </div>
                </div>
                <div class="col-md-12">
                  <div class="control-group table-group">
                    <label class="table-label">Products *
                    </label>
                    <div class="controls table-controls">
                      <table id="qaTable" class="table items table-striped table-bordered table-condensed table-hover">
                        <thead>
                          <tr>
                            <th>Product Name (Product Code)
                            </th>
                            <th class="col-md-2">Variant
                            </th>
                            <th class="col-md-1">Type
                            </th>
                            <th class="col-md-1">Quantity
                            </th>
                            <th class="col-md-4">Serial Number
                            </th>                                            
                            <th style="max-width: 30px !important; text-align: center;">
                              <i class="fa fa-trash-o" style="opacity:0.5; filter:alpha(opacity=50);">
                              </i>
                            </th>
                          </tr>
                        </thead>
                        <tbody>
                        </tbody>
                        <tfoot>
                        </tfoot>
                      </table>
                    </div>
                  </div>
                </div>
                <div class="clearfix">
                </div>
                <div class="col-md-12">
                  <div class="form-group">
                    <label for="qanote">Note
                    </label>                                    
                    <div class="redactor_box">
                      <ul class="redactor_toolbar" id="redactor_toolbar_1">
                        <div class="redactor_dropdown redactor_dropdown_box_formatting" style="display: none;">
                          <a href="#" class=" redactor_dropdown_p" tabindex="-1">Normal text
                          </a>
                          <a href="#" class="redactor_format_pre redactor_dropdown_pre" tabindex="-1">Code
                          </a>
                          <a href="#" class="redactor_format_h3 redactor_dropdown_h3" tabindex="-1">Header 3
                          </a>
                          <a href="#" class="redactor_format_h4 redactor_dropdown_h4" tabindex="-1">Header 4
                          </a>
                        </div>
                        <li>
                          <a href="javascript:;" title="Formatting" tabindex="-1" class="redactor_btn redactor_btn_formatting">
                          </a>
                        </li>
                        <li class="redactor_separator">
                        </li>
                        <li>
                          <a href="javascript:;" title="Align text to the left" tabindex="-1" class="redactor_btn redactor_btn_alignleft">
                          </a>
                        </li>
                        <li>
                          <a href="javascript:;" title="Center text" tabindex="-1" class="redactor_btn redactor_btn_aligncenter">
                          </a>
                        </li>
                        <li>
                          <a href="javascript:;" title="Align text to the right" tabindex="-1" class="redactor_btn redactor_btn_alignright">
                          </a>
                        </li>
                        <li>
                          <a href="javascript:;" title="Justify text" tabindex="-1" class="redactor_btn redactor_btn_justify">
                          </a>
                        </li>
                        <li class="redactor_separator">
                        </li>
                        <li>
                          <a href="javascript:;" title="Bold" tabindex="-1" class="redactor_btn redactor_btn_bold">
                          </a>
                        </li>
                        <li>
                          <a href="javascript:;" title="Italic" tabindex="-1" class="redactor_btn redactor_btn_italic">
                          </a>
                        </li>
                        <li>
                          <a href="javascript:;" title="Underline" tabindex="-1" class="redactor_btn redactor_btn_underline">
                          </a>
                        </li>
                        <li class="redactor_separator">
                        </li>
                        <li>
                          <a href="javascript:;" title="• Unordered List" tabindex="-1" class="redactor_btn redactor_btn_unorderedlist">
                          </a>
                        </li>
                        <li>
                          <a href="javascript:;" title="1. Ordered List" tabindex="-1" class="redactor_btn redactor_btn_orderedlist">
                          </a>
                        </li>
                        <li class="redactor_separator">
                        </li>
                        <div class="redactor_dropdown redactor_dropdown_box_link" style="display: none;">
                          <a href="#" class=" redactor_dropdown_link" tabindex="-1">Insert link
                          </a>
                          <a href="#" class=" redactor_dropdown_unlink" tabindex="-1">Unlink
                          </a>
                        </div>
                        <li>
                          <a href="javascript:;" title="Link" tabindex="-1" class="redactor_btn redactor_btn_link">
                          </a>
                        </li>
                        <li class="redactor_separator">
                        </li>
                        <li>
                          <a href="javascript:;" title="HTML" tabindex="-1" class="redactor_btn redactor_btn_html">
                          </a>
                        </li>
                      </ul>
                      <div class="redactor_form-control redactor_editor" contenteditable="true" dir="ltr" style="min-height: 100px;">
                        <p>​
                        </p>
                      </div>
                      <textarea name="note" cols="40" rows="10" class="form-control" id="qanote" style="margin-top: 10px; height: 100px; display: none;" dir="ltr">
                      </textarea>
                    </div>
                  </div>
                </div>
                <div class="clearfix">
                </div>
                <div class="col-md-12">
                  <div class="fprom-group">
                    <input type="submit" name="add_adjustment" value="Submit" id="add_adjustment" class="btn btn-primary" style="padding: 6px 15px; margin:15px 0;">
                    <button type="button" class="btn btn-danger" id="reset" tabindex="-1">Reset
                    </button>
                  </div>
                </div>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
  
@endsection