<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="_token" content="{!! csrf_token() !!}" />
    <title>Dashboard -@yield('title')</title>
    <link rel="shortcut icon" href="https://www.savershall.com/eurasia-admin/admin/images/icon.png" />
    <link href="https://www.savershall.com/eurasia-admin/admin/styles/theme.css" rel="stylesheet" />
    <link href="https://www.savershall.com/eurasia-admin/admin/styles/style.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://www.savershall.com/eurasia-admin/admin/pos/css/posajax.css" type="text/css" />
    <link rel="stylesheet" href="https://www.savershall.com/eurasia-admin/admin/pos/css/print.css" type="text/css" media="print" />
    <link href="https://www.savershall.com/eurasia-admin/admin/assets/custom/pos.css" rel="stylesheet" />
    @stack('styles')
    <script type="text/javascript" src="https://www.savershall.com/eurasia-admin/admin/js/jquery-2.0.3.min.js"></script>
    <script type="text/javascript" src="https://www.savershall.com/eurasia-admin/admin/js/jquery-migrate-1.2.1.min.js"></script>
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
        $(window).load(function() {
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
	@yield('content')
    <!-- dashboard chart -->
    <script type="text/javascript" src="https://www.savershall.com/eurasia-admin/admin/js/bootstrap.min.js"></script>
    <script type="text/javascript" src="https://www.savershall.com/eurasia-admin/admin/js/jquery-ui.min.js"></script>
    <script type="text/javascript" src="https://www.savershall.com/eurasia-admin/admin/js/perfect-scrollbar.min.js"></script>
    <script type="text/javascript" src="https://www.savershall.com/eurasia-admin/admin/js/select2.min.js"></script>
    <script type="text/javascript" src="https://www.savershall.com/eurasia-admin/admin/js/jquery.dataTables.min.js"></script>
    <script type="text/javascript" src="https://www.savershall.com/eurasia-admin/admin/js/custom.js"></script>
    <script type="text/javascript" src="https://www.savershall.com/eurasia-admin/admin/js/jquery.calculator.min.js"></script>
    <script type="text/javascript" src="https://www.savershall.com/eurasia-admin/admin/js/bootstrapValidator.min.js"></script>
    <script type="text/javascript" src="https://www.savershall.com/eurasia-admin/admin/pos/js/plugins.min.js"></script>
    <script type="text/javascript" src="https://www.savershall.com/eurasia-admin/admin/pos/js/parse-track-data.js"></script>
    <script type="text/javascript" src="https://www.savershall.com/eurasia-admin/admin/pos/js/pos.ajax.js"></script>
    <script type="text/javascript" src=" https://www.savershall.com/eurasia-admin/admin/assets/custom/pos.js"></script>
    @stack('scripts')
</body>

</html>
