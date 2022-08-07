<div class="box-header">
    <h2 class="blue"><i class="fa-fw fa fa-folder-open"></i>Products Purchase Report
    </h2>
    <div class="box-icon">
        <ul class="btn-tasks">
            <li class="dropdown">
                <a data-toggle="dropdown" class="dropdown-toggle" href="#">
                    <i class="icon fa fa-tasks tip" data-placement="left" title="Actions"></i>
                </a>
                <ul class="dropdown-menu pull-right tasks-menus" role="menu" aria-labelledby="dLabel">

                    <li>
                        <a href="#" data-toggle="modal" data-target="#">
                            <i class="fa fa-plus"></i> Add/Update Product Report by CSV </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.report.purchase_report_by_single_product.Excel', $product_id) }}"
                            data-action="export_excel">
                            <i class="fa fa-file-excel-o"></i> Export to
                            Excel file </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.report.purchase_report_by_single_product.Pdf', $product_id) }}"
                            data-action="export_pdf">
                            <i class="fa fa-file-pdf-o
                        "></i>
                            Download to Pdf file </a>
                    </li>
                    <li class="divider"></li>
                    <li>
                        <a href="#" id="delete" data-action="delete">
                            <i class="fa fa-trash-o"></i> Delete
                            Product Report </a>
                    </li>
                </ul>
            </li>
        </ul>
    </div>
</div>
<table class="table table-bordered table-hover table-striped reports-table">
    <thead>
        <tr>
            <th>SL</th>
            <th>Purchase ID</th>
            <th>Product</th>
            <th>Date</th>
            <th>Warehouse</th>
            <th>Purchased By</th>
            <th>Purchased To</th>
            <th>Payment Type</th>
            <th>Quantity</th>
            <th>Return Quantity</th>
            <th>Cost Price</th>
            <th>Purchase Cost</th>
            <th>Received Quantity</th>
            <th>Total</th>
        </tr>
    </thead>
    <tbody>
        @php
            $quantity = 0;
            $total_cost = 0;
            $purchase_cost = 0;
            $cost_price = 0;
            $quantity_received = 0;
            $return_quantity = 0;
        @endphp
        @forelse ($data as $item)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>
                    @if ($item->purchase_date)
                        @php
                            $extrastr = $item->id;
                            if (strlen($item->id) < 6) {
                                $extrastr = substr('000000', 0, floor(6 - strlen($item->id)));
                        } @endphp
                        PRS-{{ date('Ymd', strtotime($item->purchase_date)) . '-' . $extrastr . $item->id }}
                    @endif
                </td>
                <td>{!! $item->product ? '<strong>' . $item->product->sku . '</strong>' . '--' . ucfirst($item->product->name) : '' !!}</td>
                <td>{{ $item->purchase_date ? $item->purchase_date : '' }}</td>
                <td>{{ $item->warehouse ? ucfirst($item->warehouse->name) : '' }}</td>
                <td>{!! $item->product ? '<strong>' . $item->product->sku . '</strong>' . '--' . ucfirst($item->product->name) : '' !!}</td>
                <td>
                    {{ $item->user ? ucfirst($item->user->name) : '' }}
                </td>
                <td>
                    {{ $item->supplier ? ucfirst($item->supplier->name) : '' }}
                </td>
                <td>
                    @if ($item->payment_status == 2)
                        <span class="label label-warning">{{ 'Partial' }}</span>
                    @elseif($item->payment_status == 0)
                        <span class="label label-danger">{{ 'Due' }}</span>
                    @elseif($item->payment_status == 1)
                        <span class="label label-success">{{ 'Paid' }}</span>
                    @endif
                </td>
                <td class="text-right">
                    {{ $item->quantity_received }}
                    @php
                        $quantity_received += $item->quantity_received;
                    @endphp
                </td>
                <td class="text-right">
                    {{ $item->return_quantity }}
                    @php
                        $return_quantity += $item->return_quantity;
                    @endphp
                </td>
                <td class="text-right">
                    {{ $item->product->cost_price }}
                    @php
                        $cost_price += $item->product->cost_price;
                    @endphp
                </td>
                <td class="text-right">
                    {{ $item->purchase_cost }}
                    @php
                        $purchase_cost += $item->purchase_cost;
                    @endphp
                </td>
                <td class="text-right">
                    {{ $item->quantity }}
                    @php
                        $quantity += $item->quantity;
                    @endphp
                </td>

                <td class="text-right">
                    {{ number_format($item->total_cost, 2) }}
                    @php
                        $total_cost += $item->total_cost;
                    @endphp
                </td>
            </tr>
        @empty
            <tr>
                <th class="text-center" colspan="13">Data Not Found</th>
            </tr>
        @endforelse
    </tbody>
    <tfoot>
        <tr>
            <th colspan="8">TOTAL</th>
            <th class="text-right">{{ $return_quantity }}</th>
            <th class="text-right">{{ $quantity_received }}</th>
            <th class="text-right">{{ $cost_price }}</th>
            <th class="text-right">{{ $purchase_cost }}</th>
            <th class="text-right">{{ $quantity }}</th>
            <th class="text-right">{{ number_format($total_cost, 2) }}</th>
        </tr>
    </tfoot>
</table>
