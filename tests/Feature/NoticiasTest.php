<?php

namespace Tests\Feature;

use App\Models\Noticia;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NoticiasTest extends TestCase
{
    use RefreshDatabase;

    public function test_news_and_comments_are_displayed_and_markdown_is_sanitized(): void
    {
        $noticia = Noticia::create([
            'texto' => "# Titular\n\n<script>alert('x')</script>",
            'resumen' => 'Resumen de prueba',
        ]);
        $noticia->comentarios()->create([
            'mensaje' => 'Un comentario',
            'valoracion' => '5',
        ]);

        $this->get(route('noticias.show', $noticia))
            ->assertOk()
            ->assertSee('Resumen de prueba')
            ->assertSee('<h1>Titular</h1>', false)
            ->assertSee('Un comentario')
            ->assertDontSee('<script>', false);
    }

    public function test_a_news_item_and_comment_can_be_created(): void
    {
        $this->get(route('noticias.create'))->assertOk();

        $this->post(route('noticias.store'), [
            'resumen' => 'Resumen nuevo',
            'texto' => '## Texto en Markdown',
        ])->assertRedirect(route('noticias.show', 1));

        $noticia = Noticia::query()->firstOrFail();

        $this->post(route('comentarios.store', $noticia), [
            'mensaje' => 'Comentario inicial',
            'valoracion' => '4',
        ])->assertRedirect(route('noticias.show', $noticia));

        $this->assertDatabaseHas('noticias', [
            'id' => $noticia->id,
            'tiene_comentarios' => true,
        ]);
        $this->assertDatabaseHas('comentarios', [
            'noticia_id' => $noticia->id,
            'mensaje' => 'Comentario inicial',
            'valoracion' => '4',
        ]);
    }

    public function test_a_news_item_cannot_be_deleted_after_a_comment_exists(): void
    {
        $noticia = Noticia::create([
            'texto' => 'Texto',
            'resumen' => 'Resumen',
        ]);

        $this->post(route('comentarios.store', $noticia), [
            'mensaje' => 'Comentario',
            'valoracion' => '3',
        ]);

        $this->delete(route('noticias.destroy', $noticia))
            ->assertForbidden();

        $this->assertDatabaseHas('noticias', ['id' => $noticia->id]);
    }

    public function test_a_news_item_stays_undeletable_after_its_comment_is_deleted(): void
    {
        $noticia = Noticia::create([
            'texto' => 'Texto',
            'resumen' => 'Resumen',
        ]);
        $this->post(route('comentarios.store', $noticia), [
            'mensaje' => 'Comentario',
            'valoracion' => '3',
        ])->assertRedirect(route('noticias.show', $noticia));
        $comentario = $noticia->comentarios()->firstOrFail();

        $this->delete(route('comentarios.destroy', $comentario))
            ->assertRedirect(route('noticias.show', $noticia));

        $this->delete(route('noticias.destroy', $noticia))
            ->assertForbidden();

        $this->assertDatabaseHas('noticias', ['id' => $noticia->id]);
    }

    public function test_a_news_item_without_comments_can_be_deleted(): void
    {
        $noticia = Noticia::create([
            'texto' => 'Texto',
            'resumen' => 'Resumen',
        ]);

        $this->delete(route('noticias.destroy', $noticia))
            ->assertRedirect(route('noticias.index'));

        $this->assertDatabaseMissing('noticias', ['id' => $noticia->id]);
    }

    public function test_a_news_item_cannot_be_updated_after_twenty_minutes(): void
    {
        $noticia = Noticia::create([
            'texto' => 'Texto original',
            'resumen' => 'Resumen original',
        ]);
        $noticia->created_at = now()->subMinutes(21);
        $noticia->save();

        $this->put(route('noticias.update', $noticia), [
            'texto' => 'Texto actualizado',
            'resumen' => 'Resumen actualizado',
        ])->assertForbidden();

        $this->assertDatabaseHas('noticias', [
            'id' => $noticia->id,
            'resumen' => 'Resumen original',
        ]);
    }

    public function test_comments_cannot_be_updated_or_deleted_after_five_minutes(): void
    {
        $noticia = Noticia::create([
            'texto' => 'Texto',
            'resumen' => 'Resumen',
        ]);
        $comentario = $noticia->comentarios()->create([
            'mensaje' => 'Comentario original',
            'valoracion' => '2',
        ]);
        $comentario->created_at = now()->subMinutes(6);
        $comentario->save();

        $this->put(route('comentarios.update', $comentario), [
            'mensaje' => 'Comentario editado',
            'valoracion' => '5',
        ])->assertForbidden();

        $this->delete(route('comentarios.destroy', $comentario))
            ->assertForbidden();

        $this->assertDatabaseHas('comentarios', [
            'id' => $comentario->id,
            'mensaje' => 'Comentario original',
        ]);
    }

    public function test_news_and_comments_can_be_updated_within_their_time_limits(): void
    {
        $noticia = Noticia::create([
            'texto' => 'Texto original',
            'resumen' => 'Resumen original',
        ]);
        $this->get(route('noticias.edit', $noticia))->assertOk();

        $comentario = $noticia->comentarios()->create([
            'mensaje' => 'Comentario original',
            'valoracion' => '2',
        ]);

        $this->put(route('noticias.update', $noticia), [
            'texto' => 'Texto actualizado',
            'resumen' => 'Resumen actualizado',
        ])->assertRedirect(route('noticias.show', $noticia));

        $this->put(route('comentarios.update', $comentario), [
            'mensaje' => 'Comentario actualizado',
            'valoracion' => '5',
        ])->assertRedirect(route('noticias.show', $noticia));

        $this->assertDatabaseHas('noticias', [
            'id' => $noticia->id,
            'resumen' => 'Resumen actualizado',
        ]);
        $this->assertDatabaseHas('comentarios', [
            'id' => $comentario->id,
            'mensaje' => 'Comentario actualizado',
            'valoracion' => '5',
        ]);
    }
}
