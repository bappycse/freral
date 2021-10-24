@extends('admin.layouts.master')
@section('title')
    Category List
@endsection
@section('content')
    @foreach ($categories as $category)
        <pre>

            {{ $category }}
        </pre>
    @endforeach


@endsection
