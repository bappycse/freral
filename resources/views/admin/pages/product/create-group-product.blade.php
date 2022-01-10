@extends('admin.layouts.master')

@section('title')
    Add Products
@endsection
@push('styles')

    <link href="image.css" rel="stylesheet" type="text/css" />
    <!-- CSS -->
    <link href="https://cdn.jsdelivr.net/npm/smartwizard@5/dist/css/smart_wizard_all.min.css" rel="stylesheet"
        type="text/css" />
    <!-- JavaScript -->
    <script src="https://cdn.jsdelivr.net/npm/smartwizard@5/dist/js/jquery.smartWizard.min.js" type="text/javascript">
    </script>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.5/css/select2.min.css" />
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.5/js/select2.full.min.js"></script>

@endpush
@section('content')
    <div class="box-header">
        <h2 class="blue"><i class="fa-fw fa fa-plus"></i>Add Group Product</h2>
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

        <div class="tab-content">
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
                            <input class="form-control" type="text" name="name" id="name" required>
                            <span id="name_error"></span>

                            <label for="sku">SKU </label>
                            <input class="form-control" type="text" name="sku" id="sku" required>
                            <span id="sku_error"></span>

                            <label for="slug">Slug </label>
                            <input class="form-control" type="text" name="slug" id="slug" required>
                            <span id="slug_error"></span>

                            <label for="product_size">Product Size </label>
                            <select class="form-control" name="product_size_id" id="product_size" required>
                                <option value=""> -----Select One----- </option>
                                @forelse ($sizes as $size)
                                    <option value="{{ $size->id }}">{{ $size->name }}</option>
                                @empty

                                @endforelse

                            </select>
                            <span id="product_size_error"></span>

                            <label for="product_color">Product Color</label>
                            <select class="form-control" name="product_color_id" id="product_color" required>
                                <option value=""> -----Select One----- </option>
                                @forelse ($colors as $color)
                                    <option value="{{ $color->id }}">{{ $color->name }}</option>

                                @empty

                                @endforelse
                            </select>
                            <span id="product_color_error"></span>

                            <label for="top_selling">Top Selling</label>
                            <select class="form-control" name="top_selling" id="top_selling" required>
                                <option value="0">No</option>
                                <option value="1">Yes</option>
                            </select>
                            <label for="stock_aleart">Stock aleart</label>
                            <input class="form-control" type="number" min="1" value="5" name="stock_aleart"
                                id="stock_aleart" required>
                        </div>

                        <div class="col-md-6">
                            <label for="category_id">Category</label>
                            <select class="form-control" name="category_id[]" multiple="" id="category_id" required>

                                <option value="" disabled> -----Select Category----- </option>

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

                            <label for="bar_code">Barcode Symbology </label>
                            <select class="form-control" name="bar_code" id="bar_code">
                                <option value="0">Single</option>
                                <option value="1">Group</option>
                            </select>

                            <label for="brand">Brand</label>
                            <select class="form-control" name="brand_id" id="brand">
                                <option value="">Select Brand</option>
                                @forelse ($brands as $brand)
                                    <option value="{{ $brand->id }}">{{ $brand->brand_name }}</option>
                                @empty

                                @endforelse
                            </select>
                            <span id="brand_error"></span>

                            <label for="shipping_type">Shipping Type</label>
                            <select class="form-control" name="shipping_type" id="shipping_type" required>
                                <option value="flat rate">flat rate</option>
                                <option value="free shipping">free shipping</option>
                                <option value="no free shipping">no free shipping</option>
                            </select>

                            <label for="flat_rate_value">Flat Rate Value</label>
                            <input class="form-control" type="number" min="1" name="flat_rate_value" id="flat_rate_value"
                                placeholder="(if shipping type is flat rate)">

                            <label for="product_availability">Product Availability</label>
                            <select class="form-control" name="product_availability_id" id="product_availability"
                                required>
                                <option value="">Select One</option>
                                @forelse ($product_availability as $iten)
                                    <option value="{{ $iten->id }}">{{ $iten->title }}</option>
                                @empty

                                @endforelse
                            </select>
                            <span id="product_availability_error"></span>

                            <label for="stock_avilability">Stock Avilability</label>
                            <select class="form-control" name="stock_avilability" id="stock_avilability" required>
                                <option value="1">Yes</option>
                                <option value="0">No</option>
                            </select>

                            <label for="manufacture_country">Manufacture Country</label>
                            <select class="form-control" name="manufacture_country_id" id="manufacture_country" required>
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
                <form action="">
                    {{-- @csrf --}}
                    <input type="hidden" name="step" value="step_2">
                    <div class="row">
                        <div class="col-md-12">
                            <table class="table table-bordered table-hover table-striped reports-table">
                                <thead>
                                    <tr>
                                        <th></th>
                                        <th>Name</th>
                                        <th>SKU</th>
                                        <th>Brand</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($singleProducts as $product)

                                        <tr>
                                            <td><input type="checkbox" name="product_id[]" id="product" value="{{ $product->id }}">
                                            </td>
                                            <td>{{ $product->name }}</td>
                                            <td>{{ $product->sku }}</td>
                                            <td>{{ $product->brand->brand_name }}</td>
                                        </tr>
                                       
                                    @empty
                                        <span>Data not Fund!</span>
                                    @endforelse
                                    <tfoot>
                                        <tr>
                                            <th colspan="4">
                                                <span id="product_error"></span>
                                            </th>
                                        </tr>
                                    </tfoot>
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
                        <div class="row">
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
                                        <input class="form-control" type="number" min="1" name="tier_quantity_one[]"
                                            id="tier_quantity_one_{{ $item->id }}" required>
                                            <span id="tier_quantity_one_{{ $item->id }}_error"></span>

                                        <label for="tier_price_one_{{ $item->id }}">Tier Price One</label>
                                        <input class="form-control" type="number" min="1" name="tier_price_one[]"
                                            id="tier_price_one_{{ $item->id }}" required>
                                            <span id="tier_price_one_{{ $item->id }}_error"></span>
                                    </div>

                                </div>

                            </div>
                            <div class="col-md-6">

                                <div class="row">
                                    <div class="col-md-6">
                                        <label for="tier_quantity_two_{{ $item->id }}">Tier Quantity Two</label>
                                        <input class="form-control" type="number" min="1" name="tier_quantity_two[]"
                                            id="tier_quantity_two_{{ $item->id }}" required>
                                            <span id="tier_quantity_two_{{ $item->id }}_error"></span>

                                        <label for="tier_price_two_{{ $item->id }}">Tier Price Two</label>
                                        <input class="form-control" type="number" min="1" name="tier_price_two[]"
                                            id="tier_price_two_{{ $item->id }}" required>
                                            <span id="tier_price_two_{{ $item->id }}_error"></span>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="tier_quantity_three_{{ $item->id }}">Tier Quantity Three</label>
                                        <input class="form-control" type="number" min="1" name="tier_quantity_three[]"
                                            id="tier_quantity_three_{{ $item->id }}" required>
                                            <span id="tier_quantity_three_{{ $item->id }}_error"></span>

                                        <label for="tier_price_three_{{ $item->id }}">Tier Price Three</label>
                                        <input class="form-control" type="number" min="1" name="tier_price_three[]"
                                            id="tier_price_three_{{ $item->id }}" required>
                                            <span id="tier_price_three_{{ $item->id }}_error"></span>
                                    </div>
                                </div>

                            </div>
                        </div>

                        <hr style="border: solid 1px black;">
                    @empty

                    @endforelse
                </form>
            </div>


            <div id="step-4" class="tab-pane" role="tabpanel">
                <form action="{{ route('admin.group-products.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="step" value="step_4">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="row">
                                <div class="col-md-6">
                                    <label for="visibility">Visibility</label>
                                    <select class="form-control" name="visibility" id="visibility" required>
                                        <option value="CatalogSearch">CatalogSearch</option>
                                        <option value="Catalog">Catalog</option>
                                    </select>

                                    <label for="product_created_date">Product Created Date</label>
                                    <input class="form-control" type="date" name="product_created_date"
                                        id="product_created_date">
                                        <span id="product_created_date_error"></span>
                                </div>
                                <div class="col-md-6">
                                    <label for="group_display_type">Group Display Type</label>
                                    <select class="form-control" name="group_display_type" id="group_display_type">
                                        <option value="0">Single</option>
                                        <option value="1">Group</option>
                                    </select>

                                    <label for="product_exp_date">Product Expired Date</label>
                                    <input class="form-control" type="date" name="product_exp_date" id="product_exp_date">
                                    <span id="product_exp_date_error"></span>
                                </div>
                            </div>

                            <label for="packaging">Packaging</label>
                            <input class="form-control" type="text" name="packaging" id="packaging">

                            <label for="manual">Manual</label>
                            <input class="form-control" type="file" accept=".pdf" name="manual" id="manual">

                            <div class="checkbox">
                                <label><input type="checkbox" name="hide_pos" id="hide_pos"> <strong>Hide in POS
                                        Module</strong></label>

                            </div>
                            <div class="checkbox">
                                <label><input type="checkbox" name="hide_shop" id="hide_shop"> <strong>Hide in Shop
                                        Module</strong></label>
                            </div>

                            <div class="">
                                <label for="image">
                                    <a class="btn btn-primary text-light" role="button" aria-disabled="false">+ Add
                                        Image</a>
                                </label>
                                <input type="file" name="image[]" accept=".jpg, .jpeg, .png" id="image"
                                    style="visibility: hidden; position: absolute;" multiple />
                                <span id="image_error"></span>
                            </div>
                            <div id="files-area">
                                <span id="filesList">
                                    <span id="files-names"></span>
                                </span>
                            </div>

                        </div>
                        <div class="col-md-6">
                            <label for="method">Description</label>
                            <textarea name="description" id="description" cols="30" rows="10"></textarea>
                            <label for="short_description">Short Description</label>
                            <textarea name="short_description" id="short_description" cols="30" rows="10"></textarea>
                            <label for="specifications">Specifications</label>
                            <textarea name="specifications" id="specifications" cols="30" rows="10"></textarea>
                            <label for="warning">Warning</label>
                            <textarea name="warning" id="warning" cols="30" rows="10"></textarea>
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
                        } else if ($('#product_size').val() == "") {
                            $("#product_size_error").html(
                                '<b style="color:red;">Size field is required</b><br/>');
                            return false;
                        } else if ($('#product_color').val() == "") {
                            $("#product_color_error").html(
                                '<b style="color:red;">Color field is required</b><br/>');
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
                        if ($('#product:checked').length==0) {
                            $("#product_error").html('<b style="color:red;">Product checked is required</b><br/>');
                            return false;
                        } else {
                            return true;
                        }
                        break;

                    case (2):
                        if ($('#tier_quantity_one_1').val() == "") {
                            $("#tier_quantity_one_1_error").html(
                                '<b style="color:red;">Quantity field is required</b><br/>');
                            return false;
                        } else if ($('#tier_price_one_1').val() == "") {
                            $("#tier_price_one_1_error").html(
                                '<b style="color:red;">Price field is required</b><br/>');
                            return false;
                        } else if ($('#tier_quantity_two_1').val() == "") {
                            $("#tier_quantity_two_1_error").html(
                                '<b style="color:red;">Quantity field is required</b><br/>');
                            return false;
                        } else if ($('#tier_price_two_1').val() == "") {
                            $("#tier_price_two_1_error").html(
                                '<b style="color:red;">Price field is required</b><br/>');
                            return false;
                        } else if ($('#tier_quantity_three_1').val() == "") {
                            $("#tier_quantity_three_1_error").html(
                                '<b style="color:red;">Price field is required</b><br/>');
                            return false;
                        } else if ($('#tier_price_three_1').val() == "") {
                            $("#tier_price_three_1_error").html(
                                '<b style="color:red;">Price field is required</b><br/>');
                            return false;

                        } else if ($('#tier_quantity_one_2').val() == "") {
                            $("#tier_quantity_one_2_error").html(
                                '<b style="color:red;">Quantity field is required</b><br/>');
                            return false;
                        } else if ($('#tier_price_one_2').val() == "") {
                            $("#tier_price_one_2_error").html(
                                '<b style="color:red;">Price field is required</b><br/>');
                            return false;
                        } else if ($('#tier_quantity_two_2').val() == "") {
                            $("#tier_quantity_two_2_error").html(
                                '<b style="color:red;">Quantity field is required</b><br/>');
                            return false;
                        } else if ($('#tier_price_two_2').val() == "") {
                            $("#tier_price_two_2_error").html(
                                '<b style="color:red;">Price field is required</b><br/>');
                            return false;
                        } else if ($('#tier_quantity_three_2').val() == "") {
                            $("#tier_quantity_three_2_error").html(
                                '<b style="color:red;">Price field is required</b><br/>');
                            return false;
                        } else if ($('#tier_price_three_2').val() == "") {
                            $("#tier_price_three_2_error").html(
                                '<b style="color:red;">Price field is required</b><br/>');
                            return false;

                        } else if ($('#tier_quantity_one_3').val() == "") {
                            $("#tier_quantity_one_3_error").html(
                                '<b style="color:red;">Quantity field is required</b><br/>');
                            return false;
                        } else if ($('#tier_price_one_3').val() == "") {
                            $("#tier_price_one_3_error").html(
                                '<b style="color:red;">Price field is required</b><br/>');
                            return false;
                        } else if ($('#tier_quantity_two_3').val() == "") {
                            $("#tier_quantity_two_3_error").html(
                                '<b style="color:red;">Quantity field is required</b><br/>');
                            return false;
                        } else if ($('#tier_price_two_3').val() == "") {
                            $("#tier_price_two_3_error").html(
                                '<b style="color:red;">Price field is required</b><br/>');
                            return false;
                        } else if ($('#tier_quantity_three_3').val() == "") {
                            $("#tier_quantity_three_3_error").html(
                                '<b style="color:red;">Price field is required</b><br/>');
                            return false;
                        } else if ($('#tier_price_three_3').val() == "") {
                            $("#tier_price_three_3_error").html(
                                '<b style="color:red;">Price field is required</b><br/>');
                            return false;

                        } else if ($('#tier_quantity_one_4').val() == "") {
                            $("#tier_quantity_one_4_error").html(
                                '<b style="color:red;">Quantity field is required</b><br/>');
                            return false;
                        } else if ($('#tier_price_one_4').val() == "") {
                            $("#tier_price_one_4_error").html(
                                '<b style="color:red;">Price field is required</b><br/>');
                            return false;
                        } else if ($('#tier_quantity_two_4').val() == "") {
                            $("#tier_quantity_two_4_error").html(
                                '<b style="color:red;">Quantity field is required</b><br/>');
                            return false;
                        } else if ($('#tier_price_two_4').val() == "") {
                            $("#tier_price_two_4_error").html(
                                '<b style="color:red;">Price field is required</b><br/>');
                            return false;
                        } else if ($('#tier_quantity_three_4').val() == "") {
                            $("#tier_quantity_three_4_error").html(
                                '<b style="color:red;">Price field is required</b><br/>');
                            return false;
                        } else if ($('#tier_price_three_4').val() == "") {
                            $("#tier_price_three_4_error").html(
                                '<b style="color:red;">Price field is required</b><br/>');
                            return false;
                        } else {
                            return true;
                        }
                        break;

                    case (3):
                        if ($('#product_created_date').val() == "") {
                            $("#product_created_date_error").html('<b style="color:red;">Manufacture date is required</b><br/>');
                            return false;
                        }else if ($('#product_exp_date').val() == "") {
                            $("#product_exp_date_error").html('<b style="color:red;">Expired date is required</b><br/>');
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

                if (window.location.hash.substr(1) === 'step-3') {
                    $(".btn-finish").removeClass('disabled');
                } else {
                    $(".btn-finish").addClass('disabled');
                }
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
            var Text = $(this).val();
            Text = Text.toLowerCase();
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

                    } else {

                        $("#slug").val(Text + '-' + Math.floor(Math.random() * 3) + 1);
                    }

                }
            });

        });

        $("#slug").keyup(function() {
            var Text = $(this).val();
            Text = Text.toLowerCase();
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

                        $("#slug_error").html('<b style="color:red;">' + Text +
                            '</b> has already been used<br/>');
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

        $("#attachment").on('change', function(e) {
            for (var i = 0; i < this.files.length; i++) {
                let fileBloc = $('<span/>', {
                        class: 'file-block'
                    }),
                    fileName = $('<span/>', {
                        class: 'name',
                        text: this.files.item(i).name
                    });
                fileBloc.append('<span class="file-delete"><span>+</span></span>')
                    .append(fileName);
                $("#filesList > #files-names").append(fileBloc);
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
                document.getElementById('attachment').files = dt.files;
            });
        });
    </script>

@endpush
