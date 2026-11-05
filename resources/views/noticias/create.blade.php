@extends('base')

@section('title', 'Publicar noticia')

@section('content')
    <a class="btn btn-link px-0 mb-3" href="{{ route('noticias.index') }}">← Volver a las noticias</a>
    <section class="card shadow-sm">
        <div class="card-body">
            <h1 class="h3">Publicar noticia</h1>
            <p class="text-muted">El texto admite Markdown. El contenido HTML se elimina al mostrarlo.</p>
            <form action="{{ route('noticias.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="resumen" class="form-label">Resumen</label>
                    <textarea id="resumen" name="resumen" class="form-control @error('resumen') is-invalid @enderror" rows="3" maxlength="1000" required>{{ old('resumen') }}</textarea>
                    @error('resumen')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                    <label for="texto" class="form-label">Texto (Markdown/MDX)</label>
                    <textarea id="texto" name="texto" class="form-control font-monospace @error('texto') is-invalid @enderror" rows="14" required>{{ old('texto') }}</textarea>
                    @error('texto')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <button class="btn btn-primary" type="submit">Publicar noticia</button>
            </form>
        </div>
    </section>
@endsection
