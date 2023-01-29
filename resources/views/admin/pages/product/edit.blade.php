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
        <h2 class="blue"><i class="fa-fw fa fa-plus"></i>Update Single Product</h2>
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
        </ul>

        <div class="tab-content" style="height: 690px">
            <div id="step-1" class="tab-pane" role="tabpanel">
                <form action="" id="quickForm">
                    {{-- @csrf --}}
                    <input type="hidden" name="step" value="step_1">
                    <div class="row">
                        <div class="col-md-6 descripDiv">
                            <label for="product_type">Product Type</label>
                            <select class="form-control" name="product_type" id="product_type" required>
                                <option value="1">Single</option>
                            </select>
                            <label for="name">Product Name </label>
                            <input class="form-control" type="text" name="name" id="name"
                                value="{{ $product->name }}" required>
                            <div id="name_error"></div>

                            <label for="sku">SKU </label>
                            <input class="form-control" type="text" name="sku" id="sku"
                                value="{{ $product->sku }}" required>
                            <div id="sku_error"></div>

                            <label for="slug">Slug </label>
                            <input class="form-control" type="text" name="slug" id="slug"
                                value="{{ $product->slug }}" required>
                            <div id="slug_error"></div>

                            <label for="product_size">Product Size </label>
                            <select class="form-control" name="product_size_id" id="product_size">
                                <option value=""> -----Select One----- </option>
                                @forelse ($sizes as $size)
                                    <option value="{{ $size->id }}"
                                        {{ $product->product_size_id == $size->id ? 'selected' : '' }}>{{ $size->name }}
                                    </option>
                                @empty
                                @endforelse
                            </select>

                            <label for="product_color">Product Color</label>
                            <select class="form-control" name="product_color_id" id="product_color">
                                <option value=""> -----Select One----- </option>
                                @forelse ($colors as $color)
                                    <option value="{{ $color->id }}"
                                        {{ $product->product_color_id == $color->id ? 'selected' : '' }}>
                                        {{ $color->name }}
                                    </option>

                                @empty
                                @endforelse
                            </select>

                            <label for="top_selling">Top Selling</label>
                            <select class="form-control" name="top_selling" id="top_selling" required>
                                <option value="0" {{ $product->top_selling == '0' ? 'selected' : '' }}>No</option>
                                <option value="1" {{ $product->top_selling == '1' ? 'selected' : '' }}>Yes</option>
                            </select>
                            <label for="stock_aleart">Stock aleart</label>
                            <input class="form-control set_null" type="number" min="1"
                                value="{{ $product->stock_aleart }}" name="stock_aleart" id="stock_aleart" required>
                        </div>

                        <div class="col-md-6 descripDiv">

                            <label for="category_id">Category</label>
                            <select class="form-control" name="category_id[]" multiple="" id="category_id" required>
                                @forelse ($product->categories as $item)
                                    <option value="{{ $item->id }}" selected>{{ $item->name }}</option>
                                @empty
                                @endforelse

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
                            <div class="error-msg" id="category_id_error"></div>

                            <div class="text-right">
                                {{-- @forelse ($product->categories as $item)
                                    <span class="row_status label label-info">{{ $item->name }}</span>
                                @empty
                                    <span class="row_status label label-danger">Category Not Found!</span>
                                @endforelse --}}
                            </div>

                            <label for="brand">Brand</label>
                            <select class="form-control select" name="brand_id" id="brand" required>
                                <option value=""> -----Select Brand----- </option>
                                @forelse ($brands as $brand)
                                    <option value="{{ $brand->id }}"
                                        {{ $product->brand_id == $brand->id ? 'selected' : '' }}>
                                        {{ $brand->brand_name }}
                                    </option>
                                @empty
                                @endforelse
                            </select>
                            {{-- <div class="text-right">
                                <span class="row_status label label-info">{{$product->brand ? $product->brand->brand_name : ''}}</span>
                            </div> --}}
                            <div class="error-msg" id="brand_error"></div>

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
                                        {{ $product->product_availability_id ? $iten->id : 'selected' }}>
                                        {{ $iten->title }}</option>
                                @empty
                                @endforelse
                            </select>
                            <div class="error-msg" id="product_availability_error"></div>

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
                            <div class="error-msg" id="manufacture_country_error"></div>
                            <label for="cost_price">Cost Price </label>
                            <input class="form-control set_null" name="cost_price" value="{{ $product->cost_price }}"
                                id="cost_price" />
                            {{-- <div class="error-msg" id="cost_price_error"></div> --}}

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
                            <div class="col-md-12">
                                <div class="row">
                                    <div class="col-md-6">
                                        <label for="warehouse_{{ $item->id }}">Warehouse</label>
                                        <select class="form-control" name="warehouse_id[]"
                                            id="warehouse_{{ $item->id }}" required>
                                            <option value="{{ $item->id }}">
                                                {{ $item->name }} ({{ $item->type }})
                                            </option>
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="quantity_{{ $item->id }}">Quantity</label>
                                        <input class="form-control" type="number" min="1" name="quantity[]"
                                            id="quantity_{{ $item->id }}" value="{{ @$product->productPrices[$loop->index]['quantity'] ?? 0 }}" readonly>
                                        <div class="error-msg" id="quantity_{{ $item->id }}_error"></div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="row">
                                    <div class="col-md-6">
                                        <label for="price_{{ $item->id }}">Price</label>
                                        <input class="form-control set_null" type="number" min="1" value="{{ @$product->productPrices[$loop->index]['price'] ?? 0 }}"
                                            name="price[]" id="price_{{ $item->id }}" required>
                                        <div class="error-msg" id="price_{{ $item->id }}_error"></div>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="price_2_{{ $item->id }}">Price 02</label>
                                        <input class="form-control set_null" type="number" min="1" value="{{ @$product->productPrices[$loop->index]['price_2'] ?? 0 }}"
                                            name="price_2[]" id="price_2_{{ $item->id }}" required>
                                        <div class="error-msg" id="price_2_{{ $item->id }}_error"></div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <label for="offer_price_{{ $item->id }}">Offer Price</label>
                                        <input class="form-control set_null" type="number" min="1"
                                            name="offer_price[]" value="{{ @$product->productPrices[$loop->index]['offer_price'] ?? 0 }}" id="offer_price_{{ $item->id }}">
                                        <div class="error-msg" id=""></div>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="offer_price_2_{{ $item->id }}">Offer Price 02</label>
                                        <input class="form-control set_null" type="number" min="1"
                                            name="offer_price_2[]" value="{{ @$product->productPrices[$loop->index]['offer_price_2'] ?? 0 }}" id="offer_price_2_{{ $item->id }}">
                                        <div class="error-msg" id=""></div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <label for="offer_start_date_{{ $item->id }}">Offer Start Date 01</label>
                                        <input class="form-control" type="date" name="offer_start_date[]"
                                            value="{{ @$product->productPrices[$loop->index]['offer_start_date'] ?? date('Y-m-d') }}" id="offer_start_date_{{ $item->id }}">
                                        <div class="error-msg" id=""></div>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="offer_start_date_2_{{ $item->id }}">Offer Start Date 02</label>
                                        <input class="form-control" type="date" name="offer_start_date_2[]"
                                            value="{{ @$product->productPrices[$loop->index]['offer_start_date_2'] ?? date('Y-m-d') }}" id="offer_start_date_2_{{ $item->id }}">
                                        <div class="error-msg" id=""></div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <label for="offer_end_date_{{ $item->id }}">Offer End Date 01</label>
                                        <input class="form-control" type="date" name="offer_end_date[]"
                                            value="{{ @$product->productPrices[$loop->index]['offer_end_date'] ?? date('Y-m-d') }}" id="offer_end_date_{{ $item->id }}">
                                        <div class="error-msg" id=""></div>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="offer_end_date_2_{{ $item->id }}">Offer End Date 02</label>
                                        <input class="form-control" type="date" name="offer_end_date_2[]"
                                            value="{{ @$product->productPrices[$loop->index]['offer_end_date_2'] ?? date('Y-m-d') }}" id="offer_end_date_2_{{ $item->id }}">
                                        <div class="error-msg" id=""></div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="row">
                                    <div class="col-md-6">
                                        <label for="tier_price_one_{{ $item->id }}">Tier Price One</label>
                                        <input class="form-control set_null" type="number" min="1" value="{{ @$product->productPrices[$loop->index]['tier_price_one'] ?? 0 }}"
                                            name="tier_price_one[]"  id="tier_price_one_{{ $item->id }}">
                                        <div class="error-msg" id=""></div>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="tier_quantity_one_{{ $item->id }}">Tier Quantity One</label>
                                        <input class="form-control set_null" type="number" min="1" value="{{ @$product->productPrices[$loop->index]['tier_quantity_one'] ?? 0 }}"
                                            name="tier_quantity_one[]" id="tier_quantity_one_{{ $item->id }}">
                                        <div class="error-msg" id=""></div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <label for="tier_price_two_{{ $item->id }}">Tier Price Two</label>
                                        <input class="form-control set_null" type="number" min="1" value="{{ @$product->productPrices[$loop->index]['tier_price_two'] ?? 0 }}"
                                            name="tier_price_two[]" id="tier_price_two_{{ $item->id }}">
                                        <div class="error-msg" id=""></div>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="tier_quantity_two_{{ $item->id }}">Tier Quantity Two</label>
                                        <input class="form-control set_null" type="number" min="1" value="{{ @$product->productPrices[$loop->index]['tier_quantity_two'] ?? 0 }}"
                                            name="tier_quantity_two[]" id="tier_quantity_two_{{ $item->id }}">
                                        <div class="error-msg" id=""></div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <label for="tier_price_three_{{ $item->id }}">Tier Price Three</label>
                                        <input class="form-control set_null" type="number" min="1" value="{{ @$product->productPrices[$loop->index]['tier_price_three'] ?? 0 }}"
                                            name="tier_price_three[]" id="tier_price_three_{{ $item->id }}">
                                        <div class="error-msg" id=""></div>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="tier_quantity_three_{{ $item->id }}">Tier Quantity Three</label>
                                        <input class="form-control set_null" type="number" min="1" value="{{ @$product->productPrices[$loop->index]['tier_quantity_three'] ?? 0 }}"
                                            name="tier_quantity_three[]" id="tier_quantity_three_{{ $item->id }}">
                                        <div class="error-msg" id=""></div>
                                    </div>
                                </div>
                                <div class="row"></div>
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
                                <option value="" disabled>Select One</option>

                                @forelse ($product_units as $item)
                                    <option value="{{ $item->id }}"
                                        {{ $product->product_unit_id ? $item->id : 'selected' }}>{{ $item->name }}
                                    </option>
                                @empty
                                    <option value="">Data Not Found!</option>
                                @endforelse
                            </select>
                            <div class="error-msg" id="unit_error"></div>

                            <label for="weight">Weight</label>
                            <input class="form-control" type="text" name="weight" value="{{ $product->weight }}"
                                id="weight">
                            <label for="length">length</label>
                            <input class="form-control" type="text" name="length" value="{{ $product->length }}"
                                id="length">
                            <label for="width">Width</label>
                            <input class="form-control" type="text" name="width" value="{{ $product->width }}"
                                id="width">
                            <label for="height">Height</label>
                            <input class="form-control" type="text" name="height" value="{{ $product->height }}"
                                id="height">
                        </div>
                        <div class="col-md-6">

                            <label for="tax_rate">Tax Rate </label>
                            <input class="form-control" type="number" min="1" name="tax_rate"
                                value="{{ $product->tax_rate }}" id="tax_rate">
                            <label for="featured">Featured</label>
                            <input class="form-control" type="text" name="featured" value="{{ $product->featured }}"
                                id="featured">
                            <label for="hsn_code">HSN Code</label>
                            <input class="form-control" type="text" name="hsn_code" value="{{ $product->hsn_code }}"
                                id="hsn_code">

                        </div>
                    </div>
                </form>
            </div>

            <div id="step-4" class="tab-pane" role="tabpanel">
                <form action="{{ route('admin.products.update', $product->id) }}" method="POST"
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
                                        value="{{ $product->product_created_date }}" id="product_created_date">
                                    <div class="error-msg" id="product_created_date_error"></div>

                                    <label for="visibility">Visibility</label>
                                    <select class="form-control" name="visibility" id="visibility">
                                        <option value="CatalogSearch"
                                            {{ $product->visibility == 'CatalogSearch' ? 'selected' : '' }}>
                                            CatalogSearch </option>
                                        <option value="Catalog" {{ $product->visibility == 'Catalog' ? 'selected' : '' }}>
                                            Catalog </option>
                                    </select>

                                </div>
                                <div class="col-md-6">
                                    <label for="product_exp_date">Product Expired Date</label>
                                    <input class="form-control" type="date" name="product_exp_date"
                                        value="{{ $product->product_exp_date }}" id="product_exp_date">
                                    <div class="error-msg" id="product_exp_date_error"></div>

                                    <label for="group_display_type">Group Display Type</label>
                                    <select class="form-control" name="group_display_type" id="group_display_type">
                                        <option value="0"
                                            {{ $product->group_display_type == '0' ? 'selected' : '' }}>
                                            Single</option>
                                        <option value="1"
                                            {{ $product->group_display_type == '1' ? 'selected' : '' }}>
                                            Group</option>
                                    </select>

                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <label for="mfr_part_number">MFR Part Number</label>
                                    <input class="form-control" type="text" name="mfr_part_number"
                                        value="{{ $product->mfr_part_number }}" id="mfr_part_number">
                                </div>
                                <div class="col-md-6">
                                    <label for="packaging">Packaging</label>
                                    <input class="form-control" type="text" name="packaging"
                                        value="{{ $product->packaging }}" id="packaging">
                                </div>
                            </div>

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
                                <div class="col-md-6">
                                    <label><input type="checkbox" name="hide_shop" id="hide_shop"
                                            {{ $product->hide_shop == 'true' ? 'checked' : '' }}> <strong>Hide in Shop
                                            Module</strong></label>
                                </div>
                            </div>

                            <div class="">
                                <label for="image">Images</label>
                                <input type="file" class="form-control" name="image[]"
                                    accept=".jpg, .jpeg, .png, .jfif, .gif" id="image" multiple required />
                                <span class="error-msg" id="image_error"></span>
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
                                    @if ($item->image != null)
                                        <span class="pip" id="oldImage_{{ $item->id }}">
                                            <a href="{{ @App::make('url')->to('/') . $item->image }}"
                                                data-toggle="lightbox">
                                                <img class="imageThumb"
                                                    src="{{ @App::make('url')->to('/') . $item->image }}" alt="">
                                            </a><br>
                                            <span class="remove" onclick="deleteOldImage({{ $item->id }},1)">Delete</span>
                                        </span>
                                        @php
                                            $i++;
                                        @endphp
                                    @endif

                                @empty
                                    <img class="imageThumb" src="{{ asset('admin/assets/images') }}/bg2.png"
                                        alt="">
                                @endforelse
                                <input type="hidden" id="total_image" name="total_image" value="{{ $i }}">
                            </div>

                            <div class="">
                                <label for="image_2">Images 02</label>
                                <input type="file" class="form-control" name="image_2[]"
                                    accept=".jpg, .jpeg, .png, .jfif, .gif" id="image_2" multiple required />
                                <span class="error-msg" id="image_2_error"></span>
                            </div>
                            <div id="files-area_2">
                                <span id="filesList_2">
                                    <span id="files-names_2"></span>
                                </span>
                            </div>
                            <div>
                                @php
                                    $i = 0;
                                @endphp
                                @forelse ($product->productImages as $item)
                                    @if ($item->image_2 != null)
                                        <span class="pip" id="oldImage2_{{ $item->id }}">
                                            <a href="{{ @App::make('url')->to('/') . $item->image_2 }}"
                                                data-toggle="lightbox">
                                                <img class="imageThumb"
                                                    src="{{ @App::make('url')->to('/') . $item->image_2 }}" alt="">
                                            </a><br>
                                            <span class="remove" onclick="deleteOldImage2({{ $item->id }},2)">Delete</span>
                                        </span>
                                        @php
                                            $i++;
                                        @endphp
                                    @endif
                                @empty
                                    <img class="imageThumb" src="{{ asset('admin/assets/images') }}/bg2.png"
                                        alt="">
                                @endforelse
                                <input type="hidden" id="total_image2" name="total_image2" value="{{ $i }}">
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
                // console.log("stepNumber " + stepNumber);
                // console.log("stepDirection " + stepDirection);
                // console.log("anchorObject " + anchorObject);

                switch (stepNumber) {
                    case (0):
                        if ($('#name').val() == "") {
                            $("#name_error").html('<b style="color:red;">Name field is required</b><br/>');
                            return false;
                        } else if ($('#sku').val() == "") {
                            $("#sku_error").html('<b style="color:red;">SKU field is required</b><br/>');
                            return false;

                        } else if ($('#brand').val() == "") {
                            $("#brand_error").html(
                                '<b style="color:red;">Brand field is required</b><br/>');
                            return false;
                        } else if ($('#product_availability').val() == "") {
                            $("#product_availability_error").html(
                                '<b style="color:red;">Product Availability field is required</b><br/>');
                            return false;
                        } else if ($('#manufacture_country').val() == "") {
                            $("#manufacture_country_error").html(
                                '<b style="color:red;">Manufacture Country field is required</b><br/>');
                            return false;
                        } else {
                            return true;
                        }
                        break;

                    case (1):
                        if ($('#quantity_1').val() == "") {
                            $("#quantity_1_error").html(
                                '<b style="color:red;">Quantity field is required</b><br/>');
                            return false;
                        } else if ($('#price_1').val() == "") {
                            $("#price_1_error").html(
                                '<b style="color:red;">Price field is required</b><br/>');
                            return false;
                        } else if ($('#quantity_2').val() == "") {
                            $("#quantity_2_error").html(
                                '<b style="color:red;">Quantity field is required</b><br/>');
                            return false;
                        } else if ($('#price_2').val() == "") {
                            $("#price_2_error").html(
                                '<b style="color:red;">Price field is required</b><br/>');
                            return false;
                        } else if ($('#quantity_3').val() == "") {
                            $("#quantity_3_error").html(
                                '<b style="color:red;">Quantity field is required</b><br/>');
                            return false;
                        } else if ($('#price_3').val() == "") {
                            $("#price_3_error").html(
                                '<b style="color:red;">Price field is required</b><br/>');
                            return false;
                        } else if ($('#quantity_4').val() == "") {
                            $("#quantity_4_error").html(
                                '<b style="color:red;">Quantity field is required</b><br/>');
                            return false;
                        } else if ($('#price_4').val() == "") {
                            $("#price_4_error").html(
                                '<b style="color:red;">Price field is required</b><br/>');
                            return false;
                        } else {
                            return true;
                        }
                        break;

                    case (2):
                        if ($('#unit').val() == "") {
                            $("#unit_error").html('<b style="color:red;">Unit field is required</b><br/>');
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
                // console.log("stepIndex " + stepIndex);
                // console.log("stepDirection " + stepDirection);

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
                // console.log(result);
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
                        // JSON.stringify(console.log(res));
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
                        // $("#sku").val(sku);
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
    const dt_2 = new DataTransfer(); // Permet de manipuler les fichiers de l'input file
    $(document).ready(function() {
        if (window.File && window.FileList && window.FileReader) {
            $("#image_2").on('change', function(e) {
                var files = e.target.files,
                    filesLength = files.length,
                    image_url = e.target.result;
                for (var i = 0; i < this.files.length; i++) {
                    var f = files[i]
                    let fileBloc_2 = $('<span/>', {
                            class: 'file-block'
                        }),
                        fileName_2 = $('<span/>', {
                            class: 'name',
                        });
                    var fileReader_2 = new FileReader();
                    fileReader_2.onload = (function(e) {
                        fileBloc_2.append(
                                `<span class="pip">
                                    <img class="imageThumb" src="${e.target.result}" title="${e.target.name}"/><br/>
                                    <span class="remove file-delete_2">Remove</span>
                                </span>`
                            )
                            .append(fileName_2);
                        $("#filesList_2 > #files-names_2").append(fileBloc_2);
                    });
                    fileReader_2.readAsDataURL(f);

                };
                // Ajout des fichiers dans l'objet DataTransfer
                for (let file of this.files) {
                    dt_2.items.add(file);
                }
                // Mise à jour des fichiers de l'input file après ajout
                this.files = dt_2.files;

                // EventListener pour le bouton de suppression créé
                $('span.file-delete_2').click(function() {
                    let name = $(this).next('span.name').text();
                    // Supprimer l'affichage du nom de fichier
                    $(this).parent().remove();
                    for (let i = 0; i < dt_2.items.length; i++) {
                        // Correspondance du fichier et du nom
                        if (name === dt_2.items[i].getAsFile().name) {
                            // Suppression du fichier dans l'objet DataTransfer
                            dt_2.items.remove(i);
                            continue;
                        }
                    }
                    // Mise à jour des fichiers de l'input file après suppression
                    document.getElementById('image_2').files = dt_2.files;
                });
            });
        } else {
            alert("Your browser doesn't support to File API")
        }
    });
</script>
    <script>
        // Delete old Image from database
        function deleteOldImage(Id,webId) {
            var totalImage = $("#total_image").val();
            // alert(totalImage);
            if (totalImage > 1) {
                $.ajax({
                    type: "POST",
                    url: "{{ route('admin.remove.product.image') }}",
                    data: {
                        id: Id,
                        web_id: webId,
                    },
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="_token"]').attr('content')
                    },
                    success: function(response) {
                        alert("Image delete successfull");
                        // console.log(response);
                        $("#total_image").val(totalImage - 1);
                    }
                });
                $("#oldImage_" + Id).remove();
            }
        }
        function deleteOldImage2(Id,webId) {
            var totalImage2 = $("#total_image2").val();
            // alert(totalImage);
            if (totalImage2 > 1) {
                $.ajax({
                    type: "POST",
                    url: "{{ route('admin.remove.product.image') }}",
                    data: {
                        id: Id,
                        web_id: webId,
                    },
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="_token"]').attr('content')
                    },
                    success: function(response) {
                        alert("Image delete successfull");
                        // console.log(response);
                        $("#total_image2").val(totalImage2 - 1);
                    }
                });
                $("#oldImage2_" + Id).remove();
            }
        }
    </script>
@endpush
