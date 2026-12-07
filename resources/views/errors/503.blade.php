@extends('errors.layout')

@section('title', __('errors.maintenance_title') . ' — JobFinder')

@section('content')
    <x-error-page code="503"
                  :title="__('errors.maintenance_title')"
                  :message="__('errors.maintenance')" />
@endsection
