@extends('errors.layout')

@section('title', __('errors.server_error_title') . ' — JobFinder')

@section('content')
    <x-error-page code="500"
                  :title="__('errors.server_error_title')"
                  :message="__('errors.server_error')" />
@endsection
