<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Supplier extends Model
{
    use SoftDeletes;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'phone',
        'address',
        'description',
    ];

    public function scopeBuscar($query, string $buscar)
    {
        $buscar = trim($buscar);

        return $buscar === ''
            ? $query
            : $query->where('name', 'like', '%'.addcslashes($buscar, '%_\\').'%');
    }
}
