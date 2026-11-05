@extends('base')

@section('title', 'Noticias')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">Últimas noticias</h1>
        <a class="btn btn-primary" href="{{ route('noticias.create') }}">Publicar noticia</a>
    </div>

    @forelse ($noticias as $noticia)
        <article class="card shadow-sm mb-4">
            <div class="card-body">
                <h2 class="h4">{{ $noticia->resumen }}</h2>
                <p class="text-muted small">Publicada el {{ $noticia->created_at->format('d/m/Y H:i') }}</p>
                <div class="noticia-texto">{!! \Illuminate\Support\Str::markdown($noticia->texto, ['html_input' => 'strip', 'allow_unsafe_links' => false]) !!}</div>
                <a class="btn btn-outline-primary btn-sm mt-2" href="{{ route('noticias.show', $noticia) }}">Ver noticia y comentarios ({{ $noticia->comentarios->count() }})</a>
            </div>
        </article>
    @empty
        <div class="alert alert-info">Todavía no hay noticias. ¡Publica la primera!</div>
    @endforelse

    {{ $noticias->links() }}
@endsection
