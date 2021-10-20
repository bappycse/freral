@extends('admin.layouts.master')
@section('title')
Azan Wholesale
@endsection
@section('content')
<div class="row">
    <div class="col-lg-12">
        <div class="alert alert-success">
            <button data-dismiss="alert" class="close" type="button">×</button>
            <p>You are successfully logged in.</p>
        </div>
        <div class="alerts-con"></div>
        <div class="box" style="margin-bottom: 15px;">
            <div class="box-header">
                <h2 class="blue"><i class="fa-fw fa fa-bar-chart-o"></i>Overview Chart
                </h2>
            </div>
            <div class="box-content">
                <div class="row">
                    <div class="col-md-12">
                        <p class="introtext">Stock Overview Chart including monthly
                            sales with product tax and order tax (columns), purchases
                            (line) and current stock value by cost and price (pie). You
                            can save the graph as jpg, png and pdf.</p>

                        <div id="ov-chart" style="width:100%; height:450px;"></div>
                        <p class="text-center">You can change chart by clicking the
                            chart legend. Click any legend above to show/hide it in
                            chart.</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="row" style="margin-bottom: 15px;">
            <div class="col-lg-12">
                <div class="box">
                    <div class="box-header">
                        <h2 class="blue"><i class="fa fa-th"></i><span class="break"></span>Quick Links</h2>
                    </div>
                    <div class="box-content">
                        <div class="col-lg-1 col-md-2 col-xs-6">
                            <a class="bblue white quick-button small" href="admin/products">
                                <i class="fa fa-barcode"></i>

                                <p>Products</p>
                            </a>
                        </div>
                        <div class="col-lg-1 col-md-2 col-xs-6">
                            <a class="bdarkGreen white quick-button small" href="admin/sales">
                                <i class="fa fa-heart"></i>

                                <p>Sales</p>
                            </a>
                        </div>

                        <div class="col-lg-1 col-md-2 col-xs-6">
                            <a class="blightOrange white quick-button small" href="admin/quotes">
                                <i class="fa fa-heart-o"></i>

                                <p>Quotations</p>
                            </a>
                        </div>

                        <div class="col-lg-1 col-md-2 col-xs-6">
                            <a class="bred white quick-button small" href="admin/purchases">
                                <i class="fa fa-star"></i>

                                <p>Purchases</p>
                            </a>
                        </div>

                        <div class="col-lg-1 col-md-2 col-xs-6">
                            <a class="bpink white quick-button small" href="admin/transfers">
                                <i class="fa fa-star-o"></i>

                                <p>Transfers</p>
                            </a>
                        </div>

                        <div class="col-lg-1 col-md-2 col-xs-6">
                            <a class="bgrey white quick-button small" href="admin/customers">
                                <i class="fa fa-users"></i>

                                <p>Customers</p>
                            </a>
                        </div>

                        <div class="col-lg-1 col-md-2 col-xs-6">
                            <a class="bgrey white quick-button small" href="admin/suppliers">
                                <i class="fa fa-users"></i>

                                <p>Suppliers</p>
                            </a>
                        </div>

                        <div class="col-lg-1 col-md-2 col-xs-6">
                            <a class="blightBlue white quick-button small" href="admin/notifications">
                                <i class="fa fa-comments"></i>

                                <p>Notifications</p>
                                <!--<span class="notification green">4</span>-->
                            </a>
                        </div>

                        <div class="col-lg-1 col-md-2 col-xs-6">
                            <a class="bblue white quick-button small" href="admin/auth/users">
                                <i class="fa fa-group"></i>
                                <p>Users</p>
                            </a>
                        </div>
                        <div class="col-lg-1 col-md-2 col-xs-6">
                            <a class="bblue white quick-button small" href="admin/system_settings">
                                <i class="fa fa-cogs"></i>

                                <p>Settings</p>
                            </a>
                        </div>
                        <div class="clearfix"></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row" style="margin-bottom: 15px;">
            <div class="col-md-12">
                <div class="box">
                    <div class="box-header">
                        <h2 class="blue"><i class="fa-fw fa fa-tasks"></i> Latest Five
                        </h2>
                    </div>
                    <div class="box-content">
                        <div class="row">
                            <div class="col-md-12">

                                <ul id="dbTab" class="nav nav-tabs">
                                    <li class=""><a href="#sales">Sales</a></li>
                                    <li class=""><a href="#quotes">Quotations</a></li>
                                    <li class=""><a href="#purchases">Purchases</a></li>
                                    <li class=""><a href="#transfers">Transfers</a></li>
                                    <li class=""><a href="#customers">Customers</a></li>
                                    <li class=""><a href="#suppliers">Suppliers</a></li>
                                </ul>

                                <div class="tab-content">

                                    <div id="sales" class="tab-pane fade in">
                                        <div class="row">
                                            <div class="col-sm-12">
                                                <div class="table-responsive">
                                                    <table id="sales-tbl" cellpadding="0" cellspacing="0" border="0"
                                                        class="table table-bordered table-hover table-striped"
                                                        style="margin-bottom: 0;">
                                                        <thead>
                                                            <tr>
                                                                <th style="width:30px !important;">
                                                                    #</th>
                                                                <th>Date</th>
                                                                <th>Reference No</th>
                                                                <th>Customer</th>
                                                                <th>Status</th>
                                                                <th>Total</th>
                                                                <th>Payment Status</th>
                                                                <th>Paid</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <tr id="6456" class="invoice_link">
                                                                <td>1</td>
                                                                <td>27/09/2021 14:58
                                                                </td>
                                                                <td>SALE6009</td>
                                                                <td>Fama Collection</td>
                                                                <td>
                                                                    <div class="text-center">
                                                                        <span
                                                                            class="label label-success">Completed</span>
                                                                    </div>
                                                                </td>
                                                                <td class="text-right">
                                                                    3,500.00</td>
                                                                <td>
                                                                    <div class="text-center">
                                                                        <span class="label label-success">Paid</span>
                                                                    </div>
                                                                </td>
                                                                <td class="text-right">
                                                                    3,500.00</td>
                                                            </tr>
                                                            <tr id="6455" class="invoice_link">
                                                                <td>2</td>
                                                                <td>27/09/2021 14:34
                                                                </td>
                                                                <td>SALE6008</td>
                                                                <td>Retail Customer</td>
                                                                <td>
                                                                    <div class="text-center">
                                                                        <span
                                                                            class="label label-success">Completed</span>
                                                                    </div>
                                                                </td>
                                                                <td class="text-right">
                                                                    720.00</td>
                                                                <td>
                                                                    <div class="text-center">
                                                                        <span class="label label-success">Paid</span>
                                                                    </div>
                                                                </td>
                                                                <td class="text-right">
                                                                    720.00</td>
                                                            </tr>
                                                            <tr id="6454" class="invoice_link">
                                                                <td>3</td>
                                                                <td>27/09/2021 14:09
                                                                </td>
                                                                <td>SALE6007</td>
                                                                <td>Retail Customer</td>
                                                                <td>
                                                                    <div class="text-center">
                                                                        <span
                                                                            class="label label-success">Completed</span>
                                                                    </div>
                                                                </td>
                                                                <td class="text-right">
                                                                    12,730.00</td>
                                                                <td>
                                                                    <div class="text-center">
                                                                        <span class="label label-warning">Pending</span>
                                                                    </div>
                                                                </td>
                                                                <td class="text-right">
                                                                    0.00</td>
                                                            </tr>
                                                            <tr id="6453" class="invoice_link">
                                                                <td>4</td>
                                                                <td>27/09/2021 13:59
                                                                </td>
                                                                <td>SALE6006</td>
                                                                <td>Retail Customer</td>
                                                                <td>
                                                                    <div class="text-center">
                                                                        <span
                                                                            class="label label-success">Completed</span>
                                                                    </div>
                                                                </td>
                                                                <td class="text-right">
                                                                    1,500.00</td>
                                                                <td>
                                                                    <div class="text-center">
                                                                        <span class="label label-success">Paid</span>
                                                                    </div>
                                                                </td>
                                                                <td class="text-right">
                                                                    1,500.00</td>
                                                            </tr>
                                                            <tr id="6452" class="invoice_link">
                                                                <td>5</td>
                                                                <td>27/09/2021 13:24
                                                                </td>
                                                                <td>SALE6005</td>
                                                                <td>MD Sohel</td>
                                                                <td>
                                                                    <div class="text-center">
                                                                        <span
                                                                            class="label label-success">Completed</span>
                                                                    </div>
                                                                </td>
                                                                <td class="text-right">
                                                                    23,750.00</td>
                                                                <td>
                                                                    <div class="text-center">
                                                                        <span class="label label-danger">Due</span>
                                                                    </div>
                                                                </td>
                                                                <td class="text-right">
                                                                    0.00</td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>


                                    <div id="quotes" class="tab-pane fade">
                                        <div class="row">
                                            <div class="col-sm-12">
                                                <div class="table-responsive">
                                                    <table id="quotes-tbl" cellpadding="0" cellspacing="0" border="0"
                                                        class="table table-bordered table-hover table-striped"
                                                        style="margin-bottom: 0;">
                                                        <thead>
                                                            <tr>
                                                                <th style="width:30px !important;">
                                                                    #</th>
                                                                <th>Date</th>
                                                                <th>Reference No</th>
                                                                <th>Customer</th>
                                                                <th>Status</th>
                                                                <th>Amount</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <tr>
                                                                <td colspan="6" class="dataTables_empty">
                                                                    No data available
                                                                </td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>


                                    <div id="purchases" class="tab-pane fade in">
                                        <div class="row">
                                            <div class="col-sm-12">
                                                <div class="table-responsive">
                                                    <table id="purchases-tbl" cellpadding="0" cellspacing="0" border="0"
                                                        class="table table-bordered table-hover table-striped"
                                                        style="margin-bottom: 0;">
                                                        <thead>
                                                            <tr>
                                                                <th style="width:30px !important;">
                                                                    #</th>
                                                                <th>Date</th>
                                                                <th>Reference No</th>
                                                                <th>Supplier</th>
                                                                <th>Status</th>
                                                                <th>Amount</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <tr id="2586" class="purchase_link">
                                                                <td>1</td>
                                                                <td>27/09/2021 12:17
                                                                </td>
                                                                <td>PO2478</td>
                                                                <td>Jasim Uddin</td>
                                                                <td>
                                                                    <div class="text-center">
                                                                        <span
                                                                            class="label label-success">Received</span>
                                                                    </div>
                                                                </td>
                                                                <td class="text-right">
                                                                    50.00</td>
                                                            </tr>
                                                            <tr id="2585" class="purchase_link">
                                                                <td>2</td>
                                                                <td>26/09/2021 18:11
                                                                </td>
                                                                <td>PO2477</td>
                                                                <td>West Gate</td>
                                                                <td>
                                                                    <div class="text-center">
                                                                        <span
                                                                            class="label label-success">Received</span>
                                                                    </div>
                                                                </td>
                                                                <td class="text-right">
                                                                    1,543,020.00</td>
                                                            </tr>
                                                            <tr id="2584" class="purchase_link">
                                                                <td>3</td>
                                                                <td>26/09/2021 19:19
                                                                </td>
                                                                <td>PO2476</td>
                                                                <td>Mohinur Bangladesh
                                                                </td>
                                                                <td>
                                                                    <div class="text-center">
                                                                        <span
                                                                            class="label label-success">Received</span>
                                                                    </div>
                                                                </td>
                                                                <td class="text-right">
                                                                    249,500.00</td>
                                                            </tr>
                                                            <tr id="2583" class="purchase_link">
                                                                <td>4</td>
                                                                <td>25/09/2021 10:06
                                                                </td>
                                                                <td>PO2475</td>
                                                                <td>TM Rubel</td>
                                                                <td>
                                                                    <div class="text-center">
                                                                        <span
                                                                            class="label label-success">Received</span>
                                                                    </div>
                                                                </td>
                                                                <td class="text-right">
                                                                    4,050.00</td>
                                                            </tr>
                                                            <tr id="2582" class="purchase_link">
                                                                <td>5</td>
                                                                <td>25/09/2021 20:19
                                                                </td>
                                                                <td>PO2474</td>
                                                                <td>Jasim Uddin</td>
                                                                <td>
                                                                    <div class="text-center">
                                                                        <span
                                                                            class="label label-success">Received</span>
                                                                    </div>
                                                                </td>
                                                                <td class="text-right">
                                                                    70.00</td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>


                                    <div id="transfers" class="tab-pane fade">
                                        <div class="row">
                                            <div class="col-sm-12">
                                                <div class="table-responsive">
                                                    <table id="transfers-tbl" cellpadding="0" cellspacing="0" border="0"
                                                        class="table table-bordered table-hover table-striped"
                                                        style="margin-bottom: 0;">
                                                        <thead>
                                                            <tr>
                                                                <th style="width:30px !important;">
                                                                    #</th>
                                                                <th>Date</th>
                                                                <th>Reference No</th>
                                                                <th>From</th>
                                                                <th>To</th>
                                                                <th>Status</th>
                                                                <th>Amount</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <tr id="1741" class="transfer_link">
                                                                <td>1</td>
                                                                <td>26/09/2021 18:52
                                                                </td>
                                                                <td>TR1738</td>
                                                                <td>Eurasia Supplies
                                                                </td>
                                                                <td>Shop Eurasia
                                                                    Supplies</td>
                                                                <td>
                                                                    <div class="text-center">
                                                                        <span
                                                                            class="label label-success">Completed</span>
                                                                    </div>
                                                                </td>
                                                                <td class="text-right">
                                                                    162,710.00</td>
                                                            </tr>
                                                            <tr id="1740" class="transfer_link">
                                                                <td>2</td>
                                                                <td>26/09/2021 13:20
                                                                </td>
                                                                <td>TR1737</td>
                                                                <td>Eurasia Supplies
                                                                </td>
                                                                <td>Shop Eurasia
                                                                    Supplies</td>
                                                                <td>
                                                                    <div class="text-center">
                                                                        <span
                                                                            class="label label-success">Completed</span>
                                                                    </div>
                                                                </td>
                                                                <td class="text-right">
                                                                    1,650.00</td>
                                                            </tr>
                                                            <tr id="1739" class="transfer_link">
                                                                <td>3</td>
                                                                <td>26/09/2021 11:35
                                                                </td>
                                                                <td>TR1736</td>
                                                                <td>Eurasia Supplies
                                                                </td>
                                                                <td>Shop Eurasia
                                                                    Supplies</td>
                                                                <td>
                                                                    <div class="text-center">
                                                                        <span
                                                                            class="label label-success">Completed</span>
                                                                    </div>
                                                                </td>
                                                                <td class="text-right">
                                                                    63,930.00</td>
                                                            </tr>
                                                            <tr id="1738" class="transfer_link">
                                                                <td>4</td>
                                                                <td>25/09/2021 15:12
                                                                </td>
                                                                <td>TR1735</td>
                                                                <td>Eurasia Supplies
                                                                </td>
                                                                <td>Eurasia SKS Shop
                                                                </td>
                                                                <td>
                                                                    <div class="text-center">
                                                                        <span
                                                                            class="label label-success">Completed</span>
                                                                    </div>
                                                                </td>
                                                                <td class="text-right">
                                                                    1,202,285.00</td>
                                                            </tr>
                                                            <tr id="1737" class="transfer_link">
                                                                <td>5</td>
                                                                <td>25/09/2021 13:44
                                                                </td>
                                                                <td>TR1734</td>
                                                                <td>Eurasia Supplies
                                                                </td>
                                                                <td>Shop Eurasia
                                                                    Supplies</td>
                                                                <td>
                                                                    <div class="text-center">
                                                                        <span
                                                                            class="label label-success">Completed</span>
                                                                    </div>
                                                                </td>
                                                                <td class="text-right">
                                                                    977,635.00</td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>


                                    <div id="customers" class="tab-pane fade in">
                                        <div class="row">
                                            <div class="col-sm-12">
                                                <div class="table-responsive">
                                                    <table id="customers-tbl" cellpadding="0" cellspacing="0" border="0"
                                                        class="table table-bordered table-hover table-striped"
                                                        style="margin-bottom: 0;">
                                                        <thead>
                                                            <tr>
                                                                <th style="width:30px !important;">
                                                                    #</th>
                                                                <th>Company</th>
                                                                <th>Name</th>
                                                                <th>Email</th>
                                                                <th>Phone</th>
                                                                <th>Address</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <tr id="841" class="customer_link pointer">
                                                                <td>1</td>
                                                                <td></td>
                                                                <td>twin butterflys</td>
                                                                <td></td>
                                                                <td>01998145698</td>
                                                                <td>barisal</td>
                                                            </tr>
                                                            <tr id="840" class="customer_link pointer">
                                                                <td>2</td>
                                                                <td></td>
                                                                <td>Farhad</td>
                                                                <td></td>
                                                                <td>01615777777</td>
                                                                <td>House-287,
                                                                    Road-14,Block -C,
                                                                    Flat-2B, Bashundhara
                                                                    R/A dhaka </td>
                                                            </tr>
                                                            <tr id="839" class="customer_link pointer">
                                                                <td>3</td>
                                                                <td></td>
                                                                <td>dalim</td>
                                                                <td></td>
                                                                <td>01800000000</td>
                                                                <td>Chawakbazar</td>
                                                            </tr>
                                                            <tr id="838" class="customer_link pointer">
                                                                <td>4</td>
                                                                <td></td>
                                                                <td> Tahrina Chowdhury
                                                                    Humaira</td>
                                                                <td></td>
                                                                <td>01793696536</td>
                                                                <td>Nirshogo
                                                                    nirjhor,9,enayet
                                                                    bazar,ctg</td>
                                                            </tr>
                                                            <tr id="837" class="customer_link pointer">
                                                                <td>5</td>
                                                                <td></td>
                                                                <td>beautyworld</td>
                                                                <td></td>
                                                                <td>01800000000</td>
                                                                <td>ctg</td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>


                                    <div id="suppliers" class="tab-pane fade">
                                        <div class="row">
                                            <div class="col-sm-12">
                                                <div class="table-responsive">
                                                    <table id="suppliers-tbl" cellpadding="0" cellspacing="0" border="0"
                                                        class="table table-bordered table-hover table-striped"
                                                        style="margin-bottom: 0;">
                                                        <thead>
                                                            <tr>
                                                                <th style="width:30px !important;">
                                                                    #</th>
                                                                <th>Company</th>
                                                                <th>Name</th>
                                                                <th>Email</th>
                                                                <th>Phone</th>
                                                                <th>Address</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <tr id="833" class="supplier_link pointer">
                                                                <td>1</td>
                                                                <td></td>
                                                                <td>arfat bhaii sks</td>
                                                                <td></td>
                                                                <td>01800000000</td>
                                                                <td>dhaka</td>
                                                            </tr>
                                                            <tr id="824" class="supplier_link pointer">
                                                                <td>2</td>
                                                                <td></td>
                                                                <td>Chawakbazar</td>
                                                                <td></td>
                                                                <td>01641151742</td>
                                                                <td>Chawakbazar</td>
                                                            </tr>
                                                            <tr id="813" class="supplier_link pointer">
                                                                <td>3</td>
                                                                <td></td>
                                                                <td>Gems House </td>
                                                                <td>gemshouse@gmail.com
                                                                </td>
                                                                <td>01728745797</td>
                                                                <td>4/a noor mansion
                                                                    (gausia) new market
                                                                    , dhaka-1205</td>
                                                            </tr>
                                                            <tr id="804" class="supplier_link pointer">
                                                                <td>4</td>
                                                                <td></td>
                                                                <td>Alamin Cokbazar</td>
                                                                <td></td>
                                                                <td>01641151742</td>
                                                                <td>Chawakbazar</td>
                                                            </tr>
                                                            <tr id="767" class="supplier_link pointer">
                                                                <td>5</td>
                                                                <td></td>
                                                                <td>m/s.amdad store</td>
                                                                <td></td>
                                                                <td>01819242571</td>
                                                                <td>Chawakbazar</td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>


                                </div>


                            </div>

                        </div>

                    </div>
                </div>
            </div>

        </div>

        <script type="text/javascript">
            $(document).ready(function () {
                $('.order').click(function () {
                    window.location.href = 'admin/orders/view/' + $(
                        this).attr('id') + '#comments';
                });
                $('.invoice').click(function () {
                    window.location.href = 'admin/orders/view/' + $(
                        this).attr('id');
                });
                $('.quote').click(function () {
                    window.location.href = 'admin/quotes/view/' + $(
                        this).attr('id');
                });
            });

        </script>

        <style type="text/css" media="screen">
            .tooltip-inner {
                max-width: 500px;
            }

        </style>
        <script src="{{ asset('admin') }}/js/hc/highcharts.js"></script>
        <script type="text/javascript">
            $(function () {
                Highcharts.getOptions().colors = Highcharts.map(Highcharts
                    .getOptions().colors,
                    function (color) {
                        return {
                            radialGradient: {
                                cx: 0.5,
                                cy: 0.3,
                                r: 0.7
                            },
                            stops: [
                                [0, color],
                                [1, Highcharts.Color(color).brighten(-
                                    0.3).get('rgb')]
                            ]
                        };
                    });
                $('#ov-chart').highcharts({
                    chart: {},
                    credits: {
                        enabled: false
                    },
                    title: {
                        text: ''
                    },
                    xAxis: {
                        categories: ["Dec-2020", "Jan-2021", "Feb-2021",
                            "Mar-2021", "Apr-2021", "May-2021",
                            "Jun-2021", "Jul-2021", "Aug-2021",
                            "Sep-2021"
                        ]
                    },
                    yAxis: {
                        min: 0,
                        title: ""
                    },
                    tooltip: {
                        shared: true,
                        followPointer: true,
                        formatter: function () {
                            if (this.key) {
                                return '<div class="tooltip-inner hc-tip" style="margin-bottom:0;">' +
                                    this.key + '<br><strong>' +
                                    currencyFormat(this.y) +
                                    '</strong> (' + formatNumber(
                                        this.percentage) + '%)';
                            } else {
                                var s =
                                    '<div class="well well-sm hc-tip" style="margin-bottom:0;"><h2 style="margin-top:0;">' +
                                    this.x +
                                    '</h2><table class="table table-striped"  style="margin-bottom:0;">';
                                $.each(this.points, function () {
                                    s += '<tr><td style="color:{series.color};padding:0">' +
                                        this.series.name +
                                        ': </td><td style="color:{series.color};padding:0;text-align:right;"> <b>' +
                                        currencyFormat(this
                                            .y) +
                                        '</b></td></tr>';
                                });
                                s += '</table></div>';
                                return s;
                            }
                        },
                        useHTML: true,
                        borderWidth: 0,
                        shadow: false,
                        valueDecimals: site.settings.decimals,
                        style: {
                            fontSize: '14px',
                            padding: '0',
                            color: '#000000'
                        }
                    },
                    series: [{
                            type: 'column',
                            name: 'Sold Product Tax',
                            data: [0.0000, 0.0000, 0.0000, 0.0000,
                                0.0000, 0.0000, 0.0000, 0.0000,
                                0.0000, 0.0000
                            ]
                        },
                        {
                            type: 'column',
                            name: 'Order Tax',
                            data: [0.0000, 0.0000, 0.0000, 0.0000,
                                0.0000, 0.0000, 0.0000, 0.0000,
                                0.0000, 0.0000
                            ]
                        },
                        {
                            type: 'column',
                            name: 'Sales',
                            data: [49985.0000, 4353350.0000,
                                10506901.0000, 12496475.0000,
                                10486091.0000, 6758717.0000,
                                12110552.0000, 10238845.0000,
                                13883329.0000, 20915888.0000
                            ]
                        }, {
                            type: 'spline',
                            name: 'Purchases',
                            data: [3716484.0000, 53281936.0000,
                                33478450.0000, 17329905.0000,
                                22857807.6000, 18041743.0000,
                                33487072.0000, 14003601.0000,
                                21375450.0000, 30931766.2500
                            ],
                            marker: {
                                lineWidth: 2,
                                states: {
                                    hover: {
                                        lineWidth: 4
                                    }
                                },
                                lineColor: Highcharts.getOptions()
                                    .colors[3],
                                fillColor: 'white'
                            }
                        }, {
                            type: 'spline',
                            name: 'Purchased Product Tax',
                            data: [0.0000, 0.0000, 0.0000, 0.0000,
                                0.0000, 0.0000, 0.0000, 0.0000,
                                0.0000, 0.0000
                            ],
                            marker: {
                                lineWidth: 2,
                                states: {
                                    hover: {
                                        lineWidth: 4
                                    }
                                },
                                lineColor: Highcharts.getOptions()
                                    .colors[3],
                                fillColor: 'white'
                            }
                        }, {
                            type: 'pie',
                            name: 'Stock Value',
                            data: [
                                ['', 0],
                                ['', 0],
                                ['Stock Value by Price',
                                    1168126923.00000000
                                ],
                                ['Stock Value by Cost',
                                    90305162.50000000
                                ],
                            ],
                            center: [80, 42],
                            size: 80,
                            showInLegend: false,
                            dataLabels: {
                                enabled: false
                            }
                        }
                    ]
                });
            });

        </script>

        <script type="text/javascript">
            $(function () {
                $('#lmbschart').highcharts({
                    chart: {
                        type: 'column'
                    },
                    title: {
                        text: ''
                    },
                    credits: {
                        enabled: false
                    },
                    xAxis: {
                        type: 'category',
                        labels: {
                            rotation: -60,
                            style: {
                                fontSize: '13px'
                            }
                        }
                    },
                    yAxis: {
                        min: 0,
                        title: {
                            text: ''
                        }
                    },
                    legend: {
                        enabled: false
                    },
                    series: [{
                        name: 'Sold',
                        data: [
                            ['Nior No Transfer Matte Lipstick 18<br>(8985442145)',
                                774.0000
                            ],
                            ['Nior No Transfer Matte Lipstick 02<br>(8715654284)',
                                725.0000
                            ],
                            ['The Body Shop Vitamin C Glow Boosting Moisturising Cream 50ml<br>(5028197880477)',
                                628.0000
                            ],
                            ['The Body Shop Strawberry Lip Balm 10ml<br>(5028197551827)',
                                542.0000
                            ],
                            ['Nior No Transfer Matte Lipstick 10<br>(6584825145)',
                                461.0000
                            ],
                            ['Nior No Transfer Matte Lipstick 19<br>(1245854158)',
                                458.0000
                            ],
                            ['The Body Shop Raspberry Lip Balm 10ml<br>(5028197558338)',
                                418.0000
                            ],
                            ['Nior No Transfer Matte Lipstick 40<br>(1500122207)',
                                414.0000
                            ],
                            ['Nior No Transfer Matte Lipstick 25<br>(1248145300)',
                                409.0000
                            ],
                            ['Nature Republic Soothing & Moisture Aloe Vera 92% Soothing Gel 300ml<br>(8806173420377)',
                                409.0000
                            ],
                        ],
                        dataLabels: {
                            enabled: true,
                            rotation: -90,
                            color: '#000',
                            align: 'right',
                            y: -25,
                            style: {
                                fontSize: '12px'
                            }
                        }
                    }]
                });
            });

        </script>
        <div class="row" style="margin-bottom: 15px;">
            <div class="col-sm-6">
                <div class="box">
                    <div class="box-header">
                        <h2 class="blue"><i class="fa-fw fa fa-line-chart"></i>Best
                            Sellers (Oct-2021) </h2>
                    </div>
                    <div class="box-content">
                        <div class="row">
                            <div class="col-md-12">
                                <div id="bschart" style="width:100%; height:450px;">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6">
                <div class="box">
                    <div class="box-header">
                        <h2 class="blue"><i class="fa-fw fa fa-line-chart"></i>Best
                            Sellers (Sep-2021) </h2>
                    </div>
                    <div class="box-content">
                        <div class="row">
                            <div class="col-md-12">
                                <div id="lmbschart" style="width:100%; height:450px;">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="clearfix"></div>
    </div>
</div>
@endsection
