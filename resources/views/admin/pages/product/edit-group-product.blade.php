@extends('admin.layouts.master')

@section('title')
    Update Products
@endsection
@push('styles')
    {{-- <link href="image.css" rel="stylesheet" type="text/css" /> --}}
    <!-- CSS -->
    <link href="{{ asset('admin') }}/smart_wizard/smart_wizard_all.min.css" rel="stylesheet" type="text/css" />
    <style>
        /* product details scroll style */
        .descripDiv {
            max-height: 690px;
            overflow-y: auto;
        }

        /* image preview style */
        input[type="file"] {
            display: block;
        }

        .imageThumb {
            max-height: 75px;
            max-width: 75px;
            border: 2px solid;
            padding: 1px;
            cursor: pointer;
        }

        .pip {
            display: inline-block;
            margin: 10px 10px 0 0;
        }

        .remove {
            display: block;
            background: #444;
            border: 1px solid black;
            color: white;
            text-align: center;
            cursor: pointer;
        }

        .remove:hover {
            background: white;
            color: black;
        }
    </style>
    <script src="{{ asset('admin') }}/smart_wizard/jquery.min.js"></script>
@endpush
@section('content')
    <div class="box-header">
        <h2 class="blue"><i class="fa-fw fa fa-plus"></i>Update Group Product</h2>
        <div class="box-icon">
        </div>

    </div>
    <div id="smartwizard" style="width: 70%; margin:0px auto;">
        <ul class="nav">
            <li>
                <a class="nav-link" href="#step-1">
                    Product Information
                </a>
            </li>

            <li>
                <a class="nav-link" href="#step-2">
                    Group Products Information
                </a>
            </li>
            <li>
                <a class="nav-link" href="#step-3">
                    Group products Price & Quantity
                </a>
            </li>
            <li>
                <a class="nav-link" href="#step-4">
                    Product Additional Information
                </a>
            </li>
        </ul>

        <div class="tab-content" style="height: 690px">
            <div id="step-1" class="tab-pane" role="tabpanel">
                <form action="">
                    {{-- @csrf --}}
                    <input type="hidden" name="step" value="step_1">
                    <div class="row">
                        <div class="col-md-6">
                            <label for="product_type">Product Type</label>
                            <select class="form-control" name="product_type" id="product_type" required>
                                <option value="2">Group</option>
                            </select>
                            <label for="name">Product Name </label>
                            <input class="form-control" type="text" name="name" id="name"
                                value="{{ $product->name }}" required>
                            <span id="name_error"></span>

                            <label for="sku">SKU </label>
                            <input class="form-control" type="text" name="sku" id="sku"
                                value="{{ $product->sku }}" required>
                            <span id="sku_error"></span>

                            <label for="slug">Slug </label>
                            <input class="form-control" type="text" name="slug" id="slug"
                                value="{{ $product->slug }}" required>
                            <span id="slug_error"></span>

                            {{-- <label for="product_size">Product Size </label>
                            <select class="form-control" name="product_size_id" id="product_size">
                                <option value="" disabled> -----Select One----- </option>
                                @forelse ($sizes as $size)
                                    <option value="{{ $size->id }}"
                                        {{ $product->product_size_id == $size->id ? 'selected' : '' }}>{{ $size->name }}
                                    </option>
                                @empty
                                @endforelse
                            </select> --}}

                            {{-- <label for="product_color">Product Color</label>
                            <select class="form-control" name="product_color_id" id="product_color">
                                <option value="" disabled> -----Select One----- </option>
                                @forelse ($colors as $color)
                                    <option value="{{ $color->id }}"
                                        {{ $product->product_color_id == $color->id ? 'selected' : '' }}>
                                        {{ $color->name }}
                                    </option>

                                @empty
                                @endforelse
                            </select> --}}

                            <label for="top_selling">Top Selling</label>
                            <select class="form-control" name="top_selling" id="top_selling" required>
                                <option value="0" {{ $product->top_selling == '0' ? 'selected' : '' }}>No</option>
                                <option value="1" {{ $product->top_selling == '1' ? 'selected' : '' }}>Yes</option>
                            </select>
                            <label for="stock_aleart">Stock aleart</label>
                            <input class="form-control set_null" type="number" min="1"
                                value="{{ $product->stock_aleart }}" name="stock_aleart" id="stock_aleart" required>
                        </div>

                        <div class="col-md-6">

                            <label for="category_id">Category</label>
                            <select class="form-control" name="category_id[]" multiple="" id="category_id" required>
                                @if (!empty($product->categories))
                                    @forelse ($product->categories as $item)
                                        <option value="{{ $item->id }}" selected>{{ $item->name }}</option>
                                    @empty
                                    @endforelse
                                @endif

                                @forelse($catgories as $category)
                                    <option value="{{ $category->id }}"> <strong>
                                            {{ Str::upper($category->name) }}</strong></option>

                                    {{-- <optgroup label="Sub For {{ Str::upper($category->name) }}"> --}}

                                    @forelse($category->subcategories as $subcategory)
                                        <option value="{{ $subcategory->id }}">&#10145; {{ $subcategory->name }}
                                        </option>
                                        @forelse($subcategory->subcategories as $subsubcategory)
                                            <option value="{{ $subsubcategory->id }}">&#10145; &#10145;
                                                {{ $subsubcategory->name }}
                                            </option>
                                        @empty
                                        @endforelse
                                    @empty
                                    @endforelse
                                    {{-- </optgroup> --}}

                                @empty
                                @endforelse
                            </select>
                            <span id="category_id_error"></span>

                            <div class="text-right">
                                {{-- @forelse ($product->categories as $item)
                                    <span class="row_status label label-info">{{ $item->name }}</span>
                                @empty
                                    <span class="row_status label label-danger">Category Not Found!</span>
                                @endforelse --}}
                            </div>


                            <label for="brand">Brand</label>
                            <select class="form-control select" name="brand_id" id="brand" required>
                                <option value="" disabled> -----Select Brand----- </option>
                                @forelse ($brands as $brand)
                                    <option value="{{ $brand->id }}"
                                        {{ @$product->brand_id == $brand->id ? 'selected' : '' }}>
                                        {{ $brand->brand_name }}
                                    </option>
                                @empty
                                @endforelse
                            </select>
                            {{-- <div class="text-right">
                                <span class="row_status label label-info">{{ $product->brand->brand_name }}</span>
                            </div> --}}
                            <span id="brand_error"></span>

                            <label for="shipping_type">Shipping Type</label>
                            <select class="form-control" name="shipping_type" id="shipping_type" required>
                                <option value="flat rate" {{ $product->shipping_type == 'flat rate' ? 'selected' : '' }}>
                                    flat rate</option>
                                <option value="free shipping"
                                    {{ $product->shipping_type == 'free shipping' ? 'selected' : '' }}>free shipping
                                </option>
                                <option value="no free shipping"
                                    {{ $product->shipping_type == 'no free shipping' ? 'selected' : '' }}>no free
                                    shipping
                                </option>
                            </select>
                            <label for="flat_rate_value">Flat Rate Value</label>
                            <input class="form-control" type="number" min="1" name="flat_rate_value"
                                id="flat_rate_value" value="{{ $product->flat_rate_value }}"
                                placeholder="(if shipping type is flat rate)">

                            <label for="product_availability">Product Availability</label>
                            <select class="form-control" name="product_availability_id" id="product_availability"
                                required>
                                @forelse ($product_availability as $iten)
                                    <option value="{{ $iten->id }}"
                                        {{ $product->product_availability_id == $iten->id ? 'selected' : '' }}>
                                        {{ $iten->title }}</option>
                                @empty
                                @endforelse
                            </select>
                            <span id="product_availability_error"></span>

                            <label for="stock_avilability">Stock Avilability</label>
                            <select class="form-control" name="stock_avilability" id="stock_avilability" required>
                                <option value="1" {{ $product->stock_avilability == '1' ? 'selected' : '' }}>Yes
                                </option>
                                <option value="0" {{ $product->stock_avilability == '0' ? 'selected' : '' }}>No
                                </option>
                            </select>
                            <label for="manufacture_country">Manufacture Country</label>
                            <select class="form-control" name="manufacture_country_id" id="manufacture_country" required>
                                <option value="" class="form-control">Select Country</option>
                                @forelse ($m_countries as $m_country)
                                    <option value="{{ $m_country->id }}"
                                        {{ $product->manufacture_country_id == $m_country->id ? 'selected' : '' }}>
                                        {{ $m_country->name }}</option>
                                @empty
                                @endforelse
                            </select>
                        </div>
                    </div>
                </form>
            </div>

            <div id="step-2" class="tab-pane" role="tabpanel" style="height: 867px;overflow:auto;">
                <form action="">
                    {{-- @csrf --}}
                    <input type="hidden" name="step" value="step_2">
                    <div class="row">
                        <div class="col-md-12" >
                            <table id="example" class="table table-bordered table-hover table-striped reports-table">
                                <thead>
                                    <tr>
                                        <th>Sl</th>
                                        <th>SKU</th>
                                        <th>
                                            Name
                                            {{-- <input type="text" name="product_id" id="keyword"
                                                onKeyup="getProductList()" class="form-control"
                                                placeholder="Search products by SKU or Name"> --}}
                                        </th>
                                        <th>Color</th>
                                        <th>Size</th>
                                        <th>Brand</th>
                                    </tr>
                                </thead>
                                <tbody id="single_products">
                                    @forelse ($singleProducts as $item)
                                        <tr>
                                            <td>

                                                @php $ii = 0; @endphp

                                                @forelse ($product->groupProducts as $groupItem)
                                                    @if ($groupItem->product_id == $item->id)
                                                        @php $ii = 1; @endphp
                                                    @endif
                                                @empty
                                                @endforelse

                                                @if ($ii == 1)
                                                    <input type="checkbox" name="product_id[]" id="product"
                                                        value="{{ $item->id }}" checked>
                                                @else
                                                    <input type="checkbox" name="product_id[]" id="product"
                                                        value="{{ $item->id }}">
                                                @endif


                                            </td>

                                            <td>{{ $item->sku }}</td>
                                            <td>{{ $item->name }}</td>
                                            <td>{{ ucfirst($item->productColor ? $item->productColor->name : '') }}</td>
                                            <td>{{ ucfirst($item->productSize ? $item->productSize->name : '') }}</td>
                                            <td>{{ $item->brand ? $item->brand->brand_name : '' }}</td>
                                        </tr>

                                    @empty
                                        <span>Data not Fund!</span>
                                    @endforelse

                                </tbody>
                            </table>
                        </div>
                    </div>
                </form>
            </div>

            <div id="step-3" class="tab-pane" role="tabpanel">
                <form action="" enctype="multipart/form-data">
                    {{-- @csrf --}}
                    <input type="hidden" name="step" value="step_3">
                    @forelse ($warehouses as $item)
                        @if ($item->id == 1)
                            <div class="row">
                            @else
                                <div class="row" style="display: none">
                        @endif
                        <div class="col-md-6">

                            <div class="row">
                                <div class="col-md-6">
                                    <label for="warehouse_{{ $item->id }}">Warehouse</label>
                                    <select class="form-control" name="warehouse_id[]"
                                        id="warehouse_{{ $item->id }}" required>
                                        {{-- @forelse ($warehouses as $item) --}}
                                        <option value="{{ $item->id }}">{{ $item->name }}
                                            ({{ $item->type }})
                                        </option>

                                        {{-- @empty

                                            @endforelse --}}
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label for="tier_quantity_one_{{ $item->id }}">Tier Quantity One</label>
                                    <input class="form-control set_null" type="number" min="1"
                                        name="tier_quantity_one[]" id="tier_quantity_one_{{ $item->id }}"
                                        value="{{ @$product->productPrices[$loop->index]['tier_quantity_one'] ?? 0 }}">

                                    <label for="tier_price_one_{{ $item->id }}">Tier Price One</label>
                                    <input class="form-control set_null" type="number" min="1"
                                        name="tier_price_one[]" id="tier_price_one_{{ $item->id }}"
                                        value="{{ @$product->productPrices[$loop->index]['tier_price_one'] ?? 0 }}">
                                </div>

                            </div>

                        </div>
                        <div class="col-md-6">

                            <div class="row">
                                <div class="col-md-6">
                                    <label for="tier_quantity_two_{{ $item->id }}">Tier Quantity Two</label>
                                    <input class="form-control set_null" type="number" min="1"
                                        name="tier_quantity_two[]" id="tier_quantity_two_{{ $item->id }}"
                                        value="{{ @$product->productPrices[$loop->index]['tier_quantity_two'] ?? 0 }}">

                                    <label for="tier_price_two_{{ $item->id }}">Tier Price Two</label>
                                    <input class="form-control set_null" type="number" min="1"
                                        name="tier_price_two[]" id="tier_price_two_{{ $item->id }}"
                                        value="{{ @$product->productPrices[$loop->index]['tier_price_two'] ?? 0 }}">
                                </div>
                                <div class="col-md-6">
                                    <label for="tier_quantity_three_{{ $item->id }}">Tier Quantity Three</label>
                                    <input class="form-control set_null" type="number" min="1"
                                        name="tier_quantity_three[]" id="tier_quantity_three_{{ $item->id }}"
                                        value="{{ @$product->productPrices[$loop->index]['tier_quantity_three'] ?? 0 }}">

                                    <label for="tier_price_three_{{ $item->id }}">Tier Price Three</label>
                                    <input class="form-control set_null" type="number" min="1"
                                        name="tier_price_three[]" id="tier_price_three_{{ $item->id }}"
                                        value="{{ @$product->productPrices[$loop->index]['tier_price_three'] ?? 0 }}">
                                </div>
                            </div>

                        </div>
            </div>

            {{-- <hr style="border: solid 1px black;"> --}}
        @empty
            @endforelse
            </form>
        </div>


        <div id="step-4" class="tab-pane" role="tabpanel">
            <form action="{{ route('admin.group-products.update', $product->id) }}" method="POST"
                enctype="multipart/form-data">
                @method('PATCH')
                @csrf
                <input type="hidden" name="step" value="step_4">
                <div class="row">
                    <div class="col-md-6 descripDiv">
                        <div class="row">
                            <div class="col-md-6">
                                <label for="product_created_date">Product Created Date</label>
                                <input class="form-control" type="date" name="product_created_date"
                                    id="product_created_date" value="{{ $product->product_created_date }}">
                                <span id="product_created_date_error"></span>

                                <label for="visibility">Visibility</label>
                                <select class="form-control" name="visibility" id="visibility">
                                    <option value="CatalogSearch"
                                        {{ $product->visibility == 'CatalogSearch' ? 'selected' : '' }}>CatalogSearch
                                    </option>
                                    <option value="Catalog" {{ $product->visibility == 'Catalog' ? 'selected' : '' }}>
                                        Catalog</option>
                                </select>

                            </div>
                            <div class="col-md-6">
                                <label for="product_exp_date">Product Expired Date</label>
                                <input class="form-control" type="date" name="product_exp_date" id="product_exp_date"
                                    value="{{ $product->product_exp_date }}">
                                <span id="product_exp_date_error"></span>

                                <label for="group_display_type">Group Display Type</label>
                                <select class="form-control" name="group_display_type" id="group_display_type">
                                    <option value="0" {{ $product->group_display_type == '0' ? 'selected' : '' }}>
                                        Single</option>
                                    <option value="1" {{ $product->group_display_type == '1' ? 'selected' : '' }}>
                                        Group</option>
                                </select>

                            </div>
                        </div>

                        <label for="packaging">Packaging</label>
                        <input class="form-control" type="text" name="packaging" id="packaging"
                            value="{{ $product->packaging }}">

                        <label for="manual">Manual</label>
                        <input class="form-control" type="file" accept=".pdf" name="manual" id="manual">

                        <label for="meta_title">Meta Title</label>
                        <input class="form-control" type="text" name="meta_title" id="meta_title"
                            value="{{ $product->meta_title }}">
                        <label for="meta_keyword">Meta Keyword</label>
                        <input class="form-control" type="text" name="meta_keyword" id="meta_keyword"
                            value="{{ $product->meta_keyword }}">
                        <label for="meta_description">Meta Description</label>
                        <input class="form-control" type="text" name="meta_description" id="meta_description"
                            value="{{ $product->meta_description }}">

                        <div class="row">
                            <div class="col-md-6">
                                <label><input type="checkbox" name="hide_pos" id="hide_pos"
                                        {{ $product->hide_pos == 'true' ? 'checked' : '' }}> <strong>Hide in POS
                                        Module</strong></label>

                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <label><input type="checkbox" name="hide_shop" id="hide_shop"
                                        {{ $product->hide_shop == 'true' ? 'checked' : '' }}> <strong>Hide in Shop
                                        Module</strong></label>
                            </div>
                        </div>

                        <div class="">
                            {{-- <label for="image">
                                <a class="btn btn-primary text-light" role="button" aria-disabled="false">+ Add
                                    Image</a>
                            </label> --}}
                            <label for="image">Images</label>
                            <input type="file" style="margin-top: 2px" class="form-control" name="image[]"
                                accept=".jpg, .jpeg, .png, .jfif, .gif" id="image" multiple required />
                            <span id="image_error"></span>
                        </div>
                        <div id="files-area">
                            <span id="filesList">
                                <span id="files-names"></span>
                            </span>
                        </div>
                        <div>
                            @php
                                $i = 0;
                            @endphp
                            @forelse ($product->productImages as $item)
                                <span class="pip" id="oldImage_{{ $item->id }}">
                                    <a href="{{ @App::make('url')->to('/') . $item->image }}" data-toggle="lightbox">
                                        <img class="imageThumb" src="{{ @App::make('url')->to('/') . $item->image }}"
                                            alt="">
                                    </a><br>
                                    <span class="remove" onclick="deleteOldImage({{ $item->id }})">Delete</span>
                                </span>
                                @php
                                    $i++;
                                @endphp
                            @empty
                                <img class="imageThumb" src="{{ asset('admin/assets/images') }}/bg2.png" alt="">
                            @endforelse
                            <input type="hidden" id="total_image" name="total_image" value="{{ $i }}">
                        </div>
                    </div>
                    <div class="col-md-6 descripDiv">
                        <label for="method">Description</label>
                        <textarea name="description" id="description" cols="30" rows="10">{!! $product->description !!}</textarea>
                        <label for="short_description">Short Description</label>
                        <textarea name="short_description" id="short_description" cols="30" rows="10">{!! $product->short_description !!}</textarea>
                        <label for="specifications">Specifications</label>
                        <textarea name="specifications" id="specifications" cols="30" rows="10">{!! $product->specifications !!}</textarea>
                        <label for="warning">Warning</label>
                        <textarea name="warning" id="warning" cols="30" rows="10">{!! $product->warning !!}</textarea>
                    </div>
                </div>

            </form>
        </div>


    </div>
    </div>

@endsection


@push('scripts')
    <!-- Include SmartWizard JavaScript source -->
    <script src="{{ asset('admin') }}/smart_wizard/jquery.smartWizard.min.js" type="text/javascript"></script>

    <script type="text/javascript">
        $(document).ready(function() {

            // Toolbar extra buttons
            var btnFinish = $('<button></button>').text('Finish')
                .addClass('btn btn-info btn-finish disabled')
                .on('click', function() {
                    //alert('Finish Clicked');
                    // var result = $('#step-4 form').serialize();

                    $('#step-4 form').submit();

                });

            var btnCancel = $('<button></button>').text('Cancel')
                .addClass('btn btn-danger')
                .on('click', function() {
                    $('#smartwizard').smartWizard("reset");
                });

            // Step show event
            $("#smartwizard #smartwizard2").on("showStep", function(e, anchorObject, stepNumber, stepDirection,
                stepPosition) {

                $("#prev-btn").removeClass('disabled');
                $("#next-btn").removeClass('disabled');
                if (stepPosition === 'first') {
                    $("#prev-btn").addClass('disabled');
                } else if (stepPosition === 'last') {
                    $("#next-btn").addClass('disabled');
                } else {
                    $("#prev-btn").removeClass('disabled');
                    $("#next-btn").removeClass('disabled');
                }
            });

            // Smart Wizard
            $('#smartwizard').smartWizard({
                selected: 0,
                theme: 'arrows',
                // disabledSteps: [1,2],
                transition: {
                    animation: 'slide-bottom', // Effect on navigation, none/fade/slide-horizontal/slide-vertical/slide-swing
                },
                toolbarSettings: {
                    toolbarPosition: 'bottom', // both bottom
                    toolbarExtraButtons: [btnFinish, btnCancel]
                }
            });
            $("#prev-btn").on("click", function() {
                // Navigate previous
                $('#smartwizard').smartWizard("prev");
                return true;
            });

            $("#smartwizard").on("leaveStep", function(e, anchorObject, stepNumber, stepDirection) {
                // return confirm("Do you want to leave the step " + stepNumber + "?");

                switch (stepNumber) {
                    case (0):
                        if ($('#name').val() == "") {
                            $("#name_error").html('<b style="color:red;">Name field is required</b><br/>');
                            return false;
                        } else if ($('#sku').val() == "") {
                            $("#sku_error").html('<b style="color:red;">SKU field is required</b><br/>');
                            return false;
                        } else if ($('#slug').val() == "") {
                            $("#slug_error").html('<b style="color:red;">Slug field is required</b><br/>');
                            return false;
                        } else if ($('#brand').val() == "") {
                            $("#brand_error").html(
                                '<b style="color:red;">Brand field is required</b><br/>');
                            return false;
                        } else if ($('#product_availability').val() == "") {
                            $("#product_availability_error").html(
                                '<b style="color:red;">Product Availability field is required</b><br/>');
                            return false;
                        } else {
                            return true;
                        }
                        break;

                    case (1):
                        if ($('#product:checked').length == 0) {
                            alert("Product checked is required");
                            return false;
                        } else {
                            return true;
                        }
                        break;


                    default:
                }


            });

            $("#next-btn").on("click", function() {
                // Navigate next
                $('#smartwizard').smartWizard("next");
                return true;

            });


            function onFinishCallback() {
                $.ajax({
                    type: 'POST',
                    url: 'index.cfm?action=addClassData&nolayout',
                    data: $('#classEditForm').serialize(),
                    cache: false,
                    success: function() {
                        alert("successful post");
                        /*$("#editPage").jqmHide();*/
                    }
                });
            }

            $("#animation").on("change", function() {
                // Change theme
                var options = {
                    transition: {
                        animation: $(this).val()
                    },
                };
                $('#smartwizard').smartWizard("setOptions", options);
                return true;
            });

            $("#theme_selector").on("change", function() {
                // Change theme
                var options = {
                    theme: $(this).val()
                };
                $('#smartwizard').smartWizard("setOptions", options);
                return true;
            });

            // Smart Wizard 2nd
            $('#smartwizard2').smartWizard({
                selected: 0,
                theme: 'dots',
                enableURLhash: false,
                transition: {
                    animation: 'slide-horizontal', // Effect on navigation, none/fade/slide-horizontal/slide-vertical/slide-swing
                },
                toolbarSettings: {
                    toolbarPosition: 'both', // both bottom
                    toolbarExtraButtons: [btnFinish, btnCancel]
                }
            });

            // Ajax content loading with "stepContent" event
            $("#smartwizard").on("stepContent", function(e, anchorObject, stepIndex, stepDirection) {
                // good way to remove disabled class in btn-finish
                if (stepIndex == 3) {
                    $(".btn-finish").removeClass('disabled');
                } else {
                    $(".btn-finish").addClass('disabled');
                }

                // another way to remove disabled class in btn-finish
                // if (window.location.hash.substr(1) === 'step-3') {
                //     $(".btn-finish").removeClass('disabled');
                // } else {
                //     $(".btn-finish").addClass('disabled');
                // }
                // console.log(stepIndex);
                var result = $('#step-' + stepIndex + ' form').serialize();

                // Ajax call to fetch your content
                $.ajax({
                    type: "POST",
                    url: "{{ route('admin.group-product.receive') }}",
                    data: result,
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="_token"]').attr('content')
                    },
                    success: function(res) {
                        // alert("successful post");
                        JSON.stringify(console.log(res));
                        /*$("#editPage").jqmHide();*/
                    }
                });
            });

            // SmartWizard initialize
            $('#smartwizard').smartWizard();

        });
    </script>
    <script>
        function getProductList() {
            var keyword = $('#keyword').val();
            // console.log(product_id);
            $.ajax({
                    url: '{{ URL::route('admin.single.products') }}',
                    type: 'GET',
                    data: {
                        keyword: keyword
                    },

                })

                .done(function(data) {

                    $("#single_products").html(data.html);
                    // console.log(data);

                })
                .fail(function(jqXHR, ajaxOptions, thrownError) {
                    alert("server not responding....");
                })
        }
        $(document).ready(function() {
            var table = $('#example').DataTable({
                responsive: true,
				paging: false,
                "bPaginate": false,
                order: [[2, 'desc']],
            });


        });
    </script>
    <script>
        $("#category_id").select2();

        let optgroupState = {};

        $("body").on('click', '.select2-container--open .select2-results__group', function() {
            $(this).siblings().toggle();
            let id = $(this).closest('.select2-results__options').attr('id');
            let index = $('.select2-results__group').index(this);
            optgroupState[id][index] = !optgroupState[id][index];
        })

        $('#category_id').on('select2:open', function() {
            $('.select2-dropdown--below').css('opacity', 0);
            setTimeout(() => {
                let groups = $('.select2-container--open .select2-results__group');
                let id = $('.select2-results__options').attr('id');
                if (!optgroupState[id]) {
                    optgroupState[id] = {};
                }
                $.each(groups, (index, v) => {
                    optgroupState[id][index] = optgroupState[id][index] || false;
                    optgroupState[id][index] ? $(v).siblings().show() : $(v).siblings().hide();
                })
                $('.select2-dropdown--below').css('opacity', 1);
            }, 0);
        });
    </script>

    <script>
        $("#name").keyup(function() {
            var name = $(this).val();
            Text = name.toLowerCase();
            Text = Text.replace(/[^a-zA-Z0-9]+/g, '-');

            $.ajax({
                type: "POST",
                url: "{{ route('admin.check.data') }}",
                data: {
                    table_name: 'products',
                    colum_name: 'name',
                    colum_value: name
                },
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="_token"]').attr('content')
                },
                success: function(res) {
                    console.log(res);
                    if (res == 0) {
                        $("#slug").val(Text);

                    } else {
                        $("#slug").val(Text);
                        $("#name_error").html('<b style="color:red;">' + 'It has already been used!' +
                            '</b><br/>');
                        $("#slug").val(Text + '-' + Math.floor(Math.random() * 3) + 1);
                    }

                }
            });

        });

        $("#slug").keyup(function() {
            var name = $(this).val();
            Text = name.toLowerCase();
            Text = Text.replace(/[^a-zA-Z0-9]+/g, '-');

            $.ajax({
                type: "POST",
                url: "{{ route('admin.check.data') }}",
                data: {
                    table_name: 'products',
                    colum_name: 'slug',
                    colum_value: Text
                },
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="_token"]').attr('content')
                },
                success: function(res) {
                    console.log(res);
                    if (res == 0) {
                        $("#slug").val(Text);
                        $("#slug_error").html(' ');
                    } else {
                        $("#slug").val(Text);
                        $("#slug_error").html('<b style="color:red;">' + 'It has already been used!' +
                            '</b><br/>');
                    }

                }
            });

        });

        $("#sku").keyup(function() {
            var sku = $(this).val();
            sku = sku.replace(/[^a-zA-Z0-9]+/g, '');

            $.ajax({
                type: "POST",
                url: "{{ route('admin.check.data') }}",
                data: {
                    table_name: 'products',
                    colum_name: 'sku',
                    colum_value: sku
                },
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="_token"]').attr('content')
                },
                success: function(res) {
                    // console.log(res);
                    if (res == 0) {
                        $("#sku").val(sku);
                        $("#sku_error").html(' ');
                    } else {

                        $("#sku_error").html('<b style="color:red;">' + sku +
                            '</b> has already been used<br/>');
                    }

                }
            });

        });
    </script>

    <script>
        const dt = new DataTransfer(); // Permet de manipuler les fichiers de l'input file
        $(document).ready(function() {
            if (window.File && window.FileList && window.FileReader) {
                $("#image").on('change', function(e) {
                    var files = e.target.files,
                        filesLength = files.length,
                        image_url = e.target.result;
                    for (var i = 0; i < this.files.length; i++) {
						var totalImage = $("#total_image").val();
                        var f = files[i]
                        let fileBloc = $('<span/>', {
                                class: 'file-block'
                            }),
                            fileName = $('<span/>', {
                                class: 'name',
                            });
                        var fileReader = new FileReader();
                        fileReader.onload = (function(e) {
                            fileBloc.append(
                                    `<span class="pip">
                                    <img class="imageThumb" src="${e.target.result}" title="${e.target.name}"/><br/>
                                    <span class="remove file-delete">Remove</span>
                                </span>`
                                )
                                .append(fileName);
                            $("#filesList > #files-names").append(fileBloc);
                        });
                        fileReader.readAsDataURL(f);

						$("#total_image").val(parseInt(totalImage) + 1);
                    };
                    // Ajout des fichiers dans l'objet DataTransfer
                    for (let file of this.files) {
                        dt.items.add(file);
                    }
                    // Mise à jour des fichiers de l'input file après ajout
                    this.files = dt.files;

                    // EventListener pour le bouton de suppression créé
                    $('span.file-delete').click(function() {
                        let name = $(this).next('span.name').text();
                        // Supprimer l'affichage du nom de fichier
                        $(this).parent().remove();
                        for (let i = 0; i < dt.items.length; i++) {
                            // Correspondance du fichier et du nom
                            if (name === dt.items[i].getAsFile().name) {
                                // Suppression du fichier dans l'objet DataTransfer
                                dt.items.remove(i);
                                continue;
                            }
                        }
                        // Mise à jour des fichiers de l'input file après suppression
                        document.getElementById('image').files = dt.files;
                    });
                });
            } else {
                alert("Your browser doesn't support to File API")
            }
        });
    </script>
    <script>
        // Delete old Image from database
        function deleteOldImage(Id) {
            var totalImage = $("#total_image").val();
            //alert(totalImage);
            if(totalImage > 1) {
				alert('here');
                // $.ajax({
                    // type: "POST",
                    // url: "{{ route('admin.remove.product.image') }}",
                    // data: {
                        // id: Id,
                    // },
                    // headers: {
                        // 'X-CSRF-TOKEN': $('meta[name="_token"]').attr('content')
                    // },
                    // success: function(response) {
                        // alert("Image delete successfull");
                        ////console.log(response);
                        // $("#total_image").val(totalImage - 1);
                    // }
                // });
                //$("#oldImage_" + Id).remove();
            }
        }
    </script>
@endpush
