
    <h3><b>{{ $result->name }}</b></h3>
    <div class="row">
        <div class="col-xs-5">
            <img id="pr-image" src="" alt="Product-Image"
                class="img-responsive img-thumbnail">

            <div id="multiimages" class="padding10">
                <div class="clearfix"></div>
            </div>
        </div>
        <div class="col-xs-7">
            <div class="table-responsive">
                <table class="table table-borderless table-striped dfTable table-right-left">
                    <tbody>
                        <tr>
                            <td colspan="2" style="background-color:#FFF;"></td>
                        </tr>
                        <tr>
                            <td style="width:30%;">Barcode &amp; QRcode</td>
                            <td style="width:70%;">
                                <img src="" alt=" 5028197880484" class="bcimg">
                                <img src="" class="qrimg">
                            </td>
                        </tr>
                        <tr>
                            <td>Type</td>
                            <td>Standard</td>
                        </tr>
                        <tr>
                            <td>Name</td>
                            <td>{{ $result->name }}</td>
                        </tr>
                        <tr>
                            <td>SKU</td>
                            <td>{{ $result->sku }}</td>
                        </tr>
                        <tr>
                            <td>Brand</td>
                            <td>{{ $result->brand ? $result->brand->brand_name : '' }}</td>
                        </tr>
                        <tr>
                            <td>Categories</td>
                            <td>
                                @forelse ($result->categories as $item)
                                @if ($item->parent)
                                {{ $item->parent->name }},
                                @endif
                                @empty
                                    Category Not Found!
                                @endforelse
                            </td>
                        </tr>
                        <tr>
                            <td> Sub Categories</td>
                            <td>
                                @forelse ($result->categories as $item)
                                {{ $item->name }},
                                @empty
                                    Category Not Found!
                                @endforelse
                               
                            </td>
                        </tr>
                        
                        <tr>
                            <td>Unit</td>
                            <td>{{ $result->unit->name }}</td>
                        </tr>
                        <tr>
                            <td>Cost</td>
                            <td>{{ $result->cost_price }}</td>
                        </tr>
                        <tr>
                            <td>Tax Rate</td>
                            <td>{{ $result->tax_rate }}</td>
                        </tr>
                        {{-- <tr>
                            <td>Tax Method</td>
                            <td>Exclusive</td>
                        </tr> --}}

                    </tbody>
                </table>
            </div>
        </div>
        <div class="clearfix"></div>
        <div class="col-xs-12">
            <div class="row">
                <div class="col-xs-5">

                    <h3 class="bold">Warehouse Quantity</h3>
                    <div class="table-responsive">
                        <table
                            class="table table-bordered table-striped table-condensed dfTable three-columns">
                            <thead>
                                <tr>
                                    <th>Warehouse Name</th>
                                    <th>Quantity (Racks)</th>
                                    <th>Sale Price</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($result->productPrices as $item)
                                <tr>
                                    <td>{{ $item->warehouse->name }}</td>
                                    <td class="text-center"><strong>{{ $item->quantity }}</strong></td>
                                    <td class="text-center"><strong>{{ $item->price }}</strong></td>
                                </tr>
                                @empty
                                    Product Price Not Found!
                                @endforelse
                                
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="col-xs-7">
                </div>
            </div>
        </div>

        <div class="col-xs-12">

        </div>
    </div>
    
   