@extends('errors.layout')

@section('title', __('errors.not_found_title') . ' — JobFinder')

@section('content')
    <x-error-page code="404"
                  :title="__('errors.not_found_title')"
                  :message="__('errors.not_found')" />
@endsection
