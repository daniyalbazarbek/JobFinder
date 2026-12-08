@extends('errors.layout')

@section('title', __('errors.forbidden_title') . ' — JobFinder')

@section('content')
    <x-error-page code="403"
                  :title="__('errors.forbidden_title')"
                  :message="__('errors.forbidden')" />
@endsection
