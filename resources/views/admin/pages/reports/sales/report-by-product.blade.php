<div class="box-header">
    <h2 class="blue"><i class="fa-fw fa fa-folder-open"></i>Single Product Sale Report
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
                        <a href="{{ route('admin.report.report_by_product_excel', $product_id) }}"
                            data-action="export_excel">
                            <i class="fa fa-file-excel-o"></i> Export to
                            Excel file </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.report.report_by_product_pdf', $product_id) }}"
                            data-action="export_pdf">
                            <i class="fa fa-file-pdf-o
                            "></i> Download to Pdf file </a>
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
    <input type="hidden" name="product_id" value="{{ $product_id }}">
    <thead>
        <tr>
            <th>SL</th>
            <th>Order Id</th>
            <th>Name & SKU</th>
            <th>Customer Name</th>
            <th>Brand</th>
            <th>Cost Price</th>
            <th>Sale Price</th>
            <th>Quantity</th>
            <th>Total</th>
        </tr>
    </thead>
    @php
        $total_quantity = 0;
        $total_price = 0;
    @endphp
    <tbody>
        @foreach ($data as $item)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>
                    @php
                        $extrastr = $item->id;
                        if (strlen($item->id) < 6) {
                            $extrastr = substr('000000', 0, floor(6 - strlen($item->id)));
                    } @endphp
                    ORD-{{ date('Ymd', strtotime($item->order_date)) . '-' . $extrastr . $item->id }}
                </td>
                <td>{{ $item->product_sku }}--{{ $item->product_name }}</td>
                <td>{{ $item->order->name }}</td>
                <td>{{ $item->product->brand ? $item->product->brand->brand_name : '' }}</td>
                </td>
                <td class="text-right">{{ $item->product->cost_price }}</td>
                <td class="text-right">{{ $item->price }}</td>
                <td class="text-right">{{ $item->quantity }}</td>
                <td class="text-right">
                    {{ number_format($item->price * $item->quantity, 2) }}</td>
            </tr>

            @php
                $total_quantity += $item->quantity;
                $total_price += $item->quantity * $item->price;
            @endphp
        @endforeach
    </tbody>
    <tfoot>
        <tr>
            <th colspan="7" class="text-right">Total:</th>
            <th class="text-right">{{ $total_quantity }}</th>
            <th class="text-right">{{ number_format($total_price, 2) }}</th>
        </tr>
    </tfoot>
</table>
