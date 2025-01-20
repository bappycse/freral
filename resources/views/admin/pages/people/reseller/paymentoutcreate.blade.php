@extends('admin.layouts.master')
@section('title')
    Reseller Payment List
@endsection
@section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="#">Home</a></li>
                <li><a href="#">Resellers</a></li>
                <li class="active">Payment Out List</li>
                <li class="right_log hidden-xs">
                    Your IP Address ::1 <span class="hidden-sm">( Last login at: 04/11/2021 15:11 )</span>
                </li>
            </ul>
        </div>
    </div>
    <div class="box">
        <div class="box-header">
            <h2 class="blue"><i class="fa-fw fa fa-folder-open"></i>Create Payment out
            </h2>

            <div class="box-icon">
                <ul class="btn-tasks">
                    <li class="dropdown">
                        <a href="#" class="toggle_up tip" title="" data-original-title="Hide Form">
                            <i class="icon fa fa-toggle-up"></i>
                        </a>
                    </li>
                    <li class="dropdown">
                        <a href="#" class="toggle_down tip" title="" data-original-title="Show Form">
                            <i class="icon fa fa-toggle-down"></i>
                        </a>
                    </li>
                </ul>
            </div>

        </div>
        <div class="box-content">
            <div class="row">
                <div class="col-lg-12">
                    <form action="{{ route('admin.reseller.paymentout_store', $reseller_id) }}" method="POST"
                        enctype="multipart/form-data">
                        @csrf

                        <div class="row">
                            <div class="col-md-6">
                                <h2>Payment Out Details</h2>
                                <div class="md-form mb-6">
                                    <label for="name">Transaction Id/Track Id <span
                                            class="text-danger">*</span></label>\
                                    <input type="hidden" name="reseller_id" id="reseller_id" value="{{ $reseller_id }}">
                                    <input type="text" name="payment_number" id="payment_number"
                                        class="form-control validate" placeholder="Transaction Id/Track Id" required>
                                    @error('payment_number')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="md-form mb-6">
                                    <label for="email">date</label>
                                    <input type="date" name="date" id="date" class="form-control validate"
                                        placeholder="Date" value="{{ date('Y-m-d') }}">
                                    <span id="date_error"></span>
                                    @error('date')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- <div class="md-form mb-6">
                                    <label for="phone">Amount</label>
                                    <input type="text" name="amount" id="amount" class="form-control validate"
                                        value="" placeholder="Amount" required>
                                    <span id="amount_error"></span>
                                    @error('amount')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                    @enderror
                                </div> --}}

                                <div class="md-form mb-6">
                                    <label for="phone">Amount</label>
                                    <input type="text" name="amount" id="amount" class="form-control validate"
                                        value="" placeholder="Amount" required>
                                    <span id="amount_error"></span>
                                    @error('amount')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                    @enderror
                                </div>

                            </div>
                            <div class="col-md-6">
                                <h2>Payment Details</h2>
                                <div class="md-form mb-4">
                                    <label for="address">Payment By</label>
                                    <input type="text" name="payment_by" id="payment_by" Class="form-control validate"
                                        placeholder="" value="{{ $reseller_payment_info->payment_method ?: '' }}" required
                                        readonly>
                                    @error('payment_by')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="md-form mb-4">
                                    <label for="district_id">Payment info</label>
                                    <textarea style="display:none;" name="payment_info" id="payment_info" Class="form-control validate" required>
                                             @if ($reseller_payment_info->payment_method == 'bank_transfer')
Bank Name: {{ $reseller_payment_info->bank_name }}<br>
                                                Account Name: {{ $reseller_payment_info->account_holder_name }}<br>
                                                Account Number: {{ $reseller_payment_info->account_number }}<br>
                                                Branch: {{ $reseller_payment_info->branch_name }}<br>
@elseif(
    $reseller_payment_info->payment_method == 'bkash' ||
        $reseller_payment_info->payment_method == 'rocket' ||
        $reseller_payment_info->payment_method == 'nagad')
Mobile Number: {{ $reseller_payment_info->mobile_number }}
@else
No Data Found
@endif

									</textarea>
                                    <br />
                                    @if ($reseller_payment_info->payment_method == 'bank_transfer')
                                        Bank Name: {{ $reseller_payment_info->bank_name }}<br>
                                        Account Name: {{ $reseller_payment_info->account_holder_name }}<br>
                                        Account Number: {{ $reseller_payment_info->account_number }}<br>
                                        Branch: {{ $reseller_payment_info->branch_name }}<br>
                                    @elseif(
                                        $reseller_payment_info->payment_method == 'bkash' ||
                                            $reseller_payment_info->payment_method == 'rocket' ||
                                            $reseller_payment_info->payment_method == 'nagad')
                                        Mobile Number: {{ $reseller_payment_info->mobile_number }}
                                    @else
                                        No Data Found
                                    @endif
                                    @error('store_phone')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                    @enderror
                                </div>

                            </div>
                        </div>
                        <div class="box-content">
                            <div class="row">
                                <div class="col-lg-12">
                                    <p class="introtext">Please customize the report below</p>



                                    <div id="form">

                                        <input type="hidden" name="customer_id" id="customer_id"
                                            value="{{ $reseller_id }}">
                                        <div class="row">
                                            <div class="col-sm-3">
                                                <div class="form-group">
                                                    <label for="start_date">Start Date</label>
                                                    <input type="date" id="start_date" class="form-control">
                                                </div>
                                            </div>
                                            <div class="col-sm-3">
                                                <div class="form-group">
                                                    <label for="end_date">End Date</label>
                                                    <input type="date" id="end_date" class="form-control"
                                                        value="{{ date('Y-m-d') }}">
                                                </div>
                                            </div>
                                            <div class="col-sm-3">
                                                <label for="">&nbsp;</label>
                                                <div class="controls">
                                                    <button type="button" id="submitFilter"
                                                        class="btn btn-primary btn-block">Filter</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>


                                    <div class="clearfix"></div>

                                    <div class="table-responsive">

                                        <table
                                            class="table table-bordered table-hover table-striped table-condensed reports-table reports-table "
                                            id="salesReportTable">
                                            <thead>
                                                <tr role="row">
                                                    <th>
                                                        <input type="checkbox" id="select-all" />
                                                    </th>
                                                    <th>Date</th>
                                                    <th>Order ID</th>
                                                    <th>Warehouse</th>
                                                    <th>Quantity</th>
                                                    <th>Grand Total</th>
                                                    <th>Paid</th>
                                                    <th>Due</th>
                                                    <th>Payment Status</th>
                                                    <th>Profit</th>
                                                </tr>
                                            </thead>
                                            @php
                                                $grand_qty = 0;
                                                $total = 0;
                                                $total_paid = 0;
                                                $total_due = 0;
                                                $total_profit = 0;
                                            @endphp

                                            <tbody>

                                                @forelse ($reseller_sales as $item)
                                                    @if ($item->order_status != 0)
                                                        <tr>

                                                            <td class="text-center">
                                                                <input type="checkbox" class="row-checkbox"
                                                                    name="order_check_box[{{ $item->id }}]" />
                                                            </td>
                                                            <td class="text-center"
                                                                onClick="saleDetails({{ $item->id }})"
                                                                data-toggle="modal" data-target="#modalDetails">
                                                                {{ $item->order_date }}</td>
                                                            <td class="text-center" class="text-center"
                                                                onClick="saleDetails({{ $item->id }})"
                                                                data-toggle="modal" data-target="#modalDetails">
                                                                @php
                                                                    $extrastr = $item->id;
                                                                    if (strlen($item->id) < 6) {
                                                                        $extrastr = substr(
                                                                            '000000',
                                                                            0,
                                                                            floor(6 - strlen($item->id)),
                                                                        );
                                                                } @endphp
                                                                ORD-{{ date('Ymd', strtotime($item->order_date)) . '-' . $extrastr . $item->id }}
                                                                <input type="hidden"
                                                                    name="order_id[{{ $item->id }}]"
                                                                    value="{{ $item->id }}">
                                                            </td>

                                                            <td class="text-center" class="text-center"
                                                                onClick="saleDetails({{ $item->id }})"
                                                                data-toggle="modal" data-target="#modalDetails">
                                                                {{ ucfirst($item->warehouse->name) }}
                                                            </td>
                                                            <td class="text-right" class="text-center"
                                                                onClick="saleDetails({{ $item->id }})"
                                                                data-toggle="modal" data-target="#modalDetails">
                                                                @php
                                                                    $grand_qty += $item->total_qty;
                                                                @endphp
                                                                <strong>{{ $item->total_qty }}</strong>
                                                            </td>
                                                            <td class="text-right" class="text-center"
                                                                onClick="saleDetails({{ $item->id }})"
                                                                data-toggle="modal" data-target="#modalDetails">
                                                                @php
                                                                    $total += $item->grand_total;
                                                                @endphp
                                                                <strong>{{ $item->grand_total }}</strong>
                                                            </td>
                                                            <td class="text-right" class="text-center"
                                                                onClick="saleDetails({{ $item->id }})"
                                                                data-toggle="modal" data-target="#modalDetails">
                                                                @php
                                                                    $total_paid += $item->paid;
                                                                @endphp
                                                                <strong>{{ $item->paid }}</strong>
                                                            </td>
                                                            <td class="text-right" class="text-center"
                                                                onClick="saleDetails({{ $item->id }})"
                                                                data-toggle="modal" data-target="#modalDetails">
                                                                @php
                                                                    $total_due += $item->due;
                                                                @endphp
                                                                <strong>{{ $item->due }}</strong>
                                                            </td>
                                                            <td class="text-center" class="text-center"
                                                                onClick="saleDetails({{ $item->id }})"
                                                                data-toggle="modal" data-target="#modalDetails">
                                                                <div class="text-center">

                                                                    @if ($item->payment_status == 2)
                                                                        <span class="label label-warning">
                                                                            {{ 'Partial' }}</span>
                                                                    @elseif($item->payment_status == 0)
                                                                        <span class="label label-danger">
                                                                            {{ 'Due' }}</span>
                                                                    @elseif($item->payment_status == 1)
                                                                        <span class="label label-success">
                                                                            {{ 'Paid' }}</span>
                                                                    @endif

                                                                </div>
                                                            </td>
                                                            <td class="text-right" class="text-center">
                                                                @php
                                                                    $total_profit +=
                                                                        $item->customer_sub_total - $item->sub_total;
                                                                @endphp
                                                                {{ $item->customer_sub_total - $item->sub_total }}
                                                                <input type="hidden" name="profit[{{ $item->id }}]"
                                                                    value="{{ $item->customer_sub_total - $item->sub_total }}">
                                                            </td>

                                                        </tr>
                                                    @endif
                                                @empty
                                                    <tr>
                                                        <td colspan="11" class="text-center">No Data Found</td>
                                                    </tr>
                                                @endforelse

                                            </tbody>
                                            <tfoot class="">
                                                <tr class="active">
                                                    <th colspan="4" class="text-right">Total :</th>
                                                    <th class="text-right">{{ number_format($grand_qty, 2) }}
                                                    </th>
                                                    <th class="text-right">{{ number_format($total, 2) }}
                                                    </th>
                                                    <th class="text-right">{{ number_format($total_paid, 2) }}
                                                    </th>
                                                    <th class="text-right">{{ number_format($total_due, 2) }}</th>
                                                    <th></th>

                                                    <th class="text-right">{{ number_format($total_profit, 2) }}</th>

                                                </tr>
                                            </tfoot>
                                        </table>


                                    </div>

                                </div>
                            </div>
                        </div>



                        <div class="modal-footer">
                            <button class="btn btn-primary">Add Payment Out</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
@push('scripts')
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!-- WITHOUT FILTER DATA CHECKBOX -->
    <script>
        function updateTotalAmount() {
            let totalAmount = 0;

            document.querySelectorAll('.row-checkbox:checked').forEach(function(checkedBox) {

                let row = checkedBox.closest('tr');
                let profitCell = row.querySelectorAll('td')[9];

                if (profitCell) {
                    totalAmount += parseFloat(profitCell.textContent) || 0;
                }
            });

            document.getElementById('amount').value = totalAmount.toFixed(2);
        }

        // Event listener for the "select all" checkbox
        document.getElementById('select-all').addEventListener('change', function() {
            let checkboxes = document.querySelectorAll('.row-checkbox');
            checkboxes.forEach(function(checkbox) {
                checkbox.checked = document.getElementById('select-all').checked;
            });

            updateTotalAmount();
        });

        // Event listeners for individual checkboxes to update the total amount
        document.querySelectorAll('.row-checkbox').forEach(function(checkbox) {
            checkbox.addEventListener('change', function() {
                updateTotalAmount();
            });
        });
    </script>


    <script>
        function editResellerModal(resellerId) {
            // console.log(customerId);
            $.ajax({
                    url: '{{ URL::route('admin.resellers.edit', 'resellerId') }}',
                    type: 'GET',
                    data: {
                        id: resellerId
                    },

                })

                .done(function(data) {

                    $("#UpdateResellerFormModal").html(data.html);
                    // console.log(data);

                })
                .fail(function(jqXHR, ajaxOptions, thrownError) {
                    alert("server not responding....");
                })

        }

        function showResellerModal(resellerId) {
            $.ajax({
                    url: '{{ URL::route('admin.resellers.show', 'resellerId') }}',
                    type: 'GET',
                    data: {
                        id: resellerId,

                    },

                })

                .done(function(data) {

                    $("#reseller_details_content").html(data.html);
                    // console.log(data);

                })
                .fail(function(jqXHR, ajaxOptions, thrownError) {
                    alert("server not responding....");
                })
        }

        $(document).ready(function() {
            var table = $('#example').DataTable({
                responsive: true
            });

        });


        function getArea() {
            var district_id = $('#district_id').val();
            // console.log(district_id);
            $.ajax({
                type: "get",
                url: "{{ route('admin.people.getArea') }}",
                data: {
                    district_id
                },
                dataType: "json",
                success: function(response) {
                    // console.log(response.area);
                    var ht = `<select class="form-control" name="area_id" required>`;
                    $.each(response.area, function(key, value) {
                        ht += `<option value="${value.id}">${value.name}</option>`;
                        //console.log(value);
                    });
                    ht += '</select>';
                    //$('#ar').hide();
                    //$('#area').html(ht);
                    $('#ar').html(ht);

                }
            });
        }

        function getAreaEdit() {
            var district_id = $('#edit_district_id').val();
            // console.log(district_id_modal);
            $.ajax({
                type: "get",
                url: "{{ route('admin.people.getArea') }}",
                data: {
                    district_id
                },
                dataType: "json",
                success: function(response) {
                    // console.log(response.area);
                    var ht = '<select class="form-control" name="area_id" id="edit_area_id" required>' +
                        '<option value="">Selecet Area</option>';
                    $.each(response.area, function(key, value) {
                        ht += `<option value="${value.id}">${value.name}</option>`;
                        // console.log(value);
                    });
                    ht += '</select>';
                    $('#ar_modal').hide();
                    $('#area_modal').html(ht);

                }
            });
        }

        $("#email").keyup(function() {
            var email = $(this).val();

            $.ajax({
                type: "POST",
                url: "{{ route('admin.check.reseller_email') }}",
                data: {
                    table_name: 'resellers',
                    colum_name: 'email',
                    colum_value: email
                },
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="_token"]').attr('content')
                },
                success: function(res) {
                    // console.log(res);
                    if (res == 0) {
                        $("#email_error").html(' ');
                    } else {
                        $("#email_error").html('<b style="color:red;">' + 'It has already been used!' +
                            '</b><br/>');
                    }

                }
            });

        });

        $("#phone").keyup(function() {
            var phone = $(this).val();

            $.ajax({
                type: "POST",
                url: "{{ route('admin.check.reseller_email') }}",
                data: {
                    table_name: 'resellers',
                    colum_name: 'phone',
                    colum_value: phone
                },
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="_token"]').attr('content')
                },
                success: function(res) {
                    // console.log(res);
                    if (res == 0) {
                        $("#phone_error").html(' ');
                    } else {
                        $("#phone_error").html('<b style="color:red;">' + 'It has already been used!' +
                            '</b><br/>');
                    }

                }
            });

        });

        function getResellerID(resellerID) {
            // console.log(resellerID);
            $('#deactive_reseller_id').val(resellerID);
            $('#active_reseller_id').val(resellerID);
        }
    </script>

    <!-- FILTER DATA CHECKBOX -->
    <script>
        var salesData = @json($reseller_sales);
        console.log('Sales Data:', salesData);
    </script>

    {{-- <script>
        $('#submitFilter').on('click', function() {
            var startDate = new Date($('#start_date').val());
            var endDate = new Date($('#end_date').val());

            if (!startDate || !endDate) {
                alert("Please select both start and end dates.");
                return;
            }

            // Filter sales data based on date range
            var filteredSales = salesData.filter(function(sale) {
                var saleDate = new Date(sale.created_at);
                return saleDate >= startDate && saleDate <= endDate;
            });

            // If no sales are found in the date range
            if (filteredSales.length === 0) {
                $("#reportResult").html('<p>No sales found for the selected date range.</p>');
                $('#salesReportTable tbody').empty(); // Clear previous rows
                $('#salesReportTable tfoot').html(''); // Clear the footer
                return;
            }

            var html = '';
            var grand_qty = 0,
                total = 0,
                total_paid = 0,
                total_due = 0,
                total_profit = 0;

            // Generate the filtered rows and accumulate totals
            filteredSales.forEach(function(sale) {
                if (sale.order_status !== 0) { // Handle conditional logic for order status
                    html += `<tr>
            <td class="text-center"><input type="checkbox" class="row-checkbox" /></td>
            <td class="text-center">${new Date(sale.created_at).toLocaleDateString()}</td>
            <td class="text-center">ORD-${new Date(sale.created_at).toLocaleDateString().replace(/\//g, '')}-${sale.id}</td>
            <td class="text-center">${sale.warehouse ? sale.warehouse.name : 'N/A'}</td>
            <td class="text-right">${sale.total_qty}</td>
            <td class="text-right">${sale.grand_total}</td>
            <td class="text-right">${sale.paid}</td>
            <td class="text-right">${sale.due}</td>
            <td class="text-center">
                <span class="label ${sale.payment_status === 2 ? 'label-warning' : sale.payment_status === 1 ? 'label-success' : 'label-danger'}">
                    ${sale.payment_status === 2 ? 'Partial' : sale.payment_status === 1 ? 'Paid' : 'Due'}
                </span>
            </td>
            <td class="text-right">${(sale.customer_sub_total - sale.sub_total).toFixed(2)}</td>
        </tr>`;

                    // Accumulate totals
                    grand_qty += sale.total_qty;
                    total += sale.grand_total;
                    total_paid += sale.paid;
                    total_due += sale.due;
                    total_profit += (sale.customer_sub_total - sale.sub_total);
                }
            });

            // Append the generated rows to the table
            $('#salesReportTable tbody').html(html);

            // Update totals in the footer
            $('#salesReportTable tfoot').html(`
        <tr class="active">
            <th colspan="4" class="text-right">Total:</th>
            <th class="text-right">${grand_qty.toFixed(2)}</th>
            <th class="text-right">${total.toFixed(2)}</th>
            <th class="text-right">${total_paid.toFixed(2)}</th>
            <th class="text-right">${total_due.toFixed(2)}</th>
            <th></th>
            <th class="text-right">${total_profit.toFixed(2)}</th>
        </tr>
        `);

            // If no sales meet the order status condition
            if (html === '') {
                $('#salesReportTable tbody').html(
                    '<tr><td colspan="10" class="text-center">No sales found for the selected filters.</td></tr>'
                );
                $('#salesReportTable tfoot').html('');
            }

            // Call updateTotalAmount after new data is populated to update the total amount
            updateTotalAmount();
        });
    </script> --}}


    <script>
        // Initialize salesData for filtered data after clicking "Filter"
        var filteredSales = [];

        function updateTotalAmount() {
            let totalAmount = 0;

            // Only consider checkboxes that are checked after filtering
            document.querySelectorAll('.row-checkbox:checked').forEach(function(checkedBox) {
                let row = checkedBox.closest('tr');
                let profitCell = row.querySelectorAll('td')[9];

                if (profitCell) {
                    totalAmount += parseFloat(profitCell.textContent) || 0;
                }
            });

            document.getElementById('amount').value = totalAmount.toFixed(2);
        }

        // Event listener for the "select all" checkbox
        document.getElementById('select-all').addEventListener('change', function() {
            let checkboxes = document.querySelectorAll('.row-checkbox');
            checkboxes.forEach(function(checkbox) {
                checkbox.checked = document.getElementById('select-all').checked;
            });

            updateTotalAmount();
        });


        document.querySelectorAll('.row-checkbox').forEach(function(checkbox) {
            checkbox.addEventListener('change', function() {
                updateTotalAmount();
            });
        });

        $('#submitFilter').on('click', function() {
            var startDate = new Date($('#start_date').val());
            var endDate = new Date($('#end_date').val());

            if (!startDate || !endDate) {
                alert("Please select both start and end dates.");
                return;
            }

            // Filter sales data based on date range
            filteredSales = salesData.filter(function(sale) {
                var saleDate = new Date(sale.created_at);
                return saleDate >= startDate && saleDate <= endDate;
            });

            // If no sales are found in the date range
            if (filteredSales.length === 0) {
                $("#reportResult").html('<p>No sales found for the selected date range.</p>');
                $('#salesReportTable tbody').empty(); // Clear previous rows
                $('#salesReportTable tfoot').html(''); // Clear the footer
                return;
            }

            var html = '';
            var grand_qty = 0,
                total = 0,
                total_paid = 0,
                total_due = 0,
                total_profit = 0;

            // Generate the filtered rows and accumulate totals
            filteredSales.forEach(function(sale) {
                if (sale.order_status !== 0) {
                    html += `<tr>
                <td class="text-center"><input type="checkbox" name="order_check_box_{{ $item->id }}" class="row-checkbox" /></td>
                <td class="text-center">${new Date(sale.created_at).toLocaleDateString()}</td>
                <td class="text-center">ORD-${new Date(sale.created_at).toLocaleDateString().replace(/\//g, '')}-${sale.id}</td>
                <td class="text-center">${sale.warehouse ? sale.warehouse.name : 'N/A'}</td>
                <td class="text-right">${sale.total_qty}</td>
                <td class="text-right">${sale.grand_total}</td>
                <td class="text-right">${sale.paid}</td>
                <td class="text-right">${sale.due}</td>
                <td class="text-center">
                    <span class="label ${sale.payment_status === 2 ? 'label-warning' : sale.payment_status === 1 ? 'label-success' : 'label-danger'}">
                        ${sale.payment_status === 2 ? 'Partial' : sale.payment_status === 1 ? 'Paid' : 'Due'}
                    </span>
                </td>
                <td class="text-right">${(sale.customer_sub_total - sale.sub_total).toFixed(2)}</td>
                </tr>`;

                    // Accumulate totals
                    grand_qty += sale.total_qty;
                    total += sale.grand_total;
                    total_paid += sale.paid;
                    total_due += sale.due;
                    total_profit += (sale.customer_sub_total - sale.sub_total);
                }
            });

            // Append the generated rows to the table
            $('#salesReportTable tbody').html(html);

            // Update totals in the footer
            $('#salesReportTable tfoot').html(`
                <tr class="active">
                    <th colspan="4" class="text-right">Total:</th>
                    <th class="text-right">${grand_qty.toFixed(2)}</th>
                    <th class="text-right">${total.toFixed(2)}</th>
                    <th class="text-right">${total_paid.toFixed(2)}</th>
                    <th class="text-right">${total_due.toFixed(2)}</th>
                    <th></th>
                    <th class="text-right">${total_profit.toFixed(2)}</th>
                </tr>
            `);

            // Re-initialize checkboxes for filtered rows and bind events
            document.querySelectorAll('.row-checkbox').forEach(function(checkbox) {
                checkbox.addEventListener('change', function() {
                    updateTotalAmount();
                });
            });

            // Reset the "select all" checkbox state
            document.getElementById('select-all').checked = false;
            updateTotalAmount();
        });
    </script>
@endpush
