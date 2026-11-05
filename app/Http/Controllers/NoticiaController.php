<?php

namespace App\Http\Controllers;

use App\Models\Noticia;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class NoticiaController extends Controller
{
    public function index(): View
    {
        $noticias = Noticia::query()
            ->with('comentarios')
            ->latest()
            ->paginate(10);

        return view('noticias.index', compact('noticias'));
    }

    public function create(): View
    {
        return view('noticias.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $datos = $request->validate([
            'texto' => ['required', 'string'],
            'resumen' => ['required', 'string', 'max:1000'],
        ]);

        $noticia = Noticia::create($datos);

        return redirect()
            ->route('noticias.show', $noticia)
            ->with('success', 'La noticia se ha publicado correctamente.');
    }

    public function show(Noticia $noticia): View
    {
        $noticia->load('comentarios');

        return view('noticias.show', compact('noticia'));
    }

    public function edit(Noticia $noticia): View
    {
        abort_unless($noticia->puedeEditar(), 403, 'Han pasado más de 20 minutos desde la publicación.');

        return view('noticias.edit', compact('noticia'));
    }

    public function update(Request $request, Noticia $noticia): RedirectResponse
    {
        abort_unless($noticia->puedeEditar(), 403, 'Han pasado más de 20 minutos desde la publicación.');

        $datos = $request->validate([
            'texto' => ['required', 'string'],
            'resumen' => ['required', 'string', 'max:1000'],
        ]);

        $noticia->update($datos);

        return redirect()
            ->route('noticias.show', $noticia)
            ->with('success', 'La noticia se ha actualizado correctamente.');
    }

    public function destroy(Noticia $noticia): RedirectResponse
    {
        DB::transaction(function () use ($noticia): void {
            $noticia = Noticia::query()->lockForUpdate()->findOrFail($noticia->id);

            abort_if(
                $noticia->tiene_comentarios || $noticia->comentarios()->exists(),
                403,
                'No se puede borrar una noticia que ya ha recibido comentarios.'
            );

            $noticia->delete();
        });

        return redirect()
            ->route('noticias.index')
            ->with('success', 'La noticia se ha borrado correctamente.');
    }
}
