<h3><b></b></h3>
<div class="row">

    <div class="clearfix"></div>
    <div class="col-xs-12">
        <div class="row">
            <div class="col-xs-5">

                <h3 class="bold">Warehouse Quantity</h3>
                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-condensed dfTable three-columns">
                        <thead>
                            <tr>
                                <th>Warehouse Name</th>
                                <th>Quantity (Racks)</th>
                                <th>Sale Price</th>
                            </tr>
                        </thead>
                        <tbody>
                            {{-- @forelse ($result->productPrices as $item)
                                <tr>
                                    <td>{{ $item->warehouse->name }}</td>
                                    <td class="text-center"><strong>{{ $item->quantity }}</strong></td>
                                    <td class="text-center"><strong>{{ $item->price }}</strong></td>
                                </tr>
                            @empty
                                Product Price Not Found!
                            @endforelse --}}

                        </tbody>
                    </table>
                </div>
            </div>
            <div class="col-xs-7">
            </div>
        </div>
    </div>

    <div class="col-xs-12"></div>
</div>

{{-- <div class="buttons">
    <div class="btn-group btn-group-justified">
        <div class="btn-group">
            <a href="#" class="tip btn btn-primary" title="" data-original-title="Print Barcode/Label">
                <i class="fa fa-print"></i>
                <span class="hidden-sm hidden-xs">Print Barcode/Label</span>
            </a>
        </div>
        <div class="btn-group">
            <a href="#" class="tip btn btn-primary" title="" data-original-title="PDF">
                <i class="fa fa-download"></i>
                <span class="hidden-sm hidden-xs">PDF</span>
            </a>
        </div>
        <div class="btn-group">
            <a href="{{ $result->product_type == '1'? route('admin.products.edit', $result->id): route('admin.group-products.edit', $result->id) }}"
                class="tip btn btn-warning tip" title="" data-original-title="Edit Product">
                <i class="fa fa-edit"></i>
                <span class="hidden-sm hidden-xs">Edit</span>
            </a>
        </div>
        <div class="btn-group">
            <a href="#" class="tip btn btn-danger" data-original-title="Delete Product" onclick="
                var cnfrm = confirm('Are you sure you want to delete this record?');
                if(cnfrm){
                event.preventDefault();
                document.getElementById('delete-form-{{ $result->id }}').submit();
                }">
                <i class="fa fa-trash-o"></i>
                <span class="hidden-sm hidden-xs">Delete</span>
            </a>
            <form method="POST" id="delete-form-{{ $result->id }}"
                action="{{ route('admin.products.destroy', [$result->id]) }}">
                {{ csrf_field() }}
                <input type="hidden" name="_method" value="DELETE">
            </form>
        </div>
    </div>
</div> --}}
