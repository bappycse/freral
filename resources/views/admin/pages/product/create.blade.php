@extends('admin.layouts.master')

@section('title')
Add Product
@endsection
@push('styles')

<link href="image.css" rel="stylesheet" type="text/css" />
<!-- CSS -->
<link href="https://cdn.jsdelivr.net/npm/smartwizard@5/dist/css/smart_wizard_all.min.css" rel="stylesheet"
    type="text/css" />
<!-- JavaScript -->
<script src="https://cdn.jsdelivr.net/npm/smartwizard@5/dist/js/jquery.smartWizard.min.js" type="text/javascript">
</script>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.5/css/select2.min.css" />F
<script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.5/js/select2.full.min.js"></script>

@endpush
@section('content')
<div class="row">
    <div class="col-sm-12 col-md-12">
        <ul class="breadcrumb">
            <li><a href="#">Home</a></li>
            <li><a href="#">Products</a></li>
            <li class="active">Add Products</li>
            <li class="right_log hidden-xs">
                Your IP Address ::1 <span class="hidden-sm">( Last login at: 04/11/2021 15:11 )</span> </li>
        </ul>
    </div>
</div>
<div class="box">
    <div class="box-header">
        <h2 class="blue"><i class="fa-fw fa fa-plus"></i>Add Products</h2>
    </div>
<<<<<<< HEAD
    <div class="box">
        <div class="box-header">
            <h2 class="blue"><i class="fa-fw fa fa-plus"></i>Add Products</h2>
        </div>
        <div class="box-content">
            <div class="row">
                <div class="col-lg-12">

                    <p class="introtext">Please fill in the information below. The field labels marked with * are
                        required input fields.</p>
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
                            {{-- <li>
                <a class="nav-link" href="#step-5">
                    Supplier Information
                </a>
            </li> --}}
        </ul>
=======
    <div class="box-content">
        <div class="row">
            <div class="col-lg-12">

                <p class="introtext">Please fill in the information below. The field labels marked with * are
                    required input fields.</p>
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
                        {{-- <li>
            <a class="nav-link" href="#step-5">
                Supplier Information
            </a>
        </li> --}}
                        <<<<<<< HEAD=======<<<<<<< HEAD </ul>

                            <div class="tab-content">
                                <div id="step-1" class="tab-pane" role="tabpanel">
                                    <form action="">
                                        {{-- @csrf --}}
                                        <input type="hidden" name="step" value="step_1">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <label for="product_type">Product Type</label>
                                                <select class="form-control" name="product_type" id="product_type"
                                                    required>
                                                    <option value="1">Single</option>
                                                    <option value="2">Group</option>
                                                </select>
                                                <label for="name">Product Name </label>
                                                <input class="form-control" type="text" name="name" id="name"
                                                    required>
                                                <label for="sku">SKU </label>
                                                <input class="form-control" type="text" name="sku" id="sku" required>
                                                <label for="slug">Slug </label>
                                                <input class="form-control" type="text" name="slug" id="slug"
                                                    required>
                                                <label for="product_size">Product Size </label>
                                                <select class="form-control" name="product_size_id" id="product_size"
                                                    required>
                                                    <option value="">Select One</option>
                                                    @forelse ($sizes as $size)
                                                        <option value="{{ $size->id }}">{{ $size->name }}</option>
                                                    @empty
                                                        =======
                                                        >>>>>>> f02725ff82bdfe47cad4accc058ce72dc9d655d4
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
                                            <option value="1">Single</option>
                                            <option value="2">Group</option>
                                        </select>
                                        <label for="name">Product Name </label>
                                        <input class="form-control" type="text" name="name" id="name" required>
                                        <label for="sku">SKU </label>
                                        <input class="form-control" type="text" name="sku" id="sku" required>
                                        <label for="slug">Slug </label>
                                        <input class="form-control" type="text" name="slug" id="slug" required>
                                        <label for="product_size">Product Size </label>
                                        <select class="form-control" name="product_size_id" id="product_size"
                                            required>
                                            {{-- <option value="">Select One</option> --}}
                                            @forelse ($sizes as $size)
                                                <option value="{{ $size->id }}">{{ $size->name }}</option>
                                            @empty

                                            @endforelse

                                        </select>
>>>>>>> 8c4646091d74d510bc8105b0645f7ac92084189a

                                        <label for="product_color">Product Color</label>
                                        <select class="form-control" name="product_color_id" id="product_color"
                                            required>
                                            {{-- <option value="">Select One</option> --}}
                                            @forelse ($colors as $color)
                                                <option value="{{ $color->id }}">{{ $color->name }}</option>

                                            @empty
                                                <<<<<<< HEAD=======>>>>>>> 6b22031c6755ceba46de49fb0d962b0d8b95c93f

                                            @endforelse

                                            <<<<<<< HEAD </select>

                                                <label for="product_color">Product Color</label>
                                                <select class="form-control" name="product_color_id"
                                                    id="product_color" required>
                                                    <option value="">Select One</option>
                                                    @forelse ($colors as $color)
                                                        <option value="{{ $color->id }}">{{ $color->name }}
                                                        </option>

                                                    @empty

                                                    @endforelse
                                                </select>
                                                <label for="top_selling">Top Selling</label>
                                                <select class="form-control" name="top_selling" id="top_selling"
                                                    required>
                                                    <option value="0">No</option>
                                                    <option value="1">Yes</option>
                                                </select>
                                                <label for="stock_aleart">Stock aleart</label>
                                                <input class="form-control" type="number" min="1" name="stock_aleart"
                                                    id="stock_aleart" required>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <label for="category_id">Category</label>
                                                <select class="form-control" name="category_id" multiple="multiple"
                                                    id="category_id" required>

                                                    <option value="">Select Category</option>

                                                    @forelse($catgories as $category)
                                                        <option value="{{ $category->id }}"> <strong>
                                                                {{ Str::upper($category->name) }}</strong></option>

<<<<<<< HEAD
                                @empty

                                                @endforelse

                        <div class="col-md-6">
                            <label for="category_id">Category</label>
                            <select class="form-control" name="category_id[]" multiple="" id="category_id" required>

                                <option value="">Select Category&hellip;</option>
=======
                                                        <optgroup label="Sub For {{ Str::upper($category->name) }}">

                                                            @forelse($category->subcategories as $subcategory)

                                                                <option value="{{ $subcategory->id }}">
                                                                    {{ $subcategory->name }}
                                                                </option>
                                                            @empty
                                                            @endforelse
                                                        </optgroup>

                                                    @empty
                                                    @endforelse
                                                </select>
                                            </div>
                                            <div class="col-md-6" id="response">

                                            </div>
                                        </div>


                                        <label for="bar_code">Barcode Symbology </label>
                                        <select class="form-control" name="bar_code" id="bar_code">
                                            <option value="0">Single</option>
                                            <option value="1">Group</option>
                                        </select>
                                        <label for="brand">Brand</label>
                                        <select class="form-control" name="brand_id" id="brand">
                                            @forelse ($brands as $brand)
                                                <option value="{{ $brand->id }}">{{ $brand->brand_name }}
                                                </option>
                                            @empty
                                                >>>>>>> f02725ff82bdfe47cad4accc058ce72dc9d655d4

                                            @endforelse

                                            <<<<<<< HEAD <div class="col-md-6">
                                                <label for="category_id">Category</label>
                                                <select class="form-control" name="category_id[]" multiple=""
                                                    id="category_id" required>

                                                    <option value="">Select Category&hellip;</option>

                                                    @forelse($catgories as $category)
                                                        <option value="{{ $category->id }}"> <strong>
                                                                {{ Str::upper($category->name) }}</strong></option>

                                                        {{-- <optgroup label="Sub For {{ Str::upper($category->name) }}"> --}}

                                                        @forelse($category->subcategories as $subcategory)

                                                            <option value="{{ $subcategory->id }}">&#10145;
                                                                {{ $subcategory->name }}
                                                            </option>
                                                            @forelse($subcategory->subcategories as $subsubcategory)
                                                                <option value="{{ $subsubcategory->id }}">&#10145;
                                                                    &#10145;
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

                                                {{-- <div class="col-md-6" id="response"></div> --}}


                                                <label for="bar_code">Barcode Symbology </label>
                                                <select class="form-control" name="bar_code" id="bar_code">
                                                    <option value="0">Single</option>
                                                    <option value="1">Group</option>
                                                </select>
                                                <label for="brand">Brand</label>
                                                <select class="form-control" name="brand_id" id="brand">
                                                    @forelse ($brands as $brand)
                                                        <option value="{{ $brand->id }}">{{ $brand->brand_name }}
                                                        </option>
                                                    @empty

                                                    @endforelse
                                                </select>
                                                <label for="shipping_type">Shipping Type</label>
                                                <select class="form-control" name="shipping_type" id="shipping_type"
                                                    required>
                                                    <option value="flat rate">flat rate</option>
                                                    <option value="free shipping">free shipping</option>
                                                    <option value="no free shipping">no free shipping</option>
                                                </select>
                                                <label for="flat_rate_value">Flat Rate Value</label>
                                                <input class="form-control" type="number" min="1"
                                                    name="flat_rate_value" id="flat_rate_value"
                                                    placeholder="(if shipping type is flat rate)">
                                                <label for="product_availability">Product Availability</label>
                                                <select class="form-control" name="product_availability_id"
                                                    id="product_availability" required>
                                                    {{-- <option value="0">Select One</option> --}}
                                                    @forelse ($product_availability as $iten)
                                                        <option value="{{ $iten->id }}">{{ $iten->title }}
                                                        </option>
                                                    @empty

                                                    @endforelse
                                                </select>
                                                <label for="stock_avilability">Stock Avilability</label>
                                                <select class="form-control" name="stock_avilability"
                                                    id="stock_avilability" required>
                                                    <option value="1">Yes</option>
                                                    <option value="0">No</option>
                                                </select>
                                                <label for="manufacture_country">Manufacture Country</label>
                                                <select class="form-control" name="manufacture_country_id"
                                                    id="manufacture_country" required>
                                                    @forelse ($m_countries as $m_country)

                                                        <option value="{{ $m_country->id }}">
                                                            {{ $m_country->name }}</option>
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
                                                    <label for="quantity_{{ $item->id }}">Quantity</label>
                                                    <input class="form-control" type="number" min="1"
                                                        name="quantity[]" id="quantity_{{ $item->id }}" required>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <label for="price_{{ $item->id }}">Price</label>
                                                    <input class="form-control" type="number" min="1" name="price[]"
                                                        id="price_{{ $item->id }}" required>
                                                </div>
                                                <div class="col-md-6">
                                                    <label for="offer_price_{{ $item->id }}">Offer Price</label>
                                                    <input class="form-control" type="number" min="1"
                                                        name="offer_price[]" id="offer_price_{{ $item->id }}"
                                                        required>
                                                </div>
                                            </div>
>>>>>>> 8c4646091d74d510bc8105b0645f7ac92084189a

                                            <div class="row">
                                                <div class="col-md-6">
                                                    <label for="offer_start_date_{{ $item->id }}">Offer Start
                                                        Date</label>
                                                    <input class="form-control" type="date" name="offer_start_date[]"
                                                        id="offer_start_date_{{ $item->id }}" required>
                                                </div>
                                                <div class="col-md-6">
                                                    <label for="offer_end_date_{{ $item->id }}">Offer End
                                                        Date</label>
                                                    <input class="form-control" type="date" name="offer_end_date[]"
                                                        id="offer_end_date_{{ $item->id }}" required>
                                                </div>
                                    @empty
                                                
                                @endforelse
                            </form>
                        </div>
                        =======
                        </select>
                        <label for="stock_avilability">Stock Avilability</label>
                        <select class="form-control" name="stock_avilability" id="stock_avilability" required>
                            <option value="1">Yes</option>
                            <option value="0">No</option>
                        </select>
                        <label for="manufacture_country">Manufacture Country</label>
                        <select class="form-control" name="manufacture_country_id" id="manufacture_country" required>
                            @forelse ($m_countries as $m_country)

                                <option value="{{ $m_country->id }}">{{ $m_country->name }}
                                </option>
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
                    @forelse ($warehouses as $item)
                        <div class="row">
                            <div class="col-md-6">

                                <div class="row">
                                    <div class="col-md-6">
                                        <label for="warehouse_{{ $item->id }}">Warehouse</label>
                                        <select class="form-control" name="warehouse_id"
                                            id="warehouse_{{ $item->id }}" required>

                                            <option value="{{ $item->id }}">{{ $item->name }}
                                                ({{ $item->type }})
                                            </option>

                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="quantity_{{ $item->id }}">Quantity</label>
                                        <input class="form-control" type="number" min="1" name="quantity"
                                            id="quantity_{{ $item->id }}" required>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <label for="price_{{ $item->id }}">Price</label>
                                        <input class="form-control" type="number" min="1" name="price"
                                            id="price_{{ $item->id }}" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="offer_price_{{ $item->id }}">Offer Price</label>
                                        <input class="form-control" type="number" min="1" name="offer_price"
                                            id="offer_price_{{ $item->id }}" required>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <label for="offer_start_date_{{ $item->id }}">Offer Start
                                            Date</label>
                                        <input class="form-control" type="date" name="offer_start_date"
                                            id="offer_start_date_{{ $item->id }}" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="offer_end_date_{{ $item->id }}">Offer End
                                            Date</label>
                                        <input class="form-control" type="date" name="offer_end_date"
                                            id="offer_end_date_{{ $item->id }}" required>
                                    </div>
                                </div>

                            </div>
                            <div class="col-md-6">

                                <div class="row">
                                    <div class="col-md-6">
                                        <label for="tier_price_one_{{ $item->id }}">Tier Price
                                            One</label>
                                        <input class="form-control" type="number" min="1" name="tier_price_one"
                                            id="tier_price_one_{{ $item->id }}" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="tier_quantity_one_{{ $item->id }}">Tier Quantity
                                            One</label>
                                        <input class="form-control" type="number" name="tier_quantity_one"
                                            id="tier_quantity_one_{{ $item->id }}" required>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <label for="tier_price_two_{{ $item->id }}">Tier Price
                                            Two</label>
                                        <input class="form-control" type="number" min="1" name="tier_price_two"
                                            id="tier_price_two_{{ $item->id }}" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="tier_quantity_two_{{ $item->id }}">Tier Quantity
                                            Two</label>
                                        <input class="form-control" type="number" min="1" name="tier_quantity_two"
                                            id="tier_quantity_two_{{ $item->id }}" required>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <label for="tier_price_three_{{ $item->id }}">Tier Price
                                            Three</label>
                                        <input class="form-control" type="number" min="1" name="tier_price_three"
                                            id="tier_price_three_{{ $item->id }}" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="tier_quantity_three_{{ $item->id }}">Tier Quantity
                                            Three</label>
                                        <input class="form-control" type="number" min="1" name="tier_quantity_three"
                                            id="tier_quantity_three_{{ $item->id }}" required>
                                    </div>
                                </div>


                            </div>
                        </div>
                        <hr style="border: solid 1px black;">
                    @empty

                    @endforelse
                </form>
            </div>
            <div id="step-3" class="tab-pane" role="tabpanel">
                <form action="" enctype="multipart/form-data">
                    {{-- @csrf --}}
                    <input type="hidden" name="step" value="step_3">
                    <div class="row">
                        <div class="col-md-6">
                            <label for="unit">Product Unit</label>
                            <select class="form-control" name="product_unit_id" id="unit" required>
                                <option value="0">Select One</option>

                                @forelse ($product_units as $item)
                                    <option value="{{ $item->id }}">{{ $item->name }}</option>
                                @empty
                                    <option value="">Data Not Found!</option>
                                @endforelse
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


                            <label for="tax_rate">Tax Rate </label>
                            <input class="form-control" type="number" min="1" name="tax_rate" id="tax_rate" required>
                            <label for="featured">Featured</label>
                            <input class="form-control" type="text" name="featured" id="featured" required>
                            <label for="hsn_code">HSN Code</label>
                            <input class="form-control" type="text" name="hsn_code" id="hsn_code" required>

                        </div>
                    </div>
                </form>
                =======
                <div class="col-md-6">
                    <label for="category_id">Category</label>
                    <select class="form-control" name="category_id[]" multiple="" id="category_id" required>

                        <option value="">Select Category&hellip;</option>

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

                    {{-- <div class="col-md-6" id="response"></div> --}}


                    <label for="bar_code">Barcode Symbology </label>
                    <select class="form-control" name="bar_code" id="bar_code">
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
                        <option value="flat rate">flat rate</option>
                        <option value="free shipping">free shipping</option>
                        <option value="no free shipping">no free shipping</option>
                    </select>
                    <label for="flat_rate_value">Flat Rate Value</label>
                    <input class="form-control" type="number" min="1" name="flat_rate_value" id="flat_rate_value"
                        placeholder="(if shipping type is flat rate)">
                    <label for="product_availability">Product Availability</label>
                    <select class="form-control" name="product_availability_id" id="product_availability" required>
                        {{-- <option value="0">Select One</option> --}}
                        @forelse ($product_availability as $iten)
                            <option value="{{ $iten->id }}">{{ $iten->title }}</option>
                        @empty

                        @endforelse
                    </select>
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
            <form action="" enctype="multipart/form-data">
                {{-- @csrf --}}
                <input type="hidden" name="step" value="step_2">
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
                                    <label for="quantity_{{ $item->id }}">Quantity</label>
                                    <input class="form-control" type="number" min="1" name="quantity[]"
                                        id="quantity_{{ $item->id }}" required>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <label for="price_{{ $item->id }}">Price</label>
                                    <input class="form-control" type="number" min="1" name="price[]"
                                        id="price_{{ $item->id }}" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="offer_price_{{ $item->id }}">Offer Price</label>
                                    <input class="form-control" type="number" min="1" name="offer_price[]"
                                        id="offer_price_{{ $item->id }}" required>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <label for="offer_start_date_{{ $item->id }}">Offer Start Date</label>
                                    <input class="form-control" type="date" name="offer_start_date[]"
                                        id="offer_start_date_{{ $item->id }}" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="offer_end_date_{{ $item->id }}">Offer End Date</label>
                                    <input class="form-control" type="date" name="offer_end_date[]"
                                        id="offer_end_date_{{ $item->id }}" required>
                                </div>
                            </div>

                        </div>
                        >>>>>>> f02725ff82bdfe47cad4accc058ce72dc9d655d4
                        <div class="col-md-6">

                            <div class="row">
                                <div class="col-md-6">
                                    <label for="tier_price_one_{{ $item->id }}">Tier Price One</label>
                                    <input class="form-control" type="number" min="1" name="tier_price_one[]"
                                        id="tier_price_one_{{ $item->id }}" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="tier_quantity_one_{{ $item->id }}">Tier Quantity One</label>
                                    <input class="form-control" type="number" min="1" name="tier_quantity_one[]"
                                        id="tier_quantity_one_{{ $item->id }}" required>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <label for="tier_price_two_{{ $item->id }}">Tier Price Two</label>
                                    <input class="form-control" type="number" min="1" name="tier_price_two[]"
                                        id="tier_price_two_{{ $item->id }}" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="tier_quantity_two_{{ $item->id }}">Tier Quantity Two</label>
                                    <input class="form-control" type="number" min="1" name="tier_quantity_two[]"
                                        id="tier_quantity_two_{{ $item->id }}" required>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <label for="tier_price_three_{{ $item->id }}">Tier Price Three</label>
                                    <input class="form-control" type="number" min="1" name="tier_price_three[]"
                                        id="tier_price_three_{{ $item->id }}" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="tier_quantity_three_{{ $item->id }}">Tier Quantity Three</label>
                                    <input class="form-control" type="number" min="1" name="tier_quantity_three[]"
                                        id="tier_quantity_three_{{ $item->id }}" required>
                                </div>
                            </div>


                        </div>
                    </div>

                    <hr style="border: solid 1px black;">
                @empty

                @endforelse
            </form>
        </div>
        <div id="step-3" class="tab-pane" role="tabpanel">
            <form action="" enctype="multipart/form-data">
                {{-- @csrf --}}
                <input type="hidden" name="step" value="step_3">
                <div class="row">
                    <div class="col-md-6">
                        <label for="unit">Product Unit</label>
                        <select class="form-control" name="product_unit_id" id="unit" required>
                            {{-- <option value="0">Select One</option> --}}

                            @forelse ($product_units as $item)
                                <option value="{{ $item->id }}">{{ $item->name }}</option>
                            @empty
                                <option value="">Data Not Found!</option>
                            @endforelse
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


                        <label for="tax_rate">Tax Rate </label>
                        <input class="form-control" type="number" min="1" name="tax_rate" id="tax_rate" required>
                        <label for="featured">Featured</label>
                        <input class="form-control" type="text" name="featured" id="featured" required>
                        <label for="hsn_code">HSN Code</label>
                        <input class="form-control" type="text" name="hsn_code" id="hsn_code" required>

                    </div>
                </div>
            </form>
        </div>
        <div id="step-4" class="tab-pane" role="tabpanel">
            <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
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
                            </div>
                            <div class="col-md-6">
                                <label for="group_display_type">Group Display Type</label>
                                <select class="form-control" name="group_display_type" id="group_display_type">
                                    <option value="0">Single</option>
                                    <option value="1">Group</option>
                                </select>
                                <label for="product_exp_date">Product Expired Date</label>
                                <input class="form-control" type="date" name="product_exp_date"
                                    id="product_exp_date">
                            </div>
                            <<<<<<< HEAD=======>>>>>>> 6b22031c6755ceba46de49fb0d962b0d8b95c93f
                                >>>>>>> f02725ff82bdfe47cad4accc058ce72dc9d655d4
                        </div>
                        <div id="step-4" class="tab-pane" role="tabpanel">
                            <form action="" enctype="multipart/form-data">
                                {{-- @csrf --}}
                                <input type="hidden" name="step" value="step_4">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <label for="visibility">Visibility</label>
                                                <select class="form-control" name="visibility" id="visibility"
                                                    required>
                                                    <option value="CatalogSearch">CatalogSearch</option>
                                                    <option value="Catalog">Catalog</option>
                                                </select>
                                                <label for="product_created_date">Product Created Date</label>
                                                <input class="form-control" type="date" name="product_created_date"
                                                    id="product_created_date">
                                            </div>
                                            <div class="col-md-6">
                                                <label for="group_display_type">Group Display Type</label>
                                                <select class="form-control" name="group_display_type"
                                                    id="group_display_type">
                                                    <option value="0">Single</option>
                                                    <option value="1">Group</option>
                                                </select>
                                                <label for="product_exp_date">Product Expired Date</label>
                                                <input class="form-control" type="date" name="product_exp_date"
                                                    id="product_exp_date">
                                            </div>
                                        </div>


                                        <label for="mfr_part_number">MFR Part Number</label>
                                        <input class="form-control" type="text" name="mfr_part_number"
                                            id="mfr_part_number">
                                        <label for="packaging">Packaging</label>
                                        <input class="form-control" type="text" name="packaging" id="packaging">

                                        <label for="manual">Manual</label>
                                        <input class="form-control" type="file" name="manual" id="manual">
                                        <label for="image">Product Image</label>
                                        <input class="form-control" type="file" name="image" id="image">

                                        <div class="checkbox">
                                            <label><input type="checkbox" name="hide_pos" id="hide_pos" value="">
                                                <strong>Hide in
                                                    POS
                                                    Module</strong></label>

                                        </div>
                                        <div class="checkbox">
                                            <label><input type="checkbox" name="hide_shop" value=""> <strong>Hide in
                                                    Shop
                                                    Module</strong></label>
                                        </div>

                                    </div>
                                    <div class="col-md-6">
                                        <label for="method">Description</label>
                                        <textarea name="description" id="description" cols="30" rows="10"></textarea>
                                        <label for="short_description">Short Description</label>
                                        <textarea name="short_description" id="short_description" cols="30"
                                            rows="10"></textarea>
                                        <label for="specifications">Specifications</label>
                                        <textarea name="specifications" id="specifications" cols="30"
                                            rows="10"></textarea>
                                        <label for="warning">Warning</label>
                                        <textarea name="warning" id="warning" cols="30" rows="10"></textarea>
                                    </div>
                                </div>


                            <label for="mfr_part_number">MFR Part Number</label>
                            <input class="form-control" type="text" name="mfr_part_number" id="mfr_part_number">
                            <label for="packaging">Packaging</label>
                            <input class="form-control" type="text" name="packaging" id="packaging">
                        <label for="mfr_part_number">MFR Part Number</label>
                        <input class="form-control" type="text" name="mfr_part_number" id="mfr_part_number">
                        <label for="packaging">Packaging</label>
                        <input class="form-control" type="text" name="packaging" id="packaging">


                        <label for="manual">Manual</label>
                        <input class="form-control" type="file" name="manual" id="manual">

                        <div class="checkbox">
                            <label><input type="checkbox" name="hide_pos" id="hide_pos" value=""> <strong>Hide in POS
                                    Module</strong></label>

                        </div>
                        <div class="checkbox">
                            <label><input type="checkbox" name="hide_shop" value=""> <strong>Hide in Shop
                                    Module</strong></label>
                        </div>

                        <div class="">
                            <label for="attachment">
                                <a class="btn btn-primary text-light" role="button" aria-disabled="false">+ Add Image</a>

                            </label>
                            <input type="file" name="image[]" accept=".jpg, .jpeg, .png" id="attachment"
                                style="visibility: hidden; position: absolute;" multiple />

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


<<<<<<< HEAD
                </form>
            </div>
            {{-- <div id="step-5" class="tab-pane" role="tabpanel">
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
=======
            </form>
        </div>
        {{-- <div id="step-5" class="tab-pane" role="tabpanel">
<<<<<<< HEAD
=======
>>>>>>> c780a7ec2091e86b3085ba81e726e7e4ee0de740
>>>>>>> f02725ff82bdfe47cad4accc058ce72dc9d655d4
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
>>>>>>> 8c4646091d74d510bc8105b0645f7ac92084189a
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
        </div> --}}
                    </div>
                </div>
        </div>
    </div>
<<<<<<< HEAD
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

=======
</div>
</div>
@endsection
>>>>>>> 8c4646091d74d510bc8105b0645f7ac92084189a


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

        <<
        << << < HEAD
            ===
            === = <<
            << << < HEAD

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
=======
>>>>>>> f02725ff82bdfe47cad4accc058ce72dc9d655d4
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

            // $.each($('#step-4 form').serializeArray(), function() {
            //     result[this.name] = this.value;
            // });

            // console.log(result);

            // $.ajax({
            //     type: "POST",
            //     enctype: 'multipart/form-data',
            //     url: "{{ route('admin.products.store') }}",
            //     data: result,
            //     processData: false, // Important!
            //     headers: {
            //         'X-CSRF-TOKEN': $('meta[name="_token"]').attr('content')
            //     },
            //     success: function(res) {
            //         // alert("successful post");
            //         // console.log(res);
            //         // window.location.href = "{{ route('admin.products.create') }}";
            //     }

            // });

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

        if (window.location.hash.substr(1) === 'step-3') {
            $(".btn-finish").removeClass('disabled');
        } else {
            $(".btn-finish").addClass('disabled');
        }

<<<<<<< HEAD
  <script>
        call for sub category
        $('#category_id').change(function() {
            onCategoryChange();
=======
        var result = $('#step-' + stepIndex + ' form').serialize();

        // $.each($('#step-' + stepIndex + ' form').serializeArray(), function() {
        //     result[this.name] = this.value;
        // });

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
                // console.log(res);
                /*$("#editPage").jqmHide();*/
            }
>>>>>>> 8c4646091d74d510bc8105b0645f7ac92084189a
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
<<<<<<< HEAD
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
=======
        $.each(groups, (index, v) => {
            optgroupState[id][index] = optgroupState[id][index] || false;
            optgroupState[id][index] ? $(v).siblings().show() : $(v).siblings().hide();
        })
        $('.select2-dropdown--below').css('opacity', 1);
    }, 0);
});
</script>

{{-- <script>
    call for sub category
    $('#category_id').change(function() {
        onCategoryChange();
    });

    function onCategoryChange() {
        var category_id = $("#category_id option:selected").val();
        console.log(category_id);
        $.ajax({
            type: "GET",
            url: "{{ route('admin.product.getsubcate') }}",
            data: {
                id: category_id
>>>>>>> 8c4646091d74d510bc8105b0645f7ac92084189a
            }
        }).done(function(data) {
            console.log(data);
            $("#response").html(data.html);
            $('#category_id').change(function() {
                onCategoryChange()
            });
        });
    }
</script> --}}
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