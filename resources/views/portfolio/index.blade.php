@extends('layouts.app')

@section('content')
  @include('portfolio.partials.loader')

  @include('portfolio.partials.header')

  <main>
    @include('portfolio.partials.hero')
    @include('portfolio.partials.about')
    @include('portfolio.partials.skills')
    @include('portfolio.partials.projects')
    @include('portfolio.partials.experience')
    @include('portfolio.partials.certificates')
    @include('portfolio.partials.contact')
  </main>

  @include('portfolio.partials.footer')
@endsection
