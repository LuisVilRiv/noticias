@extends('base')

@section('title', 'Editar noticia')

@section('content')
    <a class="btn btn-link px-0 mb-3" href="{{ route('noticias.show', $noticia) }}">← Volver a la noticia</a>
    <section class="card shadow-sm">
        <div class="card-body">
            <h1 class="h3">Editar noticia</h1>
            <p class="text-muted">La noticia solo se puede editar durante los primeros 20 minutos.</p>
            <form action="{{ route('noticias.update', $noticia) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label for="resumen" class="form-label">Resumen</label>
                    <textarea id="resumen" name="resumen" class="form-control @error('resumen') is-invalid @enderror" rows="3" maxlength="1000" required>{{ old('resumen', $noticia->resumen) }}</textarea>
                    @error('resumen')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                    <label for="texto" class="form-label">Texto (Markdown/MDX)</label>
                    <textarea id="texto" name="texto" class="form-control font-monospace @error('texto') is-invalid @enderror" rows="14" required>{{ old('texto', $noticia->texto) }}</textarea>
                    @error('texto')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <button class="btn btn-primary" type="submit">Guardar cambios</button>
            </form>
        </div>
    </section>
@endsection
