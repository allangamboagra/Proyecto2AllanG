<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    /**
     * The settings table has only updated_at, and its primary key is "key".
     */
    protected $table = 'settings';

    protected $primaryKey = 'key';

    public $incrementing = false;

    protected $keyType = 'string';

    public const CREATED_AT = null;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'key',
        'value',
    ];
}
