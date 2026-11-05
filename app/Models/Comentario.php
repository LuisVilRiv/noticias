<?php

namespace App\Models;

use Database\Factories\ComentarioFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Comentario extends Model
{
    /** @use HasFactory<ComentarioFactory> */
    use HasFactory;

    protected $fillable = [
        'mensaje',
        'valoracion',
    ];

    public function noticia(): BelongsTo
    {
        return $this->belongsTo(Noticia::class);
    }

    public function puedeEditar(): bool
    {
        return $this->created_at->gt(now()->subMinutes(5));
    }
}
