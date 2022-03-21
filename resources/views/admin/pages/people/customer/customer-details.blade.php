<div class="row">

    <div class="clearfix"></div>
    <div class="col-xs-12">
        <div class="row">
            <div class="col-xs-12">

                <div class="table-responsive">
                    <div class="row">
                        <div class="col-md-5">
                            <p> <strong> Customer Name </strong> </p>
                            <p> <strong> Customer email </strong> </p>
                            <p> <strong> Customer phone </strong> </p>
                            <p> <strong> Customer address </strong> </p>
                        </div>
                        <div class="col-md-1">
                            <p> <strong> :</strong></p>
                            <p> <strong> :</strong></p>
                            <p> <strong> :</strong></p>
                            <p> <strong> :</strong></p>
                        </div>
                        <div class="col-md-6">
                            <p> <strong>{{ $result->name }}</strong> </p>
                            <p> <strong>{{ $result->email }}</strong> </p>
                            <p> <strong>{{ $result->phone }}</strong> </p>
                            <p><strong>{{ $result->address }}</strong> </p>
                            </tr>
                        </div>
                    </div>
                </div>
                {{-- <div class="col-xs-7">
            </div> --}}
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
