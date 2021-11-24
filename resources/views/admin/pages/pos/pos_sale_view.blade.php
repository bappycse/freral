@extends('admin.layouts.master')
@section('title')
Pos Sales
@endsection
@section('content')
<div class="row">
<div class="col-sm-12 col-md-12">
    <ul class="breadcrumb">
        <li><a href="#">Home</a></li>
        <li><a href="#">POS</a></li>
        <li class="active">Pos Sales</li>
        <li class="right_log hidden-xs">
            Your IP Address ::1 <span class="hidden-sm">( Last login at: 04/11/2021 15:11 )</span>
        </li>
    </ul>
</div>
</div>
<div class="box">
<div class="box-content">
    <div class="row">

        <div class="col-lg-12">
            <div class="alerts-con"></div>
            <script type="text/javascript">
               $(document).ready(function () {
                   $(document).on('click', '.sledit', function (e) {
                       if (localStorage.getItem('slitems')) {
                           e.preventDefault();
                           var href = $(this).attr('href');
                           bootbox.confirm("You will loss current sale data. Do you want to proceed?", function (result) {
                               if (result) {
                                   window.location.href = href;
                               }
                           });
                       }
                   });
               });
            </script>
            <div class="box">
               <div class="box-header">
                  <h2 class="blue"><i class="fa-fw fa fa-file"></i>Sale Number 2277</h2>
                  <div class="box-icon">
                     <ul class="btn-tasks">
                        <li class="dropdown">
                           <a data-toggle="dropdown" class="dropdown-toggle" href="#">
                           <i class="icon fa fa-tasks tip" data-placement="left" title="" data-original-title="Actions">
                           </i>
                           </a>
                           <ul class="dropdown-menu pull-right tasks-menus" role="menu" aria-labelledby="dLabel">
                              <li>
                                 <a href="http://localhost/azanwholesale/admin/sales/edit/2277" class="sledit">
                                 <i class="fa fa-edit"></i> Edit Sale                            </a>
                              </li>
                              <li>
                                 <a href="http://localhost/azanwholesale/admin/sales/payments/2277" data-target="#myModal" data-toggle="modal">
                                 <i class="fa fa-money"></i> View Payments                            </a>
                              </li>
                              <li>
                                 <a href="http://localhost/azanwholesale/admin/sales/add_payment/2277" data-target="#myModal" data-toggle="modal">
                                 <i class="fa fa-dollar"></i> Add Payment                            </a>
                              </li>
                              <li>
                                 <a href="http://localhost/azanwholesale/admin/sales/email/2277" data-target="#myModal" data-toggle="modal">
                                 <i class="fa fa-envelope-o"></i> Send Email                            </a>
                              </li>
                              <li>
                                 <a href="http://localhost/azanwholesale/admin/sales/pdf/2277">
                                 <i class="fa fa-file-pdf-o"></i> Export to PDF file                            </a>
                              </li>
                              <li>
                                 <a href="http://localhost/azanwholesale/admin/sales/add_delivery/2277" data-target="#myModal" data-toggle="modal">
                                 <i class="fa fa-truck"></i> Add Delivery                            </a>
                              </li>
                              <li>
                                 <a href="http://localhost/azanwholesale/admin/sales/return_sale/2277">
                                 <i class="fa fa-angle-double-left"></i> Return Sale                            </a>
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
                           <img src="http://localhost/azanwholesale/assets/uploads/logos/logo1.png" alt="Rasel Mahmud- Azan">
                        </div>
                        <div class="well well-sm">
                           <div class="col-xs-4 border-right">
                              <div class="col-xs-2"><i class="fa fa-3x fa-user padding010 text-muted"></i></div>
                              <div class="col-xs-10">
                                 <h2 class="">Walk in Customer </h2>
                                 0<br>0  <br>Bangladesh
                                 <p></p>
                                 Tel: 0<br>Email:                         
                              </div>
                              <div class="clearfix"></div>
                           </div>
                           <div class="col-xs-4 border-right">
                              <div class="col-xs-2"><i class="fa fa-3x fa-building padding010 text-muted"></i></div>
                              <div class="col-xs-10">
                                 <h2 class="">Rasel Mahmud- Azan</h2>
                                 New DOHS Mohakhali<br>Dhaka  Dhaka<br>
                                 <p></p>
                                 Tel: 01800000000<br>Email: nodata@gmail.com                        
                              </div>
                              <div class="clearfix"></div>
                           </div>
                           <div class="col-xs-4">
                              <div class="col-xs-2"><i class="fa fa-3x fa-building-o padding010 text-muted"></i></div>
                              <div class="col-xs-10">
                                 <h2 class="">Azan Wholesale</h2>
                                 Eurasia Supplies
                                 <p>DOHS Mohakhali Dhaka</p>
                                 <br>                        
                              </div>
                              <div class="clearfix"></div>
                           </div>
                           <div class="clearfix"></div>
                        </div>
                        <div class="clearfix"></div>
                        <div class="clearfix"></div>
                        <div class="col-xs-7 pull-right">
                           <div class="col-xs-12 text-right order_barcodes">
                              <img src="http://localhost/azanwholesale/admin/misc/barcode/U0FMRS9QT1MyMDIxLzA0LzAwNjY/code128/74/0/1" alt="SALE/POS2021/04/0066" class="bcimg">
                              <img src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAF4AAABeCAYAAACq0qNuAAAACXBIWXMAAA7EAAAOxAGVKw4bAAAEG0lEQVR4nO1c267jOAxrFvv/v5x9yqIofKEkylRmRGAeOrFll7YVStbpdd/3/Wkcxz/qCfytaOJFaOJFaOJFaOJFaOJFaOJFaOJFaOJFaOJFaOJFaOJFaOJF+Nfb8bou96DfCdFvO0iidDTuyt6u/couAm9yt3e8CO4dH8Vsh6E71Gtr9ExxJUEh3usiGGPNFgpxOegYI0S/D23HryaC7ijLDkXbIp+tc2GcEJmreSaf/QWROShQzscr5vBaH8/CyoUg5FhkqnrhSxHv8cUeuxUKK+Q+/oFHhUQIVJNfwsd7SfDu5AongEY8e/KI6kH6P7DayV4MCvEZLyqPzW+VEjlRJ168r8jV/BK3+2y1p8AriLeqHUbkmo2ratEqmoNB+ln6n8KRfDwrSTWyESVyJWORz16UCqBmsCzcTs1UOeBHiM/yqTPfPVuo3SKcfDe4iffo5FkuZfR8plwQ3x/Fzh7j1LhfrtE7VwuBuwVTIbIAVDl53/f//37/P2MMRN+P2q1sR55bQPfxiG+19B09Q324Nd/uiQ+8i3FU1SgjzNE74kT5xwxU4tEdc1rSWasQTswzRdV4d4z3BspaVbAKhNjVCDOkRa6eCE+VU1HsfKqr2e3K1bPoDRSi+1kElivvWO0QSx2MdbwH3ooz6ziMk+DW8RZ9rLRfVcdLItcd2CkAFkbzkup4NAUQzYFE1Qg6nxNyl5IyYESmlfpf15V+4ui5GmY7S/tVDmfW9sS8ZkiNXLMjxlF7SyUwqoIy3jnhyNWa3kV9tCUfv5rjrr1nnHI6/gG609F2lp2J2Edsoe1ekZ18EDm66J0qO2JlKx0J8dGduFo4bw4JiaxLXYTsspSeHMzMdrSdZ9wsWRkm3nKks6sNVuNHbsaifUaguxqvSmCpD9Z4CCInLSVXc+Lq7Bkn4sqs9kfPvUjN1fy2GSF6ExT58pZ5s1VSmqqJ+E/LF4vscO8dsTQfnw1GPh7N3Xy3z5zPN45GrqdtWO1Yc0ivrKvx5MGjL080V/QKHW9BtO6GXYXgjX4ZSPurP2YW0VN1sGvDyhV5UeIPE5g7LKOa4be/VE5Gb+S9keqoP0P9/CLb3ch/kwyxvXvZsVWUN/9vQQkdn3WrP9PxnrvVV+h4Kyz3pGy7FjvldDwyOHpThBx5a/oX6WeNbqOLKvtNsoiv9n7p6N0sU9WU8PEIWDkX79hslPDxM5yIIBGwI+bPpwjxVh2NXIDs8uiMa0r5RUgU3gqy3WerL8+oGJuhBPEjsNRDxE5WfPH5FCaeGY16CRy5L2uV2wwlfpOMqVZmC4ammk+hzG+SIYETsgPRfki7TLxCx3tyK9HxkLhBUlfTiOEVO/5PRBMvQhMvQhMvQhMvQhMvQhMvQhMvQhMvQhMvQhMvQhMvQhMvwn98pYUUrOdtxwAAAABJRU5ErkJggg==" alt="http://localhost/azanwholesale/admin/sales/view/2277" class="qrimg">                    
                           </div>
                           <div class="clearfix"></div>
                        </div>
                        <div class="col-xs-5">
                           <div class="col-xs-2"><i class="fa fa-3x fa-file-text-o padding010 text-muted"></i></div>
                           <div class="col-xs-10">
                              <h2 class="">Reference: SALE/POS2021/04/0066</h2>
                              <p style="font-weight:bold;">Date: 07/04/2021 16:04</p>
                              <p style="font-weight:bold;">Sale Status: Completed</p>
                              <p style="font-weight:bold;">Payment Status                            : Paid</p>
                              <p style="font-weight:bold;">
                                 <a href="http://localhost/azanwholesale/admin/welcome/download/" title="" class="tip" data-original-title="Attachment">
                                 <i class="fa fa-chain"></i>
                                 </a>
                              </p>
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
                                       5052449626469 - Asda Little Angels Baby Lotion 500ml                                                                                                        
                                    </td>
                                    <td style="width: 100px; text-align:center; vertical-align:middle;">1.00 1</td>
                                    <td></td>
                                    <td style="text-align:right; width:120px; padding-right:10px;">
                                       830.00                                
                                    </td>
                                    <td style="text-align:right; width:120px; padding-right:10px;">830.00</td>
                                 </tr>
                              </tbody>
                              <tfoot>
                                 <tr>
                                    <td colspan="5" style="text-align:right; font-weight:bold;">Total Amount                                (BDT)
                                    </td>
                                    <td style="text-align:right; padding-right:10px; font-weight:bold;">830.00</td>
                                 </tr>
                                 <tr>
                                    <td colspan="5" style="text-align:right; font-weight:bold;">Paid                                (BDT)
                                    </td>
                                    <td style="text-align:right; font-weight:bold;">830.00</td>
                                 </tr>
                                 <tr>
                                    <td colspan="5" style="text-align:right; font-weight:bold;">Balance                                (BDT)
                                    </td>
                                    <td style="text-align:right; font-weight:bold;">0.00</td>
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
                                 <p>Date: 07/04/2021 16:04</p>
                              </div>
                           </div>
                        </div>
                        <div class="row">
                           <div class="col-xs-12">
                              <div class="table-responsive">
                                 <table class="table table-bordered table-striped table-condensed print-table">
                                    <thead>
                                       <tr>
                                          <th>Date</th>
                                          <th>Payment Reference</th>
                                          <th>Paid by</th>
                                          <th>Amount</th>
                                          <th>Created by</th>
                                          <th>Type</th>
                                       </tr>
                                    </thead>
                                    <tbody>
                                       <tr>
                                          <td>07/04/2021 16:04</td>
                                          <td>IPAY2021/04/1923</td>
                                          <td>Cash</td>
                                          <td>830.00</td>
                                          <td>Jasim Uddin</td>
                                          <td>Received</td>
                                       </tr>
                                    </tbody>
                                 </table>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
                  <div class="buttons">
                     <div class="btn-group btn-group-justified">
                        <div class="btn-group">
                           <a href="http://localhost/azanwholesale/admin/sales/payments/2277" data-toggle="modal" data-target="#myModal" class="tip btn btn-primary tip" title="" data-original-title="View Payments">
                           <i class="fa fa-money"></i> <span class="hidden-sm hidden-xs">View Payments</span>
                           </a>
                        </div>
                        <div class="btn-group">
                           <a href="http://localhost/azanwholesale/admin/sales/add_payment/2277" data-toggle="modal" data-target="#myModal" class="tip btn btn-primary tip" title="" data-original-title="Add Payment">
                           <i class="fa fa-money"></i> <span class="hidden-sm hidden-xs">Add Payment</span>
                           </a>
                        </div>
                        <div class="btn-group">
                           <a href="http://localhost/azanwholesale/admin/sales/email/2277" data-toggle="modal" data-target="#myModal" class="tip btn btn-primary tip" title="" data-original-title="Email">
                           <i class="fa fa-envelope-o"></i> <span class="hidden-sm hidden-xs">Email</span>
                           </a>
                        </div>
                        <div class="btn-group">
                           <a href="http://localhost/azanwholesale/admin/sales/pdf/2277" class="tip btn btn-primary" title="" data-original-title="Download as PDF">
                           <i class="fa fa-download"></i> <span class="hidden-sm hidden-xs">PDF</span>
                           </a>
                        </div>
                        <div class="btn-group">
                           <a href="http://localhost/azanwholesale/admin/sales/add_delivery/2277" data-toggle="modal" data-target="#myModal" class="tip btn btn-primary tip" title="" data-original-title="Add Delivery">
                           <i class="fa fa-truck"></i> <span class="hidden-sm hidden-xs">Add Delivery</span>
                           </a>
                        </div>
                        <div class="btn-group">
                           <a href="http://localhost/azanwholesale/admin/sales/edit/2277" class="tip btn btn-warning tip sledit" title="" data-original-title="Edit">
                           <i class="fa fa-edit"></i> <span class="hidden-sm hidden-xs">Edit</span>
                           </a>
                        </div>
                        <div class="btn-group">
                           <a href="#" class="tip btn btn-danger bpo" title="" data-content="<div style='width:150px;'><p>Are you sure?</p><a class='btn btn-danger' href='http://localhost/azanwholesale/admin/sales/delete/2277'>Yes I'm sure</a> <button class='btn bpo-close'>No</button></div>" data-html="true" data-placement="top" data-original-title="<b>Delete Sale</b>"><i class="fa fa-trash-o"></i>
                           <span class="hidden-sm hidden-xs">Delete</span>
                           </a>
                        </div>
                        <!--<div class="btn-group"><a href="http://localhost/azanwholesale/admin/sales/excel/2277" class="tip btn btn-primary"  title="Download as Excel"><i class="fa fa-download"></i> Excel</a></div>-->
                     </div>
                  </div>
               </div>
            </div>
            <div class="clearfix"></div>
         </div>
         

    </div>
</div>
</div>
@endsection
