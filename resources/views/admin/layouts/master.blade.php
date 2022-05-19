<!DOCTYPE html>
<html>

<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta name="_token" content="{!! csrf_token() !!}" />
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
								
							@yield('content')
							{{-- @include('') --}}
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

	<!-- dashboard chart -->
	<script type="text/javascript" src="{{ asset('admin') }}/js/dashboard_chart/chart.js"></script>
	
	<script type="text/javascript" src="{{ asset('admin') }}/js/bootstrap.min.js"></script>
	<script type="text/javascript" src="{{ asset('admin') }}/js/jquery.dataTables.min.js"></script>
	<script type="text/javascript" src="{{ asset('admin') }}/js/jquery.dataTables.dtFilter.min.js"></script>
	<script type="text/javascript" src="{{ asset('admin') }}/js/jquery-ui.min.js"></script>
	<script type="text/javascript" src="{{ asset('admin') }}/js/bootstrapValidator.min.js"></script>
	<script type="text/javascript" src="{{ asset('admin') }}/js/custom.js"></script>
	<script type="text/javascript" src="{{ asset('admin') }}/js/jquery.calculator.min.js"></script>
	@stack('select2_scripts')
    {{-- <script type="text/javascript" src="{{ asset('admin') }}/js/select2.min.js"></script> --}}
	<script type="text/javascript" src="{{ asset('admin') }}/js/core.js"></script>
	<script type="text/javascript" src="{{ asset('admin') }}/js/perfect-scrollbar.min.js"></script>
	<script type="text/javascript" src="{{ asset('admin') }}/assets/custom/custom.js"></script>


	<!-- unkown js -->
	{{-- <script type="text/javascript" src="{{ asset('admin') }}/js/dashboard_chart/unknown.js" charset="UTF-8"></script> --}}
	
	<script>
		//set input field value null method
		$(document).ready(function() {
            $(".set_null").click(function() {
                $(this).val('');
            });
        });

	</script>

	@stack('scripts')
	
</body>

</html>