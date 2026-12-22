@extends('layouts.app')
@section('title', $post->title)
@section('content')
<article class="max-w-4xl mx-auto px-4 py-12">
    <p class="mb-4"><a href="{{ route('news.index') }}" class="text-brand-600 text-sm">← Notas ecológicas</a></p>
    <h1 class="text-3xl font-bold text-brand-900">{{ $post->title }}</h1>
    <div class="product-html mt-8">
        @if($post->intro_html ?? $post->intro)
            {!! $post->intro_html ?? $post->intro !!}
        @endif
        @if($post->body_html ?? $post->body)
            {!! $post->body_html ?? $post->body !!}
        @endif
    </div>
</article>
@endsection