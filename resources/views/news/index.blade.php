@extends('layouts.app')
@section('title', 'Notas ecológicas')
@section('content')
<div class="max-w-4xl mx-auto px-4 py-12">
    <h1 class="text-3xl font-bold text-brand-900">Notas ecológicas</h1>
    <p class="mt-3 text-neutral-600">Noticias y artículos sobre empaques, plásticos y medio ambiente.</p>
  <ul class="mt-10 space-y-8">
        @forelse($posts as $post)
            <li class="border-b border-brand-100 pb-8">
                <h2 class="text-xl font-semibold">
                    <a href="{{ route('news.show', $post->slug) }}" class="hover:text-brand-600">{{ $post->title }}</a>
                </h2>
                @if($post->excerpt())
                    <p class="mt-3 text-neutral-700 leading-relaxed">{{ $post->excerpt() }}</p>
                @endif
                <a href="{{ route('news.show', $post->slug) }}" class="inline-block mt-3 text-sm font-medium text-brand-600 hover:underline">Leer más</a>
            </li>
        @empty
            <li class="text-neutral-600">Aún no hay notas publicadas. En el servidor ejecuta <code class="bg-neutral-100 px-1 rounded">php artisan disen:import-news</code>.</li>
        @endforelse
    </ul>
</div>
@endsection