<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Loan extends Model
{
    public const SOLICITADO = 'solicitado';
    public const APROBADO = 'aprobado';
    public const ENTREGADO = 'entregado';
    public const DEVUELTO = 'devuelto';
    public const CANCELADO = 'cancelado';

    public const ESTADOS = [
        self::SOLICITADO,
        self::APROBADO,
        self::ENTREGADO,
        self::DEVUELTO,
        self::CANCELADO,
    ];

    /**
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'operator_id',
        'status',
        'start_date',
        'end_date',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
        ];
    }

    /**
     * The user who requested the loan.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * The operator who handled the loan.
     */
    public function operator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'operator_id');
    }

    /**
     * The equipment included in the loan.
     */
    public function equipment(): BelongsToMany
    {
        return $this->belongsToMany(Equipment::class, 'loan_items')
            ->withPivot('return_date')
            ->withCasts(['return_date' => 'date']);
    }

    public function scopeEstado($query, mixed $estado)
    {
        return $query->when(in_array($estado, self::ESTADOS, true), fn ($q) => $q->where('status', $estado));
    }
}
