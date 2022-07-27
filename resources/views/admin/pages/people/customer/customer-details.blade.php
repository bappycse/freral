<div class="row">

    <div class="clearfix"></div>
    <div class="col-xs-12">
        <div class="row">
            <div class="col-xs-12">

                <div class="table-responsive">
                    <div class="row">
                        <div class="col-md-5">
                            <p> <strong> Name </strong> </p>
                            <p> <strong> Email </strong> </p>
                            <p> <strong> Phone </strong> </p>
                            <p> <strong> Address </strong> </p>
                            <p> <strong> District </strong> </p>
                            <p> <strong> Area </strong> </p>
                        </div>
                        <div class="col-md-1">
                            <p> <strong> :</strong></p>
                            <p> <strong> :</strong></p>
                            <p> <strong> :</strong></p>
                            <p> <strong> :</strong></p>
                            <p> <strong> :</strong></p>
                            <p> <strong> :</strong></p>
                        </div>
                        <div class="col-md-6">
                            <p> <strong>{{ $result->name }}</strong> </p>
                            <p> <strong>{{ $result->email }}</strong> </p>
                            <p> <strong>{{ $result->phone }}</strong> </p>
                            <p> <strong>{{ $result->customer_address ? $result->customer_address->address : '' }}</strong>
                            </p>
                            <p>
                                <strong>
                                    @if ($result->customer_address)
                                        {{ $result->customer_address->district ? $result->customer_address->district->district_name : '' }}
                                        @else
                                    @endif
                                </strong>
                            </p>
                            <p>
                                <strong>
                                    @if ($result->customer_address)
                                        {{ $result->customer_address->area ? $result->customer_address->area->name : '' }}
                                        @else
                                    @endif
                                </strong>
                            </p>
                            </tr>
                        </div>
                    </div>
                </div>
                {{-- <div class="col-xs-7">
            </div> --}}
            </div>
        </div>

        <div class="col-xs-12"></div>
    </div>


</div>
