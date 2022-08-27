@extends('admin.layouts.master')
@section('title')
    Pos Sales
@endsection
@section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="#">Home</a></li>
                <li><a href="#">POS</a></li>
                <li><a href="#">Pos Printers</a></li>
                <li class="active">Add Printers</li>
                <li class="right_log hidden-xs">
                    Your IP Address ::1 <span class="hidden-sm">( Last login at: 04/11/2021 15:11 )</span>
                </li>
            </ul>
        </div>
    </div>

    <div class="col-lg-12">
        <div class="alerts-con"></div>
        <div class="box">
            <div class="box-header">
                <h2 class="blue"><i class="fa-fw fa fa-print"></i>Add Printer</h2>
            </div>
            <div class="box-content">
                <div class="row">
                    <div class="col-lg-12">
                        <p>Please fill in the information below. The field labels marked with * are required input fields.
                        </p>
                        <form action="http://localhost/azanwholesale/admin/pos/add_printer" method="post"
                            accept-charset="utf-8">
                            <input type="hidden" name="token" value="a866e43bdcf7bce73e99527f3dd95459">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="control-label" for="title">Title</label>
                                    <input type="text" name="title" value="" class="form-control" id="title">
                                </div>
                                <div class="form-group">
                                    <label for="type">Type *</label>
                                    <div class="select2-container form-control select2" id="s2id_type" style="width:100%;">
                                        <a href="javascript:void(0)" class="select2-choice" tabindex="-1"> <span
                                                class="select2-chosen" id="select2-chosen-1">Network</span><abbr
                                                class="select2-search-choice-close"></abbr> <span class="select2-arrow"
                                                role="presentation"><b role="presentation"></b></span></a><label
                                            for="s2id_autogen1" class="select2-offscreen">Type</label><input
                                            class="select2-focusser select2-offscreen" type="text" aria-haspopup="true"
                                            role="button" aria-labelledby="select2-chosen-1" id="s2id_autogen1">
                                        <div class="select2-drop select2-display-none select2-with-searchbox">
                                            <div class="select2-search"> <label for="s2id_autogen1_search"
                                                    class="select2-offscreen">Type</label> <input type="text"
                                                    autocomplete="off" autocorrect="off" autocapitalize="off"
                                                    spellcheck="false" class="select2-input" role="combobox"
                                                    aria-expanded="true" aria-autocomplete="list"
                                                    aria-owns="select2-results-1" id="s2id_autogen1_search" placeholder="">
                                            </div>
                                            <ul class="select2-results" role="listbox" id="select2-results-1"> </ul>
                                        </div>
                                    </div>
                                    <select name="type" class="form-control select2" id="type" required="required"
                                        style="width: 100%; display: none;" tabindex="-1" title="Type">
                                        <option value="network" selected="selected">Network</option>
                                        <option value="windows">Windows</option>
                                        <option value="linux">Linux</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="profile">Profile *</label>
                                    <div class="select2-container form-control select2" id="s2id_profile"
                                        style="width:100%;">
                                        <a href="javascript:void(0)" class="select2-choice" tabindex="-1"> <span
                                                class="select2-chosen" id="select2-chosen-2">Default</span><abbr
                                                class="select2-search-choice-close"></abbr> <span class="select2-arrow"
                                                role="presentation"><b role="presentation"></b></span></a><label
                                            for="s2id_autogen2" class="select2-offscreen">Profile</label><input
                                            class="select2-focusser select2-offscreen" type="text"
                                            aria-haspopup="true" role="button" aria-labelledby="select2-chosen-2"
                                            id="s2id_autogen2">
                                        <div class="select2-drop select2-display-none select2-with-searchbox">
                                            <div class="select2-search"> <label for="s2id_autogen2_search"
                                                    class="select2-offscreen">Profile</label> <input type="text"
                                                    autocomplete="off" autocorrect="off" autocapitalize="off"
                                                    spellcheck="false" class="select2-input" role="combobox"
                                                    aria-expanded="true" aria-autocomplete="list"
                                                    aria-owns="select2-results-2" id="s2id_autogen2_search"
                                                    placeholder=""> </div>
                                            <ul class="select2-results" role="listbox" id="select2-results-2"> </ul>
                                        </div>
                                    </div>
                                    <select name="profile" class="form-control select2" id="profile"
                                        required="required" style="width: 100%; display: none;" tabindex="-1"
                                        title="Profile">
                                        <option value="default" selected="selected">Default</option>
                                        <option value="simple">Simple</option>
                                        <option value="SP2000">Star-branded</option>
                                        <option value="TEP-200M">Espon Tep</option>
                                        <option value="P822D">P822D</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="char_per_line">Characters per line *</label> <input type="text"
                                        name="char_per_line" value="" class="form-control" id="char_per_line"
                                        required="required">
                                </div>
                                <div class="path" style="display: none;">
                                    <div class="form-group">
                                        <label for="path">Path</label> <strong>*</strong>
                                        <input type="text" name="path" value="" class="form-control"
                                            id="path">
                                        <span class="help-block">
                                            <strong>For Windows:</strong> (Local USB, Serial or Parallel Printer): Share the
                                            printer and enter the share name for your printer here or for Server Message
                                            Block (SMB): enter as a smb:// url format such as
                                            <code>smb://computername/Receipt Printer</code><br><strong>For Linux:</strong>
                                            Parallel as <code>/dev/lp0</code>, USB as <code>/dev/usb/lp1</code>, USB-Serial
                                            as <code>/dev/ttyUSB0</code>, Serial as <code>/dev/ttyS0</code><br> </span>
                                    </div>
                                </div>
                                <div class="network" style="">
                                    <div class="form-group">
                                        <label for="ip_address">IP Address</label> <strong>*</strong>
                                        <input type="text" name="ip_address" value="" class="form-control"
                                            id="ip_address">
                                    </div>
                                    <div class="form-group">
                                        <label for="port">Port</label> <strong>*</strong>
                                        <input type="text" name="port" value="9100" class="form-control"
                                            id="port">
                                        <span class="help-block">Most printers are open on port
                                            <strong>9100</strong></span>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <input type="submit" name="add_printer" value="Add Printer"
                                        class="btn btn-primary">
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <script type="text/javascript">
            $(document).ready(function() {
                $('#type').change(function() {
                    var type = $(this).val();
                    if (type == 'network') {
                        $('.network').slideDown();
                        $('.path').slideUp();
                    } else {
                        $('.network').slideUp();
                        $('.path').slideDown();
                    }
                });
                var type = $('#type').val();
                if (type == 'network') {
                    $('.network').slideDown();
                    $('.path').slideUp();
                } else {
                    $('.network').slideUp();
                    $('.path').slideDown();
                }
            });
        </script>
        <div class="clearfix"></div>
    </div>
@endsection
