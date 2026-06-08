<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class Materiel extends Model
{
    // use SoftDeletes;

    protected $fillable = [
        'id', 'type','description','etat','date_reception','etablissement_id'
    ];
    
    protected $casts = [
        'etablissement_id' => 'string',
    ];
    
    public function Etablissement(): BelongsTo
    {
        return $this->belongsTo(Etablissement::class);
    }
}
