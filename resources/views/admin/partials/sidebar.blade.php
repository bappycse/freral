<div id="sidebar-left">
    <div class="sidebar-nav nav-collapse collapse navbar-collapse" id="sidebar_menu">
        <ul class="nav main-menu">
            <li class="mm_welcome">
                <a href="{{route('admin.dashboard')}}">
                    <i class="fa fa-dashboard"></i>
                    <span class="text"> Dashboard</span>
                </a>
            </li>


            <li class="mm_products">
                <a class="dropmenu" href="#">
                    <i class="fa fa-barcode"></i>
                    <span class="text"> Products </span>
                    <span class="chevron closed"></span>
                </a>
                <ul>
                    <li id="products_index">
                        <a class="submenu " href="{{ route('admin.products.index') }}">
                            <i class="fa fa-barcode"></i>
                            <span class="text"> List Products</span>
                        </a>
                    </li>
                    <li id="products_add">
                        <a class="submenu" href="{{route('admin.products.create')}}">
                            <i class="fa fa-plus-circle"></i>
                            <span class="text"> Add Product</span>
                        </a>
                    </li>
                    <li id="products_import_csv">
                        <a class="submenu" href="#">
                            <i class="fa fa-file-text"></i>
                            <span class="text"> Import Products</span>
                        </a>
                    </li>
                    <li id="products_print_barcodes">
                        <a class="submenu" href="#">
                            <i class="fa fa-tags"></i>
                            <span class="text"> Print Barcode/Label</span>
                        </a>
                    </li>
                    <li id="products_quantity_adjustments">
                        <a class="submenu" href="{{route('admin.product.quantity_adjustments')}}">
                            <i class="fa fa-filter"></i>
                            <span class="text"> Quantity Adjustments</span>
                        </a>
                    </li>
                    <li id="products_add_adjustment">
                        <a class="submenu" href="{{route('admin.product.add_adjustment')}}">
                            <i class="fa fa-filter"></i>
                            <span class="text"> Add Adjustment</span>
                        </a>
                    </li>
                    <li id="products_stock_counts">
                        <a class="submenu" href="{{route('admin.product.stock_counts')}}">
                            <i class="fa fa-list-ol"></i>
                            <span class="text"> Stock Counts</span>
                        </a>
                    </li>
                    <li id="products_count_stock">
                        <a class="submenu" href="{{route('admin.product.count_stock')}}">
                            <i class="fa fa-plus-circle"></i>
                            <span class="text"> Count Stock</span>
                        </a>
                    </li>
                </ul>
            </li>

            <li class="mm_sales ">
                <a class="dropmenu" href="#">
                    <i class="fa fa-heart"></i>
                    <span class="text"> Sales</span> <span class="chevron closed"></span>
                </a>
                <ul>
                    <li id="sales_index">
                        <a class="submenu" href="{{route('admin.sales.index')}}">
                            <i class="fa fa-heart"></i>
                            <span class="text"> List Sales</span>
                        </a>
                    </li>
                    <li id="pos_sales">
                        <a class="submenu" href="#">
                            <i class="fa fa-heart"></i>
                            <span class="text"> POS Sales</span>
                        </a>
                    </li>
                    <li id="sales_add">
                        <a class="submenu" href="{{route('admin.sales.add')}}">
                            <i class="fa fa-plus-circle"></i>
                            <span class="text"> Add Sale</span>
                        </a>
                    </li>
                    <li id="sales_sale_by_csv">
                        <a class="submenu" href="#">
                            <i class="fa fa-plus-circle"></i>
                            <span class="text"> Add Sale by CSV</span>
                        </a>
                    </li>
                    <li id="sales_deliveries">
                        <a class="submenu" href="{{route('admin.sales.deliveries')}}">
                            <i class="fa fa-truck"></i>
                            <span class="text"> Deliveries</span>
                        </a>
                    </li>
                    <li id="sales_gift_cards">
                        <a class="submenu" href="{{route('admin.sales.giftcard')}}">
                            <i class="fa fa-gift"></i>
                            <span class="text"> List Gift Cards</span>
                        </a>
                    </li>
                </ul>
            </li>

            <li class="mm_quotes">
                <a class="dropmenu" href="#">
                    <i class="fa fa-heart-o"></i>
                    <span class="text"> Quotations </span>
                    <span class="chevron closed"></span>
                </a>
                <ul>
                    <li id="quotes_index">
                        <a class="submenu" href="{{route('admin.quotations.index')}}">
                            <i class="fa fa-heart-o"></i>
                            <span class="text"> List Quotation</span>
                        </a>
                    </li>
                    <li id="quotes_add">
                        <a class="submenu" href="{{route('admin.quotations.create')}}">
                            <i class="fa fa-plus-circle"></i>
                            <span class="text"> Add Quotation</span>
                        </a>
                    </li>
                </ul>
            </li>

            <li class="mm_purchases">
                <a class="dropmenu" href="#">
                    <i class="fa fa-star"></i>
                    <span class="text"> Purchases </span> <span class="chevron closed"></span>
                </a>
                <ul>
                    <li id="purchases_index">
                        <a class="submenu" href="{{route('admin.purchase.index')}}">
                            <i class="fa fa-star"></i>
                            <span class="text"> List Purchases</span>
                        </a>
                    </li>
                    <li id="purchases_add">
                        <a class="submenu" href="{{route('admin.purchase.create')}}">
                            <i class="fa fa-plus-circle"></i>
                            <span class="text"> Add Purchase</span>
                        </a>
                    </li>
                    <li id="purchases_purchase_by_csv">
                        <a class="submenu" href="#">
                            <i class="fa fa-plus-circle"></i>
                            <span class="text"> Add Purchase by CSV</span>
                        </a>
                    </li>
                    <li id="purchases_expenses">
                        <a class="submenu" href="{{route('admin.expenses')}}">
                            <i class="fa fa-dollar"></i>
                            <span class="text"> List Expenses</span>
                        </a>
                    </li>
                    <li id="purchases_add_expense">
                        <a class="submenu" href="#" data-toggle="modal"
                            data-target="#myModal">
                            <i class="fa fa-plus-circle"></i>
                            <span class="text"> Add Expense</span>
                        </a>
                    </li>
                </ul>
            </li>

            <li class="mm_transfers">
                <a class="dropmenu" href="#">
                    <i class="fa fa-star-o"></i>
                    <span class="text"> Transfers </span>
                    <span class="chevron closed"></span>
                </a>
                <ul>
                    <li id="transfers_index">
                        <a class="submenu" href="{{route('admin.transfer.index')}}">
                            <i class="fa fa-star-o"></i><span class="text"> List Transfers</span>
                        </a>
                    </li>
                    <li id="transfers_add">
                        <a class="submenu" href="{{route('admin.transfer.create')}}">
                            <i class="fa fa-plus-circle"></i><span class="text"> Add Transfer</span>
                        </a>
                    </li>
                    <li id="transfers_purchase_by_csv">
                        <a class="submenu" href="#">
                            <i class="fa fa-plus-circle"></i><span class="text"> Add Transfer by CSV</span>
                        </a>
                    </li>
                </ul>
            </li>

            <li class="mm_returns">
                <a class="dropmenu" href="#">
                    <i class="fa fa-random"></i>
                    <span class="text"> Returns </span>
                    <span class="chevron closed"></span>
                </a>
                <ul>
                    <li id="returns_index">
                        <a class="submenu" href="{{route('admin.returns.index')}}">
                            <i class="fa fa-random"></i><span class="text"> List Returns</span>
                        </a>
                    </li>
                    <li id="returns_add">
                        <a class="submenu" href="{{route('admin.returns.add')}}">
                            <i class="fa fa-plus-circle"></i><span class="text"> Add Return</span>
                        </a>
                    </li>
                </ul>
            </li>

            <li class="mm_auth mm_customers mm_suppliers mm_billers">
                <a class="dropmenu" href="#">
                    <i class="fa fa-users"></i>
                    <span class="text"> People </span>
                    <span class="chevron closed"></span>
                </a>
                <ul>
                    <li id="auth_users">
                        <a class="submenu" href="{{ route('admin.users.index') }}">
                            <i class="fa fa-users"></i><span class="text"> List Users</span>
                        </a>
                    </li>
                    <li id="auth_create_user">
                        <a class="submenu" href="{{ route('admin.users.create') }}">
                            <i class="fa fa-user-plus"></i><span class="text"> Add User</span>
                        </a>
                    </li>
                    <li id="auth_roles">
                        <a class="submenu" href="{{ route('admin.roles.index') }}">
                            <i class="fa fa-users"></i><span class="text"> List Roles</span>
                        </a>
                    </li>
                    <li id="auth_create_roles">
                        <a class="submenu" href="{{ route('admin.roles.create') }}">
                            <i class="fa fa-user-plus"></i><span class="text"> Add Roles</span>
                        </a>
                    </li>
                    <li id="billers_index">
                        <a class="submenu" href="#">
                            <i class="fa fa-users"></i><span class="text"> List Billers</span>
                        </a>
                    </li>
                    <li id="billers_index">
                        <a class="submenu" href="#" data-toggle="modal" data-target="#myModal">
                            <i class="fa fa-plus-circle"></i><span class="text"> Add Biller</span>
                        </a>
                    </li>
                    <li id="customers_index">
                        <a class="submenu" href="{{route('admin.customers.index')}}">
                            <i class="fa fa-users"></i><span class="text"> List Customers</span>
                        </a>
                    </li>
                    <li id="customers_index">
                        <a class="submenu" href="admin/customers/add" data-toggle="modal"
                            data-target="#modalCustomerADD">
                            <i class="fa fa-plus-circle"></i><span class="text"> Add Customer</span>
                        </a>
                    </li>
                    <li id="suppliers_index">
                        <a class="submenu" href="{{route('admin.suppliers.index')}}">
                            <i class="fa fa-users"></i><span class="text"> List Suppliers</span>
                        </a>
                    </li>
                    <li id="suppliers_index">
                        <a class="submenu" href="admin/suppliers/add" data-toggle="modal"
                            data-target="#modalSubscriptionForm">
                            <i class="fa fa-plus-circle"></i><span class="text"> Add Supplier</span>
                        </a>
                    </li>
                </ul>
            </li>
            <li class="mm_notifications">
                <a class="submenu" href="{{route('admin.notifications.index')}}">
                    <i class="fa fa-info-circle"></i><span class="text"> Notifications</span>
                </a>
            </li>
            <li class="mm_calendar">
                <a class="submenu" href="">
                    <i class="fa fa-calendar"></i><span class="text"> Calendar</span>
                </a>
            </li>
            <li class="mm_system_settings mm_pos">
                <a class="dropmenu " href="">
                    <i class="fa fa-cog"></i><span class="text"> Settings </span>
                    <span class="chevron opened"></span>
                </a>
                <ul>
                    <li id="system_settings_index">
                        <a href="{{route('admin.system_settings')}}">
                            <i class="fa fa-cogs"></i><span class="text"> System Settings</span>
                        </a>
                    </li>
                    
                    <li id="system_settings_index">
                        <a href="{{ route('admin.coupon.index') }}">
                            <i class="fa fa-tag"></i><span class="text"> Coupon</span>
                        </a>
                    </li>
                    <li id="pos_settings">
                        <a href="admin/pos/settings">
                            <i class="fa fa-th-large"></i><span class="text"> POS Settings</span>
                        </a>
                    </li>
                    <li id="promos_index">
                        <a href="{{route('admin.promo.index')}}">
                            <i class="fa fa-cogs"></i><span class="text"> Promos</span>
                        </a>
                    </li>
                    <li id="pos_printers">
                        <a href="admin/pos/printers">
                            <i class="fa fa-print"></i><span class="text"> List Printers</span>
                        </a>
                    </li>
                    <li id="pos_add_printer">
                        <a href="admin/pos/add_printer">
                            <i class="fa fa-plus-circle"></i><span class="text"> Add Printer</span>
                        </a>
                    </li>
                    <li id="system_settings_change_logo">
                        <a href="{{route('admin.logo.index')}}" >
                            <i class="fa fa-upload"></i><span class="text"> Change Logo</span>
                        </a>
                    </li>
                    <li id="system_settings_currencies">
                        <a href="{{route('admin.currencies.index')}}">
                            <i class="fa fa-money"></i><span class="text"> Currencies</span>
                        </a>
                    </li>
                    <li id="system_settings_customer_groups">
                        <a href="{{route('admin.customer_groups.index')}}">
                            <i class="fa fa-chain"></i><span class="text"> Customer Groups</span>
                        </a>
                    </li>
                    <li id="system_settings_price_groups">
                        <a href="admin/system_settings/price_groups">
                            <i class="fa fa-dollar"></i><span class="text"> Price Groups</span>
                        </a>
                    </li>
                    <li id="system_settings_categories">
                        <a href="{{route('admin.categories.index')}}">
                            <i class="fa fa-folder-open"></i><span class="text"> Categories</span>
                        </a>
                    </li>
                    <li id="system_settings_categories">
                        <a href="{{route('admin.special')}}">
                            <i class="fa fa-folder-open"></i><span class="text">Special Categories</span>
                        </a>
                    </li>
                    <li id="system_settings_expense_categories">
                        <a href="{{route('admin.expense_categories.index')}}">
                            <i class="fa fa-folder-open"></i><span class="text"> Expense Categories</span>
                        </a>
                    </li>
                    <li id="system_settings_units">
                        <a href="{{route('admin.units.index')}}">
                            <i class="fa fa-wrench"></i><span class="text"> Units</span>
                        </a>
                    </li>
                    <li id="system_settings_brands">
                        <a href="{{route('admin.brands.index')}}">
                            <i class="fa fa-th-list"></i><span class="text"> Brands</span>
                        </a>
                    </li>
                    <li id="system_settings_variants">
                        <a href="admin/system_settings/variants">
                            <i class="fa fa-tags"></i><span class="text"> Variants</span>
                        </a>
                    </li>
                    <li id="system_settings_tax_rates">
                        <a href="admin/system_settings/tax_rates">
                            <i class="fa fa-plus-circle"></i><span class="text"> Tax Rates</span>
                        </a>
                    </li>
                    <li id="system_settings_warehouses">
                        <a href="{{route('admin.warehouses.index')}}">
                            <i class="fa fa-building-o"></i><span class="text"> Warehouses</span>
                        </a>
                    </li>
                    <li id="system_settings_email_templates">
                        <a href="admin/system_settings/email_templates">
                            <i class="fa fa-envelope"></i><span class="text"> Email Templates</span>
                        </a>
                    </li>
                    <li id="system_settings_user_groups">
                        <a href="admin/system_settings/user_groups">
                            <i class="fa fa-key"></i><span class="text"> Group Permissions</span>
                        </a>
                    </li>
                    <li id="site_logs_index">
                        <a href="admin/site_logs">
                            <i class="fa fa-file-text"></i><span class="text"> Site Logs</span>
                        </a>
                    </li>
                    <li id="site_logs_index">
                        <a href="{{route('admin.sitesettings.index')}}">
                            <i class="fa fa-file-text"></i><span class="text"> Site Settings</span>
                        </a>
                    </li>
                    <li class="mm_products">
                        <a class="dropmenu" href="#">
                            <i class="fa fa-map-marker"></i>
                            <span class="text"> Location </span>
                            <span class="chevron closed"></span>
                        </a>
                        <ul>
                            <li id="site_logs_index">
                                <a class="submenu " href="{{route('admin.divisions.index')}}">
                                    <i class="fa fa-map-marker"></i>
                                    <span class="text">Division</span>
                                </a>
                            </li>
                            <li id="site_logs_index">
                                <a class="submenu" href="{{route('admin.districts.index')}}">
                                    <i class="fa fa-map-marker"></i>
                                    <span class="text">District</span>
                                </a>
                            </li>
                            <li id="site_logs_index">
                                <a class="submenu " href="{{route('admin.areas.index')}}">
                                    <i class="fa fa-map-marker"></i>
                                    <span class="text">Area</span>
                                </a>
                            </li>
                            
                        </ul>
                    </li>
                    <!-- <li id="system_settings_backups">
                                            <a href="admin/system_settings/backups">
                                                <i class="fa fa-database"></i><span class="text"> Backups</span>
                                            </a>
                                        </li>
                                        <li id="system_settings_updates">
                                            <a href="admin/system_settings/updates">
                                                <i class="fa fa-upload"></i><span class="text"> Updates</span>
                                            </a>
                                        </li> -->
                </ul>
            </li>
            <li class="mm_reports">
                <a class="dropmenu" href="#">
                    <i class="fa fa-bar-chart-o"></i>
                    <span class="text"> Reports </span>
                    <span class="chevron closed"></span>
                </a>
                <ul>
                    <li id="reports_index">
                        <a href="#">
                            <i class="fa fa-bars"></i><span class="text"> Overview Chart</span>
                        </a>
                    </li>
                    <li id="reports_warehouse_stock">
                        <a href="admin/reports/warehouse_stock">
                            <i class="fa fa-building"></i><span class="text"> Warehouse Stock Chart</span>
                        </a>
                    </li>
                    <li id="reports_best_sellers">
                        <a href="admin/reports/best_sellers">
                            <i class="fa fa-line-chart"></i><span class="text"> Best Sellers</span>
                        </a>
                    </li>
                    <li id="reports_register">
                        <a href="admin/reports/register">
                            <i class="fa fa-th-large"></i><span class="text"> Register Report</span>
                        </a>
                    </li>
                    <li id="reports_quantity_alerts">
                        <a href="admin/reports/quantity_alerts">
                            <i class="fa fa-bar-chart-o"></i><span class="text"> Product Quantity
                                Alerts</span>
                        </a>
                    </li>
                    <li id="reports_products">
                        <a href="admin/reports/products">
                            <i class="fa fa-barcode"></i><span class="text"> Products Report</span>
                        </a>
                    </li>
                    <li id="reports_adjustments">
                        <a href="admin/reports/adjustments">
                            <i class="fa fa-filter"></i><span class="text"> Adjustments Report</span>
                        </a>
                    </li>
                    <li id="reports_categories">
                        <a href="admin/reports/categories">
                            <i class="fa fa-folder-open"></i><span class="text"> Categories Report</span>
                        </a>
                    </li>
                    <li id="reports_brands">
                        <a href="admin/reports/brands">
                            <i class="fa fa-cubes"></i><span class="text"> Brands Report</span>
                        </a>
                    </li>
                    <li id="reports_daily_sales">
                        <a href="admin/reports/daily_sales">
                            <i class="fa fa-calendar"></i><span class="text"> Daily Sales</span>
                        </a>
                    </li>
                    <li id="reports_monthly_sales">
                        <a href="admin/reports/monthly_sales">
                            <i class="fa fa-calendar"></i><span class="text"> Monthly Sales</span>
                        </a>
                    </li>
                    <li id="reports_sales">
                        <a href="admin/reports/sales">
                            <i class="fa fa-heart"></i><span class="text"> Sales Report</span>
                        </a>
                    </li>
                    <li id="reports_payments">
                        <a href="admin/reports/payments">
                            <i class="fa fa-money"></i><span class="text"> Payments Report</span>
                        </a>
                    </li>
                    <li id="reports_tax">
                        <a href="admin/reports/tax">
                            <i class="fa fa-area-chart"></i><span class="text"> Tax Report</span>
                        </a>
                    </li>
                    <li id="reports_profit_loss">
                        <a href="admin/reports/profit_loss">
                            <i class="fa fa-money"></i><span class="text"> Profit and/or Loss</span>
                        </a>
                    </li>
                    <li id="reports_daily_purchases">
                        <a href="admin/reports/daily_purchases">
                            <i class="fa fa-calendar"></i><span class="text"> Daily Purchases</span>
                        </a>
                    </li>
                    <li id="reports_monthly_purchases">
                        <a href="admin/reports/monthly_purchases">
                            <i class="fa fa-calendar"></i><span class="text"> Monthly Purchases</span>
                        </a>
                    </li>
                    <li id="reports_purchases">
                        <a href="admin/reports/purchases">
                            <i class="fa fa-star"></i><span class="text"> Purchases Report</span>
                        </a>
                    </li>
                    <li id="reports_expenses">
                        <a href="admin/reports/expenses">
                            <i class="fa fa-star"></i><span class="text"> Expenses Report</span>
                        </a>
                    </li>
                    <li id="reports_customer_report">
                        <a href="admin/reports/customers">
                            <i class="fa fa-users"></i><span class="text"> Customers Report</span>
                        </a>
                    </li>
                    <li id="reports_supplier_report">
                        <a href="admin/reports/suppliers">
                            <i class="fa fa-users"></i><span class="text"> Suppliers Report</span>
                        </a>
                    </li>
                    <li id="reports_staff_report">
                        <a href="admin/reports/users">
                            <i class="fa fa-users"></i><span class="text"> Staff Report</span>
                        </a>
                    </li>
                </ul>
            </li>
            <li class="mm_shop_settings mm_api_settings">
                <a class="dropmenu" href="#">
                    <i class="fa fa-shopping-cart"></i><span class="text"> Front End </span>
                    <span class="chevron closed"></span>
                </a>
                <ul>
                    <li id="shop_settings_index">
                        <a href="">
                            <i class="fa fa-cog"></i><span class="text"> Shop Settings</span>
                        </a>
                    </li>
                    <li id="shop_settings_index">
                        <a href="{{ route('admin.social_events.index') }}">
                            <i class="fa fa-cog"></i><span class="text"> Social Events</span>
                        </a>
                    </li>
                    <li id="shop_settings_slider">
                        <a href="{{ route('admin.sliders.index') }}">
                            <i class="fa fa-file"></i><span class="text"> Slider Settings</span>
                        </a>
                    </li>
                    <li id="shop_settings_slider">
                        <a href="#" data-toggle="modal" data-target="#"> 
                            <i class="fa fa-file"></i><span class="text"> Add Slider</span>
                        </a>
                    </li>
                    <li id="shop_settings_slider">
                        <a href="{{ route('admin.blogs.index') }}">
                            <i class="fa fa-cogs"></i><span class="text"> Blog</span>
                        </a>
                    </li>
                    <li id="shop_settings_slider">
                        <a href="{{ route('admin.eutube.index') }}">
                            <i class="fa fa-video-camera"></i><span class="text"> EuTube</span>
                        </a>
                    </li>
                    <li id="shop_settings_pages">
                        <a href="admin/shop_settings/pages">
                            <i class="fa fa-file"></i><span class="text"> List Pages</span>
                        </a>
                    </li>
                    <li id="shop_settings_pages">
                        <a href="admin/shop_settings/add_page">
                            <i class="fa fa-plus-circle"></i><span class="text"> Add Page</span>
                        </a>
                    </li>
                    <li id="shop_settings_sms_settings">
                        <a href="admin/shop_settings/sms_settings">
                            <i class="fa fa-cogs"></i><span class="text"> SMS Settings</span>
                        </a>
                    </li>
                    <li id="shop_settings_send_sms">
                        <a href="admin/shop_settings/send_sms">
                            <i class="fa fa-send"></i><span class="text"> Send SMS</span>
                        </a>
                    </li>
                    <li id="shop_settings_sms_log">
                        <a href="admin/shop_settings/sms_log">
                            <i class="fa fa-file-text-o"></i><span class="text"> SMS Log</span>
                        </a>
                    </li>
                </ul>
            </li>
        </ul>
    </div>
    <a href="#" id="main-menu-act" class="full visible-md visible-lg">
        <i class="fa fa-angle-double-left"></i>
    </a>
</div>
