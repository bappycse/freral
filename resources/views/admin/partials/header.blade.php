<header id="header" class="navbar">
        <div class="container">
            <a class="navbar-brand" href="admin/"><span class="logo">Azan Wholesale</span></a>

            <div class="btn-group visible-xs pull-right btn-visible-sm">
                <button class="navbar-toggle btn" type="button" data-toggle="collapse" data-target="#sidebar_menu">
                    <span class="fa fa-bars"></span>
                </button>
                                <a href="" class="btn">
                    <span class="fa fa-shopping-cart"></span>
                </a>
                                                <a href="admin/pos" class="btn">
                    <span class="fa fa-th-large"></span>
                </a>
                                <a href="admin/calendar" class="btn">
                    <span class="fa fa-calendar"></span>
                </a>
                <a href="admin/users/profile/42" class="btn">
                    <span class="fa fa-user"></span>
                </a>
                <a href="admin/logout" class="btn">
                    <span class="fa fa-sign-out"></span>
                </a>
            </div>
            <div class="header-nav">
                <ul class="nav navbar-nav pull-right">
                    <li class="dropdown">
                        <a class="btn account dropdown-toggle" data-toggle="dropdown" href="#">
                            <img alt="" src="{{ asset('admin') }}/assets/images/male.png" class="mini_avatar img-rounded">

                            <div class="user">
                                <span>Welcome {{ Auth::user()->name }}</span>
                            </div>
                        </a>
                        <ul class="dropdown-menu pull-right">
                            <li>
                                <a href="{{ asset('admin') }}/admin/users/profile/42">
                                    <i class="fa fa-user"></i> Profile                                </a>
                            </li>
                            <li>
                                <a href="{{ asset('admin') }}/admin/users/profile/42/#cpassword"><i class="fa fa-key"></i> Change Password                                </a>
                            </li>
                            <li class="divider"></li>
                            <li>
                                <a href="admin/logout">
                                    <i class="fa fa-sign-out"></i> Logout                                </a>
                            </li>
                        </ul>
                    </li>
                </ul>
                <ul class="nav navbar-nav pull-right">
                    <li class="dropdown hidden-xs"><a class="btn tip" title="Dashboard" data-placement="bottom" href="{{ asset('admin') }}/admin/welcome"><i class="fa fa-dashboard"></i></a></li>
                                        <li class="dropdown hidden-xs"><a class="btn tip" title="Shop" data-placement="bottom" href=""><i class="fa fa-shopping-cart"></i></a></li>
                                                            <a href="admin/pos" class="btn">
                        <span class="fa fa-th-large"></span>
                    </a>
                                                            <li class="dropdown hidden-sm">
                        <a class="btn tip" title="Settings" data-placement="bottom" href="admin/system_settings">
                            <i class="fa fa-cogs"></i>
                        </a>
                    </li>
                                        <li class="dropdown hidden-xs">
                        <a class="btn tip" title="Calculator" data-placement="bottom" href="#" data-toggle="dropdown">
                            <i class="fa fa-calculator"></i>
                        </a>
                        <ul class="dropdown-menu pull-right calc">
                            <li class="dropdown-content">
                                <span id="inlineCalc"></span>
                            </li>
                        </ul>
                    </li>
                                                            <li class="dropdown hidden-xs">
                        <a class="btn tip" title="Calendar" data-placement="bottom" href="admin/calendar">
                            <i class="fa fa-calendar"></i>
                        </a>
                    </li>
                                        <li class="dropdown hidden-sm">
                        <a class="btn tip" title="Styles" data-placement="bottom" data-toggle="dropdown"
                           href="#">
                            <i class="fa fa-css3"></i>
                        </a>
                        <ul class="dropdown-menu pull-right">
                            <li class="bwhite noPadding">
                                <a href="#" id="fixed" class="">
                                    <i class="fa fa-angle-double-left"></i>
                                    <span id="fixedText">Fixed</span>
                                </a>
                                <a href="#" id="cssLight" class="grey">
                                    <i class="fa fa-stop"></i> Grey
                                </a>
                                <a href="#" id="cssBlue" class="blue">
                                    <i class="fa fa-stop"></i> Blue
                                </a>
                                <a href="#" id="cssBlack" class="black">
                                   <i class="fa fa-stop"></i> Black
                               </a>
                           </li>
                        </ul>
                    </li>
                    <li class="dropdown hidden-xs">
                        <a class="btn tip" title="Language" data-placement="bottom" data-toggle="dropdown"
                           href="#">
                            <img src="{{ asset('admin') }}/assets/images/english.png" alt="">
                        </a>
                        <ul class="dropdown-menu pull-right">
                                                            <li>
                                    <a href="admin/welcome/language/arabic">
                                        <img src="{{ asset('admin') }}/assets/images/arabic.png" class="language-img">
                                        &nbsp;&nbsp;Arabic                                    </a>
                                </li>
                                                            <li>
                                    <a href="admin/welcome/language/english">
                                        <img src="{{ asset('admin') }}/assets/images/english.png" class="language-img">
                                        &nbsp;&nbsp;English                                    </a>
                                </li>
                                                            <li>
                                    <a href="admin/welcome/language/french">
                                        <img src="{{ asset('admin') }}/assets/images/french.png" class="language-img">
                                        &nbsp;&nbsp;French                                    </a>
                                </li>
                                                            <li>
                                    <a href="admin/welcome/language/german">
                                        <img src="{{ asset('admin') }}/assets/images/german.png" class="language-img">
                                        &nbsp;&nbsp;German                                    </a>
                                </li>
                                                            <li>
                                    <a href="admin/welcome/language/indonesian">
                                        <img src="{{ asset('admin') }}/assets/images/indonesian.png" class="language-img">
                                        &nbsp;&nbsp;Indonesian                                    </a>
                                </li>
                                                            <li>
                                    <a href="admin/welcome/language/italian">
                                        <img src="{{ asset('admin') }}/assets/images/italian.png" class="language-img">
                                        &nbsp;&nbsp;Italian                                    </a>
                                </li>
                                                            <li>
                                    <a href="admin/welcome/language/portuguese-brazilian">
                                        <img src="{{ asset('admin') }}/assets/images/portuguese-brazilian.png" class="language-img">
                                        &nbsp;&nbsp;Portuguese-brazilian                                    </a>
                                </li>
                                                            <li>
                                    <a href="admin/welcome/language/simplified-chinese">
                                        <img src="{{ asset('admin') }}/assets/images/simplified-chinese.png" class="language-img">
                                        &nbsp;&nbsp;Simplified-chinese                                    </a>
                                </li>
                                                            <li>
                                    <a href="admin/welcome/language/spanish">
                                        <img src="{{ asset('admin') }}/assets/images/spanish.png" class="language-img">
                                        &nbsp;&nbsp;Spanish                                    </a>
                                </li>
                                                            <li>
                                    <a href="admin/welcome/language/thai">
                                        <img src="{{ asset('admin') }}/assets/images/thai.png" class="language-img">
                                        &nbsp;&nbsp;Thai                                    </a>
                                </li>
                                                            <li>
                                    <a href="admin/welcome/language/traditional-chinese">
                                        <img src="{{ asset('admin') }}/assets/images/traditional-chinese.png" class="language-img">
                                        &nbsp;&nbsp;Traditional-chinese                                    </a>
                                </li>
                                                            <li>
                                    <a href="admin/welcome/language/turkish">
                                        <img src="{{ asset('admin') }}/assets/images/turkish.png" class="language-img">
                                        &nbsp;&nbsp;Turkish                                    </a>
                                </li>
                                                            <li>
                                    <a href="admin/welcome/language/vietnamese">
                                        <img src="{{ asset('admin') }}/assets/images/vietnamese.png" class="language-img">
                                        &nbsp;&nbsp;Vietnamese                                    </a>
                                </li>
                                                        <li class="divider"></li>
                            <li>
                                <a href="admin/welcome/toggle_rtl">
                                    <i class="fa fa-align-left"></i>
                                    Toggle Alignment                                </a>
                            </li>
                        </ul>
                    </li>
                                                                <li class="dropdown hidden-sm">
                            <a class="btn blightOrange tip" title="Alerts"
                                data-placement="left" data-toggle="dropdown" href="#">
                                <i class="fa fa-exclamation-triangle"></i>
                                <span class="number bred black">891</span>
                            </a>
                            <ul class="dropdown-menu pull-right">
                                                                <li>
                                    <a href="admin/reports/quantity_alerts" class="">
                                        <span class="label label-danger pull-right" style="margin-top:3px;">891</span>
                                        <span style="padding-right: 35px;">Quantity Alerts</span>
                                    </a>
                                </li>
                                                                                                                                                            </ul>
                        </li>
                                                            <li class="dropdown hidden-xs">
                        <a class="btn bdarkGreen tip" title="POS" data-placement="bottom" href="admin/pos">
                            <i class="fa fa-th-large"></i> <span class="padding05">POS</span>
                        </a>
                    </li>
                                                                <li class="dropdown">
                            <a class="btn bdarkGreen tip" id="today_profit" title="<span>Today's Profit</span>"
                                data-placement="bottom" data-html="true" href="admin/reports/profit"
                                data-toggle="modal" data-target="#myModal">
                                <i class="fa fa-hourglass-2"></i>
                            </a>
                        </li>
                                                                                <li class="dropdown hidden-xs">
                        <a class="btn bblue tip" title="List Open Registers" data-placement="bottom" href="admin/pos/registers">
                            <i class="fa fa-list"></i>
                        </a>
                    </li>
                                        <li class="dropdown hidden-xs">
                        <a class="btn bred tip" title="Clear all locally saved data" data-placement="bottom" id="clearLS" href="#">
                            <i class="fa fa-eraser"></i>
                        </a>
                    </li>
                                    </ul>
            </div>
        </div>
    </header>