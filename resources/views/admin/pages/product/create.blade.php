@extends('admin.layouts.master')

@section('title')
    Add Product
@endsection
@push('styles')

    <!-- CSS -->
    <link href="https://cdn.jsdelivr.net/npm/smartwizard@5/dist/css/smart_wizard_all.min.css" rel="stylesheet"
        type="text/css" />
    <!-- JavaScript -->
    <script src="https://cdn.jsdelivr.net/npm/smartwizard@5/dist/js/jquery.smartWizard.min.js" type="text/javascript">
    </script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.5/js/select2.full.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.5/css/select2.min.css" />

@endpush
@section('content')
    <div class="box-header">
        <h2 class="blue"><i class="fa-fw fa fa-plus"></i>Add Products</h2>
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
                    Price & Quantity Information
                </a>
            </li>
            <li>
                <a class="nav-link" href="#step-3">
                    Product Unit Information
                </a>
            </li>
            <li>
                <a class="nav-link" href="#step-4">
                    Product Additional Information
                </a>
            </li>
            <li>
                <a class="nav-link" href="#step-5">
                    Supplier Information
                </a>
            </li>
        </ul>

        <div class="tab-content">
            <div id="step-1" class="tab-pane" role="tabpanel">
                <form action="">
                    {{-- @csrf --}}
                    <input type="hidden" name="step" value="step_1">
                    <div class="row">
                        <div class="col-md-6">
                            <label for="product_type">Product Type</label>
                            <select class="form-control" name="product_type" id="product_type" required>
                                <option value="0">Single</option>
                                <option value="1">Group</option>
                            </select>
                            <label for="product_name">Product Name </label>
                            <input class="form-control" type="text" name="product_name" id="product_name" required>
                            <label for="product_sku">SKU </label>
                            <input class="form-control" type="text" name="product_sku" id="product_sku" required>
                            <label for="product_slug">Slug </label>
                            <input class="form-control" type="text" name="product_slug" id="product_slug" required>
                            <label for="product_size">Product Size </label>
                            <select class="form-control" name="product_size_id" id="product_size" required>
                                @forelse ($sizes as $size)
                                    <option value="{{ $size->id }}">{{ $size->name }}</option>
                                @empty

                                @endforelse

                            </select>

                            <label for="product_color">Product Color</label>
                            <select class="form-control" name="product_color_id" id="product_color" required>
                                @forelse ($colors as $color)
                                    <option value="{{ $color->id }}">{{ $color->name }}</option>

                                @empty

                                @endforelse
                            </select>

                            <label for="visibility">Visibility</label>
                            <select class="form-control" name="visibility" id="visibility" required>
                                <option value="0">CatalogSearch</option>
                                <option value="1">Catalog</option>
                            </select>
                            <label for="top_selling">Top Selling</label>
                            <select class="form-control" name="top_selling" id="top_selling" required>
                                <option value="0">Yes</option>
                                <option value="1">No</option>
                            </select>
                            <label for="stock_avilability">Stock Avilability</label>
                            <select class="form-control" name="stock_avilability" id="stock_avilability" required>
                                <option value="0">Yes</option>
                                <option value="1">No</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label for="category_id">Category</label>
                            <select class="form-control" name="category_id" multiple="multiple" id="category_id" required>

                                <option value="">Select Category</option>

                                @forelse($catgories as $category)
                                    <option value="{{ $category->id }}"> <strong>
                                            {{ Str::upper($category->name) }}</strong></option>

                                    <optgroup label="Sub For {{ Str::upper($category->name) }}">

                                        @forelse($category->subcategories as $subcategory)

                                            <option value="{{ $subcategory->id }}">{{ $subcategory->name }}
                                            </option>
                                        @empty
                                        @endforelse
                                    </optgroup>

                                @empty
                                @endforelse
                            </select>
                                <div id="response">

                                </div>
                                {{-- <label for="sub_category">Sub Category</label>
                            <select class="form-control" name="sub_category_id" id="sub_category" required>
                                <option value="0">Single</option>
                                <option value="1">Group</option>
                            </select> --}}
                                {{-- <label for="product_kg">Weight (kg)</label>
                            <input class="form-control" type="text" name="product_kg" id="product_kg"> --}}
                                <label for="barcode">Barcode Symbology </label>
                                <select class="form-control" name="barcode" id="barcode">
                                    <option value="0">Single</option>
                                    <option value="1">Group</option>
                                </select>
                                <label for="brand">Brand</label>
                                <select class="form-control" name="brand_id" id="brand">
                                    @forelse ($brands as $brand)
                                        <option value="{{ $brand->id }}">{{ $brand->brand_name }}</option>
                                    @empty

                                    @endforelse
                                </select>
                                <label for="shipping_type">Shipping Type</label>
                                <select class="form-control" name="shipping_type" id="shipping_type" required>
                                    <option value="0">flat rate</option>
                                    <option value="1">free shipping</option>
                                    <option value="2">no free shipping</option>
                                </select>
                                <label for="flat_rate_value">Flat Rate Value</label>
                                <input class="form-control" type="text" name="flat_rate_value" id="flat_rate_value">
                                <label for="product_availability">Product Availability</label>
                                <select class="form-control" name="product_availability" id="product_availability"
                                    required>
                                    <option value="0">Yes</option>
                                    <option value="1">NO</option>
                                </select>
                                <label for="manufacture_country">Manufacture Country</label>
                                <select class="form-control" name="manufacture_country" id="manufacture_country" required>
                                    @forelse ($m_countries as $m_country)

                                        <option value="{{ $m_country->id }}">{{ $m_country->name }}</option>
                                    @empty

                                    @endforelse
                                </select>
                        </div>
                    </div>
                </form>
            </div>
            <div id="step-2" class="tab-pane" role="tabpanel">
                <form action="" enctype="multipart/form-data">
                    {{-- @csrf --}}
                    <input type="hidden" name="step" value="step_2">
                    <div class="row">
                        <div class="col-md-6">
                            <label for="price">Price</label>
                            <select class="form-control" name="price" id="price" required>
                                <option value="0">Single</option>
                                <option value="1">Group</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="quantity">Quantity</label>
                            <input class="form-control" type="text" name="quantity" id="quantity" required>

                        </div>
                    </div>
                </form>
            </div>
            <div id="step-3" class="tab-pane" role="tabpanel">
                <form action="" enctype="multipart/form-data">
                    {{-- @csrf --}}
                    <input type="hidden" name="step" value="step_3">
                    <div class="row">
                        <div class="col-md-6">
                            <label for="unit">Product Unit</label>
                            <select class="form-control" name="unit" id="unit" required>
                                <option value="0">Single</option>
                                <option value="1">Group</option>
                            </select>
                            <label for="weight">Weight</label>
                            <input class="form-control" type="text" name="weight" id="weight" required>
                            <label for="length">length</label>
                            <input class="form-control" type="text" name="length" id="length" required>
                            <label for="width">Width</label>
                            <input class="form-control" type="text" name="width" id="width" required>
                            <label for="height">Height</label>
                            <input class="form-control" type="text" name="height" id="height" required>
                        </div>
                        <div class="col-md-6">
                            <label for="packaging">Packaging</label>
                            <input class="form-control" type="text" name="packaging" id="packaging" required>
                            <label for="tax_rate">Tax Rate </label>
                            <input class="form-control" type="text" name="tax_rate" id="tax_rate" required>
                            <label for="featured">Featured</label>
                            <input class="form-control" type="text" name="featured" id="featured" required>
                            <label for="hsn_code">HSN Code</label>
                            <input class="form-control" type="text" name="hsn_code" id="hsn_code" required>

                        </div>
                    </div>
                </form>
            </div>
            <div id="step-4" class="tab-pane" role="tabpanel">
                <form action="" enctype="multipart/form-data">
                    {{-- @csrf --}}
                    <input type="hidden" name="step" value="step_4">
                    <div class="row">
                        <div class="col-md-6">
                            <label for="group_display_type">Group Display Type</label>
                            <select class="form-control" name="group_display_type" id="group_display_type">
                                <option value="0">Single</option>
                                <option value="1">Group</option>
                            </select>
                            <label for="product_created_date">Product Created Date</label>
                            <input class="form-control" type="date" name="product_created_date" id="product_created_date">
                            <label for="product_exp_date">Product Expired Date</label>
                            <input class="form-control" type="date" name="product_exp_date" id="product_exp_date">

                            <label for="mfr_part_number">MFR Part Number</label>
                            <input class="form-control" type="text" name="mfr_part_number" id="mfr_part_number">
                            <label for="warning">Warning</label>
                            <input class="form-control" type="text" name="warning" id="warning">
                            <label for="manual">Manual</label>
                            <input class="form-control" type="file" name="manual" id="manual">
                            <label for="product_image">Product Image</label>
                            <input class="form-control" type="file" name="product_image" id="product_image">

                            <div class="checkbox">
                                <label><input type="checkbox" name="homepage" id="homepage" value=""> <strong>Featured (Shop
                                        homepage
                                        listing)</strong></label>
                            </div>
                            <div class="checkbox">
                                <label><input type="checkbox" name="module" id="module" value=""> <strong>Hide in POS
                                        Module</strong></label>

                            </div>
                            <div class="checkbox">
                                <label><input type="checkbox" name="shop_module" value=""> <strong>Hide in Shop
                                        Module</strong></label>
                            </div>
                            <div class="checkbox">
                                <label>
                                    <input type="checkbox" name="fields" id="fields" value=""> <strong>Custom
                                        Fields</strong>
                                </label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label for="method">Description</label>
                            <textarea name="product_details" id="product_details" cols="30" rows="10"></textarea>
                            <label for="short_description">Short Description</label>
                            <textarea name="short_description" id="short_description" cols="30" rows="10"></textarea>
                            <label for="specifications">Specifications</label>
                            <textarea name="specifications" id="specifications" cols="30" rows="10"></textarea>
                        </div>
                    </div>


                </form>
            </div>
            <div id="step-5" class="tab-pane" role="tabpanel">
                <form action="">
                    <input type="hidden" name="step" value="step_5">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="checkbox">
                                <label>
                                    <input type="checkbox" value="" name="variants">
                                    <strong>This product has multiple variants</strong>
                                    e.g. Multiple Sizes and/or Colors
                                </label>
                            </div>
                            <label for="company">Company</label>
                            <input class="form-control" type="text" name="company" id="company">
                            <label for="name">Name</label>
                            <input class="form-control" type="text" name="name" id="name">
                            <label for="vat">Vat</label>
                            <input class="form-control" type="text" name="vat" id="vat">
                            <label for="gst">GST</label>
                            <input class="form-control" type="text" name="gst" id="gst">
                            <label for="email">Email</label>
                            <input class="form-control" type="email" name="email" id="email">
                            <label for="phone">Phone</label>
                            <input class="form-control" type="phone" name="phone" id="phone">
                        </div>
                        <div class="col-md-6">
                            <label for="supplie">Supplier</label>
                            <select class="form-control" name="supplier" id="supplie">
                                <option value="0">Single</option>
                                <option value="1">Group</option>
                            </select>
                            <label for="address">Address</label>
                            <textarea name="address" id="address" cols="30" rows="10"></textarea>
                            <label for="city">City</label>
                            <input class="form-control" type="text" name="city" id="city">
                            <label for="state">State</label>
                            <input class="form-control" type="text" name="state" id="state">
                            <label for="postal">Postal Code</label>
                            <input class="form-control" type="text" name="postal" id="postal">
                            <label for="country">Country</label>
                            <input class="form-control" type="text" name="country" id="country">
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection


@push('scripts')


    <!-- Include SmartWizard JavaScript source -->
    <script src="https://cdn.jsdelivr.net/npm/smartwizard@5/dist/js/jquery.smartWizard.min.js" type="text/javascript">
    </script>

    <script type="text/javascript">
        $(document).ready(function() {

            // Toolbar extra buttons
            var btnFinish = $('<button></button>').text('Finish')
                .addClass('btn btn-info')
                .on('click', function() {
                    //alert('Finish Clicked');
                    var result = {};

                    $.each($('#step-4 form').serializeArray(), function() {

                        result[this.name] = this.value;

                    });
                    // console.log(result);
                    $.ajax({
                        type: "POST",
                        url: "{{ route('admin.products.store') }}",
                        data: result,
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="_token"]').attr('content')
                        },
                        success: function(res) {
                            // alert("successful post");
                            console.log(res);
                            // window.location.href = "{{ route('admin.products.create') }}";
                        }

                    });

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

                var result = {};

                $.each($('#step-' + stepIndex + ' form').serializeArray(), function() {

                    result[this.name] = this.value;

                });
                console.log(stepIndex);

                // Ajax call to fetch your content
                $.ajax({
                    type: "POST",
                    url: "{{ route('admin.product.receive') }}",
                    data: result,
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="_token"]').attr('content')
                    },
                    success: function(res) {
                        // alert("successful post");
                        console.log(res);
                        /*$("#editPage").jqmHide();*/
                    }
                });
            });


            // SmartWizard initialize
            $('#smartwizard').smartWizard();


        });
    </script>
    <script>
        // $("#category_id").select2();
        // $("body").on('click', '.select2-results__group', function() {
        //     $(this).siblings().toggle();
        // })

        // call for sub category
        $('#category_id').change(function() {
            onCompanyChange();
        });

        function onCompanyChange() {
            var category_id = $("#category_id option:selected").val();
            console.log(category_id);
            $.ajax({
                type: "GET",
                url: "{{ route('admin.product.getsubcate') }}",
                data: {
                    id: category_id
                }
            }).done(function(data) {
                console.log(data);
                $("#response").html(data.html);
                $('#category_id').change(function() {
                    onCompanyChange()
                });
            });
        }
    </script>
@endpush
