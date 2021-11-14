@extends('admin.layouts.master')
@section('title')
Product List
@endsection
@section('content')
<div class="box">
   <div class="box-header">
      <h2 class="blue"><i class="fa-fw fa fa-folder-open"></i>Products (All Warehouses)
      </h2>
      <div class="box-icon">
         <ul class="btn-tasks">
            <li class="dropdown">
               <a data-toggle="dropdown" class="dropdown-toggle" href="#">
               <i class="icon fa fa-tasks tip" data-placement="left" title="Actions"></i>
               </a>
               <ul class="dropdown-menu pull-right tasks-menus" role="menu" aria-labelledby="dLabel">

                  <li>
                     <a href="{{route('admin.products.create')}}"
                     >
                     <i class="fa fa-plus"></i> Add Products </a>
                  </li>
                  <li>
                     <a href="admin/system_settings/import_categories" data-toggle="modal"
                        data-target="#myModal">
                     <i class="fa fa-plus"></i> Import Product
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
                     Products </a>
                  </li>
               </ul>
            </li>
         </ul>
      </div>
   </div>
   <div class="box-content">
      
   </div>
</div>

@endsection
