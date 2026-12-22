@extends('layouts.app')
@section('title', $page->title)
@section('content')
<article class="max-w-4xl mx-auto px-4 py-12">
    <h1 class="text-3xl font-bold text-brand-900">{{ $page->title }}</h1>
    <div class="product-html mt-8">{!! $page->body_html ?? $page->body !!}</div>
</article>
@endsection