@extends('admin.layouts.master')
@section('title')
Brand List
@endsection
@section('content')
<div class="row">
   <div class="col-sm-12 col-md-12">
       <ul class="breadcrumb">
           <li><a href="#">Home</a></li><li><a href="#">Brands</a></li><li class="active">Brands List</li><li class="right_log hidden-xs">
               Your IP Address ::1 <span class="hidden-sm">( Last login at: 04/11/2021 15:11  )</span>                            </li>
       </ul>
   </div>
</div>
<div class="box">
   <div class="box-header">
      <h2 class="blue"><i class="fa-fw fa fa-folder-open"></i>Brand
      </h2>
      <div class="box-icon">
         <ul class="btn-tasks">
            <li class="dropdown">
               <a data-toggle="dropdown" class="dropdown-toggle" href="#">
               <i class="icon fa fa-tasks tip" data-placement="left" title="Actions"></i>
               </a>
               <ul class="dropdown-menu pull-right tasks-menus" role="menu" aria-labelledby="dLabel">
                  <li>
<<<<<<< HEAD
                     <a href="#" data-toggle="modal" data-target="#modalBrandsForm">
=======
                     <a href="#" data-toggle="modal" data-target="#addBrandModalForm">
>>>>>>> 233a1305556dd8abe6a13a7af009b31792356cbf
                     <i class="fa fa-plus"></i> Add Brands </a>
                  </li>
                  <li>
                     <a href="admin/system_settings/import_categories" data-toggle="modal"
                        data-target="#myModal">
                     <i class="fa fa-plus"></i> Import Brands
                     </a>
                  </li>
                  <li>
                     <a href="#" id="excel" data-action="export_excel">
                     <i class="fa fa-file-excel-o"></i> Export to
                     Excel file </a>
                  </li>
                  <li class="divider"></li>
                  <li>
                     <a href="#" id="delete" data-action="delete">
                     <i class="fa fa-trash-o"></i> Delete
                     Brands </a>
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
            <div class="table-responsive">
               <table id="example" class="table table-bordered table-hover table-striped reports-table">
                  <thead>
                     <tr>
                        <th style="min-width:30px; width: 30px; text-align: center;">
                           <input class="checkbox checkth" type="checkbox" name="check" />
                        </th>
                        <th style="min-width:40px; width: 40px; text-align: center;">
                           Logo 
                        </th>
                        <th>Code</th>
                        <th>Name</th>
                        <th>Slug</th>
                        <th>Description</th>
                        <th style="width:100px;">Actions</th>
                     </tr>
                  </thead>
                  <tbody role="alert" aria-live="polite" aria-relevant="all">
                     @foreach ($brands as $brand)
                     <tr>
                        <td class="">
                           <div class="text-center">
                              <div class="icheckbox_square-blue" style="position: relative;"
                                 aria-checked="false" aria-disabled="false"><input
                                 class="checkbox multi-select input-xs" type="checkbox" name="val[]"
                                 value="110"
                                 style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255) none repeat scroll 0% 0%; border: 0px none; opacity: 0;">
                                 <ins class="iCheck-helper" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255) none repeat scroll 0% 0%; border: 0px none; opacity: 0;"></ins>
                              </div>
                           </div>
                        </td>
                        <td class="">
                           <div class="text-center">
                              <a href="{{ asset('storage/images/brand') }}/{{ $brand->logo }}"
                                 data-toggle="lightbox"><img
                                 src="{{ asset('storage/images/brand') }}/{{ $brand->logo }}"
                                 alt="" style="width:30px; height:30px;"></a>
                           </div>
                        </td>
                        <td class="">78</td>
                        <td class=" sorting_1">{{ $brand->brand_name }}</td>
                        <td class="">{{ $brand->slug }}</td>
                        <td class="">{{ Str::limit($brand->logo_description, 50) }}</td>
                        <td class="">
                           <div class="text-center">
                              <a href=""
                                 title="" class="tip" data-original-title="Print Barcodes"><i
                                 class="fa fa-print"></i>
                              </a>
                              <a href="" onclick="editBrandModal({{ $brand->id }})" data-toggle="modal"
<<<<<<< HEAD
                                 data-target="#modalEditForm" class="tip"
                                 data-original-title="Edit Brand"><i class="fa fa-edit"></i>
=======
                                 data-target="#modalEditBrandForm" class="tip"
                                 data-original-title="Edit Category"><i class="fa fa-edit"></i>
>>>>>>> 233a1305556dd8abe6a13a7af009b31792356cbf
                              </a>
                              <a class="" href="#" onclick="
                                 var result = confirm('Are you sure you want to delete this record?');
                                 if(result){
                                 event.preventDefault();
                                 document.getElementById('delete-form-{{ $brand->id }}').submit();
                                 }">
                              <i class="fa fa-trash-o"></i>
                              </a>
                              <form method="POST" id="delete-form-{{ $brand->id }}"
                                 action="{{ route('admin.brands.destroy', [$brand->id]) }}">
                                 {{ csrf_field() }}
                                 <input type="hidden" name="_method" value="DELETE">
                              </form>
                           </div>
                        </td>
                     </tr>
                     @endforeach
                  </tbody>
               </table>
            </div>
         </div>
      </div>
   </div>
</div>

{{-- Start Insert Modal --}}
<<<<<<< HEAD
<div class="modal fade" id="modalBrandsForm" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
=======
<div class="modal fade" id="addBrandModalForm" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
>>>>>>> 233a1305556dd8abe6a13a7af009b31792356cbf
   aria-hidden="true">
   <div class="modal-dialog" role="document">
      <div class="modal-content">
         <div class="modal-header">
            <h4 class="modal-title w-100 font-weight-bold">Add Brand</h4>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
            </button>
         </div>
         <div class="modal-body mx-6">
            <p>Please update the information below. The field labels marked with * are required input fields.</p>
         </div>
         
         <form action="{{ route('admin.brands.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="modal-body mx-3">
               <div class="md-form mb-5">
                  <label data-error="wrong" data-success="right" for="code">Code</label>
                  <input type="text" id="code" name="code" class="form-control validate">
               </div>
               <div class="md-form mb-4">
                  <label data-error="wrong" data-success="right" for="brand_name">Name</label>
                  <input type="text" name="brand_name" id="brand_name" class="form-control validate" required>
               </div>
               <div class="md-form mb-4">
                  <label data-error="wrong" data-success="right" for="slug">Slug</label>
                  <input type="text" name="slug" id="slug" class="form-control validate" required>
               </div>
               <div class="md-form mb-4">
                  <label data-error="wrong" data-success="right" for="logo_description">Description</label>
                  <textarea name="logo_description" id="logo_description" cols="30" rows="10"></textarea>
              </div>
               <div class="md-form mb-4">
                  {{-- <label data-error="wrong" data-success="right" for="form2">Image</label>
                  <input type="file" name="image" class="form-control"> --}}
                  <label for="logo">Logo</label>
                  <input type="file" id="logo" name="logo" class="form-control">
               </div>
            </div>
            <div class="modal-footer d-flex justify-content-center">
               <button class="btn btn-primary">Add Brand</button>
            </div>
         </form>
      </div>
   </div>
</div>
{{-- End Insert Modal --}}

{{-- Start Edit Modal --}}
<div class="modal fade" id="modalEditBrandForm" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
   aria-hidden="true">
   <div class="modal-dialog" role="document">
      <div class="modal-content">
         <div class="modal-header">
            <h4 class="modal-title w-100 font-weight-bold">Add Brand</h4>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
            </button>
         </div>
         <div class="modal-body mx-6">
            <p>Please update the information below. The field labels marked with * are required input fields.</p>
         </div>

         {{-- Start Update Modal --}}
<<<<<<< HEAD
         <div id="BrandUpdateFormModal">
=======
         <div id="UpdateBrandFormModal">
>>>>>>> 233a1305556dd8abe6a13a7af009b31792356cbf
         </div>

         {{-- End Update Modal --}}
      </div>
   </div>
</div>
{{-- End Edit Modal --}}

@endsection
@push('scripts')
<script>
   function editBrandModal(brandId) {
       // console.log(brandId);
       $.ajax({
               url: '{{ URL::route('admin.brands.edit', 'brandId') }}',
               type: 'GET',
               data: {
                   id: brandId
               },
   
           })
   
           .done(function(data) {
   
               // $("#slug").val(data.slug);
               // $("#show_image").html(
               //     `<img src="admin/images/brand/${data.image}" width="100" class="img-fluid img-thumbnail">`);
   
<<<<<<< HEAD
               $("#BrandUpdateFormModal").html(data.html);
=======
               $("#UpdateBrandFormModal").html(data.html);
>>>>>>> 233a1305556dd8abe6a13a7af009b31792356cbf
               console.log(data);
   
           })
           .fail(function(jqXHR, ajaxOptions, thrownError) {
               alert("server not responding....");
           })
   }
   $(document).ready(function() {
            var table = $('#example').DataTable({
                responsive: true
            });

            new $.fn.dataTable.FixedHeader(table);
        });
</script>
@endpush
