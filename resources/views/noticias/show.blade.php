@extends('base')

@section('title', $noticia->resumen)

@section('content')
    <a class="btn btn-link px-0 mb-3" href="{{ route('noticias.index') }}">← Volver a las noticias</a>

    <article class="card shadow-sm mb-4">
        <div class="card-body">
            <h1 class="h3">{{ $noticia->resumen }}</h1>
            <p class="text-muted small">Publicada el {{ $noticia->created_at->format('d/m/Y H:i') }}</p>
            <div class="noticia-texto">{!! \Illuminate\Support\Str::markdown($noticia->texto, ['html_input' => 'strip', 'allow_unsafe_links' => false]) !!}</div>
        </div>
    </article>

    <section class="card shadow-sm mb-4">
        <div class="card-body">
            <h2 class="h4">Comentarios ({{ $noticia->comentarios->count() }})</h2>
            @include('noticias._comentarios', ['comentarios' => $noticia->comentarios])

            <form class="mt-4" action="{{ route('comentarios.store', $noticia) }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="mensaje" class="form-label">Añadir comentario</label>
                    <textarea id="mensaje" name="mensaje" class="form-control @error('mensaje') is-invalid @enderror" rows="3" maxlength="2000" required>{{ old('mensaje') }}</textarea>
                    @error('mensaje')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                    <label for="valoracion" class="form-label">Valoración</label>
                    <select id="valoracion" name="valoracion" class="form-select @error('valoracion') is-invalid @enderror" required>
                        <option value="">Selecciona del 1 al 5</option>
                        @foreach (range(1, 5) as $valor)
                            <option value="{{ $valor }}" @selected(old('valoracion') == $valor)>{{ $valor }}</option>
                        @endforeach
                    </select>
                    @error('valoracion')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <button class="btn btn-primary" type="submit">Enviar comentario</button>
            </form>
        </div>
    </section>

    <section class="card shadow-sm">
        <div class="card-body">
            <h2 class="h4">Gestión de la noticia</h2>
            @if ($noticia->puedeEditar())
                <p class="text-muted">Puedes editar la noticia durante los primeros 20 minutos.</p>
                <a class="btn btn-outline-primary" href="{{ route('noticias.edit', $noticia) }}">Editar noticia</a>
            @else
                <p class="text-muted">El plazo de 20 minutos para editar esta noticia ha terminado.</p>
            @endif

            @unless ($noticia->tiene_comentarios)
                <form class="mt-3" action="{{ route('noticias.destroy', $noticia) }}" method="POST" onsubmit="return confirm('¿Borrar esta noticia?')">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-outline-danger" type="submit">Borrar noticia</button>
                </form>
            @else
                <p class="text-muted mt-3 mb-0">Esta noticia ya tiene comentarios y no se puede borrar.</p>
            @endunless
        </div>
    </section>
@endsection
