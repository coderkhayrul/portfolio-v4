@extends('layouts.app')

@section('title', $page->meta_title ?: $page->title.' — khayrul.dev')
@section('meta_description', $page->meta_description ?: ($page->hero_subtitle ?? ''))
@if (!empty($page->og_image))
  @section('og_image', asset($page->og_image))
@endif

@section('content')
<section class="page-hero">
  <div class="container">
    <nav class="crumb mono small mb-3" aria-label="Breadcrumb">
      <a href="{{ route('home') }}">Home</a><span>/</span><span>{{ $page->title }}</span>
    </nav>
    @if (!empty($page->hero_badge))
      <span class="mono small text-accent d-inline-block mb-2">{{ $page->hero_badge }}</span>
    @endif
    <h1 class="page-title mb-3">{{ $page->hero_title ?: $page->title }}</h1>
    @if (!empty($page->hero_subtitle))
      <p class="lead text-muted-c mb-0" style="max-width:64ch;">{{ $page->hero_subtitle }}</p>
    @endif
  </div>
</section>

<section class="py-5">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-9">
        <div class="p-4 p-md-5 rounded-4" style="background:var(--card);border:1px solid var(--border);line-height:1.8;">
          @php
            $body = $page->content_blocks['body'] ?? ($page->content_json['body'] ?? '');
          @endphp
          @if ($body !== '')
            {!! nl2br(e($body)) !!}
          @else
            <p class="text-muted-c mb-0">Content for this page is coming soon.</p>
          @endif
        </div>
      </div>
    </div>
  </div>
</section>
@endsection
