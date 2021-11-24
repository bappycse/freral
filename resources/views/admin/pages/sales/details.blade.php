@extends('admin.layouts.master')
@section('title')
    View Sale Details
@endsection
@section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="#">Home</a></li>
                <li class="active">Sales</li>
                <li>View</li>
                <li class="right_log hidden-xs">
                    Your IP Address ::1 <span class="hidden-sm">( Last login at: 04/11/2021 15:11 )</span>
                </li>
            </ul>
        </div>
    </div>
    <div class="box">
        <div class="box-header">
            <h2 class="blue"><i class="fa-fw fa fa-file"></i>Sale Number 6457</h2>
            <div class="box-icon">
                <ul class="btn-tasks">
                    <li class="dropdown">
                        <a data-toggle="dropdown" class="dropdown-toggle" href="#">
                            <i class="icon fa fa-tasks tip" data-placement="left" title="" data-original-title="Actions">
                            </i>
                        </a>
                        <ul class="dropdown-menu pull-right tasks-menus" role="menu" aria-labelledby="dLabel">
                            <li>
                                <a href="http://localhost/azanholesale/admin/sales/edit/6457" class="sledit">
                                    <i class="fa fa-edit"></i> Edit Sale </a>
                            </li>
                            <li>
                                <a href="http://localhost/azanholesale/admin/sales/payments/6457" data-target="#myModal"
                                    data-toggle="modal">
                                    <i class="fa fa-money"></i> View Payments </a>
                            </li>
                            <li>
                                <a href="http://localhost/azanholesale/admin/sales/add_payment/6457" data-target="#myModal"
                                    data-toggle="modal">
                                    <i class="fa fa-dollar"></i> Add Payment </a>
                            </li>
                            <li>
                                <a href="http://localhost/azanholesale/admin/sales/email/6457" data-target="#myModal"
                                    data-toggle="modal">
                                    <i class="fa fa-envelope-o"></i> Send Email </a>
                            </li>
                            <li>
                                <a href="http://localhost/azanholesale/admin/sales/pdf/6457">
                                    <i class="fa fa-file-pdf-o"></i> Export to PDF file </a>
                            </li>
                            <li>
                                <a href="http://localhost/azanholesale/admin/sales/add_delivery/6457" data-target="#myModal"
                                    data-toggle="modal">
                                    <i class="fa fa-truck"></i> Add Delivery </a>
                            </li>
                            <li>
                                <a href="http://localhost/azanholesale/admin/sales/return_sale/6457">
                                    <i class="fa fa-angle-double-left"></i> Return Sale </a>
                            </li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
        <div class="box-content">
            <div class="row">
                <div class="col-lg-12">
                    <div class="print-only col-xs-12">
                        <img src="http://localhost/azanholesale/assets/uploads/logos/Eurasia-supplies.png"
                            alt="Rasel Mahmud- ES">
                    </div>
                    <div class="well well-sm">

                        <div class="col-xs-4 border-right">

                            <div class="col-xs-2"><i class="fa fa-3x fa-user padding010 text-muted"></i></div>
                            <div class="col-xs-10">
                                <h2 class="">Carnesia</h2>

                                DOHS Mohakhali<br>Dhaka 1206 Dhaka<br>Bangladesh<p></p>Tel: 01700000000<br>Email:
                                carnesia@gmail.com
                            </div>
                            <div class="clearfix"></div>
                        </div>

                        <div class="col-xs-4 border-right">

                            <div class="col-xs-2"><i class="fa fa-3x fa-building padding010 text-muted"></i></div>
                            <div class="col-xs-10">
                                <h2 class="">Rasel Mahmud- ES</h2>

                                New DOHS Mohakhali<br>Dhaka Dhaka<br>
                                <p></p>Tel: 01800000000<br>Email: nodata@gmail.com
                            </div>
                            <div class="clearfix"></div>

                        </div>

                        <div class="col-xs-4">
                            <div class="col-xs-2"><i class="fa fa-3x fa-building-o padding010 text-muted"></i></div>
                            <div class="col-xs-10">
                                <h2 class="">Azan Wholesale</h2>
                                Eurasia SKS Shop
                                <p>Mohakhali,Dhaka,Bangladesh.</p><br>
                            </div>
                            <div class="clearfix"></div>
                        </div>
                        <div class="col-xs-4">
                            <div class="col-xs-2"><i class="fa fa-3x fa-building-o padding010 text-muted"></i></div>
                            <div class="col-xs-10">
                                <h2 class="">{{ $order_details }}</h2>
                                Eurasia SKS Shop
                                <p>Mohakhali,Dhaka,Bangladesh.</p><br>
                            </div>
                            <div class="clearfix"></div>
                        </div>
                        <div class="clearfix"></div>
                    </div>
                    <div class="clearfix"></div>
                    <div class="clearfix"></div>
                    <div class="col-xs-7 pull-right">
                        <div class="col-xs-12 text-right order_barcodes">
                            <img src="http://localhost/azanholesale/admin/misc/barcode/U0FMRTYwMTA/code128/74/0/1"
                                alt="SALE6010" class="bcimg">
                            <img src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAF4AAABeCAYAAACq0qNuAAAACXBIWXMAAA7EAAAOxAGVKw4bAAADfElEQVR4nO2d23LDIAxE407+/5fdp86QTLF12WVFovPWBAtMYS2EcI7zPM9Hs5wfdQO+le54Ec/xj+M4KJX8p2bvdSEUb2bTel/e8h7e769HvIjueBHP+yI4MlM4Ik0s6URw2fFR3fVqKorRnlXvLW1g9ENLjQiT1LBGMFoKruzNvhs/v2s/sh+WavyVFHwbLTUitvFqmLYUlBzx53lCPJ6ZHZT9DCU7/htYKjVWdpcRC+W9GkuA7a48oiyalhoR23g13mury5Wp41lTEmWXGW9B2/ijpUbE5YhfNV2zO0czO7PvvJFKRj9sNeK9C58KC6UZW3X8JyFdQFlCtZXtZ3jpePa03CUsvEKeWmpEHGMKX3YUMvNSVnPn+WT3dKUa72ksKllpxurB0lIjAjriUQseywZ0dIRmUwdRMyOVV+MNz2YajQope8uyPLGWGhHmWI1qSqJCyRbJyvjv3namND6iv153LNoOdqp1dhespUZEasRHRhXTX46k8HnLeLiSsWmsBrWKnTUEZbMK3ra11IignYFS7V7tQmoBhfRqrHXe4bk+4lmh8nZaakSYw8LskG8mUhm1ibyXVFiY4dVU1mDLmamRjtV8ANt4NdUWa9a6/j6/XEC9M0vqv6vMYpPt1Xjj7t40wOw/taVGhDsszJ6+rB2iag/59NZf5sQ0ot6RFW6jtw0zWmpEmEd8ZiPbMvI+7eDBHaEFFPpAgUWmMh4FMlMB4R09Hi01MkILqJ2nuWpR5VpAeUFNQ089LG+K7RG11IiQpvAx7bHXFdl7hb0aa9eNbLY8zq5vqRFR5iUS6pQ/1kM0FBbOgJIpxOY1i8zWYkuNCOhb+GbXoCOYyIUeQ2IsNsto/IhKIph1vdNSI6Lkye7Z95WTVr2YTnZXv2HUMyR65isSsm6pESH7xYQrUBvW0fNN3pkT6beSJ7uz9pA2s+2Y0VIjorRXU70ujySmU/gyDUKdzrZcy9gcR9JSI2LpLyawMn5RCbArpU864mdvyZt97i3DuBZFS42IktFJdji3Ql5QyY4fQZxF8qYmWneUMnLVUiNimwUUahcsgjd8PWI6blkFz3mk7GEEdOjYSkuNiJIjPiMR3pAyKnR8Vy6UV8NabCDCwoxQMOvI50hLjYgSv5gQgdm2FfddQuORUqaOwYz0+2oK8vK+mmYdPeJFdMeL6I4X8QvDu05QvWiblQAAAABJRU5ErkJggg=="
                                alt="http://localhost/azanholesale/admin/sales/view/6457" class="qrimg">
                        </div>
                        <div class="clearfix"></div>
                    </div>

                    <div class="col-xs-5">
                        <div class="col-xs-2"><i class="fa fa-3x fa-file-text-o padding010 text-muted"></i></div>
                        <div class="col-xs-10">
                            <h2 class="">Reference: SALE6010</h2>

                            <p style="font-weight:bold;">Date: 17/11/2021 09:53</p>

                            <p style="font-weight:bold;">Sale Status: Completed</p>

                            <p style="font-weight:bold;">Payment Status : Pending</p>
                            <p style="font-weight:bold;">
                                <a href="http://localhost/azanholesale/admin/welcome/download/" title=""
                                    class="tip" data-original-title="Attachment">
                                    <i class="fa fa-chain"></i>
                                </a>
                            </p>
                            <p>Due Date: 10/12/2021</p>
                            <p>&nbsp;</p>
                        </div>
                        <div class="clearfix"></div>
                    </div>

                    <div class="clearfix"></div>

                    <div class="table-responsive">
                        <table class="table table-bordered table-hover table-striped print-table order-table">

                            <thead>

                                <tr>
                                    <th>No.</th>
                                    <th>Description (Code)</th>
                                    <th>Quantity</th>
                                    <th style="text-align:center; vertical-align:middle;">Serial No</th>
                                    <th style="padding-right:20px;">Unit Price</th>
                                    <th style="padding-right:20px;">Subtotal</th>
                                </tr>

                            </thead>

                            <tbody>

                                <tr>
                                    <td style="text-align:center; width:40px; vertical-align:middle;">1</td>
                                    <td style="vertical-align:middle;">
                                        5028197868529 - The Body Shop Vitamin E Hydrating Toenr 250ml </td>
                                    <td style="width: 100px; text-align:center; vertical-align:middle;">1.00 1</td>
                                    <td></td>
                                    <td style="text-align:right; width:120px; padding-right:10px;">
                                        997.50 </td>
                                    <td style="text-align:right; width:120px; padding-right:10px;">997.50</td>
                                </tr>
                                <tr>
                                    <td style="text-align:center; width:40px; vertical-align:middle;">2</td>
                                    <td style="vertical-align:middle;">
                                        5028197868529 - The Body Shop Vitamin E Hydrating Toenr 250ml </td>
                                    <td style="width: 100px; text-align:center; vertical-align:middle;">1.00 1</td>
                                    <td></td>
                                    <td style="text-align:right; width:120px; padding-right:10px;">
                                        997.50 </td>
                                    <td style="text-align:right; width:120px; padding-right:10px;">997.50</td>
                                </tr>
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="5" style="text-align:right; padding-right:10px;">Total (BDT)
                                    </td>
                                    <td style="text-align:right; padding-right:10px;">1,995.00</td>
                                </tr>


                                <tr>
                                    <td colspan="5" style="text-align:right; padding-right:10px;;">Order Discount (BDT)</td>
                                    <td style="text-align:right; padding-right:10px;"><small>(23)</small> 23.00</td>
                                </tr>
                                <tr>
                                    <td colspan="5" style="text-align:right; padding-right:10px;">Order Tax (BDT)</td>
                                    <td style="text-align:right; padding-right:10px;">394.40</td>
                                </tr>
                                <tr>
                                    <td colspan="5" style="text-align:right; padding-right:10px;;">Shipping (BDT)</td>
                                    <td style="text-align:right; padding-right:10px;">23.00</td>
                                </tr>
                                <tr>
                                    <td colspan="5" style="text-align:right; font-weight:bold;">Total Amount (BDT)
                                    </td>
                                    <td style="text-align:right; padding-right:10px; font-weight:bold;">2,389.40</td>
                                </tr>
                                <tr>
                                    <td colspan="5" style="text-align:right; font-weight:bold;">Paid (BDT)
                                    </td>
                                    <td style="text-align:right; font-weight:bold;">0.00</td>
                                </tr>
                                <tr>
                                    <td colspan="5" style="text-align:right; font-weight:bold;">Balance (BDT)
                                    </td>
                                    <td style="text-align:right; font-weight:bold;">2,389.40</td>
                                </tr>

                            </tfoot>
                        </table>
                    </div>

                    <div class="row">
                        <div class="col-xs-6">

                        </div>

                        <div class="col-xs-6">
                            <div class="well well-sm">
                                <p>Created by: Jasim Uddin </p>
                                <p>Date: 17/11/2021 09:53</p>
                            </div>
                        </div>
                    </div>

                    <div id="payment_buttons" class="row text-center padding10 no-print">

                        <div class="col-xs-6 text-center">
                            <form action="https://www.paypal.com/cgi-bin/webscr" method="post">
                                <input type="hidden" name="cmd" value="_xclick">
                                <input type="hidden" name="business" value="mypaypal@paypal.com">
                                <input type="hidden" name="item_name" value="SALE6010">
                                <input type="hidden" name="item_number" value="6457">
                                <input type="hidden" name="image_url"
                                    value="http://localhost/azanholesale/assets/uploads/logos/logo2.png">
                                <input type="hidden" name="amount" value="2389.4">
                                <input type="hidden" name="no_shipping" value="1">
                                <input type="hidden" name="no_note" value="1">
                                <input type="hidden" name="currency_code" value="BDT">
                                <input type="hidden" name="bn" value="FC-BuyNow">
                                <input type="hidden" name="rm" value="2">
                                <input type="hidden" name="return"
                                    value="http://localhost/azanholesale/admin/sales/view/6457">
                                <input type="hidden" name="cancel_return"
                                    value="http://localhost/azanholesale/admin/sales/view/6457">
                                <input type="hidden" name="notify_url"
                                    value="http://localhost/azanholesale/admin/payments/paypalipn">
                                <input type="hidden" name="custom" value="SALE6010__2389.4__0">
                                <button type="submit" name="submit" class="btn btn-primary btn-lg btn-block"><i
                                        class="fa fa-money"></i> Pay by Paypal</button>
                            </form>
                        </div>


                        <div class="col-xs-6 text-center">
                            <form action="https://www.moneybookers.com/app/payment.pl" method="post">
                                <input type="hidden" name="pay_to_email" value="testaccount2@moneybookers.com">
                                <input type="hidden" name="status_url"
                                    value="http://localhost/azanholesale/admin/payments/skrillipn">
                                <input type="hidden" name="cancel_url"
                                    value="http://localhost/azanholesale/admin/sales/view/6457">
                                <input type="hidden" name="return_url"
                                    value="http://localhost/azanholesale/admin/sales/view/6457">
                                <input type="hidden" name="language" value="EN">
                                <input type="hidden" name="ondemand_note" value="SALE6010">
                                <input type="hidden" name="merchant_fields" value="item_name,item_number">
                                <input type="hidden" name="item_name" value="SALE6010">
                                <input type="hidden" name="item_number" value="6457">
                                <input type="hidden" name="amount" value="2389.4">
                                <input type="hidden" name="currency" value="BDT">
                                <input type="hidden" name="detail1_description" value="SALE6010">
                                <input type="hidden" name="detail1_text"
                                    value="Payment for the sale invoice SALE6010: 2389.4000(+ fee: 0) = 2,389.40">
                                <input type="hidden" name="logo_url"
                                    value="http://localhost/azanholesale/assets/uploads/logos/logo2.png">
                                <button type="submit" name="submit" class="btn btn-primary btn-lg btn-block"><i
                                        class="fa fa-money"></i> Pay by Skrill</button>
                            </form>
                        </div>
                        <div class="clearfix"></div>
                    </div>
                </div>
            </div>
            <div class="buttons">
                <div class="btn-group btn-group-justified">
                    <div class="btn-group">
                        <a href="http://localhost/azanholesale/admin/sales/payments/6457" data-toggle="modal"
                            data-target="#myModal" class="tip btn btn-primary tip" title=""
                            data-original-title="View Payments">
                            <i class="fa fa-money"></i> <span class="hidden-sm hidden-xs">View Payments</span>
                        </a>
                    </div>
                    <div class="btn-group">
                        <a href="http://localhost/azanholesale/admin/sales/add_payment/6457" data-toggle="modal"
                            data-target="#myModal" class="tip btn btn-primary tip" title=""
                            data-original-title="Add Payment">
                            <i class="fa fa-money"></i> <span class="hidden-sm hidden-xs">Add Payment</span>
                        </a>
                    </div>
                    <div class="btn-group">
                        <a href="http://localhost/azanholesale/admin/sales/email/6457" data-toggle="modal"
                            data-target="#myModal" class="tip btn btn-primary tip" title="" data-original-title="Email">
                            <i class="fa fa-envelope-o"></i> <span class="hidden-sm hidden-xs">Email</span>
                        </a>
                    </div>
                    <div class="btn-group">
                        <a href="http://localhost/azanholesale/admin/sales/pdf/6457" class="tip btn btn-primary" title=""
                            data-original-title="Download as PDF">
                            <i class="fa fa-download"></i> <span class="hidden-sm hidden-xs">PDF</span>
                        </a>
                    </div>
                    <div class="btn-group">
                        <a href="http://localhost/azanholesale/admin/sales/add_delivery/6457" data-toggle="modal"
                            data-target="#myModal" class="tip btn btn-primary tip" title=""
                            data-original-title="Add Delivery">
                            <i class="fa fa-truck"></i> <span class="hidden-sm hidden-xs">Add Delivery</span>
                        </a>
                    </div>
                    <div class="btn-group">
                        <a href="http://localhost/azanholesale/admin/sales/edit/6457"
                            class="tip btn btn-warning tip sledit" title="" data-original-title="Edit">
                            <i class="fa fa-edit"></i> <span class="hidden-sm hidden-xs">Edit</span>
                        </a>
                    </div>
                    <div class="btn-group">
                        <a href="#" class="tip btn btn-danger bpo" title=""
                            data-content="<div style='width:150px;'><p>Are you sure?</p><a class='btn btn-danger' href='http://localhost/azanholesale/admin/sales/delete/6457'>Yes I'm sure</a> <button class='btn bpo-close'>No</button></div>"
                            data-html="true" data-placement="top" data-original-title="<b>Delete Sale</b>"><i
                                class="fa fa-trash-o"></i>
                            <span class="hidden-sm hidden-xs">Delete</span>
                        </a>
                    </div>
                    <!--<div class="btn-group"><a href="http://localhost/azanholesale/admin/sales/excel/6457" class="tip btn btn-primary"  title="Download as Excel"><i class="fa fa-download"></i> Excel</a></div>-->
                </div>
            </div>
        </div>
    </div>
@endsection
