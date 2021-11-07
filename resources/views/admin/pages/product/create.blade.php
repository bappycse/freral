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
                    Category Information
                </a>
            </li>
            <li>
                <a class="nav-link" href="#step-3">
                    Product Unit Information
                </a>
            </li>
            <li>
                <a class="nav-link" href="#step-4">
                    Product TAX Information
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
                    @csrf
                    <input type="hidden" name="step" id="step" value="step_1">
                    <div class="row">
                        <div class="col-md-6">
                            <label for="product_type">Product Type</label>
                            <select class="form-control" name="product_type" id="product_type" required>
                                <option value="0">Single</option>
                                <option value="1">Group</option>
                            </select>
                            <label for="productt_name">Product Name </label>
                            <input class="form-control" type="text" name="product_name" id="product_name" required>
                            <label for="product_sku">SKU </label>
                            <input class="form-control" type="text" name="product_sku" id="product_sku" required>
                            <label for="product_slug">Slug </label>
                            <input class="form-control" type="text" name="product_slug" id="product_slug" required>
                        </div>
                        <div class="col-md-6">
                            <label for="">Secondary Name</label>
                            <input class="form-control" type="text" name="product_secondary_name" id="product_secondary_name">
                            <label for="">Weight (kg)</label>
                            <input class="form-control" type="text" name="product_kg" id="product_kg">
                            <label for="barcode">Barcode Symbology </label>
                            <select class="form-control" name="barcode" id="barcode">
                                <option value="0">Single</option>
                                <option value="1">Group</option>
                            </select>
                            <label for="brand">Brand</label>
                            <select class="form-control" name="brand" id="brand">
                                @forelse ($brands as $brand)
                                    <option value="{{ $brand->id }}">{{ $brand->brand_name }}</option>
                                @empty

                                @endforelse
                            </select>
                        </div>
                    </div>
                </form>
            </div>
            <div id="step-2" class="tab-pane" role="tabpanel">
                <form action="">
                    @csrf
                    <input type="hidden" name="step" id="step" value="step_2">
                    <div class="row">
                        <div class="col-md-6">
                            <label for="category">Category</label>
                            <select class="form-control" name="category" id="category" required>
                                @forelse ($catgories as $catgory)

                                    <option value="{{ $catgory->id }}">{{ $catgory->name }}</option>
                                @empty

                                @endforelse
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="">Sub Category</label>
                            <select class="form-control" name="sub_category" id="sub_category" required>
                                <option value="0">Single</option>
                                <option value="1">Group</option>
                            </select>
                        </div>

                    </div>


                </form>
            </div>
            <div id="step-3" class="tab-pane" role="tabpanel">
                <form action="">
                    @csrf
                    <input type="hidden" name="step" id="step" value="step_3">
                    <div class="row">
                        <div class="col-md-6">
                            <label for="unit">Product Unit</label>
                            <select class="form-control" name="unit" id="unit" required>
                                <option value="0">Single</option>
                                <option value="1">Group</option>
                            </select>
                            <label for="sale_unit">Default Sale Unit</label>
                            <select class="form-control" name="sale_unit" id="sale_unit" required>
                                <option value="0">Single</option>
                                <option value="1">Group</option>
                            </select>
                            <label for="purchase_unit">Default Purchase Unit</label>
                            <select class="form-control" name="purchase_unit" id="purchase_unit" required>
                                <option value="0">Single</option>
                                <option value="1">Group</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="product_cost">Product Cost </label>
                            <input class="form-control" type="text" name="product_cost" id="product_cost" required>
                            <label for="product_price">Product Price </label>
                            <input class="form-control" type="text" name="product_price" id="product_price" required>
                            <label><input name="promotion" type="checkbox" id="" value="">Promotion</label>

                        </div>
                    </div>
                </form>
            </div>
            <div id="step-6" class="tab-pane" role="tabpanel">
                <form action="">
                    @csrf
                    <input type="hidden" name="step" id="step" value="step_4">
                    <div class="row">
                        <div class="col-md-6">
                            <label for="tax">Product Tax</label>
                            <select class="form-control" name="tax" id="tax">
                                <option value="0">Single</option>
                                <option value="1">Group</option>
                            </select>
                            <label for="method">Tax Method</label>
                            <select class="form-control" name="method" id="method">
                                <option value="0">Single</option>
                                <option value="1">Group</option>
                            </select>
                            <label for="alert">Alert Quantity</label>
                            <input class="form-control" type="text" name="alert" id="alert">
                            <label for="product_image">Product Image</label>
                            <input class="form-control" type="file" name="product_image" id="product_image">
                            <label for="product_gallery_image">Product Gallery Images</label>
                            <input class="form-control" type="file" name="product_gallery_image"
                                id="product_gallery_image">
                            <div class="checkbox">
                                <label><input type="checkbox" value=""> <strong>Featured (Shop homepage
                                        listing)</strong></label>
                            </div>
                            <div class="checkbox">
                                <label><input type="checkbox" value=""> <strong>Hide in POS Module</strong></label>

                            </div>
                            <div class="checkbox">
                                <label><input type="checkbox" value=""> <strong>Hide in Shop Module</strong></label>
                            </div>
                            <div class="checkbox">
                                <label><input type="checkbox" value=""> <strong>Custom Fields</strong></label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label for="product_details">Product Details</label>
                            <textarea name="product_details" id="product_details" cols="30" rows="10"></textarea>
                            <label for="product_details_for_invoice">Product details for invoice</label>
                            <textarea name="product_details_for_invoice" id="product_details_for_invoice" cols="30"
                                rows="10"></textarea>
                        </div>
                    </div>


                </form>
            </div>
            <div id="step-5" class="tab-pane" role="tabpanel">
                <form action="">
                    @csrf
                    <input type="hidden" name="step" id="step" value="step_5">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="checkbox">
                                <label><input type="checkbox" value=""> <strong>This product has multiple variants</strong>
                                    e.g.
                                    Multiple Sizes and/or Colors</label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label for="supplie">Supplier</label>
                            <select class="form-control" name="supplie" id="supplie">
                                <option value="0">Single</option>
                                <option value="1">Group</option>
                            </select>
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
                    alert('Finish Clicked');
                    // console.log('ok'); 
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
                //    console.log('ok'); 
                // $.ajax({
                //     type: 'POST',
                //     url: 'admin/products',
                //     data: $('#classEditForm').serialize(),
                //     cache: false,
                //     success: function() {
                //         alert("successful post");
                //         /*$("#editPage").jqmHide();*/
                //     }

                // });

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

                // Read data value from the anchor element
                // var repo = anchorObject.data('repo');
                // var ajaxURL = "https://api.npms.io/v2/package/" + repo;

                // var data = $('#step-' + stepIndex + ' form').serializeArray();

                var result = {};
                $.each($('#step-' + stepIndex + ' form').serializeArray(), function() {
                    result[this.name] = this.value;
                });
                   
                // Return a promise object
                return new Promise((resolve, reject) => {

                    // Ajax call to fetch your content
                    method: "POST",
                    $.ajax({
                        type: 'POST',
                        url: "{{ route('admin.products.store') }}",
                        data: result,
                        cache: false,
                        success: function(res) {
                            // alert("successful post");
                            /*$("#editPage").jqmHide();*/
                            console.log(res);
                        }

                    });
                });
            });


            // SmartWizard initialize
            $('#smartwizard').smartWizard();


        });
    </script>
@endpush
