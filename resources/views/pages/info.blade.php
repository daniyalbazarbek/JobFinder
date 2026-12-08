@extends('layouts.app')
@section('title', __('release.'.$page.'_title') . ' — JobFinder')
@section('meta_description', __('release.'.$page.'_text'))
@section('content')
    <section class="mx-auto max-w-4xl px-4 py-12 sm:px-6">
        <h1 class="text-3xl font-bold">{{ __('release.'.$page.'_title') }}</h1>
        <p class="mt-6 text-lg leading-8">{{ __('release.'.$page.'_text') }}</p>
        <a href="{{ route('home') }}" class="mt-6 inline-block font-semibold text-blue-600">JobFinder</a>
    </section>
@endsection
