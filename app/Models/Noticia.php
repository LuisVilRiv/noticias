<?php

namespace App\Models;

use Database\Factories\NoticiaFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Noticia extends Model
{
    /** @use HasFactory<NoticiaFactory> */
    use HasFactory;

    protected $fillable = [
        'texto',
        'resumen',
    ];

    protected function casts(): array
    {
        return [
            'tiene_comentarios' => 'boolean',
        ];
    }

    public function comentarios(): HasMany
    {
        return $this->hasMany(Comentario::class);
    }

    public function puedeEditar(): bool
    {
        return $this->created_at->gt(now()->subMinutes(20));
    }
}
