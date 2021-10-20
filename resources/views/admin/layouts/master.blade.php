<!DOCTYPE html>
<html>

<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Dashboard -@yield('title')</title>
	<link rel="shortcut icon" href="{{ asset('admin') }}/images/icon.png" />
	<link href="{{ asset('admin') }}/styles/theme.css" rel="stylesheet" />
	<link href="{{ asset('admin') }}/styles/style.css" rel="stylesheet" />
	<link href="{{ asset('admin') }}/assets/custom/custom.css" rel="stylesheet" />
	@stack('styles')
	<script type="text/javascript" src="{{ asset('admin') }}/js/jquery-2.0.3.min.js"></script>
	<script type="text/javascript" src="{{ asset('admin') }}/js/jquery-migrate-1.2.1.min.js"></script>
	<!--[if lt IE 9]>
    <script src="js/jquery.js"></script>
    <![endif]-->
	<noscript>
		<style type="text/css">
			#loading {
				display: none;
			}
		</style>
	</noscript>
	<script type="text/javascript">
		$(window).load(function () {
			$("#loading").fadeOut("slow");
		});
	</script>
</head>

<body>
	<noscript>
		<div class="global-site-notice noscript">
			<div class="notice-inner">
				<p><strong>JavaScript seems to be disabled in your browser.</strong><br>You must have JavaScript enabled
					in
					your browser to utilize the functionality of this website.</p>
			</div>
		</div>
	</noscript>
	<div id="loading"></div>
	<div id="app_wrapper">
		@include('admin.partials.header')

		<div class="container" id="container">
			<div class="row" id="main-con">
				<table class="lt">
					<tr>
						<td class="sidebar-con">
							@include('admin.partials.sidebar')
						</td>
						<td class="content-con">
							<div id="content">
								<div class="row">
									<div class="col-sm-12 col-md-12">
										<ul class="breadcrumb">
											<li class="active">Dashboard</li>
											<li class="right_log hidden-xs">
												Your IP Address 127.0.0.1 <span class='hidden-sm'>( Last login at:
													27/09/2021 10:07 IP: 103.98.206.78 )</span> </li>
										</ul>
									</div>
								</div>
							@yield('content')
							</div>
						</td>
					</tr>
				</table>
			</div>
		</div>
		<div class="clearfix"></div>
		@include('admin.partials.footer')
	</div>
	<div class="modal fade in" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
	</div>
	<div class="modal fade in" id="myModal2" tabindex="-1" role="dialog" aria-labelledby="myModalLabel2"
		aria-hidden="true"></div>
	<div id="modal-loading" style="display: none;">
		<div class="blackbg"></div>
		<div class="loader"></div>
	</div>
	<div id="ajaxCall"><i class="fa fa-spinner fa-pulse"></i></div>
	<script type="text/javascript">
		var dt_lang = {
				"sEmptyTable": "No data available in table",
				"sInfo": "Showing START to END of TOTAL entries",
				"sInfoEmpty": "Showing 0 to 0 of 0 entries",
				"sInfoFiltered": "(filtered from MAX total entries)",
				"sInfoPostFix": "",
				"sInfoThousands": ",",
				"sLengthMenu": "Show MENU ",
				"sLoadingRecords": "Loading...",
				"sProcessing": "Processing...",
				"sSearch": "Search",
				"sZeroRecords": "No matching records found",
				"oAria": {
					"sSortAscending": ": activate to sort column ascending",
					"sSortDescending": ": activate to sort column descending"
				},
				"oPaginate": {
					"sFirst": "<< First",
					"sLast": "Last >>",
					"sNext": "Next >",
					"sPrevious": "< Previous"
				}
			},
			dp_lang = {
				"days": ["Sunday", "Monday", "Tuesday", "Wednesday", "Thursday", "Friday", "Saturday", "Sunday"],
				"daysShort": ["Sun", "Mon", "Tue", "Wed", "Thu", "Fri", "Sat", "Sun"],
				"daysMin": ["Su", "Mo", "Tu", "We", "Th", "Fr", "Sa", "Su"],
				"months": ["January", "February", "March", "April", "May", "June", "July", "August", "September",
					"October", "November", "December"
				],
				"monthsShort": ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"],
				"today": "Today",
				"suffix": [],
				"meridiem": []
			},
			site = {
				"url": "http:\/\/localhost\/azanholesale\/",
				"base_url": "http:\/\/localhost\/azanholesale\/admin\/",
				"assets": "http:\/\/localhost\/azanholesale\/themes\/default\/admin\/assets\/",
				"settings": {
					"logo": "logo2.png",
					"logo2": "logo3.png",
					"site_name": "Azan Wholesale",
					"language": "english",
					"default_warehouse": "7",
					"accounting_method": "0",
					"default_currency": "BDT",
					"default_tax_rate": "1",
					"rows_per_page": "25",
					"version": "3.4.38",
					"default_tax_rate2": "1",
					"dateformat": "5",
					"sales_prefix": "SALE",
					"quote_prefix": "QUOTE",
					"purchase_prefix": "PO",
					"transfer_prefix": "TR",
					"delivery_prefix": "DO",
					"payment_prefix": "IPAY",
					"return_prefix": "SR",
					"returnp_prefix": "PR",
					"expense_prefix": "",
					"item_addition": "0",
					"theme": "default",
					"product_serial": "1",
					"default_discount": "1",
					"product_discount": "1",
					"discount_method": "1",
					"tax1": "1",
					"tax2": "1",
					"overselling": "0",
					"iwidth": "2000",
					"iheight": "2000",
					"twidth": "2000",
					"theight": "2000",
					"watermark": "0",
					"smtp_host": "pop.gmail.com",
					"bc_fix": "4",
					"auto_detect_barcode": "1",
					"captcha": "0",
					"reference_format": "3",
					"racks": "1",
					"attributes": "1",
					"product_expiry": "0",
					"decimals": "2",
					"qty_decimals": "2",
					"decimals_sep": ".",
					"thousands_sep": ",",
					"invoice_view": "0",
					"default_biller": "142",
					"rtl": "0",
					"each_spent": null,
					"ca_point": null,
					"each_sale": null,
					"sa_point": null,
					"sac": "0",
					"display_all_products": "0",
					"display_symbol": "0",
					"symbol": "",
					"remove_expired": "0",
					"barcode_separator": "-",
					"set_focus": "0",
					"price_group": "1",
					"barcode_img": "1",
					"ppayment_prefix": "POP",
					"disable_editing": "90",
					"qa_prefix": "",
					"update_cost": "0",
					"apis": "0",
					"state": "AN",
					"pdf_lib": "dompdf",
					"use_code_for_slug": "0",
					"ws_barcode_type": "weight",
					"ws_barcode_chars": "0",
					"flag_chars": "0",
					"item_code_start": "0",
					"item_code_chars": "0",
					"price_start": "0",
					"price_chars": "0",
					"price_divide_by": "0",
					"weight_start": "0",
					"weight_chars": "0",
					"weight_divide_by": "0",
					"user_language": "english",
					"user_rtl": "0",
					"indian_gst": false
				},
				"dateFormats": {
					"js_sdate": "dd\/mm\/yyyy",
					"php_sdate": "d\/m\/Y",
					"mysq_sdate": "%d\/%m\/%Y",
					"js_ldate": "dd\/mm\/yyyy hh:ii",
					"php_ldate": "d\/m\/Y H:i",
					"mysql_ldate": "%d\/%m\/%Y %H:%i"
				}
			};
		var lang = {
			paid: 'Paid',
			pending: 'Pending',
			completed: 'Completed',
			ordered: 'Ordered',
			received: 'Received',
			partial: 'Partial',
			sent: 'Sent',
			r_u_sure: 'Are you sure?',
			due: 'Due',
			returned: 'Returned',
			transferring: 'Transferring',
			active: 'Active',
			inactive: 'Inactive',
			unexpected_value: 'Unexpected value provided!',
			select_above: 'Please select above first',
			download: 'Download',
			required_invalid: 'This value is required or not valid'
		};
	</script>
	<script type="text/javascript" src="{{ asset('admin') }}/js/bootstrap.min.js"></script>
	<script type="text/javascript" src="{{ asset('admin') }}/js/jquery.dataTables.min.js"></script>
	<script type="text/javascript" src="{{ asset('admin') }}/js/jquery.dataTables.dtFilter.min.js"></script>
	<script type="text/javascript" src="{{ asset('admin') }}/js/select2.min.js"></script>
	<script type="text/javascript" src="{{ asset('admin') }}/js/jquery-ui.min.js"></script>
	<script type="text/javascript" src="{{ asset('admin') }}/js/bootstrapValidator.min.js"></script>
	<script type="text/javascript" src="{{ asset('admin') }}/js/custom.js"></script>
	<script type="text/javascript" src="{{ asset('admin') }}/js/jquery.calculator.min.js"></script>
	<script type="text/javascript" src="{{ asset('admin') }}/js/core.js"></script>
	<script type="text/javascript" src="{{ asset('admin') }}/js/perfect-scrollbar.min.js"></script>

	<script type="text/javascript" charset="UTF-8">
		var oTable = '',
			r_u_sure = "Are you sure?";
		(function ($) {
			"use strict";
			$.fn.select2.locales['sma'] = {
				formatMatches: function (matches) {
					if (matches === 1) {
						return "One result is available, press enter to select it.";
					}
					return matches + "results are available, use up and down arrow keys to navigate.";
				},
				formatNoMatches: function () {
					return "No matches found";
				},
				formatInputTooShort: function (input, min) {
					var n = min - input.length;
					return "Please type " + n + " or more characters";
				},
				formatInputTooLong: function (input, max) {
					var n = input.length - max;
					if (n == 1) {
						return "Please delete " + n + " character";
					} else {
						return "Please delete " + n + " characters";
					}
				},
				formatSelectionTooBig: function (n) {
					if (n == 1) {
						return "You can only select " + n + " item";
					} else {
						return "You can only select " + n + " items";
					}
				},
				formatLoadMore: function (pageNumber) {
					return "Loading more results...";
				},
				formatSearching: function () {
					return "Searching...";
				},
				formatAjaxError: function () {
					return "Ajax request failed";
				},
			};
			$.extend($.fn.select2.defaults, $.fn.select2.locales['sma']);
		})(jQuery);
		$.extend(true, $.fn.dataTable.defaults, {
			"oLanguage": {
				"sEmptyTable": "No data available in table",
				"sInfo": "Showing START to END of TOTAL entries",
				"sInfoEmpty": "Showing 0 to 0 of 0 entries",
				"sInfoFiltered": "(filtered from MAX total entries)",
				"sInfoPostFix": "",
				"sInfoThousands": ",",
				"sLengthMenu": "Show MENU ",
				"sLoadingRecords": "Loading...",
				"sProcessing": "Processing...",
				"sSearch": "Search",
				"sZeroRecords": "No matching records found",
				"oAria": {
					"sSortAscending": ": activate to sort column ascending",
					"sSortDescending": ": activate to sort column descending"
				},
				"oPaginate": {
					"sFirst": "<< First",
					"sLast": "Last >>",
					"sNext": "Next >",
					"sPrevious": "< Previous"
				}
			}
		});
		$.fn.datetimepicker.dates['sma'] = {
			"days": ["Sunday", "Monday", "Tuesday", "Wednesday", "Thursday", "Friday", "Saturday", "Sunday"],
			"daysShort": ["Sun", "Mon", "Tue", "Wed", "Thu", "Fri", "Sat", "Sun"],
			"daysMin": ["Su", "Mo", "Tu", "We", "Th", "Fr", "Sa", "Su"],
			"months": ["January", "February", "March", "April", "May", "June", "July", "August", "September",
				"October", "November", "December"
			],
			"monthsShort": ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"],
			"today": "Today",
			"suffix": [],
			"meridiem": []
		};
		$(window).load(function () {
			$('.mm_welcome').addClass('active');
			$('.mm_welcome').find("ul").first().slideToggle();
			$('#welcome_index').addClass('active');
			$('.mm_welcome a .chevron').removeClass("closed").addClass("opened");
		});
		// $.fn.modal.prototype.constructor.Constructor.DEFAULTS.backdrop = 'static';
	</script>
	<script type="text/javascript" src="{{ asset('admin') }}/assets/custom/custom.js"></script>
	@stack('scripts')
</body>

</html>