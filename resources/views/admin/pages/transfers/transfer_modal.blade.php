<div class="text-center" style="margin-bottom:20px;">
    <img src="{{ asset('admin') }}/uploads/logos/logo2.png" alt="Azan Wholesale">
</div>
<div class="well well-sm">
    <div class="row bold">
        <div class="col-xs-4">Date: {{ $result->date }} <br>Reference: {{ $result->reference_no }} </div>
        <div class="col-xs-6 pull-right text-right order_barcodes">
            <img src="http://localhost/azanholesale/admin/misc/barcode/VFIxNzM4/code128/74/0/1" alt="TR1738"
                class="bcimg">
            <img src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAF4AAABeCAYAAACq0qNuAAAACXBIWXMAAA7EAAAOxAGVKw4bAAAEPElEQVR4nO1c0ZLjIAxrdu7/fzn71JlMJmDJFti2tR5bMEQ4Rti0x3me56exHT/ZE/iraOKT0MQnoYlPQhOfhCY+CU18Epr4JDTxSWjik9DEJ6GJT0ITn4R/3o7HcbgHfUqIXu2d5wnZv9qJzsfb35vcbY9Pgtvjo7h7eNTG2yAhHiGOJelrk+k3mwez0Cue5w6Zx88m4vFoz4Ohfb7t0IW6Q1G0Sws198kjD3PfBNnNNbKJqlEixt8xWoQqpCmQRjwDxFPvizVqX6W2/wriR3iK1bMFQmL7LqTH+FHMHu0BrMqpGp7Kxfinzy0PHXky4v2I/RWQEb9r8ha5ozfJe45YBQnxqteZ8dCntqoYviM8lcjVeDR9pH0FlCD+7mFRj7P6V9hw3aEm6mWISmHGsOyxKmo1tuTjV8s6r4c/bcyzvWSWsmBR6gA1WyBG11sHqgr6vhTxbKxX53Ss8ZWLdah+mIC+gkh2cVXpzyo5ouOXSAuzOfCnzyIPwnhhZK5P30fmLZWT53nCeXWVrZndrw3UjqIyhWK5qlHF2x02WHV0HId7MbZurkj20eo/ys2g4yN7CboXRCAl3hMbmWxkVGUoa7JRbEkZqE65qvbXuH/dB3bmiErp+F24enRWxSqcq0GP1KzaQU6qM5ueihWKVB0/0+XWZ18wBxp0DrP2zNxm7RRvguwm2e5Ln177liNEvmewNMYzKkeZQ/dKTo9K2q7jrfjqyRqiY7B2ZvY9xXUFtqoa5mYBYochiNl/duj4ZcQzsfXah6kgWWOy47AxPHVzXVnf9NiOXut4srWicJKWq/kCuRfjseudl7oWPMIS4lWxnB0PDW/o/R3PmCjCxCMP66noeE+eqptkI7sqSGN8pAaqIoo9PSNtVqgceaixqv9R3R0Bej1DdU6YYUk+nvV8VTWLXRgPqWVSBiMPn8V+j15G21t7jjJrmaLjZ6+spX93qJvIuKhKelXN1eu5yjeI6bcqr18iV2O1sza7VTcZSlag7rAUAqrjV6ge9I1gc0XphZDPR39gmdln20RV0yzmvybGf5GRj5/peORzJUrkathYqorpu3NKV6T+FIe9BYa8AYjdSGyO3MO5IvVejeWBq9WK165C5cjux9MDC6r56PUQy67HThRl/pNMMQfLLpqHR+28NtTMoDgxzlSLt8Kl2nhL/M71CcdxuG8f7JpLZLy0/yTzvKazPtGUMXNDARnPQtp/knmO3tZxHu3juXpybVe22K0Gk0XMGp/FK4hnsCLOq84XV5QlnsnHK+zfEcklIShBfDSMqHI9K0LKCCWI92BHnv+Vl1bViKggL4FPElghiz+fIv9JhuTFo+NGLlutQJn/JGNssHoe9fydi/CaUIOeGFfmeGbtWKSlhf86yibJ/nc08Ulo4pPQxCehiU9CE5+EJj4JTXwSmvgkNPFJaOKT0MQnoYlPwi+lX0GQwOl0cwAAAABJRU5ErkJggg=="
                alt="http://localhost/azanholesale/admin/transfers/view/1741" class="qrimg">
        </div>
        <div class="clearfix"></div>
    </div>
    <div class="clearfix"></div>
</div>
<div class="row">
    <div class="col-xs-6">
        To:<br>
        <h3 style="margin-top:10px;">{{ ucfirst($result->warehouse->name) }}</h3>
        <p></p>
        <p>Gulshan Shopping Center Gulshan Dhaka&nbsp;</p>
        <p></p>
        <p><br></p>
    </div>
    <div class="col-xs-6">
        From:
        <h3 style="margin-top:10px;">{{ ucfirst($result->toWarehouse->name) }}</h3>
        <p></p>
        <p>DOHS Mohakhali Dhaka</p>
        <p></p>
        <p><br></p>
    </div>
</div>
<div class="table-responsive">
    <table class="table table-bordered table-hover table-striped order-table">
        <thead>
            <tr>
                <th style="text-align:center; vertical-align:middle;">No.</th>
                <th style="vertical-align:middle;">Description</th>
                <th style="text-align:center; vertical-align:middle;">Quantity</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($result->transfer_items as $item)
            <tr>
                <td style="text-align:center;">{{ $loop->iteration }}</td>
                <td style="text-align:left;">
                    @php
                    $extrastr = $result->id;
                    if (strlen($result->id) < 6) {
                        $extrastr = substr('000000', 0, floor(6 - strlen($result->id)));
                    }
                @endphp
                TRF-{{ date('Ymd', strtotime($result->date)) . '-' . $extrastr . $result->id }}
                 - {{ $item->product->name }} </td>
                <!-- td style="text-align:center; width:80px; ">12.00 1</td -->
                <td style="text-align:center; ">{{ $item->unit_quantity }} (Pcs)</td>
                </tr>
            @empty
            <tr>
                <td>No Data!!!</td>
            </tr>
            @endforelse
        </tbody>
        <tfoot>
            <tr>
                <td colspan="2" style="text-align:right; font-weight:bold;">Total Quantity (BDT)
                </td>
                <td style="text-align:right; font-weight:bold;">{{ $result->quantity }}</td>
            </tr>
        </tfoot>
    </table>
</div>
<div class="row">
    <div class="col-xs-12">
    </div>
    <div class="col-xs-4 pull-left">
        <p>Created by: {{ Auth::user()->name }} </p>
        <p>Updated by: {{ Auth::user()->name }} </p>
        <p>&nbsp;</p>
        <hr>
        <p>Stamp &amp; Signature</p>
    </div>
    <div class="col-xs-4 col-xs-offset-1 pull-right">
        <p>Received by: </p>
        <p>&nbsp;</p>
        <p>&nbsp;</p>
        <hr>
        <p>Stamp &amp; Signature</p>
    </div>
</div>
<div class="buttons">
    <div class="btn-group btn-group-justified">
        <div class="btn-group">
            <a href="http://localhost/azanholesale/admin/transfers/email/1741" data-toggle="modal"
                data-target="#myModal2" class="tip btn btn-primary" title="" data-original-title="Email">
                <i class="fa fa-envelope-o"></i>
                <span class="hidden-sm hidden-xs">Email</span>
            </a>
        </div>
        <div class="btn-group">
            <a href="http://localhost/azanholesale/admin/transfers/pdf/1741" class="tip btn btn-primary" title=""
                data-original-title="Download as PDF">
                <i class="fa fa-download"></i>
                <span class="hidden-sm hidden-xs">PDF</span>
            </a>
        </div>
        <div class="btn-group">
            <a href="http://localhost/azanholesale/admin/transfers/edit/1741" class="tip btn btn-warning sledit"
                title="" data-original-title="Edit">
                <i class="fa fa-edit"></i>
                <span class="hidden-sm hidden-xs">Edit</span>
            </a>
        </div>
        <div class="btn-group">
            <a href="#" class="tip btn btn-danger bpo" title=""
                data-content="<div style='width:120px;'><p>Are you sure?</p><a class='btn btn-danger' href='http://localhost/azanholesale/admin/transfers/delete/1741'>Yes I'm sure</a> <button class='btn bpo-close'>No</button></div>"
                data-html="true" data-placement="top" data-original-title="<b>Delete</b>">
                <i class="fa fa-trash-o"></i>
                <span class="hidden-sm hidden-xs">Delete</span>
            </a>
        </div>
    </div>
</div>
