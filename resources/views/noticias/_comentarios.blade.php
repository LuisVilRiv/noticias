@forelse ($comentarios as $comentario)
    <div class="border rounded p-3 mb-2">
        <p class="mb-1">{{ $comentario->mensaje }}</p>
        <span class="badge text-bg-primary">Valoración: {{ $comentario->valoracion }}/5</span>
        <span class="text-muted small ms-2">{{ $comentario->created_at->format('d/m/Y H:i') }}</span>
        @if (request()->routeIs('noticias.show') && $comentario->puedeEditar())
            <div class="mt-2">
                <form class="row g-2 align-items-end" action="{{ route('comentarios.update', $comentario) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="col-md-7">
                        <label for="mensaje-{{ $comentario->id }}" class="form-label">Editar comentario</label>
                        <input id="mensaje-{{ $comentario->id }}" name="mensaje" class="form-control" value="{{ old('mensaje', $comentario->mensaje) }}" maxlength="2000" required>
                    </div>
                    <div class="col-md-3">
                        <label for="valoracion-{{ $comentario->id }}" class="form-label">Valoración</label>
                        <select id="valoracion-{{ $comentario->id }}" name="valoracion" class="form-select" required>
                            @foreach (range(1, 5) as $valor)
                                <option value="{{ $valor }}" @selected($comentario->valoracion == $valor)>{{ $valor }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <button class="btn btn-outline-primary" type="submit">Guardar</button>
                    </div>
                </form>
                <form class="mt-2" action="{{ route('comentarios.destroy', $comentario) }}" method="POST" onsubmit="return confirm('¿Borrar este comentario?')">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-outline-danger btn-sm" type="submit">Borrar comentario</button>
                </form>
            </div>
        @elseif (request()->routeIs('noticias.show'))
            <p class="text-muted small mt-2 mb-0">El plazo de 5 minutos para editar o borrar este comentario ha terminado.</p>
        @endif
    </div>
@empty
    <p class="text-muted">Todavía no hay comentarios.</p>
@endforelse
