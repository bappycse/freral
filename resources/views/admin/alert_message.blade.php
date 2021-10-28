@if ($errors->any())
            @foreach ($errors->all() as $error)
                <div class="alert alert-success alert-block">
                    <button type="button" class="close" data-dismiss="alert">&times;</button>
                    <strong>Error!</strong> {{$error}}
                </div>
            @endforeach
@endif


@if (session('error'))
                <div class="alert alert-danger alert-block">
                    <button type="button" class="close" data-dismiss="alert">&times;</button>
                    <strong>Deleted!</strong> {{(session('error'))}}
                </div>
@endif


@if (session('success'))
                <div class="alert alert-success alert-block">
                    <button type="button" class="close" data-dismiss="alert">&times;</button>
                    <strong>Success!</strong> {{(session('success'))}}
                </div>
@endif


@if (session('info'))
				<div class="alert alert-info alert-block">
					<button type="button" class="close" data-dismiss="alert">&times;</button>	
					<strong>Updated!</strong> {{(session('info'))}}
				</div>
@endif

