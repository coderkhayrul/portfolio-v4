@extends('layouts.app')

@section('title', $page?->meta_title ?: ($settings['seo_default_title'] ?? 'Khayrul Islam Shanto — Web Engineer & Laravel Team Lead'))
@section('meta_description', $page?->meta_description ?: ($settings['seo_default_description'] ?? ''))

@section('content')
  @php
    $sectionsVisible = $page?->content_json['sections_visible'] ?? [];
    $isShown = static fn (string $key): bool => ($sectionsVisible[$key] ?? true) !== false;
  @endphp

  @if ($isShown('hero'))
    @include('frontend.sections.hero')
  @endif

  @if ($isShown('about'))
    @include('frontend.sections.about')
  @endif

  @if ($isShown('services'))
    @include('frontend.sections.services')
  @endif

  @if ($isShown('skills'))
    @include('frontend.sections.skills')
  @endif

  @if ($isShown('experience'))
    @include('frontend.sections.experience')
  @endif

  @if ($isShown('projects'))
    @include('frontend.sections.projects')
  @endif

  @if ($isShown('github'))
    @include('frontend.sections.github')
  @endif

  @if ($isShown('products'))
    @include('frontend.sections.products')
  @endif

  @if ($isShown('blog'))
    @include('frontend.sections.blog')
  @endif

  @if ($isShown('contact'))
    @include('frontend.sections.contact')
  @endif
@endsection
