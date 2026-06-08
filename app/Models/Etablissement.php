<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class Etablissement extends Model
{
    protected $fillable = [
        'id', 'nom','commune','milieu','cycle','type','ref_type','nb_eleves','nb_classes'
    ];
    
    protected $casts = [
        'id' => 'string',
    ];

    // use SoftDeletes;

            // Model_Internet

    public function Internet(): HasOne
    {
        return $this->hasOne(Internet::class);
    }

            // Model_Materiel

    public function Materiels(): HasMany
    {
        return $this->hasMany(Materiel::class);
    }

            //SoftDeletes
    public static function boot()
    {
        parent::boot();
    
        static::deleting(function (Etablissement $etab) {
            $etab->internet()->delete(); // Assuming you have a 'internet' relationship defined in the Etablissement model
            $etab->materiels()->delete(); // Assuming you have a 'materiels' relationship defined in the Etablissement model
        });
    }
            
}
