<?php

namespace App\Http\Controllers;

use App\Models\Comentario;
use App\Models\Noticia;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ComentarioController extends Controller
{
    public function store(Request $request, Noticia $noticia): RedirectResponse
    {
        $datos = $request->validate([
            'mensaje' => ['required', 'string', 'max:2000'],
            'valoracion' => ['required', 'in:1,2,3,4,5'],
        ]);

        DB::transaction(function () use ($noticia, $datos): void {
            $noticia = Noticia::query()->lockForUpdate()->findOrFail($noticia->id);
            $noticia->comentarios()->create($datos);
            $noticia->tiene_comentarios = true;
            $noticia->save();
        });

        return redirect()
            ->route('noticias.show', $noticia)
            ->with('success', 'El comentario se ha añadido correctamente.');
    }

    public function update(Request $request, Comentario $comentario): RedirectResponse
    {
        abort_unless($comentario->puedeEditar(), 403, 'Han pasado más de 5 minutos desde la publicación del comentario.');

        $datos = $request->validate([
            'mensaje' => ['required', 'string', 'max:2000'],
            'valoracion' => ['required', 'in:1,2,3,4,5'],
        ]);

        $comentario->update($datos);

        return redirect()
            ->route('noticias.show', $comentario->noticia)
            ->with('success', 'El comentario se ha actualizado correctamente.');
    }

    public function destroy(Comentario $comentario): RedirectResponse
    {
        abort_unless($comentario->puedeEditar(), 403, 'Han pasado más de 5 minutos desde la publicación del comentario.');

        $noticia = $comentario->noticia;
        $comentario->delete();

        return redirect()
            ->route('noticias.show', $noticia)
            ->with('success', 'El comentario se ha borrado correctamente.');
    }
}
