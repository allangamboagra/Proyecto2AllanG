<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Category extends Model
{
    use SoftDeletes;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'max_loan_days',
    ];

    /**
     * The equipment that belongs to this category.
     */
    public function equipment(): HasMany
    {
        return $this->hasMany(Equipment::class);
    }

    public function scopeBuscar($query, string $buscar)
    {
        $buscar = trim($buscar);

        return $buscar === ''
            ? $query
            : $query->where('name', 'like', '%'.addcslashes($buscar, '%_\\').'%');
    }
}
