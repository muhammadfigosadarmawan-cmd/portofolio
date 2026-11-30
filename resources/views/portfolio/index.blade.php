@extends('layouts.app')

@section('content')
  @include('portfolio.partials.loader')
  @include('portfolio.partials.header')

  <main class="flex-1 w-full pt-16 pb-28 md:pb-0">
    <div class="w-full max-w-[1280px] mx-auto px-gutter-mobile md:px-margin">
      @include('portfolio.partials.hero')
      @include('portfolio.partials.about')
      @include('portfolio.partials.skills')
      @include('portfolio.partials.projects')
      @include('portfolio.partials.experience')
      @include('portfolio.partials.certificates')
      @include('portfolio.partials.contact')
      @include('portfolio.partials.footer')
    </div>
  </main>

  @include('portfolio.partials.bottom-nav')

  @if (config('portfolio.show_api_status'))
    @include('portfolio.partials.api-status')
  @endif
@endsection
