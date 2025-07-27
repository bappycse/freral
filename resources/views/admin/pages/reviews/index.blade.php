@extends('admin.layouts.master')
@section('title')
    Reviw List
    @php
        //dd($products);
    @endphp
@endsection
@section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="#">Home</a></li>
                <li><a href="#">Review</a></li>
                <li class="active">Reviews</li>
                <li class="right_log hidden-xs">
                    Your IP Address ::1 <span class="hidden-sm">( Last login at: 04/11/2021 15:11 )</span> </li>
            </ul>
        </div>
    </div>
    <div class="box">
        <div class="box-header">
            <h2 class="blue"><i class="fa-fw fa fa-folder-open"></i>Review List
            </h2>
            <div class="box-icon">
                <ul class="btn-tasks">
                    <li class="dropdown">
                        <a data-toggle="dropdown" class="dropdown-toggle" href="#">
                            <i class="icon fa fa-tasks tip" data-placement="left" title="Actions"></i>
                        </a>
                        <ul class="dropdown-menu pull-right tasks-menus" role="menu" aria-labelledby="dLabel">
                            <li>
                                <a href="#" data-toggle="modal" data-target="#addBrandModalForm">
                                    <i class="fa fa-plus"></i> Add reviews</a>
                            </li>
                            <li>
                                <a href="#" id="excel" data-action="export_excel">
                                    <i class="fa fa-file-excel-o"></i> Export to
                                    Excel file </a>
                            </li>
                            <li>
                                <a href="#" id="excel" data-action="export_excel">
                                    <i class="fa fa-file-pdf-o"></i> Download to
                                    Pdf file </a>
                            </li>
                            <li class="divider"></li>
                            <li>
                                <a href="#" id="delete" data-action="delete">
                                    <i class="fa fa-trash-o"></i> Delete
                                    reviews</a>
                            </li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
        <div class="box-content">
            <div class="row">
                <div class="col-lg-12">
                    <p class="introtext">Please use the table below to navigate
                        or filter the results. You can download the table as
                        excel and pdf.
                    </p>
                    @include('admin.alert_message')
                    <form id="filter-form" action="{{ route('admin.brands.index') }}" method="GET">

                        <table class="table">
                            <tr>
                                <th style="width: 255px">
                                    <div class="form-group">
                                        <label data-error="wrong" data-success="right" for="start_date">Per Page </label>
                                        <select class="form-control" name="per_page" onChange="getProductsByFilter()"
                                                id="per_page">
                                            <option value="">Per Page</option>
                                            <option value="10" {{ request()->per_page == '10' ? 'selected' : '' }}>10
                                            </option>
                                            <option value="25" {{ request()->per_page == '25' ? 'selected' : '' }}>25
                                            </option>
                                            <option value="50" {{ request()->per_page == '50' ? 'selected' : '' }}>50
                                            </option>
                                            <option value="100" {{ request()->per_page == '100' ? 'selected' : '' }}>100
                                            </option>
                                        </select>
                                    </div>
                                </th>

                                <th style="width: 300px"></th>
                                <th style="width: 300px"></th>
                                <th style="width: 300px">
                                    <div class="form-group">
                                        <label data-error="wrong" data-success="right" for="start_date">Search </label>
                                        <input type="text" name="keyword" value="{{ request()->keyword }}"
                                               onkeyup="getProductsByFilter()" id="keyword"
                                               class="form-control ui-autocomplete-input" placeholder="Search By name or slug"
                                               autocomplete="on">
                                    </div>
                                </th>
                            </tr>
                        </table>

                    </form>
                    <div class="">
                        <table id="examplee" class="table table-bordered table-hover table-striped reports-table">
                            <thead>
                            <tr>
                                <th style="min-width:30px; width: 30px; text-align: center;">
                                    SL
                                </th>
                                <th>
                                    Reviewer Name
                                </th>
                                <th>
                                    Product Name
                                </th>
                                <th>Description</th>
                                <th>Rating</th>
                                <th>Review Date</th>
                                <th>Status</th>
                                <th style="width:100px;">Actions</th>
                            </tr>
                            </thead>
                            <tbody role="alert" aria-live="polite" aria-relevant="all">
                                @foreach($reviews as $key=> $item)
                                    <tr>
                                        <td>{{ $key + 1 }}</td>
                                        <td>{{ $item->customer_name }}</td>
                                        <td>{{ $item->product->name ?? 'N/A' }}</td> {{-- show product name --}}
                                        <td>{{ $item->description }}</td>
                                        <td>{{ $item->rating }}</td>
                                        <td>{{ $item->review_date }}</td>
                                        <td>{{ $item->status }}</td>
                                        <td class="">
                                            <div class="text-center">
                                                <div class="btn-group text-left">
                                                    <button type="button"
                                                            class="btn btn-default btn-xs btn-primary dropdown-toggle"
                                                            data-toggle="dropdown">Actions <span class="caret"></span></button>
                                                    <ul class="dropdown-menu pull-right" role="menu">
                                                        <li>
                                                            @if ($item->status == '')
                                                                <a href="">
                                                                    <i class="fa fa-toggle-off"></i> Publish
                                                                </a>
                                                            @else
                                                                <a href="">
                                                                    <i class="fa fa-toggle-on"></i> UnPublish
                                                                </a>
                                                            @endif
                                                        </li>
                                                        <li>
                                                            @if ($item->status == '')
                                                                <a
                                                                    href="">
                                                                    <i class="fa fa-toggle-off"></i>
                                                                    Publish<small>(Eurasia)</small>
                                                                </a>
                                                            @else
                                                                <a
                                                                    href="">
                                                                    <i class="fa fa-toggle-on"></i>
                                                                    UnPublish<small>(Eurasia)</small>
                                                                </a>
                                                            @endif
                                                        </li>
                                                        <li>
                                                            <a href="javascript:void(0)" onclick="editReview({{ $item->id }})"
                                                               data-toggle="modal" data-target="#modalEditReviewForm"
                                                               class="tip" data-original-title="Edit Review">
                                                                <i class="fa fa-edit"></i> Edit Review
                                                            </a>

                                                        </li>
                                                        <li>
                                                            <a class="" href="#"
                                                               onclick="var result = confirm('Are you sure you want to delete this record?');if(result){event.preventDefault();document.getElementById('delete-form-{{ $item->id }}').submit();}">
                                                                <i class="fa fa-trash-o"></i>Delete Brand</a>
                                                                <form method="POST" id="delete-form-{{ $item->id }}"
                                                                      action="{{ route('admin.reviews.delete', [$item->id]) }}">
                                                                    {{ csrf_field() }}
                                                                    <input type="hidden" name="_method" value="DELETE">
                                                                </form>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-sm-6 col-md-6"></div>
                <div class="text-right col-sm-6 col-md-6"> </div>
            </div>
        </div>
    </div>

    {{-- Start Insert Modal --}}
    {{-- Shared Modal for Add/Edit --}}
    <div class="modal fade" id="reviewModalForm" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
         aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <form id="review_form" method="POST">
                    @csrf
                    <input type="hidden" name="_method" value="POST" id="form_method">
                    <input type="hidden" name="review_id" id="review_id">
                    <div class="modal-header">
                        <h4 class="modal-title w-100 font-weight-bold" id="reviewModalTitle">Add Review</h4>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span>&times;</span>
                        </button>
                    </div>
                    <div class="modal-body mx-3">
                        <div class="md-form mb-4">
                            <label for="type">Select Product</label>
                            <select name="product_id" id="product_id" class="form-control">
                                @foreach($products as $item)
                                    <option value="{{$item->id}}">{{$item->name}}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="md-form mb-4">
                            <label for="customer_select">Select Customer</label>
                            <select name="customer_id" id="customer_select" class="form-control">
                                @foreach($customers as $item)
                                    <option value="{{ $item->id }}" data-name="{{ $item->name }}">{{ $item->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="md-form mb-4">
                            <label for="customer_name">Customer Name</label>
                            <input type="text" name="customer_name" id="customer_name" class="form-control validate" required>
                        </div>
                        <div class="md-form mb-4">
                            <label for="description">Description</label>

                            {{-- Editable textarea for Add mode --}}
                            <textarea name="description" id="description_textarea"
                                      class="form-control" rows="5" style="display: none;"></textarea>

                            {{-- Read-only text for Edit mode --}}
                            <div id="description_plain" class="form-control"
                                 style="min-height:100px; display: none; white-space: pre-wrap; background: #f9f9f9;"></div>
                        </div>
                        <div class="md-form mb-4">
                            <label for="rating">Rating</label>
                            <div id="rating-stars" class="star-rating">
                                <span class="fa fa-star-o" data-value="1"></span>
                                <span class="fa fa-star-o" data-value="2"></span>
                                <span class="fa fa-star-o" data-value="3"></span>
                                <span class="fa fa-star-o" data-value="4"></span>
                                <span class="fa fa-star-o" data-value="5"></span>
                            </div>
                            <input type="hidden" name="rating" id="rating" value="">
                        </div>
                    </div>
                    <div class="modal-footer d-flex justify-content-center">
                        <button class="btn btn-primary" id="submitBtn">Submit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection

<style>
    .star-rating .fa {
        font-size: 24px;
        color: #ddd;
        cursor: pointer;
        transition: color 0.2s ease-in-out;
    }

    .star-rating .fa.hover,
    .star-rating .fa.selected {
        color: #ffcc00;
    }
</style>
@push('scripts')
    <script>
        $(document).ready(function () {
            $('#customer_select').on('change', function () {
                let name = $(this).find('option:selected').data('name') || '';
                $('#customer_name').val(name);
            });

            const $stars = $('#rating-stars .fa');
            $stars.on('mouseover', function () {
                let index = $(this).data('value');
                $stars.each(function (i) {
                    $(this).toggleClass('hover', i < index);
                });
            }).on('mouseout', function () {
                $stars.removeClass('hover');
            }).on('click', function () {
                let selected = $(this).data('value');
                $('#rating').val(selected);
                $stars.removeClass('selected');
                $stars.each(function (i) {
                    if (i < selected) $(this).addClass('selected');
                });
            });

            // Open Add Modal
            $('[data-target="#addBrandModalForm"]').on('click', function () {
                $('#review_form')[0].reset();
                $('#review_id').val('');
                $('#form_method').val('POST');
                $('#review_form').attr('action', "{{ route('admin.reviews.store') }}");
                $('#rating-stars .fa').removeClass('selected');
                $('#reviewModalTitle').text('Add Review');
                $('#reviewModalForm').modal('show');
            });
        });

        function editReview(id) {
            $.ajax({
                url: '/admin/reviews/edit/' + id,
                type: 'GET',
                success: function (data) {
                    console.log(data); // 👈 Inspect in browser

                    $('#product_id').val(data.product_id);
                    $('#customer_select').val(data.customer_id).trigger('change');
                    $('#customer_name').val(data.customer_name);
                    $('#description').val(data.description);

                    $('#rating').val(data.rating);
                    $('#review_id').val(data.id);
                    $('#form_method').val('PUT');
                    $('#review_form').attr('action', '/admin/reviews/update/' + id);
                    $('#reviewModalTitle').text('Edit Review');

                    let stars = $('#rating-stars .fa');
                    stars.removeClass('selected');
                    stars.each(function (i) {
                        if (i < data.rating) $(this).addClass('selected');
                    });

                    $('#reviewModalForm').modal('show');
                },
                error: function () {
                    alert('Could not load review. Try again.');
                }
            });
        }
    </script>
@endpush



