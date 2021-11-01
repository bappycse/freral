@extends('admin.layouts.master')
@section('title')
    Sliders List
@endsection
@section('content')
    <div class="box">
        <div class="box-header">
            <h2 class="blue"><i class="fa-fw fa fa-sliders"></i>Slider
            </h2>
        </div>
        <div class="box-content">
            <div class="row">
                <div class="col-lg-12">

                    <p class="introtext">Please update the information below. The field labels marked with * are
                        required input fields.
                    </p>

                    <form action="http://localhost/azanwholesale/admin/shop_settings/slider" data-toggle="validator"
                        role="form" enctype="multipart/form-data" method="post" accept-charset="utf-8"
                        novalidate="novalidate" class="bv-form">
                        <button type="submit" class="bv-hidden-submit"
                            style="display: none; width: 0px; height: 0px;"></button>
                        <input type="hidden" name="token" value="e44e2cf5fbfee31d0aba61c9d792097e">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="row">
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="image1">Image</label> 1
                                            <span class="file-input file-input-new">
                                                <div class="input-group ">
                                                    <div tabindex="-1"
                                                        class="form-control file-caption  kv-fileinput-caption" title="">
                                                        <div class="file-caption-name"></div>
                                                    </div>
                                                    <div class="input-group-btn">
                                                        <button type="button"
                                                            class="btn btn-default btn-danger fileinput-remove fileinput-remove-button"><i
                                                                class="fa fa-ban-circle"></i> Remove</button>

                                                        <div class="btn btn-primary btn-file"> 
                                                            <i class="fa fa-folder-open"></i>
                                                            &nbsp;Browse ... <input id="image1" type="file"
                                                                data-browse-label="Browse ..." name="image1"
                                                                data-show-upload="false" data-show-preview="false"
                                                                class="form-control file"></div>
                                                    </div>
                                                </div>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="link1">Link</label> 1
                                            <input type="text" name="link1" value=""
                                                class="form-control tip" id="link1" data-original-title="" title="">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="caption1">Caption</label> 1
                                            <input type="text" name="caption1" value="" class="form-control tip"
                                                id="caption1" data-original-title="" title="">
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="image2">Image</label> 2
                                            <span class="file-input file-input-new">
                                                <div class="input-group ">
                                                    <div tabindex="-1"
                                                        class="form-control file-caption  kv-fileinput-caption">
                                                        <div class="file-caption-name"></div>
                                                    </div>
                                                    <div class="input-group-btn">
                                                        <button type="button"
                                                            class="btn btn-default btn-danger fileinput-remove fileinput-remove-button"><i
                                                                class="fa fa-ban-circle"></i> Remove</button>

                                                        <div class="btn btn-primary btn-file"> <i
                                                                class="fa fa-folder-open"></i>
                                                            &nbsp;Browse ... <input id="image2" type="file"
                                                                data-browse-label="Browse ..." name="image2"
                                                                data-show-upload="false" data-show-preview="false"
                                                                class="form-control file"></div>
                                                    </div>
                                                </div>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="link2">Link</label> 2
                                            <input type="text" name="link2" value="" class="form-control tip" id="link2"
                                                data-original-title="" title="">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="caption2">Caption</label> 2
                                            <input type="text" name="caption2" value="" class="form-control tip"
                                                id="caption2" data-original-title="" title="">
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="image3">Image</label> 3
                                            <span class="file-input file-input-new">
                                                <div class="input-group ">
                                                    <div tabindex="-1"
                                                        class="form-control file-caption  kv-fileinput-caption">
                                                        <div class="file-caption-name"></div>
                                                    </div>
                                                    <div class="input-group-btn">
                                                        <button type="button"
                                                            class="btn btn-default btn-danger fileinput-remove fileinput-remove-button"><i
                                                                class="fa fa-ban-circle"></i> Remove</button>

                                                        <div class="btn btn-primary btn-file"> <i
                                                                class="fa fa-folder-open"></i>
                                                            &nbsp;Browse ... <input id="image3" type="file"
                                                                data-browse-label="Browse ..." name="image3"
                                                                data-show-upload="false" data-show-preview="false"
                                                                class="form-control file"></div>
                                                    </div>
                                                </div>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="link3">Link</label> 3
                                            <input type="text" name="link3" value="" class="form-control tip" id="link3"
                                                data-original-title="" title="">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="caption3">Caption</label> 3
                                            <input type="text" name="caption3" value="" class="form-control tip"
                                                id="caption3" data-original-title="" title="">
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="image4">Image</label> 4
                                            <span class="file-input file-input-new">
                                                <div class="input-group ">
                                                    <div tabindex="-1"
                                                        class="form-control file-caption  kv-fileinput-caption">
                                                        <div class="file-caption-name"></div>
                                                    </div>
                                                    <div class="input-group-btn">
                                                        <button type="button"
                                                            class="btn btn-default btn-danger fileinput-remove fileinput-remove-button"><i
                                                                class="fa fa-ban-circle"></i> Remove</button>

                                                        <div class="btn btn-primary btn-file"> <i
                                                                class="fa fa-folder-open"></i>
                                                            &nbsp;Browse ... <input id="image4" type="file"
                                                                data-browse-label="Browse ..." name="image4"
                                                                data-show-upload="false" data-show-preview="false"
                                                                class="form-control file"></div>
                                                    </div>
                                                </div>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="link4">Link</label> 4
                                            <input type="text" name="link4" value="" class="form-control tip" id="link4"
                                                data-original-title="" title="">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="caption4">Caption</label> 4
                                            <input type="text" name="caption4" value="" class="form-control tip"
                                                id="caption4" data-original-title="" title="">
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="image5">Image</label> 5
                                            <span class="file-input file-input-new">
                                                <div class="input-group ">
                                                    <div tabindex="-1"
                                                        class="form-control file-caption  kv-fileinput-caption">
                                                        <div class="file-caption-name"></div>
                                                    </div>
                                                    <div class="input-group-btn">
                                                        <button type="button"
                                                            class="btn btn-default btn-danger fileinput-remove fileinput-remove-button"><i
                                                                class="fa fa-ban-circle"></i> Remove</button>

                                                        <div class="btn btn-primary btn-file"> <i
                                                                class="fa fa-folder-open"></i>
                                                            &nbsp;Browse ... <input id="image5" type="file"
                                                                data-browse-label="Browse ..." name="image5"
                                                                data-show-upload="false" data-show-preview="false"
                                                                class="form-control file"></div>
                                                    </div>
                                                </div>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="link5">Link</label> 5
                                            <input type="text" name="link5" value="" class="form-control tip" id="link5"
                                                data-original-title="" title="">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="caption5">Caption</label> 5
                                            <input type="text" name="caption5" value="" class="form-control tip"
                                                id="caption5" data-original-title="" title="">
                                        </div>
                                    </div>
                                </div>

                                <input type="submit" name="update" value="Update" class="btn btn-primary">
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

@endsection
