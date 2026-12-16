<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Equipment extends Model
{
    use SoftDeletes;

    /**
     * La tabla en la base se llama "equipment" (igual que el singular).
     */
    protected $table = 'equipment';

    public const DISPONIBLE = 'disponible';
    public const MANTENIMIENTO = 'mantenimiento';
    public const BAJA = 'baja';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'category_id',
        'code',
        'name',
        'status',
    ];

    /**
     * The category this equipment belongs to.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * The photos of this equipment.
     */
    public function images(): HasMany
    {
        return $this->hasMany(EquipmentImage::class);
    }

    /**
     * The loans this equipment has been part of.
     */
    public function loans(): BelongsToMany
    {
        return $this->belongsToMany(Loan::class, 'loan_items')
            ->withPivot('return_date')
            ->withCasts(['return_date' => 'date']);
    }

    public function scopeBuscar($query, string $buscar)
    {
        $buscar = trim($buscar);

        if ($buscar === '') {
            return $query;
        }

        $patron = '%'.addcslashes($buscar, '%_\\').'%';

        return $query->where(function ($q) use ($patron) {
            $q->where('code', 'like', $patron)->orWhere('name', 'like', $patron);
        });
    }
}
