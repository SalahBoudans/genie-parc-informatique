<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class Internet extends Model
{
    // use SoftDeletes;

    protected $fillable = [
        'id', 'type','etat','operateur','etablissement_id'
    ];
    
    protected $casts = [
        'etablissement_id' => 'string',
    ];
    
    public function Etablissement(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
