<div id="sidebar-left">
    <div class="sidebar-nav nav-collapse collapse navbar-collapse" id="sidebar_menu">
        <ul class="nav main-menu">

            @hasanyrole('SuperAdmin')
                <li class="{{ request()->is('admin/dashboard') ? 'active' : '' }}">
                    <a href="{{ route('admin.dashboard') }}"> <i class="fa fa-dashboard"></i>
                        <span class="text">Dashboard</span> </a>
                </li>
            @else
            @endhasanyrole

            @hasanyrole('SuperAdmin')
                <li
                    class="{{ request()->is('admin/products*') || request()->is('admin/group-products*') || request()->is('admin/product/quantity_adjustments') || request()->is('admin/product/quantity_adjustments/create') || request()->is('admin/product/count_stock') || request()->is('admin/product/stock_counts') || request()->is('admin/group-products') || request()->is('admin/product/stock-notify') ? 'active' : '' }}">
                    <a class="dropmenu" href="#"> <i class="fa fa-barcode"></i> <span class="text">Products
                        </span> <span class="chevron closed"></span> </a>
                    <ul
                        style="{{ request()->is('admin/products*') || request()->is('admin/group-products*') || request()->is('admin/product/quantity_adjustments') || request()->is('admin/product/quantity_adjustments/create') || request()->is('admin/product/count_stock') || request()->is('admin/product/stock_counts') || request()->is('admin/group-products') || request()->is('admin/product/stock-notify') ? 'display: block' : 'display: none' }}">
                        <li id="" class="{{ request()->is('admin/products') ? 'active' : '' }}">
                            <a class="submenu " href="{{ route('admin.products.index') }}"> <i class="fa fa-list"></i> <span
                                    class="text">List Products</span> </a>
                        </li>
                        <li id="" class="{{ request()->is('admin/products/create') ? 'active' : '' }}">
                            <a class="submenu" href="{{ route('admin.products.create') }}"> <i
                                    class="fa fa-plus-circle"></i> <span class="text">Add Product</span> </a>
                        </li>
                        <li id="" class="{{ request()->is('admin/group-products') ? 'active' : '' }}">
                            <a class="submenu " href="{{ route('admin.group-products.index') }}"> <i class="fa fa-list"></i>
                                <span class="text">List Group Products</span>
                            </a>
                        </li>
                        <li id="" class="{{ request()->is('admin/group-products/create') ? 'active' : '' }}">
                            <a class="submenu" href="{{ route('admin.group-products.create') }}"> <i
                                    class="fa fa-plus-circle"></i> <span class="text">Add Group Product</span>
                            </a>
                        </li>
                        <li id=""
                            class="{{ request()->is('admin/product/quantity_adjustments') ? 'active' : '' }}">
                            <a class="submenu" href="{{ route('admin.quantity_adjustments.index') }}"> <i
                                    class="fa fa-list"></i> <span class="text">Quantity Adjustments</span>
                            </a>
                        </li>
                        <li id=""
                            class="{{ request()->is('admin/product/quantity_adjustments/create') ? 'active' : '' }}">
                            <a class="submenu" href="{{ route('admin.quantity_adjustments.create') }}"> <i
                                    class="fa fa-plus-circle"></i> <span class="text">Add Adjustment</span>
                            </a>
                        </li>
                        <li id="" class="{{ request()->is('admin/product/stock-notify') ? 'active' : '' }}">
                            <a class="submenu" href="{{ route('admin.product.stock_notify') }}"> <i class="fa fa-list"></i>
                                <span class="text">Stock Notified Products</span>
                            </a>
                        </li>

                        {{-- <li id="products_import_csv">
                            <a class="submenu" href="#"> <i class="fa fa-file-text"></i> <span
                                    class="text"> Import Products</span> </a>
                        </li>
                        <li id="products_print_barcodes">
                            <a class="submenu" href="#"> <i class="fa fa-tags"></i> <span class="text">
                                    Print Barcode/Label</span> </a>
                        </li> --}}
                        {{-- <li id="products_stock_counts"
                            class="{{ request()->is('admin/product/stock_counts') ? 'active' : '' }}">
                            <a class="submenu" href="{{ route('admin.product.stock_counts') }}"> <i
                                    class="fa fa-list-ol"></i> <span class="text"> Stock Counts</span> </a>
                        </li>
                        <li id="products_count_stock"
                            class="{{ request()->is('admin/product/count_stock') ? 'active' : '' }}">
                            <a class="submenu" href="{{ route('admin.product.count_stock') }}"> <i
                                    class="fa fa-plus-circle"></i> <span class="text"> Count Stock</span> </a>
                        </li> --}}

                    </ul>
                </li>
            @else
            @endhasanyrole
            @hasanyrole('SuperAdmin')
                <li
                    class="{{ request()->is('admin/purchase') || request()->is('admin/purchase/create') || request()->is('admin/people/supplier-payment') ? 'active' : '' }}">
                    <a class="dropmenu" href="#"> <i class="fa fa-star"></i>
                        <span class="text">Purchases </span>
                        <span class="chevron closed"></span> </a>
                    <ul
                        style="{{ request()->is('admin/purchase') || request()->is('admin/purchase/create') || request()->is('admin/people/supplier-payment') ? 'display: block' : 'display: none' }}">

                        <li class="{{ request()->is('admin/purchase') ? 'active' : '' }}">
                            <a class="submenu" href="{{ route('admin.purchase.index') }}"> <i class="fa fa-list-ul"></i>
                                <span class="text">List Purchases</span> </a>
                        </li>
                        <li class="{{ request()->is('admin/purchase/create') ? 'active' : '' }}">
                            <a class="submenu" href="{{ route('admin.purchase.create') }}"> <i
                                    class="fa fa-plus-circle"></i> <span class="text">Invoice Purchases</span> </a>
                        </li>
                        <li class="{{ request()->is('admin/people/supplier-payment') ? 'active' : '' }}">
                            <a class="submenu" href="{{ route('admin.supplier-payment.index') }}"> <i
                                    class="fa fa-money"></i> <span class="text">Supplier Payments</span>
                            </a>
                        </li>
                        {{-- <li id="purchases_purchase_by_csv">
                            <a class="submenu" href="#"> <i class="fa fa-plus-circle"></i> <span
                                    class="text"> Add Purchase by CSV</span> </a>
                        </li> --}}

                    </ul>
                </li>
            @else
            @endhasanyrole
            @hasanyrole('SuperAdmin')
                <li class="{{ request()->is('admin/purchase-return*') ? 'active' : '' }}">
                    <a class="dropmenu" href="#"> <i class="fa fa-star-o"></i>
                        <span class="text">Purchase Returns</span>
                        <span class="chevron closed"></span> </a>
                    <ul style="{{ request()->is('admin/purchase-return*') ? 'display: block' : 'display: none' }}">
                        <li class="{{ request()->is('admin/purchase-return') ? 'active' : '' }}">
                            <a class="submenu" href="{{ route('admin.purchase-return.index') }}"> <i
                                    class="fa fa-list-ul"></i> <span class="text">List Purchase Returns</span>
                            </a>
                        </li>
                        <li class="{{ request()->is('admin/purchase-return/create') ? 'active' : '' }}">
                            <a class="submenu" href="{{ route('admin.purchase-return.create') }}"> <i
                                    class="fa fa-plus-circle"></i> <span class="text">Add Purchase
                                    Return</span> </a>
                        </li>
                        <li class="{{ request()->is('admin/purchase-return-single-product') ? 'active' : '' }}">
                            <a class="submenu" href="{{ route('admin.add.purchase_return_by_single_product') }}"> <i
                                    class="fa fa-plus-circle"></i> <span class="text">Add Product Purchase
                                    Return</span> </a>
                        </li>

                    </ul>
                </li>
            @else
            @endhasanyrole
            @hasanyrole('SuperAdmin')
                <li class="{{ request()->is('admin/transfer*') ? 'active' : '' }}">
                    <a class="dropmenu" href="#"> <i class="fa fa-retweet"></i>
                        <span class="text">Transfers </span><span class="chevron closed"></span> </a>
                    <ul style="{{ request()->is('admin/transfer*') ? 'display: block' : 'display: none' }}">
                        <li id="" class="{{ request()->is('admin/transfer') ? 'active' : '' }}">
                            <a class="submenu" href="{{ route('admin.transfer.index') }}"> <i class="fa fa-list-ul"></i>
                                <span class="text">List Transfer</span>
                            </a>
                        </li>
                        <li id="" class="{{ request()->is('admin/transfer/create') ? 'active' : '' }}">
                            <a class="submenu" href="{{ route('admin.transfer.create') }}"> <i
                                    class="fa fa-plus-circle"></i>
                                <span class="text">Add Transfer </span>
                            </a>
                        </li>

                    </ul>
                </li>
            @else
            @endhasanyrole

            @hasanyrole('SuperAdmin')
                <li
                    class="{{ (request()->is('admin/sales/list') || request()->is('admin/sales/add') || request()->is('admin/people/customers-payment') ? 'active' : '' || request()->is('admin/pos*')) ? 'active' : '' }} ">
                    <a class="dropmenu" href="#"> <i class="fa fa-heart"></i>
                        <span class="text">Sales</span><span class="chevron closed"></span> </a>
                    <ul
                        style="{{ request()->is('admin/sales/list') || request()->is('admin/sales/add') || request()->is('admin/people/customers-payment') || request()->is('admin/pos*') ? 'display: block' : 'display: none' }}">
                        <li id=""
                            class="{{ request()->is('admin/sales/list') || request()->is('admin/sales/view/' . Request::segment(4)) ? 'active' : '' }}">
                            <a class="submenu" href="{{ route('admin.sales.index') }}"> <i class="fa fa-list"></i> <span
                                    class="text">List Sales</span> </a>
                        </li>
                        <li id="" class="{{ request()->is('admin/sales/add') ? 'active' : '' }}">
                            <a class="submenu" href="{{ route('admin.sales.add') }}"> <i class="fa fa-plus-circle"></i>
                                <span class="text">Add Sale</span> </a>
                        </li>
                        <li id="" class="{{ request()->is('admin/people/customers-payment') ? 'active' : '' }}">
                            <a class="submenu" href="{{ route('admin.customers-payment.index') }}"> <i
                                    class="fa fa-money"></i> <span class="text">Customer Payments</span> </a>
                        </li>
                        <li class="{{ request()->is('admin/pos/list') ? 'active' : '' }}">
                            <a class="submenu" href="{{ route('admin.pos.index') }}"> <i class="fa fa-heart"></i> <span
                                    class="text">
                                    POS Sales</span> </a>
                        </li>

                        {{-- <li id="sales_sale_by_csv">
                            <a class="submenu" href="#"> <i class="fa fa-plus-circle"></i> <span
                                    class="text"> Add Sale by CSV</span> </a>
                        </li> --}}

                        {{-- <li id="sales_gift_cards" class="{{ request()->is('admin/sales/giftcard') ? 'active' : '' }}">
                            <a class="submenu" href="{{ route('admin.sales.giftcard') }}"> <i
                                    class="fa fa-gift"></i> <span class="text"> List Gift Cards</span> </a>
                        </li> --}}

                    </ul>
                </li>
            @else
            @endhasanyrole

            @hasanyrole('SuperAdmin')
                <li
                    class="{{ request()->is('admin/returns*') || request()->is('admin/return-product') ? 'active' : '' }}">
                    <a class="dropmenu" href="#"> <i class="fa fa-random"></i>
                        <span class="text">Returns </span>
                        <span class="chevron closed"></span> </a>
                    <ul
                        style="{{ request()->is('admin/returns*') || request()->is('admin/return-product') ? 'display: block' : 'display: none' }}">
                        <li id="" class="{{ request()->is('admin/returns') ? 'active' : '' }}">
                            <a class="submenu" href="{{ route('admin.returns.index') }}"> <i
                                    class="fa fa-random"></i><span class="text">List Returns</span> </a>
                        </li>
                        <li id="" class="{{ request()->is('admin/returns/create') ? 'active' : '' }}">
                            <a class="submenu" href="{{ route('admin.returns.create') }}"> <i
                                    class="fa fa-plus-circle"></i><span class="text">Invoice Return</span> </a>
                        </li>
                        <li id="" class="{{ request()->is('admin/return-product') ? 'active' : '' }}">
                            <a class="submenu" href="{{ route('admin.product.return') }}"> <i
                                    class="fa fa-plus-circle"></i><span class="text">Add Product Return</span> </a>
                        </li>
                    </ul>
                </li>
            @else
            @endhasanyrole
            @hasanyrole('SuperAdmin')
                <li class="{{ request()->is('admin/delivery*') ? 'active' : '' }}">
                    <a class="dropmenu" href="#"> <i class="fa fa-truck"></i>
                        <span class="text">Deliveries</span><span class="chevron closed"></span> </a>
                    <ul style="{{ request()->is('admin/delivery*') ? 'display: block' : 'display: none' }}">
                        <li id="" class="{{ request()->is('admin/delivery') ? 'active' : '' }}">
                            <a class="submenu" href="{{ route('admin.delivery.index') }}"><i class="fa fa-truck"></i>
                                <span class="text">List Delivery</span> </a>
                        </li>
                        <li id="" class="{{ request()->is('admin/delivery/create') ? 'active' : '' }}">
                            <a class="submenu" href="{{ route('admin.delivery.create') }}"><i
                                    class="fa fa-plus-circle"></i>
                                <span class="text">Add Delivery</span> </a>
                        </li>

                    </ul>
                </li>
            @else
            @endhasanyrole

            @hasanyrole('SuperAdmin')
                <li class="{{ request()->is('admin/quotations*') ? 'active' : '' }}">
                    <a class="dropmenu" href="#"> <i class="fa fa-heart-o"></i>
                        <span class="text">Quotations</span>
                        <span class="chevron closed"></span> </a>
                    <ul style="{{ request()->is('admin/quotations*') ? 'display: block' : 'display: none' }}">
                        <li id="" class="{{ request()->is('admin/quotations') ? 'active' : '' }}">
                            <a class="submenu" href="{{ route('admin.quotations.index') }}"> <i
                                    class="fa fa-list-ul"></i> <span class="text">List Quotations</span> </a>
                        </li>
                        <li id="" class="{{ request()->is('admin/quotations/create') ? 'active' : '' }}">
                            <a class="submenu" href="{{ route('admin.quotations.create') }}"> <i
                                    class="fa fa-plus-circle"></i> <span class="text">Add Quotation</span> </a>
                        </li>
                    </ul>
                </li>
            @else
            @endhasanyrole

            @hasanyrole('SuperAdmin')
                <li
                    class="{{ request()->is('admin/people/users*') || request()->is('admin/people/roles*') || request()->is('admin/people/customers') || request()->is('admin/people/suppliers*') ? 'active' : '' }}">
                    <a class="dropmenu" href="#"> <i class="fa fa-users"></i>
                        <span class="text">People</span><span class="chevron closed"></span> </a>
                    <ul
                        style="{{ request()->is('admin/people/users*') || request()->is('admin/people/roles*') || request()->is('admin/people/customers') || request()->is('admin/people/suppliers*') ? 'display: block' : 'display: none' }}">
                        <li id="" class="{{ request()->is('admin/people/users') ? 'active' : '' }}">
                            <a class="submenu" href="{{ route('admin.users.index') }}"> <i class="fa fa-users"></i><span
                                    class="text">List Users</span> </a>
                        </li>
                        <li id="" class="{{ request()->is('admin/people/users/create') ? 'active' : '' }}">
                            <a class="submenu" href="#" data-toggle="modal" data-target="#modalAddUserForm"> <i
                                    class="fa fa-user-plus"></i><span class="text">Add User</span> </a>
                        </li>
                        <li id="" class="{{ request()->is('admin/people/roles') ? 'active' : '' }}">
                            <a class="submenu" href="{{ route('admin.roles.index') }}"> <i class="fa fa-users"></i><span
                                    class="text">List Roles</span> </a>
                        </li>
                        <li id="" class="{{ request()->is('admin/people/roles/create') ? 'active' : '' }}">
                            <a class="submenu" href="{{ route('admin.roles.create') }}"> <i
                                    class="fa fa-user-plus"></i><span class="text">Add Roles</span> </a>
                        </li>
                        {{-- <li id="billers_index">
						<a class="submenu" href="#"> <i class="fa fa-users"></i><span class="text"> List Billers</span> </a>
					</li>
					<li id="billers_index">
						<a class="submenu" href="#" data-toggle="modal" data-target="#myModal"> <i class="fa fa-plus-circle"></i><span class="text"> Add Biller</span> </a>
					</li> --}}
                        <li id="" class="{{ request()->is('admin/people/customers') ? 'active' : '' }}">
                            <a class="submenu" href="{{ route('admin.customers.index') }}"> <i
                                    class="fa fa-users"></i><span class="text">List Customers</span> </a>
                        </li>
                        <li id="" class="{{ request()->is('admin/customers/add') ? 'active' : '' }}">
                            <a class="submenu" href="admin/customers/add" data-toggle="modal"
                                data-target="#modalmenuCustomerADD"> <i class="fa fa-plus-circle"></i><span
                                    class="text">Add Customer</span> </a>
                        </li>
                        <li id="" class="{{ request()->is('admin/people/customer-points') ? 'active' : '' }}">
                            <a class="submenu" href="{{ route('admin.customers.points') }}"> <i class="fa fa-plus-circle"></i><span
                                    class="text">Customer Points</span> </a>
                        </li>
                        <li id="" class="{{ request()->is('admin/people/suppliers') ? 'active' : '' }}">
                            <a class="submenu" href="{{ route('admin.suppliers.index') }}"> <i
                                    class="fa fa-users"></i><span class="text">List Suppliers</span> </a>
                        </li>
                        <li id="">
                            <a class="submenu" href="{{ request()->is('admin/suppliers/add') ? 'active' : '' }}"
                                data-toggle="modal" data-target="#addSuplliermenuModalForm"> <i
                                    class="fa fa-plus-circle"></i><span class="text">Add Supplier</span> </a>
                        </li>
                    </ul>
                </li>
            @else
            @endhasanyrole

            {{-- @hasanyrole('SuperAdmin')
                <li class="mm_notifications {{ request()->is('admin/notifications') ? 'active' : '' }}">
                    <a class="submenu" href="{{ route('admin.notifications.index') }}"> <i
                            class="fa fa-info-circle"></i>
                            <span class="text">Notifications</span> </a>
                </li>
            @else
            @endhasanyrole --}}

            {{-- @hasanyrole('SuperAdmin')
                <li class="mm_calendar">
                    <a class="submenu" href="#"> <i class="fa fa-calendar"></i>
                        <span class="text">Calendar</span> </a>
                </li>
            @else
            @endhasanyrole --}}

            @hasanyrole('SuperAdmin')
                <li class="{{ request()->is('admin/settings*') ? 'active' : '' }}">
                    <a class="dropmenu " href=""> <i class="fa fa-cog fa-spin"></i>
                        <span class="text">Settings </span> <span class="chevron opened"></span>
                    </a>
                    <ul style="{{ request()->is('admin/settings*') ? 'display: block' : 'display: none' }}">

                        <li id="" class="{{ request()->is('admin/settings/coupon') ? 'active' : '' }}">
                            <a href="{{ route('admin.coupon.index') }}"> <i class="fa fa-tag"></i>
                                <span class="text">Coupon</span> </a>
                        </li>
                        <li id="" class="{{ request()->is('admin/settings/promo') ? 'active' : '' }}">
                            <a href="{{ route('admin.promo.index') }}"> <i class="fa fa-bullhorn"></i><span
                                    class="text">Promos</span> </a>
                        </li>
                        {{-- <li id="pos_settings">
                            <a href=""> <i class="fa fa-th-large"></i><span class="text">POS Settings</span>
                            </a>
                        </li> --}}
                        {{-- <li id="pos_printers">
                            <a href="#"> <i class="fa fa-print"></i><span class="text"> List Printers</span>
                            </a>
                        </li> --}}
                        {{-- <li id="pos_add_printer">
                            <a href="#"> <i class="fa fa-plus-circle"></i><span class="text"> Add Printer</span>
                            </a>
                        </li> --}}
                        {{-- <li id="system_settings_change_logo"
                            class="{{ request()->is('admin/settings/logo') ? 'active' : '' }}">
                            <a href="{{ route('admin.logo.index') }}"> <i class="fa fa-upload"></i><span
                                    class="text"> Change Logo</span> </a>
                        </li>
                        <li id="system_settings_currencies"
                            class="{{ request()->is('admin/settings/currencies') ? 'active' : '' }}">
                            <a href="{{ route('admin.currencies.index') }}"> <i class="fa fa-money"></i><span
                                    class="text"> Currencies</span> </a>
                        </li>
                        <li id="system_settings_customer_groups"
                            class="{{ request()->is('admin/settings/customer_groups') ? 'active' : '' }}">
                            <a href="{{ route('admin.customer_groups.index') }}"> <i class="fa fa-chain"></i><span
                                    class="text"> Customer Groups</span> </a>
                        </li> --}}
                        {{-- <li id="system_settings_price_groups">
                            <a href="#"> <i class="fa fa-dollar"></i><span class="text"> Price Groups</span>
                            </a>
                        </li> --}}
                        <li id="" class="{{ request()->is('admin/settings/brands') ? 'active' : '' }}">
                            <a href="{{ route('admin.brands.index') }}"> <i class="fa fa-th-list"></i><span
                                    class="text">Brands</span> </a>
                        </li>
                        <li class="">
                            <a class="dropmenu" href="#"> <i class="fa fa-folder-open"></i> <span
                                    class="text">Categories</span> <span class="chevron closed"></span>
                            </a>
                            <ul
                                style="{{ request()->is('admin/settings/categories') || request()->is('admin/settings/category/special') || request()->is('admin/settings/category/home') ? 'display: block' : 'display: none' }}">

                                <li id=""
                                    class="{{ request()->is('admin/settings/categories') ? 'active' : '' }}">
                                    <a href="{{ route('admin.categories.index') }}"> <i
                                            class="fa fa-folder-open"></i><span class="text">All Categories</span> </a>
                                </li>
                                <li id="" class="{{ request()->is('admin/settings/special') ? 'active' : '' }}">
                                    <a href="{{ route('admin.category.special') }}"> <i class="fa fa-folder-open"></i><span
                                            class="text">Special Categories</span> </a>
                                </li>
                                <li id="" class="{{ request()->is('admin/settings/home') ? 'active' : '' }}">
                                    <a href="{{ route('admin.category.home') }}"> <i class="fa fa-folder-open"></i><span
                                            class="text">Home View Categories</span> </a>
                                </li>
                            </ul>
                        </li>
                        {{-- <li class="{{ request()->is('admin/settings/expense_categories') ? 'active' : '' }}">
                            <a href="{{ route('admin.expense_categories.index') }}"> <i
                                    class="fa fa-folder-open"></i><span class="text">Expense Categories</span>
                            </a>
                        </li> --}}
                        <li id="" class="{{ request()->is('admin/settings/productcolor') ? 'active' : '' }}">
                            <a href="{{ route('admin.productcolor.index') }}"> <i class="fa fa-paint-brush"></i><span
                                    class="text">Colors</span> </a>
                        </li>
                        <li id="" class="{{ request()->is('admin/settings/productsize') ? 'active' : '' }}">
                            <a href="{{ route('admin.productsize.index') }}"> <i class="fa fa-expand"></i><span
                                    class="text">Size</span> </a>
                        </li>
                        <li id="" class="{{ request()->is('admin/settings/units') ? 'active' : '' }}">
                            <a href="{{ route('admin.units.index') }}"> <i class="fa fa-wrench"></i><span
                                    class="text">Units</span> </a>
                        </li>
                        {{-- <li id="system_settings_variants">
                            <a href="admin/system_settings/variants"> <i class="fa fa-tags"></i><span
                                    class="text"> Variants</span> </a>
                        </li> --}}
                        <li id="" class="{{ request()->is('admin/settings/tax') ? 'active' : '' }}">
                            <a href="{{ route('admin.tax.index') }}"> <i class="fa fa-usd"></i>
                                <span class="text">Tax Rates</span> </a>
                        </li>
                        <li id="" class="{{ request()->is('admin/settings/warehouses') ? 'active' : '' }}">
                            <a href="{{ route('admin.warehouses.index') }}"> <i class="fa fa-building-o"></i><span
                                    class="text">Warehouses</span> </a>
                        </li>
                        <li class="">
                            <a class="dropmenu" href="#"> <i class="fa fa-globe fa-spin fa-3x fa-fw"></i> <span
                                    class="text">Location </span> <span class="chevron closed"></span>
                            </a>
                            <ul
                                style="{{ request()->is('admin/settings') || request()->is('admin/settings/divisions') || request()->is('admin/settings/districts') || request()->is('admin/settings/areas') ? 'display: block' : 'display: none' }}">

                                <li id=""
                                    class="{{ request()->is('admin/settings/divisions') ? 'active' : '' }}">
                                    <a class="submenu " href="{{ route('admin.divisions.index') }}"> <i
                                            class="fa fa-location-arrow"></i> <span class="text">Division</span>
                                    </a>
                                </li>
                                <li id=""
                                    class="{{ request()->is('admin/settings/districts') ? 'active' : '' }}">
                                    <a class="submenu" href="{{ route('admin.districts.index') }}"> <i
                                            class="fa fa-map-marker"></i> <span class="text">District</span>
                                    </a>
                                </li>
                                <li id="" class="{{ request()->is('admin/settings/areas') ? 'active' : '' }}">
                                    <a class="submenu " href="{{ route('admin.areas.index') }}"> <i
                                            class="fa fa-street-view"></i> <span class="text">Area</span> </a>
                                </li>

                            </ul>
                        </li>
                        {{-- <li id="system_settings_email_templates">
                            <a href="admin/system_settings/email_templates"> <i class="fa fa-envelope"></i><span
                                    class="text"> Email Templates</span> </a>
                        </li> --}}
                        {{-- <li id="system_settings_user_groups">
                            <a href="admin/system_settings/user_groups"> <i class="fa fa-key"></i><span
                                    class="text"> Group Permissions</span> </a>
                        </li> --}}
                        {{-- <li id="site_logs_index">
                            <a href="admin/site_logs"> <i class="fa fa-file-text"></i><span class="text"> Site
                                    Logs</span> </a>
                        </li> --}}
                        <li id="" class="{{ request()->is('admin/settings/sitesettings') ? 'active' : '' }}">
                            <a href="{{ route('admin.sitesettings.index') }}"> <i class="fa fa-cogs"></i><span
                                    class="text">Site Settings</span> </a>
                        </li>
                        <li id=""
                            class="{{ request()->is('admin/settings/system_settings') ? 'active' : '' }}">
                            <a href="{{ route('admin.system_settings') }}"> <i class="fa fa-cogs"></i><span
                                    class="text">System Settings</span> </a>
                        </li>
                    </ul>
                </li>
            @else
            @endhasanyrole

            @hasanyrole('SuperAdmin')
                <li
                    class="{{ request()->is('admin/chart_acounts*') || request()->is('admin/income*') || request()->is('admin/expense*') ? 'active' : '' }}">
                    <a class="dropmenu" href="#"><i class="fa fa-university"></i><span
                            class="text">Accounts</span> <span class="chevron closed"></span> </a>
                    <ul
                        style="{{ request()->is('admin/chart_acounts*') || request()->is('admin/income*') || request()->is('admin/expense*') ? 'display: block' : 'display: none' }}">
                        <li id="" class="{{ request()->is('admin/chart_acounts*') ? 'active' : '' }}">
                            <a href="{{ route('admin.chart_acounts.index') }}"> <i class="fa fa-line-chart"></i><span
                                    class="text">Chart of Accounts</span> </a>
                        </li>
                        <li id="" class="{{ request()->is('admin/income*') ? 'active' : '' }}">
                            <a href="{{ route('admin.income.index') }}"> <i class="fa fa-usd"></i><span
                                    class="text">Income</span> </a>
                        </li>
                        <li id="" class="{{ request()->is('admin/expense*') ? 'active' : '' }}">
                            <a href="{{ route('admin.expense.index') }}"> <i class="fa fa-usd"></i><span
                                    class="text">Expense</span> </a>
                        </li>
                    </ul>
                </li>
            @else
            @endhasanyrole

            @hasanyrole('SuperAdmin')
                <li class="{{ request()->is('admin/report*') ? 'active' : '' }}">
                    <a class="dropmenu" href="#"> <i class="fa fa-bar-chart-o"></i>
                        <span class="text">Reports </span> <span class="chevron closed"></span> </a>
                    <ul style="{{ request()->is('admin/report*') ? 'display: block' : 'display: none' }}">
                        <li class="">
                            <a class="dropmenu" href="#"> <i class="fa fa-arrows-alt"></i> <span
                                    class="text">Inventory Reports </span> <span class="chevron closed"></span>
                            </a>
                            <ul
                                style="{{ request()->is('admin/report/inventory') || request()->is('admin/report/low_inventory') ? 'display: block' : 'display: none' }}">
                                <li id=""
                                    class="{{ request()->is('admin/report/inventory*') ? 'active' : '' }}">
                                    <a href="{{ route('admin.inventory.index') }}"> <i class="fa fa-anchor"></i>
                                        <span class="text">Inventory Summery</span>
                                    </a>
                                </li>
                                <li id=""
                                    class="{{ request()->is('admin/report/low_inventory') ? 'active' : '' }}">
                                    <a href="{{ route('admin.report.low.inventory') }}"> <i
                                            class="fa fa-balance-scale"></i>
                                        <span class="text">Low Inventory</span>
                                    </a>
                                </li>
                            </ul>
                        </li>

                        <li
                            class="{{ request()->is('admin/report/income') || request()->is('admin/report/expense') ? 'active' : '' }}">
                            <a class="dropmenu" href="#"> <i class="fa fa-line-chart"></i> <span
                                    class="text">Balance Reports </span> <span class="chevron closed"></span>
                            </a>
                            <ul
                                style="{{ request()->is('admin/report/income') || request()->is('admin/report/expense') ? 'display: block' : 'display: none' }}">

                                <li class="{{ request()->is('admin/report/income') ? 'active' : '' }}">
                                    <a class="submenu" href="{{ route('admin.report.income') }}"> <i
                                            class="fa fa-usd"></i> <span class="text">Income</span>
                                    </a>
                                </li>
                                <li class="{{ request()->is('admin/report/expense') ? 'active' : '' }}">
                                    <a class="submenu" href="{{ route('admin.report.expense') }}"> <i
                                            class="fa fa-usd"></i> <span class="text">Expense</span>
                                    </a>
                                </li>
                            </ul>
                        </li>
                        <li
                            class="{{ request()->is('admin/report/purchase-report') || request()->is('admin/report/purchase-report-by-item') || request()->is('admin/report/purchase-report-by-all-product') ? 'active' : '' }}">
                            <a class="dropmenu" href="#"> <i class="fa fa-star"></i>
                                <span class="text">Purchase Reports </span><span class="chevron closed"></span>
                            </a>
                            <ul
                                style="{{ request()->is('admin/report/purchase-report') || request()->is('admin/report/purchase-report-by-item') || request()->is('admin/report/purchase-report-by-all-product') ? 'display: block' : 'display: none' }}">

                                <li class="{{ request()->is('admin/report/purchase-report') ? 'active' : '' }}">
                                    <a class="submenu" href="{{ route('admin.report.purchase_report') }}"> <i
                                            class="fa fa-star"></i><span class="text">Report By Purchase</span>
                                    </a>
                                </li>
                                <li
                                    class="{{ request()->is('admin/report/purchase-report-by-all-product') ? 'active' : '' }}">
                                    <a class="submenu" href="{{ route('admin.report.purchase_report_by_product') }}"> <i
                                            class="fa fa-asterisk fa-spin fa-3x fa-fw"></i><span class="text">Report By
                                            Product</span>
                                    </a>
                                </li>
                                <li class="{{ request()->is('admin/report/purchase-report-by-item') ? 'active' : '' }}">
                                    <a class="submenu" href="{{ route('admin.report.purchase_report_by_item') }}"> <i
                                            class="fa fa-shekel fa-3x fa-fw"></i><span class="text">Report By
                                            Item</span>
                                    </a>
                                </li>
                            </ul>
                        </li>
                        <li
                            class="{{ request()->is('admin/report/sales-report') || request()->is('admin/report/sale-report-by-all-product') || request()->is('admin/report/sale-item-report') ? 'active' : '' }}">
                            <a class="dropmenu" href="#"> <i class="fa fa-heart"></i>
                                <span class="text">Sales Reports </span> <span class="chevron closed"></span>
                            </a>
                            <ul
                                style="{{ request()->is('admin/report/sales-report') || request()->is('admin/report/sale-report-by-all-product') || request()->is('admin/report/sale-item-report') ? 'display: block' : 'display: none' }}">

                                <li class="{{ request()->is('admin/report/sales-report') ? 'active' : '' }}">
                                    <a class="submenu" href="{{ route('admin.report.sale_report') }}"> <i
                                            class="fa fa-heart"></i> <span class="text">Report By Sale</span>
                                    </a>
                                </li>
                                <li
                                    class="{{ request()->is('admin/report/sale-report-by-all-product') ? 'active' : '' }}">
                                    <a class="submenu" href="{{ route('admin.report.report_product') }}"> <i
                                            class="fa fa-shekel fa-3x fa-fw"></i> <span class="text">Report By
                                            Product</span>
                                    </a>
                                </li>
                                <li class="{{ request()->is('admin/report/sale-item-report') ? 'active' : '' }}">
                                    <a class="submenu" href="{{ route('admin.report.item_report') }}"> <i
                                            class="fa fa-asterisk fa-spin fa-3x fa-fw"></i> <span class="text">Report By
                                            Item</span>
                                    </a>
                                </li>
                            </ul>
                        </li>
                        {{-- <li id="reports_index">
                            <a href="#"> <i class="fa fa-bars"></i><span class="text"> Overview Chart</span>
                            </a>
                        </li>
                        <li id="reports_warehouse_stock">
                            <a href="admin/reports/warehouse_stock"> <i class="fa fa-building"></i><span
                                    class="text"> Warehouse Stock Chart</span> </a>
                        </li>
                        <li id="reports_best_sellers">
                            <a href="admin/reports/best_sellers"> <i class="fa fa-line-chart"></i><span
                                    class="text"> Best Sellers</span> </a>
                        </li>
                        <li id="reports_register">
                            <a href="admin/reports/register"> <i class="fa fa-th-large"></i><span class="text">
                                    Register Report</span> </a>
                        </li> --}}
                        <li class="{{ request()->is('admin/report/product-quantity-alerts') ? 'active' : '' }}">
                            <a href="{{ route('admin.report.product_quantity_alerts') }}"> <i
                                    class="fa fa-bar-chart-o"></i>
                                <span class="text">Product Quantity Alerts</span></a>
                        </li>
                        <li class="{{ request()->is('admin/report/product-report') ? 'active' : '' }}">
                            <a href="{{ route('admin.report.product_report') }}"> <i class="fa fa-barcode"></i>
                                <span class="text">Products Report</span> </a>
                        </li>
                        <li class="{{ request()->is('admin/report/adjustment-report') ? 'active' : '' }}">
                            <a href="{{ route('admin.report.adjustment_report') }}"> <i class="fa fa-filter"></i><span
                                    class="text"> Adjustments Report</span> </a>
                        </li>
                        <li class="{{ request()->is('admin/report/category-report') ? 'active' : '' }}">
                            <a href="{{ route('admin.report.category_report') }}"> <i class="fa fa-folder-open"></i>
                                <span class="text">Categories Report</span> </a>
                        </li>
                        <li class="{{ request()->is('admin/report/brand-report') ? 'active' : '' }}">
                            <a href="{{ route('admin.report.brand_report') }}"> <i class="fa fa-cubes"></i>
                                <span class="text">Brands Report</span> </a>
                        </li>

                        {{-- <li id="reports_daily_sales">
                            <a href="admin/reports/daily_sales"> <i class="fa fa-calendar"></i><span
                                    class="text"> Daily Sales</span> </a>
                        </li>
                        <li id="reports_monthly_sales">
                            <a href="admin/reports/monthly_sales"> <i class="fa fa-calendar"></i><span
                                    class="text"> Monthly Sales</span> </a>
                        </li>
                        <li id="reports_sales">
                            <a href="admin/reports/sales"> <i class="fa fa-heart"></i><span class="text">
                                    Sales Report</span> </a>
                        </li> --}}

                        {{-- <li id="reports_payments">
                            <a href="admin/reports/payments"> <i class="fa fa-money"></i><span class="text">
                                    Payments Report</span> </a>
                        </li>
                        <li id="reports_tax">
                            <a href="admin/reports/tax"> <i class="fa fa-area-chart"></i><span class="text"> Tax
                                    Report</span> </a>
                        </li>
                        <li id="reports_profit_loss">
                            <a href="admin/reports/profit_loss"> <i class="fa fa-money"></i><span
                                    class="text"> Profit and/or Loss</span> </a>
                        </li> --}}

                        {{-- <li id="reports_daily_purchases">
                            <a href="admin/reports/daily_purchases"> <i class="fa fa-calendar"></i><span
                                    class="text"> Daily Purchases</span> </a>
                        </li>
                        <li id="reports_monthly_purchases">
                            <a href="admin/reports/monthly_purchases"> <i class="fa fa-calendar"></i><span
                                    class="text"> Monthly Purchases</span> </a>
                        </li>
                        <li id="reports_purchases">
                            <a href="admin/reports/purchases"> <i class="fa fa-star"></i><span class="text">
                                    Purchases Report</span> </a>
                        </li> --}}

                        <li class="{{ request()->is('admin/report/customer-report') ? 'active' : '' }}">
                            <a href="{{ route('admin.report.customer_report') }}"> <i class="fa fa-users"></i>
                                <span class="text">Customers Report</span> </a>
                        </li>
                        <li class="{{ request()->is('admin/report/supplier-report') ? 'active' : '' }}">
                            <a href="{{ route('admin.report.supplier_report') }}"> <i class="fa fa-users"></i>
                                <span class="text">Suppliers Report</span> </a>
                        </li>
                        {{-- <li class="{{ request()->is('admin/report/staff-report') ? 'active' : '' }}">
                            <a href="{{route('admin.report.staff_report')}}"> <i class="fa fa-users"></i><span class="text">
                                    Staff Report</span> </a>
                        </li> --}}

                    </ul>
                </li>
            @else
            @endhasanyrole

            @hasanyrole('SuperAdmin')
                <li class="{{ request()->is('admin/frontend*') ? 'active' : '' }}">
                    <a class="dropmenu" href="#"> <i class="fa fa-shopping-cart"></i>
                        <span class="text">Front End </span> <span class="chevron closed"></span> </a>
                    <ul style="{{ request()->is('admin/frontend*') ? 'display: block' : 'display: none' }}">
                        {{-- <li id="shop_settings_index">
                            <a href=""> <i class="fa fa-cog"></i><span class="text"> Shop Settings</span>
                            </a>
                        </li> --}}

                        <li id="" class="{{ request()->is('admin/frontend/sliders') ? 'active' : '' }}">
                            <a href="{{ route('admin.sliders.index') }}"> <i class="fa fa-sliders"></i>
                                <span class="text">Slider Settings</span> </a>
                        </li>
                        <li id="" class="{{ request()->is('admin/frontend/blogs') ? 'active' : '' }}">
                            <a href="{{ route('admin.blogs.index') }}"> <i class="fa fa-cogs"></i>
                                <span class="text">Blog</span> </a>
                        </li>
                        <li id="" class="{{ request()->is('admin/frontend/eutube') ? 'active' : '' }}">
                            <a href="{{ route('admin.eutube.index') }}"> <i class="fa fa-video-camera"></i>
                                <span class="text">EuTube</span> </a>
                        </li>
                        <li id="shop_settings_index"
                            class="{{ request()->is('admin/frontend/social_events') ? 'active' : '' }}">
                            <a href="{{ route('admin.social_events.index') }}"> <i class="fa fa-cog"></i><span
                                    class="text"> Social Events</span> </a>
                        </li>
                        <li id="pages">
                            <a href="{{route('admin.page')}}"> <i class="fa fa-file"></i>
                                <span class="text"> List Pages</span></a>
                        </li>
                        {{-- <li id="shop_settings_pages">
                            <a href="admin/shop_settings/add_page"> <i class="fa fa-plus-circle"></i><span
                                    class="text"> Add Page</span> </a>
                        </li> --}}
                        {{-- <li id="shop_settings_sms_settings">
                            <a href="admin/shop_settings/sms_settings"> <i class="fa fa-cogs"></i><span
                                    class="text"> SMS Settings</span> </a>
                        </li> --}}
                        {{-- <li id="shop_settings_send_sms">
                            <a href="admin/shop_settings/send_sms"> <i class="fa fa-send"></i><span
                                    class="text"> Send SMS</span> </a>
                        </li> --}}
                        {{-- <li id="shop_settings_sms_log">
                            <a href="admin/shop_settings/sms_log"> <i class="fa fa-file-text-o"></i>
                                <span class="text"> SMS Log</span> </a>
                        </li> --}}

                    </ul>
                </li>
            @else
            @endhasanyrole

            @hasanyrole('SuperAdmin')
                <li class="{{ request()->is('admin/search-history') ? 'active' : '' }}">
                    <a href="{{ route('admin.search.history') }}"> <i class="fa fa-history"></i>
                        <span class="text">Search History</span> </a>

                </li>
            @else
            @endhasanyrole

            @hasanyrole('Delivery-Man')
                <li class="{{ request()->is('admin/delivery_man*') || request()->is('admin/profile') ? 'active' : '' }}">
                    <a class="dropmenu" href="#"> <i class="fa fa-shopping-cart"></i>
                        <span class="text">Delivery </span> <span class="chevron closed"></span> </a>
                    <ul
                        style="{{ request()->is('admin/delivery_man*') || request()->is('admin/profile') ? 'display: block' : 'display: none' }}">
                        <li id="" class="{{ request()->is('admin/delivery_man') ? 'active' : '' }}">
                            <a href="{{ route('admin.delivery_man.index') }}"> <i class="fa fa-cog"></i>
                                <span class="text">Orders</span> </a>
                        </li>
                        <li id="" class="{{ request()->is('admin/profile') ? 'active' : '' }}">
                            <a href="{{ route('admin.delivery-man.profile') }}"> <i class="fa fa-user"></i>
                                <span class="text">My Profile</span> </a>
                        </li>
                    </ul>
                </li>
            @else
            @endhasanyrole

        </ul>
    </div>
    <a href="#" id="main-menu-act" class="full visible-md visible-lg"> <i class="fa fa-angle-double-left"></i>
    </a>
</div>
{{-- Start Insert Modal --}}
	<div class="modal fade" id="modalmenuCustomerADD" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
		aria-hidden="true">
		<div class="modal-dialog" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h4 class="modal-title w-100 font-weight-bold">Add Customer</h4>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">&times;</span>
					</button>
				</div>
				<div class="modal-body mx-6">
					<p>Please update the information below. The field labels marked with * are required input
						fields.</p>
				</div>
				<form action="{{ route('admin.customers.store') }}" method="POST" enctype="multipart/form-data" id="saleCuatomerForm">
				@csrf

				<div class="modal-body mx-3 ">
					<div class="md-form mb-4">
						<label data-error="wrong" data-success="right" for="name">Name</label>
						<input type="text" name="name" id="name" class="form-control validate"
							required>
						@error('name')
							<div class="alert alert-danger">{{ $message }}</div>
						@enderror
					</div>
					<div class="md-form mb-4">
						<label data-error="wrong" data-success="right" for="email">Email Address</label>
						<input type="email" name="email" id="email" class="form-control validate">
						<span id="email_error"></span>
						@error('email')
							<div class="alert alert-danger">{{ $message }}</div>
						@enderror
					</div>
					<div class="md-form mb-4">
						<label data-error="wrong" data-success="right" for="phone_menu">Phone *</label>
						<input type="text" name="phone" id="phone_menu" class="form-control validate"
							required>
						<span id="phone_error"></span>
						@error('phone')
							<div class="alert alert-danger">{{ $message }}</div>
						@enderror
					</div>
					<div class="md-form mb-4">
						<label data-error="wrong" data-success="right" for="password">Password</label>
						<input type="password" name="password" id="password" class="form-control validate"
							value="">
					</div>
					<div class="md-form mb-4">
						<label data-error="wrong" data-success="right" for="address">Address</label>
						<input type="text" name="address" id="address" Class="form-control validate"
							required>
						@error('address')
							<div class="alert alert-danger">{{ $message }}</div>
						@enderror
					</div>
					<div class="md-form mb-4">
						<label data-error="wrong" data-success="right" for="district">District *</label>
						<select class="form-control validate" name="district" id="district_id_memu"
							onChange="getAreamenu()" required>
							<option value="">Select District</option>
						</select>
						@error('district')
							<div class="alert alert-danger">{{ $message }}</div>
						@enderror
					</div>

					<div class="md-form mb-4">
						<label for="state">Area *</label>
						<span id="ar">
							<select class="form-control" id="area_menu" name="area_id">
								<option value="">Select Area</option>
							</select>
						</span>
						<span id="area"></span>
					</div>
					<div class="md-form mb-4">
						<label data-error="wrong" data-success="right" for="">Postal Code</label>
						<input type="text" name="postal" id="postal" class="form-control validate">
					</div>
				</div>
				<div class="modal-footer">
					<div class="modal-footer d-flex justify-content-center">
						<button class="btn btn-primary" >Add Customer</button>
					</div>
				</div>
				</form>
			</div>
		</div>
	</div>
	{{-- End Insert Modal --}}
	
	{{-- Start Insert Modal --}}
    <div class="modal fade" id="addSuplliermenuModalForm" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title w-100 font-weight-bold">Add SUpplier</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body mx-6">
                    <p>Please update the information below. The field labels marked with * are required input fields.</p>
                </div>
                <form action="{{ route('admin.suppliers.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6">
                                <!--div class="md-form mb-4">
                                    <label data-error="wrong" data-success="right" for="company">Company</label>
                                    <input type="text" id="company" name="company" class="form-control">
                                </div-->
                                <div class="md-form mb-4">
                                    <label data-error="wrong" data-success="right" for="name">Name/Company</label>
                                    <input type="text" name="name" id="name" class="form-control validate"
                                        required>
                                    @error('name')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="md-form mb-4">
                                    <label data-error="wrong" data-success="right" for="email">Email</label>
                                    <input type="email" name="email" id="email" class="form-control validate"
                                        >
                                    <span id="email_error"></span>
                                    @error('email')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="md-form mb-4">
                                    <label data-error="wrong" data-success="right" for="phone">Phone</label>
                                    <input type="text" name="phone" id="phone" class="form-control validate"
                                        required>
                                    <span id="phone_error"></span>
                                    @error('phone')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="md-form mb-4">
                                    <label data-error="wrong" data-success="right" for="vat">VAT Number</label>
                                    <input type="text" name="vat" id="vat" class="form-control">
                                </div>
                                <div class="md-form mb-4">
                                    <label data-error="wrong" data-success="right" for="gst">GST Number</label>
                                    <input type="text" name="gst" id="gst" class="form-control">
                                </div>

                            </div>
                            <div class="col-md-6">
                                <div class="md-form mb-4">
                                    <label data-error="wrong" data-success="right" for="address">Addres</label>
                                    <input type="text" name="address" id="address" class="form-control" required>
                                    @error('address')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="md-form mb-4">
                                    <label data-error="wrong" data-success="right" for="city">City</label>
                                    <input type="text" name="city" id="city" class="form-control">
                                </div>
                                <div class="md-form mb-4">
                                    <label data-error="wrong" data-success="right" for="state">State</label>
                                    <input type="text" name="state" id="state" class="form-control">
                                </div>
                                <div class="md-form mb-4">
                                    <label data-error="wrong" data-success="right" for="postal">Postal Code</label>
                                    <input type="text" name="postal" id="postal" class="form-control">
                                </div>
                                <div class="md-form mb-4">
                                    <label data-error="wrong" data-success="right" for="country">Country</label>
                                    <input type="text" name="country" id="country" class="form-control">
                                </div>

                            </div>
                        </div>
                    </div>

                    <div class="modal-footer ">
                        <button class="btn btn-primary">Add Supplier</button>
                    </div>
                    {{-- <div class="modal-footer">
                        <input type="submit" name="add_supplier" value="Add Supplier" class="btn btn-primary">
                    </div> --}}
                </form>
            </div>
        </div>
    </div>
<script>

                $(document).ready(function() {
                    getDistrict_bymenu();
                });

	       function getDistrict_bymenu() {
            
            $.ajax({
                type: "get",
                url: "{{ route('admin.people.getallDistrict') }}",
                data: {
                    
                },
                dataType: "json",
                success: function(response) {
                    var ht = '<option value="">Selecet District</option>';
                    $.each(response.districts, function(key, value) {
                        ht += '<option value="'+value.id+'">'+value.district_name+'</option>';
                        
                    });
                    $('#district_id_memu').html(ht);

                }
            });
        }

        function getAreamenu() {
            var district_id = $('#district_id_memu').val();
            // console.log(district_id);
            $.ajax({
                type: "get",
                url: "{{ route('admin.people.getArea') }}",
                data: {
                    district_id
                },
                dataType: "json",
                success: function(response) {
                    console.log(response.area);
                    var ht = '<option value="">Select Area</option>';
                    $.each(response.area, function(key, value) {
                        ht += '<option value="'+value.id+'">'+value.name+'</option>';
                    });
                    ht += '';
                    $('#area_menu').html(ht);

                }
            });
        }


        function getAreaEdit() {
            var district_id = $('#edit_district_id').val();
            // console.log(district_id_modal);
            $.ajax({
                type: "get",
                url: "{{ route('admin.people.getArea') }}",
                data: {
                    district_id
                },
                dataType: "json",
                success: function(response) {
                    // console.log(response.area);
                    var ht = `<select class="form-control" name="area_id" id="edit_area_id" required>
                    <option value="">Selecet Area</option>`;
                    $.each(response.area, function(key, value) {
                        ht += `<option value="${value.id}">${value.name}</option>`;
                        // console.log(value);
                    });
                    ht += `</select>`;
                    $('#ar_modal').hide();
                    $('#area_modal').html(ht);

                }
            });
        }
</script>