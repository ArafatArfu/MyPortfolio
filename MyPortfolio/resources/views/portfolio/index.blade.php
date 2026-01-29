@extends('layouts.portfolio')

@section('content')
    <!-- Navigation -->
    @include('portfolio.partials.navbar')

    <!-- Hero Section -->
    @include('portfolio.partials.hero')

    <!-- About Section -->
    @include('portfolio.partials.about')

    <!-- Skills Section -->
    @include('portfolio.partials.skills')

    <!-- Projects Section -->
    @include('portfolio.partials.projects')

    <!-- Education Section -->
    @include('portfolio.partials.education')

    <!-- Training Section -->
    @include('portfolio.partials.training')

    <!-- Contact Section -->
    @include('portfolio.partials.contact')
@endsection
