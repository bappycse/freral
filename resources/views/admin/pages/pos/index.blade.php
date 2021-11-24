@extends('admin.layouts.master_pos')
@section('title')
Add Product
@endsection
@section('content')
<!DOCTYPE html>
<html>
   <head>
      <meta charset="utf-8">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title>POS Module | Azan Wholesale</title>
      <script type="text/javascript">if(parent.frames.length !== 0){top.location = 'http://localhost/azanwholesale/admin/pos';}</script>
      <base href="http://localhost/azanwholesale/"/>
      <meta http-equiv="cache-control" content="max-age=0"/>
      <meta http-equiv="cache-control" content="no-cache"/>
      <meta http-equiv="expires" content="0"/>
      <meta http-equiv="pragma" content="no-cache"/>
      <link rel="shortcut icon" href="http://localhost/azanwholesale/themes/default/admin/assets/images/icon.png"/>
      <link rel="stylesheet" href="http://localhost/azanwholesale/themes/default/admin/assets/styles/theme.css" type="text/css"/>
      <link rel="stylesheet" href="http://localhost/azanwholesale/themes/default/admin/assets/styles/style.css" type="text/css"/>
      <link rel="stylesheet" href="http://localhost/azanwholesale/themes/default/admin/assets/pos/css/posajax.css" type="text/css"/>
      <link rel="stylesheet" href="http://localhost/azanwholesale/themes/default/admin/assets/pos/css/print.css" type="text/css" media="print"/>
      <link href="http://localhost/azanwholesale/assets/custom/pos.css" rel="stylesheet"/>
      <script type="text/javascript" src="http://localhost/azanwholesale/themes/default/admin/assets/js/jquery-2.0.3.min.js"></script>
      <script type="text/javascript" src="http://localhost/azanwholesale/themes/default/admin/assets/js/jquery-migrate-1.2.1.min.js"></script>
      <!--[if lt IE 9]>
      <script src="http://localhost/azanwholesale/themes/default/admin/assets/js/jquery.js"></script>
      <![endif]-->
   </head>
   <body>
      <noscript>
         <div class="global-site-notice noscript">
            <div class="notice-inner">
               <p><strong>JavaScript seems to be disabled in your browser.</strong><br>You must have JavaScript enabled in
                  your browser to utilize the functionality of this website.
               </p>
            </div>
         </div>
      </noscript>
      <div id="wrapper">
         <header id="header" class="navbar">
            <div class="container">
               <a class="navbar-brand" href="http://localhost/azanwholesale/admin/"><span class="logo"><span class="pos-logo-lg">Azan Wholesale</span><span class="pos-logo-sm">POS</span></span></a>
               <div class="header-nav">
                  <ul class="nav navbar-nav pull-right">
                     <li class="dropdown">
                        <a class="btn account dropdown-toggle" data-toggle="dropdown" href="#">
                           <img alt="" src="http://localhost/azanwholesale/themes/default/admin/assets/images/male.png" class="mini_avatar img-rounded">
                           <div class="user hidden-small">
                              <span>Welcome! jasim</span>
                           </div>
                        </a>
                        <ul class="dropdown-menu pull-right">
                           <li>
                              <a href="http://localhost/azanwholesale/admin/auth/profile/42">
                              <i class="fa fa-user"></i> Profile                                </a>
                           </li>
                           <li>
                              <a href="http://localhost/azanwholesale/admin/auth/profile/42/#cpassword">
                              <i class="fa fa-key"></i> Change Password                                </a>
                           </li>
                           <li class="divider"></li>
                           <li>
                              <a href="http://localhost/azanwholesale/admin/auth/logout">
                              <i class="fa fa-sign-out"></i> Logout                                </a>
                           </li>
                        </ul>
                     </li>
                  </ul>
                  <ul class="nav navbar-nav pull-right">
                     <li class="dropdown">
                        <a class="btn bblue pos-tip" title="Dashboard" data-placement="bottom" href="http://localhost/azanwholesale/admin/welcome">
                        <i class="fa fa-dashboard"></i>
                        </a>
                     </li>
                     <li class="dropdown hidden-sm hidden-small">
                        <a class="btn pos-tip" title="Settings" data-placement="bottom" href="http://localhost/azanwholesale/admin/pos/settings">
                        <i class="fa fa-cogs"></i>
                        </a>
                     </li>
                     <li class="dropdown hidden-xs hidden-small">
                        <a class="btn pos-tip" title="Calculator" data-placement="bottom" href="#" data-toggle="dropdown">
                        <i class="fa fa-calculator"></i>
                        </a>
                        <ul class="dropdown-menu pull-right calc">
                           <li class="dropdown-content">
                              <span id="inlineCalc"></span>
                           </li>
                        </ul>
                     </li>
                     <li class="dropdown hidden-sm hidden-small">
                        <a class="btn pos-tip" title="Shortcuts" data-placement="bottom" href="#" data-toggle="modal" data-target="#sckModal">
                        <i class="fa fa-key"></i>
                        </a>
                     </li>
                     <li class="dropdown hidden-small">
                        <a class="btn pos-tip" title="View Bill Screen" data-placement="bottom" href="http://localhost/azanwholesale/admin/pos/view_bill" target="_blank">
                        <i class="fa fa-laptop"></i>
                        </a>
                     </li>
                     <li class="dropdown">
                        <a class="btn blightOrange pos-tip" id="opened_bills" title="<span>Suspended Sales</span>" data-placement="bottom" data-html="true" href="http://localhost/azanwholesale/admin/pos/opened_bills" data-toggle="ajax">
                        <i class="fa fa-th"></i>
                        </a>
                     </li>
                     <li class="dropdown hidden-small">
                        <a class="btn bdarkGreen pos-tip" id="register_details" title="<span>Register Details</span>" data-placement="bottom" data-html="true" href="http://localhost/azanwholesale/admin/pos/register_details" data-toggle="modal" data-target="#myModal">
                        <i class="fa fa-check-circle"></i>
                        </a>
                     </li>
                     <li class="dropdown">
                        <a class="btn borange pos-tip" id="close_register" title="<span>Close Register</span>" data-placement="bottom" data-html="true" data-backdrop="static" href="http://localhost/azanwholesale/admin/pos/close_register" data-toggle="modal" data-target="#myModal">
                        <i class="fa fa-times-circle"></i>
                        </a>
                     </li>
                     <li class="dropdown hidden-small">
                        <a class="btn borange pos-tip" id="add_expense" title="<span>Add Expense</span>" data-placement="bottom" data-html="true" href="http://localhost/azanwholesale/admin/purchases/add_expense" data-toggle="modal" data-target="#myModal">
                        <i class="fa fa-dollar"></i>
                        </a>
                     </li>
                     <li class="dropdown">
                        <a class="btn bdarkGreen pos-tip" id="today_profit" title="<span>Today's Profit</span>" data-placement="bottom" data-html="true" href="http://localhost/azanwholesale/admin/reports/profit" data-toggle="modal" data-target="#myModal">
                        <i class="fa fa-hourglass-half"></i>
                        </a>
                     </li>
                     <li class="dropdown">
                        <a class="btn bdarkGreen pos-tip" id="today_sale" title="<span>Today's Sale</span>" data-placement="bottom" data-html="true" href="http://localhost/azanwholesale/admin/pos/today_sale" data-toggle="modal" data-target="#myModal">
                        <i class="fa fa-heart"></i>
                        </a>
                     </li>
                     <li class="dropdown hidden-xs">
                        <a class="btn bblue pos-tip" title="List Open Registers" data-placement="bottom" href="http://localhost/azanwholesale/admin/pos/registers">
                        <i class="fa fa-list"></i>
                        </a>
                     </li>
                     <li class="dropdown hidden-xs">
                        <a class="btn bred pos-tip" title="Clear all locally saved data" data-placement="bottom" id="clearLS" href="#">
                        <i class="fa fa-eraser"></i>
                        </a>
                     </li>
                  </ul>
                  <ul class="nav navbar-nav pull-right hidden-smallest">
                     <li class="dropdown">
                        <a class="btn bblack" style="cursor: default;"><span id="display_time"></span></a>
                     </li>
                  </ul>
               </div>
            </div>
         </header>
         <div id="content">
            <div class="c1">
               <div class="pos">
                  <div id="pos">
                     <form action="http://localhost/azanwholesale/admin/pos" data-toggle="validator" role="form" id="pos-sale-form" method="post" accept-charset="utf-8">
                        <input type="hidden" name="token" value="92ef4e6aeb1857c03144e435045113d6" />
                        <div id="leftdiv">
                           <div id="printhead">
                              <h4 style="text-transform:uppercase;">Azan Wholesale</h4>
                              <h5 style="text-transform:uppercase;">Order List</h5>
                              Date 21/11/2021 18:43                        
                           </div>
                           <div id="left-top">
                              <div
                                 style="position: absolute; left:-9999px;"><input type="text" name="test" value=""  id="test" class="kb-pad" /></div>
                              <div class="form-group">
                                 <div class="input-group" style="z-index:1;">
                                    <input type="text" name="customer" value=""  id="poscustomer" data-placeholder="Select Customer" required="required" class="form-control pos-input-tip" style="width:100%;" />
                                    <div class="input-group-addon no-print" style="padding: 2px 8px; border-left: 0;">
                                       <a href="#" id="toogle-customer-read-attr" class="external">
                                       <i class="fa fa-pencil" id="addIcon" style="font-size: 1.2em;"></i>
                                       </a>
                                    </div>
                                    <div class="input-group-addon no-print" style="padding: 2px 7px; border-left: 0;">
                                       <a href="#" id="view-customer" class="external" data-toggle="modal" data-target="#myModal">
                                       <i class="fa fa-eye" id="addIcon" style="font-size: 1.2em;"></i>
                                       </a>
                                    </div>
                                    <div class="input-group-addon no-print" style="padding: 2px 8px;">
                                       <a href="http://localhost/azanwholesale/admin/customers/add" id="add-customer" class="external" data-toggle="modal" data-target="#myModal">
                                       <i class="fa fa-plus-circle" id="addIcon" style="font-size: 1.5em;"></i>
                                       </a>
                                    </div>
                                 </div>
                                 <div style="clear:both;"></div>
                              </div>
                              <div class="no-print">
                                 <div class="form-group">
                                    <select name="warehouse" id="poswarehouse" class="form-control pos-input-tip" data-placeholder="Select Warehouse" required="required" style="width:100%;" >
                                       <option value=""></option>
                                       <option value="6">Azan Wholesale</option>
                                       <option value="7" selected="selected">Eurasia Supplies</option>
                                       <option value="8">Shop Eurasia Supplies</option>
                                       <option value="9">Eurasia SKS Shop</option>
                                    </select>
                                 </div>
                                 <div class="form-group" id="ui">
                                    <div class="input-group">
                                       <input type="text" name="add_item" value=""  class="form-control pos-tip" id="add_item" data-placement="top" data-trigger="focus" placeholder="Scan/Search product by name/code" title="Please start typing code/name for suggestions or just scan barcode" />
                                       <div class="input-group-addon" style="padding: 2px 8px;">
                                          <a href="#" id="addManually">
                                          <i class="fa fa-plus-circle" id="addIcon" style="font-size: 1.5em;"></i>
                                          </a>
                                       </div>
                                    </div>
                                    <div style="clear:both;"></div>
                                 </div>
                              </div>
                           </div>
                           <div id="print">
                              <div id="left-middle">
                                 <div id="product-list">
                                    <table class="table items table-striped table-bordered table-condensed table-hover sortable_table"
                                       id="posTable" style="margin-bottom: 0;">
                                       <thead>
                                          <tr>
                                             <th width="40%">Product</th>
                                             <th width="15%">Price</th>
                                             <th width="15%">Qty</th>
                                             <th width="20%">Subtotal</th>
                                             <th style="width: 5%; text-align: center;">
                                                <i class="fa fa-trash-o" style="opacity:0.5; filter:alpha(opacity=50);"></i>
                                             </th>
                                          </tr>
                                       </thead>
                                       <tbody>
                                       </tbody>
                                    </table>
                                    <div style="clear:both;"></div>
                                 </div>
                              </div>
                              <div style="clear:both;"></div>
                              <div id="left-bottom">
                                 <table id="totalTable"
                                    style="width:100%; float:right; padding:5px; color:#000; background: #FFF;">
                                    <tr>
                                       <td style="padding: 5px 10px;border-top: 1px solid #DDD;">Items</td>
                                       <td class="text-right" style="padding: 5px 10px;font-size: 14px; font-weight:bold;border-top: 1px solid #DDD;">
                                          <span id="titems">0</span>
                                       </td>
                                       <td style="padding: 5px 10px;border-top: 1px solid #DDD;">Total</td>
                                       <td class="text-right" style="padding: 5px 10px;font-size: 14px; font-weight:bold;border-top: 1px solid #DDD;">
                                          <span id="total">0.00</span>
                                       </td>
                                    </tr>
                                    <tr>
                                       <td style="padding: 5px 10px;">Order Tax                                            <a href="#" id="pptax2">
                                          <i class="fa fa-edit"></i>
                                          </a>
                                       </td>
                                       <td class="text-right" style="padding: 5px 10px;font-size: 14px; font-weight:bold;">
                                          <span id="ttax2">0.00</span>
                                       </td>
                                       <td style="padding: 5px 10px;">Discount                                                                                        <a href="#" id="ppdiscount">
                                          <i class="fa fa-edit"></i>
                                          </a>
                                       </td>
                                       <td class="text-right" style="padding: 5px 10px;font-weight:bold;">
                                          <span id="tds">0.00</span>
                                       </td>
                                    </tr>
                                    <tr>
                                       <td style="padding: 5px 10px; border-top: 1px solid #666; border-bottom: 1px solid #333; font-weight:bold; background:#333; color:#FFF;" colspan="2">
                                          Total Payable                                            <a href="#" id="pshipping">
                                          <i class="fa fa-plus-square"></i>
                                          </a>
                                          <span id="tship"></span>
                                       </td>
                                       <td class="text-right" style="padding:5px 10px 5px 10px; font-size: 14px;border-top: 1px solid #666; border-bottom: 1px solid #333; font-weight:bold; background:#333; color:#FFF;" colspan="2">
                                          <span id="gtotal">0.00</span>
                                       </td>
                                    </tr>
                                 </table>
                                 <div class="clearfix"></div>
                                 <div id="botbuttons" class="col-xs-12 text-center">
                                    <input type="hidden" name="biller" id="biller" value="24"/>
                                    <div class="row">
                                       <div class="col-xs-4" style="padding: 0;">
                                          <div class="btn-group-vertical btn-block">
                                             <button type="button" class="btn btn-warning btn-block btn-flat"
                                                id="suspend">
                                             Suspend                                                </button>
                                             <button type="button" class="btn btn-danger btn-block btn-flat"
                                                id="reset">
                                             Cancel                                                </button>
                                          </div>
                                       </div>
                                       <div class="col-xs-4" style="padding: 0;">
                                          <div class="btn-group-vertical btn-block">
                                             <button type="button" class="btn btn-info btn-block" id="print_order">
                                             Order                                                </button>
                                             <button type="button" class="btn btn-primary btn-block" id="print_bill">
                                             Bill                                                </button>
                                          </div>
                                       </div>
                                       <div class="col-xs-4" style="padding: 0;">
                                          <button type="button" class="btn btn-success btn-block" id="payment" style="height:67px;">
                                          <i class="fa fa-money" style="margin-right: 5px;"></i>Payment                                            </button>
                                       </div>
                                    </div>
                                 </div>
                                 <div style="clear:both; height:5px;"></div>
                                 <div id="num">
                                    <div id="icon"></div>
                                 </div>
                                 <span id="hidesuspend"></span>
                                 <input type="hidden" name="pos_note" value="" id="pos_note">
                                 <input type="hidden" name="staff_note" value="" id="staff_note">
                                 <div id="payment-con">
                                    <input type="hidden" name="amount[]" id="amount_val_1" value=""/>
                                    <input type="hidden" name="balance_amount[]" id="balance_amount_1" value=""/>
                                    <input type="hidden" name="paid_by[]" id="paid_by_val_1" value="cash"/>
                                    <input type="hidden" name="cc_no[]" id="cc_no_val_1" value=""/>
                                    <input type="hidden" name="paying_gift_card_no[]" id="paying_gift_card_no_val_1" value=""/>
                                    <input type="hidden" name="cc_holder[]" id="cc_holder_val_1" value=""/>
                                    <input type="hidden" name="cheque_no[]" id="cheque_no_val_1" value=""/>
                                    <input type="hidden" name="cc_month[]" id="cc_month_val_1" value=""/>
                                    <input type="hidden" name="cc_year[]" id="cc_year_val_1" value=""/>
                                    <input type="hidden" name="cc_type[]" id="cc_type_val_1" value=""/>
                                    <input type="hidden" name="cc_cvv2[]" id="cc_cvv2_val_1" value=""/>
                                    <input type="hidden" name="payment_note[]" id="payment_note_val_1" value=""/>
                                    <input type="hidden" name="amount[]" id="amount_val_2" value=""/>
                                    <input type="hidden" name="balance_amount[]" id="balance_amount_2" value=""/>
                                    <input type="hidden" name="paid_by[]" id="paid_by_val_2" value="cash"/>
                                    <input type="hidden" name="cc_no[]" id="cc_no_val_2" value=""/>
                                    <input type="hidden" name="paying_gift_card_no[]" id="paying_gift_card_no_val_2" value=""/>
                                    <input type="hidden" name="cc_holder[]" id="cc_holder_val_2" value=""/>
                                    <input type="hidden" name="cheque_no[]" id="cheque_no_val_2" value=""/>
                                    <input type="hidden" name="cc_month[]" id="cc_month_val_2" value=""/>
                                    <input type="hidden" name="cc_year[]" id="cc_year_val_2" value=""/>
                                    <input type="hidden" name="cc_type[]" id="cc_type_val_2" value=""/>
                                    <input type="hidden" name="cc_cvv2[]" id="cc_cvv2_val_2" value=""/>
                                    <input type="hidden" name="payment_note[]" id="payment_note_val_2" value=""/>
                                    <input type="hidden" name="amount[]" id="amount_val_3" value=""/>
                                    <input type="hidden" name="balance_amount[]" id="balance_amount_3" value=""/>
                                    <input type="hidden" name="paid_by[]" id="paid_by_val_3" value="cash"/>
                                    <input type="hidden" name="cc_no[]" id="cc_no_val_3" value=""/>
                                    <input type="hidden" name="paying_gift_card_no[]" id="paying_gift_card_no_val_3" value=""/>
                                    <input type="hidden" name="cc_holder[]" id="cc_holder_val_3" value=""/>
                                    <input type="hidden" name="cheque_no[]" id="cheque_no_val_3" value=""/>
                                    <input type="hidden" name="cc_month[]" id="cc_month_val_3" value=""/>
                                    <input type="hidden" name="cc_year[]" id="cc_year_val_3" value=""/>
                                    <input type="hidden" name="cc_type[]" id="cc_type_val_3" value=""/>
                                    <input type="hidden" name="cc_cvv2[]" id="cc_cvv2_val_3" value=""/>
                                    <input type="hidden" name="payment_note[]" id="payment_note_val_3" value=""/>
                                    <input type="hidden" name="amount[]" id="amount_val_4" value=""/>
                                    <input type="hidden" name="balance_amount[]" id="balance_amount_4" value=""/>
                                    <input type="hidden" name="paid_by[]" id="paid_by_val_4" value="cash"/>
                                    <input type="hidden" name="cc_no[]" id="cc_no_val_4" value=""/>
                                    <input type="hidden" name="paying_gift_card_no[]" id="paying_gift_card_no_val_4" value=""/>
                                    <input type="hidden" name="cc_holder[]" id="cc_holder_val_4" value=""/>
                                    <input type="hidden" name="cheque_no[]" id="cheque_no_val_4" value=""/>
                                    <input type="hidden" name="cc_month[]" id="cc_month_val_4" value=""/>
                                    <input type="hidden" name="cc_year[]" id="cc_year_val_4" value=""/>
                                    <input type="hidden" name="cc_type[]" id="cc_type_val_4" value=""/>
                                    <input type="hidden" name="cc_cvv2[]" id="cc_cvv2_val_4" value=""/>
                                    <input type="hidden" name="payment_note[]" id="payment_note_val_4" value=""/>
                                    <input type="hidden" name="amount[]" id="amount_val_5" value=""/>
                                    <input type="hidden" name="balance_amount[]" id="balance_amount_5" value=""/>
                                    <input type="hidden" name="paid_by[]" id="paid_by_val_5" value="cash"/>
                                    <input type="hidden" name="cc_no[]" id="cc_no_val_5" value=""/>
                                    <input type="hidden" name="paying_gift_card_no[]" id="paying_gift_card_no_val_5" value=""/>
                                    <input type="hidden" name="cc_holder[]" id="cc_holder_val_5" value=""/>
                                    <input type="hidden" name="cheque_no[]" id="cheque_no_val_5" value=""/>
                                    <input type="hidden" name="cc_month[]" id="cc_month_val_5" value=""/>
                                    <input type="hidden" name="cc_year[]" id="cc_year_val_5" value=""/>
                                    <input type="hidden" name="cc_type[]" id="cc_type_val_5" value=""/>
                                    <input type="hidden" name="cc_cvv2[]" id="cc_cvv2_val_5" value=""/>
                                    <input type="hidden" name="payment_note[]" id="payment_note_val_5" value=""/>
                                 </div>
                                 <input name="order_tax" type="hidden" value="1" id="postax2">
                                 <input name="discount" type="hidden" value="" id="posdiscount">
                                 <input name="shipping" type="hidden" value="0" id="posshipping">
                                 <input type="hidden" name="rpaidby" id="rpaidby" value="cash" style="display: none;"/>
                                 <input type="hidden" name="total_items" id="total_items" value="0" style="display: none;"/>
                                 <input type="submit" id="submit_sale" value="Submit Sale" style="display: none;"/>
                              </div>
                           </div>
                        </div>
                     </form>
                     <div id="cp">
                        <div id="cpinner">
                           <div class="quick-menu">
                              <div id="proContainer">
                                 <div id="ajaxproducts">
                                    <div id="item-list" style="overflow: scroll;">
                                       <div><button id="product-1672645" type="button" value='5000347090936' title="Aquafresh Big Teeth 6-8 years Toothpaste 50ml" class="btn-prni btn-default product pos-tip" data-container="body"><img src="http://localhost/azanwholesale/assets/uploads/thumbs/b5623d942d9d13cb921ad39df989dc43.png" alt="Aquafresh Big Teeth 6-8 years Toothpaste 50ml" class='img-rounded' /><span>Aquafresh Big Teeth 6-8 years Toothpaste&#8230;</span></button><button id="product-1675385" type="button" value='533031' title="Aquafresh Kids Cavity Protection Toothpaste 130g" class="btn-prni btn-default product pos-tip" data-container="body"><img src="http://localhost/azanwholesale/assets/uploads/thumbs/6549f1cafa02c79781c48ea73309c578.jpg" alt="Aquafresh Kids Cavity Protection Toothpaste 130g" class='img-rounded' /><span>Aquafresh Kids Cavity Protection Toothpaste&#8230;</span></button><button id="product-1672646" type="button" value='5000347090943' title="Aquafresh Little Teeth 3-5 years Toothpaste 50ml" class="btn-prni btn-default product pos-tip" data-container="body"><img src="http://localhost/azanwholesale/assets/uploads/thumbs/cbaab84cc5823c16c7dc2a654823a9fd.png" alt="Aquafresh Little Teeth 3-5 years Toothpaste 50ml" class='img-rounded' /><span>Aquafresh Little Teeth 3-5 years Toothpaste&#8230;</span></button><button id="product-1674208" type="button" value='5000347090967' title="Aquafresh Milk Teeth 0-2 years Toothpaste 50ml" class="btn-prni btn-default product pos-tip" data-container="body"><img src="http://localhost/azanwholesale/assets/uploads/thumbs/331e5444f34c5793df59d714b798a4ae.png" alt="Aquafresh Milk Teeth 0-2 years Toothpaste 50ml" class='img-rounded' /><span>Aquafresh Milk Teeth 0-2 years Toothpaste&#8230;</span></button><button id="product-1673424" type="button" value='5052449626469' title="Asda Little Angels Baby Lotion 500ml" class="btn-prni btn-default product pos-tip" data-container="body"><img src="http://localhost/azanwholesale/assets/uploads/thumbs/7f75e8a4066bb95a6f5b2fd5ac0f438d.jpg" alt="Asda Little Angels Baby Lotion 500ml" class='img-rounded' /><span>Asda Little Angels Baby Lotion 500ml</span></button><button id="product-1676304" type="button" value='381371164042' title="Aveeno Baby Calming Comfort Bath + Lotion Set" class="btn-prni btn-default product pos-tip" data-container="body"><img src="http://localhost/azanwholesale/assets/uploads/thumbs/eb58faab451559af332e4dbd65353acc.jpeg" alt="Aveeno Baby Calming Comfort Bath + Lotion Set" class='img-rounded' /><span>Aveeno Baby Calming Comfort Bath + Lotion&#8230;</span></button><button id="product-1675859" type="button" value='3574661565316' title="Aveeno Baby Calming Comfort Bedtime Lotion 200ml" class="btn-prni btn-default product pos-tip" data-container="body"><img src="http://localhost/azanwholesale/assets/uploads/thumbs/6413576ff189a0b5dfa9bd5a3477719d.jpg" alt="Aveeno Baby Calming Comfort Bedtime Lotion 200ml" class='img-rounded' /><span>Aveeno Baby Calming Comfort Bedtime Lotion&#8230;</span></button><button id="product-1674547" type="button" value='381371164509' title="Aveeno Baby Continuous Protection Broad Spectrum SPF50 88ml" class="btn-prni btn-default product pos-tip" data-container="body"><img src="http://localhost/azanwholesale/assets/uploads/thumbs/a20762947cff31aa5dec451ced5ee732.jpeg" alt="Aveeno Baby Continuous Protection Broad Spectrum SPF50 88ml" class='img-rounded' /><span>Aveeno Baby Continuous Protection Broad&#8230;</span></button><button id="product-1675342" type="button" value='3574661564180' title="Aveeno Baby Daily Care Gentle Bath & Wash For Sensitive Skin 500ml" class="btn-prni btn-default product pos-tip" data-container="body"><img src="http://localhost/azanwholesale/assets/uploads/thumbs/2fa4bbf9c664899ec30cf1118a8304c0.jpg" alt="Aveeno Baby Daily Care Gentle Bath & Wash For Sensitive Skin 500ml" class='img-rounded' /><span>Aveeno Baby Daily Care Gentle Bath & Wash&#8230;</span></button><button id="product-1675861" type="button" value='3574661564128' title="Aveeno Baby Daily Care Moisturising Lotion for Sensitive Skin 300ml" class="btn-prni btn-default product pos-tip" data-container="body"><img src="http://localhost/azanwholesale/assets/uploads/thumbs/cd6c89521a2cdcec5efd6088233e69c4.jpg" alt="Aveeno Baby Daily Care Moisturising Lotion for Sensitive Skin 300ml" class='img-rounded' /><span>Aveeno Baby Daily Care Moisturising Lotion&#8230;</span></button><button id="product-1673387" type="button" value='381371151530' title="Aveeno Baby Daily Care Set" class="btn-prni btn-default product pos-tip" data-container="body"><img src="http://localhost/azanwholesale/assets/uploads/thumbs/69697bf9f603461486143c2b72e4a93e.jpg" alt="Aveeno Baby Daily Care Set" class='img-rounded' /><span>Aveeno Baby Daily Care Set</span></button><button id="product-1676303" type="button" value='381371191994' title="Aveeno Baby Daily Moisture 2in1 Shampoo &  Conditioner 354ml" class="btn-prni btn-default product pos-tip" data-container="body"><img src="http://localhost/azanwholesale/assets/uploads/thumbs/a12cce86f526496e541b2638c554fc00.jpeg" alt="Aveeno Baby Daily Moisture 2in1 Shampoo &  Conditioner 354ml" class='img-rounded' /><span>Aveeno Baby Daily Moisture 2in1 Shampoo&#8230;</span></button><button id="product-1673382" type="button" value='381370036647' title="Aveeno Baby Daily Moisture Lotion 227ml" class="btn-prni btn-default product pos-tip" data-container="body"><img src="http://localhost/azanwholesale/assets/uploads/thumbs/52f8bd3e1be347da60a65787d9537e0a.jpg" alt="Aveeno Baby Daily Moisture Lotion 227ml" class='img-rounded' /><span>Aveeno Baby Daily Moisture Lotion 227ml</span></button><button id="product-1673480" type="button" value='381370042297' title="Aveeno Baby Daily Moisture Lotion 354ml" class="btn-prni btn-default product pos-tip" data-container="body"><img src="http://localhost/azanwholesale/assets/uploads/thumbs/8beb866232a5a414542bbb1b701d8bcc.jpg" alt="Aveeno Baby Daily Moisture Lotion 354ml" class='img-rounded' /><span>Aveeno Baby Daily Moisture Lotion 354ml</span></button><button id="product-1671077" type="button" value='381371019410' title="Aveeno Baby Daily Moisture Lotion 532ml" class="btn-prni btn-default product pos-tip" data-container="body"><img src="http://localhost/azanwholesale/assets/uploads/thumbs/32e654cd4984948efc480ed43eb22a00.jpeg" alt="Aveeno Baby Daily Moisture Lotion 532ml" class='img-rounded' /><span>Aveeno Baby Daily Moisture Lotion 532ml</span></button><button id="product-1673293" type="button" value='381371027682' title="Aveeno Baby Daily Moisture Lotion Fragrance Free- 2 pack" class="btn-prni btn-default product pos-tip" data-container="body"><img src="http://localhost/azanwholesale/assets/uploads/thumbs/8a142923db15b2239f008408096360b8.jpg" alt="Aveeno Baby Daily Moisture Lotion Fragrance Free- 2 pack" class='img-rounded' /><span>Aveeno Baby Daily Moisture Lotion Fragrance&#8230;</span></button><button id="product-1675858" type="button" value='381371023905' title="Aveeno Baby Daily Moisture Wash & Shampoo 532ml" class="btn-prni btn-default product pos-tip" data-container="body"><img src="http://localhost/azanwholesale/assets/uploads/thumbs/c8adcb6dfa5cda534a5a5be8ffdfaf4a.jpg" alt="Aveeno Baby Daily Moisture Wash & Shampoo 532ml" class='img-rounded' /><span>Aveeno Baby Daily Moisture Wash & Shampoo&#8230;</span></button><button id="product-1676299" type="button" value='381371184163' title="Aveeno Baby Daily Moisture Wash & Shampoo 976ml" class="btn-prni btn-default product pos-tip" data-container="body"><img src="http://localhost/azanwholesale/assets/uploads/thumbs/953a4c7bb879b346ee9a85ce8d502b84.jpg" alt="Aveeno Baby Daily Moisture Wash & Shampoo 976ml" class='img-rounded' /><span>Aveeno Baby Daily Moisture Wash & Shampoo&#8230;</span></button><button id="product-1673661" type="button" value='3574661493671' title="Aveeno Baby Hair & Body Wash 300ml" class="btn-prni btn-default product pos-tip" data-container="body"><img src="http://localhost/azanwholesale/assets/uploads/thumbs/9805bc91c68eec72b9116ef50f6a4a06.jpg" alt="Aveeno Baby Hair & Body Wash 300ml" class='img-rounded' /><span>Aveeno Baby Hair & Body Wash 300ml</span></button><button id="product-1676310" type="button" value='381371191956' title="Aveeno Baby Soothing Hydration Creamy Oil 141g" class="btn-prni btn-default product pos-tip" data-container="body"><img src="http://localhost/azanwholesale/assets/uploads/thumbs/f1bacdb34030eb79d57dcd4dcd332789.jpg" alt="Aveeno Baby Soothing Hydration Creamy Oil 141g" class='img-rounded' /><span>Aveeno Baby Soothing Hydration Creamy Oil&#8230;</span></button></div>
                                    </div>
                                    <div class="btn-group btn-group-justified pos-grid-nav">
                                       <div class="btn-group">
                                          <button style="z-index:10002;" class="btn btn-primary pos-tip" title="Previous" type="button" id="previous">
                                          <i class="fa fa-chevron-left"></i>
                                          </button>
                                       </div>
                                       <div class="btn-group">
                                          <button style="z-index:10003;" class="btn btn-primary pos-tip" type="button" id="sellGiftCard" title="Sell Gift Card">
                                          <i class="fa fa-credit-card" id="addIcon"></i> Sell Gift Card                                                </button>
                                       </div>
                                       <div class="btn-group">
                                          <button style="z-index:10004;" class="btn btn-primary pos-tip" title="Next" type="button" id="next">
                                          <i class="fa fa-chevron-right"></i>
                                          </button>
                                       </div>
                                    </div>
                                 </div>
                                 <div style="clear:both;"></div>
                              </div>
                           </div>
                        </div>
                        <div style="clear:both;"></div>
                     </div>
                     <div style="clear:both;"></div>
                  </div>
                  <div style="clear:both;"></div>
               </div>
            </div>
         </div>
      </div>
      <div class="rotate btn-cat-con">
         <button type="button" id="open-brands" class="btn btn-info open-brands">Brands</button>
         <button type="button" id="open-subcategory" class="btn btn-warning open-subcategory">Sub Categories</button>
         <button type="button" id="open-category" class="btn btn-primary open-category">Categories</button>
      </div>
      <div id="brands-slider">
         <div id="brands-list">
            <button id="brand-1" type="button" value='1' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Garnier</span></button><button id="brand-2" type="button" value='2' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Cerave</span></button><button id="brand-4" type="button" value='4' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>The Body Shop</span></button><button id="brand-5" type="button" value='5' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>OGX</span></button><button id="brand-6" type="button" value='6' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Neutrogena</span></button><button id="brand-7" type="button" value='7' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Herbal Essence</span></button><button id="brand-8" type="button" value='8' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Simple</span></button><button id="brand-9" type="button" value='9' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Eveline</span></button><button id="brand-10" type="button" value='10' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Clean N Clear</span></button><button id="brand-11" type="button" value='11' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Dove</span></button><button id="brand-12" type="button" value='12' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Superdrug</span></button><button id="brand-13" type="button" value='13' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>The Ordinary</span></button><button id="brand-14" type="button" value='14' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Makeup Revolution</span></button><button id="brand-15" type="button" value='15' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>MAC</span></button><button id="brand-16" type="button" value='16' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Johnsons</span></button><button id="brand-17" type="button" value='17' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Vaseline</span></button><button id="brand-18" type="button" value='18' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Jordana</span></button><button id="brand-19" type="button" value='19' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Rimmel</span></button><button id="brand-20" type="button" value='20' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Nior</span></button><button id="brand-21" type="button" value='21' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Wet N Wild</span></button><button id="brand-22" type="button" value='22' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>W7</span></button><button id="brand-23" type="button" value='23' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Freeman</span></button><button id="brand-24" type="button" value='24' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Tresemme</span></button><button id="brand-25" type="button" value='25' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Victorias Secret</span></button><button id="brand-26" type="button" value='26' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Clearasil</span></button><button id="brand-27" type="button" value='27' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Some By Me</span></button><button id="brand-28" type="button" value='28' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Milani</span></button><button id="brand-29" type="button" value='29' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Marks & Spencer</span></button><button id="brand-30" type="button" value='30' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Mill Creek</span></button><button id="brand-35" type="button" value='35' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Cetaphil</span></button><button id="brand-36" type="button" value='36' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Clinique</span></button><button id="brand-37" type="button" value='37' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Nivea</span></button><button id="brand-38" type="button" value='38' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Sunsilk</span></button><button id="brand-39" type="button" value='39' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Follow Me</span></button><button id="brand-40" type="button" value='40' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>D Nee</span></button><button id="brand-41" type="button" value='41' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Natural World</span></button><button id="brand-42" type="button" value='42' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Nature Republic</span></button><button id="brand-44" type="button" value='44' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Maybilline</span></button><button id="brand-45" type="button" value='45' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>RIBANA</span></button><button id="brand-50" type="button" value='50' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Sensodyne</span></button><button id="brand-53" type="button" value='53' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Palmars</span></button><button id="brand-54" type="button" value='54' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Fruiser</span></button><button id="brand-56" type="button" value='56' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>date & time's case</span></button><button id="brand-58" type="button" value='58' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>ST'Ives</span></button><button id="brand-59" type="button" value='59' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>L.A Girl</span></button><button id="brand-60" type="button" value='60' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>innsfree</span></button><button id="brand-61" type="button" value='61' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>SkinFood</span></button><button id="brand-62" type="button" value='62' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Banila Co</span></button><button id="brand-63" type="button" value='63' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Cosrx</span></button><button id="brand-64" type="button" value='64' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>La'dor</span></button><button id="brand-65" type="button" value='65' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Missha</span></button><button id="brand-66" type="button" value='66' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Seba Med</span></button><button id="brand-67" type="button" value='67' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Biore</span></button><button id="brand-68" type="button" value='68' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>B.</span></button><button id="brand-69" type="button" value='69' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Boots</span></button><button id="brand-70" type="button" value='70' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Alpecin</span></button><button id="brand-71" type="button" value='71' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Aveeno</span></button><button id="brand-72" type="button" value='72' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Tesco</span></button><button id="brand-73" type="button" value='73' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Soap & Glory</span></button><button id="brand-74" type="button" value='74' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Morrisons</span></button><button id="brand-75" type="button" value='75' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>L'Oreal</span></button><button id="brand-76" type="button" value='76' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>XPEL</span></button><button id="brand-77" type="button" value='77' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>wilko</span></button><button id="brand-78" type="button" value='78' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Pantene</span></button><button id="brand-79" type="button" value='79' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Watsons</span></button><button id="brand-80" type="button" value='80' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Pixi</span></button><button id="brand-81" type="button" value='81' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Cussons Carex</span></button><button id="brand-82" type="button" value='82' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Cien</span></button><button id="brand-83" type="button" value='83' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Durex</span></button><button id="brand-84" type="button" value='84' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>OLAY</span></button><button id="brand-85" type="button" value='85' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Fun Time</span></button><button id="brand-86" type="button" value='86' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>ColorMax</span></button><button id="brand-87" type="button" value='87' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Selsun Blue</span></button><button id="brand-88" type="button" value='88' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Bed Head Tigi</span></button><button id="brand-89" type="button" value='89' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Porcelana</span></button><button id="brand-90" type="button" value='90' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Eucerin</span></button><button id="brand-91" type="button" value='91' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Omni Natural</span></button><button id="brand-92" type="button" value='92' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Toni & Guy</span></button><button id="brand-93" type="button" value='93' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Lacura</span></button><button id="brand-94" type="button" value='94' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>O'Keeffe's</span></button><button id="brand-95" type="button" value='95' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Aquafresh</span></button><button id="brand-96" type="button" value='96' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Colgate</span></button><button id="brand-97" type="button" value='97' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Firefly</span></button><button id="brand-98" type="button" value='98' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Botanical Lab</span></button><button id="brand-99" type="button" value='99' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Vatika</span></button><button id="brand-100" type="button" value='100' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Brylcreem</span></button><button id="brand-101" type="button" value='101' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Ecotools</span></button><button id="brand-102" type="button" value='102' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>John Frieda</span></button><button id="brand-103" type="button" value='103' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Bull Dog</span></button><button id="brand-104" type="button" value='104' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Radox</span></button><button id="brand-105" type="button" value='105' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Clubman Pinaud</span></button><button id="brand-106" type="button" value='106' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Fcuk</span></button><button id="brand-107" type="button" value='107' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Hugo Boss</span></button><button id="brand-108" type="button" value='108' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Lacoste</span></button><button id="brand-109" type="button" value='109' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Allure</span></button><button id="brand-110" type="button" value='110' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>DermaV10</span></button><button id="brand-111" type="button" value='111' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Blue Magic</span></button><button id="brand-112" type="button" value='112' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>So...? Sorry Not Sorry</span></button><button id="brand-113" type="button" value='113' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Tabac Original</span></button><button id="brand-114" type="button" value='114' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Palmolive</span></button><button id="brand-115" type="button" value='115' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Creightons</span></button><button id="brand-116" type="button" value='116' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Sanctuary</span></button><button id="brand-117" type="button" value='117' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Byphasse</span></button><button id="brand-118" type="button" value='118' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Wash & Go</span></button><button id="brand-119" type="button" value='119' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Ecoco</span></button><button id="brand-120" type="button" value='120' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>American Crew</span></button><button id="brand-121" type="button" value='121' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Sudocrem</span></button><button id="brand-122" type="button" value='122' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Queen Helene</span></button><button id="brand-123" type="button" value='123' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Shea Moisture</span></button><button id="brand-124" type="button" value='124' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>DAX</span></button><button id="brand-125" type="button" value='125' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Beauty Formulas</span></button><button id="brand-126" type="button" value='126' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Pert</span></button><button id="brand-127" type="button" value='127' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Irish Spring</span></button><button id="brand-128" type="button" value='128' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Head & Shoulders</span></button><button id="brand-129" type="button" value='129' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Suave</span></button><button id="brand-130" type="button" value='130' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>E45</span></button><button id="brand-131" type="button" value='131' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Nuage</span></button><button id="brand-132" type="button" value='132' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Elizabeth Arden</span></button><button id="brand-133" type="button" value='133' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>NYX</span></button><button id="brand-134" type="button" value='134' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Jergens</span></button><button id="brand-135" type="button" value='135' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Gillette</span></button><button id="brand-136" type="button" value='136' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Asda</span></button><button id="brand-137" type="button" value='137' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Yardley</span></button><button id="brand-138" type="button" value='138' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>sCOSMETICS</span></button><button id="brand-139" type="button" value='139' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Sanex</span></button><button id="brand-140" type="button" value='140' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Dr. Davey</span></button><button id="brand-141" type="button" value='141' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Nutmeg</span></button><button id="brand-142" type="button" value='142' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Pampered</span></button><button id="brand-143" type="button" value='143' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Mother Care</span></button><button id="brand-144" type="button" value='144' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Sainsbury's</span></button><button id="brand-145" type="button" value='145' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Nature Spell</span></button><button id="brand-146" type="button" value='146' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Parodontax</span></button><button id="brand-147" type="button" value='147' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Inecto Naturals</span></button><button id="brand-148" type="button" value='148' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Cathy Doll</span></button><button id="brand-149" type="button" value='149' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Listerine</span></button><button id="brand-150" type="button" value='150' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Bioderma</span></button><button id="brand-151" type="button" value='151' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Calvin Klein</span></button><button id="brand-152" type="button" value='152' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Lifebuoy</span></button><button id="brand-153" type="button" value='153' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>KTC</span></button><button id="brand-154" type="button" value='154' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Pears</span></button><button id="brand-155" type="button" value='155' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Alberto Balsam</span></button><button id="brand-156" type="button" value='156' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Anchuyt</span></button><button id="brand-157" type="button" value='157' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>3DAMO</span></button><button id="brand-158" type="button" value='158' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Pibamy</span></button><button id="brand-159" type="button" value='159' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Cotton Tree</span></button><button id="brand-160" type="button" value='160' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Imperial Leather</span></button><button id="brand-161" type="button" value='161' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Minox</span></button><button id="brand-162" type="button" value='162' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Freyias</span></button><button id="brand-163" type="button" value='163' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>AR</span></button><button id="brand-164" type="button" value='164' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Ginvera</span></button><button id="brand-165" type="button" value='165' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Malibu</span></button><button id="brand-166" type="button" value='166' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Berry Plus</span></button><button id="brand-167" type="button" value='167' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Vichy</span></button><button id="brand-168" type="button" value='168' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Dr. Organic</span></button><button id="brand-169" type="button" value='169' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Pond's</span></button><button id="brand-170" type="button" value='170' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Astral</span></button><button id="brand-171" type="button" value='171' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Bio-Oil</span></button><button id="brand-172" type="button" value='172' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Revlon</span></button><button id="brand-173" type="button" value='173' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Lubriderm</span></button><button id="brand-174" type="button" value='174' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Just For Me</span></button><button id="brand-175" type="button" value='175' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Veet</span></button><button id="brand-176" type="button" value='176' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Aztec Secret</span></button><button id="brand-177" type="button" value='177' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>ORS</span></button><button id="brand-178" type="button" value='178' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Nair</span></button><button id="brand-179" type="button" value='179' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Groovy</span></button><button id="brand-180" type="button" value='180' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Bell's</span></button><button id="brand-181" type="button" value='181' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Piz Buin</span></button><button id="brand-182" type="button" value='182' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Tiana</span></button><button id="brand-183" type="button" value='183' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Streax</span></button><button id="brand-184" type="button" value='184' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Coconut Merchant</span></button><button id="brand-185" type="button" value='185' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Pei Mei</span></button><button id="brand-186" type="button" value='186' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Aichun Beauty</span></button><button id="brand-187" type="button" value='187' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>By My Beard</span></button><button id="brand-188" type="button" value='188' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Drmeinaier</span></button><button id="brand-189" type="button" value='189' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Creme Of Nature</span></button><button id="brand-190" type="button" value='190' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Classics</span></button><button id="brand-191" type="button" value='191' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Paw Patrol</span></button><button id="brand-192" type="button" value='192' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Skinny Tan</span></button><button id="brand-193" type="button" value='193' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Motions</span></button><button id="brand-194" type="button" value='194' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Kuza</span></button><button id="brand-195" type="button" value='195' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Technic</span></button><button id="brand-196" type="button" value='196' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Himalaya</span></button><button id="brand-197" type="button" value='197' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Cathy Choo</span></button><button id="brand-198" type="button" value='198' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Radiance Cosmetics</span></button><button id="brand-199" type="button" value='199' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Pretty Skin</span></button><button id="brand-200" type="button" value='200' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Leaves Natural</span></button><button id="brand-201" type="button" value='201' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Laneige</span></button><button id="brand-202" type="button" value='202' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Sala-C</span></button><button id="brand-203" type="button" value='203' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Aussie</span></button><button id="brand-204" type="button" value='204' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>LA Luxe</span></button><button id="brand-205" type="button" value='205' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>BaraBoni</span></button><button id="brand-206" type="button" value='206' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Cleene</span></button><button id="brand-207" type="button" value='207' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Clairol</span></button><button id="brand-208" type="button" value='208' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Sunny Isle</span></button><button id="brand-209" type="button" value='209' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Natures Aid</span></button><button id="brand-210" type="button" value='210' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Schwarzkopf</span></button><button id="brand-211" type="button" value='211' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Equate Beauty</span></button><button id="brand-212" type="button" value='212' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Morny Natural</span></button><button id="brand-213" type="button" value='213' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Burts Bees</span></button><button id="brand-214" type="button" value='214' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Brush Works</span></button><button id="brand-215" type="button" value='215' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Morphe</span></button><button id="brand-216" type="button" value='216' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Chique</span></button><button id="brand-217" type="button" value='217' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Royal Cosmetic</span></button><button id="brand-218" type="button" value='218' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>J.Cat</span></button><button id="brand-219" type="button" value='219' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>NYC</span></button><button id="brand-220" type="button" value='220' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Max Factor</span></button><button id="brand-221" type="button" value='221' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>MUA</span></button><button id="brand-222" type="button" value='222' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Bourjois</span></button><button id="brand-223" type="button" value='223' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Always</span></button><button id="brand-224" type="button" value='224' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Quest</span></button><button id="brand-225" type="button" value='225' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Bodyform</span></button><button id="brand-226" type="button" value='226' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Pretty</span></button><button id="brand-227" type="button" value='227' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Tampax</span></button><button id="brand-228" type="button" value='228' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Invogue</span></button><button id="brand-229" type="button" value='229' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Carefree</span></button><button id="brand-230" type="button" value='230' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>4K Plus</span></button><button id="brand-231" type="button" value='231' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Just For Men</span></button><button id="brand-232" type="button" value='232' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Athena</span></button><button id="brand-233" type="button" value='233' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Hada Labo</span></button><button id="brand-234" type="button" value='234' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Lux</span></button><button id="brand-235" type="button" value='235' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Nip+Fab</span></button><button id="brand-236" type="button" value='236' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>GROW GORGEOUS</span></button><button id="brand-237" type="button" value='237' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>HUDA BEAUTY</span></button><button id="brand-238" type="button" value='238' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Charlotte Tilbury</span></button><button id="brand-239" type="button" value='239' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Osiris Avise</span></button><button id="brand-240" type="button" value='240' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Glow Recipe</span></button><button id="brand-241" type="button" value='241' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Just4 Mums</span></button><button id="brand-242" type="button" value='242' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Wellaflex</span></button><button id="brand-243" type="button" value='243' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Elf</span></button><button id="brand-244" type="button" value='244' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>SO..?</span></button><button id="brand-245" type="button" value='245' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Bragg</span></button><button id="brand-246" type="button" value='246' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Kerastase</span></button><button id="brand-247" type="button" value='247' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Melasma-X</span></button><button id="brand-248" type="button" value='248' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Dr. Meladoctor</span></button><button id="brand-249" type="button" value='249' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Fluorodine</span></button><button id="brand-250" type="button" value='250' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Triple Lanolin</span></button><button id="brand-251" type="button" value='251' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>3W Clinic</span></button><button id="brand-252" type="button" value='252' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Dermasil</span></button><button id="brand-253" type="button" value='253' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Lynx</span></button><button id="brand-254" type="button" value='254' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Epsom Salt</span></button><button id="brand-255" type="button" value='255' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Nano White</span></button><button id="brand-256" type="button" value='256' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Pierre Cardin</span></button><button id="brand-257" type="button" value='257' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Dunhill</span></button><button id="brand-258" type="button" value='258' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Hermes</span></button><button id="brand-259" type="button" value='259' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Invictus</span></button><button id="brand-260" type="button" value='260' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Jaguar</span></button><button id="brand-261" type="button" value='261' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Azzaro</span></button><button id="brand-262" type="button" value='262' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Bath & Body Works</span></button><button id="brand-263" type="button" value='263' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Police</span></button><button id="brand-264" type="button" value='264' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Mirada</span></button><button id="brand-265" type="button" value='265' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Burberry</span></button><button id="brand-266" type="button" value='266' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Bayer</span></button><button id="brand-267" type="button" value='267' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Nourkrin</span></button><button id="brand-268" type="button" value='268' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Cyclax</span></button><button id="brand-269" type="button" value='269' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Move Free</span></button><button id="brand-270" type="button" value='270' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Spring Valley</span></button><button id="brand-271" type="button" value='271' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Jo Malone London</span></button><button id="brand-272" type="button" value='272' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Pampers</span></button><button id="brand-273" type="button" value='273' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Britney Spears</span></button><button id="brand-274" type="button" value='274' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Beyonce</span></button><button id="brand-275" type="button" value='275' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>VO5</span></button><button id="brand-276" type="button" value='276' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Jordan</span></button><button id="brand-277" type="button" value='277' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Paco Rabanne</span></button><button id="brand-278" type="button" value='278' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Nature's Bounty</span></button><button id="brand-280" type="button" value='280' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>AXE</span></button><button id="brand-281" type="button" value='281' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Odomos</span></button><button id="brand-282" type="button" value='282' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Natural Origin</span></button><button id="brand-283" type="button" value='283' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>GEOFFREY BEENE</span></button><button id="brand-284" type="button" value='284' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Dabur</span></button><button id="brand-285" type="button" value='285' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Bigen</span></button><button id="brand-286" type="button" value='286' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Epaderm</span></button><button id="brand-287" type="button" value='287' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Ferrari</span></button><button id="brand-288" type="button" value='288' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Fresh Breath</span></button><button id="brand-289" type="button" value='289' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Prestige</span></button><button id="brand-290" type="button" value='290' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Katie Price</span></button><button id="brand-291" type="button" value='291' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Hit The Spot</span></button><button id="brand-292" type="button" value='292' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Avon</span></button><button id="brand-293" type="button" value='293' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Missguided</span></button><button id="brand-294" type="button" value='294' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Fine Perfumery</span></button><button id="brand-295" type="button" value='295' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Tarte</span></button><button id="brand-296" type="button" value='296' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Lamborghini</span></button><button id="brand-297" type="button" value='297' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Too Faced</span></button><button id="brand-299" type="button" value='299' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Skin Republic</span></button><button id="brand-300" type="button" value='300' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Laurelle</span></button><button id="brand-301" type="button" value='301' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Cacharel</span></button><button id="brand-302" type="button" value='302' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Jeanne Arthes</span></button><button id="brand-303" type="button" value='303' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Bvlgari</span></button><button id="brand-304" type="button" value='304' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>David Beckham</span></button><button id="brand-305" type="button" value='305' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>COLOR WOW</span></button><button id="brand-306" type="button" value='306' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>BBNY</span></button><button id="brand-307" type="button" value='307' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Dermot O'Leary</span></button><button id="brand-308" type="button" value='308' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Celine Dion</span></button><button id="brand-309" type="button" value='309' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Real Techniquies</span></button><button id="brand-310" type="button" value='310' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Storm</span></button><button id="brand-311" type="button" value='311' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Holland & Barrett</span></button><button id="brand-312" type="button" value='312' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>La Roche Posay</span></button><button id="brand-313" type="button" value='313' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Estee Lauder</span></button><button id="brand-314" type="button" value='314' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Musk Rouge</span></button><button id="brand-315" type="button" value='315' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Nina Ricci</span></button><button id="brand-317" type="button" value='317' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Versace</span></button><button id="brand-318" type="button" value='318' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Hollister</span></button><button id="brand-319" type="button" value='319' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Davidoff</span></button><button id="brand-321" type="button" value='321' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>4711</span></button><button id="brand-322" type="button" value='322' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Agent Provocateur</span></button><button id="brand-323" type="button" value='323' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Guess</span></button><button id="brand-324" type="button" value='324' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Emma Hardie</span></button><button id="brand-325" type="button" value='325' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>The Solution</span></button><button id="brand-326" type="button" value='326' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>T-Zone</span></button><button id="brand-327" type="button" value='327' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Lancome</span></button><button id="brand-328" type="button" value='328' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Olaplex</span></button><button id="brand-329" type="button" value='329' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Ramer</span></button><button id="brand-330" type="button" value='330' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Seven Seas</span></button><button id="brand-333" type="button" value='333' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>The Hair Boss</span></button><button id="brand-334" type="button" value='334' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>test</span></button><button id="brand-335" type="button" value='335' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Beaute</span></button><button id="brand-336" type="button" value='336' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Valencia Gio</span></button><button id="brand-337" type="button" value='337' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Revitale</span></button><button id="brand-338" type="button" value='338' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Clear</span></button><button id="brand-339" type="button" value='339' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Old Spice</span></button><button id="brand-340" type="button" value='340' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Lotus</span></button><button id="brand-341" type="button" value='341' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Finesse</span></button><button id="brand-342" type="button" value='342' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Botanics</span></button><button id="brand-343" type="button" value='343' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Mama Earth</span></button><button id="brand-344" type="button" value='344' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Urban Decay</span></button><button id="brand-345" type="button" value='345' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>JOOP</span></button><button id="brand-346" type="button" value='346' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>JIMMY CHOO</span></button><button id="brand-347" type="button" value='347' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>PERFECT 10</span></button><button id="brand-348" type="button" value='348' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Polo</span></button><button id="brand-349" type="button" value='349' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Artiscent</span></button><button id="brand-350" type="button" value='350' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Fadeout</span></button><button id="brand-351" type="button" value='351' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Hawallan Tropic</span></button><button id="brand-352" type="button" value='352' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Original</span></button><button id="brand-353" type="button" value='353' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>TEOX</span></button><button id="brand-354" type="button" value='354' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Origins</span></button><button id="brand-355" type="button" value='355' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>nspa</span></button><button id="brand-356" type="button" value='356' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Carbon Theory</span></button><button id="brand-357" type="button" value='357' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Fingrs</span></button><button id="brand-358" type="button" value='358' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>CUREL</span></button><button id="brand-359" type="button" value='359' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>BECCA</span></button><button id="brand-360" type="button" value='360' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>iWhite</span></button><button id="brand-361" type="button" value='361' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Miss & Mrs</span></button><button id="brand-362" type="button" value='362' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>MR Jamie Stevens</span></button><button id="brand-363" type="button" value='363' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Neogen</span></button><button id="brand-364" type="button" value='364' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Your Good Skin</span></button><button id="brand-365" type="button" value='365' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Voost</span></button><button id="brand-366" type="button" value='366' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>NARS</span></button><button id="brand-368" type="button" value='368' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Eyelene</span></button><button id="brand-369" type="button" value='369' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Grace Cole</span></button><button id="brand-370" type="button" value='370' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Etos</span></button><button id="brand-371" type="button" value='371' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Issey Miyake</span></button><button id="brand-372" type="button" value='372' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>DKNY</span></button><button id="brand-373" type="button" value='373' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Prada Candy</span></button><button id="brand-374" type="button" value='374' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Oral-B</span></button><button id="brand-375" type="button" value='375' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Liz Earle</span></button><button id="brand-376" type="button" value='376' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Lifeplan</span></button><button id="brand-377" type="button" value='377' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Paulas Choice</span></button><button id="brand-378" type="button" value='378' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Avene</span></button><button id="brand-379" type="button" value='379' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Denivit</span></button><button id="brand-380" type="button" value='380' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Anastasia</span></button><button id="brand-381" type="button" value='381' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Lee Stafford</span></button><button id="brand-382" type="button" value='382' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Daily Deffese</span></button><button id="brand-383" type="button" value='383' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Wilkinson Sword</span></button><button id="brand-384" type="button" value='384' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Theramed</span></button><button id="brand-385" type="button" value='385' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Underground</span></button><button id="brand-386" type="button" value='386' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Colour Vibe</span></button><button id="brand-387" type="button" value='387' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Biotique</span></button><button id="brand-388" type="button" value='388' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Kenneth Cole</span></button><button id="brand-389" type="button" value='389' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Calypso</span></button><button id="brand-390" type="button" value='390' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>IT Cosmetics</span></button><button id="brand-391" type="button" value='391' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Dial</span></button><button id="brand-392" type="button" value='392' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Dettol</span></button><button id="brand-393" type="button" value='393' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Essence</span></button><button id="brand-394" type="button" value='394' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Skin Therapy</span></button><button id="brand-395" type="button" value='395' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Bespoke</span></button><button id="brand-396" type="button" value='396' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Benefit Cosmetics</span></button><button id="brand-397" type="button" value='397' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Rihanna</span></button><button id="brand-398" type="button" value='398' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Colour Me</span></button><button id="brand-399" type="button" value='399' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Roan Company</span></button><button id="brand-400" type="button" value='400' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Super Facialist</span></button><button id="brand-401" type="button" value='401' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Impulse</span></button><button id="brand-402" type="button" value='402' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Eco Style</span></button><button id="brand-403" type="button" value='403' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Youmei</span></button><button id="brand-404" type="button" value='404' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Yizhilian</span></button><button id="brand-405" type="button" value='405' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Fa</span></button><button id="brand-406" type="button" value='406' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Simply</span></button><button id="brand-407" type="button" value='407' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Maui</span></button><button id="brand-408" type="button" value='408' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Chap-Ice</span></button><button id="brand-409" type="button" value='409' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Revox</span></button><button id="brand-410" type="button" value='410' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>REVUELE</span></button><button id="brand-412" type="button" value='412' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>LAKME</span></button><button id="brand-413" type="button" value='413' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Cerruti  1881</span></button><button id="brand-414" type="button" value='414' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Bic</span></button><button id="brand-415" type="button" value='415' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>ZEN</span></button><button id="brand-416" type="button" value='416' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>EOS</span></button><button id="brand-417" type="button" value='417' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Jean Paul Gaultter</span></button><button id="brand-418" type="button" value='418' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Happy Bath</span></button><button id="brand-419" type="button" value='419' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Live & Love</span></button><button id="brand-420" type="button" value='420' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>NIZORAL</span></button><button id="brand-421" type="button" value='421' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Pure</span></button><button id="brand-422" type="button" value='422' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Sleek MakeUP</span></button><button id="brand-423" type="button" value='423' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Reach</span></button><button id="brand-424" type="button" value='424' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Vitabiotics</span></button><button id="brand-425" type="button" value='425' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Bamboo</span></button><button id="brand-426" type="button" value='426' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Zogva</span></button><button id="brand-427" type="button" value='427' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Maange</span></button><button id="brand-428" type="button" value='428' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Enchanteur</span></button><button id="brand-429" type="button" value='429' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>V Wash</span></button><button id="brand-430" type="button" value='430' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Cantu</span></button><button id="brand-431" type="button" value='431' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Natural Xtracts</span></button><button id="brand-432" type="button" value='432' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Le Couvent Des Minimes</span></button><button id="brand-433" type="button" value='433' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Kaminomoto</span></button><button id="brand-434" type="button" value='434' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Lebelage</span></button><button id="brand-435" type="button" value='435' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Z Queen</span></button><button id="brand-436" type="button" value='436' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Jeer</span></button><button id="brand-437" type="button" value='437' class="btn-prni brand" ><img src="assets/uploads/thumbs/a2c5f2a74701897a5589ae43486d76b2.png" class='img-rounded img-thumbnail' /><span>Ivory Clean</span></button><button id="brand-438" type="button" value='438' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Matrix</span></button><button id="brand-439" type="button" value='439' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Mango & Lime</span></button><button id="brand-440" type="button" value='440' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Umbrella</span></button><button id="brand-441" type="button" value='441' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Bliss</span></button><button id="brand-442" type="button" value='442' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Benefit</span></button><button id="brand-443" type="button" value='443' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Roberto Cavalli</span></button><button id="brand-444" type="button" value='444' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Cartier</span></button><button id="brand-445" type="button" value='445' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Swizzels</span></button><button id="brand-446" type="button" value='446' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Happy Naturals</span></button><button id="brand-447" type="button" value='447' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Purex</span></button><button id="brand-448" type="button" value='448' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Fenola</span></button><button id="brand-449" type="button" value='449' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Chanel</span></button><button id="brand-450" type="button" value='450' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Purito</span></button><button id="brand-451" type="button" value='451' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Nella</span></button><button id="brand-452" type="button" value='452' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Power Knight</span></button><button id="brand-453" type="button" value='453' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Level</span></button><button id="brand-454" type="button" value='454' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Kodomo</span></button><button id="brand-455" type="button" value='455' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Nail Scissors</span></button><button id="brand-456" type="button" value='456' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Mirror</span></button><button id="brand-457" type="button" value='457' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Omuda</span></button><button id="brand-458" type="button" value='458' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>All Series</span></button><button id="brand-459" type="button" value='459' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Versed</span></button><button id="brand-460" type="button" value='460' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Dr. Palm</span></button><button id="brand-461" type="button" value='461' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Uber.Men</span></button><button id="brand-462" type="button" value='462' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>P.Louise</span></button><button id="brand-466" type="button" value='466' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Lameila</span></button><button id="brand-467" type="button" value='467' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Yousha</span></button><button id="brand-468" type="button" value='468' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Breville</span></button><button id="brand-469" type="button" value='469' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Livon</span></button><button id="brand-470" type="button" value='470' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>The Inkey List</span></button><button id="brand-471" type="button" value='471' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Yesto</span></button><button id="brand-472" type="button" value='472' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Sand & Sky</span></button><button id="brand-473" type="button" value='473' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Marks & Spencer Peach</span></button><button id="brand-474" type="button" value='474' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Nutraair</span></button><button id="brand-475" type="button" value='475' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>The Luxury Bathing Company</span></button><button id="brand-476" type="button" value='476' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>V&G</span></button><button id="brand-477" type="button" value='477' class="btn-prni brand" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Tresadalya</span></button>    
         </div>
      </div>
      <div id="category-slider">
         <!--<button type="button" class="close open-category"><i class="fa fa-2x">&times;</i></button>-->
         <div id="category-list">
            <button id="category-167" type="button" value='167' class="btn-prni category" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Baby Care</span></button><button id="category-173" type="button" value='173' class="btn-prni category" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Beauty Care</span></button><button id="category-170" type="button" value='170' class="btn-prni category" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Body Care</span></button><button id="category-176" type="button" value='176' class="btn-prni category" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Dental Care</span></button><button id="category-171" type="button" value='171' class="btn-prni category" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Eye Care</span></button><button id="category-172" type="button" value='172' class="btn-prni category" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Face Care</span></button><button id="category-178" type="button" value='178' class="btn-prni category" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Female Hygiene</span></button><button id="category-133" type="button" value='133' class="btn-prni category" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Food Supplement</span></button><button id="category-177" type="button" value='177' class="btn-prni category" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Food's</span></button><button id="category-136" type="button" value='136' class="btn-prni category" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Gift Set</span></button><button id="category-168" type="button" value='168' class="btn-prni category" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Hair Care</span></button><button id="category-191" type="button" value='191' class="btn-prni category" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Hand Care</span></button><button id="category-197" type="button" value='197' class="btn-prni category" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Home & Lifestyle</span></button><button id="category-175" type="button" value='175' class="btn-prni category" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Lip's</span></button><button id="category-174" type="button" value='174' class="btn-prni category" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Men's</span></button><button id="category-179" type="button" value='179' class="btn-prni category" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Personal Care</span></button>    
         </div>
      </div>
      <div id="subcategory-slider">
         <!--<button type="button" class="close open-category"><i class="fa fa-2x">&times;</i></button>-->
         <div id="subcategory-list">
            <button id="subcategory-117" type="button" value='117' class="btn-prni subcategory" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Baby Bath and  Body Wash</span></button><button id="subcategory-113" type="button" value='113' class="btn-prni subcategory" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Baby Cream</span></button><button id="subcategory-122" type="button" value='122' class="btn-prni subcategory" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Baby Detergent</span></button><button id="subcategory-121" type="button" value='121' class="btn-prni subcategory" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Baby Gift Set</span></button><button id="subcategory-114" type="button" value='114' class="btn-prni subcategory" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Baby Lotion</span></button><button id="subcategory-125" type="button" value='125' class="btn-prni subcategory" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Baby Milk</span></button><button id="subcategory-119" type="button" value='119' class="btn-prni subcategory" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Baby Nappy</span></button><button id="subcategory-116" type="button" value='116' class="btn-prni subcategory" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Baby Oil</span></button><button id="subcategory-159" type="button" value='159' class="btn-prni subcategory" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Baby Petroleum Jelly</span></button><button id="subcategory-115" type="button" value='115' class="btn-prni subcategory" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Baby Powder</span></button><button id="subcategory-112" type="button" value='112' class="btn-prni subcategory" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Baby Shampoo &amp; Conditioner</span></button><button id="subcategory-138" type="button" value='138' class="btn-prni subcategory" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Baby Soap</span></button><button id="subcategory-193" type="button" value='193' class="btn-prni subcategory" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Baby Sun Protect</span></button><button id="subcategory-123" type="button" value='123' class="btn-prni subcategory" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Baby Toothbrush</span></button><button id="subcategory-124" type="button" value='124' class="btn-prni subcategory" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Baby Toothpaste</span></button><button id="subcategory-118" type="button" value='118' class="btn-prni subcategory" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Baby Wipes</span></button><button id="subcategory-120" type="button" value='120' class="btn-prni subcategory" ><img src="assets/uploads/thumbs/no_image.png" class='img-rounded img-thumbnail' /><span>Pampers</span></button>    
         </div>
      </div>
      <div class="modal fade in" id="paymentModal" tabindex="-1" role="dialog" aria-labelledby="payModalLabel"
         aria-hidden="true">
         <div class="modal-dialog modal-lg">
            <div class="modal-content">
               <div class="modal-header">
                  <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true"><i
                     class="fa fa-2x">&times;</i></span><span class="sr-only">Close</span></button>
                  <h4 class="modal-title" id="payModalLabel">Finalize Sale</h4>
               </div>
               <div class="modal-body" id="payment_content">
                  <div class="row">
                     <div class="col-md-10 col-sm-9">
                        <div class="form-group">
                           <label for="biller">Biller</label>                                
                           <select name="biller" class="form-control" id="posbiller" required="required">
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
                           </select>
                        </div>
                        <div class="form-group">
                           <div class="row">
                              <div class="col-sm-6">
                                 <textarea name="sale_note" cols="40" rows="10"  id="sale_note" class="form-control kb-text skip" style="height: 100px;" placeholder="Sale Note" maxlength="250"></textarea>
                              </div>
                              <div class="col-sm-6">
                                 <textarea name="staffnote" cols="40" rows="10"  id="staffnote" class="form-control kb-text skip" style="height: 100px;" placeholder="Staff Note" maxlength="250"></textarea>
                              </div>
                           </div>
                        </div>
                        <div class="clearfir"></div>
                        <div id="payments">
                           <div class="well well-sm well_1">
                              <div class="payment">
                                 <div class="row">
                                    <div class="col-sm-5">
                                       <div class="form-group">
                                          <label for="amount_1">Amount</label>                                                <input name="amount[]" type="text" id="amount_1"
                                             class="pa form-control kb-pad1 amount"/>
                                       </div>
                                    </div>
                                    <div class="col-sm-5 col-sm-offset-1">
                                       <div class="form-group">
                                          <label for="paid_by_1">Paying by</label>                                                
                                          <select name="paid_by[]" id="paid_by_1" class="form-control paid_by">
                                             <option value="cash">Cash</option>
                                             <option value="gift_card">Gift Card</option>
                                             <option value="CC">Credit Card</option>
                                             <option value="Cheque">Cheque</option>
                                             <option value="other">Other</option>
                                             <option value="deposit">Deposit</option>
                                          </select>
                                       </div>
                                    </div>
                                 </div>
                                 <div class="row">
                                    <div class="col-sm-11">
                                       <div class="form-group gc_1" style="display: none;">
                                          <label for="gift_card_no_1">Gift Card No</label>                                                <input name="paying_gift_card_no[]" type="text" id="gift_card_no_1"
                                             class="pa form-control kb-pad gift_card_no"/>
                                          <div id="gc_details_1"></div>
                                       </div>
                                       <div class="pcc_1" style="display:none;">
                                          <div class="form-group">
                                             <input type="text" id="swipe_1" class="form-control swipe"
                                                placeholder="Swipe"/>
                                          </div>
                                          <div class="row">
                                             <div class="col-md-6">
                                                <div class="form-group">
                                                   <input name="cc_no[]" type="text" id="pcc_no_1"
                                                      class="form-control"
                                                      placeholder="Credit Card No"/>
                                                </div>
                                             </div>
                                             <div class="col-md-6">
                                                <div class="form-group">
                                                   <input name="cc_holer[]" type="text" id="pcc_holder_1"
                                                      class="form-control"
                                                      placeholder="Holder Name"/>
                                                </div>
                                             </div>
                                             <div class="col-md-3">
                                                <div class="form-group">
                                                   <select name="cc_type[]" id="pcc_type_1"
                                                      class="form-control pcc_type"
                                                      placeholder="Card Type">
                                                      <option value="Visa">Visa</option>
                                                      <option
                                                         value="MasterCard">MasterCard</option>
                                                      <option value="Amex">Amex</option>
                                                      <option
                                                         value="Discover">Discover</option>
                                                   </select>
                                                   <!-- <input type="text" id="pcc_type_1" class="form-control" placeholder="Card Type" />-->
                                                </div>
                                             </div>
                                             <div class="col-md-3">
                                                <div class="form-group">
                                                   <input name="cc_month[]" type="text" id="pcc_month_1"
                                                      class="form-control"
                                                      placeholder="Month"/>
                                                </div>
                                             </div>
                                             <div class="col-md-3">
                                                <div class="form-group">
                                                   <input name="cc_year" type="text" id="pcc_year_1"
                                                      class="form-control"
                                                      placeholder="Year"/>
                                                </div>
                                             </div>
                                             <div class="col-md-3">
                                                <div class="form-group">
                                                   <input name="cc_cvv2" type="text" id="pcc_cvv2_1"
                                                      class="form-control"
                                                      placeholder="Security Code"/>
                                                </div>
                                             </div>
                                          </div>
                                       </div>
                                       <div class="pcheque_1" style="display:none;">
                                          <div class="form-group"><label for="cheque_no_1">Cheque No</label>                                                    <input name="cheque_no[]" type="text" id="cheque_no_1"
                                             class="form-control cheque_no"/>
                                          </div>
                                       </div>
                                       <div class="form-group">
                                          <label for="payment_note">Payment Note</label>                                                <textarea name="payment_note[]" id="payment_note_1"
                                             class="pa form-control kb-text payment_note"></textarea>
                                       </div>
                                    </div>
                                 </div>
                              </div>
                           </div>
                        </div>
                        <div id="multi-payment"></div>
                        <button type="button" class="btn btn-primary col-md-12 addButton"><i
                           class="fa fa-plus"></i> Add More Payments</button>
                        <div style="clear:both; height:15px;"></div>
                        <div class="font16">
                           <table class="table table-bordered table-condensed table-striped" style="margin-bottom: 0;">
                              <tbody>
                                 <tr>
                                    <td width="25%">Total Items</td>
                                    <td width="25%" class="text-right"><span id="item_count">0.00</span></td>
                                    <td width="25%">Total Payable</td>
                                    <td width="25%" class="text-right"><span id="twt">0.00</span></td>
                                 </tr>
                                 <tr>
                                    <td>Total Paying</td>
                                    <td class="text-right"><span id="total_paying">0.00</span></td>
                                    <td>Balance</td>
                                    <td class="text-right"><span id="balance">0.00</span></td>
                                 </tr>
                              </tbody>
                           </table>
                           <div class="clearfix"></div>
                        </div>
                     </div>
                     <div class="col-md-2 col-sm-3 text-center">
                        <span style="font-size: 1.2em; font-weight: bold;">Quick Cash</span>
                        <div class="btn-group btn-group-vertical">
                           <button type="button" class="btn btn-lg btn-info quick-cash" id="quick-payable">0.00
                           </button>
                           <button type="button" class="btn btn-lg btn-warning quick-cash">10</button><button type="button" class="btn btn-lg btn-warning quick-cash">20</button><button type="button" class="btn btn-lg btn-warning quick-cash">50</button><button type="button" class="btn btn-lg btn-warning quick-cash">100</button><button type="button" class="btn btn-lg btn-warning quick-cash">500</button><button type="button" class="btn btn-lg btn-warning quick-cash">1000</button><button type="button" class="btn btn-lg btn-warning quick-cash">5000</button>                            <button type="button" class="btn btn-lg btn-danger"
                              id="clear-cash-notes">Clear</button>
                        </div>
                     </div>
                  </div>
               </div>
               <div class="modal-footer">
                  <button class="btn btn-block btn-lg btn-primary" id="submit-sale">Submit</button>
               </div>
            </div>
         </div>
      </div>
      <div class="modal" id="cmModal" tabindex="-1" role="dialog" aria-labelledby="cmModalLabel" aria-hidden="true">
         <div class="modal-dialog">
            <div class="modal-content">
               <div class="modal-header">
                  <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">
                  <i class="fa fa-2x">&times;</i></span>
                  <span class="sr-only">Close</span>
                  </button>
                  <h4 class="modal-title" id="cmModalLabel"></h4>
               </div>
               <div class="modal-body" id="pr_popover_content">
                  <div class="form-group">
                     <label for="icomment">Comment</label>                    <textarea name="comment" cols="40" rows="10"  class="form-control" id="icomment" style="height:80px;"></textarea>
                  </div>
                  <div class="form-group">
                     <label for="iordered">Ordered</label>                                        
                     <select name="ordered" class="form-control" id="iordered" style="width:100%;">
                        <option value="0">No</option>
                        <option value="1">Yes</option>
                     </select>
                  </div>
                  <input type="hidden" id="irow_id" value=""/>
               </div>
               <div class="modal-footer">
                  <button type="button" class="btn btn-primary" id="editComment">Submit</button>
               </div>
            </div>
         </div>
      </div>
      <div class="modal" id="prModal" tabindex="-1" role="dialog" aria-labelledby="prModalLabel" aria-hidden="true">
         <div class="modal-dialog">
            <div class="modal-content">
               <div class="modal-header">
                  <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true"><i
                     class="fa fa-2x">&times;</i></span><span class="sr-only">Close</span></button>
                  <h4 class="modal-title" id="prModalLabel"></h4>
               </div>
               <div class="modal-body" id="pr_popover_content">
                  <form class="form-horizontal" role="form">
                     <div class="form-group">
                        <label class="col-sm-4 control-label">Product Tax</label>
                        <div class="col-sm-8">
                           <select name="ptax" id="ptax" class="form-control pos-input-tip" style="width:100%;">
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
                        <label for="pserial" class="col-sm-4 control-label">Serial No</label>
                        <div class="col-sm-8">
                           <input type="text" class="form-control kb-text" id="pserial">
                        </div>
                     </div>
                     <div class="form-group">
                        <label for="pquantity" class="col-sm-4 control-label">Quantity</label>
                        <div class="col-sm-8">
                           <input type="text" class="form-control kb-pad" id="pquantity">
                        </div>
                     </div>
                     <div class="form-group">
                        <label for="punit" class="col-sm-4 control-label">Product Unit</label>
                        <div class="col-sm-8">
                           <div id="punits-div"></div>
                        </div>
                     </div>
                     <div class="form-group">
                        <label for="poption" class="col-sm-4 control-label">Product Option</label>
                        <div class="col-sm-8">
                           <div id="poptions-div"></div>
                        </div>
                     </div>
                     <div class="form-group">
                        <label for="pdiscount" class="col-sm-4 control-label">Product Discount</label>
                        <div class="col-sm-8">
                           <input type="text" class="form-control kb-pad" id="pdiscount">
                        </div>
                     </div>
                     <div class="form-group">
                        <label for="pprice" class="col-sm-4 control-label">Unit Price</label>
                        <div class="col-sm-8">
                           <input type="text" class="form-control kb-pad" id="pprice" >
                        </div>
                     </div>
                     <table class="table table-bordered table-striped">
                        <tr>
                           <th style="width:25%;">Net Unit Price</th>
                           <th style="width:25%;"><span id="net_price"></span></th>
                           <th style="width:25%;">Product Tax</th>
                           <th style="width:25%;"><span id="pro_tax"></span></th>
                        </tr>
                     </table>
                     <div class="form-group">
                        <label for="psubt"
                           class="col-sm-4 control-label">Subtotal</label>
                        <div class="col-sm-8">
                           <input type="text" class="form-control" id="psubt" disabled="disabled">
                        </div>
                     </div>
                     <div class="form-group">
                        <label for="pdiscount"
                           class="col-sm-4 control-label">Adjust Subtotal</label>
                        <div class="col-sm-8">
                           <input type="text" class="form-control" id="padiscount" placeholder="Nearest Subtotal">
                        </div>
                     </div>
                     <input type="hidden" id="punit_price" value=""/>
                     <input type="hidden" id="old_tax" value=""/>
                     <input type="hidden" id="old_qty" value=""/>
                     <input type="hidden" id="old_price" value=""/>
                     <input type="hidden" id="row_id" value=""/>
                  </form>
               </div>
               <div class="modal-footer">
                  <button type="button" class="btn btn-primary" id="editItem">Submit</button>
               </div>
            </div>
         </div>
      </div>
      <div class="modal fade in" id="gcModal" tabindex="-1" role="dialog" aria-labelledby="mModalLabel" aria-hidden="true">
         <div class="modal-dialog">
            <div class="modal-content">
               <div class="modal-header">
                  <button type="button" class="close" data-dismiss="modal" aria-hidden="true"><i
                     class="fa fa-2x">&times;</i></button>
                  <h4 class="modal-title" id="myModalLabel">Sell Gift Card</h4>
               </div>
               <div class="modal-body">
                  <p>Please fill in the information below. The field labels marked with * are required input fields.</p>
                  <div class="alert alert-danger gcerror-con" style="display: none;">
                     <button data-dismiss="alert" class="close" type="button">×</button>
                     <span id="gcerror"></span>
                  </div>
                  <div class="form-group">
                     <label for="gccard_no">Card No</label> *
                     <div class="input-group">
                        <input type="text" name="gccard_no" value=""  class="form-control" id="gccard_no" />
                        <div class="input-group-addon" style="padding-left: 10px; padding-right: 10px;">
                           <a href="#" id="genNo"><i class="fa fa-cogs"></i></a>
                        </div>
                     </div>
                  </div>
                  <input type="hidden" name="gcname" value="Gift Card" id="gcname"/>
                  <div class="form-group">
                     <label for="gcvalue">Value</label> *
                     <input type="text" name="gcvalue" value=""  class="form-control" id="gcvalue" />
                  </div>
                  <div class="form-group">
                     <label for="gcprice">Price</label> *
                     <input type="text" name="gcprice" value=""  class="form-control" id="gcprice" />
                  </div>
                  <div class="form-group">
                     <label for="gccustomer">Customer</label>                    <input type="text" name="gccustomer" value=""  class="form-control" id="gccustomer" />
                  </div>
                  <div class="form-group">
                     <label for="gcexpiry">Expiry Date</label>                    <input type="text" name="gcexpiry" value="21/11/2023"  class="form-control date" id="gcexpiry" />
                  </div>
               </div>
               <div class="modal-footer">
                  <button type="button" id="addGiftCard" class="btn btn-primary">Sell Gift Card</button>
               </div>
            </div>
         </div>
      </div>
      <div class="modal fade in" id="mModal" tabindex="-1" role="dialog" aria-labelledby="mModalLabel" aria-hidden="true">
         <div class="modal-dialog">
            <div class="modal-content">
               <div class="modal-header">
                  <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true"><i
                     class="fa fa-2x">&times;</i></span><span class="sr-only">Close</span></button>
                  <h4 class="modal-title" id="mModalLabel">Add Product Manually</h4>
               </div>
               <div class="modal-body" id="pr_popover_content">
                  <form class="form-horizontal" role="form">
                     <div class="form-group">
                        <label for="mcode" class="col-sm-4 control-label">Product Code *</label>
                        <div class="col-sm-8">
                           <input type="text" class="form-control kb-text" id="mcode">
                        </div>
                     </div>
                     <div class="form-group">
                        <label for="mname" class="col-sm-4 control-label">Product Name *</label>
                        <div class="col-sm-8">
                           <input type="text" class="form-control kb-text" id="mname">
                        </div>
                     </div>
                     <div class="form-group">
                        <label for="mtax" class="col-sm-4 control-label">Product Tax *</label>
                        <div class="col-sm-8">
                           <select name="mtax" id="mtax" class="form-control pos-input-tip" style="width:100%;">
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
                        <label for="mquantity" class="col-sm-4 control-label">Quantity *</label>
                        <div class="col-sm-8">
                           <input type="text" class="form-control kb-pad" id="mquantity">
                        </div>
                     </div>
                     <div class="form-group">
                        <label for="mdiscount"
                           class="col-sm-4 control-label">Product Discount</label>
                        <div class="col-sm-8">
                           <input type="text" class="form-control kb-pad" id="mdiscount">
                        </div>
                     </div>
                     <div class="form-group">
                        <label for="mprice" class="col-sm-4 control-label">Unit Price *</label>
                        <div class="col-sm-8">
                           <input type="text" class="form-control kb-pad" id="mprice">
                        </div>
                     </div>
                     <table class="table table-bordered table-striped">
                        <tr>
                           <th style="width:25%;">Net Unit Price</th>
                           <th style="width:25%;"><span id="mnet_price"></span></th>
                           <th style="width:25%;">Product Tax</th>
                           <th style="width:25%;"><span id="mpro_tax"></span></th>
                        </tr>
                     </table>
                  </form>
               </div>
               <div class="modal-footer">
                  <button type="button" class="btn btn-primary" id="addItemManually">Submit</button>
               </div>
            </div>
         </div>
      </div>
      <div class="modal fade in" id="sckModal" tabindex="-1" role="dialog" aria-labelledby="ModalLabel" aria-hidden="true">
         <div class="modal-dialog">
            <div class="modal-content">
               <div class="modal-header">
                  <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">
                  <i class="fa fa-2x">&times;</i></span><span class="sr-only">Close</span>
                  </button>
                  <button type="button" class="btn btn-xs btn-default no-print pull-right" style="margin-right:15px;" onclick="window.print();">
                  <i class="fa fa-print"></i> Print                </button>
                  <h4 class="modal-title" id="mModalLabel">Shortcut Keys</h4>
               </div>
               <div class="modal-body" id="pr_popover_content">
                  <table class="table table-bordered table-striped table-condensed table-hover"
                     style="margin-bottom: 0px;">
                     <thead>
                        <tr>
                           <th>Shortcut Keys</th>
                           <th>Actions</th>
                        </tr>
                     </thead>
                     <tbody>
                        <tr>
                           <td>Ctrl+F3</td>
                           <td>Focus Add Item Input</td>
                        </tr>
                        <tr>
                           <td>Ctrl+Shift+M</td>
                           <td>Add Manual Item to Sale</td>
                        </tr>
                        <tr>
                           <td>Ctrl+Shift+C</td>
                           <td>Customer Input</td>
                        </tr>
                        <tr>
                           <td>Ctrl+Shift+A</td>
                           <td>Add Customer</td>
                        </tr>
                        <tr>
                           <td>Ctrl+F11</td>
                           <td>Toggle Categories Slider</td>
                        </tr>
                        <tr>
                           <td>Ctrl+F12</td>
                           <td>Toggle Subcategories Slider</td>
                        </tr>
                        <tr>
                           <td>F4</td>
                           <td>Cancel Sale</td>
                        </tr>
                        <tr>
                           <td>F7</td>
                           <td>Suspend Sale</td>
                        </tr>
                        <tr>
                           <td>F9</td>
                           <td>Print items list</td>
                        </tr>
                        <tr>
                           <td>F8</td>
                           <td>Finalize Sale</td>
                        </tr>
                        <tr>
                           <td>Ctrl+F1</td>
                           <td>Today's Sale</td>
                        </tr>
                        <tr>
                           <td>Ctrl+F2</td>
                           <td>Open Suspended Sales</td>
                        </tr>
                        <tr>
                           <td>Ctrl+F10</td>
                           <td>Close Register</td>
                        </tr>
                     </tbody>
                  </table>
               </div>
            </div>
         </div>
      </div>
      <div class="modal fade in" id="dsModal" tabindex="-1" role="dialog" aria-labelledby="dsModalLabel" aria-hidden="true">
         <div class="modal-dialog modal-sm">
            <div class="modal-content">
               <div class="modal-header">
                  <button type="button" class="close" data-dismiss="modal" aria-hidden="true">
                  <i class="fa fa-2x">&times;</i>
                  </button>
                  <h4 class="modal-title" id="dsModalLabel">Edit Order Discount</h4>
               </div>
               <div class="modal-body">
                  <div class="form-group">
                     <label for="order_discount_input">Order Discount</label>                    <input type="text" name="order_discount_input" value=""  class="form-control kb-pad" id="order_discount_input" />
                  </div>
               </div>
               <div class="modal-footer">
                  <button type="button" id="updateOrderDiscount" class="btn btn-primary">Update</button>
               </div>
            </div>
         </div>
      </div>
      <div class="modal fade in" id="sModal" tabindex="-1" role="dialog" aria-labelledby="sModalLabel" aria-hidden="true">
         <div class="modal-dialog modal-sm">
            <div class="modal-content">
               <div class="modal-header">
                  <button type="button" class="close" data-dismiss="modal" aria-hidden="true">
                  <i class="fa fa-2x">&times;</i>
                  </button>
                  <h4 class="modal-title" id="sModalLabel">Shipping</h4>
               </div>
               <div class="modal-body">
                  <div class="form-group">
                     <label for="shipping_input">Shipping</label>                    <input type="text" name="shipping_input" value=""  class="form-control kb-pad" id="shipping_input" />
                  </div>
               </div>
               <div class="modal-footer">
                  <button type="button" id="updateShipping" class="btn btn-primary">Update</button>
               </div>
            </div>
         </div>
      </div>
      <div class="modal fade in" id="txModal" tabindex="-1" role="dialog" aria-labelledby="txModalLabel" aria-hidden="true">
         <div class="modal-dialog modal-sm">
            <div class="modal-content">
               <div class="modal-header">
                  <button type="button" class="close" data-dismiss="modal" aria-hidden="true"><i
                     class="fa fa-2x">&times;</i></button>
                  <h4 class="modal-title" id="txModalLabel">Edit Order Tax</h4>
               </div>
               <div class="modal-body">
                  <div class="form-group">
                     <label for="order_tax_input">Order Tax</label>
                     <select name="order_tax_input" id="order_tax_input" class="form-control pos-input-tip" style="width:100%;">
                        <option value="" selected="selected"></option>
                        <option value="1">No Tax</option>
                        <option value="2">VAT @10%</option>
                        <option value="3">GST @6%</option>
                        <option value="4">VAT @20%</option>
                        <option value="5">VAT@2</option>
                     </select>
                  </div>
               </div>
               <div class="modal-footer">
                  <button type="button" id="updateOrderTax" class="btn btn-primary">Update</button>
               </div>
            </div>
         </div>
      </div>
      <div class="modal fade in" id="susModal" tabindex="-1" role="dialog" aria-labelledby="susModalLabel" aria-hidden="true">
         <div class="modal-dialog">
            <div class="modal-content">
               <div class="modal-header">
                  <button type="button" class="close" data-dismiss="modal" aria-hidden="true"><i
                     class="fa fa-2x">&times;</i></button>
                  <h4 class="modal-title" id="susModalLabel">Suspend Sale</h4>
               </div>
               <div class="modal-body">
                  <p>Please type reference note and submit to suspend this sale</p>
                  <div class="form-group">
                     <label for="reference_note">Reference Note</label>                    <input type="text" name="reference_note" value=""  class="form-control kb-text" id="reference_note" />
                  </div>
               </div>
               <div class="modal-footer">
                  <button type="button" id="suspend_sale" class="btn btn-primary">Submit</button>
               </div>
            </div>
         </div>
      </div>
      <div id="order_tbl">
         <span id="order_span"></span>
         <table id="order-table" class="prT table table-striped" style="margin-bottom:0;" width="100%"></table>
      </div>
      <div id="bill_tbl">
         <span id="bill_span"></span>
         <table id="bill-table" width="100%" class="prT table table-striped" style="margin-bottom:0;"></table>
         <table id="bill-total-table" class="prT table" style="margin-bottom:0;" width="100%"></table>
         <span id="bill_footer"></span>
      </div>
      <div class="modal fade in" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
         aria-hidden="true"></div>
      <div class="modal fade in" id="myModal2" tabindex="-1" role="dialog" aria-labelledby="myModalLabel2"
         aria-hidden="true"></div>
      <div id="modal-loading" style="display: none;">
         <div class="blackbg"></div>
         <div class="loader"></div>
      </div>
      <script type="text/javascript">
         var site = {"url":"http:\/\/localhost\/azanwholesale\/","base_url":"http:\/\/localhost\/azanwholesale\/admin\/\/","assets":"http:\/\/localhost\/azanwholesale\/themes\/default\/admin\/assets\/","settings":{"logo":"logo2.png","logo2":"logo3.png","site_name":"Azan Wholesale","language":"english","default_warehouse":"7","accounting_method":"0","default_currency":"BDT","default_tax_rate":"1","rows_per_page":"25","version":"3.4.38","default_tax_rate2":"1","dateformat":"5","sales_prefix":"SALE","quote_prefix":"QUOTE","purchase_prefix":"PO","transfer_prefix":"TR","delivery_prefix":"DO","payment_prefix":"IPAY","return_prefix":"SR","returnp_prefix":"PR","expense_prefix":"","item_addition":"0","theme":"default","product_serial":"1","default_discount":"1","product_discount":"1","discount_method":"1","tax1":"1","tax2":"1","overselling":"0","iwidth":"2000","iheight":"2000","twidth":"2000","theight":"2000","watermark":"0","smtp_host":"pop.gmail.com","bc_fix":"4","auto_detect_barcode":"1","captcha":"0","reference_format":"3","racks":"1","attributes":"1","product_expiry":"0","decimals":"2","qty_decimals":"2","decimals_sep":".","thousands_sep":",","invoice_view":"0","default_biller":"142","rtl":"0","each_spent":null,"ca_point":null,"each_sale":null,"sa_point":null,"sac":"0","display_all_products":"0","display_symbol":"0","symbol":"","remove_expired":"0","barcode_separator":"-","set_focus":"0","price_group":"1","barcode_img":"1","ppayment_prefix":"POP","disable_editing":"90","qa_prefix":"","update_cost":"0","apis":"0","state":"AN","pdf_lib":"dompdf","use_code_for_slug":"0","ws_barcode_type":"weight","ws_barcode_chars":"0","flag_chars":"0","item_code_start":"0","item_code_chars":"0","price_start":"0","price_chars":"0","price_divide_by":"0","weight_start":"0","weight_chars":"0","weight_divide_by":"0","user_language":"english","user_rtl":"0","indian_gst":false},"dateFormats":{"js_sdate":"dd\/mm\/yyyy","php_sdate":"d\/m\/Y","mysq_sdate":"%d\/%m\/%Y","js_ldate":"dd\/mm\/yyyy hh:ii","php_ldate":"d\/m\/Y H:i","mysql_ldate":"%d\/%m\/%Y %H:%i"}}, pos_settings = {"pos_id":"1","cat_limit":"22","pro_limit":"20","default_category":"167","default_customer":"318","default_biller":"24","display_time":"1","cf_title1":"GST Reg","cf_title2":"VAT Reg","cf_value1":"123456789","cf_value2":"987654321","receipt_printer":null,"cash_drawer_codes":"x1C","focus_add_item":"Ctrl+F3","add_manual_product":"Ctrl+Shift+M","customer_selection":"Ctrl+Shift+C","add_customer":"Ctrl+Shift+A","toggle_category_slider":"Ctrl+F11","toggle_subcategory_slider":"Ctrl+F12","cancel_sale":"F4","suspend_sale":"F7","print_items_list":"F9","finalize_sale":"F8","today_sale":"Ctrl+F1","open_hold_bills":"Ctrl+F2","close_register":"Ctrl+F10","keyboard":"1","pos_printers":null,"java_applet":"0","product_button_color":"default","tooltips":"1","paypal_pro":"0","stripe":"0","rounding":"0","char_per_line":"42","pin_code":null,"purchase_code":"purchase_code","envato_username":"envato_username","version":"3.4.38","after_sale_page":"0","item_order":"0","authorize":"0","toggle_brands_slider":"","remote_printing":"1","printer":null,"order_printers":"null","auto_print":"0","customer_details":"0","local_printers":"1"};
         var lang = {
             unexpected_value: 'Unexpected value provided!',
             select_above: 'Please select above first',
             r_u_sure: 'Are you sure?',
             bill: 'Bill',
             order: 'Order',
             total: 'Total',
             items: 'Items',
             discount: 'Discount',
             order_tax: 'Order Tax',
             grand_total: 'Grand Total',
             total_payable: 'Total Payable',
             rounding: 'Rounding',
             merchant_copy: 'Merchant Copy'
         };
      </script>
      <script type="text/javascript">
         var product_variant = 0, shipping = 0, p_page = 0, per_page = 0, tcp = "208", pro_limit = 20,
             brand_id = 0, obrand_id = 0, cat_id = "167", ocat_id = "167", sub_cat_id = 0, osub_cat_id,
             count = 1, an = 1, DT = 1,
             product_tax = 0, invoice_tax = 0, product_discount = 0, order_discount = 0, total_discount = 0, total = 0, total_paid = 0, grand_total = 0,
             KB = 1, tax_rates =[{"id":"1","name":"No Tax","code":"NT","rate":"0.0000","type":"2"},{"id":"2","name":"VAT @10%","code":"VAT10","rate":"10.0000","type":"1"},{"id":"3","name":"GST @6%","code":"GST","rate":"6.0000","type":"1"},{"id":"4","name":"VAT @20%","code":"VT20","rate":"20.0000","type":"1"},{"id":"5","name":"VAT@2","code":"VAT2","rate":"2.0000","type":"1"}];
         var protect_delete = 0, billers = [{"logo":"logo1.png","company":"Rasel Mahmud- Azan"},{"logo":"Eurasia-supplies.png","company":"Rasel Mahmud- ES"},{"logo":"logo1.png","company":"Nazmul Hasan- Azan"},{"logo":"Eurasia-supplies.png","company":"Bristy - ES"},{"logo":"Eurasia-supplies.png","company":"Nazmul Hasan- ES"},{"logo":"Eurasia-supplies.png","company":"Jehad - ES"},{"logo":"logo2.png","company":"Bristy- Azan"},{"logo":"Eurasia-supplies.png","company":"Eshrafil ES"},{"logo":"Eurasia-supplies.png","company":"Rubina- ES"},{"logo":"Eurasia-supplies.png","company":"Kanta - ES"},{"logo":"logo.png","company":"Euraisa Supplies"},{"logo":"Eurasia-supplies.png","company":"Zakir- ES"}], biller = {"logo":"logo1.png","company":"Rasel Mahmud- Azan"};
         var username = 'jasim', order_data = '', bill_data = '';
         
         function widthFunctions(e) {
             var wh = $(window).height(),
                 lth = $('#left-top').height(),
                 lbh = $('#left-bottom').height();
             $('#item-list').css("height", wh - 140);
             $('#item-list').css("min-height", 515);
             $('#left-middle').css("height", wh - lth - lbh - 107);
             $('#left-middle').css("min-height", 278);
             $('#product-list').css("height", wh - lth - lbh - 107);
             $('#product-list').css("min-height", 278);
         }
         $(window).bind("resize", widthFunctions);
         $(document).ready(function () {
             $('#view-customer').click(function(){
                 $('#myModal').modal({remote: site.base_url + 'customers/view/' + $("input[name=customer]").val()});
                 $('#myModal').modal('show');
             });
             $('textarea').keydown(function (e) {
                 if (e.which == 13) {
                    var s = $(this).val();
                    $(this).val(s+'\n').focus();
                    e.preventDefault();
                    return false;
                 }
             });
             
             
             widthFunctions();
                             if (!localStorage.getItem('poscustomer')) {
                 localStorage.setItem('poscustomer', 318);
             }
                     if (!localStorage.getItem('postax2')) {
                 localStorage.setItem('postax2', 1);
             }
             $('.select').select2({minimumResultsForSearch: 7});
             // var customers = [{
             //     id: 318,
             //     text: 'Walk in Customer '
             // }];
             $('#poscustomer').val(localStorage.getItem('poscustomer')).select2({
                 minimumInputLength: 1,
                 data: [],
                 initSelection: function (element, callback) {
                     $.ajax({
                         type: "get", async: false,
                         url: "http://localhost/azanwholesale/admin/customers/getCustomer/" + $(element).val(),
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
             if (KB) {
                 display_keyboards();
         
                 var result = false, sct = '';
                 $('#poscustomer').on('select2-opening', function () {
                     sct = '';
                     $('.select2-input').addClass('kb-text');
                     display_keyboards();
                     $('.select2-input').bind('change.keyboard', function (e, keyboard, el) {
                         if (el && el.value != '' && el.value.length > 0 && sct != el.value) {
                             sct = el.value;
                         }
                         if(!el && sct.length > 0) {
                             $('.select2-input').addClass('select2-active');
                             setTimeout(function() {
                                 $.ajax({
                                     type: "get",
                                     async: false,
                                     url: "http://localhost/azanwholesale/admin/customers/suggestions/?term=" + sct,
                                     dataType: "json",
                                     success: function (res) {
                                         if (res.results != null) {
                                             $('#poscustomer').select2({data: res}).select2('open');
                                             $('.select2-input').removeClass('select2-active');
                                         } else {
                                             // bootbox.alert('no_match_found');
                                             $('#poscustomer').select2('close');
                                             $('#test').click();
                                         }
                                     }
                                 });
                             }, 500);
                         }
                     });
                 });
         
                 $('#poscustomer').on('select2-close', function () {
                     $('.select2-input').removeClass('kb-text');
                     $('#test').click();
                     $('select, .select').select2('destroy');
                     $('select, .select').select2({minimumResultsForSearch: 7});
                 });
                 $(document).bind('click', '#test', function () {
                     var kb = $('#test').keyboard().getkeyboard();
                     kb.close();
                 });
         
             }
         
             $(document).on('change', '#posbiller', function () {
                 var sb = $(this).val();
                 $.each(billers, function () {
                     if(this.id == sb) {
                         biller = this;
                     }
                 });
                 $('#biller').val(sb);
             });
         
                     $('#paymentModal').on('change', '#amount_1', function (e) {
                 $('#amount_val_1').val($(this).val());
             });
             $('#paymentModal').on('blur', '#amount_1', function (e) {
                 $('#amount_val_1').val($(this).val());
             });
             $('#paymentModal').on('select2-close', '#paid_by_1', function (e) {
                 $('#paid_by_val_1').val($(this).val());
             });
             $('#paymentModal').on('change', '#pcc_no_1', function (e) {
                 $('#cc_no_val_1').val($(this).val());
             });
             $('#paymentModal').on('change', '#pcc_holder_1', function (e) {
                 $('#cc_holder_val_1').val($(this).val());
             });
             $('#paymentModal').on('change', '#gift_card_no_1', function (e) {
                 $('#paying_gift_card_no_val_1').val($(this).val());
             });
             $('#paymentModal').on('change', '#pcc_month_1', function (e) {
                 $('#cc_month_val_1').val($(this).val());
             });
             $('#paymentModal').on('change', '#pcc_year_1', function (e) {
                 $('#cc_year_val_1').val($(this).val());
             });
             $('#paymentModal').on('change', '#pcc_type_1', function (e) {
                 $('#cc_type_val_1').val($(this).val());
             });
             $('#paymentModal').on('change', '#pcc_cvv2_1', function (e) {
                 $('#cc_cvv2_val_1').val($(this).val());
             });
             $('#paymentModal').on('change', '#cheque_no_1', function (e) {
                 $('#cheque_no_val_1').val($(this).val());
             });
             $('#paymentModal').on('change', '#payment_note_1', function (e) {
                 $('#payment_note_val_1').val($(this).val());
             });
                     $('#paymentModal').on('change', '#amount_2', function (e) {
                 $('#amount_val_2').val($(this).val());
             });
             $('#paymentModal').on('blur', '#amount_2', function (e) {
                 $('#amount_val_2').val($(this).val());
             });
             $('#paymentModal').on('select2-close', '#paid_by_2', function (e) {
                 $('#paid_by_val_2').val($(this).val());
             });
             $('#paymentModal').on('change', '#pcc_no_2', function (e) {
                 $('#cc_no_val_2').val($(this).val());
             });
             $('#paymentModal').on('change', '#pcc_holder_2', function (e) {
                 $('#cc_holder_val_2').val($(this).val());
             });
             $('#paymentModal').on('change', '#gift_card_no_2', function (e) {
                 $('#paying_gift_card_no_val_2').val($(this).val());
             });
             $('#paymentModal').on('change', '#pcc_month_2', function (e) {
                 $('#cc_month_val_2').val($(this).val());
             });
             $('#paymentModal').on('change', '#pcc_year_2', function (e) {
                 $('#cc_year_val_2').val($(this).val());
             });
             $('#paymentModal').on('change', '#pcc_type_2', function (e) {
                 $('#cc_type_val_2').val($(this).val());
             });
             $('#paymentModal').on('change', '#pcc_cvv2_2', function (e) {
                 $('#cc_cvv2_val_2').val($(this).val());
             });
             $('#paymentModal').on('change', '#cheque_no_2', function (e) {
                 $('#cheque_no_val_2').val($(this).val());
             });
             $('#paymentModal').on('change', '#payment_note_2', function (e) {
                 $('#payment_note_val_2').val($(this).val());
             });
                     $('#paymentModal').on('change', '#amount_3', function (e) {
                 $('#amount_val_3').val($(this).val());
             });
             $('#paymentModal').on('blur', '#amount_3', function (e) {
                 $('#amount_val_3').val($(this).val());
             });
             $('#paymentModal').on('select2-close', '#paid_by_3', function (e) {
                 $('#paid_by_val_3').val($(this).val());
             });
             $('#paymentModal').on('change', '#pcc_no_3', function (e) {
                 $('#cc_no_val_3').val($(this).val());
             });
             $('#paymentModal').on('change', '#pcc_holder_3', function (e) {
                 $('#cc_holder_val_3').val($(this).val());
             });
             $('#paymentModal').on('change', '#gift_card_no_3', function (e) {
                 $('#paying_gift_card_no_val_3').val($(this).val());
             });
             $('#paymentModal').on('change', '#pcc_month_3', function (e) {
                 $('#cc_month_val_3').val($(this).val());
             });
             $('#paymentModal').on('change', '#pcc_year_3', function (e) {
                 $('#cc_year_val_3').val($(this).val());
             });
             $('#paymentModal').on('change', '#pcc_type_3', function (e) {
                 $('#cc_type_val_3').val($(this).val());
             });
             $('#paymentModal').on('change', '#pcc_cvv2_3', function (e) {
                 $('#cc_cvv2_val_3').val($(this).val());
             });
             $('#paymentModal').on('change', '#cheque_no_3', function (e) {
                 $('#cheque_no_val_3').val($(this).val());
             });
             $('#paymentModal').on('change', '#payment_note_3', function (e) {
                 $('#payment_note_val_3').val($(this).val());
             });
                     $('#paymentModal').on('change', '#amount_4', function (e) {
                 $('#amount_val_4').val($(this).val());
             });
             $('#paymentModal').on('blur', '#amount_4', function (e) {
                 $('#amount_val_4').val($(this).val());
             });
             $('#paymentModal').on('select2-close', '#paid_by_4', function (e) {
                 $('#paid_by_val_4').val($(this).val());
             });
             $('#paymentModal').on('change', '#pcc_no_4', function (e) {
                 $('#cc_no_val_4').val($(this).val());
             });
             $('#paymentModal').on('change', '#pcc_holder_4', function (e) {
                 $('#cc_holder_val_4').val($(this).val());
             });
             $('#paymentModal').on('change', '#gift_card_no_4', function (e) {
                 $('#paying_gift_card_no_val_4').val($(this).val());
             });
             $('#paymentModal').on('change', '#pcc_month_4', function (e) {
                 $('#cc_month_val_4').val($(this).val());
             });
             $('#paymentModal').on('change', '#pcc_year_4', function (e) {
                 $('#cc_year_val_4').val($(this).val());
             });
             $('#paymentModal').on('change', '#pcc_type_4', function (e) {
                 $('#cc_type_val_4').val($(this).val());
             });
             $('#paymentModal').on('change', '#pcc_cvv2_4', function (e) {
                 $('#cc_cvv2_val_4').val($(this).val());
             });
             $('#paymentModal').on('change', '#cheque_no_4', function (e) {
                 $('#cheque_no_val_4').val($(this).val());
             });
             $('#paymentModal').on('change', '#payment_note_4', function (e) {
                 $('#payment_note_val_4').val($(this).val());
             });
                     $('#paymentModal').on('change', '#amount_5', function (e) {
                 $('#amount_val_5').val($(this).val());
             });
             $('#paymentModal').on('blur', '#amount_5', function (e) {
                 $('#amount_val_5').val($(this).val());
             });
             $('#paymentModal').on('select2-close', '#paid_by_5', function (e) {
                 $('#paid_by_val_5').val($(this).val());
             });
             $('#paymentModal').on('change', '#pcc_no_5', function (e) {
                 $('#cc_no_val_5').val($(this).val());
             });
             $('#paymentModal').on('change', '#pcc_holder_5', function (e) {
                 $('#cc_holder_val_5').val($(this).val());
             });
             $('#paymentModal').on('change', '#gift_card_no_5', function (e) {
                 $('#paying_gift_card_no_val_5').val($(this).val());
             });
             $('#paymentModal').on('change', '#pcc_month_5', function (e) {
                 $('#cc_month_val_5').val($(this).val());
             });
             $('#paymentModal').on('change', '#pcc_year_5', function (e) {
                 $('#cc_year_val_5').val($(this).val());
             });
             $('#paymentModal').on('change', '#pcc_type_5', function (e) {
                 $('#cc_type_val_5').val($(this).val());
             });
             $('#paymentModal').on('change', '#pcc_cvv2_5', function (e) {
                 $('#cc_cvv2_val_5').val($(this).val());
             });
             $('#paymentModal').on('change', '#cheque_no_5', function (e) {
                 $('#cheque_no_val_5').val($(this).val());
             });
             $('#paymentModal').on('change', '#payment_note_5', function (e) {
                 $('#payment_note_val_5').val($(this).val());
             });
             
             $('#payment').click(function () {
                             var twt = formatDecimal((total + invoice_tax) - order_discount + shipping);
                 if (count == 1) {
                     bootbox.alert('Please add product before payment. Thank you!');
                     return false;
                 }
                 gtotal = formatDecimal(twt);
                             $('#twt').text(formatMoney(gtotal));
                 $('#quick-payable').text(gtotal);
                             $('#item_count').text(count - 1);
                 $('#paymentModal').appendTo("body").modal('show');
                 $('#amount_1').focus();
             });
             $('#paymentModal').on('show.bs.modal', function(e) {
                 $('#submit-sale').text('Submit').attr('disabled', false);
             });
             $('#paymentModal').on('shown.bs.modal', function(e) {
                 $('#amount_1').focus().val(0);
                 $('#quick-payable').click();
             });
             var pi = 'amount_1', pa = 2;
             $(document).on('click', '.quick-cash', function () {
                 if ($('#quick-payable').find('span.badge').length) {
                     $('#clear-cash-notes').click();
                 }
                 var $quick_cash = $(this);
                 var amt = $quick_cash.contents().filter(function () {
                     return this.nodeType == 3;
                 }).text();
                 var th = ',';
                 var $pi = $('#' + pi);
                 amt = formatDecimal(amt.split(th).join("")) * 1 + $pi.val() * 1;
                 $pi.val(formatDecimal(amt)).focus();
                 var note_count = $quick_cash.find('span');
                 if (note_count.length == 0) {
                     $quick_cash.append('<span class="badge">1</span>');
                 } else {
                     note_count.text(parseInt(note_count.text()) + 1);
                 }
             });
             $(document).on('click', '#quick-payable', function () {
                 $('#clear-cash-notes').click();
                 $(this).append('<span class="badge">1</span>');
                 $('#amount_1').val(grand_total);
             });
             $(document).on('click', '#clear-cash-notes', function () {
                 $('.quick-cash').find('.badge').remove();
                 $('#' + pi).val('0').focus();
             });
         
             $(document).on('change', '.gift_card_no', function () {
                 var cn = $(this).val() ? $(this).val() : '';
                 var payid = $(this).attr('id'),
                     id = payid.substr(payid.length - 1);
                 if (cn != '') {
                     $.ajax({
                         type: "get", async: false,
                         url: site.base_url + "sales/validate_gift_card/" + cn,
                         dataType: "json",
                         success: function (data) {
                             if (data === false) {
                                 $('#gift_card_no_' + id).parent('.form-group').addClass('has-error');
                                 bootbox.alert('Gift card number is incorrect or expired.');
                             } else if (data.customer_id !== null && data.customer_id !== $('#poscustomer').val()) {
                                 $('#gift_card_no_' + id).parent('.form-group').addClass('has-error');
                                 bootbox.alert('Gift card number is not for this customer.');
                             } else {
                                 $('#gc_details_' + id).html('<small>Card No: ' + data.card_no + '<br>Value: ' + data.value + ' - Balance: ' + data.balance + '</small>');
                                 $('#gift_card_no_' + id).parent('.form-group').removeClass('has-error');
                                 //calculateTotals();
                                 $('#amount_' + id).val(gtotal >= data.balance ? data.balance : gtotal).focus();
                             }
                         }
                     });
                 }
             });
         
             $(document).on('click', '.addButton', function () {
                 if (pa <= 5) {
                     $('#paid_by_1, #pcc_type_1').select2('destroy');
                     var phtml = $('#payments').html(),
                         update_html = phtml.replace(/_1/g, '_' + pa);
                     pi = 'amount_' + pa;
                     $('#multi-payment').append('<button type="button" class="close close-payment" style="margin: -10px 0px 0 0;"><i class="fa fa-2x">&times;</i></button>' + update_html);
                     $('#paid_by_1, #pcc_type_1, #paid_by_' + pa + ', #pcc_type_' + pa).select2({minimumResultsForSearch: 7});
                     read_card();
                     pa++;
                 } else {
                     bootbox.alert('Max allowed limit reached.');
                     return false;
                 }
                 if (KB) { display_keyboards(); }
                 $('#paymentModal').css('overflow-y', 'scroll');
             });
         
             $(document).on('click', '.close-payment', function () {
                 $(this).next().remove();
                 $(this).remove();
                 pa--;
             });
         
             $(document).on('focus', '.amount', function () {
                 pi = $(this).attr('id');
                 calculateTotals();
             }).on('blur', '.amount', function () {
                 calculateTotals();
             });
         
             function calculateTotals() {
                 var total_paying = 0;
                 var ia = $(".amount");
                 $.each(ia, function (i) {
                     var this_amount = formatCNum($(this).val() ? $(this).val() : 0);
                     total_paying += parseFloat(this_amount);
                 });
                 $('#total_paying').text(formatMoney(total_paying));
                             $('#balance').text(formatMoney(total_paying - gtotal));
                 $('#balance_' + pi).val(formatDecimal(total_paying - gtotal));
                 total_paid = total_paying;
                 grand_total = gtotal;
                         }
         
             $("#add_item").autocomplete({
                 source: function (request, response) {
                     if (!$('#poscustomer').val()) {
                         $('#add_item').val('').removeClass('ui-autocomplete-loading');
                         bootbox.alert('Please select above first');
                         //response('');
                         $('#add_item').focus();
                         return false;
                     }
                     $.ajax({
                         type: 'get',
                         url: 'http://localhost/azanwholesale/admin/sales/suggestions/1',
                         dataType: "json",
                         data: {
                             term: request.term,
                             warehouse_id: $("#poswarehouse").val(),
                             customer_id: $("#poscustomer").val()
                         },
                         success: function (data) {
                             $(this).removeClass('ui-autocomplete-loading');
                             response(data);
                         }
                     });
                 },
                 minLength: 1,
                 autoFocus: false,
                 delay: 250,
                 response: function (event, ui) {
                     if ($(this).val().length >= 16 && ui.content[0].id == 0) {
                         bootbox.alert('No matching result found! Product might be out of stock in the selected warehouse.', function () {
                             $('#add_item').focus();
                         });
                         $(this).val('');
                     }
                     else if (ui.content.length == 1 && ui.content[0].id != 0) {
                         ui.item = ui.content[0];
                         $(this).data('ui-autocomplete')._trigger('select', 'autocompleteselect', ui);
                         $(this).autocomplete('close');
                     }
                     // else if (ui.content.length == 1 && ui.content[0].id == 0) {
                     //     bootbox.alert('No matching result found! Product might be out of stock in the selected warehouse.', function () {
                     //         $('#add_item').focus();
                     //     });
                     //     $(this).val('');
                     // }
                 },
                 select: function (event, ui) {
                     event.preventDefault();
                     if (ui.item.id !== 0) {
                         var row = add_invoice_item(ui.item);
                         var wh = $("#poswarehouse").val();
                         $.ajax({
                             type: "get",
                             url: "http://localhost/azanwholesale/admin/pos/getProductPromo",
                             data: {product_id: ui.item.row.id, warehouse_id: wh},
                             dataType: "json",
                             success: function (data) {
                                 if (data) {
                                     data.free = true;
                                     data.parent = ui.item.row.id;
                                     add_invoice_item(data);
                                 }
                                 $("#add_item").removeClass('ui-autocomplete-loading');
                             }
                         }).done(function () {
                             $('#modal-loading').hide();
                         });
                         if (row)
                             $(this).val('');
                     } else {
                         bootbox.alert('No matching result found! Product might be out of stock in the selected warehouse.');
                     }
                 }
             });
         
             $(".pos-tip").tooltip();        // $('#posTable').stickyTableHeaders({fixedOffset: $('#product-list')});
             $('#posTable').stickyTableHeaders({scrollableArea: $('#product-list')});
             $('#product-list, #category-list, #subcategory-list, #brands-list').perfectScrollbar({suppressScrollX: true});
             $('select, .select').select2({minimumResultsForSearch: 7});
         
             $(document).on('click', '.product', function (e) {
                 $('#modal-loading').show();
                 code = $(this).val(),
                     wh = $('#poswarehouse').val(),
                     cu = $('#poscustomer').val();
                 $.ajax({
                     type: "get",
                     url: "http://localhost/azanwholesale/admin/pos/getProductDataByCode",
                     data: {code: code, warehouse_id: wh, customer_id: cu},
                     dataType: "json",
                     success: function (data) {
                         e.preventDefault();
                         if (data !== null) {
                             add_invoice_item(data);
                             var id = data.row.id;
                             $.ajax({
                                 type: "get",
                                 url: "http://localhost/azanwholesale/admin/pos/getProductPromo",
                                 data: {product_id: id, warehouse_id: wh},
                                 dataType: "json",
                                 success: function (data) {
                                     if (data) {
                                         data.free = true;
                                         data.parent = id;
                                         add_invoice_item(data);
                                     }
                                 }
                             }).done(function () {
                                 $('#modal-loading').hide();
                             });
                             // $('#modal-loading').hide();
                         } else {
                             bootbox.alert('No matching result found! Product might be out of stock in the selected warehouse.');
                             $('#modal-loading').hide();
                         }
                     }
                 });
             });
         
             $(document).on('click', '.category', function () {
                 if (cat_id != $(this).val()) {
                     $('#open-category').click();
                     $('#modal-loading').show();
                     cat_id = $(this).val();
                     $.ajax({
                         type: "get",
                         url: "http://localhost/azanwholesale/admin/pos/ajaxcategorydata",
                         data: {category_id: cat_id},
                         dataType: "json",
                         success: function (data) {
                             $('#item-list').empty();
                             var newPrs = $('<div></div>');
                             newPrs.html(data.products);
                             newPrs.appendTo("#item-list");
                             $('#subcategory-list').empty();
                             var newScs = $('<div></div>');
                             newScs.html(data.subcategories);
                             newScs.appendTo("#subcategory-list");
                             tcp = data.tcp;
                             nav_pointer();
                         }
                     }).done(function () {
                         p_page = 'n';
                         $('#category-' + cat_id).addClass('active');
                         $('#category-' + ocat_id).removeClass('active');
                         ocat_id = cat_id;
                         $('#modal-loading').hide();
                         nav_pointer();
                     });
                 }
             });
             $('#category-' + cat_id).addClass('active');
         
             $(document).on('click', '.brand', function () {
                 if (brand_id != $(this).val()) {
                     $('#open-brands').click();
                     $('#modal-loading').show();
                     brand_id = $(this).val();
                     $.ajax({
                         type: "get",
                         url: "http://localhost/azanwholesale/admin/pos/ajaxbranddata",
                         data: {brand_id: brand_id},
                         dataType: "json",
                         success: function (data) {
                             $('#item-list').empty();
                             var newPrs = $('<div></div>');
                             newPrs.html(data.products);
                             newPrs.appendTo("#item-list");
                             tcp = data.tcp;
                             nav_pointer();
                         }
                     }).done(function () {
                         p_page = 'n';
                         $('#brand-' + brand_id).addClass('active');
                         $('#brand-' + obrand_id).removeClass('active');
                         obrand_id = brand_id;
                         $('#category-' + cat_id).removeClass('active');
                         $('#subcategory-' + sub_cat_id).removeClass('active');
                         cat_id = 0; sub_cat_id = 0;
                         $('#modal-loading').hide();
                         nav_pointer();
                     });
                 }
             });
         
             $(document).on('click', '.subcategory', function () {
                 if (sub_cat_id != $(this).val()) {
                     $('#open-subcategory').click();
                     $('#modal-loading').show();
                     sub_cat_id = $(this).val();
                     $.ajax({
                         type: "get",
                         url: "http://localhost/azanwholesale/admin/pos/ajaxproducts",
                         data: {category_id: cat_id, subcategory_id: sub_cat_id, per_page: p_page != 0 ? p_page : 'n' },
                         dataType: "html",
                         success: function (data) {
                             $('#item-list').empty();
                             var newPrs = $('<div></div>');
                             newPrs.html(data);
                             newPrs.appendTo("#item-list");
                         }
                     }).done(function () {
                         p_page = 'n';
                         $('#subcategory-' + sub_cat_id).addClass('active');
                         $('#subcategory-' + osub_cat_id).removeClass('active');
                         $('#modal-loading').hide();
                     });
                 }
             });
         
             $('#next').click(function () {
                 if (p_page == 'n') {
                     p_page = 0
                 }
                 p_page = p_page + pro_limit;
                 if (tcp >= pro_limit && p_page < tcp) {
                     $('#modal-loading').show();
                     $.ajax({
                         type: "get",
                         url: "http://localhost/azanwholesale/admin/pos/ajaxproducts",
                         data: {category_id: cat_id, subcategory_id: sub_cat_id, per_page: p_page != 0 ? p_page : 'n'},
                         dataType: "html",
                         success: function (data) {
                             $('#item-list').empty();
                             var newPrs = $('<div></div>');
                             newPrs.html(data);
                             newPrs.appendTo("#item-list");
                             nav_pointer();
                         }
                     }).done(function () {
                         $('#modal-loading').hide();
                     });
                 } else {
                     p_page = p_page - pro_limit;
                 }
             });
         
             $('#previous').click(function () {
                 if (p_page == 'n') {
                     p_page = 0;
                 }
                 if (p_page != 0) {
                     $('#modal-loading').show();
                     p_page = p_page - pro_limit;
                     if (p_page == 0) {
                         p_page = 'n'
                     }
                     $.ajax({
                         type: "get",
                         url: "http://localhost/azanwholesale/admin/pos/ajaxproducts",
                         data: {category_id: cat_id, subcategory_id: sub_cat_id, per_page: p_page != 0 ? p_page : 'n'},
                         dataType: "html",
                         success: function (data) {
                             $('#item-list').empty();
                             var newPrs = $('<div></div>');
                             newPrs.html(data);
                             newPrs.appendTo("#item-list");
                             nav_pointer();
                         }
         
                     }).done(function () {
                         $('#modal-loading').hide();
                     });
                 }
             });
         
             $(document).on('change', '.paid_by', function () {
                 $('#clear-cash-notes').click();
                 $('#amount_1').val(grand_total);
                 var p_val = $(this).val(),
                     id = $(this).attr('id'),
                     pa_no = id.substr(id.length - 1);
                 $('#rpaidby').val(p_val);
                 if (p_val == 'cash' || p_val == 'other') {
                     $('.pcheque_' + pa_no).hide();
                     $('.pcc_' + pa_no).hide();
                     $('.pcash_' + pa_no).show();
                     $('#amount_' + pa_no).focus();
                 } else if (p_val == 'CC' || p_val == 'stripe' || p_val == 'ppp' || p_val == 'authorize') {
                     $('.pcheque_' + pa_no).hide();
                     $('.pcash_' + pa_no).hide();
                     $('.pcc_' + pa_no).show();
                     $('#swipe_' + pa_no).focus();
                 } else if (p_val == 'Cheque') {
                     $('.pcc_' + pa_no).hide();
                     $('.pcash_' + pa_no).hide();
                     $('.pcheque_' + pa_no).show();
                     $('#cheque_no_' + pa_no).focus();
                 } else {
                     $('.pcheque_' + pa_no).hide();
                     $('.pcc_' + pa_no).hide();
                     $('.pcash_' + pa_no).hide();
                 }
                 if (p_val == 'gift_card') {
                     $('.gc_' + pa_no).show();
                     $('.ngc_' + pa_no).hide();
                     $('#gift_card_no_' + pa_no).focus();
                 } else {
                     $('.ngc_' + pa_no).show();
                     $('.gc_' + pa_no).hide();
                     $('#gc_details_' + pa_no).html('');
                 }
             });
         
             $(document).on('click', '#submit-sale', function () {
                 if (total_paid == 0 || total_paid < grand_total) {
                     bootbox.confirm("Paid amount is less than the payable amount. Please press OK to submit the sale.", function (res) {
                         if (res == true) {
                             $('#pos_note').val(localStorage.getItem('posnote'));
                             $('#staff_note').val(localStorage.getItem('staffnote'));
                             $('#submit-sale').text('Loading...').attr('disabled', true);
                             $('#pos-sale-form').submit();
                         }
                     });
                     return false;
                 } else {
                     $('#pos_note').val(localStorage.getItem('posnote'));
                     $('#staff_note').val(localStorage.getItem('staffnote'));
                     $(this).text('Loading...').attr('disabled', true);
                     $('#pos-sale-form').submit();
                 }
             });
             $('#suspend').click(function () {
                 if (count <= 1) {
                     bootbox.alert('Please add product before suspending the sale. Thank you!');
                     return false;
                 } else {
                     $('#susModal').modal();
                 }
             });
             $('#suspend_sale').click(function () {
                 ref = $('#reference_note').val();
                 if (!ref || ref == '') {
                     bootbox.alert('Please type reference note and submit to suspend this sale');
                     return false;
                 } else {
                     suspend = $('<span></span>');
                                     suspend.html('<input type="hidden" name="suspend" value="yes" /><input type="hidden" name="suspend_note" value="' + ref + '" />');
                                     suspend.appendTo("#hidesuspend");
                     $('#total_items').val(count - 1);
                     $('#pos-sale-form').submit();
         
                 }
             });
         });
         
         $(document).ready(function () {
             $('#print_order').click(function () {
                 if (count == 1) {
                     bootbox.alert('Please add product before payment. Thank you!');
                     return false;
                 }
                                 Popup($('#order_tbl').html());
                         });
             $('#print_bill').click(function () {
                 if (count == 1) {
                     bootbox.alert('Please add product before payment. Thank you!');
                     return false;
                 }
                                 Popup($('#bill_tbl').html());
                         });
         });
         
         $(function () {
             $(".alert").effect("shake");
             setTimeout(function () {
                 $(".alert").hide('blind', {}, 500)
             }, 15000);
                     var now = new moment();
             $('#display_time').text(now.format((site.dateFormats.js_sdate).toUpperCase() + " HH:mm"));
             setInterval(function () {
                 var now = new moment();
                 $('#display_time').text(now.format((site.dateFormats.js_sdate).toUpperCase() + " HH:mm"));
             }, 1000);
                 });
             function Popup(data) {
             var mywindow = window.open('', 'sma_pos_print', 'height=500,width=300');
             mywindow.document.write('<html><head><title>Print</title>');
             mywindow.document.write('<link rel="stylesheet" href="http://localhost/azanwholesale/themes/default/admin/assets/styles/helpers/bootstrap.min.css" type="text/css" />');
             mywindow.document.write('</head><body >');
             mywindow.document.write(data);
             mywindow.document.write('</body></html>');
             mywindow.print();
             mywindow.close();
             return true;
         }
      </script>
      <script type="text/javascript" src="http://localhost/azanwholesale/themes/default/admin/assets/js/bootstrap.min.js"></script>
      <script type="text/javascript" src="http://localhost/azanwholesale/themes/default/admin/assets/js/jquery-ui.min.js"></script>
      <script type="text/javascript" src="http://localhost/azanwholesale/themes/default/admin/assets/js/perfect-scrollbar.min.js"></script>
      <script type="text/javascript" src="http://localhost/azanwholesale/themes/default/admin/assets/js/select2.min.js"></script>
      <script type="text/javascript" src="http://localhost/azanwholesale/themes/default/admin/assets/js/jquery.dataTables.min.js"></script>
      <script type="text/javascript" src="http://localhost/azanwholesale/themes/default/admin/assets/js/custom.js"></script>
      <script type="text/javascript" src="http://localhost/azanwholesale/themes/default/admin/assets/js/jquery.calculator.min.js"></script>
      <script type="text/javascript" src="http://localhost/azanwholesale/themes/default/admin/assets/js/bootstrapValidator.min.js"></script>
      <script type="text/javascript" src="http://localhost/azanwholesale/themes/default/admin/assets/pos/js/plugins.min.js"></script>
      <script type="text/javascript" src="http://localhost/azanwholesale/themes/default/admin/assets/pos/js/parse-track-data.js"></script>
      <script type="text/javascript" src="http://localhost/azanwholesale/themes/default/admin/assets/pos/js/pos.ajax.js"></script>
      <script type="text/javascript">
         $('.sortable_table tbody').sortable({
             containerSelector: 'tr'
         });
      </script>
      <script type="text/javascript" charset="UTF-8">(function ($) { "use strict"; $.fn.select2.locales['sma'] = { formatMatches: function (matches) { if (matches === 1) { return "One result is available, press enter to select it."; } return matches + "results are available, use up and down arrow keys to navigate."; }, formatNoMatches: function () { return "No matches found"; }, formatInputTooShort: function (input, min) { var n = min - input.length; return "Please type "+n+" or more characters"; }, formatInputTooLong: function (input, max) { var n = input.length - max; if(n == 1) { return "Please delete "+n+" character"; } else { return "Please delete "+n+" characters"; } }, formatSelectionTooBig: function (n) { if(n == 1) { return "You can only select "+n+" item"; } else { return "You can only select "+n+" items"; } }, formatLoadMore: function (pageNumber) { return "Loading more results..."; }, formatSearching: function () { return "Searching..."; }, formatAjaxError: function() { return "Ajax request failed"; }, }; $.extend($.fn.select2.defaults, $.fn.select2.locales['sma']); })(jQuery);</script>
      <div id="ajaxCall"><i class="fa fa-spinner fa-pulse"></i></div>
      <script type="text/javascript" src="http://localhost/azanwholesale/assets/custom/pos.js"></script>
   </body>
</html>
@endsection
