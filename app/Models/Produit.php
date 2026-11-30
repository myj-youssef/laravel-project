<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Produit extends Model
{
    protected $table = 'produits';

    protected $fillable = ['nom', 'prix', 'stock', 'categorie_id'];

    protected function casts(): array
    {
        return ['prix' => 'decimal:2'];
    }

    public function categorie(): BelongsTo
    {
        return $this->belongsTo(Categorie::class);
    }
}
